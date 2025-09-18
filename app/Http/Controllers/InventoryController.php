<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $items = InventoryItem::all();
        return view('inventory.index', compact('items'));
    }

    public function create()
    {
        return view('inventory.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'sku'       => 'nullable|string|unique:inventory_items,sku',
            'category'  => 'nullable|string|max:100',
            'stock'     => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'unit'      => 'required|string|max:20',
            'price'     => 'required|numeric|min:0',
        ]);

        InventoryItem::create($validated);

        return redirect()->route('inventory.index')->with('success', 'Item berhasil ditambahkan');
    }

    public function edit(InventoryItem $inventory)
    {
        return view('inventory.edit', compact('inventory'));
    }

    public function update(Request $request, InventoryItem $inventory)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'sku'       => 'nullable|string|unique:inventory_items,sku,' . $inventory->id,
            'category'  => 'nullable|string|max:100',
            'stock'     => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'unit'      => 'required|string|max:20',
            'price'     => 'required|numeric|min:0',
        ]);

        $inventory->update($validated);

        return redirect()->route('inventory.index')->with('success', 'Item berhasil diperbarui');
    }

    public function destroy(InventoryItem $inventory)
    {
        $inventory->delete();
        return redirect()->route('inventory.index')->with('success', 'Item berhasil dihapus');
    }

    // 🔹 Stock masuk
    public function stockIn(Request $request, $id)
    {
        $item = InventoryItem::findOrFail($id);

        $request->validate(['qty' => 'required|integer|min:1']);

        $item->increment('stock', $request->qty);

        return redirect()->route('inventory.index')->with('success', 'Stok masuk berhasil ditambahkan');
    }

    // 🔹 Stock keluar
    public function stockOut(Request $request, $id)
    {
        $item = InventoryItem::findOrFail($id);

        $request->validate(['qty' => 'required|integer|min:1']);

        if ($item->stock < $request->qty) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi');
        }

        $item->decrement('stock', $request->qty);

        return redirect()->route('inventory.index')->with('success', 'Stok keluar berhasil dikurangi');
    }
}
