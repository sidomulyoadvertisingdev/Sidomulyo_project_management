<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductMarketplace extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'image',
        'specifications',
        'active',
    ];

    protected $casts = [
        'specifications' => 'array', // Disimpan dalam format JSON
        'active' => 'boolean',
    ];

    // Menambahkan atribut otomatis di setiap JSON response
    protected $appends = ['image_url', 'gallery_urls'];

    /*
    |--------------------------------------------------------------------------
    | 🔹 RELATIONS
    |--------------------------------------------------------------------------
    */

    /**
     * Relasi ke kategori produk.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi ke foto tambahan (gallery).
     */
    public function images()
    {
        return $this->hasMany(ProductMarketplaceImage::class);
    }

    /**
     * Relasi ke item keranjang (opsional, untuk sistem e-commerce).
     */
    public function cartItems()
    {
        return $this->morphMany(CartItem::class, 'productable');
    }

    /**
     * Relasi ke item pesanan.
     */
    public function orderItems()
    {
        return $this->morphMany(OrderItem::class, 'productable');
    }

    /*
    |--------------------------------------------------------------------------
    | 🔹 ACCESSORS
    |--------------------------------------------------------------------------
    */

    /**
     * Mendapatkan URL gambar utama.
     */
    public function getImageUrlAttribute()
    {
        if ($this->image && file_exists(public_path($this->image))) {
            return asset($this->image);
        }
        return asset('no-image.png');
    }

    /**
     * Mendapatkan daftar URL untuk foto tambahan (gallery).
     */
    public function getGalleryUrlsAttribute()
    {
        if ($this->relationLoaded('images') && $this->images->count()) {
            return $this->images->map(fn($img) => asset($img->image));
        }

        // Jika relasi belum dimuat, coba ambil langsung dari database
        return $this->images()->exists()
            ? $this->images->map(fn($img) => asset($img->image))
            : [];
    }

    /**
     * Menampilkan spesifikasi produk dalam format teks.
     */
    public function getSpecificationsTextAttribute()
    {
        if (is_array($this->specifications)) {
            return implode(', ', array_map(
                fn($key, $value) => ucfirst($key) . ': ' . $value,
                array_keys($this->specifications),
                $this->specifications
            ));
        }
        return $this->specifications ?? '-';
    }
    public function variants()
{
    return $this->hasMany(ProductMarketplaceVariant::class, 'product_marketplace_id');
}
}
