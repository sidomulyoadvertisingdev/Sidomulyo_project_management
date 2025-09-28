<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductController extends Controller
{
    /**
     * List produk
     */
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('products.index', compact('products'));
    }

    /**
     * Form tambah produk
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Simpan produk baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            // ✅ dulunya 'in:M1,M2', sekarang dibuat fleksibel
            'type'        => 'required|string|max:255',
            'stock'       => 'required|integer|min:0',
            'unit_price'  => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Detail produk
     */
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    /**
     * Form edit produk
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Update produk
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            // ✅ dulunya 'in:M1,M2', sekarang fleksibel
            'type'        => 'required|string|max:255',
            'stock'       => 'required|integer|min:0',
            'unit_price'  => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Hapus produk
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * Import produk dari CSV
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt',
        ]);

        $file = fopen($request->file('file'), 'r');

        // skip header
        fgetcsv($file);

        while (($row = fgetcsv($file)) !== false) {
            Product::create([
                'name'        => $row[0] ?? '',
                'type'        => $row[1] ?? '', // ✅ bebas isi "Outdoor", "Indoor", dll
                'stock'       => (int)($row[2] ?? 0),
                'unit_price'  => (float)($row[3] ?? 0),
                'description' => $row[4] ?? null,
            ]);
        }

        fclose($file);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diimport dari CSV.');
    }

    /**
     * Download template CSV
     */
    public function downloadTemplate(): StreamedResponse
    {
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template-produk.csv"',
        ];

        $columns = ['name', 'type', 'stock', 'unit_price', 'description'];

        $callback = function () use ($columns) {
            $handle = fopen('php://output', 'w');
            // Header kolom
            fputcsv($handle, $columns);

            // ✅ contoh data real
            fputcsv($handle, ['MMT 280gsm', 'Outdoor', 50, 25000, 'Media cetak banner/spanduk outdoor']);
            fputcsv($handle, ['Vinyl Backdrop', 'Indoor', 20, 50000, 'Backdrop untuk event']);

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
