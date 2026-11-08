<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WoodMaterial extends Model
{
    use HasFactory;

    protected $table = 'wood_materials';

    protected $fillable = [
        'name',
        'subtitle',
        'category',
        'image',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
