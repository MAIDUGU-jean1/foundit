<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'FoundIt — Campus Lost & Found Property Management')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-canvas text-ink-900 antialiased" x-data="{ mobileNav: false }">
    {{-- Public Navigation Bar --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-border-subtle">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-4">
                <a href="{{ route('landing') }}" class="flex items-center">
                    <x-brand-logo theme="light" size="md" />
                </a>

                <nav class="hidden md:flex items-center gap-7 text-sm font-medium text-ink-700" aria-label="Main navigation">
                    <a href="{{ route('landing') }}" class="hover:text-navy-900 transition-colors">Home</a>
                    <a href="{{ route('items.index') }}" class="hover:text-navy-900 transition-colors">Browse Items</a>
                    <a href="{{ route('landing') }}#how-it-works" class="hover:text-navy-900 transition-colors">How It Works</a>
                    <a href="{{ route('landing') }}#about" class="hover:text-navy-900 transition-colors">About</a>
                    <a href="{{ route('landing') }}#contact" class="hover:text-navy-900 transition-colors">Contact</a>
                </nav>

                <div class="hidden md:flex items-center gap-2.5">
                    <x-ui.button href="{{ route('login') }}" variant="ghost" size="sm">Log In</x-ui.button>
                    <x-ui.button href="{{ route('register') }}" variant="primary" size="sm">Register</x-ui.button>
                </div>

                <button
                    type="button"
                    @click="mobileNav = !mobileNav"
                    class="md:hidden inline-flex items-center justify-center rounded-md p-2 text-ink-700 hover:bg-slate-100 cursor-pointer"
                    aria-label="Toggle navigation menu"
                >
                    <i data-lucide="menu" class="h-5 w-5" x-show="!mobileNav"></i>
                    <i data-lucide="x" class="h-5 w-5" x-show="mobileNav" x-cloak></i>
                </button>
            </div>
        </div>

        {{-- Mobile Navigation Panel --}}
        <div x-show="mobileNav" x-cloak x-transition class="md:hidden border-t border-border-subtle bg-white px-4 py-4 space-y-2">
            <a href="{{ route('landing') }}" @click="mobileNav = false" class="block px-3 py-2 rounded-md text-sm font-medium text-ink-700 hover:bg-slate-100">Home</a>
            <a href="{{ route('items.index') }}" @click="mobileNav = false" class="block px-3 py-2 rounded-md text-sm font-medium text-ink-700 hover:bg-slate-100">Browse Items</a>
            <a href="{{ route('landing') }}#how-it-works" @click="mobileNav = false" class="block px-3 py-2 rounded-md text-sm font-medium text-ink-700 hover:bg-slate-100">How It Works</a>
            <a href="{{ route('landing') }}#about" @click="mobileNav = false" class="block px-3 py-2 rounded-md text-sm font-medium text-ink-700 hover:bg-slate-100">About</a>
            <a href="{{ route('landing') }}#contact" @click="mobileNav = false" class="block px-3 py-2 rounded-md text-sm font-medium text-ink-700 hover:bg-slate-100">Contact</a>
            <div class="pt-3 mt-2 border-t border-border-subtle grid grid-cols-2 gap-2">
                <x-ui.button href="{{ route('login') }}" variant="outline" size="sm" class="w-full">Log In</x-ui.button>
                <x-ui.button href="{{ route('register') }}" variant="primary" size="sm" class="w-full">Register</x-ui.button>
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Institutional Footer --}}
    <footer id="contact" class="bg-navy-950 text-slate-300 border-t border-navy-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="md:col-span-2 space-y-3">
                    <x-brand-logo theme="dark" size="md" :showTagline="true" />
                    <p class="text-sm text-slate-400 max-w-md leading-relaxed pt-1">
                        A structured lost and found property management platform for university campuses and institutional communities. Report belongings, verify ownership securely, and record physical handovers with accountability.
                    </p>
                </div>

                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-amber-400 mb-3">Platform</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('items.index') }}" class="hover:text-white transition-colors">Browse Reported Items</a></li>
                        <li><a href="{{ route('report.lost') }}" class="hover:text-white transition-colors">Report Lost Item</a></li>
                        <li><a href="{{ route('report.found') }}" class="hover:text-white transition-colors">Report Found Item</a></li>
                        <li><a href="{{ route('user.dashboard') }}" class="hover:text-white transition-colors">User Portal</a></li>
                        <li><a href="{{ route('admin.dashboard') }}" class="hover:text-white transition-colors">Admin Portal</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-amber-400 mb-3">Property Desk Contact</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li class="flex items-start gap-2">
                            <i data-lucide="building-2" class="h-4 w-4 text-teal-500 mt-0.5 shrink-0"></i>
                            <span>Student Affairs Building, Room 104, Main Campus</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i data-lucide="clock" class="h-4 w-4 text-teal-500 shrink-0"></i>
                            <span>Mon – Fri, 8:00 AM – 5:00 PM</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i data-lucide="mail" class="h-4 w-4 text-teal-500 shrink-0"></i>
                            <span>lostandfound@university.edu</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i data-lucide="phone" class="h-4 w-4 text-teal-500 shrink-0"></i>
                            <span>+234 (0) 800 368 6348</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} FoundIt Property Management System. All rights reserved.</p>
                <div class="flex items-center gap-5">
                    <a href="{{ route('landing') }}#about" class="hover:text-white">Privacy &amp; Verification Policy</a>
                    <a href="{{ route('landing') }}#how-it-works" class="hover:text-white">Handover Guidelines</a>
                </div>
            </div>
        </div>
    </footer>

    <x-ui.toast />
    <x-ui.confirm-dialog />
</body>
</html>

