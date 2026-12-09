@props(['title' => 'Nothing here yet', 'text' => 'Please check back soon.', 'href' => null, 'cta' => 'View all'])
<div class="rounded-2xl border border-dashed border-sand-400 bg-sand-50 px-6 py-16 text-center">
    <svg class="mx-auto h-10 w-10 text-leaf-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M12 21V9M12 12c0-3-2-5-5-5 0 3 2 5 5 5Zm0 3c0-3 2-5 5-5 0 3-2 5-5 5Z"/></svg>
    <h3 class="mt-4 text-2xl text-forest-900">{{ $title }}</h3>
    <p class="mx-auto mt-2 max-w-md text-ink/65">{{ $text }}</p>
    @if($href)<a href="{{ $href }}" class="btn btn-dark mt-6">{{ $cta }}</a>@endif
</div>
