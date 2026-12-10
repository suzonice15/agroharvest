@props(['name', 'alt' => '', 'eager' => false, 'sizes' => '(min-width: 1024px) 50vw, 100vw'])
@php
    $bundled = \App\Support\Img::isBundled($name);
    $src = \App\Support\Img::url($name);
    $sm = \App\Support\Img::url($name, true);
@endphp
<img src="{{ $bundled ? $sm : $src }}" @if($bundled) srcset="{{ $sm }} 800w, {{ $src }} 1800w" sizes="{{ $sizes }}" @endif alt="{{ $alt }}"
     @if(!$eager) loading="lazy" decoding="async" @else fetchpriority="high" @endif
     {{ $attributes->merge(['class' => 'h-full w-full object-cover']) }}>
