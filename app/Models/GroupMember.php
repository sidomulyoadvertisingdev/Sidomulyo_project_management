<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GroupMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_id',
        'user_id',
        'role',
    ];

    /**
     * Relasi ke grup
     */
    public function group()
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    /**
     * Relasi ke user
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Scope: ambil semua member dari grup tertentu
     */
    public function scopeForGroup($query, $groupId)
    {
        return $query->where('group_id', $groupId);
    }

    /**
     * Scope: ambil semua grup yang dimiliki user tertentu
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope: ambil creator grup
     */
    public function scopeCreator($query)
    {
        return $query->where('role', 'creator');
    }

    /**
     * Scope: ambil admin grup
     */
    public function scopeAdmin($query)
    {
        return $query->where('role', 'admin');
    }

    /**
     * Cek apakah member adalah creator
     */
    public function getIsCreatorAttribute()
    {
        return $this->role === 'creator';
    }

    /**
     * Cek apakah member adalah admin
     */
    public function getIsAdminAttribute()
    {
        return $this->role === 'admin';
    }

    /**
     * Cek apakah member adalah member biasa
     */
    public function getIsMemberAttribute()
    {
        return $this->role === 'member';
    }
}
