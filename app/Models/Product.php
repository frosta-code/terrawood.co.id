<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'title', 'slug', 'detail_heading', 'short_description',
        'location_label', 'location_text', 'work_type_label', 'work_type_text',
        'view_link_text', 'full_description', 'specifications_json',
        'home_card_image', 'featured_image', 'hero_image', 'overview_image',
        'gallery_images_json', 'status', 'is_featured_home', 'sort_order',
        'meta_title', 'meta_description', 'og_image'
    ];

    protected $casts = [
        'specifications_json' => 'array',
        'gallery_images_json' => 'array',
        'is_featured_home' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }
}
