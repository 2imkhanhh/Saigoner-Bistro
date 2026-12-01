<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dish extends Model
{
    protected $fillable = [
        'name',
        'description',
        'category_tag',
        'price_text',
        'show_on_home',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'show_on_home' => 'boolean',
        'is_active' => 'boolean',
    ];
}

