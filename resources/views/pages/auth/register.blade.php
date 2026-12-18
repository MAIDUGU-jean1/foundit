@extends('layouts.auth')

@section('title', 'Create Account — FoundIt')

@section('content')
    <div x-data="{ showPassword: false }" class="bg-white rounded-md border border-border-subtle p-6 sm:p-8 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-ink-900">Create your FoundIt account</h1>
            <p class="mt-1 text-sm text-ink-500">Register with your institutional or personal email to report and claim belongings.</p>
        </div>

        @if($errors->any())
            <div class="mt-4">
                <x-ui.alert type="danger">{{ $errors->first() }}</x-ui.alert>
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}" class="mt-5 space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-ink-900 mb-1">Full Name <span class="text-danger-600">*</span></label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    placeholder="e.g. Samuel Adeyemi"
                    required
                    autofocus
                    class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 placeholder:text-ink-400 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                />
                @error('name')
                    <p class="mt-1 text-xs text-danger-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="reg_email" class="block text-sm font-medium text-ink-900 mb-1">Email Address <span class="text-danger-600">*</span></label>
                    <input
                        id="reg_email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        placeholder="name@university.edu"
                        required
                        class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 placeholder:text-ink-400 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                    />
                    @error('email')
                        <p class="mt-1 text-xs text-danger-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-ink-900 mb-1">Phone Number</label>
                    <input
                        id="phone"
                        name="phone"
                        type="tel"
                        value="{{ old('phone') }}"
                        placeholder="+234 800 000 0000"
                        class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 placeholder:text-ink-400 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                    />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="department" class="block text-sm font-medium text-ink-900 mb-1">Department / Faculty</label>
                    <input
                        id="department"
                        name="department"
                        type="text"
                        value="{{ old('department') }}"
                        placeholder="e.g. Computer Science"
                        class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 placeholder:text-ink-400 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                    />
                </div>
                <div>
                    <label for="student_id" class="block text-sm font-medium text-ink-900 mb-1">Student / Staff ID</label>
                    <input
                        id="student_id"
                        name="student_id"
                        type="text"
                        value="{{ old('student_id') }}"
                        placeholder="e.g. CSC/2024/0123"
                        class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 placeholder:text-ink-400 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                    />
                </div>
            </div>

            <div>
                <label for="reg_password" class="block text-sm font-medium text-ink-900 mb-1">Password <span class="text-danger-600">*</span></label>
                <div class="relative">
                    <input
                        id="reg_password"
                        name="password"
                        :type="showPassword ? 'text' : 'password'"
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
                @error('password')
                    <p class="mt-1 text-xs text-danger-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-ink-900 mb-1">Confirm Password <span class="text-danger-600">*</span></label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    :type="showPassword ? 'text' : 'password'"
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
