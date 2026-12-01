<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpeningHour extends Model
{
    protected $fillable = [
        'day_label',
        'hours_text',
        'is_closed',
        'sort_order',
    ];

    protected $casts = [
        'is_closed' => 'boolean',
    ];
}

