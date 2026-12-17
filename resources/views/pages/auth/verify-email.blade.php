@extends('layouts.auth')

@section('title', 'Verify Email — FoundIt')

@section('content')
    <div
        x-data="{ resent: false }"
        class="bg-white rounded-md border border-border-subtle p-6 sm:p-8 shadow-xs"
    >
        <div class="flex h-11 w-11 items-center justify-center rounded-md bg-teal-50 text-teal-600 border border-teal-600/20 mb-4">
            <i data-lucide="mail-check" class="h-5 w-5"></i>
        </div>

        <h1 class="text-xl font-bold text-ink-900">Verify your email address</h1>
        <p class="mt-2 text-sm text-ink-500 leading-relaxed">
            Before submitting lost/found reports or ownership claims, please confirm your email address by clicking the verification link we sent to your inbox.
        </p>

        <template x-if="resent">
            <div class="mt-4">
                <x-ui.alert type="success">
                    A fresh verification link has been sent to your registered email address.
                </x-ui.alert>
            </div>
        </template>

        <div class="mt-6 space-y-3">
            <x-ui.button
                type="button"
                variant="primary"
                size="lg"
                class="w-full"
                @click="resent = true; $store.toast.show('Verification email resent.', 'success')"
            >
                Resend Verification Email
            </x-ui.button>

            <x-ui.button href="{{ route('user.dashboard') }}" variant="outline" size="md" class="w-full">
                Continue to User Dashboard
            </x-ui.button>
        </div>

        <div class="mt-5 pt-4 border-t border-border-subtle flex items-center justify-between text-xs text-ink-500">
            <span>Wrong email address?</span>
            <a href="{{ route('login') }}" class="font-medium text-navy-900 hover:underline">Sign out</a>
        </div>
    </div>
@endsection

