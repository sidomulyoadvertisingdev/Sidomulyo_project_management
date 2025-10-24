<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class UiSetting extends Model
{
    use HasFactory;

    protected $table = 'ui_settings';

    protected $fillable = ['key', 'value'];

    public $timestamps = false;

    /**
     * 🧠 Ambil setting berdasarkan key (otomatis decode JSON bila perlu)
     */
    public static function getValue($key, $default = null)
    {
        $setting = self::where('key', $key)->value('value');

        if (is_null($setting) || trim($setting) === '') {
            return $default;
        }

        $decoded = json_decode($setting, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            return $decoded;
        }

        return $setting;
    }

    /**
     * 🖼️ Ambil URL penuh untuk aset UI (logo, banner, QR, dll)
     */
    public static function getAssetUrl($path)
    {
        if (empty($path)) {
            return asset('images/default.png');
        }

        // Jika sudah URL penuh
        if (preg_match('/^https?:\/\//', $path)) {
            return $path;
        }

        // Hilangkan prefix 'storage/' jika ada
        $cleanPath = ltrim(preg_replace('/^storage\//', '', $path), '/');

        // Cek file di storage publik
        if (Storage::disk('public')->exists($cleanPath)) {
            return asset('storage/' . $cleanPath);
        }

        // Cek file langsung di public/
        if (file_exists(public_path($path))) {
            return asset($path);
        }

        // Fallback
        return asset('images/default.png');
    }
}
