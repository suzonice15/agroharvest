<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Image references are stored as one string:
 *   "sunset-wheat"         bundled photo in public/images/agro (has an 800w variant)
 *   "slider/slider1-lg.jpg" any file under public/images
 *   "uploads/abc.jpg"       admin upload on the public disk
 */
class Img
{
    public static function isBundled(string $v): bool
    {
        return ! str_contains($v, '/') && ! str_contains($v, '.');
    }

    public static function url(string $v, bool $small = false): string
    {
        if (str_starts_with($v, 'uploads/')) {
            return asset('storage/'.$v);
        }
        if (self::isBundled($v)) {
            return asset('images/agro/'.($small ? 'sm/' : '').$v.'.jpg');
        }

        return asset('images/'.$v);
    }

    /** Names the admin can pick from. */
    public static function library(): array
    {
        $out = [];
        foreach (File::glob(public_path('images/agro/*.jpg')) as $f) {
            $n = basename($f, '.jpg');
            $out[$n] = $n;
        }
        foreach (File::glob(public_path('images/slider/*-lg.jpg')) as $f) {
            $out['slider/'.basename($f)] = 'slider: '.basename($f, '.jpg');
        }
        foreach (Storage::disk('public')->files('uploads') as $f) {
            $out[$f] = 'uploaded: '.basename($f);
        }
        ksort($out);

        return $out;
    }

    /** Store an upload, downscaled to max 1800px wide JPEG. */
    public static function store(UploadedFile $file): string
    {
        $name = 'uploads/'.Str::random(20).'.jpg';
        $src = @imagecreatefromstring((string) file_get_contents($file->getRealPath()));
        if (! $src) {
            return $file->store('uploads', 'public');
        }
        $w = imagesx($src);
        $h = imagesy($src);
        if ($w > 1800) {
            $src = imagescale($src, 1800);
        }
        // flatten transparency onto white
        $canvas = imagecreatetruecolor(imagesx($src), imagesy($src));
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        imagecopy($canvas, $src, 0, 0, 0, 0, imagesx($src), imagesy($src));
        ob_start();
        imagejpeg($canvas, null, 82);
        Storage::disk('public')->put($name, ob_get_clean());

        return $name;
    }

    public static function delete(?string $v): void
    {
        if ($v && str_starts_with($v, 'uploads/')) {
            Storage::disk('public')->delete($v);
        }
    }
}
