<?php

namespace App\Services\Inode;

/**
 * Read-only browsing of the project folders: names, sizes and dates only, never file contents.
 * Listings are capped so a folder with hundreds of thousands of files cannot exhaust memory.
 */
class FileBrowser
{
    public const MAX_ENTRIES = 20000;
    public const SEARCH_LIMIT = 500;

    private const TEMP_EXT = ['tmp', 'temp', 'swp', 'swo', 'part', 'crdownload', 'bak', 'old', 'orig'];
    private const TEMP_NAMES = ['.ds_store', 'thumbs.db', 'desktop.ini'];

    /** Short label when the file is a temporary / cache / log type file, else null. */
    public static function kind(string $rel, string $name, bool $isDir): ?string
    {
        if ($isDir) {
            return null;
        }
        $lower = strtolower($name);
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if (in_array($ext, self::TEMP_EXT, true) || in_array($lower, self::TEMP_NAMES, true) || substr($lower, -1) === '~') {
            return 'temp';
        }
        if (strpos($rel, 'storage/framework/cache/') === 0 || strpos($rel, 'bootstrap/cache/') === 0 || strpos($rel, 'storage/framework/views/') === 0) {
            return 'cache';
        }
        if ($ext === 'log') {
            return 'log';
        }
        if (strpos($rel, 'storage/framework/sessions/') === 0) {
            return 'session';
        }

        return null;
    }

    /**
     * @param array $opt q, ext, sort(name|size|mtime), dir(asc|desc), only(all|empty|temp|folders|files)
     * @return array{entries:array,partial:bool,searched:bool,visited:int}
     */
    public static function list(string $abs, array $opt): array
    {
        $q = trim((string) ($opt['q'] ?? ''));
        $ext = strtolower(ltrim(trim((string) ($opt['ext'] ?? '')), '.'));
        $only = $opt['only'] ?? 'all';
        $entries = [];
        $partial = false;
        $visited = 0;

        $consider = function (string $path, string $name, array $st) use (&$entries, $q, $ext, $only) {
            $isDir = ($st['mode'] & 0170000) === 0040000;
            $isLink = ($st['mode'] & 0170000) === 0120000;
            if ($q !== '' && stripos($name, $q) === false) {
                return;
            }
            if ($ext !== '' && ($isDir || strtolower(pathinfo($name, PATHINFO_EXTENSION)) !== $ext)) {
                return;
            }
            $rel = PathGuard::rel($path);
            $kind = self::kind($rel, $name, $isDir);
            if ($only === 'temp' && !in_array($kind, ['temp', 'cache'], true)) {
                return;
            }
            if ($only === 'folders' && !$isDir) {
                return;
            }
            if ($only === 'files' && $isDir) {
                return;
            }
            $entries[] = [
                'name' => $name, 'path' => $rel, 'dir' => $isDir, 'link' => $isLink,
                'size' => $isDir ? 0 : (int) $st['size'], 'mtime' => (int) $st['mtime'], 'kind' => $kind,
            ];
        };

        if ($q !== '') {
            // Name search below the current folder (bounded by time and entries).
            $deadline = microtime(true) + 6;
            $stack = [$abs];
            while ($stack) {
                $dir = array_pop($stack);
                $h = @opendir($dir);
                if (!$h) {
                    continue;
                }
                while (($e = readdir($h)) !== false) {
                    if ($e === '.' || $e === '..') {
                        continue;
                    }
                    $p = $dir . DIRECTORY_SEPARATOR . $e;
                    $st = @lstat($p);
                    if (!$st) {
                        continue;
                    }
                    $visited++;
                    if (($st['mode'] & 0170000) === 0040000) {
                        $stack[] = $p;
                    }
                    $consider($p, $e, $st);
                    if (count($entries) >= self::SEARCH_LIMIT || $visited >= 150000 || ($visited % 1000 === 0 && microtime(true) > $deadline)) {
                        $partial = true;
                        break 2;
                    }
                }
                closedir($h);
            }
        } else {
            $h = @opendir($abs);
            if ($h) {
                while (($e = readdir($h)) !== false) {
                    if ($e === '.' || $e === '..') {
                        continue;
                    }
                    $p = $abs . DIRECTORY_SEPARATOR . $e;
                    $st = @lstat($p);
                    if (!$st) {
                        continue;
                    }
                    $visited++;
                    $consider($p, $e, $st);
                    if ($visited >= self::MAX_ENTRIES) {
                        $partial = true;
                        break;
                    }
                }
                closedir($h);
            }
        }

        // Empty folders: checked only for folders of the (already filtered) list.
        if ($only === 'empty') {
            $entries = array_values(array_filter($entries, fn($x) => $x['dir'] && !$x['link'] && self::entryCount(PathGuard::abs($x['path']) ?: '', 1) === 0));
        }

        $sort = $opt['sort'] ?? 'name';
        $desc = ($opt['dir'] ?? 'asc') === 'desc';
        usort($entries, function ($a, $b) use ($sort, $desc) {
            if ($a['dir'] !== $b['dir'] && $sort === 'name') {
                return $a['dir'] ? -1 : 1; // folders first when sorting by name
            }
            $r = $sort === 'size' ? $a['size'] <=> $b['size'] : ($sort === 'mtime' ? $a['mtime'] <=> $b['mtime'] : strcasecmp($a['name'], $b['name']));

            return $desc ? -$r : $r;
        });

        return ['entries' => $entries, 'partial' => $partial, 'searched' => $q !== '', 'visited' => $visited];
    }

    /** Direct entries of a folder, counting stops at $cap. */
    public static function entryCount(string $abs, int $cap = 5000): int
    {
        $h = $abs !== '' ? @opendir($abs) : false;
        if (!$h) {
            return -1;
        }
        $n = 0;
        while (($e = readdir($h)) !== false) {
            if ($e !== '.' && $e !== '..' && ++$n >= $cap) {
                break;
            }
        }
        closedir($h);

        return $n;
    }

    /** Files / folders directly inside a folder (for the folders shown on the current page). */
    public static function counts(string $abs): array
    {
        $files = $dirs = 0;
        $h = @opendir($abs);
        if (!$h) {
            return ['files' => null, 'dirs' => null, 'capped' => false];
        }
        $n = 0;
        $capped = false;
        while (($e = readdir($h)) !== false) {
            if ($e === '.' || $e === '..') {
                continue;
            }
            $st = @lstat($abs . DIRECTORY_SEPARATOR . $e);
            if ($st && ($st['mode'] & 0170000) === 0040000) {
                $dirs++;
            } else {
                $files++;
            }
            if (++$n >= 5000) {
                $capped = true;
                break;
            }
        }
        closedir($h);

        return ['files' => $files, 'dirs' => $dirs, 'capped' => $capped];
    }
}
