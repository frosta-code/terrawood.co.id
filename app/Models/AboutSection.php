<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutSection extends Model
{
    protected $fillable = [
        'section_key', 'section_number', 'section_label', 'title', 'subtitle',
        'content', 'image_primary', 'image_secondary', 'extra_json',
        'is_visible', 'sort_order'
    ];

    protected $casts = [
        'extra_json' => 'array',
        'is_visible' => 'boolean',
    ];
}
