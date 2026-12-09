@extends('layouts.app')
@section('title', 'Contact')
@section('description', 'Get in touch with Agro Harvest — questions about products, partnerships, careers or media.')
@section('hero', 'dark')
@section('og_image', 'wheat-handshake')

@section('content')
@php $c = config('agroharvest.contact'); @endphp
<x-page-hero eyebrow="Contact" title="Let’s start a conversation" text="Questions about our products, partnerships or careers? We’d love to hear from you." image="wheat-handshake" alt="Two people shaking hands in a wheat field" />

<section class="section">
    <div class="container-x grid gap-14 lg:grid-cols-12">
        <div class="reveal lg:col-span-5">
            <h2 class="display-md text-forest-900">Contact information</h2>
            <p class="mt-3 text-sm text-ink/55">Placeholder details — to be replaced with official company contacts.</p>
            <dl class="mt-8 space-y-6">
                <div><dt class="text-xs font-semibold uppercase tracking-[0.18em] text-leaf-600">Address</dt><dd class="mt-1 text-lg">{{ $c['address'] }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-[0.18em] text-leaf-600">Email</dt><dd class="mt-1 text-lg"><a href="mailto:{{ $c['email'] }}" class="hover:text-leaf-600">{{ $c['email'] }}</a></dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-[0.18em] text-leaf-600">Phone</dt><dd class="mt-1 text-lg">{{ $c['phone'] }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-[0.18em] text-leaf-600">Hours</dt><dd class="mt-1 text-lg">{{ $c['hours'] }}</dd></div>
            </dl>
            <ul class="mt-8 flex flex-wrap gap-3">@foreach(config('agroharvest.social') as $n => $u)<li><a href="{{ $u }}" class="btn btn-outline-dark !px-5 !py-2">{{ $n }}</a></li>@endforeach</ul>
        </div>

        <div id="contact-form" class="reveal lg:col-span-7" style="--d:150ms">
            <div class="rounded-2xl bg-sand-50 p-6 ring-1 ring-sand-200 sm:p-10">
                <h2 class="text-3xl text-forest-900">Send us a message</h2>
                @if(session('status'))<p role="status" class="mt-5 rounded-lg bg-leaf-100 p-4 text-forest-800">{{ session('status') }}</p>@endif
                <form method="POST" action="{{ route('contact.store') }}" data-validate novalidate class="mt-6 grid gap-5 sm:grid-cols-2">
                    @csrf
                    <x-field name="name" label="Name" rules="required|min:2" autocomplete="name" />
                    <x-field name="email" label="Email" type="email" rules="required|email" autocomplete="email" />
                    <x-field name="phone" label="Phone" type="tel" rules="phone" autocomplete="tel" />
                    <x-field name="subject" label="Subject" rules="required|min:3" />
                    <x-field name="message" label="Message" textarea :rows="6" rules="required|min:10" class="sm:col-span-2" />
                    <div class="sm:col-span-2"><button type="submit" class="btn btn-dark">Send Message</button></div>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="pb-24" aria-label="Map">
    <div class="container-x">
        <div class="relative grid h-80 place-items-center overflow-hidden rounded-2xl bg-sand-100 text-center ring-1 ring-sand-200 sm:h-96" role="img" aria-label="Map placeholder">
            <x-img name="green-hills" alt="" class="absolute inset-0 opacity-20" />
            <div class="relative px-6">
                <svg class="mx-auto h-10 w-10 text-leaf-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.500C5 14.800 12 21 12 21Z"/><circle cx="12" cy="9.500" r="2.500"/></svg>
                <p class="mt-3 font-display text-2xl text-forest-900">Google Maps placeholder</p>
                <p class="text-sm text-ink/60">Embed the office location here once the address is confirmed.</p>
            </div>
        </div>
    </div>
</section>
@endsection
