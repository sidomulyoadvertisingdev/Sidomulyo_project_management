<?php

namespace App\Http\Controllers\Api\Absensi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OvertimeRequest;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class OvertimeController extends Controller
{
    /**
     * =====================================================
     * 📌 USER — AJUKAN LEMBUR
     * POST /api/overtime
     * =====================================================
     */
    public function store(Request $request)
    {
        $request->validate([
            "date"       => "required|date",
            "start_time" => "required",
            "end_time"   => "required",
            "reason"     => "nullable|string|max:255",
            "proof"      => "nullable", // Bisa Base64 atau file upload
        ]);

        $user = $request->user();

        /* ===============================
           HITUNG TOTAL MENIT LEMBUR
        =============================== */
        $start = Carbon::parse($request->date . " " . $request->start_time);
        $end   = Carbon::parse($request->date . " " . $request->end_time);

        if ($end->lessThanOrEqualTo($start)) {
            return response()->json([
                "success" => false,
                "message" => "Jam selesai harus lebih besar dari jam mulai."
            ], 422);
        }

        $totalMinutes = $start->diffInMinutes($end);

        /* ===============================
           SIMPAN FOTO BUKTI (Base64 / FILE)
        =============================== */
        $proofPath = null;

        // CASE 1: Jika upload berupa file (multipart)
        if ($request->hasFile('proof')) {
            $proofPath = $request->file('proof')->store('overtime_proof', 'public');
        }

        // CASE 2: Jika bukti berupa Base64
        if (!$proofPath && $request->proof) {
            $proofPath = $this->saveBase64Image($request->proof);
        }

        /* ===============================
           SIMPAN DATA KE DATABASE
        =============================== */
        $overtime = OvertimeRequest::create([
            "user_id"       => $user->id,
            "date"          => $request->date,
            "start_time"    => $request->start_time,
            "end_time"      => $request->end_time,
            "total_minutes" => $totalMinutes,
            "reason"        => $request->reason,
            "proof"         => $proofPath,
            "status"        => "pending",
        ]);

        return response()->json([
            "success" => true,
            "message" => "Pengajuan lembur berhasil disimpan.",
            "data"    => $overtime
        ], 201);
    }


    /**
     * =====================================================
     * 📌 USER — RIWAYAT LEMBUR
     * GET /api/overtime/history
     * =====================================================
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $data = OvertimeRequest::where("user_id", $user->id)
            ->orderBy("id", "DESC")
            ->get();

        return response()->json([
            "success" => true,
            "data"    => $data
        ]);
    }


    /**
     * =====================================================
     * 📌 DETAIL LEMBUR PER ID
     * GET /api/overtime/{id}
     * =====================================================
     */
    public function show($id, Request $request)
    {
        $overtime = OvertimeRequest::where("user_id", $request->user()->id)
            ->where("id", $id)
            ->firstOrFail();

        return response()->json([
            "success" => true,
            "data"    => $overtime
        ]);
    }


    /**
     * =====================================================
     * 📌 FUNGSI SIMPAN FILE BASE64 KE STORAGE
     * =====================================================
     */
    private function saveBase64Image($base64)
    {
        if (preg_match('/^data:image\/(\w+);base64,/', $base64, $type)) {
            $extension = strtolower($type[1]);
            $base64 = substr($base64, strpos($base64, ',') + 1);
            $base64 = base64_decode($base64);

            $fileName = 'overtime_proof/' . uniqid() . '.' . $extension;
            Storage::disk('public')->put($fileName, $base64);

            return $fileName;
        }

        return null;
    }
}
