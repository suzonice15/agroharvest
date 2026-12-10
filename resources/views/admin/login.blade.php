<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
    <title>Admin login · Agro Harvest</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative grid min-h-screen place-items-center bg-forest-950 px-4">
    <img src="{{ asset('images/agro/crop-rows.jpg') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-25">
    <div class="relative w-full max-w-md rounded-2xl bg-white p-8 shadow-xl sm:p-10">
        <img src="{{ asset('images/logo.png') }}" alt="Agro Harvest" class="mx-auto h-24 w-24 rounded-full">
        <h1 class="mt-5 text-center text-2xl font-bold text-forest-900">Admin sign in</h1>
        <p class="mt-1 text-center text-sm text-ink/60">Manage your Agro Harvest website.</p>
        <form method="POST" action="{{ route('admin.login.attempt') }}" data-validate novalidate class="mt-8 space-y-5">
            @csrf
            <div data-field>
                <label for="email" class="mb-1.5 block text-sm font-medium text-forest-900">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" autofocus data-rules="required|email" class="field" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
                <p data-error class="field-error" @unless($errors->has('email')) hidden @endunless>{{ $errors->first('email') }}</p>
            </div>
            <div data-field>
                <label for="password" class="mb-1.5 block text-sm font-medium text-forest-900">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" data-rules="required" class="field">
                <p data-error class="field-error" hidden></p>
            </div>
            <label class="flex items-center gap-2 text-sm text-ink/70"><input type="checkbox" name="remember" class="rounded border-sand-400 text-leaf-600"> Keep me signed in</label>
            <button type="submit" class="btn btn-dark w-full">Sign in</button>
        </form>
        <a href="{{ route('home') }}" class="mt-6 block text-center text-sm text-forest-700 hover:text-leaf-600">← Back to website</a>
    </div>
</body>
</html>
