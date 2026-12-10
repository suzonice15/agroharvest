@extends('admin.layout')
@section('title', ($item ? 'Edit ' : 'Add ').strtolower($def['singular']))
@section('content')
@include('admin.partials.help', ['key' => $def['key']])
<form method="POST" enctype="multipart/form-data" novalidate data-validate
      action="{{ $item ? route('admin.resource.update', [$def['key'], $item->id]) : route('admin.resource.store', $def['key']) }}"
      class="card max-w-4xl space-y-6 p-5 sm:p-8">
    @csrf
    @if($item) @method('PUT') @endif
    @foreach($def['fields'] as $f)
        <x-admin.field :field="$f" :value="$f['type'] === 'password' && ! $item ? '__new' : old($f['name'], $values[$f['name']] ?? null)" />
    @endforeach
    <div class="flex flex-wrap gap-3 border-t border-mist-200 pt-6">
        <button type="submit" class="btn btn-dark">{{ $item ? 'Save changes' : 'Create '.strtolower($def['singular']) }}</button>
        <a href="{{ route('admin.resource.index', $def['key']) }}" class="btn btn-outline-dark">Cancel</a>
    </div>
</form>
@endsection
