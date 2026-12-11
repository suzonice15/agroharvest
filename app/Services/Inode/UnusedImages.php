<?php

namespace App\Services\Inode;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Finds images in public/uploads that nothing in the software refers to.
 *
 * "Used" is decided by file name: an image is used when its name appears anywhere in the database
 * (every text column of every table, including page / description HTML) or in the project's code
 * (views, controllers, config, routes, public/assets). Matching by name only is deliberately
 * cautious: two files with the same name in different product folders are both kept.
 * Files changed in the last 24 hours are never reported (they may belong to an unsaved form).
 */
class UnusedImages
{
    public const ROOTS = ['public/uploads', 'storage/app/public/uploads'];
    private const EXT = 'jpe?g|png|gif|webp|svg|bmp|ico|avif|jfif';
    private const CACHE = 'inode_unused_images';

    public static function find(bool $fresh = false): array
    {
        if (!$fresh && ($c = Cache::get(self::CACHE))) {
            return $c;
        }
        @set_time_limit(120);
        $used = self::usedNames();
        $liveProducts = self::productIds();
        $list = [];
        $total = 0;
        $keptUsed = 0;

        foreach (self::ROOTS as $root) {
            $abs = PathGuard::abs($root);
            if ($abs === null || !is_dir($abs)) {
                continue;
            }
            $it = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($abs, \FilesystemIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::LEAVES_ONLY,
                \RecursiveIteratorIterator::CATCH_GET_CHILD
            );
            foreach ($it as $f) {
                if ($f->isLink() || !$f->isFile() || !preg_match('/\.(' . self::EXT . ')$/i', $f->getFilename())) {
                    continue;
                }
                $total++;
                $name = strtolower($f->getFilename());
                if (isset($used[$name])) {
                    $keptUsed++;
                    continue;
                }
                if ($f->getMTime() > time() - 86400) {
                    continue; // very new: could belong to a form that is not saved yet
                }
                $rel = PathGuard::rel($f->getRealPath());
                $note = null;
                if (preg_match('#^public/products/(\d+)/#', $rel, $m) && !isset($liveProducts[(int) $m[1]])) {
                    $note = 'Product #' . $m[1] . ' no longer exists';
                }
                $list[] = ['path' => $rel, 'size' => $f->getSize(), 'mtime' => $f->getMTime(), 'note' => $note];
            }
        }
        usort($list, fn($a, $b) => $b['size'] <=> $a['size']);

        $res = ['list' => $list, 'total' => $total, 'used' => $keptUsed, 'bytes' => array_sum(array_column($list, 'size')), 'at' => time()];
        Cache::put(self::CACHE, $res, 600);

        return $res;
    }

    public static function forget(): void
    {
        Cache::forget(self::CACHE);
    }

    /** Is this one file unused right now? (recomputes the used names, nothing is trusted from the request) */
    public static function validate(array $relPaths, array $used): array
    {
        $ok = [];
        foreach ($relPaths as $p) {
            $rel = PathGuard::clean((string) $p);
            if ($rel === null || !self::inRoots($rel) || !preg_match('/\.(' . self::EXT . ')$/i', $rel)) {
                continue;
            }
            $abs = PathGuard::abs($rel);
            if ($abs === null || is_link($abs) || !is_file($abs) || filemtime($abs) > time() - 86400) {
                continue;
            }
            if (isset($used[strtolower(basename($abs))])) {
                continue;
            }
            $ok[$rel] = $abs;
        }

        return $ok;
    }

    public static function inRoots(string $rel): bool
    {
        foreach (self::ROOTS as $r) {
            if (strpos($rel, $r . '/') === 0) {
                return true;
            }
        }

        return false;
    }

    /** @return array{deleted:int,bytes:int,failed:int,skipped:int,paths:array} */
    public static function delete(array $relPaths): array
    {
        $relPaths = array_slice(array_values(array_unique($relPaths)), 0, 500);
        $valid = self::validate($relPaths, self::usedNames());
        $out = ['deleted' => 0, 'bytes' => 0, 'failed' => 0, 'skipped' => count($relPaths) - count($valid), 'paths' => []];
        $dirs = [];
        foreach ($valid as $rel => $abs) {
            $size = (int) @filesize($abs);
            if (@unlink($abs)) {
                $out['deleted']++;
                $out['bytes'] += $size;
                $dirs[dirname($abs)] = true;
                if (count($out['paths']) < 25) {
                    $out['paths'][] = $rel;
                }
            } else {
                $out['failed']++;
            }
        }
        // Empty folders (e.g. products/12/thumb) free inodes too; rmdir never removes a folder that still has files.
        foreach (array_keys($dirs) as $d) {
            for ($i = 0; $i < 3; $i++) {
                $rel = PathGuard::rel($d);
                if (!self::inRoots($rel . '/x') || !@rmdir($d)) {
                    break;
                }
                $d = dirname($d);
            }
        }
        self::forget();

        return $out;
    }

    private static function productIds(): array
    {
        try {
            return array_flip(DB::table('products')->pluck('id')->all());
        } catch (\Throwable $e) {
            return [];
        }
    }

    /** Lower-cased image names found in the database and in the code. */
    public static function usedNames(): array
    {
        $used = [];
        $re = '~([^\s"\'<>|,()\\\\=;{}\[\]]+?\.(?:' . self::EXT . '))(?![A-Za-z0-9])~i';
        $collect = function (string $text) use (&$used, $re) {
            if (preg_match_all($re, $text, $m)) {
                foreach ($m[1] as $hit) {
                    foreach ([$hit, urldecode($hit), rawurldecode(html_entity_decode($hit))] as $h) {
                        $used[strtolower(basename(str_replace('\\', '/', $h)))] = true;
                    }
                }
            }
        };

        // 1. database: every text-like column of every table
        $mysql = DB::getDriverName() === 'mysql';
        $cols = [];
        foreach (Schema::getTables() as $tbl) {
            $t = $tbl['name'];
            if (str_starts_with($t, 'inode_') || in_array($t, ['failed_jobs', 'jobs', 'sessions', 'migrations', 'cache', 'cache_locks'], true)) {
                continue;
            }
            foreach (Schema::getColumns($t) as $c) {
                if (preg_match('/char|text|json/i', (string) $c['type_name'])) {
                    $cols[] = (object) ['t' => $t, 'c' => $c['name']];
                }
            }
        }
        $regex = '\\.(' . self::EXT . ')';
        foreach ($cols as $col) {
            try {
                $q = DB::table($col->t);
                if ($mysql) {
                    $q->whereRaw('`' . str_replace('`', '', $col->c) . '` REGEXP ?', [$regex]);
                }
                $q->select($col->c)->limit(200000)->get()->each(function ($row) use ($collect, $col) {
                    $v = $row->{$col->c};
                    if (is_string($v) && $v !== '') {
                        $collect($v);
                    }
                });
            } catch (\Throwable $e) {
                // a table that cannot be read just adds nothing
            }
        }

        // 2. code: views, controllers, config, routes, public css/js
        foreach (['resources', 'app', 'routes', 'config', 'database/seeders', 'public/assets'] as $dir) {
            $abs = PathGuard::abs($dir);
            if ($abs === null) {
                continue;
            }
            $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($abs, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::LEAVES_ONLY, \RecursiveIteratorIterator::CATCH_GET_CHILD);
            foreach ($it as $f) {
                if ($f->isLink() || !$f->isFile() || $f->getSize() > 3000000 || !preg_match('/\.(php|js|css|html?|json|txt|md|xml|scss)$/i', $f->getFilename())) {
                    continue;
                }
                $collect((string) @file_get_contents($f->getPathname()));
            }
        }

        return $used;
    }
}
