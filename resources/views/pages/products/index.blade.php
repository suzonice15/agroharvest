@extends('layouts.app')
@section('title', 'Products and Services')
@section('description', 'Seeds, crop solutions, soil nutrition, farming technology and advisory services from Agro Harvest.')
@section('hero', 'dark')
@section('og_image', 'corn-seedlings')

@section('content')
<x-page-hero eyebrow="Products and Services" title="Solutions for every stage of the season" text="From seed to harvest, explore the products and expertise that help farms thrive." image="crop-rows" alt="Rows of healthy crops in a field" />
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
<x-cta-band title="Not sure what you need?" text="Our agronomists will help you choose the right solution for your crop and soil." label="Talk to an Expert" image="soil-hands" />
@endsection
