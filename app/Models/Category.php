<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'icon',
    ];

    /**
     * ✅ Tambahkan otomatis field "icon_url" saat model dikonversi ke array/JSON.
     */
    protected $appends = ['icon_url'];

    /**
     * 🖼️ Dapatkan URL lengkap ikon kategori (untuk API / Blade)
     */
    public function getIconUrlAttribute()
    {
        $path = public_path('storage/icons/' . $this->icon);

        if ($this->icon && file_exists($path)) {
            // ✅ Jika file ada di public/storage/icons
            return asset('storage/icons/' . $this->icon);
        }

        // 🔁 Fallback ke ikon default jika belum ada
        return asset('images/default-category.png');
    }

    /**
     * 🏷️ Relasi ke produk marketplace
     */
    public function marketplaceProducts()
    {
        return $this->hasMany(ProductMarketplace::class);
    }

    /**
     * 🤝 Relasi ke produk reseller
     */
    public function resellerProducts()
    {
        return $this->hasMany(ProductReseller::class);
    }
}
