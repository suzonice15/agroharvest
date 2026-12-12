@extends('layouts.app')
@section('title', t('contact.seo_title'))
@section('description', t('contact.seo_description'))
@section('hero', 'dark')
@section('og_image', 'contact_us.jpeg')

@section('content')
@php
    $c = config('agroharvest.contact');
    $email = trim((string) ($c['email'] ?? ''));
    $rows = [
        'Registered Address' => trim((string) ($c['registered_address'] ?? '')),
        'Corporate Address' => trim((string) ($c['address'] ?? '')),
        'Email' => $email,
        'Phone' => trim((string) ($c['phone'] ?? '')),
        'Opening hours' => trim((string) ($c['hours'] ?? '')),
    ];
    $map = trim((string) ($c['map_url'] ?? ''));
@endphp
<x-page-hero wave :title="t('contact.hero_title')" :text="t('contact.hero_text')" :image="t('contact.hero_image')" alt="" />

<section class="relative -mt-6 overflow-hidden pb-20 sm:pb-28">
    <div class="container-x grid items-start gap-10 lg:grid-cols-2 lg:gap-16">
        <div id="contact-form" class="reveal rounded-3xl bg-white p-6 shadow-[0_20px_60px_-20px_rgba(15,60,35,0.25)] ring-1 ring-sand-200 sm:p-10">
            @if(session('status'))<p role="status" class="mb-6 rounded-xl bg-leaf-100 p-4 text-forest-800">{{ session('status') }}</p>@endif
            <form method="POST" action="{{ route('contact.store') }}" data-validate novalidate class="grid gap-5">
                @csrf
                <x-field name="name" label="Full Name" rules="required|min:2" autocomplete="name" />
                <x-field name="phone" label="Phone" type="tel" rules="phone" autocomplete="tel" />
                <x-field name="email" label="Email" type="email" rules="required|email" autocomplete="email" />
                <x-field name="message" :label="t('contact.form_placeholder_message')" textarea :rows="5" rules="required|min:10" />
                <div class="flex justify-end"><button type="submit" class="btn btn-primary !px-8">{{ t('contact.form_button') }} <span aria-hidden="true">→</span></button></div>
            </form>
        </div>

        <div class="reveal" style="--d:150ms">
            <h2 class="font-display text-3xl text-forest-900 sm:text-4xl"><span class="font-light text-leaf-600">{{ t('contact.side_kicker') }}</span> <span class="font-extrabold">{{ t('contact.side_brand') }}</span></h2>
            <p class="mt-4 text-lg leading-relaxed text-ink/75">{{ t('contact.side_intro') }}</p>
            <h3 class="mt-8 font-display text-2xl font-extrabold text-leaf-600">{{ t('contact.info_title') }}</h3>
            <dl class="mt-5 space-y-5">
                @foreach($rows as $label => $value)
                    @if($value !== '')
                        <div>
                            <dt class="inline font-bold text-forest-900">{{ $label }}:</dt>
                            <dd class="inline text-ink/80">
                                @if($label === 'Email' && str_contains($value, '@'))<a href="mailto:{{ $value }}" class="underline decoration-leaf-500/50 underline-offset-2 hover:text-leaf-600">{{ $value }}</a>
                                @elseif($label === 'Phone')<a href="tel:{{ preg_replace('/[^\d+]/', '', $value) }}" class="hover:text-leaf-600">{{ $value }}</a>
                                @else{{ $value }}@endif
                            </dd>
                        </div>
                    @endif
                @endforeach
            </dl>
            @if(array_filter(config('agroharvest.social'), fn ($u) => $u && $u !== '#'))
                <ul class="mt-8 flex flex-wrap gap-3">@foreach(config('agroharvest.social') as $n => $u)@if($u && $u !== '#')<li><a href="{{ $u }}" target="_blank" rel="noopener" class="btn btn-outline-dark !px-5 !py-2">{{ $n }}</a></li>@endif @endforeach</ul>
            @endif
        </div>
    </div>
</section>

@if($map !== '' && str_starts_with($map, 'https://'))
<section class="pb-24" aria-label="Map">
    <div class="container-x"><iframe src="{{ $map }}" title="Our location" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="h-80 w-full rounded-2xl ring-1 ring-sand-200 sm:h-96"></iframe></div>
</section>
@endif
@endsection
