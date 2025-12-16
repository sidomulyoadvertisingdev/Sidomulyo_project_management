<?php

namespace App\Http\Controllers\Api\Absensi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Attendance;
use App\Models\Violation;
use App\Models\SuratPeringatan;

class DashboardController extends Controller
{
    /**
     * GET /api/dashboard/stats
     * Ringkasan angka untuk dashboard
     */
    public function stats(Request $request)
    {
        $user = $request->user();

        // security: only roles allowed to view full dashboard
        $allowedForFull = in_array($user->role, ['owner','admin','kepala_produksi']);

        // Date ranges
        $now = Carbon::now();
        $startOfToday = $now->copy()->startOfDay();
        $startOfWeek = $now->copy()->startOfWeek(); // Monday default in Carbon (config dependent)
        $startOfMonth = $now->copy()->startOfMonth();

        // Attendance counts
        $attendanceToday = Attendance::whereBetween('time', [$startOfToday, $now])->count();
        $attendanceWeek = Attendance::whereBetween('time', [$startOfWeek, $now])->count();
        $attendanceMonth = Attendance::whereBetween('time', [$startOfMonth, $now])->count();

        // Pelanggaran counts by period
        $violationsToday = Violation::whereBetween('date', [$startOfToday, $now])->count();
        $violationsWeek = Violation::whereBetween('date', [$startOfWeek, $now])->count();
        $violationsMonth = Violation::whereBetween('date', [$startOfMonth, $now])->count();

        // SP summary by level
        $sp1 = SuratPeringatan::where('level', 'SP1')->count();
        $sp2 = SuratPeringatan::where('level', 'SP2')->count();
        $sp3 = SuratPeringatan::where('level', 'SP3')->count();

        // Breakdown attendance by status (recent)
        $attByStatus = Attendance::selectRaw('status, count(*) as total')
            ->whereBetween('time', [$startOfMonth, $now])
            ->groupBy('status')
            ->pluck('total','status');

        $result = [
            'attendance' => [
                'today' => $attendanceToday,
                'week' => $attendanceWeek,
                'month' => $attendanceMonth,
                'by_status' => $attByStatus
            ],
            'violations' => [
                'today' => $violationsToday,
                'week' => $violationsWeek,
                'month' => $violationsMonth
            ],
            'sp_summary' => [
                'SP1' => $sp1,
                'SP2' => $sp2,
                'SP3' => $sp3
            ],
        ];

        // If user is not in allowed roles, limit detail (only personal stats)
        if (! $allowedForFull) {
            // personal counts for karyawan
            $result = [
                'attendance' => [
                    'today' => Attendance::where('user_id', $user->id)->whereBetween('time', [$startOfToday, $now])->count(),
                    'week' => Attendance::where('user_id', $user->id)->whereBetween('time', [$startOfWeek, $now])->count(),
                    'month' => Attendance::where('user_id', $user->id)->whereBetween('time', [$startOfMonth, $now])->count(),
                ],
                'violations' => [
                    'personal' => Violation::where('user_id', $user->id)->whereBetween('date', [$startOfMonth, $now])->count()
                ]
            ];
        }

        return response()->json($result);
    }

    /**
     * GET /api/dashboard/recent-violations
     * list pelanggaran terbaru (admin only)
     */
    public function recentViolations(Request $request)
    {
        $this->authorize('manageSchedules');

        $perPage = (int) $request->query('per_page', 10);

        $items = Violation::with('user','surat')
            ->orderByDesc('date')
            ->paginate($perPage);

        return response()->json($items);
    }

    /**
     * GET /api/dashboard/recent-attendances
     * list absensi terbaru (admin or limited for karyawan)
     */
    public function recentAttendances(Request $request)
    {
        $user = $request->user();
        $perPage = (int) $request->query('per_page', 10);

        if (in_array($user->role, ['owner','admin','kepala_produksi'])) {
            $query = Attendance::with('user')->orderByDesc('time');
        } else {
            $query = Attendance::with('user')->where('user_id', $user->id)->orderByDesc('time');
        }

        return response()->json($query->paginate($perPage));
    }

    /**
     * GET /api/dashboard/sp-due
     * contoh: list SP yang baru dibuat dalam X hari terakhir atau belum signed
     */
    public function spDue(Request $request)
    {
        $this->authorize('manageSchedules');

        $days = (int) $request->query('days', 30);
        $since = Carbon::now()->subDays($days);

        $items = SuratPeringatan::with('violation.user')
            ->where('tanggal', '>=', $since)
            ->orderByDesc('tanggal')
            ->get();

        return response()->json($items);
    }
}
