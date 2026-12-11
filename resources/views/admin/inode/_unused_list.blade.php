@php use App\Services\Inode\InodeSettings as S; $webPath = fn ($p) => str_starts_with($p, 'storage/app/public/') ? 'storage/'.substr($p, 19) : substr($p, 7); @endphp
<div class="d-flex flex-wrap align-items-center justify-content-between mb-3" style="gap:10px">
    <div><b>{{ number_format(count($res['list'])) }}</b> unused of {{ number_format($res['total']) }} images · <b>{{ S::bytes($res['bytes']) }}</b> can be freed · {{ number_format($res['used']) }} are in use
        <small class="text-muted">· checked {{ \Carbon\Carbon::createFromTimestamp($res['at'], 'Asia/Dhaka')->format('h:i A') }}</small></div>
    <div>
        <button type="button" class="btn btn-sm btn-outline-secondary" data-act="rescan">Scan again</button>
        @if($canRun && count($res['list']))
            <button type="button" class="btn btn-sm btn-outline-primary" data-act="all">Select this page</button>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-act="none">Clear</button>
            <button type="button" class="btn btn-sm btn-danger" data-act="del">Delete selected</button>
        @endif
    </div>
</div>
@if(!count($res['list']))
    <div class="ino-note">Every uploaded image is in use.</div>
@else
    <div class="ino-img-grid">
        @foreach($rows as $r)
            <div class="ino-img">
                <div class="th">@if($canRun)<input type="checkbox" class="ino-pick" value="{{ $r['path'] }}">@endif
                    <a href="{{ asset($webPath($r['path'])) }}" target="_blank"><img loading="lazy" src="{{ asset($webPath($r['path'])) }}" alt=""></a></div>
                <div class="bd"><b>{{ basename($r['path']) }}</b><br><span class="text-muted">{{ dirname($r['path']) }}</span><br>
                    {{ S::bytes($r['size']) }} · {{ date('d M Y', $r['mtime']) }}
                    @if($r['note'])<br><span class="badge badge-warning">{{ $r['note'] }}</span>@endif</div>
            </div>
        @endforeach
    </div>
    @if($pages > 1)
        <div class="mt-3 d-flex flex-wrap" style="gap:6px">
            @for($i = 1; $i <= $pages; $i++)<button type="button" class="btn btn-sm {{ $i == $page ? 'btn-primary' : 'btn-outline-secondary' }}" data-act="page" data-page="{{ $i }}">{{ $i }}</button>@endfor
        </div>
    @endif
@endif
