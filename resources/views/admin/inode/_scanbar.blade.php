{{-- Scan buttons + progress. Needs $active, $canScan, $shell. Optional $scopeFolder (relative folder for "scan this folder"). --}}
@if(session('success'))<div class="alert alert-success py-2">{{ session('success') }}</div>@endif
<div class="ino-scanbar" id="inoScanBar">
    <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap:10px">
        <div id="inoButtons" style="{{ $active ? 'display:none' : '' }}">
            @if($canScan)
                <button type="button" class="btn btn-primary ino-scan-btn" data-scope="">Full Project Scan</button>
                @if(!empty($scopeFolder))
                    <button type="button" class="btn btn-outline-primary ino-scan-btn" data-scope="{{ $scopeFolder }}">Scan this folder</button>
                @endif
            @else
                <span class="text-muted">You can view results but you have no permission to start scans.</span>
            @endif
        </div>
        <small class="text-muted">
            Scanner: <b>{{ $shell['exec'] && ($shell['du'] || $shell['find']) ? 'shell available (du/find)' : 'PHP' }}</b>
            @if($shell['reason']) · {{ $shell['reason'] }} @endif
        </small>
    </div>
    <div id="inoProgress" class="mt-2" style="{{ $active ? '' : 'display:none' }}">
        <div class="d-flex justify-content-between flex-wrap" style="gap:8px">
            <span><b id="inoStatus">Scanning...</b> <small class="text-muted" id="inoDetail"></small></span>
            @if($canScan)<button type="button" class="btn btn-sm btn-outline-danger" id="inoCancel">Cancel scan</button>@endif
        </div>
        <div class="ino-bar mt-2"><span id="inoPct" style="width:{{ $active->percent ?? 0 }}%"></span></div>
        @if(!$canScan)<small class="text-muted">A scan is running. Results appear when it finishes.</small>@endif
    </div>
    <div id="inoMsg" class="mt-2" style="display:none"></div>
</div>
<script>
window.addEventListener('load', function () {
    var csrf = '{{ csrf_token() }}', scanId = {{ $active->id ?? 'null' }}, stopped = false;
    var $ = function (id) { return document.getElementById(id); };
    function post(url, data) {
        return fetch(url, { method: 'POST', credentials: 'same-origin',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'Content-Type': 'application/json' },
            body: JSON.stringify(data || {}) }).then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); });
    }
    function show(msg, cls) { var m = $('inoMsg'); m.style.display = ''; m.className = 'mt-2 ino-note ' + (cls || ''); m.textContent = msg; }
    function render(p) {
        $('inoProgress').style.display = ''; $('inoButtons').style.display = 'none';
        $('inoPct').style.width = p.percent + '%';
        $('inoStatus').textContent = 'Scanning... ' + p.percent + '%';
        $('inoDetail').textContent = p.done + ' of ' + p.found + ' folders found so far · ' + p.files + ' files · ' + p.dirs + ' sub folders';
    }
    function sleep(ms) { return new Promise(function (r) { setTimeout(r, ms); }); }
    async function loop() {
        while (scanId && !stopped) {
            var res;
            try { res = await post('{{ url('admin/inode/scan/tick') }}', { id: scanId }); } catch (e) { await sleep(3000); continue; }
            if (!res.ok) { show(res.j.message || 'Scan request failed.', 'bad'); return; }
            render(res.j);
            if (res.j.status !== 'running' && res.j.status !== 'queued') {
                if (res.j.status === 'completed') { show('Scan finished. Loading results...'); setTimeout(function () { location.reload(); }, 700); }
                else { show('Scan ' + res.j.status + (res.j.message ? ': ' + res.j.message : '') + '.', 'warn'); setTimeout(function () { location.reload(); }, 1500); }
                return;
            }
            await sleep(400);
        }
    }
    document.querySelectorAll('.ino-scan-btn').forEach(function (b) {
        b.addEventListener('click', async function () {
            var scope = b.getAttribute('data-scope');
            if (!confirm(scope ? 'Scan folder "' + scope + '"?' : 'Scan the whole project? Large projects can take a few minutes; you can leave this page open or cancel any time.')) return;
            var res = await post('{{ url('admin/inode/scan/start') }}', { scope: scope });
            if (!res.ok) { show(res.j.message || 'Could not start the scan.', 'bad'); return; }
            scanId = res.j.id; render(res.j); loop();
        });
    });
    var c = $('inoCancel');
    if (c) c.addEventListener('click', async function () {
        if (!confirm('Cancel the running scan?')) return;
        stopped = true;
        var res = await post('{{ url('admin/inode/scan/cancel') }}', { id: scanId });
        show(res.ok ? 'Scan cancelled.' : (res.j.message || 'Could not cancel.'), 'warn');
        setTimeout(function () { location.reload(); }, 800);
    });
    @if($active && $canScan) loop(); @endif
    @if($active && !$canScan) setTimeout(function () { location.reload(); }, 8000); @endif
});
</script>
