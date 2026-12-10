@extends('admin.layout')
@section('title', $def['label'])
@php
    use App\Support\Admin;
    use Illuminate\Support\Str;
    $actions = $def['actions'];
    $me = auth()->user();
    $fieldMap = collect($def['fields'])->keyBy('name');
    $cell = function ($item, $col) use ($fieldMap) {
        $v = $item->{$col};
        $f = $fieldMap[$col] ?? null;
        if ($col === 'image') return ['img', $v];
        if ($col === 'read_at') return ['badge', $v ? 'Read' : 'New', (bool) $v];
        if ($col === 'job') return ['text', $v?->title ?? '—'];
        if ($col === 'role_id') return ['pill', $item->role?->name ?? 'No role'];
        if ($col === 'permissions') return ['text', $item->isAdmin() ? 'All menus' : count((array) $v).' menu(s)'];
        if ($f && $f['type'] === 'checkbox') return ['bool', (bool) $v];
        if ($col === 'is_active') return ['bool', (bool) $v];
        if ($v instanceof \Carbon\CarbonInterface) return ['text', $v->format('M j, Y')];
        if ($f && $f['type'] === 'select') return ['text', Admin::options($f)[$v] ?? $v];
        return ['text', Str::limit((string) $v, 70)];
    };
    $canEdit = in_array('edit', $actions) && $me->allows($def['key'], 'edit');
    $canCreate = in_array('create', $actions) && $me->allows($def['key'], 'create');
    $canDelete = in_array('delete', $actions) && $me->allows($def['key'], 'delete');
    $singular = strtolower($def['singular']);
@endphp
@section('content')
@include('admin.partials.help', ['key' => $def['key']])

<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap items-center gap-2">
        @if($canDelete)
            <div class="inline-flex rounded-lg bg-white p-1 ring-1 ring-mist-200 text-sm">
                <a href="{{ route('admin.resource.index', $def['key']) }}" class="rounded-md px-3 py-1.5 font-medium {{ $trash ? 'text-ink/60 hover:text-forest-900' : 'bg-forest-900 text-white' }}">All</a>
                <a href="{{ route('admin.resource.index', [$def['key'], 'trash' => 1]) }}" class="inline-flex items-center gap-1.5 rounded-md px-3 py-1.5 font-medium {{ $trash ? 'bg-rose-600 text-white' : 'text-ink/60 hover:text-forest-900' }}"><x-admin.icon name="trash" class="h-3.5 w-3.5" />Trash @if($trashCount)<span class="rounded-full bg-black/10 px-1.5 text-xs">{{ $trashCount }}</span>@endif</a>
            </div>
        @endif
        @if(!empty($def['search']))
            <form method="GET" class="flex gap-2">
                @if($trash)<input type="hidden" name="trash" value="1">@endif
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search…" class="field !w-48 !py-2.5 sm:!w-64" aria-label="Search">
                <button class="btn btn-outline-dark !py-2.5">Search</button>
            </form>
        @endif
    </div>
    <div class="flex gap-2">
        @if($def['export'] ?? false)<a href="{{ route('admin.resource.export', $def['key']) }}" class="btn btn-outline-dark !py-2.5">Export CSV</a>@endif
        @if($canCreate && ! $trash)<a href="{{ route('admin.resource.create', $def['key']) }}" class="btn btn-dark !py-2.5"><x-admin.icon name="plus" class="h-4 w-4" />Add {{ $singular }}</a>@endif
    </div>
</div>

@if($trash)
    <div class="mb-4 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"><x-admin.icon name="trash" class="mt-0.5 h-4 w-4 shrink-0" />Deleted items stay in the database with the date and the person who deleted them. Press <strong>Restore</strong> to bring one back.</div>
@endif

<div class="card overflow-hidden">
    <table class="rtable w-full text-left text-sm">
        <thead class="border-b border-mist-200 bg-mist-50 text-xs uppercase tracking-wider text-ink/55">
            <tr>
                @foreach($def['columns'] as $label)<th class="px-4 py-3 font-semibold">{{ $label }}</th>@endforeach
                @if($trash)<th class="px-4 py-3 font-semibold">Deleted by</th><th class="px-4 py-3 font-semibold">Deleted at</th>@endif
                <th class="px-4 py-3 text-right font-semibold">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-mist-200">
            @forelse($items as $item)
                <tr class="hover:bg-mist-50/70">
                    @foreach($def['columns'] as $col => $label)
                        @php $c = $cell($item, $col); @endphp
                        <td data-label="{{ $label }}" class="px-4 py-3 align-middle">
                            @if($c[0] === 'img')
                                <img src="{{ \App\Support\Img::url($c[1], true) }}" alt="" class="h-12 w-16 rounded-md object-cover ring-1 ring-mist-200" loading="lazy">
                            @elseif($c[0] === 'bool')
                                <span class="badge {{ $c[1] ? 'bg-leaf-100 text-forest-800' : 'bg-mist-100 text-ink/50' }}">{{ $c[1] ? 'Yes' : 'No' }}</span>
                            @elseif($c[0] === 'pill')
                                <span class="badge bg-gold-300/40 text-forest-900">{{ $c[1] }}</span>
                            @elseif($c[0] === 'badge')
                                <span class="badge {{ $c[2] ? 'bg-mist-100 text-ink/60' : 'bg-gold-400 text-forest-950' }}">{{ $c[1] }}</span>
                            @else
                                <span class="{{ $loop->first ? 'font-semibold text-forest-900' : 'text-ink/75' }}">{{ $c[1] }}</span>
                            @endif
                        </td>
                    @endforeach
                    @if($trash)
                        <td data-label="Deleted by" class="px-4 py-3 text-ink/75">{{ $item->deletedBy?->name ?? '—' }}</td>
                        <td data-label="Deleted at" class="whitespace-nowrap px-4 py-3 text-ink/75">{{ $item->deleted_at->format('M j, Y g:i A') }}</td>
                    @endif
                    <td class="actions whitespace-nowrap px-4 py-3 text-right">
                        @if($trash)
                            <form method="POST" action="{{ route('admin.resource.restore', [$def['key'], $item->id]) }}" class="inline" data-confirm="This {{ $singular }} will appear again on the website and in the lists." data-confirm-title="Restore this {{ $singular }}?" data-confirm-ok="Yes, restore" data-confirm-type="safe">
                                @csrf<button class="inline-flex cursor-pointer items-center gap-1 rounded-md px-2.5 py-1.5 font-medium text-forest-800 hover:bg-leaf-100"><x-admin.icon name="restore" class="h-4 w-4" />Restore</button>
                            </form>
                        @else
                            @if(in_array('show', $actions))<a href="{{ route('admin.resource.show', [$def['key'], $item->id]) }}" class="inline-flex items-center gap-1 rounded-md px-2.5 py-1.5 font-medium text-forest-800 hover:bg-leaf-100"><x-admin.icon name="eye" class="h-4 w-4" />View</a>@endif
                            @if($canEdit)<a href="{{ route('admin.resource.edit', [$def['key'], $item->id]) }}" class="inline-flex items-center gap-1 rounded-md px-2.5 py-1.5 font-medium text-forest-800 hover:bg-leaf-100"><x-admin.icon name="edit" class="h-4 w-4" />Edit</a>@endif
                            @if($canDelete)
                                <form method="POST" action="{{ route('admin.resource.destroy', [$def['key'], $item->id]) }}" class="inline" data-confirm="It will be moved to the Trash. You can restore it later." data-confirm-title="Delete this {{ $singular }}?">
                                    @csrf @method('DELETE')<button class="inline-flex cursor-pointer items-center gap-1 rounded-md px-2.5 py-1.5 font-medium text-rose-600 hover:bg-rose-50"><x-admin.icon name="trash" class="h-4 w-4" />Delete</button>
                                </form>
                            @endif
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ count($def['columns']) + ($trash ? 3 : 1) }}" class="px-4 py-16 text-center text-ink/55">
                    {{ $trash ? 'The trash is empty.' : 'Nothing here yet.' }}
                    @if($canCreate && ! $trash)<a href="{{ route('admin.resource.create', $def['key']) }}" class="ml-1 font-semibold text-forest-700 underline">Add the first {{ $singular }}</a>@endif
                </td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $items->links() }}</div>
@endsection
