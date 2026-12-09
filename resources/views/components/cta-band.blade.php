@props(['title' => 'Let’s grow something together', 'text' => 'Talk to our team about seeds, crop solutions or farming technology.', 'href' => null, 'label' => 'Get in Touch', 'image' => 'crop-meadow'])
<section class="relative isolate overflow-hidden bg-forest-900 py-24 text-white">
    <x-img :name="$image" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover opacity-30" />
    <div class="container-x reveal text-center">
        <h2 class="display-lg mx-auto max-w-3xl">{{ $title }}</h2>
        <p class="mx-auto mt-5 max-w-xl text-lg text-white/75">{{ $text }}</p>
        <a href="{{ $href ?? route('contact') }}" class="btn btn-primary mt-9">{{ $label }}</a>
    </div>
</section>
