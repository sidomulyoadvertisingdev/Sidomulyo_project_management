<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Production extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'status',
    ];

    /**
     * Relasi ke Project
     * Hanya project dengan status 'deal'
     */
    public function project()
    {
        return $this->belongsTo(Project::class)
                    ->where('status', 'deal');
    }

    /**
     * Relasi ke progress updates (by project_id)
     */
    public function progressUpdates()
    {
        return $this->hasMany(ProgressUpdate::class, 'project_id', 'project_id');
    }

    /**
     * Relasi ke expenses (by project_id)
     */
    public function expenses()
    {
        return $this->hasMany(Expense::class, 'project_id', 'project_id');
    }

    /**
     * Relasi ke mobility costs (by project_id)
     */
    public function mobilityCosts()
    {
        return $this->hasMany(MobilityCost::class, 'project_id', 'project_id');
    }

    /**
     * Relasi ke manpower invites (by project_id)
     */
    public function manpowerInvites()
    {
        return $this->hasMany(ManpowerInvite::class, 'project_id', 'project_id');
    }

    public function progresses()
{
    return $this->hasMany(ProductionProgress::class);
}



}
