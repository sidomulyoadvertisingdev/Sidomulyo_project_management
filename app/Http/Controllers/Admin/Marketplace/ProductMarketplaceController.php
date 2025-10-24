<?php

namespace App\Http\Controllers\Admin\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\ProductMarketplace;
use App\Models\ProductMarketplaceImage;
use App\Models\ProductMarketplaceVariant;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProductMarketplaceController extends Controller
{
    /**
     * 📦 Daftar produk marketplace
     */
    public function index()
    {
        $products = ProductMarketplace::with(['category', 'images', 'variants'])
            ->latest()
            ->paginate(20);

        return view('admin.marketplace.product_marketplace.index', compact('products'));
    }

    /**
     * 🆕 Form tambah produk
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.marketplace.product_marketplace.create', compact('categories'));
    }

    /**
     * 💾 Simpan produk baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'category_id'    => 'required|exists:categories,id',
            'description'    => 'nullable|string',
            'price'          => 'required|numeric|min:0',
            'stock'          => 'required|integer|min:0',
            'specifications' => 'nullable|string',
            'active'         => 'nullable|boolean',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'gallery.*'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'variants'       => 'nullable|array',
            'variants.*.name'  => 'nullable|string|max:255',
            'variants.*.price' => 'nullable|numeric|min:0',
            'variants.*.stock' => 'nullable|integer|min:0',
        ]);

        $destination = public_path('storage/marketplace/products');
        if (!File::exists($destination)) File::makeDirectory($destination, 0755, true);

        // ✅ Upload gambar utama
        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                . '.' . $file->getClientOriginalExtension();
            $file->move($destination, $fileName);
            $imagePath = "storage/marketplace/products/{$fileName}";
        }

        // ✅ Simpan produk utama
        $product = ProductMarketplace::create([
            'category_id'    => $request->category_id,
            'name'           => $request->name,
            'slug'           => Str::slug($request->name) . '-' . uniqid(),
            'description'    => $request->description,
            'price'          => (int) $request->price,
            'stock'          => (int) $request->stock,
            'specifications' => $request->specifications,
            'active'         => $request->boolean('active'),
            'image'          => $imagePath,
        ]);

        // ✅ Upload maksimal 5 gambar galeri
        if ($request->hasFile('gallery')) {
            foreach (array_slice($request->file('gallery'), 0, 5) as $file) {
                $fileName = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                    . '.' . $file->getClientOriginalExtension();
                $file->move($destination, $fileName);
                $product->images()->create([
                    'image' => "storage/marketplace/products/{$fileName}"
                ]);
            }
        }

        // ✅ Tambah varian produk (jika ada)
        if ($request->filled('variants')) {
            foreach ($request->variants as $variant) {
                if (!empty($variant['name'])) {
                    $product->variants()->create([
                        'name'  => $variant['name'],
                        'price' => (int) ($variant['price'] ?? $product->price),
                        'stock' => (int) ($variant['stock'] ?? 0),
                    ]);
                }
            }
        }

        return redirect()
            ->route('admin.marketplace.product-marketplace.index')
            ->with('success', '✅ Produk marketplace berhasil ditambahkan.');
    }

    /**
     * 👁️ Detail produk
     */
    public function show(ProductMarketplace $productMarketplace)
    {
        $productMarketplace->load(['category', 'images', 'variants']);
        $productMarketplace->image_url = $productMarketplace->image
            ? asset($productMarketplace->image)
            : asset('no-image.png');

        return view('admin.marketplace.product_marketplace.show', [
            'product' => $productMarketplace,
        ]);
    }

    /**
     * ✏️ Form edit produk
     */
    public function edit(ProductMarketplace $productMarketplace)
    {
        $categories = Category::all();
        $productMarketplace->load(['images', 'variants']);
        return view('admin.marketplace.product_marketplace.edit', compact('productMarketplace', 'categories'));
    }

    /**
     * 🔄 Update produk + varian
     */
    public function update(Request $request, ProductMarketplace $productMarketplace)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'category_id'    => 'required|exists:categories,id',
            'description'    => 'nullable|string',
            'price'          => 'required|numeric|min:0',
            'stock'          => 'required|integer|min:0',
            'specifications' => 'nullable|string',
            'active'         => 'nullable|boolean',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'gallery.*'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'variants'       => 'nullable|array',
            'variants.*.name'  => 'nullable|string|max:255',
            'variants.*.price' => 'nullable|numeric|min:0',
            'variants.*.stock' => 'nullable|integer|min:0',
        ]);

        $destination = public_path('storage/marketplace/products');
        if (!File::exists($destination)) File::makeDirectory($destination, 0755, true);

        // ✅ Ganti gambar utama jika ada upload baru
        $imagePath = $productMarketplace->image;
        if ($request->hasFile('image')) {
            if ($productMarketplace->image && File::exists(public_path($productMarketplace->image))) {
                File::delete(public_path($productMarketplace->image));
            }
            $file = $request->file('image');
            $fileName = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                . '.' . $file->getClientOriginalExtension();
            $file->move($destination, $fileName);
            $imagePath = "storage/marketplace/products/{$fileName}";
        }

        // ✅ Update data produk utama
        $productMarketplace->update([
            'category_id'    => $request->category_id,
            'name'           => $request->name,
            'slug'           => Str::slug($request->name) . '-' . uniqid(),
            'description'    => $request->description,
            'price'          => (int) $request->price,
            'stock'          => (int) $request->stock,
            'specifications' => $request->specifications,
            'active'         => $request->boolean('active'),
            'image'          => $imagePath,
        ]);

        // ✅ Tambah gambar galeri baru (maks total 5)
        if ($request->hasFile('gallery')) {
            $remaining = max(0, 5 - $productMarketplace->images()->count());
            foreach (array_slice($request->file('gallery'), 0, $remaining) as $file) {
                $fileName = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                    . '.' . $file->getClientOriginalExtension();
                $file->move($destination, $fileName);
                $productMarketplace->images()->create([
                    'image' => "storage/marketplace/products/{$fileName}"
                ]);
            }
        }

        // ✅ Update varian (hapus lama & buat baru)
        if ($request->filled('variants')) {
            $productMarketplace->variants()->delete();
            foreach ($request->variants as $variant) {
                if (!empty($variant['name'])) {
                    $productMarketplace->variants()->create([
                        'name'  => $variant['name'],
                        'price' => (int) ($variant['price'] ?? $productMarketplace->price),
                        'stock' => (int) ($variant['stock'] ?? 0),
                    ]);
                }
            }
        }

        return redirect()
            ->route('admin.marketplace.product-marketplace.index')
            ->with('success', '✅ Produk marketplace berhasil diperbarui.');
    }

    /**
     * 🗑️ Hapus produk dan semua gambar
     */
    public function destroy(ProductMarketplace $productMarketplace)
    {
        if ($productMarketplace->image && File::exists(public_path($productMarketplace->image))) {
            File::delete(public_path($productMarketplace->image));
        }

        foreach ($productMarketplace->images as $img) {
            if ($img->image && File::exists(public_path($img->image))) {
                File::delete(public_path($img->image));
            }
            $img->delete();
        }

        $productMarketplace->variants()->delete();
        $productMarketplace->delete();

        return back()->with('success', '🗑️ Produk marketplace berhasil dihapus.');
    }

    /**
     * ❌ Hapus satu gambar dari galeri
     */
    public function destroyImage($productId, $imageId)
    {
        $product = ProductMarketplace::with('images')->find($productId);
        if (!$product) return back()->with('error', '❌ Produk tidak ditemukan.');

        $image = $product->images()->find($imageId);
        if (!$image) return back()->with('error', '❌ Gambar tidak ditemukan.');

        if ($image->image && File::exists(public_path($image->image))) {
            File::delete(public_path($image->image));
        }

        $image->delete();
        return back()->with('success', '🗑️ Gambar berhasil dihapus.');
    }

    // 🆕 ==========================================================
    // 📤 IMPORT PRODUK MASSAL DARI CSV
    // ==========================================================
    public function importCsv(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:10240',
        ]);

        $file = $request->file('file');
        $handle = fopen($file->getRealPath(), 'r');
        $header = fgetcsv($handle, 1000, ',');
        $successCount = 0;
        $failCount = 0;

        while (($row = fgetcsv($handle, 1000, ',')) !== false) {
            $data = array_combine($header, $row);

            try {
                $product = new ProductMarketplace();
                $product->category_id = $data['category_id'] ?? null;
                $product->name = $data['name'] ?? 'Tanpa Nama';
                $product->slug = Str::slug($data['name'] ?? 'produk') . '-' . uniqid();
                $product->description = $data['description'] ?? '';
                $product->price = (int) ($data['price'] ?? 0);
                $product->stock = (int) ($data['stock'] ?? 0);
                $product->specifications = $data['specifications'] ?? null;
                $product->active = isset($data['active']) ? (bool) $data['active'] : true;

                // 🖼️ Gambar URL opsional
                if (!empty($data['image_url']) && filter_var($data['image_url'], FILTER_VALIDATE_URL)) {
                    $imgContent = @file_get_contents($data['image_url']);
                    if ($imgContent) {
                        $fileName = Str::random(10) . '.jpg';
                        $path = public_path("storage/marketplace/products/{$fileName}");
                        File::ensureDirectoryExists(dirname($path));
                        file_put_contents($path, $imgContent);
                        $product->image = "storage/marketplace/products/{$fileName}";
                    }
                }

                $product->save();
                $successCount++;
            } catch (\Exception $e) {
                $failCount++;
            }
        }

        fclose($handle);

        return back()->with('success', "✅ Import selesai! Berhasil: {$successCount}, Gagal: {$failCount}");
    }
}
