<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'method_id',
        'name',
        'description',
        'base_rate',
        'rate_per_kg',
        'rate_per_item',
        'free_shipping_threshold',
        'min_weight',
        'max_weight',
        'min_total',
        'max_total',
        'estimated_days_min',
        'estimated_days_max',
        'country',
        'state',
        'city',
        'postal_code',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'base_rate' => 'decimal:2',
        'rate_per_kg' => 'decimal:2',
        'rate_per_item' => 'decimal:2',
        'free_shipping_threshold' => 'decimal:2',
        'min_weight' => 'decimal:2',
        'max_weight' => 'decimal:2',
        'min_total' => 'decimal:2',
        'max_total' => 'decimal:2',
        'estimated_days_min' => 'integer',
        'estimated_days_max' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function method()
    {
        return $this->belongsTo(ShippingMethod::class, 'method_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
