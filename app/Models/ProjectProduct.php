<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectProduct extends Model
{
    use HasFactory;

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

    /**
     * Relasi ke Project
     */
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Relasi ke Produk
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Relasi ke DeliveryNoteItem
     * 
     * Penting: disambungkan lewat project_product_id
     */
    public function deliveryNoteItems()
    {
        return $this->hasMany(DeliveryNoteItem::class, 'project_product_id');
    }

    /**
     * Hitung total qty yang sudah dikirim
     */
    public function getDeliveredQtyAttribute()
    {
        return $this->deliveryNoteItems()->sum('qty');
    }

    /**
     * Hitung sisa qty yang belum dikirim
     */
    public function getRemainingQtyAttribute()
    {
        return max(0, $this->quantity - $this->delivered_qty);
    }
}
