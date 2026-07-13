<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Resolves an image path to a public URL, whether it's a bundled asset
 * (seeded path like "assets/images/x.png", served from public/) or a file
 * uploaded through a Filament FileUpload field (stored on the "public" disk,
 * served from storage/app/public via the /storage symlink).
 */
class Media
{
    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'assets/')) {
            return asset($path);
        }

        return Storage::disk('public')->url($path);
    }
}
