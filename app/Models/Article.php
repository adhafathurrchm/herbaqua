<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'tag',
        'category',
        'title',
        'excerpt',
        'content',
        'image',
        'link',
    ];
}
