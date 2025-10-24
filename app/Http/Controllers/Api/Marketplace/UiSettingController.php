<?php

namespace App\Http\Controllers\Api\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\UiSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UiSettingController extends Controller
{
    /**
     * 🧠 Ambil semua pengaturan UI
     * GET /api/marketplace/ui-settings
     */
    public function index()
    {
        $settings = UiSetting::pluck('value', 'key')->toArray();

        $jsonKeys = [
            'footer_column_1',
            'footer_column_2',
            'footer_column_3',
            'footer_socials',
            'footer_partners',
        ];

        foreach ($jsonKeys as $key) {
            if (!empty($settings[$key])) {
                $decoded = json_decode($settings[$key], true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $settings[$key] = $decoded;
                }
            }
        }

        $fileKeys = ['footer_logo', 'footer_qr', 'footer_banner'];

        foreach ($fileKeys as $key) {
            if (!empty($settings[$key])) {
                $settings[$key] = UiSetting::getAssetUrl($settings[$key]);
            }
        }

        $settings = array_merge([
            'footer_logo'     => asset('images/default-logo.png'),
            'footer_text'     => 'Marketplace kreatif untuk reseller & desainer digital.',
            'footer_column_1' => [
                'title' => 'Sidomulyo Project',
                'items' => [
                    ['title' => 'Tentang Kami', 'link' => '/tentang'],
                    ['title' => 'Blog', 'link' => '/blog'],
                ],
            ],
            'footer_column_2' => [
                'title' => 'Beli',
                'items' => [
                    ['title' => 'Edukasi Reseller', 'link' => '/edukasi'],
                    ['title' => 'Daftar Partner', 'link' => '/partner'],
                ],
            ],
            'footer_column_3' => [
                'title' => 'Bantuan & Panduan',
                'items' => [
                    ['title' => 'Kebijakan Privasi', 'link' => '/kebijakan-privasi'],
                    ['title' => 'Syarat dan Ketentuan', 'link' => '/syarat-ketentuan'],
                ],
            ],
            'footer_socials' => [
                'facebook' => '#',
                'instagram' => '#',
                'tiktok' => '#',
                'linkedin' => '#',
            ],
            'footer_partners' => [],
        ], $settings);

        return response()->json([
            'success' => true,
            'message' => 'Pengaturan UI berhasil dimuat.',
            'data' => $settings,
        ]);
    }

    /**
     * 💾 Update pengaturan UI
     * POST /api/marketplace/ui-settings/update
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

        // 🖼️ Upload logo footer
        if ($request->hasFile('footer_logo')) {
            $path = $request->file('footer_logo')->store($dir, $disk);
            UiSetting::updateOrCreate(['key' => 'footer_logo'], ['value' => 'storage/' . $path]);
        }

        // 🧾 Upload QR Code
        if ($request->hasFile('footer_qr')) {
            $path = $request->file('footer_qr')->store($dir, $disk);
            UiSetting::updateOrCreate(['key' => 'footer_qr'], ['value' => 'storage/' . $path]);
        }

        // 🧩 Kolom footer 1–3 (JSON)
        foreach (['footer_column_1', 'footer_column_2', 'footer_column_3'] as $col) {
            if ($request->filled($col)) {
                UiSetting::updateOrCreate(
                    ['key' => $col],
                    ['value' => json_encode($request->input($col), JSON_PRETTY_PRINT)]
                );
            }
        }

        // 🌐 Sosial media (JSON)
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

        return response()->json([
            'success' => true,
            'message' => '✅ Pengaturan UI berhasil diperbarui.',
        ]);
    }
}
