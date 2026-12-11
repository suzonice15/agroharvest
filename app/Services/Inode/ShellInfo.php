<?php

namespace App\Services\Inode;

/**
 * Finds out what the hosting allows. Shell commands (du, find, df) are only a convenience:
 * every feature has a PHP fallback, so nothing depends on SSH or exec().
 */
class ShellInfo
{
    private static $caps = null;

    public static function capabilities(): array
    {
        if (self::$caps !== null) {
            return self::$caps;
        }
        $caps = ['exec' => false, 'du' => false, 'find' => false, 'df' => false, 'timeout' => false, 'reason' => ''];

        if (InodeSettings::get('shell_mode') === 'off') {
            $caps['reason'] = 'Shell commands are turned off in Inode Manager settings.';
        } elseif (DIRECTORY_SEPARATOR === '\\') {
            $caps['reason'] = 'Windows server: du/find are not available, the PHP scanner is used.';
        } elseif (!self::execAllowed()) {
            $caps['reason'] = 'exec() is disabled by the hosting (disable_functions): the PHP scanner is used.';
        } else {
            $caps['exec'] = true;
            foreach (['du', 'find', 'df', 'timeout'] as $cmd) {
                $caps[$cmd] = self::run('command -v ' . $cmd) !== null;
            }
            if (!$caps['du'] && !$caps['find']) {
                $caps['reason'] = 'du/find were not found on this server: the PHP scanner is used.';
            }
        }

        return self::$caps = $caps;
    }

    public static function execAllowed(): bool
    {
        if (!function_exists('exec')) {
            return false;
        }
        $disabled = array_map('trim', explode(',', (string) ini_get('disable_functions') . ',' . (string) ini_get('suhosin.executor.func.blacklist')));

        return !in_array('exec', $disabled, true);
    }

    /** Output lines of a command, or null when it failed / could not run. */
    public static function run(string $cmd): ?array
    {
        if (!self::execAllowed()) {
            return null;
        }
        $out = [];
        $code = 1;
        @exec($cmd . ' 2>/dev/null', $out, $code);

        return $code === 0 ? $out : null;
    }

    public static function method(): string
    {
        $c = self::capabilities();

        return ($c['exec'] && ($c['du'] || $c['find'])) ? 'shell' : 'php';
    }

    /** Inodes of the filesystem the project lives on (df -i). Often server wide, NOT the hosting quota. */
    public static function filesystemInodes(): ?array
    {
        if (!self::capabilities()['df']) {
            return null;
        }
        $lines = self::run('df -iP ' . escapeshellarg(PathGuard::root()));
        if (!$lines || count($lines) < 2) {
            return null;
        }
        $p = preg_split('/\s+/', trim(end($lines)));
        if (count($p) < 5 || !ctype_digit($p[1]) || !ctype_digit($p[2]) || (int) $p[1] === 0) {
            return null;
        }

        return ['total' => (int) $p[1], 'used' => (int) $p[2], 'free' => (int) $p[3], 'mount' => $p[5] ?? ''];
    }

    /**
     * Quick totals of one folder. Uses find/du when allowed, otherwise a time-boxed PHP walk.
     * @return array{files:int,dirs:int,size:int,method:string,partial:bool}
     */
    public static function quickTotals(string $abs): array
    {
        $c = self::capabilities();
        if ($c['exec'] && $c['find'] && $c['du']) {
            $t = $c['timeout'] ? 'timeout 15 ' : '';
            $q = escapeshellarg($abs);
            $f = self::run($t . 'find ' . $q . ' -type f | wc -l');
            $d = self::run($t . 'find ' . $q . ' -mindepth 1 -type d | wc -l');
            $s = self::run($t . 'du -sk ' . $q);
            if ($f !== null && $d !== null && $s !== null) {
                return [
                    'files' => (int) trim($f[0] ?? 0), 'dirs' => (int) trim($d[0] ?? 0),
                    'size' => (int) preg_split('/\s+/', trim($s[0] ?? '0'))[0] * 1024, 'method' => 'shell (find + du)', 'partial' => false,
                ];
            }
        }

        // PHP fallback, stops after 10 seconds or 300,000 entries.
        $files = $dirs = $size = $seen = 0;
        $partial = false;
        $deadline = microtime(true) + 10;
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
                $st = @lstat($dir . DIRECTORY_SEPARATOR . $e);
                if (!$st) {
                    continue;
                }
                $type = $st['mode'] & 0170000;
                if ($type === 0040000) {
                    $dirs++;
                    $stack[] = $dir . DIRECTORY_SEPARATOR . $e;
                } elseif ($type === 0100000) {
                    $files++;
                    $size += $st['size'];
                }
                if ((++$seen % 2000 === 0 && microtime(true) > $deadline) || $seen > 300000) {
                    $partial = true;
                    break 2;
                }
            }
            closedir($h);
        }

        return ['files' => $files, 'dirs' => $dirs, 'size' => $size, 'method' => 'php', 'partial' => $partial];
    }
}
