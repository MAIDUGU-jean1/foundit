@props([
    'status' => '',
    'size' => 'sm', // xs | sm
])

@php
    $key = strtoupper(str_replace(' ', '_', trim($status)));
    $styles = [
        'LOST'         => 'bg-amber-100 text-amber-600 border-amber-500/30',
        'FOUND'        => 'bg-teal-100 text-teal-700 border-teal-600/25',
        'OPEN'         => 'bg-navy-100 text-navy-900 border-navy-900/15',
        'MATCHED'      => 'bg-teal-100 text-teal-700 border-teal-600/25',
        'UNDER_REVIEW' => 'bg-amber-100 text-amber-600 border-amber-500/30',
        'RESOLVED'     => 'bg-teal-100 text-teal-700 border-teal-600/25',
        'CLOSED'       => 'bg-slate-100 text-slate-600 border-slate-300',
        'PENDING'      => 'bg-amber-100 text-amber-600 border-amber-500/30',
        'APPROVED'     => 'bg-teal-100 text-teal-700 border-teal-600/25',
        'REJECTED'     => 'bg-danger-100 text-danger-700 border-danger-600/25',
        'CANCELLED'    => 'bg-slate-100 text-slate-600 border-slate-300',
        'ACTIVE'       => 'bg-teal-100 text-teal-700 border-teal-600/25',
        'INACTIVE'     => 'bg-slate-100 text-slate-600 border-slate-300',
        'PUBLIC'       => 'bg-navy-100 text-navy-900 border-navy-900/15',
        'PRIVATE'      => 'bg-amber-100 text-amber-600 border-amber-500/30',
        'RECOVERED'    => 'bg-teal-100 text-teal-700 border-teal-600/25',
        'AWAITING_HANDOVER' => 'bg-amber-100 text-amber-600 border-amber-500/30',
    ];
    $labels = [
        'UNDER_REVIEW' => 'Under Review',
        'AWAITING_HANDOVER' => 'Awaiting Handover',
        'PUBLIC_AREA' => 'Public Area',
    ];
    $class = $styles[$key] ?? 'bg-slate-100 text-slate-700 border-slate-200';
    $label = $labels[$key] ?? ucwords(strtolower(str_replace('_', ' ', $status)));
    $pad = $size === 'xs' ? 'px-2 py-0.5 text-[11px]' : 'px-2.5 py-0.5 text-xs';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center font-semibold rounded border whitespace-nowrap {$pad} {$class}"]) }}>
    {{ $slot->isEmpty() ? $label : $slot }}
</span>

