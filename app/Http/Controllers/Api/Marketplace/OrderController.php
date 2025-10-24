<?php

namespace App\Http\Controllers\Api\Marketplace;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Models\ProductMarketplace;
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller
{
    /**
     * 📋 Daftar semua pesanan (opsional, untuk admin/user)
     */
    public function index(Request $request)
    {
        $orders = Order::with('items.productable')
            ->when($request->user(), function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $orders,
        ], 200);
    }

    /**
     * 🛒 Buat pesanan baru (Marketplace)
     */
    public function store(Request $request)
    {
        // 🧾 Validasi input
        $request->validate([
            'product_id'   => 'required|exists:product_marketplaces,id',
            'quantity'     => 'required|integer|min:1',
            'length'       => 'required|numeric|min:0.1',
            'width'        => 'required|numeric|min:0.1',
            'variants'     => 'nullable', // bisa string JSON
            'order_note'   => 'nullable|string|max:500',
            'design_file'  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240', // 10MB
        ]);

        // 🔍 Decode variants jika dikirim dalam bentuk JSON string
        $variants = $request->variants;
        if (is_string($variants)) {
            $decoded = json_decode($variants, true);
            $variants = is_array($decoded) ? $decoded : [];
        } elseif (!is_array($variants)) {
            $variants = [];
        }

        // 🛍️ Ambil produk dan hitung total
        $product = ProductMarketplace::findOrFail($request->product_id);
        $basePrice = $product->price;
        $area = round($request->length * $request->width, 2);
        $variantTotal = collect($variants)->sum('price') ?? 0;
        $itemTotal = ($basePrice * $area * $request->quantity) + $variantTotal;

        // 🎨 Upload file desain (opsional)
        $designPath = null;
        if ($request->hasFile('design_file')) {
            $file = $request->file('design_file');
            $fileName = Str::random(10) . '-' .
                Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' .
                $file->getClientOriginalExtension();

            $destination = public_path('storage/marketplace/designs');
            if (!File::exists($destination)) {
                File::makeDirectory($destination, 0755, true);
            }

            $file->move($destination, $fileName);
            $designPath = "storage/marketplace/designs/{$fileName}";
        }

        // 🧾 Buat pesanan utama
        $order = Order::create([
            'user_id'          => auth()->id() ?? null,
            'number'           => 'ORD-' . strtoupper(Str::random(8)),
            'status'           => 'pending',
            'subtotal'         => $itemTotal,
            'shipping_cost'    => 0,
            'total'            => $itemTotal,
            'shipping_address' => null,
        ]);

        // 📦 Buat item pesanan
        OrderItem::create([
            'order_id'         => $order->id,
            'productable_type' => ProductMarketplace::class,
            'productable_id'   => $product->id,
            'name'             => $product->name,
            'qty'              => $request->quantity,
            'price'            => $basePrice,
            'length'           => $request->length,
            'width'            => $request->width,
            'area'             => $area,
            'variants'         => $variants,
            'design_file'      => $designPath,
            'note'             => $request->order_note,
        ]);

        // 🔄 Pastikan total pesanan benar
        $order->recalculateTotals();

        // ✅ Response sukses
        return response()->json([
            'success' => true,
            'message' => '✅ Pesanan berhasil dibuat!',
            'data' => [
                'order_id'     => $order->id,
                'order_number' => $order->number,
                'order'        => $order->load('items'),
            ],
        ], 201);
    }

    /**
     * 📋 Lihat detail pesanan berdasarkan ID
     */
    public function show($id)
    {
        $order = Order::with('items.productable')->find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => '❌ Pesanan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $order,
        ], 200);
    }

    /**
     * 📤 Upload bukti pembayaran & kirim notifikasi WhatsApp ke admin
     */
    public function uploadProof(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ]);

        $order = Order::find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => '❌ Pesanan tidak ditemukan.',
            ], 404);
        }

        if (!in_array($order->status, ['pending', 'awaiting_verification'])) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ Pesanan tidak bisa diupload bukti pembayaran pada status ini.',
            ], 400);
        }

        // Simpan file bukti pembayaran
        $file = $request->file('payment_proof');
        $fileName = 'proof-' . $order->number . '-' . time() . '.' . $file->getClientOriginalExtension();
        $destination = public_path('storage/payment_proofs');

        if (!File::exists($destination)) {
            File::makeDirectory($destination, 0755, true);
        }

        $file->move($destination, $fileName);
        $path = 'storage/payment_proofs/' . $fileName;

        // Update order
        $order->update([
            'payment_proof' => $path,
            'status'        => 'awaiting_verification',
        ]);

        // 🔔 Kirim notifikasi realtime ke admin
        event(new \App\Events\PaymentProofUploaded($order));

        // 🚀 Kirim notifikasi WhatsApp ke admin
        $adminNumber = config('app.admin_whatsapp', env('ADMIN_WHATSAPP'));
        $message = "📢 *Notifikasi Pembayaran Baru!*\n\n"
            . "Ada pelanggan yang mengupload bukti pembayaran.\n"
            . "📦 Nomor Pesanan: *{$order->number}*\n"
            . "💰 Total: Rp " . number_format($order->total, 0, ',', '.') . "\n"
            . "🕓 Status: *Menunggu Verifikasi Admin*\n\n"
            . "Lihat detail pesanan di dashboard admin.";

        \App\Helpers\WhatsAppHelper::sendMessage($adminNumber, $message);

        return response()->json([
            'success' => true,
            'message' => '✅ Bukti pembayaran berhasil diupload dan notifikasi dikirim ke admin.',
            'data'    => $order->fresh(),
        ], 200);
    }

    /**
     * 💰 Tandai pesanan sebagai "paid" (pembayaran manual / otomatis)
     */
    public function pay($id, Request $request)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => '❌ Pesanan tidak ditemukan.',
            ], 404);
        }

        if ($order->status !== 'pending' && $order->status !== 'awaiting_verification') {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan sudah dibayar atau sedang diproses.',
            ], 400);
        }

        // 🔐 Tandai sebagai sudah dibayar
        $order->update([
            'status'             => 'paid',
            'payment_method'     => 'manual',
            'payment_reference'  => 'PAY-' . strtoupper(Str::random(10)),
            'paid_at'            => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => '✅ Pembayaran berhasil ditandai sebagai lunas!',
            'data'    => $order,
        ], 200);
    }

    /**
     * 📍 Tracking pesanan berdasarkan nomor order
     */
    public function track($number)
    {
        $order = Order::with('items.productable', 'user')
            ->where('number', $number)
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => '❌ Nomor pesanan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'order_number' => $order->number,
                'status'       => $order->status,
                'total'        => $order->total,
                'user'         => $order->user->name ?? 'Guest',
                'items'        => $order->items,
                'created_at'   => $order->created_at->format('d M Y, H:i'),
                'updated_at'   => $order->updated_at->format('d M Y, H:i'),
            ],
        ], 200);
    }
}
