@extends('admin.layout')

@section('title', 'Large Inode Directories')
@push('head') @include('admin.inode._style') @endpush
@section('content')
@php use App\Services\Inode\InodeSettings as S; @endphp
<div class="ino card"><div class="card-body">
    <h5 class="mb-3">Large Inode Directories <small class="text-muted">· folders holding {{ number_format($threshold) }}+ entries directly</small></h5>
    @include('admin.inode._scanbar')
    @if(!$scan)
        <div class="ino-note warn">Run a full scan first; this page reads the latest scan.</div>
    @else
        <div class="ino-note mb-3">Based on scan #{{ $scan->id }} ({{ S::local($scan->finished_at) }}). A big folder is not automatically a problem and <b>none of these folders is assumed safe to delete</b>. Use Cleanup Recommendations for files that are known to be removable.</div>

        <h6>Laravel folders</h6>
        <div class="table-responsive mb-4">
            <table class="table table-bordered mb-0">
                <thead><tr><th class="text-left">Folder</th><th>Inodes (incl. sub folders)</th><th>Files</th><th>Disk</th><th class="text-left">What it is / care needed</th></tr></thead>
                <tbody>
                @foreach($laravel as $l)
                    <tr>
                        <td class="ino-path"><a href="{{ url('admin/inode/explorer?path=' . urlencode($l['path'])) }}">{{ $l['path'] }}/</a></td>
                        @if(!$l['exists'])<td colspan="3" class="text-muted">folder does not exist</td>
                        @elseif(!$l['scanned'])<td colspan="3" class="text-muted">not in the latest scan</td>
                        @else
                            <td><b>{{ number_format($l['inodes']) }}</b> @if($l['inodes'] >= $threshold * 5)<span class="badge badge-warning">large</span>@endif</td>
                            <td>{{ number_format($l['files']) }}</td><td>{{ S::bytes($l['size']) }}</td>
                        @endif
                        <td class="text-left">{{ $l['note'] }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <h6>All folders with many direct entries</h6>
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead><tr><th>#</th><th class="text-left">Folder</th><th>Files</th><th>Sub folders</th><th>Direct entries</th><th>Disk (direct files)</th><th></th></tr></thead>
                <tbody>
                @forelse($heavy as $i => $h)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td class="ino-path">{{ $h->path === '' ? '(project root)' : $h->path . '/' }}</td>
                        <td>{{ number_format($h->files) }}</td><td>{{ number_format($h->dirs) }}</td><td><b>{{ number_format($h->entries) }}</b></td><td>{{ S::bytes($h->size) }}</td>
                        <td><a class="btn btn-xs btn-outline-secondary" href="{{ url('admin/inode/explorer?path=' . urlencode($h->path)) }}">Browse</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">No folder reaches {{ number_format($threshold) }} entries. You can change the limit in Settings.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div></div>
@endsection
