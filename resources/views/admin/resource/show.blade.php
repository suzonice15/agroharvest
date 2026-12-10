@extends('admin.layout')
@section('title', $def['singular'])
@section('content')
<div class="max-w-3xl card p-6 sm:p-8">
    <dl class="space-y-6">
        @foreach($def['fields'] as $f)
            @php $v = $item->{$f['name']}; @endphp
            <div>
                <dt class="text-xs font-semibold uppercase tracking-[0.18em] text-leaf-600">{{ $f['label'] }}</dt>
                <dd class="mt-1 whitespace-pre-line break-words text-ink/85">
                    @if($f['type'] === 'file')
                        @if($v)<a href="{{ route('admin.applications.resume', $item->id) }}" class="btn btn-outline-dark !py-2">Download résumé</a>@else — @endif
                    @elseif($f['name'] === 'job'){{ $v?->title ?? '—' }}
                    @elseif($v instanceof \Carbon\CarbonInterface){{ $v->format('F j, Y g:i A') }}
                    @elseif($f['name'] === 'email')<a class="text-forest-700 underline" href="mailto:{{ $v }}">{{ $v }}</a>
                    @else{{ $v ?: '—' }}@endif
                </dd>
            </div>
        @endforeach
    </dl>
    <div class="mt-8 flex gap-3 border-t border-mist-200 pt-6">
        @if($def['key'] === 'messages')<a href="mailto:{{ $item->email }}?subject=Re: {{ rawurlencode($item->subject) }}" class="btn btn-dark">Reply by email</a>@endif
        <a href="{{ route('admin.resource.index', $def['key']) }}" class="btn btn-outline-dark">Back</a>
    </div>
</div>
@endsection
