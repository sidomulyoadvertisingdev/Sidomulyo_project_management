<?php

namespace App\Http\Controllers\Backend\Absensi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\User;
use PDF;

class AbsensiController extends Controller
{
    /**
     * =========================
     * PAGE: DATA ABSENSI ADMIN
     * =========================
     */
    public function index(Request $request)
    {
        // Jika DataTables AJAX
        if ($request->ajax()) {

            $query = Attendance::with('user')
                ->orderBy('created_at', 'desc');

            // Filter nama
            if ($request->search) {
                $query->whereHas('user', function ($u) use ($request) {
                    $u->where('name', 'like', "%{$request->search}%");
                });
            }

            // Filter tanggal
            if ($request->date) {
                $query->whereDate('created_at', $request->date);
            }

            $total = $query->count();

            $data = $query->skip($request->start)
                          ->take($request->length)
                          ->get();

            // Format kolom check-in / out dll
            return response()->json([
                "draw"            => intval($request->draw),
                "recordsTotal"    => $total,
                "recordsFiltered" => $total,
                "data"            => $data->map(function ($a) {
                    return [
                        'name'   => $a->user->name ?? '-',
                        'check_in'  => $a->check_in_at ? $a->check_in_at->format('H:i') : '-',
                        'break_start' => $a->break_start_at ? $a->break_start_at->format('H:i') : '-',
                        'break_end'   => $a->break_end_at ? $a->break_end_at->format('H:i') : '-',
                        'check_out'   => $a->check_out_at ? $a->check_out_at->format('H:i') : '-',
                        'date'   => $a->created_at->format('Y-m-d'),
                        'action' => '<a href="'.route('admin.absensi.detail', $a->id).'" class="btn btn-sm btn-primary">Detail</a>'
                    ];
                })
            ]);
        }

        return view('admin.absensi.data');
    }


    /**
     * =========================
     * PAGE: DETAIL ABSENSI
     * =========================
     */
    public function show($id)
    {
        $attendance = Attendance::with('user')->findOrFail($id);

        // Riwayat absensi user
        $history = Attendance::where('user_id', $attendance->user_id)
                            ->orderBy('created_at', 'desc')
                            ->limit(10)
                            ->get();

        return view('admin.absensi.detail', compact('attendance', 'history'));
    }


    /**
     * =========================
     * EXPORT PDF DETAIL ABSENSI
     * =========================
     */
    public function exportPdf($id)
    {
        $attendance = Attendance::with('user')->findOrFail($id);

        $pdf = PDF::loadView('admin.absensi.pdf.detail', [
            'attendance' => $attendance,
        ])->setPaper('A4', 'portrait');

        return $pdf->download("Absensi-{$attendance->user->name}-{$attendance->created_at->format('Y-m-d')}.pdf");
    }


    /**
     * =========================
     * EXPORT PDF REKAP BULANAN
     * =========================
     */
    public function exportMonthlyPdf(Request $request)
    {
        $month = $request->month ?? date('Y-m');

        $attendances = Attendance::with('user')
            ->whereRaw("DATE_FORMAT(created_at, '%Y-%m') = ?", [$month])
            ->orderBy('user_id')
            ->orderBy('created_at')
            ->get()
            ->groupBy('user_id');

        $pdf = PDF::loadView('admin.absensi.pdf.rekap-bulanan', [
            'month'       => $month,
            'attendances' => $attendances,
        ])->setPaper('A4', 'landscape');

        return $pdf->download("Rekap-Absensi-$month.pdf");
    }


    /**
     * ================================================
     * EXPORT PDF REKAP PER USER TANPA QR (NO IMAGICK)
     * ================================================
     */
    public function exportUserMonthlyPdf($userId, Request $request)
    {
        $month = $request->month ?? date('Y-m');
        $user  = User::findOrFail($userId);

        $attendances = Attendance::where('user_id', $userId)
            ->whereRaw("DATE_FORMAT(created_at, '%Y-%m') = ?", [$month])
            ->orderBy('created_at')
            ->get();

        // QR dihapus karena harus tanpa Imagick
        $pdf = PDF::loadView('admin.absensi.pdf.rekap-user', [
            'user'        => $user,
            'month'       => $month,
            'attendances' => $attendances,
        ])->setPaper('A4', 'portrait');

        return $pdf->download("Rekap-Absensi-{$user->name}-$month.pdf");
    }
}
