@props([
    'theme' => 'light', // light | dark
    'size' => 'md',     // sm | md | lg
    'iconOnly' => false,
    'showTagline' => false,
])

@php
    $isDark = $theme === 'dark';
    $foundColor = $isDark ? '#FFFFFF' : '#172B4D';
    $itColor = $isDark ? '#20B59D' : '#168C78';
    $pinOuter = $isDark ? '#2B5EA7' : '#172B4D';
    $pinInner = $isDark ? '#172B4D' : '#102039';
    $boxTop = $isDark ? '#3B7DD8' : '#294A7F';
    $boxSide = $isDark ? '#1E4680' : '#172B4D';
    $taglineColor = $isDark ? '#94A3B8' : '#687386';

    $iconSizes = [
        'sm' => 'h-8 w-8',
        'md' => 'h-10 w-10',
        'lg' => 'h-12 w-12',
    ];
    $textSizes = [
        'sm' => 'text-lg',
        'md' => 'text-xl',
        'lg' => 'text-2xl',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 select-none']) }}>
    {{-- Map Pin + Magnifying Glass + Box Emblem (from FoundIt brand mark) --}}
    <svg class="{{ $iconSizes[$size] ?? $iconSizes['md'] }} shrink-0" viewBox="0 0 64 68" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        {{-- Concentric base rings --}}
        <ellipse cx="29" cy="60" rx="18" ry="5" stroke="{{ $pinOuter }}" stroke-width="2.4" opacity="0.85"/>
        <ellipse cx="29" cy="60" rx="10" ry="2.6" stroke="{{ $itColor }}" stroke-width="2"/>
        {{-- Pin body --}}
        <path d="M29 4C16.3 4 6 14.1 6 26.6C6 41.2 24.4 55.2 27.9 57.8C28.6 58.3 29.4 58.3 30.1 57.8C33.6 55.2 52 41.2 52 26.6C52 14.1 41.7 4 29 4Z" fill="{{ $pinOuter }}"/>
        {{-- Inner pin cutout --}}
        <circle cx="29" cy="26" r="14.5" fill="{{ $pinInner }}"/>
        {{-- Isometric Parcel Box --}}
        <path d="M29 16.5L38 21.2V31.4L29 36L20 31.4V21.2L29 16.5Z" fill="{{ $boxSide }}"/>
        <path d="M29 16.5L38 21.2L29 25.8L20 21.2L29 16.5Z" fill="{{ $boxTop }}"/>
        <path d="M24.2 19L33.2 23.6" stroke="{{ $pinInner }}" stroke-width="1.4" stroke-linecap="round"/>
        <path d="M29 25.8V36" stroke="{{ $pinInner }}" stroke-width="1.4"/>
        {{-- Teal Magnifying Glass Ring + Handle --}}
        <circle cx="29" cy="26" r="13.5" stroke="{{ $itColor }}" stroke-width="3.2"/>
        <path d="M39.5 36.2L51.5 47.6" stroke="{{ $itColor }}" stroke-width="5.2" stroke-linecap="round"/>
    </svg>

    @unless($iconOnly)
        <span class="flex flex-col leading-none">
            <span class="relative inline-flex items-baseline font-extrabold tracking-tight {{ $textSizes[$size] ?? $textSizes['md'] }}">
                {{-- Subtle teal arc above FoundIt --}}
                <svg class="absolute -top-2 left-3 w-20 h-2.5 pointer-events-none" viewBox="0 0 90 12" fill="none" aria-hidden="true">
                    <path d="M4 10C26 2 62 1 85 9" stroke="{{ $itColor }}" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <span style="color: {{ $foundColor }};">Found</span><span style="color: {{ $itColor }};">It</span>
                {{-- Three subtle spark accents --}}
                <svg class="ml-0.5 -mt-3 h-3.5 w-3.5 shrink-0" viewBox="0 0 18 18" fill="none" aria-hidden="true">
                    <path d="M3 10L5 3" stroke="{{ $itColor }}" stroke-width="2" stroke-linecap="round"/>
                    <path d="M7 11L13 6" stroke="{{ $itColor }}" stroke-width="2" stroke-linecap="round"/>
                    <path d="M8 14L15 13" stroke="{{ $itColor }}" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </span>
            @if($showTagline)
                <span class="text-[10.5px] font-medium tracking-wide mt-1" style="color: {{ $taglineColor }};">
                    Lost something? Found something? Let's reunite it!
                </span>
            @endif
        </span>
    @endunless
</span>

