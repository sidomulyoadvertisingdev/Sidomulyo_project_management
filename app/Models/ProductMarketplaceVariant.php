<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductMarketplaceVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_marketplace_id',
        'name',
        'price',
        'stock',
    ];

    public function product()
    {
        return $this->belongsTo(ProductMarketplace::class, 'product_marketplace_id');
    }
}
