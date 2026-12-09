@props(['light' => false])
<a href="{{ route('home') }}" class="group inline-flex items-center gap-2.5" aria-label="Agro Harvest — home">
    <svg viewBox="0 0 40 40" class="h-9 w-9" aria-hidden="true">
        <circle cx="20" cy="20" r="20" class="fill-leaf-500"/>
        <path d="M20 31V16" stroke="#0a1f14" stroke-width="2.4" stroke-linecap="round" fill="none"/>
        <path d="M20 19c0-4.5-3-7.2-7.5-7.5 0 4.6 3 7.5 7.5 7.5Z" fill="#0a1f14"/>
        <path d="M20 22.5c0-4.5 3-7.2 7.5-7.5 0 4.6-3 7.5-7.5 7.5Z" fill="#0a1f14"/>
    </svg>
    <span class="font-display text-xl leading-none tracking-tight {{ $light ? 'text-white' : 'text-forest-900' }}">
        Agro <span class="font-semibold">Harvest</span>
    </span>
</a>
