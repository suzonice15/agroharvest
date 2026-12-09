@extends('layouts.app')
@section('title', $title)
@section('description', $intro)

@section('content')
<section class="bg-sand-50 pb-16 pt-36 sm:pt-44"><div class="container-x"><p class="eyebrow">Legal</p><h1 class="display-lg text-forest-900">{{ $title }}</h1><p class="mt-4 max-w-2xl text-lg text-ink/70">{{ $intro }}</p></div></section>
<section class="section"><div class="container-x"><div class="prose-ah max-w-3xl">
    <p>This is placeholder text. The final {{ strtolower($title) }} must be written or approved by qualified legal counsel before this site goes live.</p>
    <h2>Overview</h2><p>{{ config('agroharvest.name') }} will describe here the information it collects, how it is used, and the rights available to visitors.</p>
    <h2>Contact</h2><p>Questions about this page can be sent to <a href="mailto:{{ config('agroharvest.contact.email') }}" class="text-leaf-600 underline">{{ config('agroharvest.contact.email') }}</a>.</p>
</div></div></section>
@endsection
