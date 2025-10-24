<?php

namespace App\Http\Controllers\Admin\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\UiSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UiSettingController extends Controller
{
    /**
     * 📋 Tampilkan halaman pengaturan UI (footer, logo, dsb)
     */
    public function index()
    {
        // Ambil semua setting dari tabel ui_settings
        $settings = UiSetting::pluck('value', 'key')->toArray();

        // Decode beberapa kolom JSON agar mudah ditampilkan di form
        foreach (['footer_column_1', 'footer_column_2', 'footer_column_3', 'footer_partners', 'footer_socials'] as $key) {
            if (!empty($settings[$key])) {
                $decoded = json_decode($settings[$key], true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $settings[$key] = $decoded;
                }
            }
        }

        return view('admin.marketplace.ui-settings.index', compact('settings'));
    }

    /**
     * 💾 Simpan perubahan pengaturan footer
     */
    public function update(Request $request)
    {
        $request->validate([
            'footer_logo' => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048',
            'footer_qr' => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048',
            'footer_socials' => 'nullable|array',
            'footer_partners.*' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        $disk = 'public';
        $dir = 'ui';

        // 🖼️ Upload logo
        if ($request->hasFile('footer_logo')) {
            $path = $request->file('footer_logo')->store($dir, $disk);
            UiSetting::updateOrCreate(['key' => 'footer_logo'], ['value' => 'storage/' . $path]);
        }

        // 🧾 Upload QR Code
        if ($request->hasFile('footer_qr')) {
            $path = $request->file('footer_qr')->store($dir, $disk);
            UiSetting::updateOrCreate(['key' => 'footer_qr'], ['value' => 'storage/' . $path]);
        }

        // 🧩 Kolom footer 1–3
        foreach (['footer_column_1', 'footer_column_2', 'footer_column_3'] as $col) {
            if ($request->filled($col)) {
                UiSetting::updateOrCreate(
                    ['key' => $col],
                    ['value' => json_encode($request->input($col), JSON_PRETTY_PRINT)]
                );
            }
        }

        // 🌐 Sosial media
        if ($request->filled('footer_socials')) {
            UiSetting::updateOrCreate(
                ['key' => 'footer_socials'],
                ['value' => json_encode($request->input('footer_socials'), JSON_PRETTY_PRINT)]
            );
        }

        // 🤝 Partner images
        if ($request->hasFile('footer_partners')) {
            $partners = [];
            foreach ($request->file('footer_partners') as $file) {
                $path = $file->store($dir . '/partners', $disk);
                $partners[] = ['image' => 'storage/' . $path];
            }

            UiSetting::updateOrCreate(
                ['key' => 'footer_partners'],
                ['value' => json_encode($partners, JSON_PRETTY_PRINT)]
            );
        }

        return redirect()
            ->route('admin.marketplace.ui-settings.index')
            ->with('success', '✅ Pengaturan footer berhasil diperbarui.');
    }
}
