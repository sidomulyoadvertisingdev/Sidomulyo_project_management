<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    /**
     * 📥 Menampilkan halaman utama Chat CRM
     */
    public function index()
    {
        try {
            // ✅ Pastikan tabel 'products' dan 'customers' tersedia
            if (!Schema::hasTable('products') || !Schema::hasTable('customers')) {
                abort(500, "Tabel 'products' atau 'customers' tidak ditemukan di database.");
            }

            // ✅ Cek kolom penting di tabel products
            $columns = ['id', 'name'];
            if (Schema::hasColumn('products', 'unit_price')) {
                $columns[] = 'unit_price';
            }
            if (Schema::hasColumn('products', 'description')) {
                $columns[] = 'description';
            }

            // ✅ Ambil data produk & pelanggan
            $products = Product::select($columns)
                ->orderBy('created_at', 'desc')
                ->get();

            $customers = Customer::orderBy('created_at', 'desc')->get();

            // ✅ Kirim data ke view
            // Pastikan view: resources/views/crm/chat/index.blade.php
            return view('crm.chat.index', compact('products', 'customers'));

        } catch (\Throwable $e) {
            Log::error('Gagal memuat halaman Chat CRM', [
                'error' => $e->getMessage(),
            ]);

            return response()->view('errors.500', [
                'message' => 'Terjadi kesalahan saat memuat halaman chat. Silakan periksa konfigurasi database.',
            ], 500);
        }
    }

    /**
     * 💬 Mengirim pesan manual ke pelanggan via WhatsApp
     */
    public function sendMessage(Request $request)
    {
        try {
            // 🧩 Validasi input
            $data = $request->validate([
                'customer_id' => 'required|exists:customers,id',
                'body'        => 'required|string|max:1000',
            ]);

            $customer = Customer::findOrFail($data['customer_id']);

            // 💾 Simpan pesan ke database (jika tabel messages ada)
            if (Schema::hasTable('messages')) {
                Message::create([
                    'customer_id' => $customer->id,
                    'body'        => $data['body'],
                    'direction'   => 'outgoing',
                ]);
            }

            // ☎️ Normalisasi nomor WhatsApp
            $phone = preg_replace('/[^0-9]/', '', $customer->phone ?? '');
            if (substr($phone, 0, 1) === '0') {
                $phone = '62' . substr($phone, 1);
            }

            if (empty($phone)) {
                return back()->with('error', 'Nomor WhatsApp pelanggan tidak valid.');
            }

            // 🌐 Encode pesan
            $encodedMessage = urlencode($data['body']);
            $waUrl = "https://wa.me/{$phone}?text={$encodedMessage}";

            // 🚀 Redirect user ke WhatsApp Web / Mobile
            return redirect()->away($waUrl);

        } catch (\Throwable $e) {
            Log::error('Gagal mengirim pesan chat CRM', [
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Terjadi kesalahan saat mengirim pesan.');
        }
    }
}
