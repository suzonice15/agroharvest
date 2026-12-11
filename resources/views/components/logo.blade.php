@props(['light' => false, 'compact' => false])
@if($compact)
    {{-- Header logo: round badge fully inside the bar + wordmark on desktop --}}
    <a href="{{ route('home') }}" class="relative z-10 inline-flex shrink-0 items-center gap-2.5 self-center" aria-label="Agro Harvest — home">
        <img src="{{ asset('images/logo.png') }}" width="360" height="360" alt="Agro Harvest Agricultural Products logo" class="h-12 w-12 rounded-full bg-white shadow-md ring-2 ring-white sm:h-14 sm:w-14 sm:ring-[3px] sm:ring-forest-900/10">
        <span class="block leading-none">
            <span class="block font-display text-[15px] font-extrabold sm:text-lg uppercase tracking-wide text-forest-900">Agro Harvest</span>
            <span class="mt-1 block text-[8.5px] sm:text-[10px] font-semibold uppercase tracking-[0.18em] text-leaf-600">Agricultural Products</span>
        </span>
    </a>
@else
    <a href="{{ route('home') }}" class="relative z-10 inline-flex items-center self-center sm:items-start sm:self-start sm:pt-2" aria-label="Agro Harvest — home">
        <img src="{{ asset('images/logo.png') }}" width="360" height="360" alt="Agro Harvest Agricultural Products logo" class="h-[4.5rem] w-[4.5rem] rounded-full bg-white shadow-md ring-2 ring-white sm:h-36 sm:w-36 sm:shadow-lg sm:ring-4">
    </a>
@endif
