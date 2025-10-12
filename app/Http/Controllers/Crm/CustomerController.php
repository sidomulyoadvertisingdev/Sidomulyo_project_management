<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CustomerController extends Controller
{
    /**
     * 👥 Menampilkan daftar semua customer (CRM)
     */
    public function index()
    {
        // Ambil daftar pelanggan terbaru (20 per halaman)
        $customers = Customer::orderBy('created_at', 'desc')->paginate(20);

        // Pastikan view-nya ada di: resources/views/crm/customers/index.blade.php
        return view('crm.customers.index', compact('customers'));
    }

    /**
     * ➕ Menampilkan form tambah customer baru
     */
    public function create()
    {
        // Pastikan view-nya ada di: resources/views/crm/customers/create.blade.php
        return view('crm.customers.create');
    }

    /**
     * 💾 Menyimpan customer baru ke database
     */
    public function store(Request $request)
    {
        try {
            // ✅ Validasi input
            $data = $request->validate([
                'name'  => 'required|string|max:255',
                'phone' => 'required|string|max:20|unique:customers,phone',
                'email' => 'nullable|email|max:255',
                'note'  => 'nullable|string|max:500',
            ]);

            // ✅ Simpan ke database
            Customer::create($data);

            // ✅ Redirect ke daftar customer
            return redirect()
                ->route('crm.customers.index')
                ->with('success', '✅ Customer berhasil ditambahkan.');
        } catch (\Throwable $e) {
            Log::error('Gagal menambahkan customer', [
                'error' => $e->getMessage(),
                'data' => $request->all(),
            ]);

            return back()
                ->withErrors(['error' => 'Terjadi kesalahan saat menyimpan data.'])
                ->withInput();
        }
    }
}
