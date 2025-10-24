<?php

namespace App\Http\Controllers\Api\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Support\Facades\File;

class CategoryController extends Controller
{
    /**
     * 📦 GET /api/marketplace/category
     * Ambil semua kategori beserta URL ikon lengkap
     */
    public function index()
    {
        $categories = Category::orderBy('name', 'asc')->get()->map(function ($category) {
            $iconPath = $category->icon ? public_path('storage/icons/' . $category->icon) : null;

            // ✅ Gunakan URL asset() jika file benar-benar ada
            $iconUrl = ($iconPath && File::exists($iconPath))
                ? asset('storage/icons/' . $category->icon)
                : asset('images/default-category.png');

            return [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'icon_url' => $iconUrl,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Daftar kategori berhasil dimuat.',
            'data' => $categories,
        ]);
    }

    /**
     * 📂 GET /api/marketplace/category/{id}
     * Detail kategori
     */
    public function show($id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tidak ditemukan.',
            ], 404);
        }

        $iconPath = $category->icon ? public_path('storage/icons/' . $category->icon) : null;

        $iconUrl = ($iconPath && File::exists($iconPath))
            ? asset('storage/icons/' . $category->icon)
            : asset('images/default-category.png');

        return response()->json([
            'success' => true,
            'message' => 'Detail kategori berhasil dimuat.',
            'data' => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'icon_url' => $iconUrl,
            ],
        ]);
    }
}
