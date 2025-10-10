<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GroupInvite extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_id',
        'invited_by',
        'email',
        'token',
        'accepted',
    ];

    protected $casts = [
        'accepted' => 'boolean',
    ];

    /**
     * Relasi ke grup
     */
    public function group()
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    /**
     * Relasi ke user yang mengundang
     */
    public function inviter()
    {
        return $this->belongsTo(User::class, 'invited_by');
    }

    /**
     * Scope: hanya undangan yang belum diterima
     */
    public function scopePending($query)
    {
        return $query->where('accepted', false);
    }

    /**
     * Scope: hanya undangan yang sudah diterima
     */
    public function scopeAccepted($query)
    {
        return $query->where('accepted', true);
    }

    /**
     * Dapatkan link undangan otomatis
     */
    public function getInviteLinkAttribute()
    {
        return url("/api/groups/invite/accept/{$this->token}");
    }
}
