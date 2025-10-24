<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'number',
        'status',
        'subtotal',
        'shipping_cost',
        'total',
        'shipping_address',
        'payment_proof',

        // 🧩 Tambahan untuk Marketplace
        'product_id',
        'quantity',
        'length',
        'width',
        'order_note',
        'variants',
        'design_file',
        'total_price',
    ];

    protected $casts = [
        'shipping_address' => 'array',
        'variants' => 'array',
    ];

    /**
     * 🔗 Relasi ke item pesanan (order_items)
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * 👤 Relasi ke user (pelanggan)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 💰 Hitung total ulang berdasarkan item (dipakai sistem lama)
     */
    public function recalculateTotals(): void
    {
        $subtotal = $this->items->sum(fn ($item) => $item->subtotal);
        $this->update([
            'subtotal' => $subtotal,
            'total' => $subtotal + $this->shipping_cost,
        ]);
    }

    /**
     * 🧾 Relasi ke produk marketplace (optional)
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * 🧠 Generate nomor order otomatis
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (empty($order->number)) {
                $order->number = 'ORD-' . strtoupper(Str::random(8));
            }
        });
    }

    /**
     * 📂 Path file desain di storage/public/designs
     */
    public function getDesignFileUrlAttribute()
    {
        return $this->design_file
            ? asset('storage/' . $this->design_file)
            : null;
    }
}
