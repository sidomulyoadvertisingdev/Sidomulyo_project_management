<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','work_schedule_id','type','status','photo','latitude','longitude','schedule_snapshot','notes','time'
    ];

    protected $casts = [
        'schedule_snapshot' => 'array',
        'time' => 'datetime',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function schedule() {
        return $this->belongsTo(WorkSchedule::class, 'work_schedule_id');
    }
}
