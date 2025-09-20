<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DeliveryNote extends Model
{
    public $incrementing = false;   // ✅ UUID bukan auto increment
    protected $keyType = 'string';  // ✅ ID bertipe string (UUID)

    protected $fillable = [
        'project_id',
        'number',
        'client_address',
        'items',
        'date',
    ];

    protected $casts = [
        'items' => 'array',
        'date'  => 'date',
    ];

    // 🔹 Relasi
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // 🔹 Auto-generate UUID & nomor surat jalan
    protected static function booted()
    {
        static::creating(function ($note) {
            if (!$note->id) {
                $note->id = (string) Str::uuid();
            }

            // Generate nomor unik (SJ-00001, SJ-00002, dst.)
            $latest = self::latest()->first();
            $next = $latest ? intval(substr($latest->number, 3)) + 1 : 1;
            $note->number = 'SJ-' . str_pad($next, 5, '0', STR_PAD_LEFT);
        });
    }

    public function items()
{
    return $this->hasMany(DeliveryNoteItem::class);
}

}
