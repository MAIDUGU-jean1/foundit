@extends('layouts.auth')

@section('title', 'Set New Password — FoundIt')

@section('content')
    <div x-data="{ show: false }" class="bg-white rounded-md border border-border-subtle p-6 sm:p-8 shadow-xs">
        <h1 class="text-xl font-bold text-ink-900">Choose a new password</h1>
        <p class="mt-1 text-sm text-ink-500">Use at least 8 characters combining letters, numbers, and symbols.</p>

        @if($errors->any())
            <div class="mt-4">
                <x-ui.alert type="danger">{{ $errors->first() }}</x-ui.alert>
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="mt-5 space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token ?? '' }}" />

            <div>
                <label for="reset_email" class="block text-sm font-medium text-ink-900 mb-1">Email Address</label>
                <input
                    id="reset_email"
                    name="email"
                    type="email"
                    value="{{ old('email', $email ?? '') }}"
                    required
                    class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none"
                />
            </div>

            <div>
                <label for="new_pass" class="block text-sm font-medium text-ink-900 mb-1">New Password</label>
                <div class="relative">
                    <input
                        id="new_pass"
                        name="password"
                        :type="show ? 'text' : 'password'"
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
                <label for="password_confirmation" class="block text-sm font-medium text-ink-900 mb-1">Confirm New Password</label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    :type="show ? 'text' : 'password'"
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
