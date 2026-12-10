<?php

namespace App\Http\Controllers;

use App\Models\JobOpening;
use App\Models\NewsArticle;
use App\Models\Product;
use App\Models\Story;
use App\Support\Site;

class SeoController extends Controller
{
    public function robots()
    {
        $lines = ['User-agent: *', 'Disallow: /admin', 'Disallow: /login', 'Disallow: /migrate', 'Disallow: /seed', 'Disallow: /clear', 'Disallow: /careers/*/apply', 'Allow: /', '', 'Sitemap: '.url('/sitemap.xml')];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap()
    {
        $xml = Site::remember('sitemap', function () {
            $urls = [];
            $add = function (string $loc, $mod = null, string $freq = 'monthly', string $prio = '0.6') use (&$urls) {
                $urls[] = compact('loc', 'mod', 'freq', 'prio');
            };

            foreach ([['home', 'weekly', '1.0'], ['about', 'monthly', '0.8'], ['stories.index', 'weekly', '0.8'], ['products.index', 'weekly', '0.9'],
                ['sustainability', 'monthly', '0.7'], ['news.index', 'weekly', '0.8'], ['careers.index', 'weekly', '0.7'], ['contact', 'yearly', '0.6'],
                ['privacy', 'yearly', '0.2'], ['terms', 'yearly', '0.2']] as [$route, $freq, $prio]) {
                $add(route($route), null, $freq, $prio);
            }
            Story::select('slug', 'updated_at')->latest('published_at')->each(fn ($m) => $add(route('stories.show', $m->slug), $m->updated_at, 'monthly', '0.7'));
            NewsArticle::select('slug', 'updated_at')->latest('published_at')->each(fn ($m) => $add(route('news.show', $m->slug), $m->updated_at, 'monthly', '0.6'));
            Product::select('slug', 'updated_at')->orderBy('sort')->each(fn ($m) => $add(route('products.show', $m->slug), $m->updated_at, 'monthly', '0.8'));
            JobOpening::select('slug', 'updated_at')->where('is_open', true)->each(fn ($m) => $add(route('careers.show', $m->slug), $m->updated_at, 'weekly', '0.6'));

            $out = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
            foreach ($urls as $u) {
                $out .= '  <url><loc>'.e($u['loc']).'</loc>'.($u['mod'] ? '<lastmod>'.$u['mod']->toAtomString().'</lastmod>' : '')
                    .'<changefreq>'.$u['freq'].'</changefreq><priority>'.$u['prio'].'</priority></url>'."\n";
            }

            return $out.'</urlset>'."\n";
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
