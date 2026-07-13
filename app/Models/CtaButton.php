<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class CtaButton extends Model
{
    protected $fillable = [
        'key',
        'label',
        'text',
        'url',
        'open_new_tab',
        'is_active',
    ];

    protected $casts = [
        'open_new_tab' => 'boolean',
        'is_active' => 'boolean',
    ];

    public static function get(string $key): ?object
    {
        $buttons = Cache::rememberForever('cta_buttons', function () {
            return static::query()
                ->get(['key', 'text', 'url', 'open_new_tab', 'is_active'])
                ->keyBy('key')
                ->map->only(['text', 'url', 'open_new_tab', 'is_active'])
                ->all();
        });

        return isset($buttons[$key]) ? (object) $buttons[$key] : null;
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('cta_buttons'));
        static::deleted(fn () => Cache::forget('cta_buttons'));
    }
}
