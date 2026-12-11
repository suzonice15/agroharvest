@extends('admin.layout')

@section('title', 'Scan History')
@push('head') @include('admin.inode._style') @endpush
@section('content')
@php use App\Services\Inode\InodeSettings as S; @endphp
<div class="ino card"><div class="card-body">
    <h5 class="mb-3">Scan History</h5>
    @include('admin.inode._scanbar')
    <div class="table-responsive">
        <table class="table table-bordered table-hover mb-0">
            <thead><tr><th>#</th><th class="text-left">Folder</th><th>Status</th><th>Started</th><th>Finished</th><th>Inodes</th><th>Files</th><th>Disk</th><th>By</th><th></th></tr></thead>
            <tbody>
            @forelse($scans as $s)
                <tr>
                    <td>{{ $s->id }}</td><td class="ino-path">{{ $s->scope ?: '(whole project)' }}</td>
                    <td><span class="badge badge-{{ ['completed' => 'success', 'running' => 'primary', 'queued' => 'primary', 'cancelled' => 'secondary', 'failed' => 'danger'][$s->status] ?? 'light' }}">{{ ucfirst($s->status) }}</span>
                        @if($s->message)<br><small class="text-muted">{{ $s->message }}</small>@endif</td>
                    <td>{{ S::local($s->started_at) }}</td><td>{{ S::local($s->finished_at) }}</td>
                    <td>{{ number_format($s->inodes) }}</td><td>{{ number_format($s->total_files) }}</td><td>{{ S::bytes($s->total_size) }}</td>
                    <td>{{ $s->trigger_by }}</td>
                    <td>@if($s->status === 'completed')<a class="btn btn-xs btn-outline-primary" href="{{ url('admin/inode/analysis?scan=' . $s->id . '&path=' . urlencode($s->scope)) }}">Analyse</a>@endif</td>
                </tr>
            @empty
                <tr><td colspan="10" class="text-center text-muted">No scans yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $scans->links() }}</div>

    <h5 class="mt-4 mb-3">Audit Log <small class="text-muted">· scans, cancellations, cleanups and settings changes</small></h5>
    <div class="table-responsive">
        <table class="table table-bordered table-sm mb-0">
            <thead><tr><th>Time</th><th>User</th><th>Action</th><th class="text-left">Target</th><th class="text-left">Details</th><th>IP</th></tr></thead>
            <tbody>
            @forelse($audit as $a)
                <tr><td>{{ S::local($a->created_at) }}</td><td>{{ $a->user_name ?: ($a->user_id ? '#' . $a->user_id : 'system') }}</td><td>{{ $a->action }}</td>
                    <td class="ino-path">{{ $a->target }}</td><td class="ino-path" style="font-size:12px">{{ \Illuminate\Support\Str::limit((string) $a->details, 300) }}</td><td>{{ $a->ip }}</td></tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted">No actions recorded yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $audit->links() }}</div>
</div></div>
@endsection
