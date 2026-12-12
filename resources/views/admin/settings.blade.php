@extends('admin.layout')
@section('title', 'Site settings')
@section('content')
@include('admin.partials.help', ['key' => 'settings'])
<form method="POST" enctype="multipart/form-data" action="{{ route('admin.settings.update') }}" class="max-w-4xl space-y-8">
    @csrf @method('PUT')
    @foreach($groups as $title => $fields)
        <section class="card p-6 sm:p-8">
            <h2 class="mb-5 text-xl font-bold text-forest-900">{{ $title }}</h2>
            <div class="space-y-5">
                @foreach($fields as $f)
                    @php $id = str_replace('.', '_', $f['key']); @endphp
                    @if($f['type'] === 'image')
                        <x-admin.field :field="['name' => $id, 'label' => $f['label'], 'type' => 'image', 'rules' => '', 'size' => $f['size'] ?? null, 'min' => $f['min'] ?? null, 'help' => $f['help'] ?? null]" :value="config('agroharvest.'.$f['key'])" />
                    @else
                    <div>
                        <label for="{{ $id }}" class="mb-1.5 block text-sm font-semibold text-forest-900">{{ $f['label'] }}</label>
                        @if($f['type'] === 'textarea')
                            <textarea id="{{ $id }}" name="{{ $id }}" rows="3" class="field">{{ old($id, config('agroharvest.'.$f['key'])) }}</textarea>
                        @else
                            <input id="{{ $id }}" name="{{ $id }}" type="text" value="{{ old($id, config('agroharvest.'.$f['key'])) }}" class="field">
                        @endif
                        @if(!empty($f['help']))<p class="mt-1.5 text-xs text-ink/55">{{ $f['help'] }}</p>@endif
                    </div>
                    @endif
                @endforeach
            </div>
        </section>
    @endforeach
    @if(auth()->user()->allows('settings', 'edit'))<button class="btn btn-dark">Save settings</button>@endif
</form>
@endsection
