@props(['items', 'current' => null, 'route', 'param' => 'category', 'allLabel' => 'All'])
<nav aria-label="Filter" class="flex flex-wrap gap-2">
    @php $cls = fn ($on) => 'rounded-full border px-5 py-2 text-sm font-medium transition '.($on ? 'border-forest-900 bg-forest-900 text-white' : 'border-sand-200 text-forest-900 hover:border-forest-900'); @endphp
    <a href="{{ route($route) }}" class="{{ $cls(!$current) }}" @if(!$current) aria-current="true" @endif>{{ $allLabel }}</a>
    @foreach($items as $key => $label)
        <a href="{{ route($route, [$param => $key]) }}" class="{{ $cls($current === $key) }}" @if($current === $key) aria-current="true" @endif>{{ $label }}</a>
    @endforeach
</nav>
