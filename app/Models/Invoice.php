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
        static::creating(function ($invoice) {
            // ✅ Generate invoice_number otomatis
            if (empty($invoice->invoice_number)) {
                $customerName = $invoice->project && $invoice->project->client
                    ? $invoice->project->client->name
                    : 'CST';

                $invoice->invoice_number = self::generateInvoiceNumber($customerName);
            }

            // ✅ Hitung otomatis PPN 11% dari amount kalau kosong
            if (empty($invoice->ppn)) {
                $invoice->ppn = $invoice->amount * 0.11;
            }

            // ✅ Set default status "unpaid" jika belum diset
            if (empty($invoice->status)) {
                $invoice->status = 'unpaid';
            }
        });

        // Saat update juga cek PPN
        static::saving(function ($invoice) {
            if (empty($invoice->ppn)) {
                $invoice->ppn = $invoice->amount * 0.11;
            }

            // ✅ Pastikan status valid (mendukung 'partial')
            $allowed = ['unpaid', 'partial', 'paid', 'overdue'];
            if (!in_array($invoice->status, $allowed)) {
                $invoice->status = 'unpaid';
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

    // 🔗 Relasi ke user_orders (item pesanan)
    public function items()
    {
        return $this->hasMany(UserOrder::class, 'invoice_id');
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

    public function getSubtotalAttribute(): float
    {
        return (float) $this->items()->sum('total');
    }

    public function getTotalAttribute(): float
    {
        return (float) ($this->subtotal + $this->ppn);
    }

    /* =======================
     |  ✅ Helpers
     ======================= */
    public function isPaid(): bool
    {
        return $this->remaining_amount <= 0;
    }

    public function isPartial(): bool
    {
        return $this->status === 'partial';
    }

    public function isOverdue(): bool
    {
        return $this->due_date && $this->due_date->isPast() && !$this->isPaid();
    }

    /**
     * Generate nomor invoice unik
     */
    public static function generateInvoiceNumber($customerName): string
    {
        $year   = date('Y');
        $month  = date('n');
        $romawi = self::bulanRomawi($month);
        $abbr   = self::singkatanPelanggan($customerName);

        // Cari invoice terakhir bulan ini
        $lastInvoice = self::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderBy('id', 'desc')
            ->first();

        if ($lastInvoice) {
            preg_match('/(\d{4})$/', $lastInvoice->invoice_number, $matches);
            $lastNumber = isset($matches[1]) ? intval($matches[1]) : 0;
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        $urut = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        return "MW/SALES/{$year}/{$romawi}/{$abbr}/{$urut}";
    }

    /**
     * Convert bulan ke romawi
     */
    private static function bulanRomawi($month): string
    {
        $romawi = [
            1 => 'I', 2 => 'II', 3 => 'III',
            4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX',
            10 => 'X', 11 => 'XI', 12 => 'XII',
        ];
        return $romawi[intval($month)] ?? '';
    }

    /**
     * Buat singkatan dari nama pelanggan
     */
    private static function singkatanPelanggan($name): string
    {
        $words = explode(' ', strtoupper($name));
        $abbr = '';
        foreach ($words as $w) {
            $abbr .= substr($w, 0, 1);
        }
        return substr($abbr, 0, 3); // maksimal 3 huruf
    }
}
