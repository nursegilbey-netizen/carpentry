<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use RuntimeException;

/**
 * Re-encodes an uploaded image with GD. Re-encoding drops EXIF/GPS and other embedded
 * metadata and proves the file really decodes as an image (not a disguised script).
 */
class ImageSanitizer
{
    public const MAX_EDGE = 3200;

    /** @return array{binary: string, mime: string, ext: string} */
    public function sanitize(UploadedFile $file): array
    {
        $path = $file->getRealPath();
        $info = @getimagesize($path);
        if ($info === false) {
            throw new RuntimeException('Not a readable image.');
        }

        [$img, $ext, $mime] = match ($info[2]) {
            IMAGETYPE_JPEG => [@imagecreatefromjpeg($path), 'jpg', 'image/jpeg'],
            IMAGETYPE_PNG => [@imagecreatefrompng($path), 'png', 'image/png'],
            IMAGETYPE_WEBP => [@imagecreatefromwebp($path), 'webp', 'image/webp'],
            default => throw new RuntimeException('Unsupported image type.'),
        };
        if (! $img) {
            throw new RuntimeException('Image could not be decoded.');
        }

        if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $orientation = @exif_read_data($path)['Orientation'] ?? 1;
            $img = match ((int) $orientation) {
                3 => imagerotate($img, 180, 0),
                6 => imagerotate($img, -90, 0),
                8 => imagerotate($img, 90, 0),
                default => $img,
            };
        }

        $w = imagesx($img);
        $h = imagesy($img);
        if (max($w, $h) > self::MAX_EDGE) {
            $scale = self::MAX_EDGE / max($w, $h);
            $img = imagescale($img, (int) round($w * $scale), (int) round($h * $scale));
        }

        ob_start();
        match ($ext) {
            'jpg' => imagejpeg($img, null, 85),
            'png' => imagepng($img, null, 6),
            'webp' => imagewebp($img, null, 85),
        };
        $binary = (string) ob_get_clean();
        imagedestroy($img);

        return ['binary' => $binary, 'mime' => $mime, 'ext' => $ext];
    }
}
