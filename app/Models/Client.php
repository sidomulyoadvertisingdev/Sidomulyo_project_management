<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'npwp',
        'finance_contact',
        'user_id',
    ];

    /**
     * Relasi ke user pemilik.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope khusus: Filter client berdasarkan role user login.
     * - Super Admin → lihat semua
     * - User biasa → lihat client miliknya sendiri
     */
    public function scopeVisibleTo($query, $user)
    {
        if ($user && !$user->hasRole('Super Admin')) {
            return $query->where('user_id', $user->id);
        }

        // Super Admin: tidak difilter (lihat semua)
        return $query;
    }
}
