@props(['eyebrow' => null, 'title', 'text' => null, 'image' => 'green-fields-dusk', 'alt' => '', 'wave' => false, 'images' => []])
@php $slides = collect($images)->filter()->values(); @endphp
<section class="relative isolate flex overflow-hidden bg-forest-950 text-white {{ $wave ? 'min-h-[42vh] items-center text-center' : ($slides->count() > 1 ? 'min-h-[56vh] lg:min-h-[min(56.25vw,88vh)] items-end' : 'min-h-[56vh] items-end') }}" aria-labelledby="page-title">
    @if($slides->count() > 1)
        <div class="absolute inset-0 -z-20" data-hero-carousel data-interval="2000" aria-hidden="true">
            @foreach($slides as $i => $slide)
                <x-img :name="$slide" alt="" :eager="$i === 0" sizes="100vw" class="absolute inset-0 h-full w-full object-cover transition-opacity duration-700 {{ $i === 0 ? 'opacity-100' : 'opacity-0' }}" data-slide />
            @endforeach
        </div>
    @else
        <x-img :name="$slides->first() ?? $image" :alt="$alt" eager sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover" />
    @endif
    <div class="absolute inset-0 -z-10 {{ $wave ? 'bg-forest-950/55' : 'bg-gradient-to-t from-forest-950/90 via-forest-950/40 to-forest-950/30' }}"></div>
    <div class="container-x {{ $wave ? 'pb-28 pt-32 sm:pb-36 sm:pt-36' : 'pb-16 pt-32 sm:pb-24 sm:pt-36' }}">
        {{-- @if($eyebrow)<p class="eyebrow rise !text-leaf-400" style="--d:100ms">{{ $eyebrow }}</p>@endif --}}
        <h1 id="page-title" class="display-lg rise {{ $wave ? 'mx-auto' : '' }} max-w-4xl" style="--d:200ms">{{ $title }}</h1>
        @if($text)<p class="rise mt-6 max-w-2xl text-lg text-white/80 {{ $wave ? 'mx-auto' : '' }}" style="--d:350ms">{{ $text }}</p>@endif
        {{ $slot }}
    </div>
    @if($wave)
        <svg class="absolute inset-x-0 bottom-0 -z-0 block h-16 w-full text-white sm:h-24" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true"><path fill="currentColor" d="M0 120V70C240 10 480 0 720 40s480 60 720 0v80H0Z"/></svg>
    @endif
</section>
