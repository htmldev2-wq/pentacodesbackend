<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'short_desc',
        'icon_path',
        'photo_path',
        'detail_heading',
        'detail_body',
        'sort_order',
        'is_featured_on_home',
    ];

    protected $casts = [
        'is_featured_on_home' => 'boolean',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
