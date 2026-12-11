@php use App\Services\Inode\InodeSettings as S; @endphp
@foreach($items as $key => $it)
    @php $c = $it['cat']; $r = $it['res']; @endphp
    <div class="ino-card mb-3">
        <div class="d-flex flex-wrap justify-content-between align-items-start" style="gap:10px">
            <div>
                <b>{{ $c['title'] }}</b>
                <span class="badge badge-{{ $c['risk'] === 'low' ? 'success' : 'warning' }}">{{ $c['risk'] === 'low' ? 'Low risk' : 'Review first' }}</span>
                <div class="text-muted" style="font-size:13px">{{ $c['desc'] }}</div>
            </div>
            <div class="text-right">
                <div><b>{{ number_format($r['count']) }}</b> files · {{ S::bytes($r['size']) }}@if($r['partial']) <span class="badge badge-warning" title="Time limit reached; more may exist">partial</span>@endif</div>
                @if($canRun && $r['count'] > 0)
                    <button type="button" class="btn btn-sm btn-danger mt-1 ino-del-all" data-cat="{{ $key }}" data-count="{{ number_format($r['count']) }}" data-title="{{ $c['title'] }}">Delete all {{ number_format($r['count']) }}</button>
                @endif
            </div>
        </div>
        @if($r['count'] > 0)
            <details class="mt-2">
                <summary class="ino-tab-link">Show files (first {{ count($r['sample']) }})</summary>
                <div class="table-responsive mt-2" style="max-height:320px;overflow:auto">
                    <table class="table table-sm table-bordered mb-1" style="font-size:13px">
                        <thead><tr>@if($canRun)<th style="width:30px"><input type="checkbox" class="ino-pick-all" data-cat="{{ $key }}"></th>@endif<th class="text-left">File</th><th>Size</th><th>Modified</th></tr></thead>
                        <tbody>
                        @foreach($r['sample'] as $f)
                            <tr>@if($canRun)<td><input type="checkbox" class="ino-pick" data-cat="{{ $key }}" value="{{ $f['path'] }}"></td>@endif
                                <td class="ino-path">{{ $f['path'] }}</td><td>{{ S::bytes($f['size']) }}</td><td>{{ date('d M Y, h:i A', $f['mtime']) }}</td></tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                @if($canRun)<button type="button" class="btn btn-sm btn-outline-danger ino-del-sel" data-cat="{{ $key }}">Delete selected</button>@endif
            </details>
        @else
            <div class="text-muted mt-1" style="font-size:13px">Nothing to clean here.</div>
        @endif
    </div>
@endforeach
