<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TranslationCache extends Model
{
    protected $fillable = [
        'source_hash',
        'target_lang',
        'source_text',
        'translated_text',
    ];
}
