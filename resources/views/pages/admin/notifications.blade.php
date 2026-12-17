@extends('layouts.admin')

@section('title', 'Admin Notifications — FoundIt Admin')
@section('page-title', 'Administrative Notifications')
@section('page-subtitle', 'Alerts for new ownership claims, overdue handovers, and high-value property reports.')

@section('content')
    <div
        x-data="{
            items: @js($notifications),
            markRead(n) { n.is_read = true; },
            markAllRead() {
                this.items.forEach(n => n.is_read = true);
                $store.toast.show('All administrative notifications marked as read.', 'success');
            }
        }"
        class="max-w-4xl"
    >
        <div class="mb-4 flex items-center justify-end">
            <x-ui.button type="button" variant="outline" size="sm" @click="markAllRead()">Mark All as Read</x-ui.button>
        </div>

        <div class="bg-white rounded-md border border-border-subtle divide-y divide-border-subtle">
            <template x-for="n in items" :key="n.id">
                <div class="p-5 flex items-start justify-between gap-4" :class="!n.is_read ? 'bg-navy-50/45' : ''">
                    <div class="flex items-start gap-3">
                        <span class="mt-1.5 h-2.5 w-2.5 rounded-full shrink-0" :class="!n.is_read ? 'bg-amber-500' : 'bg-slate-300'"></span>
                        <div>
                            <div class="flex items-center gap-2">
                                <h2 class="text-sm font-semibold text-ink-900" x-text="n.title"></h2>
                                <span class="text-[10px] font-semibold uppercase px-1.5 py-0.5 rounded bg-slate-100 text-ink-500" x-text="n.type"></span>
                            </div>
                            <p class="mt-1 text-xs text-ink-700 leading-relaxed" x-text="n.message"></p>
                            <p class="mt-1.5 text-[11px] text-ink-400" x-text="n.created_at"></p>
                        </div>
                    </div>
                    <template x-if="!n.is_read">
                        <button type="button" @click="markRead(n)" class="text-xs font-semibold text-navy-900 hover:text-teal-600 shrink-0 cursor-pointer">Mark read</button>
                    </template>
                </div>
            </template>
        </div>
    </div>
@endsection

