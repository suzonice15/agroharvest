@extends('admin.layout')

@section('title', 'File Explorer')
@push('head') @include('admin.inode._style') @endpush
@section('content')
@php
    use App\Services\Inode\InodeSettings as S;
    $q = fn(array $over = []) => url('admin/inode/explorer') . '?' . http_build_query(array_filter(array_merge(request()->except('page'), $over), fn($v) => $v !== null && $v !== ''));
    $nextDir = fn($col) => ($opt['sort'] === $col && $opt['dir'] === 'asc') ? 'desc' : 'asc';
@endphp
<div class="ino card"><div class="card-body">
    <h5 class="mb-3">File Explorer <small class="text-muted">· read-only, names / sizes / dates only</small></h5>
    @include('admin.inode._scanbar', ['scopeFolder' => $path])
    @if($error)<div class="alert alert-warning py-2">{{ $error }}</div>@endif

    <nav class="mb-2" style="font-size:14px">
        @foreach($crumbs as $c)<a href="{{ url('admin/inode/explorer?path=' . urlencode($c['path'])) }}">{{ $c['name'] }}</a>@if(!$loop->last) / @endif @endforeach
        @if($parent !== null) · <a href="{{ url('admin/inode/explorer?path=' . urlencode($parent)) }}">Up</a>@endif
    </nav>

    <form method="GET" class="form-row mb-2">
        <input type="hidden" name="path" value="{{ $path }}">
        <div class="col-12 col-md-4 mb-2"><input type="text" name="q" value="{{ $opt['q'] }}" class="form-control" placeholder="Search file name (this folder and below)"></div>
        <div class="col-6 col-md-2 mb-2"><input type="text" name="ext" value="{{ $opt['ext'] }}" class="form-control" placeholder="Extension e.g. log"></div>
        <div class="col-6 col-md-2 mb-2">
            <select name="only" class="form-control">
                @foreach(['all' => 'All items', 'folders' => 'Folders only', 'files' => 'Files only', 'empty' => 'Empty folders', 'temp' => 'Temp / cache files'] as $k => $l)
                    <option value="{{ $k }}" {{ $opt['only'] === $k ? 'selected' : '' }}>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-2 mb-2">
            <select name="sort" class="form-control">
                <option value="name" {{ $opt['sort'] === 'name' ? 'selected' : '' }}>Sort: Name</option>
                <option value="size" {{ $opt['sort'] === 'size' ? 'selected' : '' }}>Sort: Size</option>
                <option value="mtime" {{ $opt['sort'] === 'mtime' ? 'selected' : '' }}>Sort: Modified</option>
            </select>
        </div>
        <div class="col-6 col-md-1 mb-2">
            <select name="dir" class="form-control"><option value="asc" {{ $opt['dir'] === 'asc' ? 'selected' : '' }}>Asc</option><option value="desc" {{ $opt['dir'] === 'desc' ? 'selected' : '' }}>Desc</option></select>
        </div>
        <div class="col-12 col-md-1 mb-2"><button class="btn btn-primary btn-block">Go</button></div>
    </form>

    <div class="d-flex flex-wrap align-items-center mb-2" style="gap:10px">
        <button type="button" class="btn btn-sm btn-outline-secondary" id="inoQuick" data-path="{{ $path }}">Count everything in this folder</button>
        <span id="inoQuickOut" class="text-muted" style="font-size:13px"></span>
    </div>
    @if($res['partial'])
        <div class="ino-note warn mb-2">{{ $res['searched'] ? 'Search stopped early (time / result limit). Narrow the folder or the name for complete results.' : 'This folder has more than ' . number_format(\App\Services\Inode\FileBrowser::MAX_ENTRIES) . ' entries; only the first ' . number_format(\App\Services\Inode\FileBrowser::MAX_ENTRIES) . ' are listed. Use search or filters.' }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover mb-0">
            <thead><tr>
                <th class="text-left"><a href="{{ $q(['sort' => 'name', 'dir' => $nextDir('name')]) }}">Name</a></th><th>Type</th>
                <th>Items inside</th>
                <th><a href="{{ $q(['sort' => 'size', 'dir' => $nextDir('size')]) }}">Size</a></th>
                <th><a href="{{ $q(['sort' => 'mtime', 'dir' => $nextDir('mtime')]) }}">Modified</a></th><th>Note</th>
            </tr></thead>
            <tbody>
            @forelse($paged as $e)
                <tr>
                    <td class="ino-path">
                        @if($e['dir'] && !$e['link'])<a href="{{ url('admin/inode/explorer?path=' . urlencode($e['path'])) }}">{{ $e['name'] }}</a>
                        @else{{ $e['name'] }}@endif
                        @if($res['searched'])<br><small class="text-muted">{{ dirname($e['path']) === '.' ? '' : dirname($e['path']) }}</small>@endif
                    </td>
                    <td>{{ $e['link'] ? 'Link' : ($e['dir'] ? 'Folder' : (pathinfo($e['name'], PATHINFO_EXTENSION) ?: 'File')) }}</td>
                    <td>@if(isset($e['counts']) && $e['counts']['files'] !== null){{ number_format($e['counts']['files']) }} files, {{ number_format($e['counts']['dirs']) }} folders{{ $e['counts']['capped'] ? '+' : '' }}@else - @endif</td>
                    <td>{{ $e['dir'] ? '-' : S::bytes($e['size']) }}</td>
                    <td>{{ date('d M Y, h:i A', $e['mtime']) }}</td>
                    <td>
                        @if($e['dir'] && isset($e['counts']) && $e['counts']['files'] === 0 && $e['counts']['dirs'] === 0)<span class="badge badge-secondary">Empty</span>@endif
                        @if($e['kind'] === 'temp')<span class="badge badge-warning">Temporary</span>@elseif($e['kind'] === 'cache')<span class="badge badge-info">Cache</span>@elseif($e['kind'] === 'log')<span class="badge badge-dark">Log</span>@elseif($e['kind'] === 'session')<span class="badge badge-light border">Session</span>@endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted">Nothing found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $paged->links() }}</div>
    <small class="text-muted">Deleting is done only from <a href="{{ url('admin/inode/cleanup') }}">Cleanup Recommendations</a>, where every file is checked first.</small>
</div></div>
@endsection
@push('scripts')
<script>
window.addEventListener('load', function () {
    var b = document.getElementById('inoQuick'); if (!b) return;
    b.addEventListener('click', function () {
        var out = document.getElementById('inoQuickOut'); out.textContent = 'Counting...'; b.disabled = true;
        fetch('{{ url('admin/inode/explorer/quick') }}', { method: 'POST', credentials: 'same-origin',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json', 'Content-Type': 'application/json' },
            body: JSON.stringify({ path: b.getAttribute('data-path') }) })
            .then(function (r) { return r.json(); }).then(function (j) {
                b.disabled = false;
                out.textContent = j.ok ? j.files + ' files, ' + j.dirs + ' folders, ' + j.inodes + ' inodes, ' + j.size + (j.partial ? ' (partial: time limit reached)' : '') + ' · via ' + j.method : (j.message || 'Failed');
            }).catch(function () { b.disabled = false; out.textContent = 'Request failed.'; });
    });
});
</script>
@endpush
