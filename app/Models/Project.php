<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'client_id',
        'user_id',
        'name',
        'description',
        'offer',
        'terms',
        'start_date',
        'end_date',
        'status',
    ];

    protected $casts = [
        'terms'      => 'array',
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    protected $dates = ['deleted_at'];

    // Relasi
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function progressUpdates()
    {
        return $this->hasMany(ProgressUpdate::class);
    }

    public function mobilityCosts()
    {
        return $this->hasMany(MobilityCost::class);
    }

    public function manpowerInvites()
    {
        return $this->hasMany(ManpowerInvite::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'project_product')
                    ->withPivot([
                        'quantity',
                        'width',
                        'height',
                        'total_area',
                        'price',
                        'total_price'
                    ])
                    ->withTimestamps();
    }
}
