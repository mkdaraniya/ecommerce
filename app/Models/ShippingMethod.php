<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'provider',
        'estimated_days_min',
        'estimated_days_max',
        'logo',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'estimated_days_min' => 'integer',
        'estimated_days_max' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function rates()
    {
        return $this->hasMany(ShippingRate::class, 'method_id');
    }

    public function shipments()
    {
        return $this->hasMany(Shipment::class, 'method_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
