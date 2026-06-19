<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReviewMedium extends Model
{
    use HasFactory;

    protected $fillable = [
        'review_id',
        'type',
        'file_path',
        'mime_type',
        'size',
    ];

    protected $casts = [
        'size' => 'integer',
    ];

    public function review()
    {
        return $this->belongsTo(Review::class);
    }
}
