<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'variant_id',
        'image',
        'thumbnail',
        'is_default',
        'display_order',
        'alt_text',
        'title',
    ];

    protected $casts = [
        'display_order' => 'integer',
        'is_default' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class);
    }

    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    public function getImageUrlAttribute()
    {
        if ($this->image) {
            $fullPath = storage_path('app/public/' . $this->image);
            if (file_exists($fullPath)) {
                return asset('storage/' . $this->image);
            }
        }
        return null;
    }

    public function getThumbnailUrlAttribute()
    {
        if ($this->thumbnail) {
            $fullPath = storage_path('app/public/' . $this->thumbnail);
            if (file_exists($fullPath)) {
                return asset('storage/' . $this->thumbnail);
            }
        }
        return $this->image_url;
    }
}
