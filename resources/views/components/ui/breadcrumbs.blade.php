@props(['items' => []])

<nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs text-ink-500">
    @foreach($items as $index => $crumb)
        @if($index > 0)
            <span class="text-slate-400">/</span>
        @endif
        @if(!empty($crumb['href']) && $index < count($items) - 1)
            <a href="{{ $crumb['href'] }}" class="text-navy-700 hover:text-navy-900 hover:underline font-medium">
                {{ $crumb['label'] }}
            </a>
        @else
            <span class="text-ink-500">{{ $crumb['label'] }}</span>
        @endif
    @endforeach
</nav>

