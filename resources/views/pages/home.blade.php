@extends('layouts.app')
@section('title', 'Growing a Better Tomorrow')
@section('description', 'Agro Harvest brings innovation, sustainable agriculture and uncompromising quality to farmers — seeds, crop solutions and farming technology.')
@section('hero', 'dark')

@section('content')
@php $heroSlides = [['slider1', 'A farmer holding a basin of golden corn cobs, seen from above'], ['slider2', 'A woman tossing corn cobs from a huge harvest pile under a blue sky'], ['slider3', 'A farmer inspecting tall green maize in his field']]; @endphp

{{-- HERO --}}
<section class="relative isolate flex min-h-[100svh] items-end overflow-hidden bg-forest-950 text-white" aria-labelledby="hero-title">
    @foreach($heroSlides as $i => [$img, $alt])
        <div class="hero-slide absolute inset-0 -z-20 {{ $i === 0 ? 'is-active' : '' }}"><img src="{{ asset('images/slider/'.$img.'-lg.jpg') }}" alt="{{ $alt }}" class="h-full w-full object-cover" @if($i === 0) fetchpriority="high" @else loading="lazy" @endif></div>
    @endforeach
    <div class="absolute inset-0 -z-10 bg-gradient-to-t from-forest-950/95 via-forest-950/65 to-forest-950/55"></div>

    <div class="container-x pb-20 pt-40 sm:pb-28">
        <p class="eyebrow rise !text-white" style="--d:100ms">Agriculture · Innovation · Quality</p>
        <h1 id="hero-title" class="display-xl rise max-w-5xl" style="--d:250ms">Growing a <span class="text-leaf-400 drop-shadow">Better</span> Tomorrow</h1>
        <p class="rise mt-7 max-w-xl text-lg text-white/85 sm:text-xl" style="--d:450ms">We partner with farmers through innovation, sustainable practice and uncompromising quality — from the first seed to the final harvest.</p>
        <div class="rise mt-10 flex flex-wrap gap-4" style="--d:650ms">
            <a href="{{ route('about') }}" class="btn btn-primary">Discover Agro Harvest</a>
            <a href="{{ route('products.index') }}" class="btn btn-outline">Explore Our Products</a>
        </div>
        <div class="mt-14 flex gap-2" role="group" aria-label="Hero images">
            @foreach($heroSlides as $i => [$img, $alt])
                <button type="button" data-hero-dot aria-label="Show image {{ $i + 1 }}" aria-current="{{ $i === 0 ? 'true' : 'false' }}" class="h-1 w-10 cursor-pointer rounded-full bg-white/30 transition aria-[current=true]:w-16 aria-[current=true]:bg-leaf-400"></button>
            @endforeach
        </div>
    </div>
</section>

{{-- INTRO --}}
<section class="section bg-sand-50">
    <div class="container-x grid items-center gap-14 lg:grid-cols-12">
        <div class="lg:col-span-6">
            <div class="reveal">
                <p class="eyebrow">Who We Are</p>
                <h2 class="display-lg text-forest-900">Rooted in the field. Built for the farmer.</h2>
                <p class="mt-6 text-lg leading-relaxed text-ink/75">Agro Harvest is an agribusiness dedicated to helping farmers grow more with less — through quality seed, thoughtful crop solutions, farming technology and expert guidance.</p>
                <p class="mt-4 text-lg leading-relaxed text-ink/75">We believe productive farms and a healthy planet are the same goal, and we build every product and partnership around it.</p>
                <a href="{{ route('about') }}" class="link-arrow group mt-8">About Agro Harvest <span aria-hidden="true">→</span></a>
            </div>
        </div>
        <div class="relative lg:col-span-6">
            <div class="reveal aspect-[4/5] overflow-hidden rounded-[2rem] sm:w-4/5 lg:ml-auto"><x-img name="farmer-planting" alt="A farmer planting seedlings into rich soil" /></div>
            <div class="reveal absolute -bottom-8 left-0 hidden aspect-square w-2/5 overflow-hidden rounded-[2rem] border-8 border-sand-50 sm:block" style="--d:200ms"><x-img name="seedling-pots" alt="Seedlings growing in pots" sizes="25vw" /></div>
        </div>
    </div>
</section>

{{-- PILLARS --}}
<section class="section">
    <div class="container-x">
        <x-heading eyebrow="What We Do" title="Everything a modern farm needs" />
        <div class="mt-14 grid gap-px overflow-hidden rounded-2xl bg-sand-200 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([['Seeds & Planting', 'Vigorous, traceable varieties for strong stands.', 'seeds'], ['Crop Solutions', 'Protection and nutrition tuned to every stage.', 'crop-solutions'], ['Farming Technology', 'Precision irrigation, sensing and aerial insight.', 'farming-technology'], ['Advisory Services', 'Agronomists and training alongside you.', 'advisory-services']] as $n => [$t, $d, $k])
                <a href="{{ route('products.index', ['category' => $k]) }}" class="reveal group bg-white p-8 transition hover:bg-forest-900 hover:text-white" style="--d:{{ $n * 100 }}ms">
                    <span class="font-display text-5xl font-semibold text-leaf-500">0{{ $n + 1 }}</span>
                    <h3 class="mt-10 text-2xl">{{ $t }}</h3>
                    <p class="mt-3 text-sm text-ink/65 group-hover:text-white/75">{{ $d }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- FEATURED PRODUCTS --}}
<section class="section bg-sand-100">
    <div class="container-x">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <x-heading eyebrow="Products & Services" title="Solutions grown from the ground up" />
            <a href="{{ route('products.index') }}" class="btn btn-outline-dark">View All Products</a>
        </div>
        <div class="mt-14 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
            @forelse($products as $product)<x-product-card :product="$product" />@empty
                <div class="sm:col-span-2 lg:col-span-4"><x-empty-state title="Products coming soon" /></div>
            @endforelse
        </div>
    </div>
</section>

{{-- SUSTAINABILITY BAND --}}
<section class="relative isolate overflow-hidden bg-forest-950 py-28 text-white sm:py-40">
    <x-img name="forest-river" alt="A calm river flowing through a green forest" class="absolute inset-0 -z-20 h-full w-full object-cover opacity-55" />
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-forest-950/90 to-transparent"></div>
    <div class="container-x">
        <div class="reveal max-w-2xl">
            <p class="eyebrow !text-leaf-400">Sustainability</p>
            <h2 class="display-lg">Farming that gives back to the land</h2>
            <p class="mt-6 text-lg text-white/80">Healthy soil, protected water and climate-smart practice are not extras — they are how we farm.</p>
            <a href="{{ route('sustainability') }}" class="btn btn-primary mt-9">Our Sustainability Approach</a>
        </div>
    </div>
</section>

{{-- STORIES (asymmetric) --}}
<section class="section">
    <div class="container-x">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <x-heading eyebrow="Our Stories" title="Voices from the field" />
            <a href="{{ route('stories.index') }}" class="btn btn-outline-dark">All Stories</a>
        </div>
        @if($stories->isNotEmpty())
        <div class="mt-14 grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-7"><x-story-card :story="$stories[0]" large /></div>
            <div class="grid gap-10 lg:col-span-5">
                @foreach($stories->skip(1) as $s)<x-story-card :story="$s" />@endforeach
            </div>
        </div>
        @else
            <div class="mt-14"><x-empty-state title="Stories coming soon" /></div>
        @endif
    </div>
</section>

{{-- NEWS --}}
<section class="section bg-sand-50">
    <div class="container-x">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <x-heading eyebrow="Newsroom" title="Latest from Agro Harvest" />
            <a href="{{ route('news.index') }}" class="btn btn-outline-dark">Visit Newsroom</a>
        </div>
        <div class="mt-14 grid gap-6 md:grid-cols-3">
            @forelse($news as $a)<x-news-card :article="$a" />@empty
                <div class="md:col-span-3"><x-empty-state title="No news yet" /></div>
            @endforelse
        </div>
    </div>
</section>

<x-cta-band title="Join us in growing a better tomorrow" text="Explore a career with Agro Harvest or talk to our team about your farm." label="Explore Careers" :href="route('careers.index')" />
@endsection
