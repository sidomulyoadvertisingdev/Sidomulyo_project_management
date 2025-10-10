<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ChatController extends Controller
{
    /**
     * Menampilkan halaman chat CRM
     */
    public function index()
    {
        // ✅ Pastikan kolom unit_price ada
        if (!Schema::hasColumn('products', 'unit_price')) {
            abort(500, "Kolom 'unit_price' tidak ditemukan di tabel products.");
        }

        // ✅ Tentukan kolom yang diambil
        $columns = ['id', 'name', 'unit_price'];
        if (Schema::hasColumn('products', 'description')) {
            $columns[] = 'description';
        }

        // ✅ Ambil data produk dan pelanggan
        $products = Product::select($columns)
            ->orderBy('created_at', 'desc')
            ->get();

        $customers = Customer::orderBy('created_at', 'desc')->get();

        // ✅ Kirim data ke view chat
        return view('crm.chat.index', compact('products', 'customers'));
    }

    /**
     * 💬 Kirim pesan manual ke pelanggan via WhatsApp
     */
    public function sendMessage(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'body' => 'required|string|max:1000',
        ]);

        $customer = Customer::findOrFail($data['customer_id']);

        // ✅ Simpan pesan ke database
        Message::create([
            'customer_id' => $customer->id,
            'body' => $data['body'],
            'direction' => 'outgoing',
        ]);

        // ✅ Format pesan untuk WhatsApp
        $encoded = urlencode($data['body']);
        $phone = preg_replace('/[^0-9]/', '', $customer->phone);

        // Ubah awalan 0 jadi 62 (kode Indonesia)
        if (substr($phone, 0, 1) === '0') {
            $phone = '62' . substr($phone, 1);
        }

        // ✅ Buat URL kirim WhatsApp
        $waUrl = "https://wa.me/{$phone}?text={$encoded}";

        // 🚀 Redirect langsung ke WhatsApp Web
        return redirect()->away($waUrl);
    }
}
