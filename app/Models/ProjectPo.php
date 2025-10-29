<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectPo extends Model
{
    use HasFactory;

    protected $table = 'project_pos';

    protected $fillable = [
        'project_id',
        'file_path',
        'original_name',
        'uploaded_by',
    ];

    // Relasi ke project
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // Relasi ke user yang upload
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
