<?php

namespace App\Http\Controllers\Admin\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class OrderController extends Controller
{
    /**
     * 📦 Tampilkan daftar semua pesanan marketplace (admin)
     */
    public function index()
    {
        $orders = Order::with(['user', 'items.productable'])
            ->latest()
            ->paginate(15);

        return view('admin.marketplace.order.index', compact('orders'));
    }

    /**
     * 👁️ Detail pesanan
     */
    public function show(Order $order)
    {
        $order->load(['user', 'items.productable']);

        // ✅ Pastikan varian di-decode dari JSON agar bisa dibaca di Blade
        foreach ($order->items as $item) {
            if (is_string($item->variants)) {
                $decoded = json_decode($item->variants, true);
                $item->variants = json_last_error() === JSON_ERROR_NONE ? $decoded : [];
            }
        }

        // ✅ Pastikan informasi pembeli terbaca dengan benar
        // (buyer_name, buyer_email, buyer_phone)
        $buyer = [
            'name'  => $order->buyer_name ?? ($order->user->name ?? '-'),
            'email' => $order->buyer_email ?? ($order->user->email ?? '-'),
            'phone' => $order->buyer_phone ?? ($order->user->phone ?? '-'),
        ];

        return view('admin.marketplace.order.show', compact('order', 'buyer'));
    }

    /**
     * 🔄 Update status pesanan (Pending → Paid → Shipped → Completed, dll)
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,awaiting_verification,paid,processing,shipped,completed,canceled',
        ]);

        $oldStatus = $order->status;
        $order->update(['status' => $request->status]);

        // 🔔 Kirim event notifikasi hanya jika status berubah
        if ($oldStatus !== $order->status) {
            event(new \App\Events\OrderStatusUpdated($order));
        }

        return redirect()
            ->route('admin.marketplace.order.show', $order)
            ->with('success', "✅ Status pesanan #{$order->number} berhasil diperbarui menjadi '{$order->status}'.");
    }

    /**
     * ✅ Konfirmasi pembayaran (ubah ke status 'paid')
     */
    public function approvePayment(Order $order)
    {
        if (!$order->payment_proof) {
            return back()->with('error', '❌ Tidak ada bukti pembayaran untuk diverifikasi.');
        }

        if ($order->status !== 'awaiting_verification') {
            return back()->with('error', '⚠️ Pesanan tidak sedang menunggu verifikasi pembayaran.');
        }

        $order->update(['status' => 'paid']);

        event(new \App\Events\OrderStatusUpdated($order));

        return back()->with('success', "✅ Pembayaran untuk pesanan #{$order->number} telah disetujui.");
    }

    /**
     * ❌ Tolak pembayaran (ubah ke status 'canceled')
     */
    public function rejectPayment(Order $order)
    {
        if ($order->status !== 'awaiting_verification') {
            return back()->with('error', '⚠️ Pesanan ini tidak sedang menunggu verifikasi pembayaran.');
        }

        $order->update(['status' => 'canceled']);

        event(new \App\Events\OrderStatusUpdated($order));

        return back()->with('success', "🚫 Pembayaran untuk pesanan #{$order->number} telah ditolak.");
    }

    /**
     * 📂 Unduh file desain dari pesanan (jika tersedia)
     */
    public function downloadDesign($orderItemId)
    {
        $item = OrderItem::findOrFail($orderItemId);

        if (empty($item->design_file)) {
            return back()->with('error', '❌ Tidak ada file desain yang diunggah untuk pesanan ini.');
        }

        $filePath = public_path($item->design_file);

        if (!File::exists($filePath)) {
            return back()->with('error', '❌ File desain tidak ditemukan di server.');
        }

        $fileName = basename($filePath);

        return response()->download($filePath, $fileName, [
            'Content-Type' => mime_content_type($filePath),
        ]);
    }
}
