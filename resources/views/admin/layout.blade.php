<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Agro Harvest Admin</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-mist-50 text-ink">
@php
    $me = auth()->user();
    $groups = config('admin.groups');
    $res = config('admin.resources');
    $current = request()->route('resource');
    $unread = $me->allows('messages') ? \App\Models\ContactMessage::unread()->count() : 0;
    $link = fn ($active) => 'group flex items-center gap-3 rounded-lg border-l-[3px] px-3 py-2 text-sm transition '.($active
        ? 'border-gold-400 bg-white/10 font-semibold text-white'
        : 'border-transparent text-white/70 hover:bg-white/5 hover:text-white');
    $ico = fn ($active) => 'h-[18px] w-[18px] shrink-0 '.($active ? 'text-gold-400' : 'text-white/45 group-hover:text-gold-300');
    $initial = strtoupper(mb_substr($me->name ?: $me->email, 0, 1));
@endphp
<div id="admin-backdrop" class="fixed inset-0 z-30 hidden bg-forest-950/50 backdrop-blur-[2px] lg:hidden"></div>
<div class="flex min-h-screen">
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-40 flex w-72 max-w-[85vw] -translate-x-full flex-col overflow-y-auto bg-gradient-to-b from-forest-950 via-forest-900 to-forest-800 p-4 transition-transform duration-300 lg:sticky lg:top-0 lg:h-screen lg:w-64 lg:translate-x-0">
        <a href="{{ route('admin.dashboard') }}" class="mb-6 flex items-center gap-3 rounded-xl bg-white/5 p-3">
            <img src="{{ asset('images/logo.png') }}" alt="" class="h-11 w-11 rounded-full bg-white p-0.5">
            <span class="font-display text-base font-bold leading-tight text-white">Agro Harvest<span class="block text-[11px] font-semibold uppercase tracking-[0.16em] text-gold-400">Admin panel</span></span>
        </a>
        <nav class="flex-1 space-y-5 pb-4" aria-label="Admin">
            <a href="{{ route('admin.dashboard') }}" class="{{ $link(request()->routeIs('admin.dashboard')) }}"><x-admin.icon name="dashboard" class="{{ $ico(request()->routeIs('admin.dashboard')) }}" />Dashboard</a>
            @foreach($groups as $title => $keys)
                @php $visible = array_filter($keys, fn ($k) => $me->allows($k)); @endphp
                @if($visible)
                    <div>
                        <p class="mb-1.5 px-3 text-[10.5px] font-bold uppercase tracking-[0.2em] text-gold-400/80">{{ $title }}</p>
                        @foreach($visible as $k)
                            @php $on = $current === $k; @endphp
                            <a href="{{ route('admin.resource.index', $k) }}" class="{{ $link($on) }}">
                                <x-admin.icon :name="$res[$k]['icon']" class="{{ $ico($on) }}" />{{ $res[$k]['label'] }}
                                @if($k === 'messages' && $unread)<span class="ml-auto rounded-full bg-rose-500 px-2 text-xs font-semibold text-white">{{ $unread }}</span>@endif
                            </a>
                        @endforeach
                    </div>
                @endif
            @endforeach
            <div>
                <p class="mb-1.5 px-3 text-[10.5px] font-bold uppercase tracking-[0.2em] text-gold-400/80">Site</p>
                @if($me->allows('content'))<a href="{{ route('admin.content') }}" class="{{ $link(request()->routeIs('admin.content*')) }}"><x-admin.icon name="edit" class="{{ $ico(request()->routeIs('admin.content*')) }}" />Page content</a>@endif
                @if($me->allows('visitors'))<a href="{{ route('admin.visitors') }}" class="{{ $link(request()->routeIs('admin.visitors')) }}"><x-admin.icon name="eye" class="{{ $ico(request()->routeIs('admin.visitors')) }}" />Visitors</a>@endif
                @if($me->allows('settings'))<a href="{{ route('admin.settings') }}" class="{{ $link(request()->routeIs('admin.settings')) }}"><x-admin.icon name="settings" class="{{ $ico(request()->routeIs('admin.settings')) }}" />Site settings</a>@endif
                <a href="{{ route('admin.guide') }}" class="{{ $link(request()->routeIs('admin.guide')) }}"><x-admin.icon name="help" class="{{ $ico(request()->routeIs('admin.guide')) }}" />User guide</a>
                <a href="{{ route('admin.account') }}" class="{{ $link(request()->routeIs('admin.account')) }}"><x-admin.icon name="user" class="{{ $ico(request()->routeIs('admin.account')) }}" />My account</a>
            </div>
            @if($me->allows('inode'))
                @php $inodeLinks = ['dashboard' => ['Inode Dashboard', 'chart'], 'analysis' => ['Folder Analysis', 'target'], 'explorer' => ['File Explorer', 'file'], 'large' => ['Large Inode Directories', 'box'], 'cleanup' => ['Cleanup Recommendations', 'trash'], 'unused' => ['Unused Images', 'image'], 'history' => ['Scan History', 'book'], 'settings' => ['Settings', 'settings']]; @endphp
                <div>
                    <p class="mb-1.5 px-3 text-[10.5px] font-bold uppercase tracking-[0.2em] text-gold-400/80">Inode Manager</p>
                    @foreach($inodeLinks as $r => [$label, $icon])
                        @php $on = request()->routeIs('admin.inode.'.$r.'*'); @endphp
                        <a href="{{ route('admin.inode.'.$r) }}" class="{{ $link($on) }}"><x-admin.icon :name="$icon" class="{{ $ico($on) }}" />{{ $label }}</a>
                    @endforeach
                </div>
            @endif
        </nav>
    </aside>

    <div class="min-w-0 flex-1">
        <header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-mist-200 bg-white/90 px-4 backdrop-blur sm:px-8">
            <button type="button" data-sidebar-toggle class="grid h-10 w-10 shrink-0 place-items-center rounded-lg border border-mist-200 text-forest-900 hover:bg-mist-100 lg:hidden" aria-label="Open menu"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
            <h1 class="min-w-0 truncate font-display text-base font-bold text-forest-900 sm:text-lg">@yield('title', 'Dashboard')</h1>
            <div class="ml-auto flex items-center gap-1.5 text-sm sm:gap-2">
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-2 text-forest-800 hover:bg-leaf-100" title="Open the public website"><x-admin.icon name="external" class="h-4 w-4" /><span class="hidden sm:inline">View site</span></a>
                <a href="{{ route('admin.account') }}" class="flex items-center gap-2 rounded-lg px-1.5 py-1 hover:bg-mist-100">
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-forest-900 text-sm font-bold text-gold-400">{{ $initial }}</span>
                    <span class="hidden leading-tight md:block"><span class="block text-sm font-semibold text-forest-900">{{ $me->name }}</span><span class="block text-xs text-ink/50">{{ $me->role?->name ?? 'No role' }}</span></span>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-mist-200 px-2.5 py-2 text-forest-900 hover:bg-mist-100" title="Log out"><x-admin.icon name="logout" class="h-4 w-4" /><span class="hidden sm:inline">Log out</span></button></form>
            </div>
        </header>
        <main class="mx-auto w-full max-w-[1400px] p-4 sm:p-8">
            @if($errors->any() && ! isset($hideErrorSummary))<div role="alert" class="mb-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"><x-admin.icon name="alert" class="mt-0.5 h-4 w-4 shrink-0" />Please fix the highlighted problems below.</div>@endif
            @yield('content')
        </main>
    </div>
</div>
@if(session('status'))<div data-toast role="status" class="bg-forest-900 text-white"><x-admin.icon name="check" class="mt-0.5 h-5 w-5 shrink-0 text-gold-400" /><span>{{ session('status') }}</span><button type="button" class="ml-2 cursor-pointer text-white/60 hover:text-white" aria-label="Dismiss">✕</button></div>@endif
@if(session('error'))<div data-toast role="alert" class="bg-red-600 text-white"><x-admin.icon name="alert" class="mt-0.5 h-5 w-5 shrink-0" /><span>{{ session('error') }}</span><button type="button" class="ml-2 cursor-pointer text-white/70 hover:text-white" aria-label="Dismiss">✕</button></div>@endif
@stack('scripts')
</body>
</html>
