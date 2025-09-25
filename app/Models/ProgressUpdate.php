<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgressUpdate extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'title',
        'description',
        'percent_complete',
        'images',
        'user_id',
    ];

    protected $casts = [
        'images' => 'array', // simpan banyak gambar dalam bentuk JSON
        'percent_complete' => 'integer',
    ];

    /**
     * Relasi ke Project
     */
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Relasi ke User (siapa yang update progress)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
