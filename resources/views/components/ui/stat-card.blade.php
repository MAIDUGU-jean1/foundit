@props([
    'label',
    'value',
    'icon' => 'layers',
    'href' => null,
    'accent' => 'navy', // navy | teal | amber | danger
    'subtext' => null,
])

@php
    $iconColors = [
        'navy'   => 'text-navy-900',
        'teal'   => 'text-teal-600',
        'amber'  => 'text-amber-500',
        'danger' => 'text-danger-600',
    ];
    $iconClass = $iconColors[$accent] ?? $iconColors['navy'];
    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }}
    @if($href) href="{{ $href }}" @endif
    {{ $attributes->merge(['class' => 'group flex items-center gap-4 bg-white rounded-md border border-border-subtle px-4 py-4 shadow-xs hover:shadow-sm transition-shadow']) }}
>
    {{-- Raised left icon tile matching the reference admin dashboard design --}}
    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-md bg-white border border-slate-100 shadow-md {{ $iconClass }}">
        <i data-lucide="{{ $icon }}" class="h-6 w-6"></i>
    </div>
    <div class="min-w-0 flex-1">
        <p class="text-sm font-medium text-ink-500 truncate">{{ $label }}</p>
        <p class="mt-0.5 text-2xl font-bold tracking-tight text-ink-900">{{ $value }}</p>
        @if($subtext)
            <p class="mt-0.5 text-xs text-ink-400 truncate">{{ $subtext }}</p>
        @endif
    </div>
</{{ $tag }}>

