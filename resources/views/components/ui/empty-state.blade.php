@props([
    'icon' => 'inbox',
    'title' => 'No records found',
    'description' => 'Try adjusting your search or filter criteria.',
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center text-center py-12 px-6 bg-white rounded-md border border-border-subtle']) }}>
    <div class="flex h-12 w-12 items-center justify-center rounded-md bg-navy-50 text-navy-900 mb-3">
        <i data-lucide="{{ $icon }}" class="h-6 w-6"></i>
    </div>
    <h3 class="text-sm font-semibold text-ink-900">{{ $title }}</h3>
    <p class="mt-1 text-xs text-ink-500 max-w-sm leading-relaxed">{{ $description }}</p>
    @if(!$slot->isEmpty())
        <div class="mt-4">
            {{ $slot }}
        </div>
    @endif
</div>

