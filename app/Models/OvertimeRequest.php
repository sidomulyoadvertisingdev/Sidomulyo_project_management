<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OvertimeRequest extends Model
{
    protected $table = 'overtime_requests';

    protected $fillable = [
        'user_id',
        'date',
        'start_time',
        'end_time',
        'total_minutes',
        'reason',
        'status',       // pending, approved, rejected
        'approved_by',
        'approved_at',
        'proof',        // bukti foto lembur
    ];

    protected $casts = [
        'date'        => 'date',
        'approved_at' => 'datetime',
    ];

    /**
     * Relasi ke user yang mengajukan lembur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke user yang menyetujui lembur (admin/HRD)
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
