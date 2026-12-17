<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Account — FoundIt')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas text-ink-900 antialiased">
    <div class="min-h-screen grid lg:grid-cols-12">
        {{-- Left Institutional Panel --}}
        <aside class="hidden lg:flex lg:col-span-5 flex-col justify-between bg-navy-900 text-white p-10 xl:p-12 border-r border-navy-800">
            <div>
                <a href="{{ route('landing') }}">
                    <x-brand-logo theme="dark" size="lg" :showTagline="true" />
                </a>

                <div class="mt-12 space-y-5">
                    <h2 class="text-2xl font-bold tracking-tight leading-snug">
                        Structured, verifiable recovery for campus belongings.
                    </h2>
                    <p class="text-sm text-slate-300 leading-relaxed">
                        FoundIt connects students, staff, and property administrators through a transparent reporting and ownership verification process.
                    </p>
                </div>

                <dl class="mt-10 space-y-4 text-sm">
                    <div class="flex items-start gap-3">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-white/10 text-teal-500">
                            <i data-lucide="shield-check" class="h-4 w-4"></i>
                        </div>
                        <div>
                            <dt class="font-semibold text-white">Confidential Ownership Verification</dt>
                            <dd class="text-xs text-slate-300 mt-0.5 leading-relaxed">Private identifying details are withheld from public listings and checked solely by administrators.</dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-white/10 text-amber-400">
                            <i data-lucide="map-pin" class="h-4 w-4"></i>
                        </div>
                        <div>
                            <dt class="font-semibold text-white">Campus Location Directory</dt>
                            <dd class="text-xs text-slate-300 mt-0.5 leading-relaxed">Pinpoint items by campus, faculty, building, library, laboratory, or lecture room.</dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-white/10 text-teal-500">
                            <i data-lucide="clipboard-check" class="h-4 w-4"></i>
                        </div>
                        <div>
                            <dt class="font-semibold text-white">Audited Physical Handovers</dt>
                            <dd class="text-xs text-slate-300 mt-0.5 leading-relaxed">Approved claims are tracked separately from physical collection at the Property Desk.</dd>
                        </div>
                    </div>
                </dl>
            </div>

            <div class="pt-6 border-t border-white/10 flex items-center justify-between text-xs text-slate-400">
                <span>University Property Management</span>
                <a href="{{ route('landing') }}" class="text-amber-400 hover:underline">Back to Home</a>
            </div>
        </aside>

        {{-- Right Form Panel --}}
        <main class="lg:col-span-7 flex flex-col justify-center px-4 py-10 sm:px-8 lg:px-14">
            <div class="w-full max-w-md mx-auto">
                <div class="lg:hidden mb-8 flex items-center justify-between">
                    <a href="{{ route('landing') }}">
                        <x-brand-logo theme="light" size="md" />
                    </a>
                    <a href="{{ route('landing') }}" class="text-xs font-medium text-navy-700 hover:underline">Home</a>
                </div>

                @yield('content')
            </div>
        </main>
    </div>

    <x-ui.toast />
</body>
</html>

