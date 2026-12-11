@extends('admin.layout')

@section('title', 'Unused Images')
@push('head') @include('admin.inode._style')
<style>.ino-img-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:12px}.ino-img{border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;background:#fff;font-size:12px}.ino-img .th{height:130px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;overflow:hidden;position:relative}.ino-img .th img{max-width:100%;max-height:130px;object-fit:contain}.ino-img .th input{position:absolute;top:6px;left:6px;transform:scale(1.3)}.ino-img .bd{padding:6px 8px;word-break:break-all}</style>
@endpush
@section('content')
<div class="ino card"><div class="card-body">
    <h5 class="mb-3">Unused Images <small class="text-muted">· upload folders: public/uploads and storage/app/public/uploads</small></h5>
    <div class="ino-note mb-3">
        An image is "unused" when its file name appears nowhere in the database (products, gallery, sliders, pages, settings, orders...) or in the code.
        Images changed in the last 24 hours are never listed. Check the preview before deleting. <b>Deleted images cannot be restored.</b>
    </div>
    <div id="inoUMsg" style="display:none" class="mb-3"></div>
    <div id="inoUBody" class="text-muted">Checking every image against the database and code (can take a few seconds)...</div>
</div></div>
@endsection
@push('scripts')
<script>
window.addEventListener('load', function () {
    var csrf = '{{ csrf_token() }}', body = document.getElementById('inoUBody'), msg = document.getElementById('inoUMsg'), page = 1;
    function note(t, c) { msg.style.display = ''; msg.className = 'mb-3 ino-note ' + (c || ''); msg.textContent = t; }
    function load(fresh) {
        body.innerHTML = 'Checking...';
        fetch('{{ url('admin/inode/unused/data') }}?page=' + page + (fresh ? '&fresh=1' : ''), { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.json(); }).then(function (j) { body.innerHTML = j.html; })
            .catch(function () { body.textContent = 'Could not check the images.'; });
    }
    function del(paths) {
        if (!paths.length) { note('Select at least one image first.', 'warn'); return; }
        if (!confirm('Permanently delete ' + paths.length + ' image(s)?\n\nThis cannot be undone.')) return;
        fetch('{{ url('admin/inode/unused/delete') }}', { method: 'POST', credentials: 'same-origin',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'Content-Type': 'application/json' }, body: JSON.stringify({ paths: paths, confirm: 'yes' }) })
            .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
            .then(function (x) { note(x.j.message || 'Done.', x.ok ? '' : 'bad'); load(false); })
            .catch(function () { note('Request failed.', 'bad'); });
    }
    body.addEventListener('click', function (ev) {
        var t = ev.target.closest('[data-act]'); if (!t) return;
        var a = t.getAttribute('data-act');
        if (a === 'rescan') load(true);
        if (a === 'page') { page = parseInt(t.getAttribute('data-page'), 10); load(false); }
        if (a === 'del') { var p = []; body.querySelectorAll('input.ino-pick:checked').forEach(function (b) { p.push(b.value); }); del(p); }
        if (a === 'all') body.querySelectorAll('input.ino-pick').forEach(function (b) { b.checked = true; });
        if (a === 'none') body.querySelectorAll('input.ino-pick').forEach(function (b) { b.checked = false; });
    });
    load(false);
});
</script>
@endpush
