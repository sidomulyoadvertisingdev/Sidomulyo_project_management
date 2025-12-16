<?php

namespace App\Http\Controllers\Backend\Absensi;

use App\Http\Controllers\Controller;
use App\Models\OvertimeRequest;
use App\Models\User;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use PDF;

class OvertimeController extends Controller
{
    /**
     * Halaman daftar lembur (Admin)
     */
    public function index(Request $request)
    {
        $overtimes = OvertimeRequest::with(['user', 'approver'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.absensi.lembur.index', compact('overtimes'));
    }

    /**
     * Approve lembur
     */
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

    /**
     * Reject lembur
     */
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

    /**
     * Export PDF - Detail lembur
     */
    public function exportPdf($id)
    {
        $overtime = OvertimeRequest::with(['user', 'approver'])
            ->findOrFail($id);

        // QR Code verifikasi dokumen
        $qrContent = url('/verify/lembur/' . $overtime->id);

        $qrCode = base64_encode(
            QrCode::format('png')->size(200)->generate($qrContent)
        );

        $pdf = PDF::loadView('admin.absensi.pdf.lembur-detail', [
            'overtime'  => $overtime,
            'qrCode'    => $qrCode,

            // Signature
            'manager_name'     => 'Budi Santoso',
            'manager_jabatan'  => 'Manager Operasional',

            'hr_name'          => 'Siti Rahmawati',
            'hr_jabatan'       => 'HRD Supervisor',
        ])->setPaper('A4', 'portrait');

        return $pdf->download("Lembur-{$overtime->user->name}-{$overtime->date}.pdf");
    }

    /**
     * Export PDF - Rekap lembur bulanan semua karyawan
     */
    public function exportMonthlyPdf(Request $request)
    {
        $month = $request->month ?? date('Y-m'); // Format: 2025-01

        $overtimes = OvertimeRequest::with('user')
            ->whereRaw("DATE_FORMAT(date, '%Y-%m') = ?", [$month])
            ->orderBy('user_id')
            ->orderBy('date')
            ->get()
            ->groupBy('user_id');

        // QR Code untuk verifikasi dokumen rekap
        $qrContent = url('/verify/lembur/rekap/' . $month);

        $qrCode = base64_encode(
            QrCode::format('png')->size(200)->generate($qrContent)
        );

        $pdf = PDF::loadView('admin.absensi.pdf.rekap-lembur-bulanan', [
            'month'     => $month,
            'overtimes' => $overtimes,
            'qrCode'    => $qrCode,

            // Signature metadata
            'manager_name'     => 'Budi Santoso',
            'manager_jabatan'  => 'Manager Operasional',

            'hr_name'          => 'Siti Rahmawati',
            'hr_jabatan'       => 'HRD Supervisor',
        ])->setPaper('A4', 'landscape');

        return $pdf->download("Rekap-Lembur-$month.pdf");
    }

    /**
     * Export PDF - Rekap lembur per karyawan
     */
    public function exportUserMonthlyPdf($userId, Request $request)
    {
        $month = $request->month ?? date('Y-m');
        $user  = User::findOrFail($userId);

        $overtimes = OvertimeRequest::where('user_id', $userId)
            ->whereRaw("DATE_FORMAT(date, '%Y-%m') = ?", [$month])
            ->orderBy('date')
            ->get();

        $totalMinutes = $overtimes->sum('total_minutes');

        // QR Code untuk verifikasi dokumen individual
        $qrContent = url("/verify/lembur/{$userId}/{$month}");

        $qrCode = base64_encode(
            QrCode::format('png')->size(200)->generate($qrContent)
        );

        $pdf = PDF::loadView('admin.absensi.pdf.rekap-lembur-user', [
            'user'         => $user,
            'month'        => $month,
            'overtimes'    => $overtimes,
            'totalMinutes' => $totalMinutes,
            'qrCode'       => $qrCode,

            // Signature
            'manager_name'     => 'Budi Santoso',
            'manager_jabatan'  => 'Manager Operasional',

            'hr_name'          => 'Siti Rahmawati',
            'hr_jabatan'       => 'HRD Supervisor',
        ])->setPaper('A4', 'portrait');

        return $pdf->download("Rekap-Lembur-{$user->name}-$month.pdf");
    }
}
