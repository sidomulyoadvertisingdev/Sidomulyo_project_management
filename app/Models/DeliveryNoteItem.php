<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryNoteItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'delivery_note_id',
        'project_product_id',
        'product_id',
        'qty',
    ];

    /**
     * Relasi ke DeliveryNote (header surat jalan)
     */
    public function deliveryNote()
    {
        return $this->belongsTo(DeliveryNote::class);
    }

    /**
     * Relasi ke ProjectProduct (produk yang dipesan di project)
     */
    public function projectProduct()
    {
        return $this->belongsTo(ProjectProduct::class, 'project_product_id');
    }

    /**
     * Relasi ke Product (data produk asli)
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
