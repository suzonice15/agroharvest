@extends('admin.layout')
@section('title', 'Dashboard')
@php
    $tones = [
        'emerald' => 'bg-emerald-100 text-emerald-700', 'sky' => 'bg-sky-100 text-sky-700', 'amber' => 'bg-amber-100 text-amber-700',
        'violet' => 'bg-violet-100 text-violet-700', 'rose' => 'bg-rose-100 text-rose-700', 'teal' => 'bg-teal-100 text-teal-700', 'orange' => 'bg-orange-100 text-orange-700',
    ];
    $me = auth()->user();
@endphp
@section('content')
<section class="relative mb-8 overflow-hidden rounded-3xl bg-gradient-to-br from-forest-900 via-forest-800 to-forest-700 p-6 text-white sm:p-9">
    <div class="absolute -right-10 -top-16 h-56 w-56 rounded-full bg-gold-400/20 blur-2xl"></div>
    <div class="relative flex flex-wrap items-center justify-between gap-5">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-gold-400">Welcome back</p>
            <h2 class="mt-1 font-display text-2xl font-bold sm:text-3xl">Hello, {{ $me->name }}</h2>
            <p class="mt-2 max-w-xl text-sm text-white/70">Everything you change here updates the public website instantly. New here? Open the user guide for step-by-step help.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.guide') }}" class="inline-flex items-center gap-2 rounded-full bg-gold-400 px-5 py-2.5 text-sm font-semibold text-forest-950 transition hover:bg-gold-300"><x-admin.icon name="help" class="h-4 w-4" />User guide</a>
            @if($me->allows('stories', 'create'))<a href="{{ route('admin.resource.create', 'stories') }}" class="inline-flex items-center gap-2 rounded-full border border-white/30 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10"><x-admin.icon name="plus" class="h-4 w-4" />New story</a>@endif
        </div>
    </div>
</section>

@if($showVisitors)
    <div class="mb-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach([['Visitors today', $today['visitors']], ['Page views today', $today['views']], ['Visitors · 7 days', $week['visitors']], ['Visitors · 30 days', $month['visitors']]] as [$l, $n])
            <div class="card p-5"><p class="text-xs font-semibold uppercase tracking-wider text-ink/50">{{ $l }}</p><p class="mt-2 font-display text-3xl font-bold text-forest-900">{{ number_format($n) }}</p></div>
        @endforeach
    </div>
    <section class="card mb-8 p-5 sm:p-6">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-lg font-bold text-forest-900">Visitors — last 14 days</h2>
            <a href="{{ route('admin.visitors') }}" class="text-sm font-semibold text-forest-700 hover:text-leaf-600">Full report →</a>
        </div>
        @include('admin.partials.chart', ['daily' => $daily])
    </section>
@endif

<div class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-4">
    @foreach($cards as [$label, $count, $key, $icon, $tone])
        <a href="{{ route('admin.resource.index', $key) }}" class="card group flex items-center gap-4 p-5 transition hover:-translate-y-0.5 hover:ring-gold-400">
            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl {{ $tones[$tone] }}"><x-admin.icon :name="$icon" class="h-6 w-6" /></span>
            <span><span class="block font-display text-3xl font-bold leading-none text-forest-900">{{ $count }}</span><span class="mt-1 block text-sm text-ink/60">{{ $label }}</span></span>
        </a>
    @endforeach
</div>

@if($messages->isNotEmpty() || $applications->isNotEmpty())
<div class="mt-8 grid gap-6 lg:grid-cols-2">
    @if($me->allows('messages'))
    <section class="card p-6">
        <h2 class="mb-3 text-lg font-bold text-forest-900">Latest messages</h2>
        @forelse($messages as $m)
            <a href="{{ route('admin.resource.show', ['messages', $m->id]) }}" class="flex items-center justify-between gap-3 border-t border-mist-200 py-3 first:border-0 hover:text-leaf-600">
                <span class="min-w-0"><span class="block truncate font-medium">{{ $m->subject }}</span><span class="block truncate text-sm text-ink/55">{{ $m->name }} · {{ $m->created_at->diffForHumans() }}</span></span>
                @unless($m->read_at)<span class="badge bg-gold-400 text-forest-950">New</span>@endunless
            </a>
        @empty<p class="text-sm text-ink/55">No messages yet.</p>@endforelse
    </section>
    @endif
    @if($me->allows('applications'))
    <section class="card p-6">
        <h2 class="mb-3 text-lg font-bold text-forest-900">Latest applications</h2>
        @forelse($applications as $a)
            <a href="{{ route('admin.resource.show', ['applications', $a->id]) }}" class="block border-t border-mist-200 py-3 first:border-0 hover:text-leaf-600">
                <span class="block font-medium">{{ $a->name }}</span><span class="block text-sm text-ink/55">{{ $a->job?->title ?? 'Removed position' }} · {{ $a->created_at->diffForHumans() }}</span>
            </a>
        @empty<p class="text-sm text-ink/55">No applications yet.</p>@endforelse
    </section>
    @endif
</div>
@endif
@endsection
