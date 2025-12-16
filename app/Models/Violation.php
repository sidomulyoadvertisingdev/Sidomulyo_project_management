<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Violation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'level', 'type', 'chronology',
        'evidence', 'action', 'responsible', 'date'
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    public function surat()
    {
        return $this->hasOne(SuratPeringatan::class, 'violation_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
