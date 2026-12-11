<?php

namespace App\Services\Inode;

/**
 * Every path used by the Inode Manager goes through here. Paths are always RELATIVE to the
 * project folder; anything that resolves outside it (.., symlinks, absolute paths) is refused.
 */
class PathGuard
{
    public static function root(): string
    {
        return rtrim(realpath(base_path()), '/\\');
    }

    /** Clean relative path ('' = project root) or null when it is not acceptable. */
    public static function clean($rel): ?string
    {
        $rel = str_replace('\\', '/', trim((string) $rel));
        if (strpos($rel, "\0") !== false || preg_match('#^[a-zA-Z]:#', $rel)) {
            return null;
        }
        $out = [];
        foreach (explode('/', $rel) as $part) {
            if ($part === '' || $part === '.') {
                continue;
            }
            if ($part === '..') {
                return null;
            }
            $out[] = $part;
        }

        return implode('/', $out);
    }

    /** Real absolute path inside the project, or null. */
    public static function abs($rel): ?string
    {
        $clean = self::clean($rel);
        if ($clean === null) {
            return null;
        }
        $root = self::root();
        $real = realpath($clean === '' ? $root : $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $clean));
        if ($real === false) {
            return null;
        }

        return self::inside($real) ? $real : null;
    }

    public static function inside(string $real): bool
    {
        $root = self::root();
        if ($real === $root) {
            return true;
        }
        $prefix = $root . DIRECTORY_SEPARATOR;

        return DIRECTORY_SEPARATOR === '\\'
            ? strncasecmp($real, $prefix, strlen($prefix)) === 0
            : strncmp($real, $prefix, strlen($prefix)) === 0;
    }

    public static function rel(string $abs): string
    {
        $root = self::root();
        if ($abs === $root) {
            return '';
        }

        return str_replace(DIRECTORY_SEPARATOR, '/', substr($abs, strlen($root) + 1));
    }

    /** Folders the admin asked not to descend into (Settings). */
    public static function excluded(string $rel): bool
    {
        foreach (InodeSettings::excludedList() as $ex) {
            if ($rel === $ex || strpos($rel, $ex . '/') === 0) {
                return true;
            }
        }

        return false;
    }

    /** Files and folders that must never be deleted by this module, whatever the request says. */
    public static function isProtected(string $rel): bool
    {
        $rel = ltrim(str_replace('\\', '/', $rel), '/');
        $first = explode('/', $rel)[0];
        $base = basename($rel);
        if (in_array($first, ['app', 'config', 'routes', 'resources', 'database', 'vendor', '.git', 'tests', 'bootstrap'], true)) {
            return true;
        }
        if (strpos($rel, 'public/uploads') === 0 || strpos($rel, 'public/images') === 0 || strpos($rel, 'public/products') === 0 || strpos($rel, 'storage/app/public') === 0) {
            return true;
        }
        if (stripos($base, '.env') === 0 || in_array($base, ['artisan', 'composer.json', 'composer.lock', 'package.json', '.htaccess', 'index.php', '.gitignore'], true)) {
            return true;
        }

        return (bool) preg_match('/\.(sqlite3?|db|sql|env|pem|key)$/i', $base);
    }
}
