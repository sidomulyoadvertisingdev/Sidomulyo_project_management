<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SlipGaji extends Model
{
    protected $table = 'slip_gajis';

    protected $fillable = [
        'user_id',
        'month',
        'basic_salary',
        'overtime_pay',
        'deductions',
        'total_salary',
        'generated_by'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
