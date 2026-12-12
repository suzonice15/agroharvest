@extends('layouts.app')
@section('title', t('stories.seo_title'))
@section('description', t('stories.seo_description'))
@section('hero', 'dark')
@section('og_image', 'woman-planting')

@section('content')
<x-page-hero :eyebrow="t('stories.hero_eyebrow')" :title="t('stories.hero_title')" :text="t('stories.hero_text')" :image="t('stories.hero_image')" :images="[t('stories.hero_image'), t('stories.hero_image2'), t('stories.hero_image3'), t('stories.hero_image4')]" alt="" />
<section class="section">
    <div class="container-x">
        <x-filter-tabs :items="config('agroharvest.story_categories')" :current="$category" route="stories.index" allLabel="All" />
        @if($stories->isEmpty())
            <div class="mt-12"><x-empty-state title="Nothing in this category" text="Try another category or view all." :href="route('stories.index')" cta="View All" /></div>
        @else
            <div class="mt-12 grid gap-12 lg:grid-cols-12">
                <div class="lg:col-span-8"><x-story-card :story="$stories->first()" large /></div>
                <div class="lg:col-span-4 lg:pt-16">@if($stories->count() > 1)<x-story-card :story="$stories[1]" />@endif</div>
            </div>
            @if($stories->count() > 2)
            <div class="mt-16 grid gap-10 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($stories->skip(2) as $s)<x-story-card :story="$s" />@endforeach
            </div>
            @endif
        @endif
    </div>
</section>
<x-cta-band :title="t('stories.cta_title')" :text="t('stories.cta_text')" label="Contact Us" />
@endsection
