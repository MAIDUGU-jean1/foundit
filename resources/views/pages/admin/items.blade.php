@extends('layouts.admin')

@section('title', 'Item Management — FoundIt Admin')
@section('page-title', 'Item Management')
@section('page-subtitle', 'Moderate lost and found item reports, inspect confidential details, and update report statuses.')

@section('content')
    <div
        x-data="{
            items: @js($items),
            query: '',
            type: '',
            category: '',
            location: '',
            status: '',
            inspectModal: false,
            activeItem: null,
            get filtered() {
                return this.items.filter(i => {
                    const q = this.query.trim().toLowerCase();
                    const mq = !q || i.title.toLowerCase().includes(q) || i.reference.toLowerCase().includes(q) || i.reporter_name.toLowerCase().includes(q);
                    const mt = !this.type || i.type === this.type;
                    const mc = !this.category || i.category === this.category;
                    const ml = !this.location || i.location === this.location;
                    const ms = !this.status || i.status === this.status;
                    return mq && mt && mc && ml && ms;
                });
            },
            openInspect(item) {
                this.activeItem = { ...item };
                this.inspectModal = true;
            },
            saveModeration() {
                const idx = this.items.findIndex(i => i.id === this.activeItem.id);
                if (idx !== -1) this.items[idx] = { ...this.activeItem };
                this.inspectModal = false;
                $store.toast.show('Item ' + this.activeItem.reference + ' updated successfully.', 'success', 'Moderation Saved');
            },
            deactivateItem(item) {
                $store.confirm.ask({
                    title: 'Close / Deactivate Report?',
                    message: 'Closing ' + item.reference + ' removes it from public search. Use this for duplicate, expired, or inappropriate reports.',
                    confirmLabel: 'Close Report',
                    variant: 'danger',
                    onConfirm: () => {
                        item.status = 'CLOSED';
                        $store.toast.show('Item ' + item.reference + ' marked as CLOSED.', 'info');
                    }
                });
            }
        }"
    >
        {{-- Filter Bar --}}
        <div class="bg-white rounded-md border border-border-subtle p-4 space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <div class="lg:col-span-2 relative">
                    <i data-lucide="search" class="h-4 w-4 text-ink-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <input type="text" x-model="query" placeholder="Search title, reference, or reporter..." class="w-full rounded-md border border-border-strong pl-9 pr-3 py-2 text-xs text-ink-900 focus:border-navy-900 focus:outline-none" />
                </div>

                <select x-model="type" class="rounded-md border border-border-strong px-3 py-2 text-xs bg-white text-ink-900 focus:border-navy-900 focus:outline-none">
                    <option value="">All Types (Lost &amp; Found)</option>
                    <option value="LOST">Lost Reports</option>
                    <option value="FOUND">Found Reports</option>
                </select>

                <select x-model="category" class="rounded-md border border-border-strong px-3 py-2 text-xs bg-white text-ink-900 focus:border-navy-900 focus:outline-none">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat['name'] }}">{{ $cat['name'] }}</option>
                    @endforeach
                </select>

                <select x-model="status" class="rounded-md border border-border-strong px-3 py-2 text-xs bg-white text-ink-900 focus:border-navy-900 focus:outline-none">
                    <option value="">All Statuses</option>
                    <option value="OPEN">Open</option>
                    <option value="MATCHED">Matched</option>
                    <option value="UNDER_REVIEW">Under Review</option>
                    <option value="RESOLVED">Resolved</option>
                    <option value="CLOSED">Closed</option>
                </select>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-border-subtle text-xs text-ink-500">
                <div class="flex items-center gap-2">
                    <span>Location:</span>
                    <select x-model="location" class="rounded border border-border-strong px-2 py-1 text-xs bg-white text-ink-900">
                        <option value="">All Campus Locations</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc['name'] }}">{{ $loc['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <p>Displaying <strong class="text-ink-900" x-text="filtered.length"></strong> reports</p>
            </div>
        </div>

        {{-- Items Table --}}
        <div class="mt-5 bg-white rounded-md border border-border-subtle overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-[11px] font-semibold uppercase tracking-wider text-ink-500 border-b border-border-subtle">
                        <tr>
                            <th class="px-5 py-3">Item</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Category</th>
                            <th class="px-4 py-3">Location</th>
                            <th class="px-4 py-3">Reporter</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle text-xs">
                        <template x-for="item in filtered" :key="item.id">
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <img :src="item.photo" alt="" class="h-9 w-12 rounded border border-border-subtle object-cover shrink-0 bg-slate-100" />
                                        <div class="min-w-0">
                                            <p class="font-semibold text-ink-900 truncate max-w-[220px]" x-text="item.title"></p>
                                            <p class="text-[11px] font-mono text-ink-400" x-text="item.reference + ' • ' + item.incident_date"></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center px-2 py-0.5 text-[11px] font-semibold rounded border" :class="item.type === 'FOUND' ? 'bg-teal-100 text-teal-700 border-teal-600/25' : 'bg-amber-100 text-amber-600 border-amber-500/30'" x-text="item.type"></span>
                                </td>
                                <td class="px-4 py-3.5 text-ink-700" x-text="item.category"></td>
                                <td class="px-4 py-3.5 text-ink-700" x-text="item.location"></td>
                                <td class="px-4 py-3.5 text-ink-700" x-text="item.reporter_name"></td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center px-2 py-0.5 text-[11px] font-semibold rounded border bg-navy-50 text-navy-900 border-navy-900/15" x-text="item.status.replace('_', ' ')"></span>
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                    <button type="button" @click="openInspect(item)" class="font-semibold text-navy-900 hover:text-teal-600 cursor-pointer">Inspect / Edit</button>
                                    <template x-if="item.status !== 'CLOSED'">
                                        <button type="button" @click="deactivateItem(item)" class="font-semibold text-danger-600 hover:underline cursor-pointer">Close</button>
                                    </template>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <div class="px-5 pb-4">
                <x-ui.pagination :from="1" :to="count($items)" :total="count($items)" :currentPage="1" :lastPage="1" />
            </div>
        </div>

        {{-- Admin Inspect / Moderate Item Modal --}}
        <x-ui.modal show="inspectModal" title="Inspect & Moderate Report" subtitle="Administrators can view confidential identifying details and update report status." maxWidth="max-w-2xl">
            <template x-if="activeItem">
                <form @submit.prevent="saveModeration" class="space-y-4">
                    <div class="flex flex-col sm:flex-row gap-4">
                        <img :src="activeItem.photo" alt="" class="h-28 w-40 rounded border border-border-subtle object-cover bg-slate-100 shrink-0" />
                        <div class="space-y-1 text-xs">
                            <p class="font-mono text-ink-400" x-text="activeItem.reference"></p>
                            <h4 class="text-base font-bold text-ink-900" x-text="activeItem.title"></h4>
                            <p class="text-ink-600" x-text="activeItem.location_path"></p>
                            <p class="text-ink-500">Reported by <strong x-text="activeItem.reporter_name"></strong> on <span x-text="activeItem.reported_at"></span></p>
                        </div>
                    </div>

                    <div class="rounded-md border border-amber-500/35 bg-amber-50/60 p-3.5 text-xs">
                        <div class="flex items-center justify-between mb-1">
                            <span class="font-bold text-ink-900">Confidential Identifying Details (Admin Only)</span>
                            <span class="px-1.5 py-0.5 rounded bg-amber-100 text-amber-600 font-semibold text-[10px]">PRIVATE</span>
                        </div>
                        <p class="text-ink-800 leading-relaxed" x-text="activeItem.private_identifying_details"></p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-ink-700 mb-1">Report Status</label>
                            <select x-model="activeItem.status" class="w-full rounded-md border border-border-strong px-3 py-2 text-xs bg-white text-ink-900">
                                <option value="OPEN">OPEN</option>
                                <option value="MATCHED">MATCHED</option>
                                <option value="UNDER_REVIEW">UNDER_REVIEW</option>
                                <option value="RESOLVED">RESOLVED</option>
                                <option value="CLOSED">CLOSED</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-ink-700 mb-1">Category</label>
                            <select x-model="activeItem.category" class="w-full rounded-md border border-border-strong px-3 py-2 text-xs bg-white text-ink-900">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat['name'] }}">{{ $cat['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-ink-700 mb-1">Public Description</label>
                        <textarea x-model="activeItem.description" rows="3" class="w-full rounded-md border border-border-strong px-3 py-2 text-xs text-ink-900"></textarea>
                    </div>

                    <div class="pt-3 border-t border-border-subtle flex items-center justify-end gap-2">
                        <x-ui.button type="button" variant="outline" size="sm" @click="inspectModal = false">Cancel</x-ui.button>
                        <x-ui.button type="submit" variant="primary" size="sm">Save Changes</x-ui.button>
                    </div>
                </form>
            </template>
        </x-ui.modal>
    </div>
@endsection

