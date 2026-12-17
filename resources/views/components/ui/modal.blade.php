@props([
    'show' => 'open',
    'title' => '',
    'subtitle' => null,
    'maxWidth' => 'max-w-lg',
])

<div
    x-show="{{ $show }}"
    x-cloak
    @keydown.escape.window="{{ $show }} = false"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
    role="dialog"
    aria-modal="true"
>
    <div
        x-show="{{ $show }}"
        x-transition.opacity
        @click="{{ $show }} = false"
        class="fixed inset-0 bg-navy-950/50 backdrop-blur-[1px]"
    ></div>

    <div
        x-show="{{ $show }}"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        class="relative z-10 w-full {{ $maxWidth }} rounded-md bg-white border border-border-subtle shadow-xl overflow-hidden my-8"
    >
        <div class="flex items-start justify-between gap-4 px-5 py-4 border-b border-border-subtle bg-slate-50/70">
            <div>
                <h3 class="text-base font-semibold text-ink-900">{{ $title }}</h3>
                @if($subtitle)
                    <p class="mt-0.5 text-xs text-ink-500">{{ $subtitle }}</p>
                @endif
            </div>
            <button
                type="button"
                @click="{{ $show }} = false"
                class="rounded p-1 text-ink-400 hover:text-ink-900 hover:bg-slate-200/60 cursor-pointer"
                aria-label="Close modal"
            >
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>

        <div class="p-5 max-h-[75vh] overflow-y-auto">
            {{ $slot }}
        </div>

        @isset($footer)
            <div class="px-5 py-3.5 border-t border-border-subtle bg-slate-50/70 flex items-center justify-end gap-2.5">
                {{ $footer }}
            </div>
        @endisset
    </div>
</div>

