@props(['name', 'alt' => '', 'eager' => false, 'sizes' => '(min-width: 1024px) 50vw, 100vw'])
@php $src = asset("images/agro/{$name}.jpg"); $sm = asset("images/agro/sm/{$name}.jpg"); @endphp
<img src="{{ $sm }}" srcset="{{ $sm }} 800w, {{ $src }} 1800w" sizes="{{ $sizes }}" alt="{{ $alt }}"
     @if(!$eager) loading="lazy" decoding="async" @else fetchpriority="high" @endif
     {{ $attributes->merge(['class' => 'h-full w-full object-cover']) }}>
