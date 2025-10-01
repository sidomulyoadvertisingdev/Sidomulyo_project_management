<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_photo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Relasi ke Project
     */
    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    /**
     * Relasi ke Task
     */
    public function tasks()
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    /**
     * Relasi ke ManpowerInvite
     */
    public function manpowerInvites()
    {
        return $this->hasMany(ManpowerInvite::class);
    }

    /**
     * Akses foto profil
     */
    public function getProfilePhotoUrlAttribute()
    {
        return $this->profile_photo
            ? asset('storage/' . $this->profile_photo)
            : asset('images/default-avatar.png');
    }

    public function marketingRule()
{
    return $this->hasOne(MarketingRule::class);
}

public function marketingShares()
{
    return $this->hasMany(MarketingShare::class);
}

}
