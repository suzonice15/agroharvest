@props(['story', 'large' => false])
<article class="reveal group">
    <a href="{{ route('stories.show', $story) }}" class="block">
        <div class="img-zoom overflow-hidden rounded-2xl {{ $large ? 'aspect-[4/3] lg:aspect-[16/11]' : 'aspect-[4/3]' }}">
            <x-img :name="$story->image" :alt="$story->title" />
        </div>
        <p class="mt-5 text-xs font-semibold uppercase tracking-[0.18em] text-leaf-600">{{ $story->categoryLabel() }} <span class="text-ink/40">· {{ $story->read_time }}</span></p>
        <h3 class="mt-2 {{ $large ? 'text-3xl sm:text-4xl' : 'text-2xl' }} leading-snug text-forest-900 transition-colors group-hover:text-leaf-600">{{ $story->title }}</h3>
        <p class="mt-3 text-ink/70">{{ $story->excerpt }}</p>
        <span class="link-arrow mt-4">Read More <span aria-hidden="true">→</span></span>
    </a>
</article>
