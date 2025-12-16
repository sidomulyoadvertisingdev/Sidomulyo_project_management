<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratPeringatan extends Model
{
    use HasFactory;

    protected $fillable = ['violation_id', 'nomor_sp', 'level', 'tanggal'];

    protected $casts = [
        'tanggal' => 'datetime'
    ];

    public function violation()
    {
        return $this->belongsTo(Violation::class);
    }
}
