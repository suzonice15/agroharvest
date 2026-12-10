@extends('layouts.app')
@section('title', t('products.seo_title'))
@section('description', t('products.seo_description'))
@section('hero', 'dark')
@section('og_image', 'corn-seedlings')

@section('content')
<x-page-hero :eyebrow="t('products.hero_eyebrow')" :title="t('products.hero_title')" :text="t('products.hero_text')" :image="t('products.hero_image')" alt="" />
<section class="section">
    <div class="container-x">
        <x-filter-tabs :items="config('agroharvest.product_categories')" :current="$category" route="products.index" allLabel="All Solutions" />
        <div class="mt-12 grid gap-x-8 gap-y-14 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($products as $p)<x-product-card :product="$p" />@empty
                <div class="sm:col-span-2 lg:col-span-3"><x-empty-state title="No products in this category" :href="route('products.index')" cta="View All Products" /></div>
            @endforelse
        </div>
    </div>
</section>
<x-cta-band :title="t('products.cta_title')" :text="t('products.cta_text')" label="Talk to an Expert" image="soil-hands" />
@endsection
