<div
    x-data
    class="fixed bottom-4 right-4 z-50 flex flex-col gap-2 w-full max-w-sm pointer-events-none"
    aria-live="polite"
>
    <template x-for="item in $store.toast.items" :key="item.id">
        <div
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="pointer-events-auto flex items-start gap-3 rounded-md bg-white border shadow-lg px-4 py-3 text-sm"
            :class="{
                'border-l-4 border-l-teal-600 border-border-subtle': item.type === 'success',
                'border-l-4 border-l-danger-600 border-border-subtle': item.type === 'danger',
                'border-l-4 border-l-amber-500 border-border-subtle': item.type === 'warning',
                'border-l-4 border-l-navy-900 border-border-subtle': item.type === 'info',
            }"
        >
            <div class="flex-1 min-w-0">
                <p x-show="item.title" x-text="item.title" class="font-semibold text-ink-900 text-xs mb-0.5"></p>
                <p x-text="item.message" class="text-xs text-ink-700 leading-relaxed"></p>
            </div>
            <button
                type="button"
                @click="$store.toast.dismiss(item.id)"
                class="text-ink-400 hover:text-ink-900 text-xs font-medium cursor-pointer"
                aria-label="Dismiss notification"
            >
                &times;
            </button>
        </div>
    </template>
</div>

