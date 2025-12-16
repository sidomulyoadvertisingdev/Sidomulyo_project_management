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

    /* ========================================================
     | 📋 MASS ASSIGNMENT
     ======================================================== */
    protected $fillable = [
        'name',
        'email',
        'phone',              // ✅ Tambahan untuk login via no HP
        'password',
        'profile_photo',
        'daily_rate',         // ✅ Gaji harian (project)
        'hourly_rate',        // ✅ Gaji per jam (lembur)
        'work_schedule_id',   // ✅ Jadwal kerja (absensi)
    ];

    /* ========================================================
     | 🔒 HIDDEN FIELDS
     ======================================================== */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /* ========================================================
     | 🧠 CASTING
     ======================================================== */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /* ========================================================
     | 📎 RELASI PROJECT & TASK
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
     | 🧑‍🔧 RELASI MANPOWER
     ======================================================== */
    public function manpowerInvites()
    {
        return $this->hasMany(ManpowerInvite::class);
    }

    /* ========================================================
     | 🧩 FOTO PROFIL (Accessor)
     ======================================================== */
    public function getProfilePhotoUrlAttribute()
    {
        return $this->profile_photo
            ? asset('storage/' . $this->profile_photo)
            : asset('images/default-avatar.png');
    }

    /* ========================================================
     | 💼 MARKETING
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
     | 🧑‍💼 CLIENT
     ======================================================== */
    public function clients()
    {
        return $this->hasMany(Client::class);
    }

    /* ========================================================
     | 💬 CHAT GROUP (Chatify)
     ======================================================== */
    public function chatGroups()
    {
        return $this->belongsToMany(ChatGroup::class, 'chat_group_user');
    }

    /* ========================================================
     | 🕒 WORK SCHEDULE (Absensi)
     ======================================================== */
    public function workSchedule()
    {
        return $this->belongsTo(WorkSchedule::class);
    }

    /* ========================================================
     | ⏰ ATTENDANCE (Absensi)
     ======================================================== */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /* ========================================================
     | 🛍️ MARKETPLACE RELATIONS
     ======================================================== */
    public function reseller()
    {
        return $this->hasOne(Reseller::class);
    }

    public function affiliate()
    {
        return $this->hasOne(Affiliate::class);
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function domains()
    {
        return $this->hasMany(Domain::class);
    }

    public function overtimes()
{
    return $this->hasMany(\App\Models\OvertimeRequest::class);
}

}
