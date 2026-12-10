@extends('layouts.app')
@section('title', $product->name)
@section('description', $product->summary)
@section('og_image', $product->image)
@push('schema')
<x-seo.jsonld :data="\App\Support\Seo::product($product)" />
<x-seo.jsonld :data="\App\Support\Seo::breadcrumbs(['Home' => route('home'), 'Products and Services' => route('products.index'), $product->name => url()->current()])" />
@endpush

@section('content')
<section class="bg-sand-50 pb-20 pt-32 sm:pt-40">
    <div class="container-x">
        <nav aria-label="Breadcrumb" class="mb-8 text-sm text-ink/60"><a href="{{ route('products.index') }}" class="hover:text-leaf-600">Products and Services</a> / <a href="{{ route('products.index', ['category' => $product->category]) }}" class="hover:text-leaf-600">{{ $product->categoryLabel() }}</a></nav>
        <div class="grid items-center gap-12 lg:grid-cols-2">
            <div class="rise aspect-[4/3] overflow-hidden rounded-3xl"><x-img :name="$product->image" :alt="$product->name" eager sizes="(min-width:1024px) 50vw, 100vw" /></div>
            <div class="rise" style="--d:200ms">
                <p class="eyebrow">{{ $product->categoryLabel() }}</p>
                <h1 class="display-lg text-forest-900">{{ $product->name }}</h1>
                <p class="mt-6 text-xl text-ink/75">{{ $product->summary }}</p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('contact', ['subject' => 'Enquiry: '.$product->name]) }}" class="btn btn-dark">Request Information</a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-dark">Back to Products</a>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="section">
    <div class="container-x grid gap-14 lg:grid-cols-12">
        <div class="prose-ah lg:col-span-7">{!! $product->description !!}</div>
        <aside class="lg:col-span-5"><div class="rounded-2xl bg-forest-900 p-8 text-white">
            <h2 class="text-2xl">Key benefits</h2>
            <ul class="mt-6 space-y-4">@foreach($product->features as $f)
                <li class="flex gap-3"><svg class="mt-1 h-5 w-5 shrink-0 text-leaf-400" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2"><path d="m4 10 4 4 8-8"/></svg>{{ $f }}</li>@endforeach</ul>
        </div></aside>
    </div>
</section>
@if($related->isNotEmpty())
<section class="section bg-sand-100"><div class="container-x"><x-heading title="Related solutions" />
    <div class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">@foreach($related as $p)<x-product-card :product="$p" />@endforeach</div></div></section>
@endif
@endsection
