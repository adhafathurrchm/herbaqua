<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'no',
        'name',
        'badge',
        'badge_style',
        'affiliation',
        'specialty',
        'col_span',
    ];
}
