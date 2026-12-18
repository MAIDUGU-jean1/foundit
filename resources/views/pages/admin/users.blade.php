@extends('layouts.admin')

@section('title', 'User Management — FoundIt Admin')
@section('page-title', 'User Management')
@section('page-subtitle', 'Search registered users from the database, inspect account profiles, and manage active status.')

@section('content')
    <div
        x-data="{
            profileModal: false,
            selectedUser: null,
            openProfile(user) {
                this.selectedUser = user;
                this.profileModal = true;
            },
            confirmToggle(formId, name, isActive) {
                const action = isActive ? 'Deactivate' : 'Activate';
                $store.confirm.ask({
                    title: action + ' User Account?',
                    message: action + ' account for ' + name + '? ' + (isActive ? 'Deactivated users will be signed out and blocked from logging in.' : 'The user will regain access to FoundIt.'),
                    confirmLabel: action + ' Account',
                    variant: isActive ? 'danger' : 'success',
                    onConfirm: () => document.getElementById(formId).submit()
                });
            }
        }"
        class="space-y-5"
    >
        {{-- Summary Stat Strip --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <x-ui.stat-card label="Total Accounts" :value="$counts['total']" icon="users" accent="navy" />
            <x-ui.stat-card label="Active Accounts" :value="$counts['active']" icon="user-check" accent="teal" />
            <x-ui.stat-card label="Deactivated" :value="$counts['inactive']" icon="user-x" accent="danger" />
            <x-ui.stat-card label="Administrators" :value="$counts['admins']" icon="shield" accent="amber" />
        </div>

        {{-- Database Search & Filter Bar --}}
        <form method="GET" action="{{ route('admin.users') }}" class="bg-white rounded-md border border-border-subtle p-4">
            <div class="flex flex-col lg:flex-row gap-3 items-stretch lg:items-center">
                <div class="relative flex-1">
                    <i data-lucide="search" class="h-4 w-4 text-ink-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <input
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Search by name, email, phone, department, or student ID..."
                        class="w-full rounded-md border border-border-strong pl-9 pr-3 py-2 text-xs text-ink-900 placeholder:text-ink-400 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                    />
                </div>

                <select name="role" class="rounded-md border border-border-strong px-3 py-2 text-xs bg-white text-ink-900 focus:border-navy-900 focus:outline-none">
                    <option value="" @selected($role === '')>All Roles</option>
                    <option value="USER" @selected($role === 'USER')>Ordinary Users</option>
                    <option value="ADMIN" @selected($role === 'ADMIN')>Administrators</option>
                </select>

                <select name="status" class="rounded-md border border-border-strong px-3 py-2 text-xs bg-white text-ink-900 focus:border-navy-900 focus:outline-none">
                    <option value="" @selected($status === '')>All Statuses</option>
                    <option value="ACTIVE" @selected($status === 'ACTIVE')>Active Only</option>
                    <option value="INACTIVE" @selected($status === 'INACTIVE')>Inactive Only</option>
                </select>

                <div class="flex items-center gap-2">
                    <x-ui.button type="submit" variant="primary" size="sm">
                        <i data-lucide="search" class="h-3.5 w-3.5"></i>
                        Search
                    </x-ui.button>
                    @if($search !== '' || $status !== '' || $role !== '')
                        <x-ui.button href="{{ route('admin.users') }}" variant="outline" size="sm">Reset</x-ui.button>
                    @endif
                </div>
            </div>
        </form>

        {{-- Users Table --}}
        <div class="bg-white rounded-md border border-border-subtle overflow-hidden">
            @if($users->isEmpty())
                <div class="p-10 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-md bg-navy-50 text-navy-900 mb-3">
                        <i data-lucide="users" class="h-6 w-6"></i>
                    </div>
                    <h3 class="text-sm font-semibold text-ink-900">No matching users found</h3>
                    <p class="mt-1 text-xs text-ink-500">Try adjusting your search query or status filter.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-[11px] font-semibold uppercase tracking-wider text-ink-500 border-b border-border-subtle">
                            <tr>
                                <th class="px-5 py-3">User</th>
                                <th class="px-4 py-3">Role</th>
                                <th class="px-4 py-3">Department / ID</th>
                                <th class="px-4 py-3">Phone</th>
                                <th class="px-4 py-3">Joined</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border-subtle text-xs">
                            @foreach($users as $user)
                                @php
                                    $userPayload = [
                                        'id' => $user->id,
                                        'name' => $user->name,
                                        'email' => $user->email,
                                        'phone' => $user->phone ?: 'Not provided',
                                        'department' => $user->department ?: 'Not specified',
                                        'student_id' => $user->student_id ?: '—',
                                        'office' => $user->office ?: '—',
                                        'role_label' => $user->role?->label() ?? 'User',
                                        'is_active' => $user->is_active,
                                        'joined_at' => $user->created_at?->format('Y-m-d') ?? '—',
                                        'verified' => $user->email_verified_at ? 'Verified' : 'Unverified',
                                    ];
                                @endphp
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-[11px] font-bold {{ $user->isAdmin() ? 'bg-amber-500 text-navy-950' : 'bg-navy-900 text-white' }}">
                                                {{ $user->initials() }}
                                            </span>
                                            <div class="min-w-0">
                                                <p class="font-semibold text-ink-900">{{ $user->name }}</p>
                                                <p class="text-[11px] text-ink-400">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide rounded border {{ $user->isAdmin() ? 'bg-amber-100 text-amber-600 border-amber-500/30' : 'bg-navy-50 text-navy-900 border-navy-900/15' }}">
                                            {{ $user->role?->label() ?? 'User' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <p class="text-ink-700">{{ $user->department ?: '—' }}</p>
                                        @if($user->student_id)
                                            <p class="text-[11px] font-mono text-ink-400">{{ $user->student_id }}</p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 text-ink-600 whitespace-nowrap">{{ $user->phone ?: '—' }}</td>
                                    <td class="px-4 py-3.5 text-ink-500 whitespace-nowrap">{{ $user->created_at?->format('Y-m-d') }}</td>
                                    <td class="px-4 py-3.5">
                                        <x-ui.badge :status="$user->is_active ? 'ACTIVE' : 'INACTIVE'" size="xs" />
                                    </td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                        <button
                                            type="button"
                                            @click='openProfile(@json($userPayload))'
                                            class="font-semibold text-navy-900 hover:text-teal-600 cursor-pointer"
                                        >
                                            View
                                        </button>

                                        @if(auth()->id() !== $user->id)
                                            <form
                                                id="toggle-user-{{ $user->id }}"
                                                method="POST"
                                                action="{{ route('admin.users.toggle-status', $user) }}"
                                                class="inline"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="button"
                                                    @click="confirmToggle('toggle-user-{{ $user->id }}', @js($user->name), {{ $user->is_active ? 'true' : 'false' }})"
                                                    class="font-semibold cursor-pointer {{ $user->is_active ? 'text-danger-600 hover:underline' : 'text-teal-700 hover:underline' }}"
                                                >
                                                    {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-[11px] text-ink-400">(You)</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($users->hasPages())
                    <div class="px-5 py-4 border-t border-border-subtle">
                        {{ $users->links() }}
                    </div>
                @endif
            @endif
        </div>

        {{-- User Profile Modal --}}
        <x-ui.modal show="profileModal" title="User Account Details" subtitle="Live account details fetched from the FoundIt database." maxWidth="max-w-lg">
            <template x-if="selectedUser">
                <div class="space-y-4 text-xs">
                    <div class="flex items-center justify-between pb-3 border-b border-border-subtle">
                        <div>
                            <h4 class="text-base font-bold text-ink-900" x-text="selectedUser.name"></h4>
                            <p class="text-ink-500" x-text="selectedUser.email"></p>
                        </div>
                        <span
                            class="inline-flex items-center px-2.5 py-0.5 text-xs font-semibold rounded border"
                            :class="selectedUser.is_active ? 'bg-teal-100 text-teal-700 border-teal-600/25' : 'bg-slate-100 text-slate-600 border-slate-300'"
                            x-text="selectedUser.is_active ? 'Active' : 'Inactive'"
                        ></span>
                    </div>

                    <dl class="grid grid-cols-2 gap-3">
                        <div class="rounded border border-border-subtle bg-slate-50 p-3">
                            <dt class="text-[11px] text-ink-500">Role</dt>
                            <dd class="font-semibold text-ink-900 mt-0.5" x-text="selectedUser.role_label"></dd>
                        </div>
                        <div class="rounded border border-border-subtle bg-slate-50 p-3">
                            <dt class="text-[11px] text-ink-500">Email Status</dt>
                            <dd class="font-semibold text-ink-900 mt-0.5" x-text="selectedUser.verified"></dd>
                        </div>
                        <div class="rounded border border-border-subtle bg-slate-50 p-3">
                            <dt class="text-[11px] text-ink-500">Phone</dt>
                            <dd class="font-medium text-ink-900 mt-0.5" x-text="selectedUser.phone"></dd>
                        </div>
                        <div class="rounded border border-border-subtle bg-slate-50 p-3">
                            <dt class="text-[11px] text-ink-500">Student / Staff ID</dt>
                            <dd class="font-mono font-medium text-ink-900 mt-0.5" x-text="selectedUser.student_id"></dd>
                        </div>
                        <div class="rounded border border-border-subtle bg-slate-50 p-3">
                            <dt class="text-[11px] text-ink-500">Department</dt>
                            <dd class="font-medium text-ink-900 mt-0.5" x-text="selectedUser.department"></dd>
                        </div>
                        <div class="rounded border border-border-subtle bg-slate-50 p-3">
                            <dt class="text-[11px] text-ink-500">Joined</dt>
                            <dd class="font-medium text-ink-900 mt-0.5" x-text="selectedUser.joined_at"></dd>
                        </div>
                    </dl>

                    <div class="pt-3 border-t border-border-subtle flex justify-end">
                        <x-ui.button type="button" variant="outline" size="sm" @click="profileModal = false">Close</x-ui.button>
                    </div>
                </div>
            </template>
        </x-ui.modal>
    </div>
@endsection
