<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class AnalyticsStat extends Model
{
    protected $fillable = [
        'stat_date',
        'page_views',
        'unique_visitors',
        'click_free_consultation',
        'click_get_in_touch',
        'click_other_cta',
    ];

    protected $casts = [
        'stat_date' => 'date',
        'page_views' => 'integer',
        'unique_visitors' => 'integer',
        'click_free_consultation' => 'integer',
        'click_get_in_touch' => 'integer',
        'click_other_cta' => 'integer',
    ];

    public static function recordVisit(bool $isNewSessionVisitor = false): void
    {
        $today = now()->toDateString();
        $row = static::firstOrCreate(
            ['stat_date' => $today],
            [
                'page_views' => 0,
                'unique_visitors' => 0,
                'click_free_consultation' => 0,
                'click_get_in_touch' => 0,
                'click_other_cta' => 0,
            ]
        );

        $updates = ['page_views' => DB::raw('page_views + 1')];
        if ($isNewSessionVisitor) {
            $updates['unique_visitors'] = DB::raw('unique_visitors + 1');
        }

        static::where('id', $row->id)->update($updates);
    }

    public static function recordClick(string $eventType): void
    {
        $allowed = [
            'click_free_consultation',
            'click_get_in_touch',
            'click_other_cta',
        ];
        if (!in_array($eventType, $allowed, true)) {
            return;
        }

        $today = now()->toDateString();
        $row = static::firstOrCreate(
            ['stat_date' => $today],
            [
                'page_views' => 0,
                'unique_visitors' => 0,
                'click_free_consultation' => 0,
                'click_get_in_touch' => 0,
                'click_other_cta' => 0,
            ]
        );

        static::where('id', $row->id)->increment($eventType);
    }
}
