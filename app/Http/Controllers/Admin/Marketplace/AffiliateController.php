<?php

namespace App\Http\Controllers\Admin\Marketplace;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AffiliateController extends Controller
{
    /**
     * Tampilkan halaman pengaturan affiliate global
     */
    public function index()
    {
        // kalau nanti ada model AffiliateSetting, kita ambil datanya di sini
        // misal: $settings = AffiliateSetting::first();
        $settings = null;

        return view('admin.marketplace.affiliate.index', compact('settings'));
    }

    /**
     * Update pengaturan affiliate global
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'default_commission' => 'required|numeric|min:0',
        ]);

        // contoh update data affiliate setting
        // $setting = AffiliateSetting::findOrFail($id);
        // $setting->update(['default_commission' => $request->default_commission]);

        return redirect()->route('admin.marketplace.affiliate.index')
            ->with('success', 'Pengaturan affiliate berhasil diperbarui.');
    }
}
