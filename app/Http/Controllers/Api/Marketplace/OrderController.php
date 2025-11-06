<?php

namespace App\Http\Controllers\Api\Marketplace;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\ProductMarketplace;
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller
{
    /**
     * 📋 Daftar semua pesanan (untuk admin) atau pesanan user sendiri (untuk user biasa)
     * - Route ini sudah protected oleh middleware auth:sanctum pada routes.
     */
    public function index(Request $request)
    {
        // Ambil user via guard sanctum (lebih deterministik untuk API token)
        $auth = auth('sanctum')->user();

        if (! $auth) {
            return response()->json([
                'success' => false,
                'message' => '❌ Anda harus login.',
            ], 401);
        }

        // Tentukan apakah user ini admin.
        // Kita cek atribut umum 'is_admin' atau 'role' === 'admin' jika tersedia.
        $isAdmin = false;
        if (isset($auth->is_admin) && $auth->is_admin) {
            $isAdmin = true;
        } elseif (isset($auth->role) && $auth->role === 'admin') {
            $isAdmin = true;
        }

        $query = Order::with('items.productable', 'user')->latest();

        // Jika bukan admin, batasi ke pesanan milik user ini saja
        if (! $isAdmin) {
            $query->where('user_id', $auth->id);
        }

        $orders = $query->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $orders,
        ], 200);
    }

    /**
     * 🛒 Buat pesanan baru (Marketplace)
     * - Pastikan user yang membuat pesanan adalah user yang sedang auth via sanctum
     */
    public function store(Request $request)
    {
        // Gunakan auth('sanctum') agar tidak terbaca session admin yang mungkin login di backend
        $user = auth('sanctum')->user();

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => '❌ Anda harus login untuk membuat pesanan.',
            ], 401);
        }

        $request->validate([
            'product_id'   => 'required|exists:product_marketplaces,id',
            'quantity'     => 'required|integer|min:1',
            'length'       => 'required|numeric|min:0.1',
            'width'        => 'required|numeric|min:0.1',
            'variants'     => 'nullable',
            'order_note'   => 'nullable|string|max:500',
            'design_file'  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ]);

        // Decode variants bila JSON string
        $variants = $request->variants;
        if (is_string($variants)) {
            $decoded = json_decode($variants, true);
            $variants = is_array($decoded) ? $decoded : [];
        } elseif (!is_array($variants)) {
            $variants = [];
        }

        $product = ProductMarketplace::findOrFail($request->product_id);
        $basePrice = $product->price;
        $area = round($request->length * $request->width, 2);
        $variantTotal = collect($variants)->sum('price') ?? 0;
        $itemTotal = ($basePrice * $area * $request->quantity) + $variantTotal;

        // Upload file desain (optional) -> simpan di public/storage/marketplace/designs
        $designPath = null;
        if ($request->hasFile('design_file')) {
            $file = $request->file('design_file');
            $fileName = Str::random(10) . '-' .
                Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' .
                $file->getClientOriginalExtension();

            $destination = public_path('storage/marketplace/designs');
            if (! File::exists($destination)) {
                File::makeDirectory($destination, 0755, true);
            }

            $file->move($destination, $fileName);
            $designPath = "storage/marketplace/designs/{$fileName}";
        }

        // Simpan order: pastikan user_id diisi dengan $user->id (pembeli)
        $order = Order::create([
            'user_id'          => $user->id,
            'buyer_name'       => $user->name ?? 'Guest User',
            'buyer_email'      => $user->email ?? null,
            'buyer_phone'      => $user->phone ?? null,
            'number'           => 'ORD-' . strtoupper(Str::random(8)),
            'status'           => 'pending',
            'subtotal'         => $itemTotal,
            'shipping_cost'    => 0,
            'total'            => $itemTotal,
            'shipping_address' => null,
        ]);

        // Simpan order item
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

        // Jika model Order memiliki helper recalculateTotals, panggil
        if (method_exists($order, 'recalculateTotals')) {
            $order->recalculateTotals();
        }

        return response()->json([
            'success' => true,
            'message' => '✅ Pesanan berhasil dibuat!',
            'data' => [
                'order_id'     => $order->id,
                'order_number' => $order->number,
                'buyer_name'   => $order->buyer_name,
                'order'        => $order->load('items'),
            ],
        ], 201);
    }

    /**
     * 📋 Lihat detail pesanan berdasarkan ID
     * - Admin dapat melihat semua; user biasa hanya bisa melihat pesanan sendiri
     */
    public function show($id)
    {
        $auth = auth('sanctum')->user();

        if (! $auth) {
            return response()->json([
                'success' => false,
                'message' => '❌ Anda harus login.',
            ], 401);
        }

        $order = Order::with('items.productable', 'user')->find($id);

        if (! $order) {
            return response()->json([
                'success' => false,
                'message' => '❌ Pesanan tidak ditemukan.',
            ], 404);
        }

        // Izinkan admin melihat semua; user biasa hanya miliknya
        $isAdmin = (isset($auth->is_admin) && $auth->is_admin) || (isset($auth->role) && $auth->role === 'admin');

        if (! $isAdmin && $order->user_id !== $auth->id) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ Anda tidak berhak melihat pesanan ini.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $order,
        ], 200);
    }

    /**
     * 📤 Upload bukti pembayaran & kirim notifikasi WhatsApp ke admin
     * - Hanya user pemilik order atau admin yang boleh upload/verifikasi
     */
    public function uploadProof(Request $request, $id)
    {
        try {
            $request->validate([
                'payment_proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:10240',
            ]);

            $auth = auth('sanctum')->user();
            if (! $auth) {
                return response()->json([
                    'success' => false,
                    'message' => '❌ Anda harus login.',
                ], 401);
            }

            $order = Order::find($id);

            if (! $order) {
                return response()->json([
                    'success' => false,
                    'message' => '❌ Pesanan tidak ditemukan.',
                ], 404);
            }

            // Hanya pemilik order atau admin yang boleh mengupload bukti untuk order ini
            $isAdmin = (isset($auth->is_admin) && $auth->is_admin) || (isset($auth->role) && $auth->role === 'admin');

            if (! $isAdmin && $order->user_id !== $auth->id) {
                return response()->json([
                    'success' => false,
                    'message' => '⚠️ Anda tidak berhak mengupload bukti untuk pesanan ini.',
                ], 403);
            }

            if (! in_array($order->status, ['pending', 'awaiting_verification'])) {
                return response()->json([
                    'success' => false,
                    'message' => '⚠️ Pesanan tidak bisa diupload bukti pembayaran pada status ini.',
                ], 400);
            }

            // Simpan file ke storage publik (public/storage/payment_proofs)
            $file = $request->file('payment_proof');
            $fileName = 'proof-' . $order->number . '-' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('public/payment_proofs', $fileName);

            $publicPath = str_replace('public/', 'storage/', $path);

            $order->update([
                'payment_proof' => $publicPath,
                'status'        => 'awaiting_verification',
            ]);

            // Event notifikasi (aman jika event class tersedia)
            try {
                if (class_exists(\App\Events\PaymentProofUploaded::class)) {
                    event(new \App\Events\PaymentProofUploaded($order));
                }
            } catch (\Throwable $th) {
                Log::warning('Event PaymentProofUploaded gagal: ' . $th->getMessage());
            }

            // Kirim WA ke admin (jika helper & nomor admin tersedia)
            try {
                $adminNumber = config('app.admin_whatsapp', env('ADMIN_WHATSAPP'));
                if ($adminNumber && class_exists(\App\Helpers\WhatsAppHelper::class)) {
                    $message = "📢 *Notifikasi Pembayaran Baru!*\n\n"
                        . "📦 Nomor Pesanan: *{$order->number}*\n"
                        . "👤 Pembeli: *{$order->buyer_name}*\n"
                        . "💰 Total: Rp " . number_format($order->total, 0, ',', '.') . "\n"
                        . "🕓 Status: *Menunggu Verifikasi Admin*\n\n"
                        . "Lihat detail pesanan di dashboard admin.";
                    \App\Helpers\WhatsAppHelper::sendMessage($adminNumber, $message);
                }
            } catch (\Throwable $th) {
                Log::warning('WhatsAppHelper gagal: ' . $th->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => '✅ Bukti pembayaran berhasil diupload!',
                'data' => [
                    'order_id'     => $order->id,
                    'order_number' => $order->number,
                    'payment_proof' => asset($publicPath),
                    'status'       => $order->status,
                ],
            ], 200, ['Content-Type' => 'application/json']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => '❌ Validasi gagal.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Throwable $th) {
            Log::error('Upload Proof Error: ' . $th->getMessage());
            return response()->json([
                'success' => false,
                'message' => '❌ Terjadi kesalahan server saat upload bukti pembayaran.',
            ], 500);
        }
    }

    /**
     * 💰 Tandai pesanan sebagai "paid" (admin action)
     */
    public function pay($id)
    {
        $order = Order::find($id);

        if (! $order) {
            return response()->json([
                'success' => false,
                'message' => '❌ Pesanan tidak ditemukan.',
            ], 404);
        }

        if (! in_array($order->status, ['pending', 'awaiting_verification'])) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan sudah dibayar atau sedang diproses.',
            ], 400);
        }

        $order->update([
            'status' => 'paid',
            'payment_method' => 'manual',
            'payment_reference' => 'PAY-' . strtoupper(Str::random(10)),
            'paid_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => '✅ Pembayaran berhasil ditandai sebagai lunas!',
            'data' => $order,
        ], 200);
    }

    /**
     * 📍 Tracking pesanan berdasarkan nomor order (publik)
     */
    public function track($number)
    {
        $order = Order::with('items.productable', 'user')
            ->where('number', $number)
            ->first();

        if (! $order) {
            return response()->json([
                'success' => false,
                'message' => '❌ Nomor pesanan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'order_number' => $order->number,
                'status' => $order->status,
                'total' => $order->total,
                'user' => $order->user->name ?? 'Guest',
                'items' => $order->items,
                'created_at' => $order->created_at->format('d M Y, H:i'),
                'updated_at' => $order->updated_at->format('d M Y, H:i'),
            ],
        ], 200);
    }
}
