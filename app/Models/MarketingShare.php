<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarketingShare extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'project_id',
        'percentage',
        'amount',
        'status',
    ];

    /**
     * Relasi ke User (marketing).
     */
    public function marketing()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke Project.
     */
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
