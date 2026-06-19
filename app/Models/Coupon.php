<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'type',
        'value',
        'minimum_order',
        'maximum_discount',
        'usage_limit',
        'usage_limit_per_user',
        'total_used',
        'is_public',
        'is_active',
        'starts_at',
        'expires_at',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'minimum_order' => 'decimal:2',
        'maximum_discount' => 'decimal:2',
        'usage_limit' => 'integer',
        'usage_limit_per_user' => 'integer',
        'total_used' => 'integer',
        'is_public' => 'boolean',
        'is_active' => 'boolean',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeValid($query)
    {
        return $query->active()
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            })
            ->where(function ($q) {
                $q->whereNull('usage_limit')->orWhere('total_used', '<', $q->raw('usage_limit'));
            });
    }

    public function scopePublicOnly($query)
    {
        return $query->where('is_public', true);
    }

    public function isValid()
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->starts_at && $this->starts_at->isFuture()) {
            return false;
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }

        if ($this->usage_limit && $this->total_used >= $this->usage_limit) {
            return false;
        }

        return true;
    }

    public function calculateDiscount($total)
    {
        if (!$this->isValid()) {
            return 0;
        }

        if ($this->minimum_order && $total < $this->minimum_order) {
            return 0;
        }

        $discount = 0;

        if ($this->type === 'percentage') {
            $discount = ($total * $this->value) / 100;
        } elseif ($this->type === 'fixed') {
            $discount = $this->value;
        }

        if ($this->maximum_discount && $discount > $this->maximum_discount) {
            $discount = $this->maximum_discount;
        }

        return max(0, $discount);
    }

    public function isExpired()
    {
        if ($this->expires_at && $this->expires_at->isPast()) {
            return true;
        }

        if ($this->usage_limit && $this->total_used >= $this->usage_limit) {
            return true;
        }

        return false;
    }
}
