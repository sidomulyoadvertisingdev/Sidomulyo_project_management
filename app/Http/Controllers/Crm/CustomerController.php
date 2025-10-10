<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CustomerController extends Controller
{
    /**
     * Menampilkan daftar semua customer.
     */
    public function index()
    {
        $customers = Customer::orderBy('created_at', 'desc')->paginate(20);
        return view('crm.customers.index', compact('customers'));
    }

    /**
     * Menampilkan form tambah customer baru.
     */
    public function create()
    {
        return view('crm.customers.create');
    }

    /**
     * Menyimpan customer baru ke database.
     */
    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'phone' => 'required|string|max:20|unique:customers,phone',
                'email' => 'nullable|email|max:255',
                'note' => 'nullable|string|max:500',
            ]);

            Customer::create($data);

            return redirect()
                ->route('crm.customers')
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
