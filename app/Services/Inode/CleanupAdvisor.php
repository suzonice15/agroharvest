<?php

namespace App\Services\Inode;

/**
 * Finds files that are normally safe to remove and deletes them on request.
 *
 * Only the categories below exist; every file must live in the category's own folders and pass its
 * rule. The same rule runs again at deletion time, so a tampered request cannot remove anything
 * else. User uploads, app code, .env, database files and anything in PathGuard::isProtected()
 * are never offered and never deleted.
 */
class CleanupAdvisor
{
    private const DEADLINE = 8.0;
    private const LIST_LIMIT = 200;

    public static function categories(): array
    {
        $logDays = max(1, InodeSettings::int('log_days'));
        $tempDays = max(1, InodeSettings::int('temp_days'));
        $backupDays = max(1, InodeSettings::int('backup_days'));
        $sessionMin = max(1, (int) config('session.lifetime', 120));

        return [
            'old_logs' => [
                'title' => 'Old Laravel logs', 'risk' => 'low', 'recursive' => false,
                'roots' => ['storage/logs'],
                'desc' => "Log files in storage/logs not changed for {$logDays}+ days.",
                'rule' => fn($rel, $name, $st) => preg_match('/\.(log|gz)$/i', $name) && $st['mtime'] < time() - $logDays * 86400,
            ],
            'expired_cache' => [
                'title' => 'Expired cache files', 'risk' => 'low', 'recursive' => true,
                'roots' => ['storage/framework/cache/data'],
                'desc' => 'File-cache entries whose expiry time has passed (Laravel rebuilds them when needed). Empty cache sub folders are removed too.',
                'rule' => fn($rel, $name, $st, $abs) => $name !== '.gitignore' && self::cacheExpired($abs),
            ],
            'expired_sessions' => [
                'title' => 'Expired session files', 'risk' => 'low', 'recursive' => false,
                'roots' => ['storage/framework/sessions'],
                'desc' => "Session files untouched for {$sessionMin}+ minutes (the session lifetime). Their users are already logged out.",
                'rule' => fn($rel, $name, $st) => $name !== '.gitignore' && $st['mtime'] < time() - $sessionMin * 60,
            ],
            'temp_files' => [
                'title' => 'Temporary files', 'risk' => 'low', 'recursive' => true,
                'roots' => ['storage/app/tmp', 'storage/tmp', 'storage/framework/testing', 'public/tmp', 'tmp'],
                'desc' => "*.tmp, *.temp, *.swp, *.part, ~ files, .DS_Store, Thumbs.db older than {$tempDays} day(s) in the project's temp folders.",
                'rule' => fn($rel, $name, $st) => $st['mtime'] < time() - $tempDays * 86400 && FileBrowser::kind($rel, $name, false) === 'temp'
                    && !preg_match('/\.(bak|old|orig)$/i', $name),
            ],
            'old_backups' => [
                'title' => 'Old backup files', 'risk' => 'medium', 'recursive' => true,
                'roots' => ['storage/backups', 'storage/app/backups', 'storage/app/backup', 'backups', 'backup'],
                'desc' => "*.bak, *.old, *.orig and backup archives (zip/tar/gz) older than {$backupDays} days in the project's backup folders. SQL dumps are never listed. Review before deleting.",
                'rule' => fn($rel, $name, $st) => $st['mtime'] < time() - $backupDays * 86400
                    && (preg_match('/\.(bak|old|orig|backup|bkp)$/i', $name) || preg_match('/\.(zip|tar|tgz|gz|rar|7z)$/i', $name)),
            ],
            'compiled_views' => [
                'title' => 'Compiled view files', 'risk' => 'low', 'recursive' => false,
                'roots' => ['storage/framework/views'],
                'desc' => 'Blade views compiled by Laravel, older than 1 day. They are regenerated automatically on the next page visit.',
                'rule' => fn($rel, $name, $st) => substr($name, -4) === '.php' && $st['mtime'] < time() - 86400,
            ],
            'debugbar' => [
                'title' => 'Debugbar captures', 'risk' => 'low', 'recursive' => false,
                'roots' => ['storage/debugbar'],
                'desc' => 'Laravel Debugbar request dumps older than 1 day. They are only used for debugging.',
                'rule' => fn($rel, $name, $st) => substr($name, -5) === '.json' && $st['mtime'] < time() - 86400,
            ],
        ];
    }

    private static function cacheExpired(string $abs): bool
    {
        $h = @fopen($abs, 'rb');
        if (!$h) {
            return false;
        }
        $head = fread($h, 10); // Laravel file cache: first 10 characters are the expiry timestamp. Nothing else is read.
        fclose($h);

        return $head !== false && strlen($head) === 10 && ctype_digit($head) && (int) $head < time();
    }

    /**
     * Walk one category.
     * @param callable|null $each fn(string $rel, string $abs, array $st): bool  (return false to stop)
     * @return array{count:int,size:int,sample:array,partial:bool}
     */
    public static function scan(string $key, ?callable $each = null, int $sampleLimit = self::LIST_LIMIT, ?float $deadline = null): array
    {
        $cat = self::categories()[$key] ?? null;
        $res = ['count' => 0, 'size' => 0, 'sample' => [], 'partial' => false];
        if (!$cat) {
            return $res;
        }
        $deadline = $deadline ?? microtime(true) + self::DEADLINE;
        $seen = 0;

        foreach ($cat['roots'] as $root) {
            $absRoot = PathGuard::abs($root);
            if ($absRoot === null || !is_dir($absRoot)) {
                continue;
            }
            $stack = [$absRoot];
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
                    $abs = $dir . DIRECTORY_SEPARATOR . $e;
                    $st = @lstat($abs);
                    if (!$st) {
                        continue;
                    }
                    $type = $st['mode'] & 0170000;
                    if ($type === 0040000) {
                        if ($cat['recursive']) {
                            $stack[] = $abs;
                        }
                        continue;
                    }
                    if ($type !== 0100000) {
                        continue; // symlinks and specials are never touched
                    }
                    if ((++$seen % 500 === 0) && microtime(true) > $deadline) {
                        $res['partial'] = true;
                        closedir($h);
                        break 3;
                    }
                    $rel = PathGuard::rel($abs);
                    if (PathGuard::isProtected($rel) || !($cat['rule'])($rel, $e, $st, $abs)) {
                        continue;
                    }
                    $res['count']++;
                    $res['size'] += $st['size'];
                    if (count($res['sample']) < $sampleLimit) {
                        $res['sample'][] = ['path' => $rel, 'size' => (int) $st['size'], 'mtime' => (int) $st['mtime']];
                    }
                    if ($each && $each($rel, $abs, $st) === false) {
                        closedir($h);
                        break 3;
                    }
                }
                closedir($h);
            }
        }

        return $res;
    }

    /** Is this single file a valid candidate of the category right now? */
    public static function isCandidate(string $key, string $rel): bool
    {
        $cat = self::categories()[$key] ?? null;
        $clean = PathGuard::clean($rel);
        if (!$cat || $clean === null || $clean === '' || PathGuard::isProtected($clean)) {
            return false;
        }
        $abs = PathGuard::abs($clean);
        if ($abs === null || is_link($abs) || !is_file($abs)) {
            return false;
        }
        $inRoot = false;
        foreach ($cat['roots'] as $root) {
            $depthOk = $cat['recursive'] ? true : dirname($clean) === $root;
            if ($depthOk && strpos($clean, $root . '/') === 0) {
                $inRoot = true;
                break;
            }
        }
        $st = @lstat($abs);

        return $inRoot && $st && ($cat['rule'])($clean, basename($clean), $st, $abs);
    }

    /**
     * Delete the given files (or every candidate when $paths is null) of one category.
     * @return array{deleted:int,bytes:int,failed:int,skipped:int,more:bool,paths:array}
     */
    public static function delete(string $key, ?array $paths): array
    {
        $out = ['deleted' => 0, 'bytes' => 0, 'failed' => 0, 'skipped' => 0, 'more' => false, 'paths' => []];
        $deadline = microtime(true) + 15;

        $remove = function (string $rel, string $abs, int $size) use (&$out) {
            if (@unlink($abs)) {
                $out['deleted']++;
                $out['bytes'] += $size;
                if (count($out['paths']) < 25) {
                    $out['paths'][] = $rel;
                }
            } else {
                $out['failed']++;
            }
        };

        if ($paths !== null) {
            foreach (array_slice(array_unique($paths), 0, 1000) as $p) {
                if (!self::isCandidate($key, (string) $p)) {
                    $out['skipped']++;
                    continue;
                }
                $clean = PathGuard::clean($p);
                $abs = PathGuard::abs($clean);
                $remove($clean, $abs, (int) @filesize($abs));
            }
        } else {
            $res = self::scan($key, function ($rel, $abs, $st) use (&$out, $remove, $deadline) {
                if (microtime(true) > $deadline || $out['deleted'] + $out['failed'] >= 20000) {
                    $out['more'] = true;

                    return false;
                }
                $remove($rel, $abs, (int) $st['size']);
            }, 0, $deadline + 5);
            if ($res['partial']) {
                $out['more'] = true;
            }
        }

        if ($key === 'expired_cache') {
            self::removeEmptyDirs(PathGuard::abs('storage/framework/cache/data'));
        }

        return $out;
    }

    /** rmdir only succeeds on empty folders, so this can never remove a folder that still has files. */
    private static function removeEmptyDirs(?string $root): void
    {
        if (!$root || !is_dir($root)) {
            return;
        }
        $deadline = microtime(true) + 5;
        $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($it as $f) {
            if ($f->isDir() && !$f->isLink()) {
                @rmdir($f->getPathname());
            }
            if (microtime(true) > $deadline) {
                break;
            }
        }
    }
}
