<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'vendor_id',
        'method_id',
        'tracking_number',
        'carrier',
        'status',
        'estimated_delivery',
        'delivered_at',
        'shipped_at',
        'origin_address',
        'destination_address',
        'weight',
        'cost',
        'notes',
    ];

    protected $casts = [
        'origin_address' => 'json',
        'destination_address' => 'json',
        'weight' => 'decimal:2',
        'cost' => 'decimal:2',
        'estimated_delivery' => 'datetime',
        'delivered_at' => 'datetime',
        'shipped_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function method()
    {
        return $this->belongsTo(ShippingMethod::class, 'method_id');
    }

    public function items()
    {
        return $this->hasMany(ShipmentItem::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeShipped($query)
    {
        return $query->where('status', 'shipped');
    }

    public function scopeDelivered($query)
    {
        return $query->where('status', 'delivered');
    }
}
