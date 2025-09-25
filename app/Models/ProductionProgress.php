<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionProgress extends Model
{
    use HasFactory;

    protected $table = 'production_progress';

    protected $fillable = [
        'production_id',
        'user_id',
        'ready_qty',
        'progress',
        'note',
        'photo',
    ];

    /**
     * Relasi ke produksi
     */
    public function production()
    {
        return $this->belongsTo(Production::class);
    }

    /**
     * Relasi ke user yang update progres
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Hitung persentase progress berdasarkan ready_qty vs target produksi
     */
    public function getCalculatedProgressAttribute(): int
    {
        if (!$this->production || !$this->production->target_qty || $this->production->target_qty == 0) {
            return 0;
        }

        return min(100, round(($this->ready_qty / $this->production->target_qty) * 100));
    }
}
