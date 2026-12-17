@props(['item'])

<article class="group flex flex-col bg-white rounded-md border border-border-subtle overflow-hidden hover:border-navy-900/30 hover:shadow-sm transition-all">
    <a href="{{ route('items.show', $item['id']) }}" class="relative block aspect-[16/10] bg-slate-100 overflow-hidden">
        <img
            src="{{ $item['photo'] }}"
            alt="{{ $item['title'] }}"
            class="h-full w-full object-cover group-hover:scale-[1.02] transition-transform duration-200"
            loading="lazy"
        />
        <div class="absolute top-2.5 left-2.5 flex items-center gap-1.5">
            <x-ui.badge :status="$item['type']" size="xs" />
        </div>
        <div class="absolute top-2.5 right-2.5">
            <x-ui.badge :status="$item['status']" size="xs" />
        </div>
    </a>

    <div class="flex flex-1 flex-col p-4">
        <div class="flex items-center justify-between gap-2 text-xs text-ink-500">
            <span class="font-medium text-navy-900/80">{{ $item['category'] }}</span>
            <span class="font-mono text-[11px] text-ink-400">{{ $item['reference'] }}</span>
        </div>

        <h3 class="mt-1.5 text-[15px] font-semibold text-ink-900 leading-snug line-clamp-2 group-hover:text-navy-900">
            <a href="{{ route('items.show', $item['id']) }}">{{ $item['title'] }}</a>
        </h3>

        <p class="mt-1.5 text-xs text-ink-500 line-clamp-2 leading-relaxed">
            {{ $item['description'] }}
        </p>

        <div class="mt-auto pt-3.5 mt-3 border-t border-border-subtle/80 flex items-center justify-between gap-2 text-xs text-ink-500">
            <span class="inline-flex items-center gap-1.5 truncate">
                <i data-lucide="map-pin" class="h-3.5 w-3.5 text-teal-600 shrink-0"></i>
                <span class="truncate">{{ $item['location'] }}</span>
            </span>
            <span class="inline-flex items-center gap-1 shrink-0 text-ink-400">
                <i data-lucide="calendar" class="h-3.5 w-3.5"></i>
                {{ $item['incident_date'] }}
            </span>
        </div>
    </div>
</article>

