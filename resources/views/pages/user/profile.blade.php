@extends('layouts.user')

@section('title', 'Profile & Settings — FoundIt')

@section('content')
    <div x-data="{ showPass: false }" class="max-w-4xl mx-auto space-y-6">
        <div class="pb-6 border-b border-border-subtle">
            <h1 class="text-2xl font-bold tracking-tight text-ink-900">Profile &amp; Account Settings</h1>
            <p class="mt-1 text-sm text-ink-500">Manage your personal contact information and password.</p>
        </div>

        @if($errors->any())
            <x-ui.alert type="danger">{{ $errors->first() }}</x-ui.alert>
        @endif

        {{-- Profile Information --}}
        <section class="bg-white rounded-md border border-border-subtle p-6">
            <div class="flex items-center gap-4 pb-5 border-b border-border-subtle">
                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-navy-900 text-lg font-bold text-white">
                    {{ $user->initials() }}
                </div>
                <div>
                    <h2 class="text-base font-bold text-ink-900">{{ $user->name }}</h2>
                    <p class="text-xs text-ink-500">{{ $user->student_id ?: 'Member' }} &bull; Joined {{ $user->created_at?->format('Y-m-d') }}</p>
                    <div class="mt-1">
                        <x-ui.badge status="ACTIVE" size="xs">{{ $user->email_verified_at ? 'Verified Account' : 'Unverified Email' }}</x-ui.badge>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-ink-900 mb-1">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink-900 mb-1">Email Address</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink-900 mb-1">Phone Number</label>
                        <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink-900 mb-1">Department / Affiliation</label>
                        <input type="text" name="department" value="{{ old('department', $user->department) }}" class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink-900 mb-1">Student / Staff ID</label>
                        <input type="text" name="student_id" value="{{ old('student_id', $user->student_id) }}" class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none" />
                    </div>
                </div>

                <div class="pt-2 flex justify-end">
                    <x-ui.button type="submit" variant="primary" size="md">Save Profile Changes</x-ui.button>
                </div>
            </form>
        </section>

        {{-- Password Change --}}
        <section class="bg-white rounded-md border border-border-subtle p-6">
            <div class="pb-3 border-b border-border-subtle">
                <h2 class="text-sm font-bold text-ink-900">Change Password</h2>
                <p class="text-xs text-ink-500">Update your password regularly to keep your account secure.</p>
            </div>

            <form method="POST" action="{{ route('profile.password') }}" class="mt-4 space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-ink-700 mb-1">Current Password</label>
                        <input :type="showPass ? 'text' : 'password'" name="current_password" required class="w-full rounded-md border border-border-strong px-3 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink-700 mb-1">New Password</label>
                        <input :type="showPass ? 'text' : 'password'" name="password" required class="w-full rounded-md border border-border-strong px-3 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink-700 mb-1">Confirm New Password</label>
                        <input :type="showPass ? 'text' : 'password'" name="password_confirmation" required class="w-full rounded-md border border-border-strong px-3 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none" />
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
