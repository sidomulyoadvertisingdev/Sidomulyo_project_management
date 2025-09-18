<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'project_id',
        'invoice_number',
        'amount',
        'issue_date',
        'due_date',
        'status',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date'   => 'date',
        'amount'     => 'decimal:2',
    ];

    /**
     * Generate invoice_number otomatis saat create
     */
    protected static function booted()
    {
        static::creating(function ($invoice) {
            if (empty($invoice->invoice_number)) {
                $lastId = self::max('id') + 1;
                $invoice->invoice_number = 'INV-' . str_pad($lastId, 6, '0', STR_PAD_LEFT);
            }
        });
    }

    /* =======================
     |  🔗 Relasi
     ======================= */
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /* =======================
     |  🧮 Accessors
     ======================= */
    public function getAmountPaidAttribute(): float
    {
        return (float) $this->payments()->sum('amount');
    }

    public function getRemainingAmountAttribute(): float
    {
        return (float) ($this->amount - $this->amount_paid);
    }
}
