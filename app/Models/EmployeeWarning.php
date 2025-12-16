<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeWarning extends Model
{
    protected $fillable = [
        'employee_id',
        'sp_level',
        'description',
        'issued_at',
        'evidence'
    ];

    protected $casts = [
        'issued_at' => 'date',
        'evidence' => 'array'
    ];
}
