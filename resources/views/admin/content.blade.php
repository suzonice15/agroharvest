@extends('admin.layout')
@section('title', 'Page content')
@section('content')
@include('admin.partials.help', ['key' => 'content'])
<div class="-mx-1 mb-6 flex gap-2 overflow-x-auto px-1 pb-1">
    @foreach($pages as $k => $p)
        <a href="{{ route('admin.content', $k) }}" class="shrink-0 rounded-full px-4 py-2 text-sm font-semibold {{ $k === $page ? 'bg-forest-900 text-white' : 'bg-white text-forest-800 ring-1 ring-mist-200 hover:bg-mist-100' }}">{{ $p['label'] }}</a>
    @endforeach
</div>
<form method="POST" enctype="multipart/form-data" action="{{ route('admin.content.update', $page) }}" class="card max-w-4xl space-y-6 p-5 sm:p-8">
    @csrf @method('PUT')
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-mist-200 pb-4">
        <h2 class="text-xl font-bold text-forest-900">{{ $pages[$page]['label'] }}</h2>
        <a href="{{ route($pages[$page]['url']) }}" target="_blank" rel="noopener" class="text-sm font-semibold text-forest-700 underline">See this page on the website ↗</a>
    </div>
    @foreach($fields as $f)
        <x-admin.field :field="$f" :value="old($f['name'], $f['value'])" />
    @endforeach
    @if(auth()->user()->allows('content', 'edit'))
    <div class="sticky bottom-0 -mx-5 -mb-5 flex gap-3 border-t border-mist-200 bg-white/95 px-5 py-4 backdrop-blur sm:-mx-8 sm:-mb-8 sm:px-8"><button class="btn btn-dark">Save changes</button><p class="self-center text-xs text-ink/55">Clear a box and save to go back to the original text.</p></div>
    @endif
</form>
@endsection
