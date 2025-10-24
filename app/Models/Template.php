<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'meta',
        'thumbnail',
        'active'
    ];

    protected $casts = [
        'meta' => 'array',
        'active' => 'boolean'
    ];
}
