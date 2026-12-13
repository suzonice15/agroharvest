@props(['light' => false, 'compact' => false])
@php $src = \App\Support\Img::brand('logo'); @endphp
@if($compact)
    {{-- Header logo: centred on the menu bar (equal overhang top and bottom). Once the bar sticks to the
         top edge there is no room above it, so the bar grows a little and the logo fits inside, still centred --}}
    <a href="{{ route('home') }}" class="relative z-10 inline-flex shrink-0 items-center self-center" aria-label="Agro Harvest — home">
        <img src="{{ $src }}" alt="Agro Harvest Agricultural Products logo" class="h-[4.5rem] w-auto drop-shadow-md group-data-[stuck]/h:h-12 sm:h-24 sm:group-data-[stuck]/h:h-14">
    </a>
@else
    <a href="{{ route('home') }}" class="relative z-10 inline-flex items-center self-center" aria-label="Agro Harvest — home">
        <img src="{{ $src }}" alt="Agro Harvest Agricultural Products logo" class="h-20 w-auto sm:h-24">
    </a>
@endif
