<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'product_id',
        'variant_id',
        'vendor_id',
        'quantity',
        'unit_price',
        'subtotal',
        'tax_total',
        'shipping_total',
        'total',
        'attributes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'tax_total' => 'decimal:2',
        'shipping_total' => 'decimal:2',
        'total' => 'decimal:2',
        'attributes' => 'json',
    ];

    public function getTaxAttribute()
    {
        return $this->tax_total;
    }

    public function getPriceAttribute()
    {
        if ($this->unit_price > 0) {
            return $this->unit_price;
        }
        return $this->product?->price ?: $this->unit_price;
    }

    public function cart()
    {
        return $this->belongsTo(Cart::class);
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
