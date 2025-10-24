<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'link',
        'image',
        'active',
    ];

    protected $appends = ['image_url'];

    /**
     * ✅ URL publik untuk gambar slider
     */
    public function getImageUrlAttribute()
    {
        $path = public_path('storage/sliders/' . $this->image);

        if ($this->image && file_exists($path)) {
            return asset('storage/sliders/' . $this->image);
        }

        // fallback
        return asset('images/default-slider.jpg');
    }
}
