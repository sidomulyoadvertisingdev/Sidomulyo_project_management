<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'client_id',
        'user_id',
        'name',
        'description',
        'offer',
        'terms',
        'status',
        'start_date',
        'end_date',
    ];

    // 🔗 Relasi ke Client
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // 🔗 Relasi ke User (pemilik/marketing)
    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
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

    // ❌ Relasi ke orders sebaiknya dihapus atau dijelaskan
    // karena Project sudah punya relasi ke projectProducts
    // public function orders()
    // {
    //     return $this->hasMany(Order::class);
    // }
}
