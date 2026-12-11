@extends('admin.layout')

@section('title', 'Folder Analysis')
@push('head') @include('admin.inode._style') @endpush
@section('content')
@php use App\Services\Inode\InodeSettings as S; @endphp
<div class="ino card"><div class="card-body">
    <h5 class="mb-3">Folder Analysis <small class="text-muted">· sorted by highest inode usage</small></h5>
    @include('admin.inode._scanbar', ['scopeFolder' => $base])

    @if(!$scan)
        <div class="ino-note warn">No finished scan yet. Run a scan first.</div>
    @else
        <form method="GET" class="form-inline mb-2" style="gap:8px">
            <input type="hidden" name="path" value="{{ $base }}">
            <label class="mr-1">Scan</label>
            <select name="scan" class="form-control" onchange="this.form.submit()">
                @foreach($scans as $s)
                    <option value="{{ $s->id }}" {{ $s->id == $scan->id ? 'selected' : '' }}>#{{ $s->id }} · {{ $s->scope ?: 'whole project' }} · {{ S::local($s->finished_at, 'd M, h:i A') }}</option>
                @endforeach
            </select>
        </form>
        <nav class="mb-2" style="font-size:14px">
            @foreach($crumbs as $c)
                @if($scan->scope !== '' && $c['path'] !== '' && strlen($c['path']) < strlen($scan->scope) ) @continue @endif
                <a href="{{ url('admin/inode/analysis?scan=' . $scan->id . '&path=' . urlencode($c['path'])) }}">{{ $c['name'] }}</a>@if(!$loop->last) / @endif
            @endforeach
            · <a href="{{ url('admin/inode/explorer?path=' . urlencode($base)) }}">open in File Explorer</a>
        </nav>
        @php $tot = $data['total']; $totInodes = $tot['files'] + $tot['dirs'] + $tot['links'] + 1; @endphp
        <div class="ino-note mb-3">
            This folder: <b>{{ number_format($totInodes) }}</b> inodes · {{ number_format($tot['files']) }} files · {{ number_format($tot['dirs']) }} sub folders · {{ S::bytes($tot['size']) }}
            @if($quota > 0) · <b>{{ round($totInodes * 100 / $quota, 2) }}%</b> of your hosting quota @endif
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead><tr><th style="width:36px"></th><th class="text-left">Folder</th><th>Files</th><th>Sub folders</th><th>Total inodes</th><th>Disk usage</th><th style="min-width:140px">Share of this folder</th><th></th></tr></thead>
                <tbody>
                @if($data['own']['files'] + $data['own']['links'] > 0 && $paged->currentPage() == 1)
                    <tr class="text-muted"><td></td><td class="ino-path"><i>(files directly in this folder)</i></td><td>{{ number_format($data['own']['files']) }}</td><td>-</td><td>{{ number_format($data['own']['files'] + $data['own']['links']) }}</td><td>{{ S::bytes($data['own']['size']) }}</td><td></td><td></td></tr>
                @endif
                @forelse($paged as $r)
                    @php $share = round($r['inodes'] * 100 / max(1, $totInodes), 1); @endphp
                    <tr data-path="{{ $r['path'] }}">
                        <td>@if($r['dirs'] > 0)<span class="ino-tab-link ino-expand" title="Expand"></span>@endif</td>
                        <td class="ino-path"><a href="{{ url('admin/inode/analysis?scan=' . $scan->id . '&path=' . urlencode($r['path'])) }}">{{ $r['name'] }}</a></td>
                        <td>{{ number_format($r['files']) }}</td>
                        <td>{{ number_format($r['dirs']) }}</td>
                        <td><b>{{ number_format($r['inodes']) }}</b></td>
                        <td>{{ S::bytes($r['size']) }}</td>
                        <td><div class="ino-bar {{ $share >= 50 ? 'danger' : ($share >= 25 ? 'warn' : '') }}"><span style="width:{{ min(100, $share) }}%"></span></div><small>{{ $share }}%</small></td>
                        <td><a class="btn btn-xs btn-outline-secondary" href="{{ url('admin/inode/explorer?path=' . urlencode($r['path'])) }}">Browse</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted">No sub folders in this folder.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $paged->links() }}</div>
    @endif
</div></div>
@endsection
@push('scripts')
@if($scan)
<script>
window.addEventListener('load', function () {
    document.querySelectorAll('.ino-expand').forEach(function (el) {
        el.addEventListener('click', function () {
            var tr = el.closest('tr'), next = tr.nextElementSibling;
            if (next && next.classList.contains('ino-child')) { next.remove(); el.innerHTML = ''; return; }
            el.innerHTML = '';
            fetch('{{ url('admin/inode/analysis/children') }}?scan={{ $scan->id }}&path=' + encodeURIComponent(tr.getAttribute('data-path')), { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
                .then(function (r) { return r.json(); }).then(function (j) {
                    var row = document.createElement('tr'); row.className = 'ino-child';
                    row.innerHTML = '<td></td><td colspan="7" style="padding:0">' + j.html + '</td>';
                    tr.parentNode.insertBefore(row, tr.nextSibling);
                    el.innerHTML = '';
                }).catch(function () { el.innerHTML = ''; });
        });
    });
});
</script>
@endif
@endpush
