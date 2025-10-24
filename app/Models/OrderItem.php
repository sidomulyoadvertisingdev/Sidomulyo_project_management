<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'productable_type',
        'productable_id',
        'name',
        'qty',
        'price',
        'length',
        'width',
        'area',
        'variants',
        'design_file',
        'note',
    ];

    protected $casts = [
        'variants' => 'array',
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'area' => 'decimal:2',
        'price' => 'decimal:2',
    ];

    /**
     * 🔗 Relasi ke pesanan utama (order)
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * 🔗 Relasi fleksibel ke produk (marketplace / reseller)
     */
    public function productable()
    {
        return $this->morphTo();
    }

    /**
     * 💵 Subtotal (harga * qty)
     */
    public function getSubtotalAttribute(): float
    {
        $variantsTotal = collect($this->variants)->sum('price') ?? 0;
        $base = ($this->price * ($this->area ?? 1)) * $this->qty;
        return $base + $variantsTotal;
    }

    /**
     * 📂 URL file desain (jika ada)
     */
    public function getDesignFileUrlAttribute(): ?string
    {
        return $this->design_file ? asset($this->design_file) : null;
    }
}
