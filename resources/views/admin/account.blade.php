@extends('admin.layout')
@section('title', 'My account')
@section('content')
@php $u = auth()->user(); @endphp
<form method="POST" action="{{ route('admin.account.update') }}" class="max-w-xl space-y-5 card p-6 sm:p-8">
    @csrf @method('PUT')
    @foreach([['name', 'Name', 'text', $u->name], ['email', 'Email (used to sign in)', 'email', $u->email]] as [$n, $l, $t, $v])
        <div><label for="{{ $n }}" class="mb-1.5 block text-sm font-semibold text-forest-900">{{ $l }}</label><input id="{{ $n }}" name="{{ $n }}" type="{{ $t }}" value="{{ old($n, $v) }}" class="field" aria-invalid="{{ $errors->has($n) ? 'true' : 'false' }}">@error($n)<p class="field-error">{{ $message }}</p>@enderror</div>
    @endforeach
    <hr class="border-mist-200">
    <p class="text-sm text-ink/60">Change password (leave blank to keep the current one)</p>
    @foreach([['current_password', 'Current password'], ['password', 'New password (min. 8 characters)'], ['password_confirmation', 'Confirm new password']] as [$n, $l])
        <div><label for="{{ $n }}" class="mb-1.5 block text-sm font-semibold text-forest-900">{{ $l }}</label><input id="{{ $n }}" name="{{ $n }}" type="password" autocomplete="new-password" class="field" aria-invalid="{{ $errors->has($n) ? 'true' : 'false' }}">@error($n)<p class="field-error">{{ $message }}</p>@enderror</div>
    @endforeach
    <button class="btn btn-dark">Save account</button>
</form>
@endsection
