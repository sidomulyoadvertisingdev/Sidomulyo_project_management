<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Support\Facades\Schema;

class WhatsAppController extends Controller
{
    public function index()
    {
        // ✅ Pastikan kolom unit_price ada
        if (!Schema::hasColumn('products', 'unit_price')) {
            abort(500, "Kolom 'unit_price' tidak ditemukan di tabel products.");
        }

        // ✅ Ambil produk lengkap (id, name, unit_price, description jika ada)
        $columns = ['id', 'name', 'unit_price'];
        if (Schema::hasColumn('products', 'description')) {
            $columns[] = 'description';
        }

        $products = Product::select($columns)
            ->orderBy('created_at', 'desc')
            ->get();

        $customers = Customer::orderBy('created_at', 'desc')->get();

        return view('crm.whatsapp.index', compact('products', 'customers'));
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'customer_id'   => 'required|exists:customers,id',
            'product_id'    => 'required|exists:products,id',
            'panjang'       => 'nullable|numeric|min:0',
            'lebar'         => 'nullable|numeric|min:0',
            'lebihan_bahan' => 'nullable|numeric|min:0',
            'extra_price'   => 'nullable|numeric|min:0',
            'finishing'     => 'nullable|string|max:255',
        ]);

        $customer = Customer::findOrFail($data['customer_id']);
        $product  = Product::findOrFail($data['product_id']);

        // ✅ Ambil harga dari kolom 'unit_price'
        $hargaSatuan = $product->unit_price ?? 0;

        if ($hargaSatuan <= 0) {
            $editUrl = route('products.edit', $product->id);
            return back()->with('error', "⚠️ Produk <strong>{$product->name}</strong> belum memiliki harga satuan.<br>
                <a href='{$editUrl}' class='text-blue-600 underline'>Klik di sini untuk menambahkan harga.</a>");
        }

        // ✅ Hitung total
        $p = $data['panjang'] ?? 0;
        $l = $data['lebar'] ?? 0;
        $lebihan = $data['lebihan_bahan'] ?? 0;
        $extra = $data['extra_price'] ?? 0;

        $area = $p * $l;
        $totalArea = $area + $lebihan; // total area termasuk lebihan bahan
        $subtotal = $hargaSatuan * $totalArea;
        $totalHarga = $subtotal + $extra;

        // ✅ Susun pesan WhatsApp
        $message = "*📦 Detail Pesanan:*\n";
        $message .= "Nama Produk: {$product->name}\n";
        $message .= "Ukuran: {$p}m x {$l}m (" . number_format($area, 2) . " m²)\n";
        $message .= "Lebihan Bahan: {$lebihan} m²\n";
        $message .= "Total Area: " . number_format($totalArea, 2) . " m²\n";
        $message .= "Harga Satuan: Rp " . number_format($hargaSatuan, 0, ',', '.') . " /m²\n";
        $message .= "Subtotal: Rp " . number_format($subtotal, 0, ',', '.') . "\n";
        if ($extra > 0) {
            $message .= "Tambahan Harga: Rp " . number_format($extra, 0, ',', '.') . "\n";
        }
        if (!empty($product->description)) {
            $message .= "Deskripsi: {$product->description}\n";
        }
        if (!empty($data['finishing'])) {
            $message .= "Finishing: {$data['finishing']}\n";
        }

        $message .= "\n*Total Harga:* Rp " . number_format($totalHarga, 0, ',', '.') . "\n";
        $message .= "\nTerima kasih telah menghubungi kami, {$customer->name}! 🙏";

        // ✅ Redirect langsung ke WhatsApp
        $encodedMessage = urlencode($message);
        $phone = preg_replace('/[^0-9]/', '', $customer->phone);

        // Jika nomor diawali 0, ubah jadi format internasional 62
        if (substr($phone, 0, 1) === '0') {
            $phone = '62' . substr($phone, 1);
        }

        $waUrl = "https://wa.me/{$phone}?text={$encodedMessage}";

        // 🚀 Redirect ke WhatsApp
        return redirect()->away($waUrl);
    }
}
