@extends('layouts.admin')

@section('title', 'Category Management — FoundIt Admin')
@section('page-title', 'Category Management')
@section('page-subtitle', 'Organize item classifications used across lost and found reporting forms.')

@section('content')
    <div
        x-data="{
            categories: @js($categories),
            modalOpen: false,
            isEdit: false,
            form: { id: null, name: '', description: '', is_active: true },
            openCreate() {
                this.isEdit = false;
                this.form = { id: null, name: '', description: '', is_active: true };
                this.modalOpen = true;
            },
            openEdit(cat) {
                this.isEdit = true;
                this.form = { ...cat };
                this.modalOpen = true;
            },
            save() {
                if (!this.form.name.trim()) return;
                if (this.isEdit) {
                    const idx = this.categories.findIndex(c => c.id === this.form.id);
                    if (idx !== -1) this.categories[idx] = { ...this.form };
                    $store.toast.show('Category updated.', 'success');
                } else {
                    this.categories.push({
                        id: Date.now(),
                        name: this.form.name.trim(),
                        description: this.form.description.trim(),
                        items_count: 0,
                        is_active: true,
                    });
                    $store.toast.show('Category "' + this.form.name + '" created.', 'success');
                }
                this.modalOpen = false;
            },
            toggleActive(cat) {
                const action = cat.is_active ? 'Deactivate' : 'Activate';
                $store.confirm.ask({
                    title: action + ' Category?',
                    message: action + ' "' + cat.name + '"? ' + (cat.is_active ? 'Users will not be able to select it for new reports.' : 'It will appear in reporting forms again.'),
                    confirmLabel: action,
                    variant: cat.is_active ? 'danger' : 'success',
                    onConfirm: () => {
                        cat.is_active = !cat.is_active;
                        $store.toast.show('Category status updated.', 'info');
                    }
                });
            }
        }"
    >
        <div class="mb-5 flex items-center justify-between gap-4">
            <p class="text-xs text-ink-500"><strong class="text-ink-900" x-text="categories.length"></strong> configured item categories</p>
            <x-ui.button type="button" variant="primary" size="sm" @click="openCreate()">
                <i data-lucide="plus" class="h-4 w-4"></i>
                Add Category
            </x-ui.button>
        </div>

        <div class="bg-white rounded-md border border-border-subtle overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-[11px] font-semibold uppercase tracking-wider text-ink-500 border-b border-border-subtle">
                        <tr>
                            <th class="px-5 py-3">Category Name</th>
                            <th class="px-4 py-3">Description</th>
                            <th class="px-4 py-3">Items Logged</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle text-xs">
                        <template x-for="cat in categories" :key="cat.id">
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5 font-semibold text-ink-900" x-text="cat.name"></td>
                                <td class="px-4 py-3.5 text-ink-600 max-w-md" x-text="cat.description"></td>
                                <td class="px-4 py-3.5 font-semibold text-ink-900" x-text="cat.items_count"></td>
                                <td class="px-4 py-3.5">
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 text-[11px] font-semibold rounded border"
                                        :class="cat.is_active ? 'bg-teal-100 text-teal-700 border-teal-600/25' : 'bg-slate-100 text-slate-600 border-slate-300'"
                                        x-text="cat.is_active ? 'Active' : 'Inactive'"
                                    ></span>
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                    <button type="button" @click="openEdit(cat)" class="font-semibold text-navy-900 hover:text-teal-600 cursor-pointer">Edit</button>
                                    <button
                                        type="button"
                                        @click="toggleActive(cat)"
                                        class="font-semibold cursor-pointer"
                                        :class="cat.is_active ? 'text-danger-600 hover:underline' : 'text-teal-700 hover:underline'"
                                        x-text="cat.is_active ? 'Deactivate' : 'Activate'"
                                    ></button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <x-ui.modal show="modalOpen" title="Category Details" subtitle="Create or update an item classification category." maxWidth="max-w-md">
            <form @submit.prevent="save" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-ink-700 mb-1">Category Name <span class="text-danger-600">*</span></label>
                    <input type="text" x-model="form.name" required placeholder="e.g. Electronics" class="w-full rounded-md border border-border-strong px-3 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-ink-700 mb-1">Description</label>
                    <textarea x-model="form.description" rows="3" placeholder="Brief description of items belonging to this category..." class="w-full rounded-md border border-border-strong px-3 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none"></textarea>
                </div>
                <div class="pt-3 border-t border-border-subtle flex justify-end gap-2">
                    <x-ui.button type="button" variant="outline" size="sm" @click="modalOpen = false">Cancel</x-ui.button>
                    <x-ui.button type="submit" variant="primary" size="sm">Save Category</x-ui.button>
                </div>
            </form>
        </x-ui.modal>
    </div>
@endsection

