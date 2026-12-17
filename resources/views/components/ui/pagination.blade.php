@props([
    'from' => 1,
    'to' => 8,
    'total' => 24,
    'currentPage' => 1,
    'lastPage' => 3,
])

<div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-4 border-t border-border-subtle text-xs text-ink-500">
    <p>
        Showing <span class="font-semibold text-ink-900">{{ $from }}</span> to
        <span class="font-semibold text-ink-900">{{ $to }}</span> of
        <span class="font-semibold text-ink-900">{{ $total }}</span> entries
    </p>
    <nav class="inline-flex items-center gap-1" aria-label="Pagination">
        <button type="button" class="px-2.5 py-1.5 rounded border border-border-subtle bg-white text-ink-500 hover:bg-slate-50 disabled:opacity-40 cursor-pointer" @disabled($currentPage <= 1)>
            Previous
        </button>
        @for($p = 1; $p <= $lastPage; $p++)
            <button
                type="button"
                class="px-3 py-1.5 rounded border text-xs font-medium cursor-pointer {{ $p === $currentPage ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-ink-700 border-border-subtle hover:bg-slate-50' }}"
            >
                {{ $p }}
            </button>
        @endfor
        <button type="button" class="px-2.5 py-1.5 rounded border border-border-subtle bg-white text-ink-700 hover:bg-slate-50 disabled:opacity-40 cursor-pointer" @disabled($currentPage >= $lastPage)>
            Next
        </button>
    </nav>
</div>

