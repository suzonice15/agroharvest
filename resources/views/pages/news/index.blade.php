@extends('layouts.app')
@section('title', t('news.seo_title'))
@section('description', t('news.seo_description'))
@section('hero', 'dark')
@section('og_image', 'green-hills')

@section('content')
<x-page-hero :eyebrow="t('news.hero_eyebrow')" :title="t('news.hero_title')" :text="t('news.hero_text')" :image="t('news.hero_image')" alt="" />
<section class="section">
    <div class="container-x">
        <x-filter-tabs :items="config('agroharvest.news_categories')" :current="$category" route="news.index" allLabel="Latest" />
        <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse($articles as $a)<x-news-card :article="$a" />@empty
                <div class="md:col-span-2 lg:col-span-3"><x-empty-state title="No news in this category" :href="route('news.index')" cta="View Latest News" /></div>
            @endforelse
        </div>
    </div>
</section>
@endsection
