<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'coupon_id',
        'subtotal',
        'discount_amount',
        'shipping_total',
        'tax_total',
        'total',
        'converted_total',
        'currency_code',
        'notes',
        'expires_at',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'shipping_total' => 'decimal:2',
        'tax_total' => 'decimal:2',
        'total' => 'decimal:2',
        'converted_total' => 'decimal:2',
        'expires_at' => 'datetime',
    ];

    public function getDiscountAttribute()
    {
        return $this->discount_amount;
    }

    public function getTaxAttribute()
    {
        return $this->tax_total;
    }

    public function getShippingAttribute()
    {
        return $this->shipping_total;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }
}
