<?php

namespace App\Http\Controllers\Api\Reseller;

use App\Http\Controllers\Controller;
use App\Models\ProductReseller;
use Illuminate\Http\Request;

class ProductResellerController extends Controller
{
    public function index(Request $req)
    {
        $query = ProductReseller::where('active', true)->with('category');

        if ($req->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $req->category));
        }

        if ($req->filled('search')) {
            $query->where('name', 'like', '%'.$req->search.'%');
        }

        return response()->json($query->latest()->paginate(12));
    }

    public function show($slug)
    {
        $product = ProductReseller::where('slug', $slug)->where('active', true)->firstOrFail();
        return response()->json($product);
    }
}
