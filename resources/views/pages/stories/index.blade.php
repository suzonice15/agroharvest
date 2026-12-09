@extends('layouts.app')
@section('title', 'Our Stories')
@section('description', 'Farmer success stories, innovation features and insights from the field — Our Stories from Agro Harvest.')
@section('hero', 'dark')
@section('og_image', 'woman-planting')

@section('content')
<x-page-hero eyebrow="Our Stories" title="Stories from the people who feed the world" text="Farmer journeys, field innovation and ideas worth sharing." image="woman-planting" alt="A farmer planting seedlings in a field" />
<section class="section">
    <div class="container-x">
        <x-filter-tabs :items="config('agroharvest.story_categories')" :current="$category" route="stories.index" allLabel="All Stories" />
        @if($stories->isEmpty())
            <div class="mt-12"><x-empty-state title="No stories in this category" text="Try another category or view all stories." :href="route('stories.index')" cta="View All Stories" /></div>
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
<x-cta-band title="Have a story to share?" text="We love hearing from growers, partners and team members." label="Contact Us" />
@endsection
