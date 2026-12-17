@extends('layouts.auth')

@section('title', 'Set New Password — FoundIt')

@section('content')
    <div
        x-data="{
            password: '',
            confirm: '',
            show: false,
            error: '',
            submit() {
                this.error = '';
                if (this.password.length < 8) {
                    this.error = 'New password must be at least 8 characters.';
                    return;
                }
                if (this.password !== this.confirm) {
                    this.error = 'Passwords do not match.';
                    return;
                }
                $store.toast.show('Your password has been updated. You may now sign in.', 'success', 'Password Reset');
                setTimeout(() => window.location.href = '{{ route('login') }}', 700);
            }
        }"
        class="bg-white rounded-md border border-border-subtle p-6 sm:p-8 shadow-xs"
    >
        <h1 class="text-xl font-bold text-ink-900">Choose a new password</h1>
        <p class="mt-1 text-sm text-ink-500">Use at least 8 characters combining letters, numbers, and symbols.</p>

        <template x-if="error">
            <div class="mt-4 rounded-md border border-danger-600/30 bg-danger-50 px-3.5 py-2.5 text-xs text-danger-700" x-text="error"></div>
        </template>

        <form @submit.prevent="submit" class="mt-5 space-y-4">
            <div>
                <label for="new_pass" class="block text-sm font-medium text-ink-900 mb-1">New Password</label>
                <div class="relative">
                    <input
                        id="new_pass"
                        :type="show ? 'text' : 'password'"
                        x-model="password"
                        required
                        placeholder="Enter new password"
                        class="w-full rounded-md border border-border-strong pl-3.5 pr-10 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                    />
                    <button type="button" @click="show = !show" class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1 text-ink-400 hover:text-ink-900 cursor-pointer">
                        <i data-lucide="eye" class="h-4 w-4" x-show="!show"></i>
                        <i data-lucide="eye-off" class="h-4 w-4" x-show="show" x-cloak></i>
                    </button>
                </div>
            </div>

            <div>
                <label for="confirm_new_pass" class="block text-sm font-medium text-ink-900 mb-1">Confirm New Password</label>
                <input
                    id="confirm_new_pass"
                    :type="show ? 'text' : 'password'"
                    x-model="confirm"
                    required
                    placeholder="Re-enter new password"
                    class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                />
            </div>

            <x-ui.button type="submit" variant="primary" size="lg" class="w-full">
                Update Password
            </x-ui.button>
        </form>
    </div>
@endsection

