<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $table = 'inventory';

    protected $fillable = [
        'product_id',
        'variant_id',
        'vendor_id',
        'stock_qty',
        'reserved_qty',
        'low_stock_threshold',
        'warehouse_location',
        'remarks',
        'created_by',
    ];

    protected $casts = [
        'stock_qty' => 'integer',
        'reserved_qty' => 'integer',
        'low_stock_threshold' => 'integer',
    ];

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

    public function movements()
    {
        return $this->hasMany(InventoryMovement::class);
    }

    public function scopeLowStock($query)
    {
        return $query->whereColumn('stock_qty', '<=', 'low_stock_threshold')
            ->where('stock_qty', '>', 0);
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('stock_qty', '<=', 0);
    }
}
