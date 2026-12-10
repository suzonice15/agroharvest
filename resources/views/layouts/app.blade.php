@php
    $site = config('agroharvest.name');
    $pageTitle = trim($__env->yieldContent('title'));
    $fullTitle = $pageTitle ? "{$pageTitle} | {$site}" : "{$site} — ".config('agroharvest.tagline');
    $desc = trim($__env->yieldContent('description')) ?: config('agroharvest.description');
    $ogImage = asset('images/agro/'.(trim($__env->yieldContent('og_image')) ?: 'sunset-wheat').'.jpg');
@endphp
<!DOCTYPE html>
<html lang="en" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $desc }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ $site }}">
    <meta property="og:type" content="{{ trim($__env->yieldContent('og_type')) ?: 'website' }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $desc }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#0f2e1d">
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <script>document.documentElement.classList.remove('no-js')</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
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
