<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GlobalSetting extends Model
{
    protected $fillable = ['setting_key', 'group_name', 'label', 'setting_value', 'type'];

    public static function getMap(): array
    {
        return static::pluck('setting_value', 'setting_key')->toArray();
    }

    public static function setVal(string $key, $value, string $group = 'general', string $label = '', string $type = 'text'): void
    {
        static::updateOrCreate(
            ['setting_key' => $key],
            [
                'setting_value' => $value,
                'group_name' => $group,
                'label' => $label ?: ucwords(str_replace('_', ' ', $key)),
                'type' => $type,
            ]
        );
    }
}
