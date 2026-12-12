@php
    $site = config('agroharvest.name');
    $pageTitle = trim($__env->yieldContent('title'));
    $fullTitle = $pageTitle ? "{$pageTitle} | {$site}" : "{$site} — ".config('agroharvest.tagline');
    $desc = trim($__env->yieldContent('description')) ?: config('agroharvest.description');
    $ogImage = \App\Support\Img::url(trim($__env->yieldContent('og_image')) ?: 'sunset-wheat');
    $gaId = preg_match('/^(G|UA|GT)-[A-Z0-9-]+$/', (string) config('agroharvest.seo.analytics_id')) ? config('agroharvest.seo.analytics_id') : null;
    $verify = preg_replace('/[^A-Za-z0-9_-]/', '', (string) config('agroharvest.seo.verification'));
@endphp
<!DOCTYPE html>
<html lang="en" class="no-js" prefix="og: https://ogp.me/ns#">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit($desc, 200) }}">
    <meta name="robots" content="{{ trim($__env->yieldContent('robots')) ?: 'index, follow, max-image-preview:large' }}">
    @if($verify)<meta name="google-site-verification" content="{{ $verify }}">@endif
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:locale" content="en_US">
    <meta property="og:site_name" content="{{ $site }}">
    <meta property="og:type" content="{{ trim($__env->yieldContent('og_type')) ?: 'website' }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $desc }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:alt" content="{{ $pageTitle ?: $site }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $fullTitle }}">
    <meta name="twitter:description" content="{{ \Illuminate\Support\Str::limit($desc, 200) }}">
    <meta name="twitter:image" content="{{ $ogImage }}">
    @yield('og_extra')
    <meta name="theme-color" content="#0f2e1d">
    <link rel="icon" href="{{ \App\Support\Img::brand('favicon') }}">
    <link rel="apple-touch-icon" href="{{ \App\Support\Img::brand('favicon') }}">
    <link rel="sitemap" type="application/xml" href="{{ url('/sitemap.xml') }}">
    <x-seo.jsonld :data="\App\Support\Seo::organization()" />
    <x-seo.jsonld :data="\App\Support\Seo::website()" />
    @stack('schema')
    <script>document.documentElement.classList.remove('no-js')</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
    @if($gaId)<script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script><script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','{{ $gaId }}')</script>@endif
</head>
<body>
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded focus:bg-white focus:px-4 focus:py-2">Skip to content</a>
    <x-header :transparent="trim($__env->yieldContent('hero')) === 'dark'" />
    <main id="main">
        @yield('content')
    </main>
    <x-footer />
</body>
</html>
