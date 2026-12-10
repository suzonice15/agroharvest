@php $g = config('admin_guide.'.$key); @endphp
@if($g)
<details class="card group mb-6 overflow-hidden" @if($open ?? false) open @endif>
    <summary class="flex cursor-pointer list-none items-center gap-3 px-5 py-3.5 text-sm font-semibold text-forest-900 hover:bg-mist-50">
        <span class="grid h-8 w-8 place-items-center rounded-full bg-gold-300/40 text-gold-500"><x-admin.icon name="info" class="h-4 w-4" /></span>
        How to use this page
        <span class="ml-auto text-xs font-medium text-ink/45 group-open:hidden">Show</span><span class="ml-auto hidden text-xs font-medium text-ink/45 group-open:inline">Hide</span>
    </summary>
    <div class="grid gap-6 border-t border-mist-200 bg-mist-50/60 p-5 text-sm md:grid-cols-2">
        <div>
            <p class="mb-1 text-xs font-bold uppercase tracking-[0.16em] text-leaf-600">Where it appears on the website</p>
            <p class="text-ink/80">{{ $g['where'] }}@if(!empty($g['url'])) <a href="{{ route($g['url']) }}" target="_blank" rel="noopener" class="font-semibold text-forest-700 underline">Open page ↗</a>@endif</p>
            @if(!empty($g['tips']))
                <p class="mb-1 mt-4 text-xs font-bold uppercase tracking-[0.16em] text-leaf-600">Good to know</p>
                <ul class="list-disc space-y-1 pl-5 text-ink/75">@foreach($g['tips'] as $t)<li>{{ $t }}</li>@endforeach</ul>
            @endif
        </div>
        <div>
            <p class="mb-1 text-xs font-bold uppercase tracking-[0.16em] text-leaf-600">How to enter the data</p>
            <ol class="list-decimal space-y-1 pl-5 text-ink/80">@foreach($g['steps'] as $s)<li>{{ $s }}</li>@endforeach</ol>
        </div>
    </div>
</details>
@endif
