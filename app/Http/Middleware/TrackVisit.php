<?php

namespace App\Http\Middleware;

use App\Models\Visit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Privacy-friendly page-view logging for the admin "Visitors" report (no cookies, IP is truncated). */
class TrackVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            $ua = (string) $request->userAgent();
            if ($request->isMethod('GET') && $response->getStatusCode() === 200 && ! $request->ajax()
                && ! $request->is('admin', 'admin/*', 'login', 'build/*', 'storage/*', 'uploads/*', 'sitemap.xml', 'robots.txt', 'migrate', 'seed', 'clear')
                && ! $request->user()
                && $ua !== '' && ! preg_match('/bot|crawl|spider|slurp|preview|curl|wget|headless|monitor|lighthouse|python|java\//i', $ua)) {
                [$device, $browser, $os] = Visit::parseAgent($ua);
                $ip = (string) $request->ip();
                $host = parse_url((string) $request->headers->get('referer'), PHP_URL_HOST);

                Visit::create([
                    // one id per person per day, not reversible, no cookie needed
                    'visitor' => sha1($ip.'|'.$ua.'|'.date('Y-m-d').'|'.config('app.key')),
                    'path' => '/'.ltrim($request->path(), '/'),
                    'referrer' => $host && $host !== $request->getHost() ? substr($host, 0, 120) : null,
                    'device' => $device, 'browser' => $browser, 'os' => $os,
                    'ip' => preg_replace('/(\d+\.\d+\.\d+)\.\d+$/', '$1.0', $ip),
                    'created_at' => now(),
                ]);
            }
        } catch (\Throwable) {
            // tracking must never break a page
        }

        return $response;
    }
}
