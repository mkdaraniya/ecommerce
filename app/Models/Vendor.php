<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vendor extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'company_name',
        'store_name',
        'slug',
        'email',
        'phone',
        'description',
        'address',
        'logo',
        'banner',
        'status',
        'commission_rate',
        'commission_type',
        'tax_number',
        'registration_number',
        'website',
        'is_featured',
        'is_verified',
        'verified_at',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
        'commission_rate' => 'decimal:2',
        'status' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function staff()
    {
        return $this->hasMany(VendorStaff::class);
    }

    public function documents()
    {
        return $this->hasMany(VendorDocument::class);
    }

    public function bankDetails()
    {
        return $this->hasOne(VendorBankDetail::class);
    }

    public function payouts()
    {
        return $this->hasMany(VendorPayout::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function getRatingAttribute()
    {
        if (!is_null($this->attributes['rating'] ?? null)) {
            return (float) $this->attributes['rating'];
        }

        return (float) $this->reviews()->approved()->avg('rating') ?: 0;
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopePending($query)
    {
        return $query->where('status', false)->whereNull('verified_at');
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function getLogoUrlAttribute()
    {
        if ($this->logo) {
            return asset('storage/' . $this->logo);
        }
        return null;
    }

    public function getBannerUrlAttribute()
    {
        if ($this->banner) {
            return asset('storage/' . $this->banner);
        }
        return null;
    }
}
