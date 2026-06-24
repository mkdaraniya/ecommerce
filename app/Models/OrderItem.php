<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_id',
        'product_id',
        'vendor_id',
        'variant_id',
        'vendor_name',
        'product_name',
        'product_sku',
        'product_image',
        'variant_attributes',
        'quantity',
        'unit_price',
        'subtotal',
        'discount_amount',
        'tax_total',
        'tax_rate',
        'shipping_total',
        'total',
        'is_digital',
        'download_url',
        'download_limit',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_total' => 'decimal:2',
        'shipping_total' => 'decimal:2',
        'total' => 'decimal:2',
        'variant_attributes' => 'json',
        'download_limit' => 'integer',
        'is_digital' => 'boolean',
    ];

    public function getNameAttribute()
    {
        return $this->product_name;
    }

    public function getSkuAttribute()
    {
        return $this->product_sku;
    }

    public function getPriceAttribute()
    {
        if ($this->unit_price > 0) {
            return $this->unit_price;
        }
        return $this->product?->price ?: $this->unit_price;
    }

    public function getTaxAttribute()
    {
        return $this->tax_total;
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
