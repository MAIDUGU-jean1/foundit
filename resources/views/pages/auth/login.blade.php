@extends('layouts.auth')

@section('title', 'Sign In — FoundIt')

@section('content')
    <div x-data="{ showPassword: false }" class="bg-white rounded-md border border-border-subtle p-6 sm:p-8 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-ink-900">Sign in to FoundIt</h1>
            <p class="mt-1 text-sm text-ink-500">Access your reports, ownership claims, and recovery notifications.</p>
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

        <form method="POST" action="{{ route('login.attempt') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-ink-900 mb-1">Email Address</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    placeholder="name@university.edu"
                    required
                    autofocus
                    class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 placeholder:text-ink-400 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                />
                @error('email')
                    <p class="mt-1 text-xs text-danger-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="password" class="block text-sm font-medium text-ink-900">Password</label>
                    <a href="{{ route('password.request') }}" class="text-xs font-medium text-navy-700 hover:text-navy-900 hover:underline">
                        Forgot password?
                    </a>
                </div>
                <div class="relative">
                    <input
                        id="password"
                        name="password"
                        :type="showPassword ? 'text' : 'password'"
                        autocomplete="current-password"
                        placeholder="Enter your password"
                        required
                        class="w-full rounded-md border border-border-strong pl-3.5 pr-10 py-2 text-sm text-ink-900 placeholder:text-ink-400 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                    />
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1 text-ink-400 hover:text-ink-900 cursor-pointer"
                        :aria-label="showPassword ? 'Hide password' : 'Show password'"
                    >
                        <i data-lucide="eye" class="h-4 w-4" x-show="!showPassword"></i>
                        <i data-lucide="eye-off" class="h-4 w-4" x-show="showPassword" x-cloak></i>
                    </button>
                </div>
                @error('password')
                    <p class="mt-1 text-xs text-danger-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between pt-1">
                <label class="inline-flex items-center gap-2 text-xs text-ink-700 cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="rounded border-border-strong text-navy-900 focus:ring-navy-900/20" />
                    Keep me signed in on this device
                </label>
            </div>

            <x-ui.button type="submit" variant="primary" size="lg" class="w-full mt-2">
                Sign In
            </x-ui.button>
        </form>

        <div class="mt-6 pt-5 border-t border-border-subtle text-center text-xs text-ink-500 space-y-2">
            <p>
                New to FoundIt?
                <a href="{{ route('register') }}" class="font-semibold text-navy-900 hover:text-teal-600 hover:underline">Create an account</a>
            </p>
            <p>
                Property Desk Administrator?
                <a href="{{ route('admin.login') }}" class="font-medium text-teal-700 hover:underline">Administrator Sign In</a>
            </p>
        </div>
    </div>
@endsection
