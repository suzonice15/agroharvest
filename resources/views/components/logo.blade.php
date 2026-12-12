@props(['light' => false, 'compact' => false])
@php $src = \App\Support\Img::brand('logo'); @endphp
@if($compact)
    {{-- Header logo: the picture only, fully inside the bar --}}
    <a href="{{ route('home') }}" class="relative z-10 inline-flex shrink-0 items-center self-center" aria-label="Agro Harvest — home">
        <img src="{{ $src }}" alt="Agro Harvest Agricultural Products logo" class="h-[3.25rem] w-auto sm:h-[4.25rem]">
    </a>
@else
    <a href="{{ route('home') }}" class="relative z-10 inline-flex items-center self-center" aria-label="Agro Harvest — home">
        <img src="{{ $src }}" alt="Agro Harvest Agricultural Products logo" class="h-20 w-auto sm:h-24">
    </a>
@endif
