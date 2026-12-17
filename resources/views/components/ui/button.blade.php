@props([
    'variant' => 'primary', // primary | secondary | amber | outline | ghost | danger
    'size' => 'md',         // sm | md | lg
    'href' => null,
    'type' => 'button',
])

@php
    $variants = [
        'primary'   => 'bg-navy-900 text-white hover:bg-navy-800 border border-transparent shadow-xs',
        'secondary' => 'bg-teal-600 text-white hover:bg-teal-700 border border-transparent shadow-xs',
        'amber'     => 'bg-amber-500 text-navy-950 hover:bg-amber-600 hover:text-white border border-transparent shadow-xs',
        'outline'   => 'bg-white text-ink-900 border border-border-strong hover:bg-slate-50',
        'ghost'     => 'bg-transparent text-ink-700 hover:bg-slate-100 border border-transparent',
        'danger'    => 'bg-danger-600 text-white hover:bg-danger-700 border border-transparent shadow-xs',
    ];
    $sizes = [
        'sm' => 'px-3 py-1.5 text-xs gap-1.5',
        'md' => 'px-4 py-2 text-sm gap-2',
        'lg' => 'px-5 py-2.5 text-sm gap-2',
    ];
    $classes = 'inline-flex items-center justify-center font-medium rounded-md transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-navy-900/20 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer '
        . ($variants[$variant] ?? $variants['primary']) . ' '
        . ($sizes[$size] ?? $sizes['md']);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif

