<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeSection extends Model
{
    protected $fillable = [
        'section_key', 'section_number', 'section_label', 'title', 'subtitle',
        'description', 'button_text', 'button_url', 'image_1', 'image_1_caption',
        'image_2', 'image_2_caption', 'extra_json', 'is_visible', 'sort_order'
    ];

    protected $casts = [
        'extra_json' => 'array',
        'is_visible' => 'boolean',
    ];
}
