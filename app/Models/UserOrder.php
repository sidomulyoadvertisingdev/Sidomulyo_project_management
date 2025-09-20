<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserOrder extends Model
{
    protected $table = 'user_orders'; // pastikan nama tabel sesuai di DB

    protected $fillable = [
        'user_id',
        'product_name',
        'qty',
        'price',
        'total',
        'invoice_id',
    ];

    /* =======================
     |  🔗 Relasi
     ======================= */
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
