<?php

namespace App\Filament\Support;

use App\Support\Media;
use Filament\Forms\Components\FileUpload;

/**
 * Factory for image upload fields that all share the same behaviour:
 *  - stored on the public disk (served via the /storage symlink)
 *  - a live thumbnail preview of the current/selected image
 *  - an in-browser image editor (crop/resize) so admins can hit the target size
 *  - a Remove (×) control on the thumbnail to clear the image
 *  - helper text stating the recommended dimensions
 *  - validation that rejects images smaller than those dimensions
 *
 * Callers can chain extra modifiers on the result.
 */
class ImageUpload
{
    public static function make(string $name, string $label, int $width, int $height, string $directory = 'uploads'): FileUpload
    {
        return FileUpload::make($name)
            ->label($label)
            ->image()
            ->imageEditor()
            ->disk('public')
            ->directory($directory)
            ->visibility('public')
            ->previewable()
            ->deletable()
            // Don't drop a stored path just because it isn't on the public disk:
            // seeded images live under public/assets/... and must still preview.
            ->fetchFileInformation(false)
            // Resolve the preview URL through Media so BOTH bundled assets
            // (assets/... → asset()) and uploads (public disk → /storage/...) show.
            ->getUploadedFileUsing(fn (string $file): array => [
                'name' => basename($file),
                'size' => 0,
                'type' => null,
                'url' => Media::url($file),
            ])
            ->helperText("Recommended size: {$width} × {$height}px (minimum). Upload to replace; click the × on the thumbnail to remove it and restore the built-in default.")
            ->rules(["dimensions:min_width={$width},min_height={$height}"])
            ->validationMessages([
                'dimensions' => "The image must be at least {$width} × {$height} pixels.",
            ]);
    }
}
