@extends('layouts.app')
@section('title', t('careers.seo_title'))
@section('description', t('careers.seo_description'))
@section('hero', 'dark')
@section('og_image', 'field-workers')

@section('content')
<x-page-hero :eyebrow="t('careers.hero_eyebrow')" :title="t('careers.hero_title')" :text="t('careers.hero_text')" :image="t('careers.hero_image')" alt="">
    <a href="#openings" class="btn btn-primary rise mt-8" style="--d:500ms">{{ t('careers.hero_btn') }}</a>
</x-page-hero>

<section id="why" class="section">
    <div class="container-x">
        <x-heading :eyebrow="t('careers.why_eyebrow')" :title="t('careers.why_title')" />
        <div class="mt-14 grid gap-x-10 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($culture as $i => $c)
                <div class="reveal border-t-2 border-leaf-500 pt-6" style="--d:{{ ($i % 3) * 100 }}ms"><h3 class="text-2xl text-forest-900">{{ $c->title }}</h3><p class="mt-3 text-ink/70">{{ $c->text }}</p></div>
            @endforeach
        </div>
    </div>
</section>

<section id="openings" class="section bg-sand-50">
    <div class="container-x">
        <x-heading :eyebrow="t('careers.open_eyebrow')" :title="t('careers.open_title')" />
        <div class="mt-10"><x-filter-tabs :items="$departments->mapWithKeys(fn ($d) => [$d => $d])->all()" :current="$department" route="careers.index" param="department" allLabel="All Departments" /></div>
        <div class="mt-10 grid gap-4">
            @forelse($jobs as $j)
                <article class="reveal group rounded-2xl bg-white p-6 ring-1 ring-sand-200 transition hover:ring-leaf-500 sm:p-8">
                    <div class="flex flex-wrap items-center justify-between gap-6">
                        <div class="max-w-2xl">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-leaf-600">{{ $j->department }}</p>
                            <h3 class="mt-2 text-2xl text-forest-900"><a href="{{ route('careers.show', $j) }}">{{ $j->title }}</a></h3>
                            <p class="mt-2 text-ink/70">{{ $j->summary }}</p>
                            <p class="mt-3 text-sm text-ink/55">{{ $j->location }} · {{ $j->type }}</p>
                        </div>
                        <div class="flex gap-3"><a href="{{ route('careers.show', $j) }}" class="btn btn-outline-dark">Details</a><a href="{{ route('careers.show', $j) }}#apply" class="btn btn-dark">Apply Now</a></div>
                    </div>
                </article>
            @empty
                <x-empty-state :title="t('careers.empty_title')" :text="t('careers.empty_text')" :href="route('contact')" cta="Contact Us" />
            @endforelse
        </div>
    </div>
</section>
@endsection
