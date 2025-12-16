<?php

namespace App\Http\Controllers\Api\Absensi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\WorkSchedule;
use Illuminate\Support\Facades\Storage;

class AttendanceController extends Controller
{
    /* ==========================================================
       🔥 HELPER — Simpan Foto Base64
    ========================================================== */
    private function savePhoto($base64)
    {
        if (!$base64) return null;

        $base64 = preg_replace('#^data:image/\w+;base64,#i', '', $base64);
        $imageData = base64_decode($base64);

        $fileName = "attendance/" . uniqid() . ".jpg";
        Storage::disk('public')->put($fileName, $imageData);

        return $fileName;
    }

    /* ==========================================================
       📌 GENERIC ABSENSI HANDLER
       Dipakai check-in, check-out, break-start, break-end
    ========================================================== */
    private function saveAttendance(Request $request, $type, $rules = [])
    {
        $user = $request->user();

        $request->validate(array_merge([
            "latitude"  => "required|numeric",
            "longitude" => "required|numeric",
            "photo"     => "required",
        ], $rules));

        // simpan foto selfie
        $path = $this->savePhoto($request->photo);

        // simpan di DB
        $att = Attendance::create([
            "user_id"   => $user->id,
            "type"      => $type,
            "latitude"  => $request->latitude,
            "longitude" => $request->longitude,
            "accuracy"  => $request->accuracy ?? null,
            "photo"     => $path,
            "status"    => "success",
            "notes"     => $request->notes,
        ]);

        return [
            "success" => true,
            "message" => ucfirst(str_replace("_", " ", $type)) . " berhasil.",
            "data"    => $att
        ];
    }

    /* ==========================================================
       📌 CHECK IN
    ========================================================== */
    public function checkIn(Request $request)
    {
        $user = $request->user();

        // sudah check in?
        $already = Attendance::where("user_id", $user->id)
            ->where("type", "checkin")
            ->whereDate("created_at", now())
            ->first();

        if ($already) {
            return response()->json([
                "success" => false,
                "message" => "Anda sudah check-in hari ini."
            ], 409);
        }

        return response()->json($this->saveAttendance($request, "checkin"));
    }

    /* ==========================================================
       📌 CHECK OUT
    ========================================================== */
    public function checkOut(Request $request)
    {
        $user = $request->user();

        // belum check in?
        $checkIn = Attendance::where("user_id", $user->id)
            ->where("type", "checkin")
            ->whereDate("created_at", now())
            ->first();

        if (!$checkIn) {
            return response()->json([
                "success" => false,
                "message" => "Anda belum check-in."
            ], 400);
        }

        // sudah check out?
        $already = Attendance::where("user_id", $user->id)
            ->where("type", "checkout")
            ->whereDate("created_at", now())
            ->first();

        if ($already) {
            return response()->json([
                "success" => false,
                "message" => "Anda sudah check-out."
            ], 409);
        }

        return response()->json($this->saveAttendance($request, "checkout"));
    }

    /* ==========================================================
       📌 BREAK START
    ========================================================== */
    public function breakStart(Request $request)
    {
        $user = $request->user();

        $already = Attendance::where("user_id", $user->id)
            ->where("type", "break_start")
            ->whereDate("created_at", now())
            ->first();

        if ($already) {
            return response()->json([
                "success" => false,
                "message" => "Anda sudah mulai istirahat."
            ], 409);
        }

        return response()->json($this->saveAttendance($request, "break_start"));
    }

    /* ==========================================================
       📌 BREAK END
    ========================================================== */
    public function breakEnd(Request $request)
    {
        $user = $request->user();

        // belum break start?
        $start = Attendance::where("user_id", $user->id)
            ->where("type", "break_start")
            ->whereDate("created_at", now())
            ->first();

        if (!$start) {
            return response()->json([
                "success" => false,
                "message" => "Anda belum mulai istirahat."
            ], 400);
        }

        return response()->json($this->saveAttendance($request, "break_end"));
    }

    /* ==========================================================
       📌 HISTORY
    ========================================================== */
    public function history(Request $request)
    {
        $data = Attendance::where("user_id", $request->user()->id)
            ->orderBy("created_at", "desc")
            ->get();

        return response()->json([
            "success" => true,
            "data"    => $data
        ]);
    }

    public function show($id)
    {
        return response()->json([
            "success" => true,
            "data"    => Attendance::findOrFail($id)
        ]);
    }
}
