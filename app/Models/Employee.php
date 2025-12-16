<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'nip', 'nik', 'gender', 'phone', 'address',
        'birth_date', 'birth_place', 'marital_status',
        'position', 'department', 'employment_status',
        'join_date', 'end_date',
        'base_salary', 'meal_allowance', 'transport_allowance', 'other_allowance',
        'shift_type', 'is_shift',
        'active'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
