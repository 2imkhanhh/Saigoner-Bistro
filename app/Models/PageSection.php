<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageSection extends Model
{
    protected $fillable = [
        'page_slug',
        'section_key',
        'section_name',
        'eyebrow',
        'title',
        'subtitle',
        'body',
        'image_path',
        'cta_text',
        'cta_url',
        'extra_data',
        'sort_order',
    ];

    protected $casts = [
        'extra_data' => 'array',
    ];
}

