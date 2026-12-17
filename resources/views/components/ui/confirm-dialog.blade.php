<div
    x-data
    x-show="$store.confirm.open"
    x-cloak
    @keydown.escape.window="$store.confirm.cancel()"
    class="fixed inset-0 z-50 flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
>
    <div
        x-show="$store.confirm.open"
        x-transition.opacity
        @click="$store.confirm.cancel()"
        class="fixed inset-0 bg-navy-950/50 backdrop-blur-[1px]"
    ></div>

    <div
        x-show="$store.confirm.open"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        class="relative z-10 w-full max-w-md rounded-md bg-white border border-border-subtle shadow-xl p-5"
    >
        <div class="flex items-start gap-3">
            <div
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md"
                :class="$store.confirm.variant === 'danger' ? 'bg-danger-100 text-danger-700' : 'bg-teal-100 text-teal-700'"
            >
                <i data-lucide="alert-triangle" class="h-5 w-5" x-show="$store.confirm.variant === 'danger'"></i>
                <i data-lucide="check-circle-2" class="h-5 w-5" x-show="$store.confirm.variant !== 'danger'"></i>
            </div>
            <div class="flex-1">
                <h3 class="text-base font-semibold text-ink-900" x-text="$store.confirm.title"></h3>
                <p class="mt-1.5 text-sm text-ink-500 leading-relaxed" x-text="$store.confirm.message"></p>
            </div>
        </div>

        <div class="mt-5 flex items-center justify-end gap-2.5 pt-3 border-t border-border-subtle">
            <button
                type="button"
                @click="$store.confirm.cancel()"
                class="px-3.5 py-2 text-xs font-medium rounded-md border border-border-strong bg-white text-ink-700 hover:bg-slate-50 cursor-pointer"
            >
                Cancel
            </button>
            <button
                type="button"
                @click="$store.confirm.proceed()"
                class="px-4 py-2 text-xs font-medium rounded-md text-white cursor-pointer"
                :class="$store.confirm.variant === 'danger' ? 'bg-danger-600 hover:bg-danger-700' : 'bg-teal-600 hover:bg-teal-700'"
                x-text="$store.confirm.confirmLabel"
            ></button>
        </div>
    </div>
</div>

