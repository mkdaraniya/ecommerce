<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'logo',
        'config',
        'sort_order',
        'is_active',
        'is_offline',
        'supports_refund',
    ];

    protected $casts = [
        'config' => 'json',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
        'is_offline' => 'boolean',
        'supports_refund' => 'boolean',
    ];

    public function payments()
    {
        return $this->hasMany(Payment::class, 'payment_method_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
