@props(['article'])
<article class="reveal group flex flex-col overflow-hidden rounded-2xl bg-white ring-1 ring-sand-200 transition hover:ring-leaf-500">
    <a href="{{ route('news.show', $article) }}" class="flex h-full flex-col">
        <div class="img-zoom aspect-[16/10] overflow-hidden"><x-img :name="$article->image" :alt="$article->title" /></div>
        <div class="flex flex-1 flex-col p-6">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-leaf-600">{{ $article->categoryLabel() }}
                <time datetime="{{ $article->published_at->toDateString() }}" class="ml-1 text-ink/45">· {{ $article->published_at->format('M j, Y') }}</time></p>
            <h3 class="mt-3 text-xl leading-snug text-forest-900">{{ $article->title }}</h3>
            <p class="mt-3 flex-1 text-sm text-ink/70">{{ $article->excerpt }}</p>
            <span class="link-arrow mt-5">Read More <span aria-hidden="true">→</span></span>
        </div>
    </a>
</article>
