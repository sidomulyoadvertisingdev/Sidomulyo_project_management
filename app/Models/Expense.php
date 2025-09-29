<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'category',     // kategori pengeluaran (Mobilitas, Produksi, dll.)
        'fund_source',  // sumber dana (Talangan Pribadi, Pinjam SM, dll.)
        'description',  // keterangan pengeluaran
        'amount',       // jumlah uang
        'receipt',      // file bukti (opsional)
        'status',       // pending, approved, rejected
        'approved_at',  // kapan disetujui
        'user_id',      // siapa yang input (login)
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    /**
     * 🔗 Relasi ke Project
     */
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * 🔗 Relasi ke User (dibuat oleh siapa)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
