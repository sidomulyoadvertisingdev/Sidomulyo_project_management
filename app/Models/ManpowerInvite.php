<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManpowerInvite extends Model
{
    protected $fillable = [
        'project_id',
        'user_id',
        'token',
        'status',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
