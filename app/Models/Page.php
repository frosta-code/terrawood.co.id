<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'page_key', 'slug', 'title', 'meta_title', 'meta_description',
        'og_image', 'wf_page_id', 'navbar_variant', 'footer_variant', 'content_json'
    ];

    protected $casts = [
        'content_json' => 'array',
    ];
}
