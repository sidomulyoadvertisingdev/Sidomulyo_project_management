<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkSchedule extends Model
{
    protected $fillable = [
        'user_id',
        'shift_name',
        'time_in',
        'time_out',
        'break_start',
        'break_end',
        'allow_attendance_during_break',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'allow_attendance_during_break' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
