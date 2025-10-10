<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'note',
    ];

    /**
     * Relasi ke pesan (Message)
     * Setiap customer bisa punya banyak pesan.
     */
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Ambil pesan terakhir (untuk preview di sidebar chat)
     */
    public function lastMessage()
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }
}
