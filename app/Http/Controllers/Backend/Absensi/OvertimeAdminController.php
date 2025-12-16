<?php

namespace App\Http\Controllers\Backend\Absensi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OvertimeRequest;
use App\Models\User;
use PDF;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class OvertimeAdminController extends Controller
{
    /** LIST LEMBUR */
    public function index(Request $request)
    {
        $overtimes = OvertimeRequest::with('user', 'approver')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.absensi.lembur.index', compact('overtimes'));
    }

    /** APPROVE */
    public function approve($id)
    {
        $overtime = OvertimeRequest::findOrFail($id);

        $overtime->update([
            'status'      => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Lembur berhasil disetujui.');
    }

    /** REJECT */
    public function reject($id)
    {
        $overtime = OvertimeRequest::findOrFail($id);

        $overtime->update([
            'status'      => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Lembur berhasil ditolak.');
    }

    /** EXPORT DETAIL PDF */
    public function exportPdf($id)
    {
        $overtime = OvertimeRequest::with('user', 'approver')->findOrFail($id);

        $qrContent = url('/verify/lembur/' . $overtime->id);

        $qrCode = base64_encode(
            QrCode::format('png')->size(200)->generate($qrContent)
        );

        $pdf = PDF::loadView('admin.absensi.pdf.lembur-detail', [
            'overtime' => $overtime,
            'qrCode'   => $qrCode,
            'manager_name' => 'Budi Santoso',
            'manager_jabatan' => 'Manager Operasional',
            'hr_name' => 'Siti Rahmawati',
            'hr_jabatan' => 'HRD Supervisor',
        ])->setPaper('A4', 'portrait');

        return $pdf->download("Lembur-{$overtime->user->name}-{$overtime->date}.pdf");
    }

    /** PAGE REKAP LEMBUR */
    public function rekapIndex()
    {
        $users = User::orderBy('name')->get();
        return view('admin.absensi.lembur.rekap', compact('users'));
    }

    /** EXPORT REKAP BULANAN PDF */
    public function exportMonthlyPdf(Request $request)
    {
        $month = $request->month ?? date('Y-m');

        $overtimes = OvertimeRequest::with('user')
            ->whereRaw("DATE_FORMAT(date, '%Y-%m') = ?", [$month])
            ->orderBy('user_id')
            ->orderBy('date')
            ->get()
            ->groupBy('user_id');

        $qrCode = base64_encode(
            QrCode::format('png')->size(200)->generate(url('/verify/lembur/rekap/' . $month))
        );

        $pdf = PDF::loadView('admin.absensi.pdf.rekap-lembur-bulanan', [
            'month'     => $month,
            'overtimes' => $overtimes,
            'qrCode'    => $qrCode,
            'manager_name' => 'Budi Santoso',
            'manager_jabatan' => 'Manager Operasional',
            'hr_name' => 'Siti Rahmawati',
            'hr_jabatan' => 'HRD Supervisor',
        ])->setPaper('A4', 'landscape');

        return $pdf->download("Rekap-Lembur-$month.pdf");
    }

    /** REKAP PER USER PDF */
    public function exportUserMonthlyPdf($userId, Request $request)
    {
        $month = $request->month ?? date('Y-m');
        $user = User::findOrFail($userId);

        $overtimes = OvertimeRequest::where('user_id', $userId)
            ->whereRaw("DATE_FORMAT(date, '%Y-%m') = ?", [$month])
            ->orderBy('date')
            ->get();

        $totalMinutes = $overtimes->sum('total_minutes');

        $qrCode = base64_encode(
            QrCode::format('png')->size(200)->generate(url("/verify/lembur/$userId/$month"))
        );

        $pdf = PDF::loadView('admin.absensi.pdf.rekap-lembur-user', [
            'user'         => $user,
            'month'        => $month,
            'overtimes'    => $overtimes,
            'totalMinutes' => $totalMinutes,
            'qrCode'       => $qrCode,
            'manager_name' => 'Budi Santoso',
            'manager_jabatan' => 'Manager Operasional',
            'hr_name'      => 'Siti Rahmawati',
            'hr_jabatan'   => 'HRD Supervisor',
        ])->setPaper('A4', 'portrait');

        return $pdf->download("Rekap-Lembur-{$user->name}-$month.pdf");
    }
}
