@extends('layouts.app')
@section('title', 'Sustainability')
@section('description', 'How Agro Harvest supports soil health, water conservation, climate-smart agriculture and biodiversity.')
@section('hero', 'dark')
@section('og_image', 'forest-river')

@section('content')
@php $s = config('agroharvest.sustainability'); @endphp
<x-page-hero eyebrow="Sustainability" title="Farming today with tomorrow in mind" text="Soil, water, climate and biodiversity — the foundations of every harvest." image="forest-river" alt="A river flowing through a lush green forest" />

<section class="section">
    <div class="container-x grid gap-12 lg:grid-cols-12">
        <div class="reveal lg:col-span-5"><p class="eyebrow">Environmental Responsibility</p><h2 class="display-md text-forest-900">Productive farms and a healthy planet are one goal.</h2></div>
        <p class="reveal text-lg leading-relaxed text-ink/75 lg:col-span-7">We support practices that protect natural resources while helping farmers earn a better living. Our initiatives below describe our focus areas and the direction we are working toward.</p>
    </div>
</section>

<section id="pillars">
    @foreach($s['pillars'] as $i => $p)
        <div class="grid min-h-[28rem] lg:grid-cols-2 {{ $i % 2 ? 'bg-sand-100' : 'bg-white' }}">
            <div class="img-zoom reveal min-h-72 overflow-hidden {{ $i % 2 ? 'lg:order-2' : '' }}"><x-img :name="$p['image']" :alt="$p['title']" /></div>
            <div class="reveal flex items-center px-6 py-16 sm:px-12 lg:px-20">
                <div class="max-w-lg"><p class="eyebrow">Pillar 0{{ $i + 1 }}</p><h3 class="display-md text-forest-900">{{ $p['title'] }}</h3><p class="mt-5 text-lg text-ink/75">{{ $p['text'] }}</p></div>
            </div>
        </div>
    @endforeach
</section>

<section id="goals" class="section bg-forest-950 text-white">
    <div class="container-x">
        <x-heading light eyebrow="Goals & Impact" title="Where we’re headed" text="Directional goals — specific targets and results will be published once verified." />
        <div class="mt-14 grid gap-px overflow-hidden rounded-2xl bg-white/10 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($s['goals'] as $g)
                <div class="reveal bg-forest-950 p-8"><h3 class="font-display text-3xl text-leaf-400">{{ $g['title'] }}</h3><p class="mt-4 text-white/70">{{ $g['text'] }}</p></div>
            @endforeach
        </div>
    </div>
</section>
<x-cta-band title="Partner on sustainable farming" text="Work with our agronomists on soil, water and climate-smart practice." image="soil-hands" />
@endsection
