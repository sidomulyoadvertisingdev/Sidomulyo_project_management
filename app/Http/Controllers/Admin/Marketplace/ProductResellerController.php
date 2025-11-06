<?php

namespace App\Http\Controllers\Admin\Marketplace;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductReseller;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class ProductResellerController extends Controller
{
    /**
     * Tampilkan daftar produk reseller.
     */
    public function index()
    {
        $products = ProductReseller::with('category')->latest()->paginate(20);
        return view('admin.marketplace.product_reseller.index', compact('products'));
    }

    /**
     * Form tambah produk reseller.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.marketplace.product_reseller.create', compact('categories'));
    }

    /**
     * Simpan produk reseller baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price_reseller' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'nullable|string',
        ]);

        $imagePath = null;

        // ✅ Ubah penyimpanan ke public/storage/marketplace/reseller
        if ($request->hasFile('image')) {
            $destination = public_path('storage/marketplace/reseller');
            if (!File::exists($destination)) {
                File::makeDirectory($destination, 0755, true);
            }

            $file = $request->file('image');
            $filename = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move($destination, $filename);

            $imagePath = "storage/marketplace/reseller/{$filename}";
        }

        ProductReseller::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'category_id' => $request->category_id,
            'price_reseller' => $request->price_reseller,
            'stock' => $request->stock ?? 0,
            'description' => $request->description,
            'image' => $imagePath,
            'active' => true,
        ]);

        return redirect()->route('admin.marketplace.product-reseller.index')
            ->with('success', 'Produk reseller berhasil ditambahkan.');
    }

    /**
     * Form edit produk reseller.
     */
    public function edit(ProductReseller $productReseller)
    {
        $categories = Category::all();
        return view('admin.marketplace.product_reseller.edit', compact('productReseller', 'categories'));
    }

    /**
     * Update produk reseller.
     */
    public function update(Request $request, ProductReseller $productReseller)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price_reseller' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'nullable|string',
        ]);

        $imagePath = $productReseller->image;

        // ✅ Hapus file lama dan simpan baru di public/storage
        if ($request->hasFile('image')) {
            if ($productReseller->image && File::exists(public_path($productReseller->image))) {
                File::delete(public_path($productReseller->image));
            }

            $destination = public_path('storage/marketplace/reseller');
            if (!File::exists($destination)) {
                File::makeDirectory($destination, 0755, true);
            }

            $file = $request->file('image');
            $filename = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move($destination, $filename);

            $imagePath = "storage/marketplace/reseller/{$filename}";
        }

        $productReseller->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'category_id' => $request->category_id,
            'price_reseller' => $request->price_reseller,
            'stock' => $request->stock ?? 0,
            'description' => $request->description,
            'image' => $imagePath,
            'active' => $request->boolean('active', true),
        ]);

        return redirect()->route('admin.marketplace.product-reseller.index')
            ->with('success', 'Produk reseller berhasil diperbarui.');
    }

    /**
     * Hapus produk reseller.
     */
    public function destroy(ProductReseller $productReseller)
    {
        if ($productReseller->image && File::exists(public_path($productReseller->image))) {
            File::delete(public_path($productReseller->image));
        }

        $productReseller->delete();

        return back()->with('success', 'Produk reseller berhasil dihapus.');
    }
}
