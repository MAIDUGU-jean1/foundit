@extends('layouts.admin')

@section('title', 'Location Management — FoundIt Admin')
@section('page-title', 'Location Management')
@section('page-subtitle', 'Maintain structured institutional locations with parent-child hierarchy (Campus, Faculty, Building, Library, Lab, Classroom).')

@section('content')
    <div
        x-data="{
            locations: @js($locations),
            typeFilter: '',
            modalOpen: false,
            isEdit: false,
            form: { id: null, name: '', type: 'BUILDING', parent_id: '', address: '', is_active: true },
            get filtered() {
                if (!this.typeFilter) return this.locations;
                return this.locations.filter(l => l.type === this.typeFilter);
            },
            openCreate() {
                this.isEdit = false;
                this.form = { id: null, name: '', type: 'BUILDING', parent_id: '', address: '', is_active: true };
                this.modalOpen = true;
            },
            openEdit(loc) {
                this.isEdit = true;
                this.form = { ...loc, parent_id: loc.parent_id || '' };
                this.modalOpen = true;
            },
            save() {
                if (!this.form.name.trim()) return;
                const parentObj = this.locations.find(l => String(l.id) === String(this.form.parent_id));
                const parentName = parentObj ? parentObj.name : '—';
                if (this.isEdit) {
                    const idx = this.locations.findIndex(l => l.id === this.form.id);
                    if (idx !== -1) {
                        this.locations[idx] = {
                            ...this.locations[idx],
                            name: this.form.name.trim(),
                            type: this.form.type,
                            parent_id: this.form.parent_id ? Number(this.form.parent_id) : null,
                            parent_name: parentName,
                            address: this.form.address.trim(),
                        };
                    }
                    $store.toast.show('Location updated.', 'success');
                } else {
                    this.locations.push({
                        id: Date.now(),
                        name: this.form.name.trim(),
                        type: this.form.type,
                        parent_id: this.form.parent_id ? Number(this.form.parent_id) : null,
                        parent_name: parentName,
                        address: this.form.address.trim(),
                        items_count: 0,
                        is_active: true,
                    });
                    $store.toast.show('Location "' + this.form.name + '" added.', 'success');
                }
                this.modalOpen = false;
            }
        }"
    >
        <div class="mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <select x-model="typeFilter" class="rounded-md border border-border-strong px-3 py-2 text-xs bg-white text-ink-900">
                    <option value="">All Location Types</option>
                    <option value="CAMPUS">Campus</option>
                    <option value="FACULTY">Faculty</option>
                    <option value="DEPARTMENT">Department</option>
                    <option value="BUILDING">Building</option>
                    <option value="LIBRARY">Library</option>
                    <option value="LABORATORY">Laboratory</option>
                    <option value="CLASSROOM">Classroom</option>
                    <option value="ROOM">Room</option>
                    <option value="PUBLIC_AREA">Public Area</option>
                </select>
                <span class="text-xs text-ink-500"><strong class="text-ink-900" x-text="filtered.length"></strong> locations</span>
            </div>

            <x-ui.button type="button" variant="primary" size="sm" @click="openCreate()">
                <i data-lucide="map-pin-plus" class="h-4 w-4"></i>
                Add Location
            </x-ui.button>
        </div>

        <div class="bg-white rounded-md border border-border-subtle overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-[11px] font-semibold uppercase tracking-wider text-ink-500 border-b border-border-subtle">
                        <tr>
                            <th class="px-5 py-3">Location Name</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Parent Location</th>
                            <th class="px-4 py-3">Address / Wing</th>
                            <th class="px-4 py-3">Items</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle text-xs">
                        <template x-for="loc in filtered" :key="loc.id">
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-2">
                                        <span x-show="loc.parent_id" class="text-slate-400 font-mono">↳</span>
                                        <span class="font-semibold text-ink-900" x-text="loc.name"></span>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide rounded bg-navy-50 text-navy-900 border border-navy-900/15" x-text="loc.type.replace('_', ' ')"></span>
                                </td>
                                <td class="px-4 py-3.5 text-ink-600" x-text="loc.parent_name"></td>
                                <td class="px-4 py-3.5 text-ink-500" x-text="loc.address"></td>
                                <td class="px-4 py-3.5 font-semibold text-ink-900" x-text="loc.items_count"></td>
                                <td class="px-5 py-3.5 text-right">
                                    <button type="button" @click="openEdit(loc)" class="font-semibold text-navy-900 hover:text-teal-600 cursor-pointer">Edit</button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <x-ui.modal show="modalOpen" title="Structured Location" subtitle="Define a campus, faculty, building, library, lab, or classroom." maxWidth="max-w-md">
            <form @submit.prevent="save" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-ink-700 mb-1">Location Name <span class="text-danger-600">*</span></label>
                    <input type="text" x-model="form.name" required placeholder="e.g. Physics Laboratory 102" class="w-full rounded-md border border-border-strong px-3 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-ink-700 mb-1">Location Type</label>
                        <select x-model="form.type" class="w-full rounded-md border border-border-strong px-3 py-2 text-xs bg-white text-ink-900">
                            <option value="CAMPUS">Campus</option>
                            <option value="FACULTY">Faculty</option>
                            <option value="DEPARTMENT">Department</option>
                            <option value="BUILDING">Building</option>
                            <option value="LIBRARY">Library</option>
                            <option value="LABORATORY">Laboratory</option>
                            <option value="CLASSROOM">Classroom</option>
                            <option value="ROOM">Room</option>
                            <option value="PUBLIC_AREA">Public Area</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink-700 mb-1">Parent Location</label>
                        <select x-model="form.parent_id" class="w-full rounded-md border border-border-strong px-3 py-2 text-xs bg-white text-ink-900">
                            <option value="">None (Top-level)</option>
                            <template x-for="opt in locations" :key="opt.id">
                                <option :value="opt.id" x-text="opt.name"></option>
                            </template>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ink-700 mb-1">Address / Wing Notes</label>
                    <input type="text" x-model="form.address" placeholder="e.g. Science Block, 1st Floor West Wing" class="w-full rounded-md border border-border-strong px-3 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none" />
                </div>

                <div class="pt-3 border-t border-border-subtle flex justify-end gap-2">
                    <x-ui.button type="button" variant="outline" size="sm" @click="modalOpen = false">Cancel</x-ui.button>
                    <x-ui.button type="submit" variant="primary" size="sm">Save Location</x-ui.button>
                </div>
            </form>
        </x-ui.modal>
    </div>
@endsection

