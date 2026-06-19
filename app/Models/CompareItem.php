<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompareItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'compare_id',
        'product_id',
    ];

    public function compare()
    {
        return $this->belongsTo(Compare::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
