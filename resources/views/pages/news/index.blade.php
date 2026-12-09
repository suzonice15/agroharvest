@extends('layouts.app')
@section('title', 'Newsroom')
@section('description', 'Press releases, corporate announcements, events and updates from Agro Harvest.')
@section('hero', 'dark')
@section('og_image', 'green-hills')

@section('content')
<x-page-hero eyebrow="Newsroom" title="News, announcements and events" text="The latest from Agro Harvest." image="green-hills" alt="Green hills with farmland" />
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
