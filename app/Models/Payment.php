<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'user_id',
        'amount',
        'payment_date',
        'method',
        'notes',
        'status', // tambahkan kalau pakai status (pending, approved, rejected)
    ];

    /**
     * Casting kolom agar otomatis jadi Carbon instance
     */
    protected $casts = [
        'payment_date' => 'date',
    ];

    // 🔗 Relasi ke Invoice
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    // 🔗 Relasi ke User (si pencatat pembayaran)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
