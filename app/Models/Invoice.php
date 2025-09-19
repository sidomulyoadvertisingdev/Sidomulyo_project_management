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
        'ppn',
        'issue_date',
        'due_date',
        'status',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date'   => 'date',
        'amount'     => 'decimal:2',
        'ppn'        => 'decimal:2',
    ];

    /**
     * Booted Events
     */
    protected static function booted()
    {
        // Generate invoice_number otomatis saat create
        static::creating(function ($invoice) {
            if (empty($invoice->invoice_number)) {
                $lastId = self::max('id') + 1;
                $invoice->invoice_number = 'INV-' . str_pad($lastId, 6, '0', STR_PAD_LEFT);
            }

            // Hitung otomatis PPN 11% dari amount kalau kosong
            if (empty($invoice->ppn)) {
                $invoice->ppn = $invoice->amount * 0.11;
            }
        });

        // Saat update juga cek PPN
        static::saving(function ($invoice) {
            if (empty($invoice->ppn)) {
                $invoice->ppn = $invoice->amount * 0.11;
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

    /* =======================
     |  ✅ Helpers
     ======================= */
    public function isPaid(): bool
    {
        return $this->remaining_amount <= 0;
    }

    public function isOverdue(): bool
    {
        return $this->due_date && $this->due_date->isPast() && !$this->isPaid();
    }
}
