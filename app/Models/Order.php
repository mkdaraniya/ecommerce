<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    public $incrementing = false;
    protected $keyType = 'string';

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($order) {
            if (empty($order->id)) {
                $order->id = (string) Str::uuid();
            }
        });
    }

    protected $fillable = [
        'user_id',
        'vendor_id',
        'order_number',
        'status',
        'payment_status',
        'shipping_status',
        'fulfillment_status',
        'subtotal',
        'discount_amount',
        'shipping_total',
        'shipping_cost',
        'tax_total',
        'total',
        'grand_total',
        'paid_amount',
        'balance_amount',
        'coupon_id',
        'coupon_code',
        'shipping_method_id',
        'shipping_method_name',
        'tax_rate_id',
        'tax_name',
        'tax_rate',
        'billing_address',
        'shipping_address',
        'currency_code',
        'exchange_rate',
        'notes',
        'staff_notes',
        'is_gift',
        'gift_message',
        'ip_address',
        'user_agent',
        'placed_at',
        'confirmed_at',
        'processed_at',
        'packed_at',
        'shipped_at',
        'delivered_at',
        'cancelled_at',
        'cancelled_reason',
        'returned_at',
        'refunded_at',
        'failed_at',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'shipping_total' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'tax_total' => 'decimal:2',
        'total' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'balance_amount' => 'decimal:2',
        'exchange_rate' => 'decimal:6',
        'tax_rate' => 'decimal:4',
        'billing_address' => 'json',
        'shipping_address' => 'json',
        'is_gift' => 'boolean',
        'placed_at' => 'datetime',
        'confirmed_at' => 'datetime',
        'processed_at' => 'datetime',
        'packed_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'refunded_at' => 'datetime',
        'returned_at' => 'datetime',
        'failed_at' => 'datetime',
    ];

    public function getDiscountAttribute()
    {
        return $this->discount_amount;
    }

    public function getTaxAttribute()
    {
        return $this->tax_total;
    }

    public function getShippingCostAttribute()
    {
        return $this->shipping_total;
    }

    public function getCurrencyAttribute()
    {
        return $this->currency_code;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function shipments()
    {
        return $this->hasMany(Shipment::class);
    }

    public function statuses()
    {
        return $this->hasMany(OrderStatus::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function shippingMethod()
    {
        return $this->belongsTo(ShippingMethod::class);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByPaymentStatus($query, $status)
    {
        return $query->where('payment_status', $status);
    }

    public function scopeByVendor($query, $vendorId)
    {
        return $query->where('vendor_id', $vendorId);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function getShippingNameAttribute()
    {
        $first = $this->shipping_address['first_name'] ?? '';
        $last = $this->shipping_address['last_name'] ?? '';
        return trim($first . ' ' . $last) ?: null;
    }

    public function getShippingFirstNameAttribute()
    {
        return $this->shipping_address['first_name'] ?? null;
    }

    public function getShippingLastNameAttribute()
    {
        return $this->shipping_address['last_name'] ?? null;
    }

    public function getShippingEmailAttribute()
    {
        return $this->shipping_address['email'] ?? null;
    }

    public function getShippingPhoneAttribute()
    {
        return $this->shipping_address['phone'] ?? null;
    }

    public function getShippingAddressLine1Attribute()
    {
        return $this->shipping_address['address_line1'] ?? null;
    }

    public function getShippingAddressLine2Attribute()
    {
        return $this->shipping_address['address_line2'] ?? null;
    }

    public function getShippingCityAttribute()
    {
        return $this->shipping_address['city'] ?? null;
    }

    public function getShippingStateAttribute()
    {
        return $this->shipping_address['state'] ?? null;
    }

    public function getShippingZipAttribute()
    {
        return $this->shipping_address['postal_code'] ?? null;
    }

    public function getShippingCountryAttribute()
    {
        return $this->shipping_address['country'] ?? null;
    }

    public function canBeCancelled()
    {
        return in_array($this->status, ['pending', 'confirmed', 'processing']);
    }

    public function canBeReturned()
    {
        return $this->status === 'delivered' && $this->delivered_at && $this->delivered_at->diffInDays(now()) <= 30;
    }
}
