<?php

namespace App\Http\Controllers\Api\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\ProductMarketplace;
use App\Models\ProductMarketplaceVariant;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProductMarketplaceController extends Controller
{
    /**
     * 🧱 GET /api/marketplace/products
     * Ambil semua produk marketplace (pagination)
     */
    public function index()
    {
        $products = ProductMarketplace::with(['category', 'images', 'variants'])
            ->latest()
            ->paginate(10);

        $products->getCollection()->transform(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'description' => $product->description,
                'price' => (int) $product->price,
                'stock' => $product->stock,
                'active' => (bool) $product->active,
                'specifications' => $product->specifications,
                'image_url' => $product->image ? asset($product->image) : asset('no-image.png'),
                'gallery' => $product->images->map(fn($img) => asset($img->image)),
                'category' => $product->category ? [
                    'id' => $product->category->id,
                    'name' => $product->category->name,
                ] : null,
                'variants' => $product->variants->map(fn($v) => [
                    'id' => $v->id,
                    'name' => $v->name,
                    'price' => (int) $v->price,
                    'stock' => $v->stock,
                ]),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $products,
        ]);
    }

    /**
     * 🧩 GET /api/marketplace/products/{id}
     */
    public function show($id)
    {
        $product = ProductMarketplace::with(['category', 'images', 'variants'])->find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'description' => $product->description,
                'price' => (int) $product->price,
                'stock' => $product->stock,
                'active' => (bool) $product->active,
                'specifications' => $product->specifications,
                'image_url' => $product->image ? asset($product->image) : asset('no-image.png'),
                'gallery' => $product->images->map(fn($img) => asset($img->image)),
                'category' => $product->category ? [
                    'id' => $product->category->id,
                    'name' => $product->category->name,
                ] : null,
                'variants' => $product->variants->map(fn($v) => [
                    'id' => $v->id,
                    'name' => $v->name,
                    'price' => (int) $v->price,
                    'stock' => $v->stock,
                ]),
            ],
        ]);
    }

    /**
     * 🆕 POST /api/marketplace/products
     * Tambah produk baru dengan varian
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'            => 'required|string|max:255',
            'category_id'     => 'nullable|exists:categories,id',
            'description'     => 'nullable|string',
            'specifications'  => 'nullable',
            'price'           => 'required|numeric|min:0',
            'stock'           => 'required|integer|min:0',
            'active'          => 'boolean',
            'variants'        => 'nullable|array',
            'variants.*.name' => 'nullable|string|max:100',
            'variants.*.price'=> 'nullable|numeric|min:0',
            'variants.*.stock'=> 'nullable|integer|min:0',
            'image'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'gallery.*'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Decode spesifikasi JSON jika dikirim string
        $specifications = $request->specifications;
        if (is_string($specifications)) {
            $decoded = json_decode($specifications, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $specifications = $decoded;
            }
        }

        $destination = public_path('storage/marketplace/products');
        if (!File::exists($destination)) {
            File::makeDirectory($destination, 0755, true);
        }

        // ✅ Upload foto utama
        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = uniqid() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move($destination, $fileName);
            $imagePath = "storage/marketplace/products/{$fileName}";
        }

        // ✅ Simpan produk utama
        $product = ProductMarketplace::create([
            'category_id'    => $request->category_id,
            'name'           => $request->name,
            'slug'           => Str::slug($request->name) . '-' . uniqid(),
            'description'    => $request->description,
            'specifications' => $specifications,
            'price'          => (int) $request->price,
            'stock'          => $request->stock,
            'active'         => $request->boolean('active', true),
            'image'          => $imagePath,
        ]);

        // ✅ Upload galeri (maks 5)
        if ($request->hasFile('gallery')) {
            foreach (array_slice($request->file('gallery'), 0, 5) as $file) {
                $fileName = uniqid() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
                $file->move($destination, $fileName);
                $product->images()->create(['image' => "storage/marketplace/products/{$fileName}"]);
            }
        }

        // ✅ Simpan varian jika ada
        if ($request->variants && is_array($request->variants)) {
            foreach ($request->variants as $variant) {
                if (!empty($variant['name'])) {
                    ProductMarketplaceVariant::create([
                        'product_marketplace_id' => $product->id,
                        'name'  => $variant['name'],
                        'price' => $variant['price'] ?? $product->price,
                        'stock' => $variant['stock'] ?? 0,
                    ]);
                }
            }
        }

        $product->load(['category', 'images', 'variants']);

        return response()->json([
            'success' => true,
            'message' => 'Produk marketplace berhasil ditambahkan',
            'data'    => $product,
        ], 201);
    }

    /**
     * ✏️ PUT /api/marketplace/products/{id}
     * Update produk & variannya
     */
    public function update(Request $request, $id)
    {
        $product = ProductMarketplace::with(['images', 'variants'])->find($id);
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan',
            ], 404);
        }

        $request->validate([
            'name'            => 'nullable|string|max:255',
            'category_id'     => 'nullable|exists:categories,id',
            'description'     => 'nullable|string',
            'specifications'  => 'nullable',
            'price'           => 'nullable|numeric|min:0',
            'stock'           => 'nullable|integer|min:0',
            'active'          => 'boolean',
            'variants'        => 'nullable|array',
            'variants.*.name' => 'nullable|string|max:100',
            'variants.*.price'=> 'nullable|numeric|min:0',
            'variants.*.stock'=> 'nullable|integer|min:0',
            'image'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'gallery.*'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Decode spesifikasi JSON
        $specifications = $request->specifications;
        if (is_string($specifications)) {
            $decoded = json_decode($specifications, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $specifications = $decoded;
            }
        }

        $destination = public_path('storage/marketplace/products');
        if (!File::exists($destination)) {
            File::makeDirectory($destination, 0755, true);
        }

        // ✅ Ganti foto utama
        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            if ($product->image && File::exists(public_path($product->image))) {
                File::delete(public_path($product->image));
            }
            $file = $request->file('image');
            $fileName = uniqid() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move($destination, $fileName);
            $imagePath = "storage/marketplace/products/{$fileName}";
        }

        // ✅ Update produk utama
        $product->update([
            'category_id'    => $request->category_id ?? $product->category_id,
            'name'           => $request->name ?? $product->name,
            'slug'           => Str::slug($request->name ?? $product->name),
            'description'    => $request->description ?? $product->description,
            'specifications' => $specifications ?? $product->specifications,
            'price'          => $request->price ? (int) $request->price : $product->price,
            'stock'          => $request->stock ?? $product->stock,
            'active'         => $request->boolean('active', $product->active),
            'image'          => $imagePath,
        ]);

        // ✅ Tambah galeri baru
        if ($request->hasFile('gallery')) {
            $maxToAdd = 5 - $product->images()->count();
            foreach (array_slice($request->file('gallery'), 0, $maxToAdd) as $file) {
                $fileName = uniqid() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
                $file->move($destination, $fileName);
                $product->images()->create(['image' => "storage/marketplace/products/{$fileName}"]);
            }
        }

        // ✅ Update / Tambah Varian
        if ($request->variants && is_array($request->variants)) {
            $product->variants()->delete();
            foreach ($request->variants as $variant) {
                if (!empty($variant['name'])) {
                    ProductMarketplaceVariant::create([
                        'product_marketplace_id' => $product->id,
                        'name'  => $variant['name'],
                        'price' => $variant['price'] ?? $product->price,
                        'stock' => $variant['stock'] ?? 0,
                    ]);
                }
            }
        }

        $product->load(['category', 'images', 'variants']);

        return response()->json([
            'success' => true,
            'message' => 'Produk marketplace berhasil diperbarui',
            'data'    => $product,
        ]);
    }

    /**
     * ❌ DELETE /api/marketplace/products/{id}
     */
    public function destroy($id)
    {
        $product = ProductMarketplace::with(['images', 'variants'])->find($id);
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan',
            ], 404);
        }

        // Hapus gambar utama
        if ($product->image && File::exists(public_path($product->image))) {
            File::delete(public_path($product->image));
        }

        // Hapus galeri
        foreach ($product->images as $img) {
            if ($img->image && File::exists(public_path($img->image))) {
                File::delete(public_path($img->image));
            }
            $img->delete();
        }

        // Hapus varian
        $product->variants()->delete();

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk beserta semua gambar & varian berhasil dihapus',
        ]);
    }

    /**
     * 🏷️ GET /api/marketplace/categories/{slug}/products
     * Ambil semua produk dalam kategori tertentu
     */
    public function byCategory($slug)
    {
        $category = Category::where('slug', $slug)->first();

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tidak ditemukan.',
            ], 404);
        }

        $products = ProductMarketplace::with(['images', 'variants'])
            ->where('category_id', $category->id)
            ->where('active', true)
            ->latest()
            ->get();

        $mapped = $products->map(fn($p) => [
            'id' => $p->id,
            'name' => $p->name,
            'slug' => $p->slug,
            'price' => (int) $p->price,
            'image_url' => $p->image ? asset($p->image) : asset('no-image.png'),
            'variants' => $p->variants->map(fn($v) => [
                'id' => $v->id,
                'name' => $v->name,
                'price' => (int) $v->price,
            ]),
        ]);

        return response()->json([
            'success' => true,
            'category' => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
            ],
            'data' => $mapped,
        ]);
    }
}
