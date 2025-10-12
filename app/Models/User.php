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
        'daily_rate',        // ✅ Tambahan untuk perhitungan gaji harian
        'hourly_rate',       // ✅ Jika juga pakai gaji lembur per jam
        'work_schedule_id',  // ✅ Jika user terhubung ke jadwal kerja
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /* ========================================================
     | 📌 RELASI PROJECT & TASK
     ======================================================== */
    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    /* ========================================================
     | 📌 RELASI MANPOWER
     ======================================================== */
    public function manpowerInvites()
    {
        return $this->hasMany(ManpowerInvite::class);
    }

    /* ========================================================
     | 📌 FOTO PROFIL (Accessor)
     ======================================================== */
    public function getProfilePhotoUrlAttribute()
    {
        return $this->profile_photo
            ? asset('storage/' . $this->profile_photo)
            : asset('images/default-avatar.png');
    }

    /* ========================================================
     | 📌 MARKETING
     ======================================================== */
    public function marketingRule()
    {
        return $this->hasOne(MarketingRule::class);
    }

    public function marketingShares()
    {
        return $this->hasMany(MarketingShare::class);
    }

    /* ========================================================
     | 📌 CLIENT
     ======================================================== */
    public function clients()
    {
        return $this->hasMany(Client::class);
    }

    /* ========================================================
     | 📌 CHAT GROUP (Chatify)
     ======================================================== */
    public function chatGroups()
    {
        return $this->belongsToMany(ChatGroup::class, 'chat_group_user');
    }

    /* ========================================================
     | 📌 WORK SCHEDULE (Absensi)
     ======================================================== */
    public function workSchedule()
    {
        return $this->belongsTo(WorkSchedule::class);
    }

    /* ========================================================
     | 📌 ATTENDANCE (Absensi)
     ======================================================== */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
