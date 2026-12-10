@extends('layouts.app')
@section('title', 'About Agro Harvest')
@section('description', 'Learn about Agro Harvest — our mission, vision, values, leadership and commitment to farmers and sustainable agriculture.')
@section('hero', 'dark')
@section('og_image', 'farmer-planting')

@section('content')
<x-page-hero eyebrow="About Agro Harvest" title="Cultivating trust, season after season" text="An agribusiness built on quality, partnership and respect for the land." image="green-hills" alt="Rolling green hills with farmland" />

<section class="section">
    <div class="container-x grid gap-14 lg:grid-cols-12">
        <div class="reveal lg:col-span-5"><p class="eyebrow">Our Company</p><h2 class="display-md text-forest-900">Agriculture is our craft and our calling.</h2></div>
        <div class="reveal space-y-5 text-lg leading-relaxed text-ink/75 lg:col-span-7">
            <p>Agro Harvest supplies seeds, crop solutions and farming technology, and works alongside growers with practical advice from planting to harvest.</p>
            <p>We combine hands-on field experience with proven innovation, so farmers of every size can improve yield, protect their land and build a stronger livelihood.</p>
        </div>
    </div>
    <div class="container-x mt-16 grid gap-6 lg:grid-cols-3">
        <div class="reveal aspect-[16/11] overflow-hidden rounded-2xl lg:col-span-2"><x-img name="tractor-field" alt="A tractor working a wheat field" /></div>
        <div class="reveal aspect-[4/5] overflow-hidden rounded-2xl lg:aspect-auto" style="--d:150ms"><x-img name="wheat-grain" alt="Close-up of harvested wheat grain" sizes="33vw" /></div>
    </div>
</section>

<section id="mission" class="section bg-forest-900 text-white">
    <div class="container-x grid gap-16 md:grid-cols-2">
        <div class="reveal"><p class="eyebrow !text-leaf-400">Our Mission</p><p class="font-display text-3xl font-semibold leading-snug sm:text-4xl">{{ config('agroharvest.mission') }}</p></div>
        <div class="reveal" style="--d:150ms"><p class="eyebrow !text-leaf-400">Our Vision</p><p class="font-display text-3xl font-semibold leading-snug sm:text-4xl">{{ config('agroharvest.vision') }}</p></div>
    </div>
</section>

<section id="values" class="section">
    <div class="container-x">
        <x-heading eyebrow="Our Values" title="What guides every decision" />
        <ol class="mt-14 grid gap-x-12 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
            @foreach(config('agroharvest.values') as $i => $v)
                <li class="reveal border-t border-forest-900/20 pt-6" style="--d:{{ $i * 80 }}ms">
                    <span class="font-display text-sm text-leaf-600">0{{ $i + 1 }}</span>
                    <h3 class="mt-2 text-2xl text-forest-900">{{ $v['title'] }}</h3>
                    <p class="mt-3 text-ink/70">{{ $v['text'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

<section id="impact" class="section bg-sand-100">
    <div class="container-x">
        <x-heading eyebrow="Our Impact" title="Achievements & statistics" text="Illustrative sample figures shown for design purposes — to be replaced with verified company data." />
        <dl class="mt-14 grid grid-cols-2 gap-px overflow-hidden rounded-2xl bg-sand-400/40 lg:grid-cols-4">
            @foreach(config('agroharvest.stats') as $s)
                <div class="reveal bg-sand-50 p-8">
                    <dd class="font-display text-5xl text-forest-900 sm:text-6xl"><span data-count="{{ $s['value'] }}">{{ $s['value'] }}</span>{{ $s['suffix'] }}</dd>
                    <dt class="mt-3 text-sm text-ink/65">{{ $s['label'] }}</dt>
                </div>
            @endforeach
        </dl>
    </div>
</section>

<section id="leadership" class="section">
    <div class="container-x">
        <x-heading eyebrow="Leadership" title="The people behind the harvest" text="Placeholder profiles — names and roles to be confirmed." />
        <div class="mt-14 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
            @foreach(config('agroharvest.team') as $i => $m)
                <figure class="reveal" style="--d:{{ $i * 100 }}ms">
                    <div class="img-zoom aspect-[3/4] overflow-hidden rounded-2xl"><x-img :name="$m['image']" :alt="$m['role'].' (placeholder photo)'" sizes="25vw" /></div>
                    <figcaption class="mt-4"><p class="font-display text-xl text-forest-900">{{ $m['name'] }}</p><p class="text-sm text-ink/60">{{ $m['role'] }}</p></figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>

<x-cta-band title="Partner with Agro Harvest" text="Let’s talk about what a better harvest looks like for you." />
@endsection
