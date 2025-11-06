<?php

namespace App\Http\Controllers\Api\Reseller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductReseller;
use App\Enums\RoleEnum;

class ProductResellerController extends Controller
{
    /**
     * 🔹 Menampilkan daftar produk reseller
     * Hanya untuk user dengan role Reseller atau Super Admin
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Normalisasi role agar tidak case-sensitive
        $userRole = ucwords(strtolower($user?->role));

        // Validasi akses berdasarkan RoleEnum
        if (
            !$user || 
            !in_array($userRole, [RoleEnum::RESELLER, RoleEnum::SUPER_ADMIN])
        ) {
            return response()->json([
                'message' => 'Akses ditolak. Produk ini hanya untuk Reseller dan Super Admin.'
            ], 403);
        }

        $products = ProductReseller::with('category')
            ->where('active', true)
            ->latest()
            ->paginate(20);

        // ✅ Tambahkan URL gambar agar bisa diakses di frontend
        $products->getCollection()->transform(function ($product) {
            $product->image_url = $product->image
                ? asset($product->image) // dari public/storage
                : asset('no-image.png');
            return $product;
        });

        return response()->json([
            'message' => 'Daftar produk reseller',
            'data' => $products
        ]);
    }

    /**
     * 🔹 Menampilkan detail produk reseller berdasarkan slug
     * Hanya untuk user dengan role Reseller atau Super Admin
     */
    public function show(Request $request, $slug)
    {
        $user = $request->user();

        $userRole = ucwords(strtolower($user?->role));

        if (
            !$user ||
            !in_array($userRole, [RoleEnum::RESELLER, RoleEnum::SUPER_ADMIN])
        ) {
            return response()->json([
                'message' => 'Akses ditolak. Produk ini hanya untuk Reseller dan Super Admin.'
            ], 403);
        }

        $product = ProductReseller::with('category')
            ->where('slug', $slug)
            ->where('active', true)
            ->first();

        if (!$product) {
            return response()->json([
                'message' => 'Produk tidak ditemukan.'
            ], 404);
        }

        // ✅ Tambahkan URL gambar agar tampil di frontend
        $product->image_url = $product->image
            ? asset($product->image)
            : asset('no-image.png');

        return response()->json([
            'message' => 'Detail produk reseller',
            'data' => $product
        ]);
    }
}
