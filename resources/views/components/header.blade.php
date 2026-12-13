@props(['transparent' => false])
@php
    $nav = [
        ['label' => 'Who We Are', 'route' => 'about', 'match' => 'about', 'children' => [
            'About Agro Harvest' => route('about'),
            'Mission & Vision' => route('about').'#mission',
            'Our Values' => route('about').'#values',
            'Leadership' => route('about').'#leadership',
            'Our Impact' => route('about').'#impact',
        ]],
        ['label' => 'Agro Commodity', 'route' => 'stories.index', 'match' => 'stories.*', 'children' => collect(config('agroharvest.story_categories'))
            ->mapWithKeys(fn ($l, $k) => [$l => route('stories.index', ['category' => $k])])
            // ->prepend(route('stories.index'), 'All')
            ->all()],
        ['label' => 'Seed', 'route' => 'products.index', 'match' => 'products.*', 'children' => collect(config('agroharvest.product_categories'))
            ->mapWithKeys(fn ($l, $k) => [$l => route('products.index', ['category' => $k])])->prepend(route('products.index'), 'All Products')->all()],
        // ['label' => 'Sustainability', 'route' => 'sustainability', 'match' => 'sustainability', 'children' => [
        //     'Our Approach' => route('sustainability'),
        //     'Soil & Water' => route('sustainability').'#pillars',
        //     'Goals & Impact' => route('sustainability').'#goals',
        // ]],
        ['label' => 'News and Education', 'route' => 'news.index', 'match' => 'news.*', 'children' => collect(config('agroharvest.news_categories'))
            ->mapWithKeys(fn ($l, $k) => [$l => route('news.index', ['category' => $k])])->prepend(route('news.index'), 'Latest News')->all()],
        ['label' => 'Contact Us', 'route' => 'contact', 'match' => 'contact', 'children' => []],
    ];
    // Solid menu bar: pictures start below it, never underneath
    // Floats over the top picture; Seedway-style: light grey translucent bar, charcoal text, logo overhanging the bar
    $base = 'text-[#4f4a4c] shadow-sm';
    $wa = trim((string) (config('agroharvest.contact.whatsapp') ?: config('agroharvest.contact.phone')));
    $waDigits = preg_replace('/\D+/', '', $wa);
@endphp
<header id="site-header" class="absolute inset-x-0 top-[25px] z-50 data-[stuck]:fixed data-[stuck]:top-0 {{ $base }} group/h" style="background-color:#EBECED !important;">
    <div class="container-x flex h-10 items-center justify-between gap-6 sm:h-12 group-data-[stuck]/h:h-12 sm:group-data-[stuck]/h:h-14">
        <x-logo compact />

        <nav class="hidden xl:block" aria-label="Main">
            <ul class="flex items-center gap-1">
                @foreach($nav as $item)
                    @php $active = request()->routeIs($item['match']); @endphp
                    <li class="relative" @if($item['children']) data-dropdown @endif>
                        <div class="flex items-center">
                            <a href="{{ route($item['route']) }}" @if($active) aria-current="page" @endif
                               class="relative whitespace-nowrap px-2.5 py-2 text-[13px] font-medium uppercase tracking-wider transition hover:text-leaf-600 after:absolute after:inset-x-2.5 after:bottom-1 after:h-px after:origin-left after:scale-x-0 after:bg-current after:transition-transform hover:after:scale-x-100 {{ $active ? 'after:scale-x-100' : '' }}">{{ $item['label'] }}</a>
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
            @if($waDigits)
                <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener" aria-label="Chat on WhatsApp {{ $wa }}" class="flex items-center gap-2.5 rounded-full py-1 pl-1 pr-1 text-forest-900 transition hover:bg-black/5 md:pr-4">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-[#25D366] text-white shadow-sm">
                        <svg viewBox="0 0 24 24" class="h-5 w-5 fill-current" aria-hidden="true"><path d="M17.5 14.4c-.3-.1-1.7-.8-2-.9-.3-.1-.5-.1-.7.1-.2.3-.8.9-.9 1.1-.2.2-.3.2-.6.1-.3-.1-1.200-.4-2.300-1.400-.9-.8-1.400-1.700-1.600-2-.2-.3 0-.5.100-.6l.4-.5c.1-.2.2-.3.3-.5.1-.2 0-.4 0-.5-.1-.1-.7-1.600-.9-2.200-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.100-.8.400-.3.300-1 1-1 2.500s1.100 2.900 1.200 3.100c.1.200 2.100 3.200 5.100 4.500.7.3 1.300.5 1.700.6.7.2 1.400.2 1.900.1.600-.1 1.700-.7 2-1.400.2-.7.2-1.300.2-1.400-.1-.1-.3-.2-.6-.3ZM12 2a10 10 0 0 0-8.600 15l-1.400 5 5.200-1.400A10 10 0 1 0 12 2Zm0 18.300c-1.500 0-2.900-.4-4.200-1.200l-.3-.2-3 .8.8-2.900-.2-.3A8.300 8.300 0 1 1 12 20.300Z"/></svg>
                    </span>
                    <span class="hidden leading-tight md:block"><span class="block text-[10px] font-semibold uppercase tracking-[0.14em] text-forest-900/60">WhatsApp</span><span class="block text-sm font-semibold">{{ $wa }}</span></span>
                </a>
            @endif
            <a href="{{ route('products.index') }}" class="btn btn-primary hidden !px-5 !py-2.5 text-[13px] 2xl:inline-flex">Explore Our Solutions</a>
            <button id="menu-btn" type="button" aria-expanded="false" aria-controls="mobile-menu" aria-label="Toggle menu" class="grid h-10 w-10 cursor-pointer place-items-center rounded-full border border-current/30 xl:hidden">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="hidden max-h-[calc(100dvh-70px)] sm:max-h-[calc(100dvh-82px)] overflow-y-auto border-t border-forest-900/10 bg-white text-forest-900 xl:hidden">
        <ul class="container-x divide-y divide-forest-900/10 py-2">
            @foreach($nav as $item)
                @php $active = request()->routeIs($item['match']); @endphp
                <li>
                    @if($item['children'])
                        <button type="button" data-accordion-btn aria-expanded="false" class="group flex min-h-14 w-full cursor-pointer items-center justify-between py-3 text-left text-[16px] font-normal {{ $active ? 'text-leaf-600' : 'text-forest-900' }}">
                            {{ $item['label'] }}
                            <svg class="h-4 w-4 text-forest-900/60 transition-transform duration-200 group-aria-expanded:rotate-180" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="m2 4.5 4 4 4-4"/></svg>
                        </button>
                        <ul class="mb-3 hidden space-y-0.5 border-l-2 border-leaf-500/50 pl-4">
                            @foreach($item['children'] as $label => $url)
                                <li><a href="{{ $url }}" class="block rounded-md py-2.5 text-[15px] text-forest-900/80 transition hover:text-leaf-600">{{ $label }}</a></li>
                            @endforeach
                        </ul>
                    @else
                        <a href="{{ route($item['route']) }}" class="flex min-h-14 items-center py-3 text-[16px] font-normal {{ $active ? 'text-leaf-600' : 'text-forest-900' }}">{{ $item['label'] }}</a>
                    @endif
                </li>
            @endforeach
        </ul>
        <div class="container-x space-y-3 pb-6 pt-3">
            <a href="{{ route('products.index') }}" class="btn btn-primary w-full !py-3.5 text-[15px]">Explore Our Solutions</a>
            @if($waDigits)
                <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener" class="flex items-center justify-center gap-2.5 rounded-full border border-forest-900/25 py-3 text-[15px] font-semibold text-forest-900">
                    <svg viewBox="0 0 24 24" class="h-5 w-5 fill-[#25D366]" aria-hidden="true"><path d="M17.5 14.4c-.3-.1-1.7-.8-2-.9-.3-.1-.5-.1-.7.1-.2.3-.8.9-.9 1.1-.2.2-.3.2-.6.1-.3-.1-1.200-.4-2.300-1.400-.9-.8-1.400-1.700-1.600-2-.2-.3 0-.5.100-.6l.4-.5c.1-.2.2-.3.3-.5.1-.2 0-.4 0-.5-.1-.1-.7-1.600-.9-2.200-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.100-.8.400-.3.300-1 1-1 2.500s1.100 2.900 1.200 3.100c.1.200 2.100 3.200 5.100 4.500.7.3 1.300.5 1.700.6.7.2 1.400.2 1.900.1.600-.1 1.700-.7 2-1.400.2-.7.2-1.300.2-1.400-.1-.1-.3-.2-.6-.3ZM12 2a10 10 0 0 0-8.600 15l-1.400 5 5.200-1.400A10 10 0 1 0 12 2Zm0 18.300c-1.500 0-2.900-.4-4.200-1.200l-.3-.2-3 .8.8-2.900-.2-.3A8.300 8.300 0 1 1 12 20.300Z"/></svg>
                    WhatsApp {{ $wa }}
                </a>
            @endif
        </div>
    </div>
</header>
