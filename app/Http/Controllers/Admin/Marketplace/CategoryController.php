<?php

namespace App\Http\Controllers\Admin\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * 📋 Tampilkan semua kategori
     */
    public function index()
    {
        $categories = Category::latest()->paginate(20);
        return view('admin.marketplace.category.index', compact('categories'));
    }

    /**
     * 🧩 Form tambah kategori
     */
    public function create()
    {
        return view('admin.marketplace.category.create');
    }

    /**
     * ➕ Simpan kategori baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'icon' => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ];

        // ✅ Upload ikon ke public/storage/icons/
        if ($request->hasFile('icon')) {
            $destination = public_path('storage/icons');
            if (!File::exists($destination)) {
                File::makeDirectory($destination, 0755, true);
            }

            $file = $request->file('icon');
            $fileName = uniqid() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                . '.' . $file->getClientOriginalExtension();

            $file->move($destination, $fileName);
            $data['icon'] = $fileName;
        }

        Category::create($data);

        return redirect()
            ->route('admin.marketplace.category.index')
            ->with('success', '✅ Kategori berhasil ditambahkan.');
    }

    /**
     * ✏️ Form edit kategori
     */
    public function edit(Category $category)
    {
        return view('admin.marketplace.category.edit', compact('category'));
    }

    /**
     * 🔄 Update kategori
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'icon' => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ];

        // ✅ Update ikon jika ada upload baru
        if ($request->hasFile('icon')) {
            $destination = public_path('storage/icons');
            if (!File::exists($destination)) {
                File::makeDirectory($destination, 0755, true);
            }

            // Hapus ikon lama
            if ($category->icon && File::exists($destination . '/' . $category->icon)) {
                File::delete($destination . '/' . $category->icon);
            }

            // Simpan ikon baru
            $file = $request->file('icon');
            $fileName = uniqid() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                . '.' . $file->getClientOriginalExtension();

            $file->move($destination, $fileName);
            $data['icon'] = $fileName;
        }

        $category->update($data);

        return redirect()
            ->route('admin.marketplace.category.index')
            ->with('success', '✅ Kategori berhasil diperbarui.');
    }

    /**
     * 🗑️ Hapus kategori
     */
    public function destroy(Category $category)
    {
        $iconPath = public_path('storage/icons/' . $category->icon);

        if ($category->icon && File::exists($iconPath)) {
            File::delete($iconPath);
        }

        $category->delete();

        return back()->with('success', '🗑️ Kategori berhasil dihapus.');
    }
}
