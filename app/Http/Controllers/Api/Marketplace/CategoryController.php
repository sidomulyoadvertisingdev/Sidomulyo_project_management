<?php

namespace App\Http\Controllers\Api\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ProductMarketplace;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * 📦 GET /api/marketplace/categories
     * Ambil semua kategori marketplace
     */
    public function index()
    {
        $categories = Category::select('id', 'name', 'slug', 'icon')
            ->orderBy('name')
            ->get()
            ->map(function ($cat) {
                return [
                    'id' => $cat->id,
                    'name' => $cat->name,
                    'slug' => $cat->slug,
                    'icon_url' => $cat->icon_url, // otomatis dari accessor di model
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Daftar kategori berhasil dimuat.',
            'data' => $categories,
        ]);
    }

    /**
     * 🧩 GET /api/marketplace/categories/{slug}/products
     * Ambil semua produk berdasarkan kategori (slug)
     */
    public function productsByCategory(string $slug)
    {
        // 🔍 Cari kategori berdasarkan slug
        $category = Category::where('slug', trim($slug))->first();

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => '❌ Kategori tidak ditemukan.',
            ], 404);
        }

        // 📦 Ambil produk berdasarkan kategori
        $products = ProductMarketplace::with(['images', 'variants', 'category'])
            ->where('category_id', $category->id)
            ->where('active', true)
            ->latest()
            ->paginate(10);

        // 🧱 Transform hasil agar frontend ringan
        $transformedProducts = $products->getCollection()->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'description' => $product->description ?? null,
                'price' => (int) $product->price,
                'stock' => (int) $product->stock,
                'active' => (bool) $product->active,
                'image_url' => $product->image
                    ? asset($product->image)
                    : asset('no-image.png'),
                'gallery' => $product->images?->map(fn($img) => asset($img->image)) ?? [],
                'variants' => $product->variants?->map(fn($v) => [
                    'id' => $v->id,
                    'name' => $v->name,
                    'price' => (int) $v->price,
                    'stock' => (int) $v->stock,
                ]) ?? [],
            ];
        });

        // Set ulang koleksi agar pagination tetap berfungsi
        $products->setCollection($transformedProducts);

        // ✅ Kembalikan hasil
        return response()->json([
            'success' => true,
            'message' => $products->isEmpty()
                ? 'Belum ada produk dalam kategori ini.'
                : 'Produk dalam kategori berhasil dimuat.',
            'category' => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'icon_url' => $category->icon_url,
            ],
            'data' => $products,
        ]);
    }
}
