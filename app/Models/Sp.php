<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sp extends Model
{
    protected $table = 'sp';

    protected $fillable = [
        'user_id',
        'level',
        'reason',
        'date',
        'created_by',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
