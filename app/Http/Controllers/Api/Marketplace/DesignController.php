<?php

namespace App\Http\Controllers\Api\Marketplace;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Design;

class DesignController extends Controller
{
    /**
     * 📤 Simpan hasil desain dari Canva
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'product_id' => 'nullable|exists:product_marketplaces,id',
            'canva_design_id' => 'required|string|max:255|unique:designs,canva_design_id',
            'design_name' => 'nullable|string|max:255',
            'preview_url' => 'nullable|string',
            'design_url' => 'nullable|string',
        ]);

        $design = Design::create($validated);

        return response()->json([
            'success' => true,
            'message' => '🎨 Desain berhasil disimpan!',
            'data' => $design,
        ], 201);
    }

    /**
     * 📋 Ambil semua desain milik user login
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $designs = Design::with('product')
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $designs,
        ]);
    }

    /**
     * 🔍 Lihat detail desain
     */
    public function show($id)
    {
        $design = Design::with(['user', 'product'])->find($id);

        if (!$design) {
            return response()->json([
                'success' => false,
                'message' => '❌ Desain tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $design,
        ]);
    }
}
