<?php

namespace App\Services\Inode;

use App\Models\Setting;
use Carbon\Carbon;

/** Inode Manager settings, stored in the existing "settings" table with an "inode_" prefix. */
class InodeSettings
{
    public const DEFAULTS = [
        'quota_limit'        => 0,        // hosting inode limit from cPanel (0 = not entered)
        'warn_percent'       => 80,
        'large_threshold'    => 1000,     // entries directly inside one folder
        'log_days'           => 14,
        'temp_days'          => 1,
        'backup_days'        => 30,
        'keep_scans'         => 10,       // scans whose folder details are kept
        'schedule_enabled'   => 0,
        'schedule_frequency' => 'daily',  // hourly | daily | weekly
        'schedule_time'      => '03:00',  // Asia/Dhaka
        'shell_mode'         => 'auto',   // auto | off
        'excluded'           => '',       // one relative folder per line
    ];

    public static function get(string $key)
    {
        $v = Setting::where('key', 'inode_' . $key)->value('value');

        return ($v === null || $v === '') ? (self::DEFAULTS[$key] ?? null) : $v;
    }

    public static function int(string $key): int
    {
        return (int) self::get($key);
    }

    public static function all(): array
    {
        $out = [];
        foreach (array_keys(self::DEFAULTS) as $k) {
            $out[$k] = self::get($k);
        }

        return $out;
    }

    public static function set(string $key, $value): void
    {
        Setting::updateOrCreate(['key' => 'inode_' . $key], ['value' => (string) $value]);
    }

    /** @return string[] clean relative folders to skip while scanning */
    public static function excludedList(): array
    {
        $out = [];
        foreach (preg_split('/\r\n|\r|\n/', (string) self::get('excluded')) as $line) {
            $c = PathGuard::clean($line);
            if ($c !== null && $c !== '') {
                $out[] = $c;
            }
        }

        return $out;
    }

    /** A stored UTC time shown in Dhaka time. */
    public static function local($value, string $format = 'd M Y, h:i A'): string
    {
        if (!$value) {
            return '-';
        }

        return Carbon::parse($value, 'UTC')->setTimezone('Asia/Dhaka')->format($format);
    }

    public static function bytes($n): string
    {
        $n = (float) $n;
        foreach (['B', 'KB', 'MB', 'GB', 'TB'] as $u) {
            if ($n < 1024 || $u === 'TB') {
                return ($u === 'B' ? (int) $n : number_format($n, 2)) . ' ' . $u;
            }
            $n /= 1024;
        }
    }
}
