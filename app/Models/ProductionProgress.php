<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionProgress extends Model
{
    use HasFactory;

    protected $fillable = [
        'production_id',
        'user_id',
        'ready_qty',
        'note',
        'photo',
    ];

    public function production()
    {
        return $this->belongsTo(Production::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
