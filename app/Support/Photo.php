<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

final class Photo
{
    /** The list shows 44px thumbnails and the form a 96px preview; 640px keeps both sharp on a phone at a few dozen KB. */
    private const MAX_EDGE = 640;

    /**
     * Saves a downscaled JPEG copy of an uploaded image and returns its path on the public disk.
     * Phone photos arrive at several megabytes each; storing them as they are would make the list crawl.
     */
    public static function store(UploadedFile $file): string
    {
        $image = self::upright(imagecreatefromstring($file->getContent()), $file);

        [$width, $height] = [imagesx($image), imagesy($image)];
        $scale = min(1, self::MAX_EDGE / max($width, $height));
        [$newWidth, $newHeight] = [max(1, (int) round($width * $scale)), max(1, (int) round($height * $scale))];

        // Drawn onto white first: JPEG has no transparency, and a transparent PNG would otherwise turn black.
        $canvas = imagecreatetruecolor($newWidth, $newHeight);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        imagecopyresampled($canvas, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        ob_start();
        imagejpeg($canvas, null, 82);
        $path = 'items/'.Str::random(40).'.jpg';
        Storage::disk('public')->put($path, ob_get_clean());

        return $path;
    }

    public static function delete(?string $path): void
    {
        if ($path !== null) {
            Storage::disk('public')->delete($path);
        }
    }

    /** Phone cameras store portrait shots sideways plus an EXIF "rotate me" flag, which GD ignores. */
    private static function upright(\GdImage $image, UploadedFile $file): \GdImage
    {
        if ($file->getMimeType() !== 'image/jpeg') {
            return $image;
        }

        // Damaged EXIF blocks make exif_read_data() emit a warning; an unreadable flag just means "leave as is".
        $orientation = @exif_read_data($file->getRealPath())['Orientation'] ?? 1;

        return match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => $image,
        };
    }
}
