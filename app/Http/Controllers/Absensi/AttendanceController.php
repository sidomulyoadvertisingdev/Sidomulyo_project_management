<?php

namespace App\Http\Controllers\Absensi;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with('user')
            ->orderBy('date', 'desc')
            ->paginate(20);

        return view('absensi.index', compact('attendances'));
    }

    /**
     * ✅ Absen Masuk
     */
    public function checkIn(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today()->toDateString();

        $attendance = Attendance::firstOrCreate(
            ['user_id' => $user->id, 'date' => $today],
            ['status' => 'hadir']
        );

        if ($attendance->check_in) {
            return back()->with('error', '⚠️ Kamu sudah absen masuk hari ini.');
        }

        $attendance->update([
            'check_in'    => now(),
            'location_in' => $request->input('location'),
            'address_in'  => $request->input('address'),
        ]);

        // 🔹 Cek keterlambatan jika user punya jadwal
        if ($user->workSchedule && $user->workSchedule->start_time) {
            try {
                $startTime = Carbon::parse($user->workSchedule->start_time);
                $checkInTime = Carbon::now();

                $lateMinutes = $checkInTime->gt($startTime)
                    ? $checkInTime->diffInMinutes($startTime)
                    : 0;

                $attendance->update([
                    'late_minutes' => $lateMinutes,
                    'status'       => $lateMinutes > 0 ? 'terlambat' : 'hadir',
                ]);
            } catch (\Throwable $e) {
                // Fallback aman
                $attendance->update(['status' => 'hadir']);
            }
        }

        return back()->with('success', '✅ Absen masuk berhasil!');
    }

    /**
     * ✅ Absen Pulang + Hitung Gaji Otomatis
     */
    public function checkOut(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today()->toDateString();

        $attendance = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->first();

        if (!$attendance) {
            return back()->with('error', '❌ Kamu belum absen masuk.');
        }

        if ($attendance->check_out) {
            return back()->with('error', '⚠️ Kamu sudah absen pulang hari ini.');
        }

        $attendance->update([
            'check_out'    => now(),
            'location_out' => $request->input('location'),
            'address_out'  => $request->input('address'),
        ]);

        // ✅ Hitung jam kerja
        if (!$attendance->check_in || !$attendance->check_out) {
            return back()->with('error', '⏱️ Waktu masuk/pulang tidak valid.');
        }

        $checkIn  = Carbon::parse($attendance->check_in);
        $checkOut = Carbon::parse($attendance->check_out);
        $workedHours = round($checkOut->diffInMinutes($checkIn) / 60, 2);

        // 🔹 Ambil data jadwal kerja
        $schedule = $user->workSchedule;
        $hourlyRate   = $user->hourly_rate ?? $schedule?->hourly_rate ?? 0;
        $overtimeRate = $schedule?->overtime_rate ?? ($hourlyRate * 1.5);

        $normalHours   = 0;
        $overtimeHours = 0;
        $normalPay     = 0;
        $overtimePay   = 0;
        $totalPay      = 0;

        if ($schedule && $schedule->start_time && $schedule->end_time) {
            try {
                $start = Carbon::parse($schedule->start_time);
                $end   = Carbon::parse($schedule->end_time);

                if ($end->lessThan($start)) {
                    $end->addDay(); // shift malam
                }

                $normalDuration = round($end->diffInMinutes($start) / 60, 2);

                $normalHours   = min($workedHours, $normalDuration);
                $overtimeHours = max($workedHours - $normalDuration, 0);
            } catch (\Throwable $e) {
                // Fallback aman
                $normalHours = $workedHours;
            }
        } else {
            $normalHours = $workedHours;
        }

        // 💰 Hitung gaji otomatis
        $normalPay   = round($normalHours * $hourlyRate, 2);
        $overtimePay = round($overtimeHours * $overtimeRate, 2);
        $totalPay    = $normalPay + $overtimePay;

        // 💾 Simpan ke database
        $attendance->update([
            'work_hours'      => $workedHours,
            'hourly_rate'     => $hourlyRate,
            'overtime_rate'   => $overtimeRate,
            'overtime_hours'  => $overtimeHours,
            'daily_salary'    => $normalPay,
            'overtime_salary' => $overtimePay,
            'total_salary'    => $totalPay,
        ]);

        return back()->with('success', '🏁 Absen pulang berhasil! Gaji otomatis dihitung.');
    }
}
