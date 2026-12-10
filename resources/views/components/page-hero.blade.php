@props(['eyebrow' => null, 'title', 'text' => null, 'image' => 'green-fields-dusk', 'alt' => ''])
<section class="relative isolate flex min-h-[56vh] items-end overflow-hidden bg-forest-950 text-white" aria-labelledby="page-title">
    <x-img :name="$image" :alt="$alt" eager sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover" />
    <div class="absolute inset-0 -z-10 bg-gradient-to-t from-forest-950/90 via-forest-950/40 to-forest-950/30"></div>
    <div class="container-x pb-16 pt-28 sm:pb-24 sm:pt-36">
        @if($eyebrow)<p class="eyebrow rise !text-leaf-400" style="--d:100ms">{{ $eyebrow }}</p>@endif
        <h1 id="page-title" class="display-lg rise max-w-4xl" style="--d:200ms">{{ $title }}</h1>
        @if($text)<p class="rise mt-6 max-w-2xl text-lg text-white/80" style="--d:350ms">{{ $text }}</p>@endif
        {{ $slot }}
    </div>
</section>
