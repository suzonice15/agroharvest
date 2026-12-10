@extends('layouts.app')
@section('title', $article->title)
@section('description', $article->excerpt)
@section('og_image', $article->image)
@section('og_type', 'article')
@section('hero', 'dark')
@section('og_extra')<meta property="article:published_time" content="{{ $article->published_at->toIso8601String() }}"><meta property="article:section" content="{{ $article->categoryLabel() }}">@endsection
@push('schema')
<x-seo.jsonld :data="\App\Support\Seo::article($article, 'NewsArticle')" />
<x-seo.jsonld :data="\App\Support\Seo::breadcrumbs(['Home' => route('home'), 'News and Education' => route('news.index'), $article->title => url()->current()])" />
@endpush

@section('content')
<x-page-hero :eyebrow="$article->categoryLabel()" :title="$article->title" :image="$article->image" :alt="$article->title">
    <p class="rise mt-6 text-sm text-white/75" style="--d:450ms"><time datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->format('F j, Y') }}</time></p>
</x-page-hero>
<article class="section">
    <div class="container-x">
        <nav aria-label="Breadcrumb" class="mb-10 text-sm text-ink/60"><a href="{{ route('news.index') }}" class="hover:text-leaf-600">← Back to News and Education</a></nav>
        <div class="prose-ah mx-auto max-w-3xl">{!! $article->body !!}</div>
        <div class="mx-auto mt-12 flex max-w-3xl items-center justify-between border-t border-sand-200 pt-6">
            <span class="text-sm text-ink/60">Share this update</span>
            <button type="button" data-copy class="btn btn-outline-dark !py-2">Copy link</button>
        </div>
    </div>
</article>
<section class="section bg-sand-50"><div class="container-x"><x-heading title="More news" />
    <div class="mt-12 grid gap-6 md:grid-cols-3">@foreach($related as $a)<x-news-card :article="$a" />@endforeach</div></div></section>
@endsection
