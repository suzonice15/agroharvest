@extends('layouts.app')
@section('title', $story->title)
@section('description', $story->excerpt)
@section('og_image', $story->image)
@section('og_type', 'article')
@section('hero', 'dark')
@section('og_extra')<meta property="article:published_time" content="{{ $story->published_at->toIso8601String() }}"><meta property="article:section" content="{{ $story->categoryLabel() }}">@endsection
@push('schema')
<x-seo.jsonld :data="\App\Support\Seo::article($story)" />
<x-seo.jsonld :data="\App\Support\Seo::breadcrumbs(['Home' => route('home'), 'Agro Commodity' => route('stories.index'), $story->title => url()->current()])" />
@endpush

@section('content')
<x-page-hero :eyebrow="$story->categoryLabel()" :title="$story->title" :image="$story->image" :alt="$story->title">
    <p class="rise mt-6 text-sm text-white/75" style="--d:450ms">By {{ $story->author }} · <time datetime="{{ $story->published_at->toDateString() }}">{{ $story->published_at->format('F j, Y') }}</time> · {{ $story->read_time }}</p>
</x-page-hero>
<article class="section">
    <div class="container-x">
        <nav aria-label="Breadcrumb" class="mb-10 text-sm text-ink/60"><a href="{{ route('stories.index') }}" class="hover:text-leaf-600">← All Agro Commodity</a></nav>
        <div class="prose-ah mx-auto max-w-3xl">
            <p class="!text-2xl !font-semibold !leading-snug text-forest-900 font-display">{{ $story->excerpt }}</p>
            {!! $story->body !!}
        </div>
        <div class="mx-auto mt-12 flex max-w-3xl items-center justify-between border-t border-sand-200 pt-6">
            <span class="text-sm text-ink/60">Share this story</span>
            <button type="button" data-copy class="btn btn-outline-dark !py-2">Copy link</button>
        </div>
    </div>
</article>
<section class="section bg-sand-50">
    <div class="container-x">
        <x-heading title="More stories" />
        <div class="mt-12 grid gap-10 md:grid-cols-3">@foreach($related as $s)<x-story-card :story="$s" />@endforeach</div>
    </div>
</section>
@endsection
