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
     * 📦 Tampilkan daftar semua pesanan marketplace
     */
    public function index()
    {
        $orders = Order::with(['user', 'items'])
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

        // Decode kolom JSON agar bisa dibaca di Blade
        foreach ($order->items as $item) {
            if (is_string($item->variants)) {
                $item->variants = json_decode($item->variants, true);
            }
        }

        return view('admin.marketplace.order.show', compact('order'));
    }

    /**
     * 🔄 Update status pesanan (Pending → Shipped → Completed, dll)
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,awaiting_verification,paid,processing,shipped,completed,canceled',
        ]);

        $order->update(['status' => $request->status]);

        // 🔔 Kirim event notifikasi bahwa status pesanan telah diperbarui
        event(new \App\Events\OrderStatusUpdated($order));

        return redirect()
            ->route('admin.marketplace.order.show', $order)
            ->with('success', '✅ Status pesanan #' . $order->number . ' berhasil diperbarui!');
    }

    /**
     * ✅ Konfirmasi pembayaran (ubah ke status paid)
     */
    public function approvePayment(Order $order)
    {
        if (!$order->payment_proof) {
            return back()->with('error', '❌ Tidak ada bukti pembayaran untuk diverifikasi.');
        }

        if ($order->status !== 'awaiting_verification') {
            return back()->with('error', '⚠️ Pesanan tidak sedang menunggu verifikasi.');
        }

        $order->update(['status' => 'paid']);

        // 🔔 Event notifikasi status diperbarui
        event(new \App\Events\OrderStatusUpdated($order));

        return back()->with('success', '✅ Pembayaran untuk pesanan #' . $order->number . ' telah disetujui.');
    }

    /**
     * ❌ Tolak pembayaran (ubah ke status canceled)
     */
    public function rejectPayment(Order $order)
    {
        if ($order->status !== 'awaiting_verification') {
            return back()->with('error', '⚠️ Pesanan ini tidak sedang menunggu verifikasi.');
        }

        $order->update(['status' => 'canceled']);

        // 🔔 Event notifikasi status diperbarui
        event(new \App\Events\OrderStatusUpdated($order));

        return back()->with('success', '🚫 Pembayaran untuk pesanan #' . $order->number . ' telah ditolak.');
    }

    /**
     * 📂 Unduh file desain dari pesanan (jika tersedia)
     */
    public function downloadDesign($orderItemId)
    {
        $item = OrderItem::findOrFail($orderItemId);

        if (!$item->design_file) {
            return redirect()
                ->back()
                ->with('error', '❌ Tidak ada file desain yang diunggah untuk pesanan ini.');
        }

        $filePath = public_path($item->design_file);

        if (!File::exists($filePath)) {
            return redirect()
                ->back()
                ->with('error', '❌ File desain tidak ditemukan di server.');
        }

        return response()->download($filePath);
    }
}
