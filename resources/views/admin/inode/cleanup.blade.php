@extends('admin.layout')

@section('title', 'Cleanup Recommendations')
@push('head') @include('admin.inode._style') @endpush
@section('content')
<div class="ino card"><div class="card-body">
    <h5 class="mb-3">Cleanup Recommendations</h5>
    <div class="ino-note mb-3">
        Only these fixed groups are ever offered: old logs, expired cache and sessions, temporary files, old backups, compiled views and debug captures.
        User uploads, application code, database files and <code>.env</code> are never listed and cannot be deleted from here. Every deletion asks for confirmation and is written to the audit log.
    </div>
    <div id="inoCleanMsg" style="display:none" class="mb-3"></div>
    <div id="inoCleanBody" class="text-muted">Checking the folders...</div>
</div></div>
@endsection
@push('scripts')
<script>
window.addEventListener('load', function () {
    var csrf = '{{ csrf_token() }}', body = document.getElementById('inoCleanBody'), msg = document.getElementById('inoCleanMsg');
    function note(text, cls) { msg.style.display = ''; msg.className = 'mb-3 ino-note ' + (cls || ''); msg.textContent = text; }
    function load() {
        body.innerHTML = 'Checking the folders...';
        fetch('{{ url('admin/inode/cleanup/data') }}', { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.json(); }).then(function (j) { body.innerHTML = j.html; })
            .catch(function () { body.textContent = 'Could not read the cleanup folders.'; });
    }
    function run(category, paths, label) {
        if (!confirm('Permanently delete ' + label + '?\n\nThis cannot be undone.')) return;
        var data = { category: category, confirm: 'yes' }; if (paths) data.paths = paths;
        fetch('{{ url('admin/inode/cleanup/run') }}', { method: 'POST', credentials: 'same-origin',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'Content-Type': 'application/json' }, body: JSON.stringify(data) })
            .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
            .then(function (x) { note(x.j.message || 'Done.', x.ok ? '' : 'bad'); load(); })
            .catch(function () { note('Request failed.', 'bad'); });
    }
    body.addEventListener('click', function (ev) {
        var t = ev.target.closest('button'); if (!t) return;
        var cat = t.getAttribute('data-cat');
        if (t.classList.contains('ino-del-all')) run(cat, null, 'ALL ' + t.getAttribute('data-count') + ' files of "' + t.getAttribute('data-title') + '"');
        if (t.classList.contains('ino-del-sel')) {
            var boxes = body.querySelectorAll('input.ino-pick[data-cat="' + cat + '"]:checked'), paths = [];
            boxes.forEach(function (b) { paths.push(b.value); });
            if (!paths.length) { note('Select at least one file first.', 'warn'); return; }
            run(cat, paths, paths.length + ' selected file(s)');
        }
    });
    body.addEventListener('change', function (ev) {
        if (ev.target.classList.contains('ino-pick-all')) body.querySelectorAll('input.ino-pick[data-cat="' + ev.target.getAttribute('data-cat') + '"]').forEach(function (b) { b.checked = ev.target.checked; });
    });
    load();
});
</script>
@endpush
