<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductMarketplaceImage extends Model
{
    use HasFactory;

    protected $fillable = ['product_marketplace_id', 'image'];

    protected $appends = ['image_url'];

    /**
     * Relasi ke produk utama.
     */
    public function product()
    {
        return $this->belongsTo(ProductMarketplace::class, 'product_marketplace_id');
    }

    /**
     * Accessor untuk URL gambar.
     */
    public function getImageUrlAttribute()
    {
        if ($this->image && file_exists(public_path($this->image))) {
            return asset($this->image);
        }

        return asset('no-image.png');
    }
}
