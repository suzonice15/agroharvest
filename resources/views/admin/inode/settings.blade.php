@extends('admin.layout')

@section('title', 'Inode Settings')
@push('head') @include('admin.inode._style') @endpush
@section('content')
@php $err = fn($f) => $errors->first($f) ? '<small class="text-danger">' . e($errors->first($f)) . '</small>' : ''; @endphp
<div class="ino card"><div class="card-body">
    <h5 class="mb-3">Inode Settings</h5>
    @include('admin.inode._scanbar')
    <form method="POST" action="{{ url('admin/inode/settings') }}">
        @csrf
        <div class="row">
            <div class="col-md-6">
                <h6>Hosting quota</h6>
                <div class="form-group"><label>Hosting inode limit (from cPanel)</label>
                    <input type="number" min="0" name="quota_limit" class="form-control" value="{{ old('quota_limit', $s['quota_limit']) }}">
                    <small class="text-muted">PHP cannot read your hosting quota. Enter the limit shown in cPanel (0 = not entered). It is used only for the percentage and "available" numbers.</small>{!! $err('quota_limit') !!}</div>
                <div class="form-group"><label>Warn when this project uses more than (% of quota)</label><input type="number" name="warn_percent" class="form-control" value="{{ old('warn_percent', $s['warn_percent']) }}">{!! $err('warn_percent') !!}</div>
                <div class="form-group"><label>"Large directory" means this many direct entries</label><input type="number" name="large_threshold" class="form-control" value="{{ old('large_threshold', $s['large_threshold']) }}">{!! $err('large_threshold') !!}</div>

                <h6 class="mt-4">Cleanup rules</h6>
                <div class="form-row">
                    <div class="form-group col-md-4"><label>Logs older than (days)</label><input type="number" name="log_days" class="form-control" value="{{ old('log_days', $s['log_days']) }}">{!! $err('log_days') !!}</div>
                    <div class="form-group col-md-4"><label>Temp files older than (days)</label><input type="number" name="temp_days" class="form-control" value="{{ old('temp_days', $s['temp_days']) }}">{!! $err('temp_days') !!}</div>
                    <div class="form-group col-md-4"><label>Backups older than (days)</label><input type="number" name="backup_days" class="form-control" value="{{ old('backup_days', $s['backup_days']) }}">{!! $err('backup_days') !!}</div>
                </div>
            </div>
            <div class="col-md-6">
                <h6>Automatic scans</h6>
                <div class="form-group"><label><input type="checkbox" name="schedule_enabled" value="1" {{ old('schedule_enabled', $s['schedule_enabled']) ? 'checked' : '' }}> Run a full scan automatically</label>
                    <div class="ino-note warn mt-1">Needs the Laravel scheduler cron on the hosting: <code>* * * * * php {{ base_path('artisan') }} schedule:run</code> (the same cron the site checker uses).</div></div>
                <div class="form-row">
                    <div class="form-group col-md-6"><label>Frequency</label>
                        <select name="schedule_frequency" class="form-control">@foreach(['hourly' => 'Every hour', 'daily' => 'Daily', 'weekly' => 'Weekly'] as $k => $l)<option value="{{ $k }}" {{ old('schedule_frequency', $s['schedule_frequency']) === $k ? 'selected' : '' }}>{{ $l }}</option>@endforeach</select></div>
                    <div class="form-group col-md-6"><label>Time (Dhaka, daily / weekly)</label><input type="time" name="schedule_time" class="form-control" value="{{ old('schedule_time', $s['schedule_time']) }}">{!! $err('schedule_time') !!}</div>
                </div>

                <h6 class="mt-4">Scanner</h6>
                <div class="form-group"><label>Shell commands (du / find / df)</label>
                    <select name="shell_mode" class="form-control"><option value="auto" {{ $s['shell_mode'] === 'auto' ? 'selected' : '' }}>Use when the hosting allows</option><option value="off" {{ $s['shell_mode'] === 'off' ? 'selected' : '' }}>Never use (PHP only)</option></select>
                    <small class="text-muted">Detected now: exec {{ $shell['exec'] ? 'allowed' : 'not allowed' }}, du {{ $shell['du'] ? 'yes' : 'no' }}, find {{ $shell['find'] ? 'yes' : 'no' }}, df {{ $shell['df'] ? 'yes' : 'no' }}. {{ $shell['reason'] }}</small></div>
                <div class="form-group"><label>Keep folder details of the last N scans</label><input type="number" name="keep_scans" class="form-control" value="{{ old('keep_scans', $s['keep_scans']) }}">{!! $err('keep_scans') !!}</div>
                <div class="form-group"><label>Folders to skip (one per line, relative to the project)</label>
                    <textarea name="excluded" rows="3" class="form-control" placeholder="storage/app/huge-folder">{{ old('excluded', $s['excluded']) }}</textarea>{!! $err('excluded') !!}</div>
                <div class="ino-note">Background scanning: queue driver is <b>{{ $queue }}</b>. {{ $queue === 'sync' ? 'The scan runs while a page is open (AJAX) and the scheduler cron finishes it otherwise. Set QUEUE_CONNECTION=database/redis with a worker to use real queue jobs.' : 'Scans are also pushed to the queue worker.' }}</div>
            </div>
        </div>
        <button class="btn btn-primary mt-3">Save settings</button>
    </form>
</div></div>
@endsection
