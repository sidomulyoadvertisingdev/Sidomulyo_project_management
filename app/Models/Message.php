<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    /**
     * Kolom yang bisa diisi massal.
     * Pastikan kolom ini juga ada di migration tabel `messages`.
     */
    protected $fillable = [
        'customer_id',          // relasi ke pelanggan
        'user_id',              // relasi ke user (admin yang mengirim)
        'from',                 // nomor pengirim (WhatsApp ID bisnis)
        'to',                   // nomor penerima (nomor pelanggan)
        'body',                 // isi pesan teks
        'is_incoming',          // true = pesan masuk dari pelanggan, false = keluar
        'whatsapp_message_id',  // ID pesan dari API (untuk webhook update status)
        'status',               // status pesan: pending, sent, delivered, read
        'delivered_at',         // waktu pesan terkirim
        'read_at',              // waktu pesan dibaca
        'meta',                 // JSON metadata tambahan
    ];

    /**
     * Casting otomatis untuk kolom tertentu.
     */
    protected $casts = [
        'is_incoming'   => 'boolean',
        'delivered_at'  => 'datetime',
        'read_at'       => 'datetime',
        'meta'          => 'array',
    ];

    /**
     * Relasi ke model Customer.
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Relasi ke model User (pengirim pesan).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
