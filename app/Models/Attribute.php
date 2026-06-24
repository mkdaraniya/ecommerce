<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attribute extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'type',
        'is_global',
        'is_filterable',
        'sort_order',
        'display_order',
        'status',
    ];

    protected $appends = ['sort_order'];

    protected $casts = [
        'is_global' => 'boolean',
        'is_filterable' => 'boolean',
        'display_order' => 'integer',
        'status' => 'boolean',
    ];

    public function getSortOrderAttribute()
    {
        return $this->display_order;
    }

    public function setSortOrderAttribute($value)
    {
        $this->display_order = $value;
    }

    public function values()
    {
        return $this->hasMany(AttributeValue::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeGlobal($query)
    {
        return $query->where('is_global', true);
    }

    public function scopeFilterable($query)
    {
        return $query->where('is_filterable', true);
    }
}
