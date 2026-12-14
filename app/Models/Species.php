<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Species extends Model
{
    protected $fillable = [
        'name',
        'family',
        'habit',
        'badge',
        'status',
        'status_type',
        'region',
        'description',
        'image',
        'params',
    ];

    protected $casts = [
        'params' => 'array',
    ];
}
