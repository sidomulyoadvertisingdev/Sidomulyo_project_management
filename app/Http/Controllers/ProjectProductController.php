<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectProduct;
use Illuminate\Http\Request;

class ProjectProductController extends Controller
{
    /**
     * Simpan pesanan produk ke dalam project.
     */
    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'product_id.*' => 'required|exists:products,id',
            'width.*'      => 'required|numeric|min:0',
            'height.*'     => 'required|numeric|min:0',
            'quantity.*'   => 'required|integer|min:1',
            'price.*'      => 'required|numeric|min:0',
        ]);

        foreach ($request->product_id as $i => $productId) {
            $width   = $request->width[$i];
            $height  = $request->height[$i];
            $qty     = $request->quantity[$i];
            $price   = $request->price[$i];

            $totalArea  = $width * $height * $qty;
            $totalPrice = $totalArea * $price;

            $project->projectProducts()->create([
                'product_id'  => $productId,
                'width'       => $width,
                'height'      => $height,
                'quantity'    => $qty,
                'price'       => $price,
                'total_area'  => $totalArea,
                'total_price' => $totalPrice,
            ]);
        }

        return back()->with('success', 'Pesanan produk berhasil ditambahkan.');
    }

    /**
     * Hapus pesanan produk dari project.
     */
    public function destroy(Project $project, ProjectProduct $projectProduct)
    {
        $projectProduct->delete();
        return back()->with('success', 'Pesanan produk berhasil dihapus.');
    }

    
}
