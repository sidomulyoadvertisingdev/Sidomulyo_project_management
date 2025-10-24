<?php

namespace App\Http\Controllers\Api\Marketplace;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Models\{Cart, CartItem, ProductMarketplace, ProductReseller};

class CartController extends Controller
{
    /**
     * 🛒 Ambil semua item keranjang user login
     */
    public function index(Request $request)
    {
        $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);
        $cart->load('items.productable');

        return response()->json([
            'success' => true,
            'message' => '✅ Data keranjang berhasil diambil.',
            'data' => $cart,
        ], 200);
    }

    /**
     * ➕ Tambah produk ke keranjang
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'slug' => 'required|string',
            'type' => 'required|in:marketplace,reseller',
            'qty'  => 'required|integer|min:1',
            'price'=> 'required|numeric|min:0',
            'options' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => '❌ Validasi gagal.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);

        // 🧾 Ambil produk dari tipe yang sesuai
        $product = $request->type === 'reseller'
            ? ProductReseller::where('slug', $request->slug)->firstOrFail()
            : ProductMarketplace::where('slug', $request->slug)->firstOrFail();

        // 🚀 Tambahkan item baru ke keranjang
        $cartItem = $cart->items()->create([
            'productable_id'   => $product->id,
            'productable_type' => $product::class,
            'qty'              => $request->qty,
            'price'            => $request->price,
            'options'          => $request->options ?? [],
        ]);

        return response()->json([
            'success' => true,
            'message' => '✅ Produk berhasil ditambahkan ke keranjang.',
            'data' => $cart->load('items.productable'),
        ], 201);
    }

    /**
     * ❌ Hapus item dari keranjang
     */
    public function destroy(Request $request, $id)
    {
        $deleted = CartItem::where('id', $id)
            ->whereHas('cart', fn($q) => $q->where('user_id', $request->user()->id))
            ->delete();

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => '❌ Item tidak ditemukan atau sudah dihapus.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => '🗑️ Item berhasil dihapus dari keranjang.',
        ], 200);
    }

    /**
     * 🧾 Ambil semua pesanan user login (riwayat order)
     */
    public function userOrders(Request $request)
    {
        $user = $request->user();

        $orders = \App\Models\Order::with('items.productable')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => '✅ Riwayat pesanan berhasil diambil.',
            'data' => $orders,
        ], 200);
    }
}
