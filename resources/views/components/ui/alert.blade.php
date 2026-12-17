@props([
    'type' => 'info', // info | success | warning | danger
    'title' => null,
])

@php
    $map = [
        'info'    => ['bg-navy-50 border-navy-900/20 text-navy-900', 'info'],
        'success' => ['bg-teal-50 border-teal-600/25 text-teal-700', 'check-circle-2'],
        'warning' => ['bg-amber-50 border-amber-500/35 text-amber-600', 'alert-triangle'],
        'danger'  => ['bg-danger-50 border-danger-600/30 text-danger-700', 'alert-circle'],
    ];
    [$boxClass, $icon] = $map[$type] ?? $map['info'];
@endphp

<div {{ $attributes->merge(['class' => "flex items-start gap-3 rounded-md border px-4 py-3 text-sm {$boxClass}"]) }} role="alert">
    <i data-lucide="{{ $icon }}" class="h-4 w-4 mt-0.5 shrink-0"></i>
    <div class="space-y-0.5">
        @if($title)
            <p class="font-semibold">{{ $title }}</p>
        @endif
        <div class="text-[13px] leading-relaxed opacity-95">{{ $slot }}</div>
    </div>
</div>

