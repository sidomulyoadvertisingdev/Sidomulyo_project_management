<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    protected $fillable = [
        'invoice_id',
        'description',
        'note',
        'quantity',
        'unit_price',
        'total',
    ];

    /* Relasi ke Invoice */
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    /* Hitung total otomatis kalau belum diisi */
    protected static function booted()
    {
        static::saving(function ($item) {
            $item->total = $item->quantity * $item->unit_price;
        });
    }
}
