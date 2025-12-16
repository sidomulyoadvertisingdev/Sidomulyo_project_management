<?php

namespace App\Http\Controllers\Api\Absensi;

use App\Http\Controllers\Controller;
use App\Models\Violation;
use Illuminate\Http\Request;

class PelanggaranController extends Controller
{
    /**
     * =========================================================
     * 📌 LIST PELANGGARAN USER LOGIN
     * GET /api/violations
     * =========================================================
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $violations = Violation::with(['surat'])
            ->where('user_id', $user->id)   // 🔥 PENTING
            ->orderBy('created_at', 'DESC')
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $violations
        ], 200);
    }

    /**
     * =========================================================
     * 📌 DETAIL PELANGGARAN USER
     * GET /api/violations/{id}
     * =========================================================
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();

        $violation = Violation::with(['surat'])
            ->where('id', $id)
            ->where('user_id', $user->id) // 🔐 SECURITY
            ->first();

        if (!$violation) {
            return response()->json([
                'success' => false,
                'message' => 'Data pelanggaran tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $violation
        ], 200);
    }
}
