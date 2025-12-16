<?php
namespace App\Services;

use App\Models\Attendance;
use App\Models\WorkSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AttendanceService
{
    protected int $toleranceMinutes;
    protected ?int $radiusMeters;

    public function __construct()
    {
        $this->toleranceMinutes = (int) config('attendance.tolerance', env('ATTENDANCE_TOLERANCE_MINUTES', 10));
        $this->radiusMeters = (int) env('ATTENDANCE_RADIUS_METERS', 0) ?: null;
    }

    public function storeAttendance($user, Request $request): Attendance
    {
        $schedule = WorkSchedule::where('user_id', $user->id)->first();
        $photoPath = $this->handlePhoto($request);

        $now = Carbon::now();
        $type = $request->input('type', 'masuk');

        // optional: radius check (if schedule has specific location you could compare)
        // we skip blocking here; only record as info

        $status = $this->determineAttendanceStatus($now, $schedule, $type);

        $attendance = Attendance::create([
            'user_id' => $user->id,
            'work_schedule_id' => $schedule?->id,
            'type' => $type,
            'status' => $status,
            'photo' => $photoPath,
            'latitude' => $request->input('latitude'),
            'longitude' => $request->input('longitude'),
            'notes' => $request->input('notes'),
            'schedule_snapshot' => $schedule ? [
                'start_time' => $schedule->start_time,
                'end_time' => $schedule->end_time,
                'break_start' => $schedule->break_start,
                'break_end' => $schedule->break_end,
                'allow_attendance_during_break' => (bool) $schedule->allow_attendance_during_break
            ] : null,
            'time' => $now,
        ]);

        return $attendance;
    }

    protected function handlePhoto(Request $request): ?string
    {
        if ($request->hasFile('photo')) {
            return $request->file('photo')->store('attendance', 'public');
        }

        $data = $request->input('photo_base64');
        if ($data && preg_match('/^data:image\/(\w+);base64,/', $data, $type)) {
            $data = substr($data, strpos($data, ',') + 1);
            $ext = $type[1] === 'jpeg' ? 'jpg' : $type[1];
            $data = base64_decode($data);
            $filename = 'attendance/' . uniqid() . '.' . $ext;
            Storage::disk('public')->put($filename, $data);
            return $filename;
        }

        return null;
    }

    protected function determineAttendanceStatus(Carbon $now, ?WorkSchedule $schedule, string $type): string
    {
        if (!$schedule) {
            return match($type) {
                'masuk' => 'hadir',
                'pulang' => 'pulang',
                default => $type
            };
        }

        $time = $now->format('H:i:s');
        $t = $this->toleranceMinutes;

        $start = $schedule->start_time;
        $end = $schedule->end_time;
        $breakStart = $schedule->break_start;
        $breakEnd = $schedule->break_end;

        if ($type === 'masuk') {
            // in break?
            if ($breakStart && $breakEnd && $time >= $breakStart && $time <= $breakEnd) {
                return $schedule->allow_attendance_during_break ? 'istirahat' : 'hadir';
            }
            if ($start) {
                $startPlus = Carbon::createFromFormat('H:i:s', $start)->addMinutes($t)->format('H:i:s');
                return ($time <= $startPlus) ? 'hadir' : 'terlambat';
            }
            return 'hadir';
        }

        if ($type === 'pulang') {
            if ($breakStart && $breakEnd && $time >= $breakStart && $time <= $breakEnd) {
                return $schedule->allow_attendance_during_break ? 'istirahat' : 'pulang';
            }
            if ($end) {
                $endMinus = Carbon::createFromFormat('H:i:s', $end)->subMinutes($t)->format('H:i:s');
                return ($time >= $endMinus) ? 'pulang' : 'pulang_awal';
            }
            return 'pulang';
        }

        // izin / sakit
        return $type;
    }
}
