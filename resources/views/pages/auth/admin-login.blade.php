@extends('layouts.auth')

@section('title', 'Administrator Sign In — FoundIt')

@section('content')
    <div x-data="{ showPassword: false }" class="bg-white rounded-md border border-border-subtle p-6 sm:p-8 shadow-xs">
        <div class="flex items-center gap-2.5">
            <span class="flex h-9 w-9 items-center justify-center rounded-md bg-navy-900 text-amber-400">
                <i data-lucide="shield-check" class="h-5 w-5"></i>
            </span>
            <div>
                <h1 class="text-xl font-bold text-ink-900">Administrator Sign In</h1>
                <p class="text-xs text-ink-500">Restricted to authorized Property Desk administrators.</p>
            </div>
        </div>

        @if(session('status'))
            <div class="mt-4">
                <x-ui.alert type="success">{{ session('status') }}</x-ui.alert>
            </div>
        @endif

        @if($errors->any())
            <div class="mt-4">
                <x-ui.alert type="danger">{{ $errors->first() }}</x-ui.alert>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.attempt') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="admin_email" class="block text-sm font-medium text-ink-900 mb-1">Administrator Email</label>
                <input
                    id="admin_email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    placeholder="admin@university.edu"
                    required
                    autofocus
                    class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 placeholder:text-ink-400 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                />
            </div>

            <div>
                <label for="admin_password" class="block text-sm font-medium text-ink-900 mb-1">Password</label>
                <div class="relative">
                    <input
                        id="admin_password"
                        name="password"
                        :type="showPassword ? 'text' : 'password'"
                        autocomplete="current-password"
                        placeholder="Enter administrator password"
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

            <label class="inline-flex items-center gap-2 text-xs text-ink-700 cursor-pointer pt-1">
                <input type="checkbox" name="remember" value="1" class="rounded border-border-strong text-navy-900" />
                Keep administrator session active
            </label>

            <x-ui.button type="submit" variant="primary" size="lg" class="w-full mt-2">
                <i data-lucide="lock" class="h-4 w-4"></i>
                Sign In to Admin Portal
            </x-ui.button>
        </form>

        <div class="mt-6 pt-5 border-t border-border-subtle text-center text-xs text-ink-500">
            <a href="{{ route('login') }}" class="font-medium text-navy-900 hover:text-teal-600 hover:underline">
                &larr; Standard User Sign In
            </a>
        </div>
    </div>
@endsection

