<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    protected $fillable = [
        'name',
        'sku',
        'category',
        'stock',
        'min_stock',
        'unit',
        'price',
    ];

    public function isBelowReorderPoint(): bool
    {
        return $this->stock < $this->min_stock;
    }
}
