<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;

class DropdownController extends Controller
{
    // Ambil semua client
    public function clients()
    {
        $clients = Client::select('id', 'name')->get();
        return response()->json($clients);
    }

    // Ambil semua user (misalnya hanya role marketing)
    public function users()
    {
        $users = User::select('id', 'name', 'email')
            ->where('role', 'marketing')
            ->get();

        return response()->json($users);
    }

    // Ambil semua produk
    public function products()
    {
        $products = Product::select('id', 'name', 'price')->get();
        return response()->json($products);
    }
}
