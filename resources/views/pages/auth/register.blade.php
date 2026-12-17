@extends('layouts.auth')

@section('title', 'Create Account — FoundIt')

@section('content')
    <div
        x-data="{
            fullName: '',
            email: '',
            phone: '',
            password: '',
            confirmPassword: '',
            showPassword: false,
            error: '',
            submit() {
                this.error = '';
                if (!this.fullName || !this.email || !this.password) {
                    this.error = 'Please complete all required fields.';
                    return;
                }
                if (this.password.length < 8) {
                    this.error = 'Password must be at least 8 characters long.';
                    return;
                }
                if (this.password !== this.confirmPassword) {
                    this.error = 'Password confirmation does not match.';
                    return;
                }
                $store.toast.show('Account created. Please verify your email address.', 'success', 'Registration Complete');
                setTimeout(() => window.location.href = '{{ route('verification.notice') }}', 700);
            }
        }"
        class="bg-white rounded-md border border-border-subtle p-6 sm:p-8 shadow-xs"
    >
        <div>
            <h1 class="text-xl font-bold text-ink-900">Create your FoundIt account</h1>
            <p class="mt-1 text-sm text-ink-500">Register with your institutional or personal email to report and claim belongings.</p>
        </div>

        <template x-if="error">
            <div class="mt-4 rounded-md border border-danger-600/30 bg-danger-50 px-3.5 py-2.5 text-xs text-danger-700" x-text="error"></div>
        </template>

        <form @submit.prevent="submit" class="mt-5 space-y-4" novalidate>
            <div>
                <label for="full_name" class="block text-sm font-medium text-ink-900 mb-1">Full Name</label>
                <input
                    id="full_name"
                    type="text"
                    x-model="fullName"
                    placeholder="e.g. Samuel Adeyemi"
                    required
                    class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 placeholder:text-ink-400 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="reg_email" class="block text-sm font-medium text-ink-900 mb-1">Email Address</label>
                    <input
                        id="reg_email"
                        type="email"
                        x-model="email"
                        placeholder="name@university.edu"
                        required
                        class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 placeholder:text-ink-400 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                    />
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-ink-900 mb-1">Phone Number</label>
                    <input
                        id="phone"
                        type="tel"
                        x-model="phone"
                        placeholder="+234 800 000 0000"
                        class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 placeholder:text-ink-400 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                    />
                </div>
            </div>

            <div>
                <label for="reg_password" class="block text-sm font-medium text-ink-900 mb-1">Password</label>
                <div class="relative">
                    <input
                        id="reg_password"
                        :type="showPassword ? 'text' : 'password'"
                        x-model="password"
                        placeholder="Minimum 8 characters"
                        required
                        class="w-full rounded-md border border-border-strong pl-3.5 pr-10 py-2 text-sm text-ink-900 placeholder:text-ink-400 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                    />
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1 text-ink-400 hover:text-ink-900 cursor-pointer"
                    >
                        <i data-lucide="eye" class="h-4 w-4" x-show="!showPassword"></i>
                        <i data-lucide="eye-off" class="h-4 w-4" x-show="showPassword" x-cloak></i>
                    </button>
                </div>
            </div>

            <div>
                <label for="confirm_password" class="block text-sm font-medium text-ink-900 mb-1">Confirm Password</label>
                <input
                    id="confirm_password"
                    :type="showPassword ? 'text' : 'password'"
                    x-model="confirmPassword"
                    placeholder="Re-enter your password"
                    required
                    class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 placeholder:text-ink-400 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                />
            </div>

            <x-ui.button type="submit" variant="primary" size="lg" class="w-full mt-2">
                Create Account
            </x-ui.button>
        </form>

        <p class="mt-5 pt-4 border-t border-border-subtle text-center text-xs text-ink-500">
            Already have an account?
            <a href="{{ route('login') }}" class="font-semibold text-navy-900 hover:text-teal-600 hover:underline">Sign in</a>
        </p>
    </div>
@endsection

