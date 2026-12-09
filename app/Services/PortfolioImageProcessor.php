<?php

namespace App\Services;

use App\Models\PortfolioAsset;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Turns an owner upload into public WebP files at each portfolio size.
 * Re-encoding with GD drops EXIF/GPS metadata; the original upload is deleted afterwards.
 */
class PortfolioImageProcessor
{
    public const DIR = 'images/portfolio/uploads';

    /** @return array{base_path: string, width: int, height: int} */
    public function process(string $disk, string $path): array
    {
        $full = Storage::disk($disk)->path($path);
        $info = @getimagesize($full);
        if ($info === false) {
            throw new RuntimeException('Not a readable image.');
        }
        $img = match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($full),
            IMAGETYPE_PNG => @imagecreatefrompng($full),
            IMAGETYPE_WEBP => @imagecreatefromwebp($full),
            default => throw new RuntimeException('Use JPG, PNG or WebP.'),
        };
        if (! $img) {
            throw new RuntimeException('Image could not be decoded.');
        }
        if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $img = match ((int) (@exif_read_data($full)['Orientation'] ?? 1)) {
                3 => imagerotate($img, 180, 0), 6 => imagerotate($img, -90, 0), 8 => imagerotate($img, 90, 0), default => $img,
            };
        }

        File::ensureDirectoryExists(public_path(self::DIR));
        $base = self::DIR.'/'.Str::lower(Str::random(20));
        $w = imagesx($img);
        $h = imagesy($img);
        $mid = [$w, $h];

        foreach (PortfolioAsset::SIZES as $size) {
            $scale = min(1, $size / $w);
            $out = $scale < 1 ? imagescale($img, (int) round($w * $scale), (int) round($h * $scale)) : $img;
            imagewebp($out, public_path("{$base}-{$size}.webp"), 80);
            if ($size === 960) {
                $mid = [imagesx($out), imagesy($out)];
            }
            if ($out !== $img) {
                imagedestroy($out);
            }
        }
        imagedestroy($img);
        Storage::disk($disk)->delete($path);

        return ['base_path' => $base, 'width' => $mid[0], 'height' => $mid[1]];
    }

    /** Removes generated files, only for owner uploads (seeded launch images stay in the repo). */
    public function deleteFiles(string $basePath): void
    {
        if (! str_starts_with($basePath, self::DIR.'/')) {
            return;
        }
        foreach (PortfolioAsset::SIZES as $size) {
            File::delete(public_path("{$basePath}-{$size}.webp"));
        }
    }
}
