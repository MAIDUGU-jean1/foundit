@extends('layouts.auth')

@section('title', 'Forgot Password — FoundIt')

@section('content')
    <div
        x-data="{
            email: '',
            sent: false,
            submit() {
                if (!this.email) return;
                this.sent = true;
                $store.toast.show('If an account exists for that email, a password reset link has been sent.', 'info', 'Reset Link Requested');
            }
        }"
        class="bg-white rounded-md border border-border-subtle p-6 sm:p-8 shadow-xs"
    >
        <div class="flex h-10 w-10 items-center justify-center rounded-md bg-navy-50 text-navy-900 mb-4">
            <i data-lucide="key-round" class="h-5 w-5"></i>
        </div>

        <h1 class="text-xl font-bold text-ink-900">Reset your password</h1>
        <p class="mt-1 text-sm text-ink-500 leading-relaxed">
            Enter the email address associated with your FoundIt account and we will send you a password reset link.
        </p>

        <template x-if="sent">
            <div class="mt-5">
                <x-ui.alert type="success" title="Check your inbox">
                    A password reset link has been dispatched to <strong x-text="email"></strong>. You can also preview the
                    <a href="{{ route('password.reset') }}" class="underline font-semibold">Reset Password screen</a>.
                </x-ui.alert>
            </div>
        </template>

        <form @submit.prevent="submit" class="mt-5 space-y-4">
            <div>
                <label for="fp_email" class="block text-sm font-medium text-ink-900 mb-1">Email Address</label>
                <input
                    id="fp_email"
                    type="email"
                    x-model="email"
                    required
                    placeholder="name@university.edu"
                    class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                />
            </div>

            <x-ui.button type="submit" variant="primary" size="lg" class="w-full">
                Send Reset Link
            </x-ui.button>
        </form>

        <div class="mt-5 pt-4 border-t border-border-subtle text-center text-xs text-ink-500">
            <a href="{{ route('login') }}" class="inline-flex items-center gap-1 font-medium text-navy-900 hover:underline">
                <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
                Back to Sign In
            </a>
        </div>
    </div>
@endsection

