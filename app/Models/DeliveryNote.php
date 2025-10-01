<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryNote extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'client_address',
        'date',
        'user_id',
    ];

    // ✅ Supaya $deliveryNote->date otomatis jadi Carbon
    protected $casts = [
        'date' => 'datetime',
    ];

    /**
     * Relasi ke Project
     */
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Relasi ke DeliveryNoteItem (detail barang yang dikirim)
     */
    public function items()
    {
        return $this->hasMany(DeliveryNoteItem::class);
    }

    /**
     * Relasi ke User (pembuat surat jalan)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
