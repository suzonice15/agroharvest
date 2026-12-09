@props(['name', 'label', 'type' => 'text', 'rules' => '', 'textarea' => false, 'rows' => 5, 'autocomplete' => null])
@php $required = str_contains($rules, 'required'); @endphp
<div data-field {{ $attributes->only('class') }}>
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-medium text-forest-900">{{ $label }}@if($required)<span class="text-red-600" aria-hidden="true"> *</span>@endif</label>
    @if($textarea)
        <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" data-rules="{{ $rules }}" class="field" aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}">{{ old($name, request()->query($name)) }}</textarea>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, request()->query($name)) }}" data-rules="{{ $rules }}" @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif class="field" aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}">
    @endif
    <p data-error class="field-error" @unless($errors->has($name)) hidden @endunless>{{ $errors->first($name) }}</p>
</div>
