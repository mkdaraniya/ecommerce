<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'vendor_id',
        'brand_id',
        'type',
        'has_variants',
        'name',
        'slug',
        'short_description',
        'description',
        'sku',
        'barcode',
        'unit',
        'weight',
        'length',
        'width',
        'height',
        'price',
        'compare_price',
        'cost_price',
        'wholesale_price',
        'min_order_qty',
        'max_order_qty',
        'is_stock_tracked',
        'stock_qty',
        'stock_quantity',
        'track_inventory',
        'low_stock_threshold',
        'is_featured',
        'is_bestseller',
        'total_sales',
        'is_new',
        'is_returns_allowed',
        'meta_title',
        'meta_description',
        'og_title',
        'og_description',
        'canonical_url',
        'status',
        'visibility',
        'published_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'weight' => 'decimal:2',
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
        'price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'wholesale_price' => 'decimal:2',
        'min_order_qty' => 'integer',
        'max_order_qty' => 'integer',
        'is_stock_tracked' => 'boolean',
        'stock_qty' => 'integer',
        'stock_quantity' => 'integer',
        'track_inventory' => 'boolean',
        'low_stock_threshold' => 'integer',
        'is_featured' => 'boolean',
        'has_variants' => 'boolean',
        'is_bestseller' => 'boolean',
        'total_sales' => 'integer',
        'is_new' => 'boolean',
        'is_returns_allowed' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function bundle()
    {
        return $this->hasOne(Bundle::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'product_categories');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'product_tags');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function attributes()
    {
        return $this->hasMany(ProductAttribute::class);
    }

    public function attributeValues()
    {
        return $this->belongsToMany(AttributeValue::class, 'product_attribute_values')
            ->using(ProductAttributeValue::class);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function inventory()
    {
        return $this->hasOne(Inventory::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeBestseller($query)
    {
        return $query->where('is_bestseller', true)->orWhere('total_sales', '>', 0)->orderBy('total_sales', 'desc');
    }

    public function scopeNewArrivals($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    public function scopeVisible($query)
    {
        return $query->where('visibility', 'visible');
    }

    public function scopeInStock($query)
    {
        return $query->where(function ($q) {
            $q->whereIn('type', ['variable', 'bundle'])
                ->orWhere('is_stock_tracked', false)
                ->orWhere('stock_qty', '>', 0);
        });
    }

    public function scopeByVendor($query, $vendorId)
    {
        return $query->where('vendor_id', $vendorId);
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->whereHas('categories', function ($q) use ($categoryId) {
            $q->where('categories.id', $categoryId);
        });
    }

    public function scopePriceRange($query, $min, $max)
    {
        return $query->whereBetween('price', [$min, $max]);
    }

    public function scopeSearch($query, $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('name', 'like', '%' . $keyword . '%')
                ->orWhere('short_description', 'like', '%' . $keyword . '%')
                ->orWhere('description', 'like', '%' . $keyword . '%')
                ->orWhere('sku', 'like', '%' . $keyword . '%')
                ->orWhere('barcode', 'like', '%' . $keyword . '%');
        });
    }

    public function getDefaultImageAttribute()
    {
        $image = $this->images()->default()->first();
        if ($image) {
            return $image->image_url;
        }
        return null;
    }

    public function getFeaturedImageAttribute()
    {
        return $this->default_image;
    }

    public function getFinalPriceAttribute()
    {
        if ($this->compare_price && $this->compare_price > $this->price) {
            return $this->compare_price;
        }
        return $this->price;
    }

    public function getStockQuantityAttribute()
    {
        return $this->stock_qty;
    }

    public function getStockAttribute()
    {
        return $this->stock_qty;
    }

    public function setStockQuantityAttribute($value)
    {
        $this->attributes['stock_qty'] = $value;
    }

    public function getTrackInventoryAttribute()
    {
        return $this->is_stock_tracked;
    }

    public function setTrackInventoryAttribute($value)
    {
        $this->attributes['is_stock_tracked'] = $value;
    }
}
