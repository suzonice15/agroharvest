@props(['product'])
<article class="reveal group">
    <a href="{{ route('products.show', $product) }}" class="block">
        <div class="img-zoom relative aspect-[4/5] overflow-hidden rounded-2xl">
            <x-img :name="$product->image" :alt="$product->name" sizes="(min-width: 1024px) 25vw, 50vw" />
            <span class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-forest-900">{{ $product->categoryLabel() }}</span>
        </div>
        <h3 class="mt-5 text-xl text-forest-900 transition-colors group-hover:text-leaf-600">{{ $product->name }}</h3>
        <p class="mt-2 text-sm text-ink/70">{{ $product->summary }}</p>
        <span class="link-arrow mt-4">Explore Details <span aria-hidden="true">→</span></span>
    </a>
</article>
