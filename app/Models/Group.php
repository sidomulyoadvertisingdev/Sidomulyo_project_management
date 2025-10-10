<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Group extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'creator_id',
    ];

    /**
     * Relasi ke user pembuat grup
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    /**
     * Relasi ke anggota grup
     */
    public function members()
    {
        return $this->hasMany(GroupMember::class, 'group_id');
    }

    /**
     * Relasi ke undangan grup
     */
    public function invites()
    {
        return $this->hasMany(GroupInvite::class, 'group_id');
    }

    /**
     * Relasi opsional: pesan-pesan dalam grup (kalau tabel messages punya group_id)
     */
    public function messages()
    {
        return $this->hasMany(Message::class, 'group_id');
    }

    /**
     * Scope untuk ambil grup yang user tertentu menjadi anggota
     */
    public function scopeForUser($query, $userId)
    {
        return $query->whereHas('members', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        });
    }

    /**
     * Hitung jumlah anggota
     */
    public function getMembersCountAttribute()
    {
        return $this->members()->count();
    }
}
