<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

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
        // The upload rules only look at the file header. An animated WebP or a file with a damaged body gets past them
        // and fails here with a warning, which belongs on the form as a message, not on an error page.
        $image = @imagecreatefromstring($file->getContent());

        if ($image === false) {
            throw ValidationException::withMessages(['photo' => 'Foto tidak bisa dibaca. Coba foto JPG, PNG, atau WebP yang lain.']);
        }

        [$width, $height] = [imagesx($image), imagesy($image)];
        $scale = min(1, self::MAX_EDGE / max($width, $height));
        [$newWidth, $newHeight] = [max(1, (int) round($width * $scale)), max(1, (int) round($height * $scale))];

        // Drawn onto white first: JPEG has no transparency, and a transparent PNG would otherwise turn black.
        $canvas = imagecreatetruecolor($newWidth, $newHeight);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        imagecopyresampled($canvas, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        ob_start();
        imagejpeg(self::upright($canvas, $file), null, 82);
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

    /**
     * Phone cameras store portrait shots sideways plus an EXIF "rotate me" flag, which GD ignores.
     * Applied to the small copy: turning the full-size photo would hold a second multi-megapixel image in memory.
     */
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
