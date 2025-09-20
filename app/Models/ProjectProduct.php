<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectProduct extends Model
{
    protected $fillable = [
        'project_id',
        'product_id',
        'quantity',
        'width',
        'height',
        'total_area',
        'price',
        'total_price',
    ];

    // Relasi ke Project
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // Relasi ke Product (katalog)
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function deliveryNoteItems()
{
    return $this->hasMany(DeliveryNoteItem::class, 'product_id', 'product_id')
                ->whereHas('deliveryNote', fn($q) => $q->where('project_id', $this->project_id));
}

}
