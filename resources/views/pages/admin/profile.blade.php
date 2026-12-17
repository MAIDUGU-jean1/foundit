@extends('layouts.admin')

@section('title', 'Admin Profile & Settings — FoundIt Admin')
@section('page-title', 'Admin Profile & Settings')
@section('page-subtitle', 'Manage your administrative credentials, office contact details, and password.')

@section('content')
    <div
        x-data="{
            fullName: @js($admin['full_name']),
            email: @js($admin['email']),
            phone: @js($admin['phone']),
            office: @js($admin['office']),
            showPass: false,
            currentPass: '',
            newPass: '',
            confirmPass: '',
            saveProfile() {
                $store.toast.show('Administrator profile updated.', 'success', 'Saved');
            },
            savePassword() {
                if (!this.currentPass || this.newPass.length < 8 || this.newPass !== this.confirmPass) {
                    $store.toast.show('Enter your current password and matching new passwords (8+ characters).', 'danger');
                    return;
                }
                this.currentPass = this.newPass = this.confirmPass = '';
                $store.toast.show('Administrator password changed successfully.', 'success', 'Password Updated');
            }
        }"
        class="max-w-4xl space-y-6"
    >
        <section class="bg-white rounded-md border border-border-subtle p-6">
            <div class="flex items-center gap-4 pb-5 border-b border-border-subtle">
                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-amber-500 text-navy-950 text-lg font-bold">
                    {{ $admin['initials'] }}
                </div>
                <div>
                    <h2 class="text-base font-bold text-ink-900" x-text="fullName"></h2>
                    <p class="text-xs text-ink-500">{{ $admin['role'] }} Administrator &bull; {{ $admin['office'] }}</p>
                </div>
            </div>

            <form @submit.prevent="saveProfile" class="mt-5 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-ink-700 mb-1">Full Name</label>
                        <input type="text" x-model="fullName" required class="w-full rounded-md border border-border-strong px-3 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink-700 mb-1">Institutional Email</label>
                        <input type="email" x-model="email" required class="w-full rounded-md border border-border-strong px-3 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink-700 mb-1">Desk Phone</label>
                        <input type="tel" x-model="phone" class="w-full rounded-md border border-border-strong px-3 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink-700 mb-1">Office / Unit</label>
                        <input type="text" x-model="office" class="w-full rounded-md border border-border-strong px-3 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none" />
                    </div>
                </div>
                <div class="flex justify-end pt-2">
                    <x-ui.button type="submit" variant="primary" size="md">Save Changes</x-ui.button>
                </div>
            </form>
        </section>

        <section class="bg-white rounded-md border border-border-subtle p-6">
            <div class="pb-3 border-b border-border-subtle">
                <h2 class="text-sm font-bold text-ink-900">Change Password</h2>
                <p class="text-xs text-ink-500">Keep administrative credentials secure.</p>
            </div>
            <form @submit.prevent="savePassword" class="mt-4 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-ink-700 mb-1">Current Password</label>
                        <input :type="showPass ? 'text' : 'password'" x-model="currentPass" class="w-full rounded-md border border-border-strong px-3 py-2 text-sm text-ink-900" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink-700 mb-1">New Password</label>
                        <input :type="showPass ? 'text' : 'password'" x-model="newPass" class="w-full rounded-md border border-border-strong px-3 py-2 text-sm text-ink-900" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink-700 mb-1">Confirm New Password</label>
                        <input :type="showPass ? 'text' : 'password'" x-model="confirmPass" class="w-full rounded-md border border-border-strong px-3 py-2 text-sm text-ink-900" />
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-2 text-xs text-ink-600 cursor-pointer">
                        <input type="checkbox" x-model="showPass" class="rounded border-border-strong" />
                        Show passwords
                    </label>
                    <x-ui.button type="submit" variant="outline" size="md">Update Password</x-ui.button>
                </div>
            </form>
        </section>
    </div>
@endsection

