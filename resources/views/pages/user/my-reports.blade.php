@extends('layouts.user')

@section('title', 'My Reports — FoundIt')

@section('content')
    <div
        x-data="{
            reports: @js($reports),
            tab: 'ALL',
            editModal: false,
            editing: null,
            get filtered() {
                if (this.tab === 'ALL') return this.reports;
                return this.reports.filter(r => r.type === this.tab);
            },
            openEdit(report) {
                this.editing = { ...report };
                this.editModal = true;
            },
            saveEdit() {
                const idx = this.reports.findIndex(r => r.id === this.editing.id);
                if (idx !== -1) {
                    this.reports[idx] = { ...this.editing };
                }
                this.editModal = false;
                $store.toast.show('Report ' + this.editing.reference + ' has been updated.', 'success', 'Report Updated');
            },
            closeReport(report) {
                $store.confirm.ask({
                    title: 'Close This Report?',
                    message: 'Closing ' + report.reference + ' will mark it as CLOSED and remove it from active campus matching.',
                    confirmLabel: 'Close Report',
                    variant: 'danger',
                    onConfirm: () => {
                        report.status = 'CLOSED';
                        $store.toast.show('Report ' + report.reference + ' has been closed.', 'info');
                    }
                });
            }
        }"
    >
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-border-subtle">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-ink-900">My Reports</h1>
                <p class="mt-1 text-sm text-ink-500">Manage the lost and found item reports you have submitted.</p>
            </div>
            <div class="flex items-center gap-2">
                <x-ui.button href="{{ route('report.lost') }}" variant="amber" size="sm">Report Lost</x-ui.button>
                <x-ui.button href="{{ route('report.found') }}" variant="secondary" size="sm">Report Found</x-ui.button>
            </div>
        </div>

        {{-- Tabs --}}
        <div class="mt-5 flex items-center gap-2 border-b border-border-subtle pb-3">
            @foreach(['ALL' => 'All My Reports', 'LOST' => 'My Lost Items', 'FOUND' => 'My Found Items'] as $k => $lbl)
                <button
                    type="button"
                    @click="tab = '{{ $k }}'"
                    :class="tab === '{{ $k }}' ? 'bg-navy-900 text-white' : 'bg-white text-ink-700 border border-border-subtle hover:bg-slate-50'"
                    class="px-3.5 py-1.5 rounded-md text-xs font-semibold transition-colors cursor-pointer"
                >
                    {{ $lbl }}
                </button>
            @endforeach
        </div>

        {{-- Table --}}
        <div class="mt-5 bg-white rounded-md border border-border-subtle overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-[11px] font-semibold uppercase tracking-wider text-ink-500 border-b border-border-subtle">
                        <tr>
                            <th class="px-5 py-3">Item</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Category</th>
                            <th class="px-4 py-3">Location</th>
                            <th class="px-4 py-3">Incident Date</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle text-xs">
                        <template x-for="r in filtered" :key="r.id">
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <img :src="r.photo" alt="" class="h-9 w-12 rounded border border-border-subtle object-cover shrink-0 bg-slate-100" />
                                        <div class="min-w-0">
                                            <p class="font-semibold text-ink-900 truncate max-w-[220px]" x-text="r.title"></p>
                                            <p class="text-[11px] font-mono text-ink-400" x-text="r.reference"></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 text-[11px] font-semibold rounded border"
                                        :class="r.type === 'FOUND' ? 'bg-teal-100 text-teal-700 border-teal-600/25' : 'bg-amber-100 text-amber-600 border-amber-500/30'"
                                        x-text="r.type"
                                    ></span>
                                </td>
                                <td class="px-4 py-3.5 text-ink-700" x-text="r.category"></td>
                                <td class="px-4 py-3.5 text-ink-700" x-text="r.location"></td>
                                <td class="px-4 py-3.5 text-ink-500" x-text="r.incident_date"></td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center px-2 py-0.5 text-[11px] font-semibold rounded border bg-navy-50 text-navy-900 border-navy-900/15" x-text="r.status.replace('_', ' ')"></span>
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                    <a :href="'/items/' + r.id" class="font-semibold text-navy-900 hover:text-teal-600">View</a>
                                    <template x-if="r.status === 'OPEN'">
                                        <button type="button" @click="openEdit(r)" class="font-semibold text-ink-700 hover:text-navy-900 cursor-pointer">Edit</button>
                                    </template>
                                    <template x-if="r.status !== 'CLOSED' && r.status !== 'RESOLVED'">
                                        <button type="button" @click="closeReport(r)" class="font-semibold text-danger-600 hover:underline cursor-pointer">Close</button>
                                    </template>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Edit Report Modal --}}
        <x-ui.modal show="editModal" title="Edit Item Report" subtitle="Update public details for open reports." maxWidth="max-w-lg">
            <template x-if="editing">
                <form @submit.prevent="saveEdit" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-ink-900 mb-1">Item Title</label>
                        <input type="text" x-model="editing.title" required class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink-900 mb-1">Public Description</label>
                        <textarea x-model="editing.description" rows="4" required class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none"></textarea>
                    </div>
                    <div class="pt-3 border-t border-border-subtle flex items-center justify-end gap-2">
                        <x-ui.button type="button" variant="outline" size="sm" @click="editModal = false">Cancel</x-ui.button>
                        <x-ui.button type="submit" variant="primary" size="sm">Save Changes</x-ui.button>
                    </div>
                </form>
            </template>
        </x-ui.modal>
    </div>
@endsection

