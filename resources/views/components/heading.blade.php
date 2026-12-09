@props(['eyebrow' => null, 'title', 'text' => null, 'center' => false, 'light' => false])
<div {{ $attributes->class(['reveal max-w-3xl', 'mx-auto text-center' => $center]) }}>
    @if($eyebrow)<p class="eyebrow {{ $light ? '!text-leaf-400' : '' }}">{{ $eyebrow }}</p>@endif
    <h2 class="display-lg {{ $light ? 'text-white' : 'text-forest-900' }}">{{ $title }}</h2>
    @if($text)<p class="mt-5 text-lg {{ $light ? 'text-white/75' : 'text-ink/70' }}">{{ $text }}</p>@endif
</div>
