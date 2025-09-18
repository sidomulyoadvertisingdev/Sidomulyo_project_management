<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MobilityCost extends Model
{
    protected $fillable = [
        'project_id',
        'deskripsi',
        'jumlah',
        'driver_name',
        'tanggal',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
