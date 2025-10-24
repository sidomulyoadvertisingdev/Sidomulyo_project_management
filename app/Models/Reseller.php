<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reseller extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'status',
        'commission_balance'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
