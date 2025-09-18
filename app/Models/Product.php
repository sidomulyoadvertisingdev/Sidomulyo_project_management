<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'stock',
        'unit_price',
        'description',
    ];

    // 🔹 Relasi ke Project lewat pivot
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_product')
                    ->withPivot(['quantity', 'width', 'height', 'total_area', 'price', 'total_price'])
                    ->withTimestamps();
    }
}
