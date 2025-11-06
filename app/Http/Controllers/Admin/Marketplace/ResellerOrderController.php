<?php

namespace App\Http\Controllers\Admin\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ResellerOrderController extends Controller
{
    /**
     * 📦 Tampilkan daftar pesanan khusus reseller
     */
    public function index()
    {
        $orders = Order::with(['user', 'items.productable'])
            ->where('order_type', 'reseller') // ✅ hanya pesanan reseller
            ->latest()
            ->paginate(15);

        return view('admin.marketplace.reseller_order.index', compact('orders'));
    }

    /**
     * 👁️ Detail pesanan reseller
     */
    public function show(Order $order)
    {
        if ($order->order_type !== 'reseller') {
            abort(404, 'Pesanan bukan milik reseller.');
        }

        $order->load(['user', 'items.productable']);

        // ✅ Decode varian agar terbaca di Blade
        foreach ($order->items as $item) {
            if (is_string($item->variants)) {
                $decoded = json_decode($item->variants, true);
                $item->variants = json_last_error() === JSON_ERROR_NONE ? $decoded : [];
            }
        }

        // ✅ Data pembeli
        $buyer = [
            'name'  => $order->buyer_name ?? ($order->user->name ?? '-'),
            'email' => $order->buyer_email ?? ($order->user->email ?? '-'),
            'phone' => $order->buyer_phone ?? ($order->user->phone ?? '-'),
        ];

        return view('admin.marketplace.reseller_order.show', compact('order', 'buyer'));
    }

    /**
     * 🔄 Update status pesanan reseller
     */
    public function updateStatus(Request $request, Order $order)
    {
        if ($order->order_type !== 'reseller') {
            abort(404, 'Pesanan bukan milik reseller.');
        }

        $request->validate([
            'status' => 'required|in:pending,awaiting_verification,paid,processing,shipped,completed,canceled',
        ]);

        $oldStatus = $order->status;
        $order->update(['status' => $request->status]);

        if ($oldStatus !== $order->status) {
            event(new \App\Events\OrderStatusUpdated($order));
        }

        return redirect()
            ->route('admin.marketplace.reseller-order.show', $order)
            ->with('success', "✅ Status pesanan #{$order->number} berhasil diperbarui menjadi '{$order->status}'.");
    }

    /**
     * ✅ Konfirmasi pembayaran (ubah ke status 'paid')
     */
    public function approvePayment(Order $order)
    {
        if ($order->order_type !== 'reseller') {
            abort(404, 'Pesanan bukan milik reseller.');
        }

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
     * ❌ Tolak pembayaran
     */
    public function rejectPayment(Order $order)
    {
        if ($order->order_type !== 'reseller') {
            abort(404, 'Pesanan bukan milik reseller.');
        }

        if ($order->status !== 'awaiting_verification') {
            return back()->with('error', '⚠️ Pesanan ini tidak sedang menunggu verifikasi pembayaran.');
        }

        $order->update(['status' => 'canceled']);
        event(new \App\Events\OrderStatusUpdated($order));

        return back()->with('success', "🚫 Pembayaran untuk pesanan #{$order->number} telah ditolak.");
    }

    /**
     * 📂 Unduh file desain pesanan reseller
     */
    public function downloadDesign($orderItemId)
    {
        $item = OrderItem::findOrFail($orderItemId);

        if (empty($item->design_file)) {
            return back()->with('error', '❌ Tidak ada file desain untuk pesanan ini.');
        }

        $filePath = public_path($item->design_file);

        if (!File::exists($filePath)) {
            return back()->with('error', '❌ File desain tidak ditemukan.');
        }

        $fileName = basename($filePath);

        return response()->download($filePath, $fileName, [
            'Content-Type' => mime_content_type($filePath),
        ]);
    }
}
