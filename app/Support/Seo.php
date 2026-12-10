<?php

namespace App\Support;

/** Builds schema.org JSON-LD data so Google can show rich results. */
class Seo
{
    public static function organization(): array
    {
        $c = config('agroharvest.contact');
        $same = collect(config('agroharvest.social'))->filter(fn ($u) => str_starts_with((string) $u, 'http'))->values()->all();

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => config('agroharvest.name'),
            'url' => url('/'),
            'logo' => asset('images/logo.png'),
            'description' => config('agroharvest.description'),
            'email' => $c['email'] ?? null,
            'telephone' => $c['phone'] ?? null,
            'address' => ! empty($c['address']) ? ['@type' => 'PostalAddress', 'streetAddress' => $c['address']] : null,
            'sameAs' => $same ?: null,
        ]);
    }

    public static function website(): array
    {
        return ['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => config('agroharvest.name'), 'url' => url('/')];
    }

    /** @param array<string,string> $trail label => url */
    public static function breadcrumbs(array $trail): array
    {
        $i = 0;

        return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => collect($trail)->map(fn ($url, $label) => [
            '@type' => 'ListItem', 'position' => ++$i, 'name' => $label, 'item' => $url,
        ])->values()->all()];
    }

    public static function article($item, string $type = 'Article'): array
    {
        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => $type,
            'headline' => $item->title,
            'description' => $item->excerpt,
            'image' => [Img::url($item->image)],
            'datePublished' => $item->published_at?->toIso8601String(),
            'dateModified' => ($item->updated_at ?? $item->published_at)?->toIso8601String(),
            'author' => ['@type' => 'Person', 'name' => $item->author ?? config('agroharvest.name')],
            'publisher' => ['@type' => 'Organization', 'name' => config('agroharvest.name'), 'logo' => ['@type' => 'ImageObject', 'url' => asset('images/logo.png')]],
            'mainEntityOfPage' => url()->current(),
        ]);
    }

    public static function product($p): array
    {
        return [
            '@context' => 'https://schema.org', '@type' => 'Product',
            'name' => $p->name, 'description' => $p->summary, 'image' => [Img::url($p->image)],
            'category' => $p->categoryLabel(), 'brand' => ['@type' => 'Brand', 'name' => config('agroharvest.name')],
        ];
    }
}
