<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarketingRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'percentage', // persentase profit sharing
    ];

    protected $casts = [
        'percentage' => 'float',
    ];

    /**
     * Relasi ke User (marketing)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
