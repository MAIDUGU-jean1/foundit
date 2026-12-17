@extends('layouts.admin')

@section('title', 'User Management — FoundIt Admin')
@section('page-title', 'User Management')
@section('page-subtitle', 'Search registered users, review reporting and claim history, and manage account status.')

@section('content')
    <div
        x-data="{
            users: @js($users),
            query: '',
            statusFilter: '',
            profileModal: false,
            selectedUser: null,
            get filtered() {
                return this.users.filter(u => {
                    const q = this.query.trim().toLowerCase();
                    const mq = !q || u.full_name.toLowerCase().includes(q) || u.email.toLowerCase().includes(q) || u.department.toLowerCase().includes(q);
                    const ms = !this.statusFilter || (this.statusFilter === 'ACTIVE' ? u.is_active : !u.is_active);
                    return mq && ms;
                });
            },
            openProfile(user) {
                this.selectedUser = user;
                this.profileModal = true;
            },
            toggleStatus(user) {
                const action = user.is_active ? 'Deactivate' : 'Activate';
                $store.confirm.ask({
                    title: action + ' User Account?',
                    message: action + ' account for ' + user.full_name + ' (' + user.email + ')? ' + (user.is_active ? 'Deactivated users cannot submit new reports or claims.' : 'The user will regain access to the FoundIt portal.'),
                    confirmLabel: action + ' Account',
                    variant: user.is_active ? 'danger' : 'success',
                    onConfirm: () => {
                        user.is_active = !user.is_active;
                        $store.toast.show(user.full_name + ' is now ' + (user.is_active ? 'Active' : 'Inactive') + '.', 'success');
                    }
                });
            }
        }"
    >
        <div class="bg-white rounded-md border border-border-subtle p-4 flex flex-col sm:flex-row gap-3 items-stretch sm:items-center justify-between">
            <div class="flex flex-1 gap-3 flex-col sm:flex-row">
                <div class="relative flex-1 max-w-md">
                    <i data-lucide="search" class="h-4 w-4 text-ink-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <input type="text" x-model="query" placeholder="Search by name, email, or department..." class="w-full rounded-md border border-border-strong pl-9 pr-3 py-2 text-xs text-ink-900 focus:border-navy-900 focus:outline-none" />
                </div>
                <select x-model="statusFilter" class="rounded-md border border-border-strong px-3 py-2 text-xs bg-white text-ink-900">
                    <option value="">All Account Statuses</option>
                    <option value="ACTIVE">Active Accounts</option>
                    <option value="INACTIVE">Deactivated Accounts</option>
                </select>
            </div>
            <p class="text-xs text-ink-500"><strong class="text-ink-900" x-text="filtered.length"></strong> registered users</p>
        </div>

        <div class="mt-5 bg-white rounded-md border border-border-subtle overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-[11px] font-semibold uppercase tracking-wider text-ink-500 border-b border-border-subtle">
                        <tr>
                            <th class="px-5 py-3">User</th>
                            <th class="px-4 py-3">Department</th>
                            <th class="px-4 py-3">Reports</th>
                            <th class="px-4 py-3">Claims</th>
                            <th class="px-4 py-3">Joined</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle text-xs">
                        <template x-for="user in filtered" :key="user.id">
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-ink-900" x-text="user.full_name"></p>
                                    <p class="text-[11px] text-ink-400" x-text="user.email"></p>
                                </td>
                                <td class="px-4 py-3.5 text-ink-700" x-text="user.department"></td>
                                <td class="px-4 py-3.5 font-semibold text-ink-900" x-text="user.reports_count"></td>
                                <td class="px-4 py-3.5 font-semibold text-ink-900" x-text="user.claims_count"></td>
                                <td class="px-4 py-3.5 text-ink-500" x-text="user.joined_at"></td>
                                <td class="px-4 py-3.5">
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 text-[11px] font-semibold rounded border"
                                        :class="user.is_active ? 'bg-teal-100 text-teal-700 border-teal-600/25' : 'bg-slate-100 text-slate-600 border-slate-300'"
                                        x-text="user.is_active ? 'Active' : 'Inactive'"
                                    ></span>
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                    <button type="button" @click="openProfile(user)" class="font-semibold text-navy-900 hover:text-teal-600 cursor-pointer">View Profile</button>
                                    <button
                                        type="button"
                                        @click="toggleStatus(user)"
                                        class="font-semibold cursor-pointer"
                                        :class="user.is_active ? 'text-danger-600 hover:underline' : 'text-teal-700 hover:underline'"
                                        x-text="user.is_active ? 'Deactivate' : 'Activate'"
                                    ></button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- User Profile & History Modal --}}
        <x-ui.modal show="profileModal" title="User Account Summary" subtitle="Contact information and activity overview." maxWidth="max-w-lg">
            <template x-if="selectedUser">
                <div class="space-y-4 text-xs">
                    <div class="flex items-center justify-between pb-3 border-b border-border-subtle">
                        <div>
                            <h4 class="text-base font-bold text-ink-900" x-text="selectedUser.full_name"></h4>
                            <p class="text-ink-500" x-text="selectedUser.email + ' • ' + selectedUser.phone"></p>
                        </div>
                        <span
                            class="inline-flex items-center px-2.5 py-0.5 text-xs font-semibold rounded border"
                            :class="selectedUser.is_active ? 'bg-teal-100 text-teal-700 border-teal-600/25' : 'bg-slate-100 text-slate-600 border-slate-300'"
                            x-text="selectedUser.is_active ? 'Active' : 'Inactive'"
                        ></span>
                    </div>

                    <div class="grid grid-cols-3 gap-3 text-center">
                        <div class="rounded border border-border-subtle bg-slate-50 p-3">
                            <p class="text-lg font-bold text-navy-900" x-text="selectedUser.reports_count"></p>
                            <p class="text-[11px] text-ink-500">Submitted Reports</p>
                        </div>
                        <div class="rounded border border-border-subtle bg-slate-50 p-3">
                            <p class="text-lg font-bold text-teal-700" x-text="selectedUser.claims_count"></p>
                            <p class="text-[11px] text-ink-500">Ownership Claims</p>
                        </div>
                        <div class="rounded border border-border-subtle bg-slate-50 p-3">
                            <p class="text-xs font-bold text-ink-900 mt-1" x-text="selectedUser.joined_at"></p>
                            <p class="text-[11px] text-ink-500 mt-1">Member Since</p>
                        </div>
                    </div>

                    <p class="text-ink-600"><strong class="text-ink-900">Department:</strong> <span x-text="selectedUser.department"></span></p>

                    <div class="pt-3 border-t border-border-subtle flex justify-end">
                        <x-ui.button type="button" variant="outline" size="sm" @click="profileModal = false">Close</x-ui.button>
                    </div>
                </div>
            </template>
        </x-ui.modal>
    </div>
@endsection

