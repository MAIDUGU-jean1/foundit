@extends('layouts.user')

@section('title', 'Notifications — FoundIt')

@section('content')
    <div
        x-data="{
            items: @js($notifications),
            onlyUnread: false,
            get filtered() {
                return this.onlyUnread ? this.items.filter(n => !n.is_read) : this.items;
            },
            markRead(n) {
                n.is_read = true;
            },
            markAllRead() {
                this.items.forEach(n => n.is_read = true);
                $store.toast.show('All notifications marked as read.', 'success');
            }
        }"
        class="max-w-4xl mx-auto"
    >
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-border-subtle">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-ink-900">Notifications</h1>
                <p class="mt-1 text-sm text-ink-500">Updates regarding your reported items, potential matches, and ownership claims.</p>
            </div>
            <div class="flex items-center gap-2">
                <button
                    type="button"
                    @click="onlyUnread = !onlyUnread"
                    :class="onlyUnread ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-ink-700 border-border-strong'"
                    class="px-3 py-1.5 rounded-md border text-xs font-semibold cursor-pointer"
                >
                    Unread Only
                </button>
                <x-ui.button type="button" variant="outline" size="sm" @click="markAllRead()">
                    Mark All Read
                </x-ui.button>
            </div>
        </div>

        <div class="mt-5 bg-white rounded-md border border-border-subtle divide-y divide-border-subtle">
            <template x-if="filtered.length === 0">
                <div class="p-10 text-center text-sm text-ink-500">
                    You are all caught up — no unread notifications.
                </div>
            </template>

            <template x-for="n in filtered" :key="n.id">
                <div class="p-5 flex items-start justify-between gap-4" :class="!n.is_read ? 'bg-navy-50/45' : ''">
                    <div class="flex items-start gap-3">
                        <span class="mt-1.5 h-2.5 w-2.5 rounded-full shrink-0" :class="!n.is_read ? 'bg-amber-500' : 'bg-slate-300'"></span>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-sm font-semibold text-ink-900" x-text="n.title"></h2>
                                <span class="text-[10px] font-semibold uppercase tracking-wide px-1.5 py-0.5 rounded bg-slate-100 text-ink-500" x-text="n.type"></span>
                            </div>
                            <p class="mt-1 text-xs text-ink-700 leading-relaxed" x-text="n.message"></p>
                            <p class="mt-1.5 text-[11px] text-ink-400" x-text="n.created_at"></p>
                        </div>
                    </div>

                    <template x-if="!n.is_read">
                        <button type="button" @click="markRead(n)" class="text-xs font-semibold text-navy-900 hover:text-teal-600 shrink-0 cursor-pointer">
                            Mark read
                        </button>
                    </template>
                </div>
            </template>
        </div>
    </div>
@endsection

