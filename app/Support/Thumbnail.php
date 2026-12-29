<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Membuat thumbnail otomatis (lebar 800px) dari foto asli, pakai GD bawaan PHP.
 * Foto asli tidak diubah sama sekali; thumbnail disimpan di folder thumbs/.
 */
class Thumbnail
{
    public const WIDTH = 800;

    /** Path thumbnail untuk foto asli, mis. cars/a.jpg -> thumbs/a.webp */
    public static function pathFor(string $path): string
    {
        $ext = function_exists('imagewebp') ? 'webp' : 'jpg';

        return 'thumbs/' . pathinfo($path, PATHINFO_FILENAME) . '.' . $ext;
    }

    /** Buat thumbnail. Return path thumbnail, atau null kalau gagal (foto asli tetap dipakai). */
    public static function make(string $path): ?string
    {
        if (! extension_loaded('gd')) {
            return null;
        }

        $disk = Storage::disk('public');
        if (! $disk->exists($path)) {
            return null;
        }

        $src = @imagecreatefromstring($disk->get($path));
        if (! $src) {
            return null;
        }

        $w = imagesx($src);
        $h = imagesy($src);

        if ($w > self::WIDTH) {
            $scaled = imagescale($src, self::WIDTH, -1, IMG_BICUBIC);
            if ($scaled) {
                $src = $scaled;
            }
        }

        $thumb = self::pathFor($path);
        $full = $disk->path($thumb);
        if (! is_dir(dirname($full))) {
            mkdir(dirname($full), 0775, true);
        }

        if (str_ends_with($thumb, '.webp')) {
            imagealphablending($src, false);
            imagesavealpha($src, true);
            $ok = imagewebp($src, $full, 85);
        } else {
            // JPEG tidak mendukung transparan: ratakan ke latar putih
            $flat = imagecreatetruecolor(imagesx($src), imagesy($src));
            imagefill($flat, 0, 0, imagecolorallocate($flat, 255, 255, 255));
            imagecopy($flat, $src, 0, 0, 0, 0, imagesx($src), imagesy($src));
            $ok = imagejpeg($flat, $full, 85);
        }

        return $ok ? $thumb : null;
    }

    public static function delete(string $path): void
    {
        Storage::disk('public')->delete(self::pathFor($path));
    }
}
