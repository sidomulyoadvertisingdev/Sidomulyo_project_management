<?php

namespace App\Http\Controllers\Payroll;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\OvertimeRequest;
use Illuminate\Support\Str;
use PDF;

class SlipGajiController extends Controller
{
    /**
     * ================================
     *  LIST KARYAWAN (PAGINATED)
     * ================================
     */
    public function index()
    {
        // Karyawan harus Paginator supaya ->links() tidak error
        $employees = User::orderBy('name')->paginate(10);

        return view('admin.payroll.slip.index', compact('employees'));
    }

    /**
     * ================================
     *  HALAMAN INPUT BULAN PER USER
     * ================================
     */
    public function generate($userId)
    {
        $user = User::findOrFail($userId);

        return view('admin.payroll.slip.generate', compact('user'));
    }

    /**
     * ==========================================
     *  EXPORT PDF SLIP GAJI 1 USER PER BULAN
     * ==========================================
     */
    public function exportPdf($userId, Request $request)
    {
        $user = User::findOrFail($userId);
        $month = $request->get('month', date('Y-m'));

        // Gaji pokok
        $salary = $user->salary ?? 0;

        // Hitung lembur bulan tersebut
        $totalMinutes = OvertimeRequest::where('user_id', $user->id)
            ->whereRaw("DATE_FORMAT(date, '%Y-%m') = ?", [$month])
            ->sum('total_minutes');

        $overtimeHours = round($totalMinutes / 60, 2);
        $rate = config('payroll.overtime_rate_per_hour', 15000);
        $overtimePay = $overtimeHours * $rate;

        // Total gaji
        $totalSalary = $salary + $overtimePay;

        $data = [
            'user'             => $user,
            'month'            => $month,
            'salary'           => $salary,
            'overtime_minutes' => $totalMinutes,
            'overtime_hours'   => $overtimeHours,
            'overtime_pay'     => $overtimePay,
            'total_salary'     => $totalSalary,
        ];

        $pdf = PDF::loadView('admin.payroll.slip.pdf', $data)
                  ->setPaper('A4', 'portrait');

        $filename = "Slip-" . Str::slug($user->name) . "-" . $month . ".pdf";

        return $pdf->download($filename);
    }

    /**
     * ====================================================
     *  HALAMAN REKAP SLIP GAJI (PAGINATED)
     * ====================================================
     */
    public function rekapIndex(Request $request)
    {
        $month = $request->get('month', date('Y-m'));

        // Bahan utama paginator
        $employeesPaginator = User::orderBy('name')->paginate(10);

        // Koleksi data diganti dengan data hasil kalkulasi
        $mapped = $employeesPaginator->getCollection()->map(function ($u) use ($month) {

            $salary = $u->salary ?? 0;

            // Hitung lembur
            $totalMinutes = OvertimeRequest::where('user_id', $u->id)
                ->whereRaw("DATE_FORMAT(date, '%Y-%m') = ?", [$month])
                ->sum('total_minutes');

            $overtimeHours = round($totalMinutes / 60, 2);
            $rate = config('payroll.overtime_rate_per_hour', 15000);
            $overtimePay = $overtimeHours * $rate;

            // Tambahkan attribute sementara
            $u->salary_display = $salary;
            $u->overtime_hours = $overtimeHours;
            $u->overtime_pay   = $overtimePay;
            $u->total_pay      = $salary + $overtimePay;

            return $u;
        });

        // Replace koleksi paginator
        $employeesPaginator->setCollection($mapped);

        return view('admin.payroll.slip.rekap', [
            'employees' => $employeesPaginator,
            'month'     => $month,
        ]);
    }

    /**
     * ====================================================
     *  EXPORT PDF REKAP SEMUA SLIP GAJI
     * ====================================================
     */
    public function rekapPdf(Request $request)
    {
        $month = $request->get('month', date('Y-m'));

        // Tidak pakai pagination pada PDF
        $employees = User::orderBy('name')->get()->map(function ($u) use ($month) {

            $salary = $u->salary ?? 0;

            $totalMinutes = OvertimeRequest::where('user_id', $u->id)
                ->whereRaw("DATE_FORMAT(date, '%Y-%m') = ?", [$month])
                ->sum('total_minutes');

            $overtimeHours = round($totalMinutes / 60, 2);
            $rate = config('payroll.overtime_rate_per_hour', 15000);
            $overtimePay = $overtimeHours * $rate;

            $u->salary_display = $salary;
            $u->overtime_hours = $overtimeHours;
            $u->overtime_pay   = $overtimePay;
            $u->total_pay      = $salary + $overtimePay;

            return $u;
        });

        $pdf = PDF::loadView('admin.payroll.slip.rekap_pdf', [
            'employees' => $employees,
            'month'     => $month,
        ])->setPaper('A4', 'landscape');

        return $pdf->download("Rekap-Slip-$month.pdf");
    }
}
