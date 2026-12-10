@php $max = max(1, collect($daily)->max('views')); $n = count($daily); @endphp
<div class="flex items-center gap-4 text-xs text-ink/60">
    <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-forest-800"></span>Unique visitors</span>
    <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-gold-400"></span>Page views</span>
</div>
<div class="mt-4 flex h-44 items-end gap-1 sm:gap-1.5" role="img" aria-label="Daily visitors and page views">
    @foreach($daily as $d)
        <div class="group relative flex h-full min-w-0 flex-1 items-end justify-center gap-px" title="{{ $d['date']->format('M j') }}: {{ $d['visitors'] }} visitors, {{ $d['views'] }} page views">
            <div class="w-1/2 max-w-3 rounded-t bg-forest-800 transition group-hover:bg-forest-700" style="height: {{ max($d['visitors'] ? 3 : 0, round($d['visitors'] / $max * 100)) }}%"></div>
            <div class="w-1/2 max-w-3 rounded-t bg-gold-400 transition group-hover:bg-gold-300" style="height: {{ max($d['views'] ? 3 : 0, round($d['views'] / $max * 100)) }}%"></div>
        </div>
    @endforeach
</div>
<div class="mt-2 flex gap-1 sm:gap-1.5 text-[10px] text-ink/45">
    @foreach($daily as $i => $d)<span class="min-w-0 flex-1 truncate text-center {{ $i % max(1, intdiv($n, 7)) ? 'invisible' : '' }}">{{ $d['date']->format($n > 14 ? 'j M' : 'D j') }}</span>@endforeach
</div>
@if(collect($daily)->sum('views') === 0)<p class="mt-3 text-center text-sm text-ink/50">No visits recorded yet — open the public website and numbers will appear here.</p>@endif
