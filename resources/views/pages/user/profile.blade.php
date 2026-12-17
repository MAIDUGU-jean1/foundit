@extends('layouts.user')

@section('title', 'Profile & Settings — FoundIt')

@section('content')
    <div
        x-data="{
            fullName: @js($user['full_name']),
            email: @js($user['email']),
            phone: @js($user['phone']),
            department: @js($user['department']),
            emailNotifs: true,
            inAppNotifs: true,
            showPass: false,
            currentPass: '',
            newPass: '',
            confirmPass: '',
            saveProfile() {
                $store.toast.show('Your profile information has been updated.', 'success', 'Profile Saved');
            },
            updatePassword() {
                if (!this.currentPass || this.newPass.length < 8 || this.newPass !== this.confirmPass) {
                    $store.toast.show('Ensure your current password is entered and new passwords match (8+ characters).', 'danger', 'Password Error');
                    return;
                }
                this.currentPass = '';
                this.newPass = '';
                this.confirmPass = '';
                $store.toast.show('Your account password has been changed.', 'success', 'Password Updated');
            }
        }"
        class="max-w-4xl mx-auto space-y-6"
    >
        <div class="pb-6 border-b border-border-subtle">
            <h1 class="text-2xl font-bold tracking-tight text-ink-900">Profile &amp; Account Settings</h1>
            <p class="mt-1 text-sm text-ink-500">Manage your personal contact information, notification preferences, and security settings.</p>
        </div>

        {{-- Profile Information --}}
        <section class="bg-white rounded-md border border-border-subtle p-6">
            <div class="flex items-center gap-4 pb-5 border-b border-border-subtle">
                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-navy-900 text-lg font-bold text-white">
                    {{ $user['initials'] }}
                </div>
                <div>
                    <h2 class="text-base font-bold text-ink-900" x-text="fullName"></h2>
                    <p class="text-xs text-ink-500">{{ $user['student_id'] }} &bull; Member since {{ $user['created_at'] }}</p>
                    <div class="mt-1">
                        <x-ui.badge status="ACTIVE" size="xs">Verified Account</x-ui.badge>
                    </div>
                </div>
            </div>

            <form @submit.prevent="saveProfile" class="mt-5 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-ink-900 mb-1">Full Name</label>
                        <input type="text" x-model="fullName" required class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink-900 mb-1">Email Address</label>
                        <input type="email" x-model="email" required class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink-900 mb-1">Phone Number</label>
                        <input type="tel" x-model="phone" class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink-900 mb-1">Department / Affiliation</label>
                        <input type="text" x-model="department" class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none" />
                    </div>
                </div>

                <div class="pt-2 flex justify-end">
                    <x-ui.button type="submit" variant="primary" size="md">Save Profile Changes</x-ui.button>
                </div>
            </form>
        </section>

        {{-- Notification Settings --}}
        <section class="bg-white rounded-md border border-border-subtle p-6 space-y-4">
            <div class="pb-3 border-b border-border-subtle">
                <h2 class="text-sm font-bold text-ink-900">Notification Preferences</h2>
                <p class="text-xs text-ink-500">Choose how you receive updates about claim reviews and matching items.</p>
            </div>
            <label class="flex items-start justify-between gap-4 cursor-pointer">
                <div>
                    <p class="text-sm font-medium text-ink-900">Email Notifications</p>
                    <p class="text-xs text-ink-500">Receive emails when an ownership claim is approved, rejected, or ready for pickup.</p>
                </div>
                <input type="checkbox" x-model="emailNotifs" class="mt-1 h-4 w-4 rounded border-border-strong text-navy-900" />
            </label>
            <label class="flex items-start justify-between gap-4 cursor-pointer">
                <div>
                    <p class="text-sm font-medium text-ink-900">In-App Alerts</p>
                    <p class="text-xs text-ink-500">Show match suggestions and report status updates in the FoundIt notification bell.</p>
                </div>
                <input type="checkbox" x-model="inAppNotifs" class="mt-1 h-4 w-4 rounded border-border-strong text-navy-900" />
            </label>
        </section>

        {{-- Password Change --}}
        <section class="bg-white rounded-md border border-border-subtle p-6">
            <div class="pb-3 border-b border-border-subtle">
                <h2 class="text-sm font-bold text-ink-900">Change Password</h2>
                <p class="text-xs text-ink-500">Update your password regularly to keep your account secure.</p>
            </div>

            <form @submit.prevent="updatePassword" class="mt-4 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-ink-700 mb-1">Current Password</label>
                        <input :type="showPass ? 'text' : 'password'" x-model="currentPass" class="w-full rounded-md border border-border-strong px-3 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink-700 mb-1">New Password</label>
                        <input :type="showPass ? 'text' : 'password'" x-model="newPass" class="w-full rounded-md border border-border-strong px-3 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink-700 mb-1">Confirm New Password</label>
                        <input :type="showPass ? 'text' : 'password'" x-model="confirmPass" class="w-full rounded-md border border-border-strong px-3 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none" />
                    </div>
                </div>
                <div class="flex items-center justify-between pt-2">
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

