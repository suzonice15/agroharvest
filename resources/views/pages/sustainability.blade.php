@extends('layouts.app')
@section('title', t('sustainability.seo_title'))
@section('description', t('sustainability.seo_description'))
@section('hero', 'dark')
@section('og_image', 'forest-river')

@section('content')
<x-page-hero :eyebrow="t('sustainability.hero_eyebrow')" :title="t('sustainability.hero_title')" :text="t('sustainability.hero_text')" :image="t('sustainability.hero_image')" alt="" />

<section class="section">
    <div class="container-x grid gap-12 lg:grid-cols-12">
        <div class="reveal lg:col-span-5"><p class="eyebrow">{{ t('sustainability.intro_eyebrow') }}</p><h2 class="display-md text-forest-900">{{ t('sustainability.intro_title') }}</h2></div>
        <p class="reveal text-lg leading-relaxed text-ink/75 lg:col-span-7">{{ t('sustainability.intro_text') }}</p>
    </div>
</section>

<section id="pillars">
    @foreach($pillars as $i => $p)
        <div class="grid min-h-[28rem] lg:grid-cols-2 {{ $i % 2 ? 'bg-sand-100' : 'bg-white' }}">
            <div class="img-zoom reveal min-h-72 overflow-hidden {{ $i % 2 ? 'lg:order-2' : '' }}"><x-img :name="$p->image" :alt="$p->title" /></div>
            <div class="reveal flex items-center px-6 py-16 sm:px-12 lg:px-20">
                <div class="max-w-lg"><p class="eyebrow">Pillar 0{{ $i + 1 }}</p><h3 class="display-md text-forest-900">{{ $p->title }}</h3><p class="mt-5 text-lg text-ink/75">{{ $p->text }}</p></div>
            </div>
        </div>
    @endforeach
</section>

<section id="goals" class="section bg-forest-950 text-white">
    <div class="container-x">
        <x-heading light :eyebrow="t('sustainability.goals_eyebrow')" :title="t('sustainability.goals_title')" :text="t('sustainability.goals_text')" />
        <div class="mt-14 grid gap-px overflow-hidden rounded-2xl bg-white/10 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($goals as $g)
                <div class="reveal bg-forest-950 p-8"><h3 class="font-display text-3xl text-leaf-400">{{ $g->title }}</h3><p class="mt-4 text-white/70">{{ $g->text }}</p></div>
            @endforeach
        </div>
    </div>
</section>
<x-cta-band :title="t('sustainability.cta_title')" :text="t('sustainability.cta_text')" :image="t('sustainability.cta_image')" />
@endsection
