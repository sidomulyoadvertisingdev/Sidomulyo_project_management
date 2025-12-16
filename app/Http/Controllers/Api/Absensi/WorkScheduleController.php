<?php

namespace App\Http\Controllers\Api\Absensi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WorkSchedule;
use App\Models\User;

class WorkScheduleController extends Controller
{
    /**
     * =========================================================
     * 📌 GET JADWAL KERJA USER LOGIN
     * Endpoint: GET /api/me/work-schedule
     * =========================================================
     */
    public function mine(Request $request)
    {
        $user = $request->user();

        $schedule = WorkSchedule::where("user_id", $user->id)
            ->where("active", true)
            ->first();

        if (!$schedule) {
            return response()->json([
                "success" => false,
                "message" => "Jadwal kerja belum diatur oleh admin.",
                "data"    => null
            ], 200);
        }

        return response()->json([
            "success" => true,
            "message" => "Jadwal kerja ditemukan.",
            "data"    => [
                "start_time"  => $schedule->time_in,     // 🔥 FIX
                "end_time"    => $schedule->time_out,    // 🔥 FIX
                "break_start" => $schedule->break_start,
                "break_end"   => $schedule->break_end,
                "shift_name"  => $schedule->shift_name,  // optional
            ]
        ], 200);
    }


    /**
     * =========================================================
     * 📌 ADMIN — LIST JADWAL SEMUA USER
     * Endpoint: GET /api/work-schedules
     * =========================================================
     */
    public function index()
    {
        $schedules = WorkSchedule::with("user")
            ->orderBy("user_id")
            ->get();

        return response()->json([
            "success" => true,
            "data"    => $schedules
        ], 200);
    }


    /**
     * =========================================================
     * 📌 ADMIN — CREATE JADWAL KERJA
     * Endpoint: POST /api/work-schedules
     * =========================================================
     */
    public function store(Request $request)
    {
        $request->validate([
            "user_id"     => "required|exists:users,id",
            "time_in"     => "required",
            "time_out"    => "required",
            "break_start" => "nullable",
            "break_end"   => "nullable",
            "shift_name"  => "nullable|string",
        ]);

        // Cegah duplikasi jadwal user
        if (WorkSchedule::where("user_id", $request->user_id)->exists()) {
            return response()->json([
                "success" => false,
                "message" => "Karyawan sudah memiliki jadwal. Gunakan update."
            ], 409);
        }

        $schedule = WorkSchedule::create([
            "user_id"     => $request->user_id,
            "shift_name"  => $request->shift_name,
            "time_in"     => $request->time_in,
            "time_out"    => $request->time_out,
            "break_start" => $request->break_start,
            "break_end"   => $request->break_end,
            "active"      => true,
        ]);

        return response()->json([
            "success" => true,
            "message" => "Jadwal kerja berhasil dibuat.",
            "data"    => $schedule
        ], 201);
    }


    /**
     * =========================================================
     * 📌 ADMIN — UPDATE JADWAL KERJA
     * Endpoint: PUT /api/work-schedules/{id}
     * =========================================================
     */
    public function update(Request $request, $id)
    {
        $schedule = WorkSchedule::findOrFail($id);

        $request->validate([
            "time_in"     => "required",
            "time_out"    => "required",
            "break_start" => "nullable",
            "break_end"   => "nullable",
            "shift_name"  => "nullable|string",
        ]);

        $schedule->update([
            "shift_name"  => $request->shift_name,
            "time_in"     => $request->time_in,
            "time_out"    => $request->time_out,
            "break_start" => $request->break_start,
            "break_end"   => $request->break_end,
        ]);

        return response()->json([
            "success" => true,
            "message" => "Jadwal kerja berhasil diperbarui.",
            "data"    => $schedule
        ], 200);
    }


    /**
     * =========================================================
     * 📌 ADMIN — DELETE JADWAL KERJA
     * Endpoint: DELETE /api/work-schedules/{id}
     * =========================================================
     */
    public function destroy($id)
    {
        $schedule = WorkSchedule::findOrFail($id);
        $schedule->delete();

        return response()->json([
            "success" => true,
            "message" => "Jadwal kerja berhasil dihapus."
        ], 200);
    }
}
