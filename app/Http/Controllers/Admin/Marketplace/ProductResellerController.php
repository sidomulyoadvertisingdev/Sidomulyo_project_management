<?php

namespace App\Http\Controllers\Admin\Marketplace;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductReseller;
use App\Models\Category;
use Illuminate\Support\Str;
use App\Helpers\ImageUpload;

class ProductResellerController extends Controller
{
    public function index()
    {
        $products = ProductReseller::with('category')->latest()->paginate(20);
        return view('admin.marketplace.product_reseller.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.marketplace.product_reseller.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'price_reseller' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = ImageUpload::upload($request->file('image'), 'marketplace/reseller', 800);
        }

        ProductReseller::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'price_reseller' => $request->price_reseller,
            'stock' => $request->stock ?? 0,
            'image' => $imagePath,
            'active' => $request->boolean('active')
        ]);

        return redirect()->route('admin.marketplace.product-reseller.index')->with('success', 'Produk reseller berhasil ditambahkan.');
    }

    public function edit(ProductReseller $productReseller)
    {
        $categories = Category::all();
        return view('admin.marketplace.product_reseller.edit', compact('productReseller', 'categories'));
    }

    public function update(Request $request, ProductReseller $productReseller)
    {
        $request->validate([
            'name' => 'required|string',
            'price_reseller' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $imagePath = $productReseller->image;
        if ($request->hasFile('image')) {
            ImageUpload::delete($productReseller->image);
            $imagePath = ImageUpload::upload($request->file('image'), 'marketplace/reseller', 800);
        }

        $productReseller->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'price_reseller' => $request->price_reseller,
            'stock' => $request->stock ?? 0,
            'image' => $imagePath,
            'active' => $request->boolean('active')
        ]);

        return redirect()->route('admin.marketplace.product-reseller.index')->with('success', 'Produk reseller berhasil diperbarui.');
    }

    public function destroy(ProductReseller $productReseller)
    {
        ImageUpload::delete($productReseller->image);
        $productReseller->delete();
        return back()->with('success', 'Produk reseller berhasil dihapus.');
    }
}
