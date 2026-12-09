@php
    $c = config('agroharvest.contact');
    $quick = ['About Agro Harvest' => route('about'), 'Our Stories' => route('stories.index'), 'Products and Services' => route('products.index'), 'Sustainability' => route('sustainability'), 'Newsroom' => route('news.index'), 'Careers' => route('careers.index'), 'Contact' => route('contact')];
    $icons = [
        'Facebook' => 'M14 8V6.5c0-.8.2-1.2 1.3-1.2H17V2.1C16.6 2 15.700 2 14.800 2 12.400 2 10.800 3.500 10.800 6.100V8H8v3.500h2.800V22H14V11.500h2.600L17 8h-3Z',
        'LinkedIn' => 'M4.500 8.500h3V20h-3V8.500ZM6 3.500a1.750 1.750 0 1 1 0 3.500 1.750 1.750 0 0 1 0-3.500ZM9.500 8.500h2.900v1.600c.5-.9 1.600-1.800 3.300-1.800 3.400 0 4 2.200 4 5.100V20h-3v-5.800c0-1.400 0-3.100-1.900-3.100s-2.200 1.500-2.200 3V20h-3V8.500Z',
        'Instagram' => 'M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5Zm0 2a3 3 0 0 0-3 3v10a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3H7Zm5 3.500a4.500 4.500 0 1 1 0 9 4.500 4.500 0 0 1 0-9Zm0 2a2.500 2.500 0 1 0 0 5 2.500 2.500 0 0 0 0-5Zm5.200-3.200a1.100 1.100 0 1 1 0 2.200 1.100 1.100 0 0 1 0-2.200Z',
        'YouTube' => 'M21.600 7.200a2.500 2.500 0 0 0-1.800-1.800C18.200 5 12 5 12 5s-6.200 0-7.800.4A2.500 2.500 0 0 0 2.400 7.200C2 8.800 2 12 2 12s0 3.200.4 4.800a2.500 2.500 0 0 0 1.800 1.800C5.800 19 12 19 12 19s6.200 0 7.800-.4a2.500 2.500 0 0 0 1.800-1.800c.4-1.600.4-4.800.4-4.800s0-3.200-.4-4.800ZM10 15V9l5.200 3L10 15Z',
    ];
@endphp
<footer class="bg-forest-950 text-white/75">
    <div class="container-x grid gap-12 py-20 lg:grid-cols-12">
        <div class="lg:col-span-4">
            <x-logo light />
            <p class="mt-6 max-w-sm text-sm leading-relaxed">{{ config('agroharvest.description') }}</p>
            <ul class="mt-6 flex gap-3">
                @foreach(config('agroharvest.social') as $name => $url)
                    <li><a href="{{ $url }}" aria-label="{{ $name }}" class="grid h-10 w-10 place-items-center rounded-full border border-white/20 transition hover:border-leaf-500 hover:bg-leaf-500 hover:text-forest-950">
                        <svg viewBox="0 0 24 24" class="h-4 w-4 fill-current" aria-hidden="true"><path d="{{ $icons[$name] }}"/></svg></a></li>
                @endforeach
            </ul>
        </div>

        <nav class="lg:col-span-2" aria-label="Quick links">
            <h2 class="mb-5 font-sans text-xs font-semibold uppercase tracking-[0.2em] text-white">Quick Links</h2>
            <ul class="space-y-3 text-sm">@foreach($quick as $l => $u)<li><a href="{{ $u }}" class="transition hover:text-leaf-400">{{ $l }}</a></li>@endforeach</ul>
        </nav>

        <nav class="lg:col-span-2" aria-label="Products and services">
            <h2 class="mb-5 font-sans text-xs font-semibold uppercase tracking-[0.2em] text-white">Solutions</h2>
            <ul class="space-y-3 text-sm">@foreach(config('agroharvest.product_categories') as $k => $l)<li><a href="{{ route('products.index', ['category' => $k]) }}" class="transition hover:text-leaf-400">{{ $l }}</a></li>@endforeach</ul>
        </nav>

        <div class="lg:col-span-4">
            <h2 class="mb-5 font-sans text-xs font-semibold uppercase tracking-[0.2em] text-white">Stay Connected</h2>
            <form method="POST" action="{{ route('newsletter.store') }}" data-validate novalidate class="flex gap-2" aria-label="Newsletter">
                @csrf
                <div data-field class="flex-1">
                    <label for="nl-email" class="sr-only">Email address</label>
                    <input id="nl-email" name="newsletter_email" type="email" data-rules="required|email" placeholder="Your email address" value="{{ old('newsletter_email') }}"
                           class="field !border-white/20 !bg-white/5 !text-white placeholder:text-white/40">
                    <p data-error class="field-error !text-red-300" hidden></p>
                </div>
                <button type="submit" class="btn btn-primary !px-5">Subscribe</button>
            </form>
            @if(session('newsletter_status'))<p class="mt-3 text-sm text-leaf-400" role="status">{{ session('newsletter_status') }}</p>@endif
            @error('newsletter_email', 'newsletter')<p class="mt-3 text-sm text-red-300">{{ $message }}</p>@enderror
            <address class="mt-8 space-y-1 text-sm not-italic">
                <p>{{ $c['address'] }}</p>
                <p><a href="mailto:{{ $c['email'] }}" class="hover:text-leaf-400">{{ $c['email'] }}</a></p>
                <p>{{ $c['phone'] }}</p>
            </address>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="container-x flex flex-col items-center justify-between gap-3 py-6 text-xs sm:flex-row">
            <p>&copy; {{ date('Y') }} {{ config('agroharvest.name') }}. All rights reserved.</p>
            <p class="flex gap-5"><a href="{{ route('privacy') }}" class="hover:text-leaf-400">Privacy Policy</a><a href="{{ route('terms') }}" class="hover:text-leaf-400">Terms &amp; Conditions</a></p>
        </div>
    </div>
</footer>
