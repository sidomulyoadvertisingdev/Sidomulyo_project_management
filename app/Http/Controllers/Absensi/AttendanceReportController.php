<?php

namespace App\Http\Controllers\Absensi;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class AttendanceReportController extends Controller
{
    /**
     * 📊 Tampilkan laporan absensi di halaman web
     */
    public function index(Request $request)
    {
        $from   = $request->get('from', now()->startOfMonth()->toDateString());
        $to     = $request->get('to', now()->endOfMonth()->toDateString());
        $userId = $request->get('user_id');

        $users = User::orderBy('name')->get();

        $query = Attendance::with(['user', 'user.workSchedule'])
            ->whereBetween('date', [$from, $to])
            ->orderBy('date', 'desc');

        if ($userId) {
            $query->where('user_id', $userId);
        }

        $attendances = $query->get();

        // 🔹 Perhitungan jam kerja, lembur, telat, dan gaji
        $this->processAttendanceData($attendances);

        // 🔹 Ringkasan per user
        $summary = $this->generateSummary($attendances);

        return view('absensi.laporan', compact(
            'attendances', 'summary', 'users', 'from', 'to', 'userId'
        ));
    }

    /**
     * 🧾 Export laporan ke PDF (sinkron dengan perhitungan web)
     */
    public function exportPdf(Request $request)
    {
        $from   = $request->get('from', now()->startOfMonth()->toDateString());
        $to     = $request->get('to', now()->endOfMonth()->toDateString());
        $userId = $request->get('user_id');

        $query = Attendance::with(['user', 'user.workSchedule'])
            ->whereBetween('date', [$from, $to])
            ->orderBy('date', 'desc');

        if ($userId) {
            $query->where('user_id', $userId);
        }

        $attendances = $query->get();

        // 🔹 Jalankan perhitungan yang sama seperti di index()
        $this->processAttendanceData($attendances);

        // 🔹 Buat ringkasan per user
        $summary = $this->generateSummary($attendances);

        $totalGajiSemua = $summary->sum('salary_total');

        try {
            $pdf = Pdf::loadView('absensi.laporan_pdf', [
                'attendances' => $attendances,
                'summary' => $summary,
                'from' => $from,
                'to' => $to,
                'totalGajiSemua' => $totalGajiSemua,
            ])->setPaper('a4', 'landscape');

            return $pdf->download('laporan-absensi-' . now()->format('Ymd_His') . '.pdf');
        } catch (\Exception $e) {
            return back()->with('error', '❌ Gagal membuat PDF: ' . $e->getMessage());
        }
    }

    /**
     * 🔧 Proses perhitungan jam kerja, lembur, telat, dan gaji
     */
    private function processAttendanceData($attendances)
    {
        foreach ($attendances as $a) {
            $a->late_minutes = 0;
            $a->work_hours = 0;
            $a->overtime_hours = 0;
            $a->daily_salary = 0;
            $a->overtime_salary = 0;
            $a->deduction_salary = 0;
            $a->total_salary = 0;

            $user = $a->user;
            if (!$user) continue;

            $schedule = $user->workSchedule;
            $hourlyRate = $user->hourly_rate ?? $schedule?->hourly_rate ?? 0;
            $overtimeRate = $schedule?->overtime_rate ?? ($hourlyRate * 1.5);
            $maxHours = $schedule?->max_hours ?? 8;

            $checkIn = $a->check_in ? Carbon::parse($a->check_in) : null;
            $checkOut = $a->check_out ? Carbon::parse($a->check_out) : null;

            // ⏱️ Hitung jam kerja aktual
            if ($checkIn && $checkOut) {
                $a->work_hours = round($checkOut->diffInMinutes($checkIn) / 60, 2);
            }

            // 🚨 Hitung keterlambatan
            if ($checkIn && $schedule) {
                $start = Carbon::parse($schedule->start_time);
                if ($checkIn->gt($start)) {
                    $a->late_minutes = $start->diffInMinutes($checkIn);
                    $lateHours = $a->late_minutes / 60;
                    $a->deduction_salary = round($hourlyRate * $lateHours, 2);
                }
            }

            // ⏰ Hitung lembur
            if ($checkOut && $schedule) {
                $end = Carbon::parse($schedule->end_time);
                if ($checkOut->gt($end)) {
                    $a->overtime_hours = round($checkOut->diffInMinutes($end) / 60, 2);
                }
            }

            // 💰 Gaji harian & lembur
            $normalHours = min($a->work_hours, $maxHours);
            $a->daily_salary = round($normalHours * $hourlyRate, 2);
            $a->overtime_salary = round($a->overtime_hours * $overtimeRate, 2);

            // 🧾 Total bersih (setelah potongan)
            $a->total_salary = max(0, $a->daily_salary + $a->overtime_salary - $a->deduction_salary);
        }
    }

    /**
     * 📊 Hitung ringkasan per user
     */
    private function generateSummary($attendances)
    {
        return $attendances->groupBy('user_id')->map(function ($rows) {
            return [
                'days'             => $rows->count(),
                'late_minutes'     => $rows->sum('late_minutes'),
                'overtime_hours'   => $rows->sum('overtime_hours'),
                'overtime_pay'     => $rows->sum('overtime_salary'),
                'deduction_total'  => $rows->sum('deduction_salary'),
                'salary_total'     => $rows->sum('total_salary'),
            ];
        });
    }
}
