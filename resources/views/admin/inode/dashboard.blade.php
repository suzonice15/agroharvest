@extends('admin.layout')

@section('title', 'Inode Dashboard')
@push('head') @include('admin.inode._style') @endpush
@section('content')
@php use App\Services\Inode\InodeSettings as S; @endphp
<div class="ino card"><div class="card-body">
    <h5 class="mb-3">Inode Dashboard <small class="text-muted">· counted from your project folder, not from dummy data</small></h5>
    @include('admin.inode._scanbar')

    @if(!$scan)
        <div class="ino-note warn">No finished full scan yet. Press <b>Full Project Scan</b> to count the files and folders of this project.</div>
    @else
        @php
            $used = $scan->inodes;
            $pct = $quota > 0 ? round($used * 100 / $quota, 1) : null;
            $cls = $pct !== null && $pct >= 95 ? 'danger' : ($pct !== null && $pct >= $warn ? 'warn' : '');
        @endphp
        <div class="row">
            <div class="col-6 col-md-3 mb-3"><div class="ino-card"><div class="lbl">Used inodes (project scan)</div><div class="val">{{ number_format($used) }}</div><div class="sub">files + folders + links found</div></div></div>
            <div class="col-6 col-md-3 mb-3"><div class="ino-card"><div class="lbl">Available inodes</div>
                <div class="val">{{ $quota > 0 ? number_format(max(0, $quota - $used)) : 'N/A' }}</div>
                <div class="sub">{{ $quota > 0 ? 'quota ' . number_format($quota) . ' − scanned project' : 'enter your hosting inode limit in Settings' }}</div></div></div>
            <div class="col-6 col-md-3 mb-3"><div class="ino-card"><div class="lbl">Inode usage %</div>
                <div class="val">{{ $pct !== null ? $pct . '%' : 'N/A' }}</div>
                @if($pct !== null)<div class="ino-bar mt-1 {{ $cls }}"><span style="width:{{ min(100, $pct) }}%"></span></div>@endif
                <div class="sub">{{ $pct !== null ? 'of hosting quota used by this project' : 'needs a quota in Settings' }}</div></div></div>
            <div class="col-6 col-md-3 mb-3"><div class="ino-card"><div class="lbl">Last scan</div><div class="val" style="font-size:18px">{{ S::local($scan->finished_at) }}</div><div class="sub">scan #{{ $scan->id }} · {{ $scan->trigger_by }}</div></div></div>
            <div class="col-6 col-md-3 mb-3"><div class="ino-card"><div class="lbl">Total files</div><div class="val">{{ number_format($scan->total_files) }}</div></div></div>
            <div class="col-6 col-md-3 mb-3"><div class="ino-card"><div class="lbl">Total directories</div><div class="val">{{ number_format($scan->total_dirs + 1) }}</div></div></div>
            <div class="col-6 col-md-3 mb-3"><div class="ino-card"><div class="lbl">Disk usage (files)</div><div class="val">{{ S::bytes($scan->total_size) }}</div></div></div>
            <div class="col-6 col-md-3 mb-3"><div class="ino-card"><div class="lbl">Symbolic links</div><div class="val">{{ number_format($scan->total_links) }}</div><div class="sub">counted, never followed</div></div></div>
        </div>
        @if($pct !== null && $pct >= $warn)
            <div class="ino-note {{ $pct >= 95 ? 'bad' : 'warn' }} mb-3">This project alone uses {{ $pct }}% of the inode limit you entered. Check <a href="{{ url('admin/inode/cleanup') }}">Cleanup Recommendations</a>.</div>
        @endif
        @if($scan->errors)<div class="ino-note warn mb-3">{{ $scan->errors }} folder(s) could not be read (hosting permission or very long path), so their contents are not counted.</div>@endif
    @endif

    <div class="row">
        <div class="col-md-6 mb-3"><div class="ino-card">
            <div class="lbl mb-1">Hosting quota vs scanned project</div>
            @if($quota > 0)
                <div>Quota entered in Settings: <b>{{ number_format($quota) }}</b> inodes. The hosting counts everything in your account (mail, other sites, backups); this scan counts only <b>this project folder</b>, so the real account usage may be higher.</div>
            @else
                <div class="text-muted">The hosting inode quota cannot be read by PHP. Copy the limit from cPanel ("Inodes" in the statistics panel) into <a href="{{ url('admin/inode/settings') }}">Settings</a> to see usage percentages.</div>
            @endif
            <hr class="my-2">
            <div class="lbl mb-1">Server filesystem (df -i)</div>
            @if($fs)
                <div>{{ number_format($fs['used']) }} used of {{ number_format($fs['total']) }} ({{ round($fs['used'] * 100 / $fs['total'], 1) }}%) on <code>{{ $fs['mount'] }}</code>.
                    <span class="text-muted">This is the whole server disk, not your hosting account quota.</span></div>
            @else
                <div class="text-muted">Not available: {{ $shell['reason'] ?: 'df is not allowed on this hosting.' }}</div>
            @endif
        </div></div>
        <div class="col-md-6 mb-3"><div class="ino-card">
            <div class="lbl mb-1">Top folders by inodes</div>
            @if($top)<div class="ino-chart"><canvas id="inoTop"></canvas></div>@else<div class="text-muted">Run a full scan to see the chart.</div>@endif
        </div></div>
        <div class="col-12 mb-3"><div class="ino-card">
            <div class="lbl mb-1">Inode usage over time (finished full scans)</div>
            @if($trend->count() > 1)<div class="ino-chart"><canvas id="inoTrend"></canvas></div>@else<div class="text-muted">At least two finished full scans are needed. Scheduled scans (Settings) build this history automatically.</div>@endif
        </div></div>
    </div>
</div></div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
<script>
window.addEventListener('load', function () {
    if (typeof Chart === 'undefined') return;
    @if($top)
    new Chart(document.getElementById('inoTop'), { type: 'doughnut',
        data: { labels: {!! json_encode(array_column($top, 'name')) !!}, datasets: [{ data: {!! json_encode(array_column($top, 'inodes')) !!},
            backgroundColor: ['#4f6bd8','#10b981','#f59e0b','#ef4444','#8b5cf6','#06b6d4','#ec4899','#64748b'] }] },
        options: { maintainAspectRatio: false, legend: { position: 'right' } } });
    @endif
    @if($trend->count() > 1)
    new Chart(document.getElementById('inoTrend'), { type: 'line',
        data: { labels: {!! json_encode($trend->map(fn($t) => \App\Services\Inode\InodeSettings::local($t->finished_at, 'd M H:i'))->all()) !!},
            datasets: [{ label: 'Inodes', data: {!! json_encode($trend->map(fn($t) => $t->inodes)->all()) !!}, borderColor: '#4f6bd8', backgroundColor: 'rgba(79,107,216,.12)', fill: true, lineTension: .2 }] },
        options: { maintainAspectRatio: false, legend: { display: false } } });
    @endif
});
</script>
@endpush
