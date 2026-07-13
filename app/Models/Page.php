<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasSeo;

    protected $fillable = [
        'key',
        'name',
        'banner_image_path',
    ];

    public static function forKey(string $key): ?self
    {
        return static::with('seo')->where('key', $key)->first();
    }
}
