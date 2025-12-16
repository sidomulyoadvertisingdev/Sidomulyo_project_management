<?php

namespace App\Http\Controllers\Backend\Absensi;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Attendance;
use App\Models\Violation;

class DashboardController extends Controller
{
    public function index()
    {
        // === STATISTIK UTAMA ===
        $stats = [
            'total_users' => User::count(),
            'total_attendance_today' => Attendance::whereDate('created_at', today())->count(),
            'total_violations' => Violation::count(),
        ];

        // === DATA ABSENSI TERBARU ===
        $recentAttendances = Attendance::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // === DATA PELANGGARAN TERBARU ===
        $recentViolations = Violation::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.absensi.dashboard', [
            'stats'             => $stats,
            'recentAttendances' => $recentAttendances,
            'recentViolations'  => $recentViolations,
        ]);
    }
}
