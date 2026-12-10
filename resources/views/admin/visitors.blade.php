@extends('admin.layout')
@section('title', 'Visitors')
@section('content')
@include('admin.partials.help', ['key' => 'visitors'])
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-ink/60">Showing the last <strong>{{ $days }} days</strong>.</p>
    <div class="inline-flex rounded-lg bg-white p-1 text-sm ring-1 ring-mist-200">
        @foreach([7, 30, 90] as $d)<a href="{{ route('admin.visitors', ['days' => $d]) }}" class="rounded-md px-3.5 py-1.5 font-medium {{ $days === $d ? 'bg-forest-900 text-white' : 'text-ink/60 hover:text-forest-900' }}">{{ $d }} days</a>@endforeach
    </div>
</div>
<div class="mb-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
    @foreach([['Visitors today', $today['visitors']], ['Page views today', $today['views']], ["Visitors · $days days", $totals['visitors']], ["Page views · $days days", $totals['views']]] as [$l, $n])
        <div class="card p-5"><p class="text-xs font-semibold uppercase tracking-wider text-ink/50">{{ $l }}</p><p class="mt-2 font-display text-3xl font-bold text-forest-900">{{ number_format($n) }}</p></div>
    @endforeach
</div>
<section class="card mb-8 p-5 sm:p-6">
    <h2 class="mb-4 text-lg font-bold text-forest-900">Daily traffic @if($days > 30)<span class="text-sm font-normal text-ink/50">(last 30 days)</span>@endif</h2>
    @include('admin.partials.chart', ['daily' => $daily])
</section>

@php $lists = [['Top pages', $pages], ['Devices', $devices], ['Browsers', $browsers], ['Operating systems', $systems], ['Where visitors come from', $referrers]]; @endphp
<div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
    @foreach($lists as [$title, $rows])
        <section class="card p-5 sm:p-6">
            <h2 class="mb-4 text-base font-bold text-forest-900">{{ $title }}</h2>
            @forelse($rows as $r)
                <div class="mb-3 last:mb-0">
                    <div class="mb-1 flex justify-between gap-3 text-sm"><span class="min-w-0 truncate text-ink/80">{{ $r['label'] }}</span><span class="shrink-0 font-semibold text-forest-900">{{ number_format($r['n']) }} <span class="font-normal text-ink/45">· {{ $r['pct'] }}%</span></span></div>
                    <div class="h-1.5 overflow-hidden rounded-full bg-mist-100"><div class="h-full rounded-full bg-gradient-to-r from-forest-700 to-leaf-500" style="width: {{ max(3, $r['pct']) }}%"></div></div>
                </div>
            @empty
                <p class="text-sm text-ink/50">{{ $title === 'Where visitors come from' ? 'Mostly direct visits so far.' : 'No data yet.' }}</p>
            @endforelse
        </section>
    @endforeach
</div>

<section class="card mt-8 overflow-hidden">
    <h2 class="border-b border-mist-200 px-5 py-4 text-base font-bold text-forest-900">Latest visits</h2>
    <table class="rtable w-full text-left text-sm">
        <thead class="bg-mist-50 text-xs uppercase tracking-wider text-ink/55"><tr><th class="px-4 py-2.5">Time</th><th class="px-4 py-2.5">Page</th><th class="px-4 py-2.5">Device</th><th class="px-4 py-2.5">Browser / OS</th><th class="px-4 py-2.5">From</th></tr></thead>
        <tbody class="divide-y divide-mist-200">
            @forelse($recent as $v)
                <tr>
                    <td data-label="Time" class="whitespace-nowrap px-4 py-2.5 text-ink/70">{{ $v->created_at->diffForHumans() }}</td>
                    <td data-label="Page" class="px-4 py-2.5 font-medium text-forest-900">{{ $v->path }}</td>
                    <td data-label="Device" class="px-4 py-2.5">{{ $v->device }}</td>
                    <td data-label="Browser / OS" class="px-4 py-2.5">{{ $v->browser }} · {{ $v->os }}</td>
                    <td data-label="From" class="px-4 py-2.5 text-ink/70">{{ $v->referrer ?? 'Direct' }}</td>
                </tr>
            @empty<tr><td colspan="5" class="px-4 py-10 text-center text-ink/50">No visits recorded yet.</td></tr>@endforelse
        </tbody>
    </table>
</section>
@endsection
