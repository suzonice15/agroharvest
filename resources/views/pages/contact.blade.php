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
            @php
                $icons = [
                    'pin' => '<path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/>',
                    'building' => '<path d="M4 21V5l8-3 8 3v16M9 21v-5h6v5M8 8h2M14 8h2M8 12h2M14 12h2"/>',
                    'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
                    'phone' => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/>',
                    'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
                ];
                $cards = [];
                if ($rows['Registered Address'] !== '') $cards[] = ['Registered Address', $rows['Registered Address'], 'pin', 'full', ['Get directions', 'https://www.google.com/maps/search/?api=1&query='.urlencode($rows['Registered Address'])]];
                if ($rows['Corporate Address'] !== '') $cards[] = ['Corporate Address', $rows['Corporate Address'], 'building', 'full', ['Get directions', 'https://www.google.com/maps/search/?api=1&query='.urlencode($rows['Corporate Address'])]];
                if ($rows['Email'] !== '') $cards[] = ['Email', $rows['Email'], 'mail', 'half', str_contains($rows['Email'], '@') ? ['Write to us', 'mailto:'.$rows['Email']] : null];
                if ($rows['Phone'] !== '') $cards[] = ['Phone', $rows['Phone'], 'phone', 'half', ['Call now', 'tel:'.preg_replace('/[^\d+]/', '', $rows['Phone'])]];
                if ($rows['Opening hours'] !== '') $cards[] = ['Opening hours', $rows['Opening hours'], 'clock', 'full', null];
            @endphp
            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                @foreach($cards as [$label, $value, $icon, $span, $action])
                    <div class="group relative overflow-hidden rounded-2xl border border-sand-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-leaf-500/50 hover:shadow-xl {{ $span === 'full' ? 'sm:col-span-2' : '' }}">
                        <span class="pointer-events-none absolute -right-8 -top-8 h-28 w-28 rounded-full bg-leaf-100 opacity-70 transition duration-500 group-hover:scale-150"></span>
                        <div class="relative flex items-start gap-4">
                            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-forest-900 to-forest-700 text-gold-400 shadow-md transition group-hover:rotate-6">
                                <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icons[$icon] !!}</svg>
                            </span>
                            <div class="min-w-0">
                                <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-leaf-600">{{ $label }}</p>
                                <p class="mt-1 break-words text-[15px] leading-relaxed text-forest-900">{{ $value }}</p>
                                @if($action)<a href="{{ $action[1] }}" @if(str_starts_with($action[1], 'http')) target="_blank" rel="noopener" @endif class="mt-2 inline-flex items-center gap-1.5 text-sm font-semibold text-forest-700 transition hover:text-leaf-600">{{ $action[0] }} <span aria-hidden="true" class="transition group-hover:translate-x-1">→</span></a>@endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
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
