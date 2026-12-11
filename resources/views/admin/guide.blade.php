@extends('admin.layout')
@section('title', 'User guide')
@php
    $res = config('admin.resources');
    $me = auth()->user();
    $sections = [];
    foreach (config('admin.groups') as $group => $keys) { $sections[$group] = $keys; }
    $sections['Site'] = ['content', 'seo', 'visitors', 'inode', 'settings'];
    $label = fn ($k) => $res[$k]['label'] ?? ['seo' => 'SEO & sharing', 'content' => 'Page content', 'visitors' => 'Visitors', 'inode' => 'Inode Manager', 'settings' => 'Site settings'][$k];
@endphp
@section('content')
<section class="relative mb-8 overflow-hidden rounded-3xl bg-gradient-to-br from-forest-900 to-forest-700 p-6 text-white sm:p-9">
    <div class="absolute -right-8 -top-10 h-44 w-44 rounded-full bg-gold-400/20 blur-2xl"></div>
    <p class="text-xs font-bold uppercase tracking-[0.2em] text-gold-400">User guide</p>
    <h2 class="mt-1 font-display text-2xl font-bold sm:text-3xl">How to use this admin panel</h2>
    <p class="mt-2 max-w-2xl text-sm text-white/75">Everything you type here appears on the public website. Pick a topic below to see <strong>where</strong> the data shows up and <strong>how</strong> to enter it, step by step.</p>
</section>

<div class="mb-8 grid gap-4 md:grid-cols-3">
    @foreach([['1', 'Find the menu', 'Use the green menu on the left (on a phone, tap the ☰ button). Menus you cannot see are not part of your role.'], ['2', 'Add or edit', 'Press the “Add” button, fill the form, then Save. Red text under a field tells you what to fix. Fields marked * are required.'], ['3', 'Delete safely', 'A confirmation window always appears. Deleted items go to the Trash tab, where you can restore them.']] as [$n, $t, $d])
        <div class="card flex gap-4 p-5"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-gold-400 font-display text-lg font-bold text-forest-950">{{ $n }}</span><div><h3 class="font-bold text-forest-900">{{ $t }}</h3><p class="mt-1 text-sm text-ink/65">{{ $d }}</p></div></div>
    @endforeach
</div>

@foreach($sections as $group => $keys)
    @php $keys = array_filter($keys, fn ($k) => isset($guide[$k]) && $me->allows($k === "seo" ? "settings" : $k)); @endphp
    @if($keys)
        <h2 class="mb-3 mt-10 text-xs font-bold uppercase tracking-[0.2em] text-leaf-600">{{ $group }}</h2>
        <div class="space-y-3">
            @foreach($keys as $k)
                @php $g = $guide[$k]; $menuUrl = $k === 'seo' ? route('admin.settings') : ($k === 'content' ? route('admin.content') : ($k === 'visitors' ? route('admin.visitors') : ($k === 'inode' ? route('admin.inode.dashboard') : ($k === 'settings' ? route('admin.settings') : route('admin.resource.index', $k))))); @endphp
                <details class="card group overflow-hidden">
                    <summary class="flex cursor-pointer list-none items-center gap-3 px-5 py-4 hover:bg-mist-50">
                        <span class="grid h-9 w-9 place-items-center rounded-lg bg-forest-900 text-gold-400"><x-admin.icon :name="$res[$k]['icon'] ?? ($k === 'visitors' ? 'eye' : ($k === 'content' ? 'edit' : ($k === 'seo' ? 'eye' : 'settings')))" class="h-[18px] w-[18px]" /></span>
                        <span class="font-semibold text-forest-900">{{ $label($k) }}</span>
                        <svg class="ml-auto h-5 w-5 text-ink/40 transition group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                    </summary>
                    <div class="grid gap-6 border-t border-mist-200 bg-mist-50/60 p-5 text-sm md:grid-cols-2">
                        <div>
                            <p class="mb-1 text-xs font-bold uppercase tracking-[0.16em] text-leaf-600">Where it appears</p>
                            <p class="text-ink/80">{{ $g['where'] }}</p>
                            @if(!empty($g['tips']))<p class="mb-1 mt-4 text-xs font-bold uppercase tracking-[0.16em] text-leaf-600">Good to know</p><ul class="list-disc space-y-1 pl-5 text-ink/75">@foreach($g['tips'] as $t)<li>{{ $t }}</li>@endforeach</ul>@endif
                            <div class="mt-5 flex flex-wrap gap-2">
                                <a href="{{ $menuUrl }}" class="btn btn-dark !px-4 !py-2 !text-xs">Open this menu</a>
                                @if(!empty($g['url']))<a href="{{ route($g['url']) }}" target="_blank" rel="noopener" class="btn btn-outline-dark !px-4 !py-2 !text-xs">See on website ↗</a>@endif
                            </div>
                        </div>
                        <div><p class="mb-1 text-xs font-bold uppercase tracking-[0.16em] text-leaf-600">How to enter the data</p><ol class="list-decimal space-y-1 pl-5 text-ink/80">@foreach($g['steps'] as $s)<li>{{ $s }}</li>@endforeach</ol></div>
                    </div>
                </details>
            @endforeach
        </div>
    @endif
@endforeach
@endsection
