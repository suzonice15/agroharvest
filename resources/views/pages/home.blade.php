@extends('layouts.app')
@section('title', t('home.seo_title'))
@section('description', t('home.seo_description'))
@section('hero', 'dark')

@section('content')

{{-- HERO --}}
<section class="relative isolate flex min-h-[calc(100svh-6rem)] items-end overflow-hidden bg-forest-950 text-white" aria-labelledby="hero-title">
    @forelse($slides as $i => $slide)
        <div class="hero-slide absolute inset-0 -z-20 {{ $i === 0 ? 'is-active' : '' }}"><x-img :name="$slide->image" :alt="$slide->alt" :eager="$i === 0" sizes="100vw" /></div>
    @empty
        <div class="hero-slide is-active absolute inset-0 -z-20"><x-img name="sunset-wheat" alt="Golden wheat field at sunset" eager sizes="100vw" /></div>
    @endforelse
    <div class="absolute inset-0 -z-10 bg-gradient-to-t from-forest-950/95 via-forest-950/65 to-forest-950/55"></div>

    <div class="container-x pb-20 pt-32 sm:pb-28">
        <p class="eyebrow rise !text-white" style="--d:100ms">{{ t('home.hero_eyebrow') }}</p>
        <h1 id="hero-title" class="display-xl rise max-w-5xl" style="--d:250ms">{{ th('home.hero_title') }}</h1>
        <p class="rise mt-7 max-w-xl text-lg text-white/85 sm:text-xl" style="--d:450ms">{{ t('home.hero_text') }}</p>
        <div class="rise mt-10 flex flex-wrap gap-4" style="--d:650ms">
            <a href="{{ route('about') }}" class="btn btn-primary">{{ t('home.hero_btn1') }}</a>
            <a href="{{ route('products.index') }}" class="btn btn-outline">{{ t('home.hero_btn2') }}</a>
        </div>
        @if($slides->count() > 1)
        <div class="mt-14 flex gap-2" role="group" aria-label="Hero images">
            @foreach($slides as $i => $slide)
                <button type="button" data-hero-dot aria-label="Show image {{ $i + 1 }}" aria-current="{{ $i === 0 ? 'true' : 'false' }}" class="h-1 w-10 cursor-pointer rounded-full bg-white/30 transition aria-[current=true]:w-16 aria-[current=true]:bg-leaf-400"></button>
            @endforeach
        </div>
        @endif
    </div>
</section>

{{-- INTRO --}}
<section class="section bg-sand-50">
    <div class="container-x grid items-center gap-14 lg:grid-cols-12">
        <div class="lg:col-span-6">
            <div class="reveal">
                <p class="eyebrow">{{ t('home.intro_eyebrow') }}</p>
                <h2 class="display-lg text-forest-900">{{ t('home.intro_title') }}</h2>
                <p class="mt-6 text-lg leading-relaxed text-ink/75">{{ t('home.intro_p1') }}</p>
                <p class="mt-4 text-lg leading-relaxed text-ink/75">{{ t('home.intro_p2') }}</p>
                <a href="{{ route('about') }}" class="link-arrow group mt-8">{{ t('home.intro_link') }} <span aria-hidden="true">→</span></a>
            </div>
        </div>
        <div class="relative lg:col-span-6">
            <div class="reveal aspect-[4/5] overflow-hidden rounded-[2rem] sm:w-4/5 lg:ml-auto"><x-img :name="t('home.intro_image')" alt="" /></div>
            <div class="reveal absolute -bottom-8 left-0 hidden aspect-square w-2/5 overflow-hidden rounded-[2rem] border-8 border-sand-50 sm:block" style="--d:200ms"><x-img :name="t('home.intro_image2')" alt="" sizes="25vw" /></div>
        </div>
    </div>
</section>

{{-- PILLARS --}}
<section class="section">
    <div class="container-x">
        <x-heading :eyebrow="t('home.what_eyebrow')" :title="t('home.what_title')" />
        <div class="mt-14 grid gap-px overflow-hidden rounded-2xl bg-sand-200 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([[t('home.card1_title'), t('home.card1_text'), 'seeds'], [t('home.card2_title'), t('home.card2_text'), 'crop-solutions'], [t('home.card3_title'), t('home.card3_text'), 'farming-technology'], [t('home.card4_title'), t('home.card4_text'), 'advisory-services']] as $n => [$t, $d, $k])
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
            <x-heading :eyebrow="t('home.products_eyebrow')" :title="t('home.products_title')" />
            <a href="{{ route('products.index') }}" class="btn btn-outline-dark">{{ t('home.products_btn') }}</a>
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
    <x-img :name="t('home.sust_image')" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover opacity-55" />
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-forest-950/90 to-transparent"></div>
    <div class="container-x">
        <div class="reveal max-w-2xl">
            <p class="eyebrow !text-leaf-400">{{ t('home.sust_eyebrow') }}</p>
            <h2 class="display-lg">{{ t('home.sust_title') }}</h2>
            <p class="mt-6 text-lg text-white/80">{{ t('home.sust_text') }}</p>
            <a href="{{ route('sustainability') }}" class="btn btn-primary mt-9">{{ t('home.sust_btn') }}</a>
        </div>
    </div>
</section>

{{-- STORIES (asymmetric) --}}
<section class="section">
    <div class="container-x">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <x-heading :eyebrow="t('home.stories_eyebrow')" :title="t('home.stories_title')" />
            <a href="{{ route('stories.index') }}" class="btn btn-outline-dark">{{ t('home.stories_btn') }}</a>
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
            <x-heading :eyebrow="t('home.news_eyebrow')" :title="t('home.news_title')" />
            <a href="{{ route('news.index') }}" class="btn btn-outline-dark">{{ t('home.news_btn') }}</a>
        </div>
        <div class="mt-14 grid gap-6 md:grid-cols-3">
            @forelse($news as $a)<x-news-card :article="$a" />@empty
                <div class="md:col-span-3"><x-empty-state title="No news yet" /></div>
            @endforelse
        </div>
    </div>
</section>

<x-cta-band :title="t('home.cta_title')" :text="t('home.cta_text')" :label="t('home.cta_label')" :href="route('contact')" />
@endsection
