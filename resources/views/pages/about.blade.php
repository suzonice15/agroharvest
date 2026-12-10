@extends('layouts.app')
@section('title', t('about.seo_title'))
@section('description', t('about.seo_description'))
@section('hero', 'dark')
@section('og_image', 'farmer-planting')

@section('content')
<x-page-hero :eyebrow="t('about.hero_eyebrow')" :title="t('about.hero_title')" :text="t('about.hero_text')" :image="t('about.hero_image')" alt="" />

<section class="section">
    <div class="container-x grid gap-14 lg:grid-cols-12">
        <div class="reveal lg:col-span-5"><p class="eyebrow">{{ t('about.company_eyebrow') }}</p><h2 class="display-md text-forest-900">{{ t('about.company_title') }}</h2></div>
        <div class="reveal space-y-5 text-lg leading-relaxed text-ink/75 lg:col-span-7">
            <p>{{ t('about.company_p1') }}</p>
            <p>{{ t('about.company_p2') }}</p>
        </div>
    </div>
    <div class="container-x mt-16 grid gap-6 lg:grid-cols-3">
        <div class="reveal aspect-[16/11] overflow-hidden rounded-2xl lg:col-span-2"><x-img :name="t('about.image1')" alt="" /></div>
        <div class="reveal aspect-[4/5] overflow-hidden rounded-2xl lg:aspect-auto" style="--d:150ms"><x-img :name="t('about.image2')" alt="" sizes="33vw" /></div>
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
        <x-heading :eyebrow="t('about.values_eyebrow')" :title="t('about.values_title')" />
        <ol class="mt-14 grid gap-x-12 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($values as $i => $v)
                <li class="reveal border-t border-forest-900/20 pt-6" style="--d:{{ $i * 80 }}ms">
                    <span class="font-display text-sm text-leaf-600">0{{ $i + 1 }}</span>
                    <h3 class="mt-2 text-2xl text-forest-900">{{ $v->title }}</h3>
                    <p class="mt-3 text-ink/70">{{ $v->text }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

<section id="impact" class="section bg-sand-100">
    <div class="container-x">
        <x-heading :eyebrow="t('about.impact_eyebrow')" :title="t('about.impact_title')" :text="t('about.impact_text')" />
        <dl class="mt-14 grid grid-cols-2 gap-px overflow-hidden rounded-2xl bg-sand-400/40 lg:grid-cols-4">
            @foreach($stats as $s)
                <div class="reveal bg-sand-50 p-8">
                    <dd class="font-display text-5xl text-forest-900 sm:text-6xl"><span data-count="{{ $s->value }}">{{ $s->value }}</span>{{ $s->suffix }}</dd>
                    <dt class="mt-3 text-sm text-ink/65">{{ $s->label }}</dt>
                </div>
            @endforeach
        </dl>
    </div>
</section>

<section id="leadership" class="section">
    <div class="container-x">
        <x-heading :eyebrow="t('about.team_eyebrow')" :title="t('about.team_title')" :text="t('about.team_text')" />
        <div class="mt-14 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($team as $i => $m)
                <figure class="reveal" style="--d:{{ $i * 100 }}ms">
                    <div class="img-zoom aspect-[3/4] overflow-hidden rounded-2xl"><x-img :name="$m->image" :alt="$m->role.' (placeholder photo)'" sizes="25vw" /></div>
                    <figcaption class="mt-4"><p class="font-display text-xl text-forest-900">{{ $m->name }}</p><p class="text-sm text-ink/60">{{ $m->role }}</p></figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>

<x-cta-band :title="t('about.cta_title')" :text="t('about.cta_text')" />
@endsection
