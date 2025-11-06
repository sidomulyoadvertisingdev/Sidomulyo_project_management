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

        // 🧩 Marketplace-specific fields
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
     * 🧾 Relasi ke produk marketplace
     * (Jika order langsung berasal dari 1 produk marketplace)
     */
    public function product()
    {
        return $this->belongsTo(ProductMarketplace::class, 'product_id');
    }

    /**
     * 💰 Hitung ulang total berdasarkan item-item pesanan
     */
    public function recalculateTotals(): void
    {
        $subtotal = $this->items->sum(fn($item) => $item->subtotal ?? 0);
        $this->update([
            'subtotal' => $subtotal,
            'total' => $subtotal + ($this->shipping_cost ?? 0),
        ]);
    }

    /**
     * 🧠 Generate nomor order otomatis (jika belum ada)
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (empty($order->number)) {
                $order->number = 'ORD-' . strtoupper(Str::random(8));
            }

            // Jika belum ada status, set default ke pending
            if (empty($order->status)) {
                $order->status = 'pending';
            }
        });
    }

    /**
     * 📂 Dapatkan URL file desain (jika tersedia)
     */
    public function getDesignFileUrlAttribute()
    {
        if ($this->design_file) {
            // Jika path sudah menyertakan storage/, kembalikan langsung
            if (str_contains($this->design_file, 'storage/')) {
                return asset($this->design_file);
            }

            // Jika hanya menyimpan nama file relatif
            return asset('storage/' . $this->design_file);
        }

        return null;
    }

    /**
     * 🧾 Dapatkan status label lebih manusiawi (opsional)
     */
    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'pending' => 'Menunggu Pembayaran',
            'awaiting_verification' => 'Menunggu Verifikasi',
            'paid' => 'Sudah Dibayar',
            'processing' => 'Sedang Diproses',
            'shipped' => 'Dalam Pengiriman',
            'completed' => 'Selesai',
            'canceled' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    /**
     * 🧾 Dapatkan ringkasan order (untuk API / dashboard)
     */
    public function summary(): array
    {
        return [
            'number' => $this->number,
            'status' => $this->status,
            'status_label' => $this->status_label,
            'total' => (int) $this->total,
            'total_price' => (int) ($this->total_price ?? 0),
            'created_at' => $this->created_at?->format('d M Y H:i'),
            'user' => $this->user ? [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email,
            ] : null,
        ];
    }
}
