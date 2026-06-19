<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaxRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'rate',
        'type',
        'country',
        'state',
        'city',
        'postal_code',
        'priority',
        'is_compound',
        'is_shipping',
        'is_active',
        'starts_at',
        'ends_at',
    ];

    protected $casts = [
        'rate' => 'decimal:2',
        'priority' => 'integer',
        'is_compound' => 'boolean',
        'is_shipping' => 'boolean',
        'is_active' => 'boolean',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_taxes')->withPivot('amount');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            });
    }
}
