<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaigonTrait extends Model
{
    protected $fillable = [
        'number_label',
        'title',
        'description',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}

