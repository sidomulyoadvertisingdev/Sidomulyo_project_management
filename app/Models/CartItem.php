<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'productable_id',
        'productable_type',
        'qty',
        'price',
        'options'
    ];

    protected $casts = [
        'options' => 'array'
    ];

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function productable()
    {
        return $this->morphTo();
    }
}
