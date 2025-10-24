<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductReseller extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price_reseller',
        'stock',
        'image',
        'specifications',
        'active'
    ];

    protected $casts = [
        'specifications' => 'array',
        'active' => 'boolean'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function cartItems()
    {
        return $this->morphMany(CartItem::class, 'productable');
    }

    public function orderItems()
    {
        return $this->morphMany(OrderItem::class, 'productable');
    }
}
