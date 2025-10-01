<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',        // M1 / M2
        'stock',       // jumlah stok
        'unit_price',  // harga satuan
        'description',
    ];

    /**
     * Relasi ke Project (via pivot project_products)
     */
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_products')
                    ->withPivot([
                        'quantity',
                        'width',
                        'height',
                        'total_area',
                        'price',
                        'total_price',
                    ])
                    ->withTimestamps();
    }

    /**
     * Relasi langsung ke ProjectProduct
     */
    public function projectProducts()
    {
        return $this->hasMany(ProjectProduct::class);
    }
}
