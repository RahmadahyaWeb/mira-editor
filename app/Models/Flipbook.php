<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flipbook extends Model
{
    protected $fillable = [
        'slug',
        'page_width',
        'page_height',
        'pages',
    ];

    protected $casts = [
        'pages' => 'array',
    ];
}
