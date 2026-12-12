<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Image references are stored as one string:
 *   "sunset-wheat"         bundled photo in public/images/agro (has an 800w variant)
 *   "slider/slider1-lg.jpg" any file under public/images
 *   "uploads/2026/12/abc.jpg" admin upload, saved straight into public/uploads (no storage:link needed)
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
            // new uploads live in public/uploads; older ones may still be in storage/app/public
            if (! file_exists(public_path($v)) && Storage::disk('public')->exists($v)) {
                return asset('storage/'.$v);
            }

            return asset($v);
        }
        if (self::isBundled($v)) {
            return asset('images/agro/'.($small ? 'sm/' : '').$v.'.jpg');
        }

        return asset('images/'.$v);
    }

    /** Website logo / browser icon chosen in Site settings. */
    public static function brand(string $which): string
    {
        $v = (string) config("agroharvest.brand.{$which}");

        return self::url($v !== '' ? $v : ($which === 'logo' ? 'logo-transparent.png' : 'logo.png'));
    }

    /** Names the admin can pick from. */
    public static function library(): array
    {
        $out = [];
        foreach (File::glob(public_path('images/agro/*.jpg')) as $f) {
            $n = basename($f, '.jpg');
            $out[$n] = $n;
        }
        foreach (File::glob(public_path('images/*.{jpg,jpeg,png}'), GLOB_BRACE) as $f) { // pictures placed straight in public/images
            if (! str_starts_with(basename($f), 'noise')) {
                $out[basename($f)] = 'photo: '.basename($f);
            }
        }
        foreach (File::glob(public_path('images/slider/*-lg.jpg')) as $f) {
            $out['slider/'.basename($f)] = 'slider: '.basename($f, '.jpg');
        }
        foreach (self::uploads() as $f) {
            $out[$f] = 'uploaded: '.substr($f, 8);
        }
        ksort($out);

        return $out;
    }

    /** Relative paths ("uploads/2026/12/x.jpg") of every uploaded picture, newest first. */
    public static function uploads(): array
    {
        $found = [];
        if (is_dir(public_path('uploads'))) {
            foreach (File::allFiles(public_path('uploads')) as $f) {
                if (preg_match('/\.(jpe?g|png|webp)$/i', $f->getFilename())) {
                    $found[$f->getMTime().'|'.$f->getPathname()] = 'uploads/'.str_replace('\\', '/', $f->getRelativePathname());
                }
            }
        }
        foreach (Storage::disk('public')->files('uploads') as $f) { // legacy location
            $found['0|'.$f] = $f;
        }
        krsort($found);

        return array_values(array_unique($found));
    }

    /** Creates public/uploads (and year/month subfolders) when missing, so a fresh server just works. */
    public static function ensureUploadFolder(string $dir = 'uploads'): void
    {
        $path = public_path($dir);
        if (! is_dir($path)) {
            @File::makeDirectory($path, 0755, true, true);
        }
        abort_unless(is_dir($path) && is_writable($path), 500, "The folder public/{$dir} could not be created or is not writable. Please give it write permission (755 or 775).");
    }

    /** Save an upload into public/uploads/YYYY/MM/, downscaled to max 1800px wide JPEG. */
    public static function store(UploadedFile $file): string
    {
        $dir = 'uploads/'.date('Y/m');
        self::ensureUploadFolder($dir);
        $base = Str::lower(Str::random(20));

        $src = @imagecreatefromstring((string) file_get_contents($file->getRealPath()));
        if (! $src) { // GD cannot read it: keep the original (type already validated as an image)
            $ext = in_array(strtolower($file->extension()), ['jpg', 'jpeg', 'png', 'webp'], true) ? strtolower($file->extension()) : 'jpg';
            $file->move(public_path($dir), "{$base}.{$ext}");

            return "{$dir}/{$base}.{$ext}";
        }
        if (imagesx($src) > 1800) {
            $src = imagescale($src, 1800);
        }
        // pictures with transparency (logos, icons) stay PNG so the see-through parts survive
        if (self::hasTransparency($src)) {
            imagesavealpha($src, true);
            imagepng($src, public_path("{$dir}/{$base}.png"), 9);

            return "{$dir}/{$base}.png";
        }
        // everything else: flatten onto white and save as a small JPEG
        $canvas = imagecreatetruecolor(imagesx($src), imagesy($src));
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        imagecopy($canvas, $src, 0, 0, 0, 0, imagesx($src), imagesy($src));
        imagejpeg($canvas, public_path("{$dir}/{$base}.jpg"), 82);

        return "{$dir}/{$base}.jpg";
    }

    /** Does the GD image have any see-through pixel? (samples a grid, plus the four edges' midpoints) */
    private static function hasTransparency(\GdImage $img): bool
    {
        if (! imageistruecolor($img)) {
            return imagecolortransparent($img) >= 0;
        }
        $w = imagesx($img);
        $h = imagesy($img);
        $sx = max(1, intdiv($w, 60));
        $sy = max(1, intdiv($h, 60));
        for ($y = 0; $y < $h; $y += $sy) {
            for ($x = 0; $x < $w; $x += $sx) {
                if (((imagecolorat($img, $x, $y) >> 24) & 0x7F) > 0) {
                    return true;
                }
            }
        }

        return false;
    }

    /** Is this picture still used by any record (including trashed ones) or page-content setting? */
    public static function inUse(string $v): bool
    {
        foreach (['stories', 'news_articles', 'products', 'slides', 'team_members', 'content_items'] as $table) {
            if (DB::table($table)->where('image', $v)->exists()) {
                return true;
            }
        }

        return DB::table('settings')->where('value', $v)->exists();
    }

    /** Remove an uploaded file only when nothing refers to it any more. Bundled site images are never touched. */
    public static function deleteIfUnused(?string $v): void
    {
        if (! $v || ! str_starts_with($v, 'uploads/') || str_contains($v, '..') || self::inUse($v)) {
            return;
        }
        File::delete(public_path($v));
        Storage::disk('public')->delete($v);
    }
}
