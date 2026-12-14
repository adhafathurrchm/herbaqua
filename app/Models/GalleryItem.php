<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    protected $fillable = [
        'title',
        'category',
        'subtitle',
        'image',
        'is_large',
        'col_span',
        'row_span',
    ];

    protected $casts = [
        'is_large' => 'boolean',
    ];
}
