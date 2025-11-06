<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    /**
     * 🧱 Kolom yang dapat diisi secara mass assignment
     */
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
    public function getIconUrlAttribute(): string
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
     * 🧩 Auto generate slug dari nama kategori saat create/update
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });

        static::updating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    /**
     * 🏷️ Relasi ke produk marketplace
     */
    public function marketplaceProducts()
    {
        return $this->hasMany(ProductMarketplace::class, 'category_id');
    }

    /**
     * 🤝 Relasi ke produk reseller
     */
    public function resellerProducts()
    {
        return $this->hasMany(ProductReseller::class, 'category_id');
    }
}
