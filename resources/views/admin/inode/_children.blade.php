@php use App\Services\Inode\InodeSettings as S; @endphp
<table class="table table-sm mb-0" style="font-size:13px">
    <thead><tr><th class="text-left">Sub folder</th><th>Files</th><th>Sub folders</th><th>Inodes</th><th>Disk</th><th>Share</th></tr></thead>
    <tbody>
    @foreach($rows as $r)
        <tr>
            <td class="ino-path"><a href="{{ url('admin/inode/analysis?scan=' . $scan->id . '&path=' . urlencode($r['path'])) }}">{{ $r['name'] }}</a></td>
            <td>{{ number_format($r['files']) }}</td><td>{{ number_format($r['dirs']) }}</td><td><b>{{ number_format($r['inodes']) }}</b></td>
            <td>{{ S::bytes($r['size']) }}</td><td>{{ round($r['inodes'] * 100 / $parent, 1) }}%</td>
        </tr>
    @endforeach
    @if($own['files'] > 0)<tr class="text-muted"><td><i>(files directly here)</i></td><td>{{ number_format($own['files']) }}</td><td>-</td><td>{{ number_format($own['files']) }}</td><td>{{ S::bytes($own['size']) }}</td><td></td></tr>@endif
    @if($more > 0)<tr><td colspan="6" class="text-muted">+ {{ $more }} more folders: open this folder to see all.</td></tr>@endif
    </tbody>
</table>
