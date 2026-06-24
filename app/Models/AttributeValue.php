<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttributeValue extends Model
{
    use HasFactory;

    protected $appends = ['sort_order'];

    protected $fillable = [
        'attribute_id',
        'value',
        'slug',
        'label',
        'sort_order',
        'display_order',
        'color_code',
        'image',
    ];

    protected $casts = [
        'display_order' => 'integer',
    ];

    public function getSortOrderAttribute()
    {
        return $this->display_order;
    }

    public function setSortOrderAttribute($value)
    {
        $this->display_order = $value;
    }

    public function attribute()
    {
        return $this->belongsTo(Attribute::class);
    }

    public function scopeActive($query)
    {
        return $query;
    }
}
