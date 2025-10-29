<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Kolom yang bisa diisi mass-assignment
     */
    protected $fillable = [
        'client_id',
        'user_id',
        'target_user_id',
        'name',
        'description',
        'offer',
        'terms',
        'status',
        'start_date',
        'end_date',
        'accepted_by',
        'accepted_at',
        'po_file',
        'is_tempo',        // ✅ Tambahan: menandakan project Tempo
        'tempo_due_date',  // ✅ Tambahan: tanggal jatuh tempo
    ];

    /**
     * Konversi otomatis kolom tanggal ke tipe Carbon
     */
    protected $casts = [
        'start_date'     => 'datetime',
        'end_date'       => 'datetime',
        'accepted_at'    => 'datetime',
        'tempo_due_date' => 'date', // ✅ konversi otomatis ke Carbon
    ];

    // 🔗 Relasi ke Client
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // 🔗 Relasi ke User (pemilik/marketing/project creator)
    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // 🔗 Relasi ke User (target project → hanya dia yang bisa lihat)
    public function targetUser()
    {
        return $this->belongsTo(User::class, 'target_user_id');
    }

    // 🔗 Relasi ke Produk melalui pivot project_products
    public function products()
    {
        return $this->belongsToMany(Product::class, 'project_products')
            ->withPivot(['quantity', 'width', 'height', 'total_area', 'price', 'total_price'])
            ->withTimestamps();
    }

    // ✅ Relasi langsung ke tabel pivot (project_products)
    public function projectProducts()
    {
        return $this->hasMany(ProjectProduct::class);
    }

    // 🔗 Relasi ke Invoice
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    // 🔗 Relasi ke Negosiasi
    public function negotiations()
    {
        return $this->hasMany(ProjectNegotiation::class);
    }

    // ✅ Relasi ke Pengeluaran (Expense)
    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    // ✅ Relasi siapa yang menerima negosiasi
    public function acceptedBy()
    {
        return $this->belongsTo(User::class, 'accepted_by');
    }

    // 🔗 Relasi ke DeliveryNote
    public function deliveryNotes()
    {
        return $this->hasMany(DeliveryNote::class);
    }

    // 🔗 Relasi ke Production
    public function productions()
    {
        return $this->hasMany(Production::class, 'project_id', 'id');
    }

    // ✅ Relasi ke banyak PO (ProjectPo model)
    public function pos()
    {
        return $this->hasMany(ProjectPo::class);
    }

    // ✅ Cek apakah semua invoice sudah lunas
    public function isFullyPaid()
    {
        return $this->invoices()->exists() 
            && $this->invoices()->where('status', '!=', 'paid')->count() === 0;
    }

    // ✅ Cek apakah produksi sudah selesai
    public function isProductionDone()
    {
        return $this->productions()->exists()
            && $this->productions()->where('status', '!=', 'done')->count() === 0;
    }

    // ✅ Tambahan helper opsional (bisa dipakai di view/controller)
    public function isTempo()
    {
        return (bool) $this->is_tempo;
    }
}
