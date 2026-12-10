<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

/** Cache for public page data. Any content change bumps the version, so pages are never stale. */
class Site
{
    public static function version(): string
    {
        return (string) Cache::rememberForever('content_version', fn () => (string) microtime(true));
    }

    public static function bust(): void
    {
        Cache::forever('content_version', (string) microtime(true));
    }

    public static function remember(string $key, \Closure $fn): mixed
    {
        return Cache::remember('pub2.'.self::version().'.'.$key, 86400, $fn);
    }
}
