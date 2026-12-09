@props(['transparent' => false])
@php
    $nav = [
        ['label' => 'About Agro Harvest', 'route' => 'about', 'match' => 'about', 'children' => [
            'Who We Are' => route('about'),
            'Mission & Vision' => route('about').'#mission',
            'Our Values' => route('about').'#values',
            'Leadership' => route('about').'#leadership',
            'Our Impact' => route('about').'#impact',
        ]],
        ['label' => 'Our Stories', 'route' => 'stories.index', 'match' => 'stories.*', 'children' => collect(config('agroharvest.story_categories'))
            ->mapWithKeys(fn ($l, $k) => [$l => route('stories.index', ['category' => $k])])->prepend(route('stories.index'), 'All Stories')->all()],
        ['label' => 'Products and Services', 'route' => 'products.index', 'match' => 'products.*', 'children' => collect(config('agroharvest.product_categories'))
            ->mapWithKeys(fn ($l, $k) => [$l => route('products.index', ['category' => $k])])->prepend(route('products.index'), 'All Products')->all()],
        ['label' => 'Sustainability', 'route' => 'sustainability', 'match' => 'sustainability', 'children' => [
            'Our Approach' => route('sustainability'),
            'Soil & Water' => route('sustainability').'#pillars',
            'Goals & Impact' => route('sustainability').'#goals',
        ]],
        ['label' => 'Newsroom', 'route' => 'news.index', 'match' => 'news.*', 'children' => collect(config('agroharvest.news_categories'))
            ->mapWithKeys(fn ($l, $k) => [$l => route('news.index', ['category' => $k])])->prepend(route('news.index'), 'Latest News')->all()],
        ['label' => 'Careers', 'route' => 'careers.index', 'match' => 'careers.*', 'children' => [
            'Why Work With Us' => route('careers.index').'#why',
            'Open Positions' => route('careers.index').'#openings',
        ]],
        ['label' => 'Contact', 'route' => 'contact', 'match' => 'contact', 'children' => []],
    ];
    // Header sits on top of a dark hero until scrolled
    $base = $transparent
        ? 'text-white data-[scrolled]:bg-white/95 data-[scrolled]:text-forest-900 data-[scrolled]:shadow-sm data-[scrolled]:backdrop-blur'
        : 'bg-white/95 text-forest-900 shadow-sm backdrop-blur';
@endphp
<header id="site-header" class="fixed inset-x-0 top-0 z-50 transition-colors duration-300 {{ $base }} group/h">
    <div class="container-x flex h-20 items-center justify-between gap-6">
        <div class="hidden group-data-[scrolled]/h:block {{ $transparent ? '' : '!block' }}"><x-logo /></div>
        @if($transparent)<div class="group-data-[scrolled]/h:hidden"><x-logo light /></div>@endif

        <nav class="hidden xl:block" aria-label="Main">
            <ul class="flex items-center gap-1">
                @foreach($nav as $item)
                    @php $active = request()->routeIs($item['match']); @endphp
                    <li class="relative" @if($item['children']) data-dropdown @endif>
                        <div class="flex items-center">
                            <a href="{{ route($item['route']) }}" @if($active) aria-current="page" @endif
                               class="relative whitespace-nowrap px-2.5 py-2 text-[13px] font-medium after:absolute after:inset-x-2.5 after:bottom-1 after:h-px after:origin-left after:scale-x-0 after:bg-current after:transition-transform hover:after:scale-x-100 {{ $active ? 'after:scale-x-100' : '' }}">{{ $item['label'] }}</a>
                            @if($item['children'])
                                <button type="button" data-dropdown-btn aria-expanded="false" aria-label="Open {{ $item['label'] }} menu" class="-ml-2 cursor-pointer p-1">
                                    <svg class="h-3 w-3" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.6"><path d="m2 4.5 4 4 4-4"/></svg>
                                </button>
                            @endif
                        </div>
                        @if($item['children'])
                            <div data-dropdown-panel class="invisible absolute left-0 top-full z-10 w-64 pt-3 opacity-0 transition duration-200">
                                <ul class="rounded-xl border border-sand-200 bg-white p-2 text-forest-900 shadow-lg">
                                    @foreach($item['children'] as $label => $url)
                                        <li><a href="{{ $url }}" class="block rounded-lg px-4 py-2.5 text-sm transition hover:bg-leaf-100 hover:text-forest-700">{{ $label }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="flex items-center gap-3">
            <a href="{{ route('products.index') }}" class="btn btn-primary hidden !px-5 !py-2.5 text-[13px] sm:inline-flex xl:hidden 2xl:inline-flex">Explore Our Solutions</a>
            <button id="menu-btn" type="button" aria-expanded="false" aria-controls="mobile-menu" aria-label="Toggle menu" class="grid h-11 w-11 cursor-pointer place-items-center rounded-full border border-current/30 xl:hidden">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="hidden max-h-[calc(100dvh-5rem)] overflow-y-auto bg-forest-950 text-white xl:hidden">
        <ul class="container-x divide-y divide-white/10 py-4">
            @foreach($nav as $item)
                <li>
                    @if($item['children'])
                        <button type="button" data-accordion-btn aria-expanded="false" class="flex w-full cursor-pointer items-center justify-between py-4 text-left font-display text-2xl">
                            {{ $item['label'] }}
                            <svg class="h-4 w-4" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.6"><path d="m2 4.5 4 4 4-4"/></svg>
                        </button>
                        <ul class="hidden space-y-1 pb-4 pl-2 text-white/75">
                            @foreach($item['children'] as $label => $url)
                                <li><a href="{{ $url }}" class="block py-1.5 text-sm">{{ $label }}</a></li>
                            @endforeach
                        </ul>
                    @else
                        <a href="{{ route($item['route']) }}" class="block py-4 font-display text-2xl">{{ $item['label'] }}</a>
                    @endif
                </li>
            @endforeach
            <li class="pt-5"><a href="{{ route('products.index') }}" class="btn btn-primary w-full">Explore Our Solutions</a></li>
        </ul>
    </div>
</header>
