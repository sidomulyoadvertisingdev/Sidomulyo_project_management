<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles; // <-- impor trait

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles; 
    // ^-- tambahkan HasRoles di sini

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_photo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relasi ke Project
    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    // Relasi ke Task
    public function tasks()
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    // Akses foto profil
    public function getProfilePhotoUrlAttribute()
    {
        return $this->profile_photo
            ? asset('storage/' . $this->profile_photo)
            : asset('images/default-avatar.png');
    }

    // manpower

public function manpowerInvites()
{
    return $this->hasMany(ManpowerInvite::class);
}

    
}
