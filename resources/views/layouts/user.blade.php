@php
    $authUser = auth()->user();
    $navItems = [
        ['label' => 'Dashboard', 'route' => 'user.dashboard', 'icon' => 'layout-dashboard', 'auth' => true],
        ['label' => 'Browse Items', 'route' => 'items.index', 'icon' => 'search', 'auth' => false],
        ['label' => 'My Reports', 'route' => 'user.reports', 'icon' => 'file-text', 'auth' => true],
        ['label' => 'My Claims', 'route' => 'user.claims', 'icon' => 'shield-check', 'auth' => true],
    ];
    $unreadCount = $authUser
        ? count(array_filter(\App\Support\FoundItMockData::userNotifications(), fn ($n) => ! $n['is_read']))
        : 0;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'FoundIt — User Portal')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-canvas text-ink-900 antialiased" x-data="{ mobileMenu: false, reportMenu: false, userMenu: false }">
    {{-- Top Navigation Bar --}}
    <header class="sticky top-0 z-40 bg-white border-b border-border-subtle">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-4">
                {{-- Brand & Primary Links --}}
                <div class="flex items-center gap-8">
                    <a href="{{ $authUser ? route('user.dashboard') : route('landing') }}" class="flex items-center shrink-0">
                        <x-brand-logo theme="light" size="sm" />
                    </a>

                    <nav class="hidden lg:flex items-center gap-1" aria-label="User navigation">
                        @foreach($navItems as $item)
                            @if(!$item['auth'] || $authUser)
                                @php $active = request()->routeIs($item['route']) || ($item['route'] === 'items.index' && request()->routeIs('items.show')); @endphp
                                <a
                                    href="{{ route($item['route']) }}"
                                    class="inline-flex items-center gap-2 px-3 py-2 rounded-md text-sm font-medium transition-colors {{ $active ? 'bg-navy-50 text-navy-900 font-semibold' : 'text-ink-700 hover:bg-slate-100 hover:text-navy-900' }}"
                                >
                                    <i data-lucide="{{ $item['icon'] }}" class="h-4 w-4 {{ $active ? 'text-teal-600' : 'text-ink-400' }}"></i>
                                    {{ $item['label'] }}
                                </a>
                            @endif
                        @endforeach
                    </nav>
                </div>

                {{-- Right Actions --}}
                <div class="flex items-center gap-2.5">
                    @if($authUser)
                        {{-- Report Dropdown --}}
                        <div class="relative hidden sm:block" @click.outside="reportMenu = false">
                            <button
                                type="button"
                                @click="reportMenu = !reportMenu"
                                class="inline-flex items-center gap-1.5 rounded-md bg-navy-900 px-3.5 py-2 text-xs font-semibold text-white hover:bg-navy-800 transition-colors cursor-pointer"
                            >
                                <i data-lucide="plus" class="h-4 w-4"></i>
                                Report Item
                                <i data-lucide="chevron-down" class="h-3.5 w-3.5 opacity-80"></i>
                            </button>

                            <div
                                x-show="reportMenu"
                                x-cloak
                                x-transition
                                class="absolute right-0 mt-2 w-56 rounded-md bg-white border border-border-subtle shadow-lg py-1.5 z-50"
                            >
                                <a href="{{ route('report.lost') }}" class="flex items-start gap-2.5 px-3.5 py-2.5 hover:bg-slate-50">
                                    <i data-lucide="search-x" class="h-4 w-4 text-amber-500 mt-0.5 shrink-0"></i>
                                    <div>
                                        <p class="text-xs font-semibold text-ink-900">Report Lost Item</p>
                                        <p class="text-[11px] text-ink-500">Log a missing personal belonging</p>
                                    </div>
                                </a>
                                <a href="{{ route('report.found') }}" class="flex items-start gap-2.5 px-3.5 py-2.5 hover:bg-slate-50">
                                    <i data-lucide="package-check" class="h-4 w-4 text-teal-600 mt-0.5 shrink-0"></i>
                                    <div>
                                        <p class="text-xs font-semibold text-ink-900">Report Found Item</p>
                                        <p class="text-[11px] text-ink-500">Register an item you discovered</p>
                                    </div>
                                </a>
                            </div>
                        </div>

                        {{-- Notifications Bell --}}
                        <a
                            href="{{ route('user.notifications') }}"
                            class="relative inline-flex h-9 w-9 items-center justify-center rounded-md text-ink-700 hover:bg-slate-100 transition-colors {{ request()->routeIs('user.notifications') ? 'bg-navy-50 text-navy-900' : '' }}"
                            aria-label="Notifications"
                        >
                            <i data-lucide="bell" class="h-4.5 w-4.5"></i>
                            @if($unreadCount > 0)
                                <span class="absolute top-1.5 right-1.5 flex h-2 w-2 rounded-full bg-amber-500 ring-2 ring-white"></span>
                            @endif
                        </a>

                        {{-- User Profile Dropdown --}}
                        <div class="relative hidden sm:block" @click.outside="userMenu = false">
                            <button
                                type="button"
                                @click="userMenu = !userMenu"
                                class="inline-flex items-center gap-2 rounded-md border border-border-subtle bg-white px-2.5 py-1.5 text-xs font-medium text-ink-900 hover:bg-slate-50 cursor-pointer"
                            >
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-navy-900 text-[11px] font-bold text-white">
                                    {{ $authUser->initials() }}
                                </span>
                                <span class="hidden md:inline max-w-[140px] truncate">{{ $authUser->name }}</span>
                                <i data-lucide="chevron-down" class="h-3.5 w-3.5 text-ink-400"></i>
                            </button>

                            <div
                                x-show="userMenu"
                                x-cloak
                                x-transition
                                class="absolute right-0 mt-2 w-56 rounded-md bg-white border border-border-subtle shadow-lg py-1.5 z-50 text-xs"
                            >
                                <div class="px-3.5 py-2 border-b border-border-subtle">
                                    <p class="font-semibold text-ink-900 truncate">{{ $authUser->name }}</p>
                                    <p class="text-[11px] text-ink-500 truncate">{{ $authUser->email }}</p>
                                </div>
                                <a href="{{ route('user.profile') }}" class="flex items-center gap-2 px-3.5 py-2 text-ink-700 hover:bg-slate-50">
                                    <i data-lucide="user-cog" class="h-3.5 w-3.5 text-ink-400"></i> Profile &amp; Settings
                                </a>
                                <a href="{{ route('user.notifications') }}" class="flex items-center justify-between px-3.5 py-2 text-ink-700 hover:bg-slate-50">
                                    <span class="flex items-center gap-2">
                                        <i data-lucide="bell" class="h-3.5 w-3.5 text-ink-400"></i> Notifications
                                    </span>
                                    @if($unreadCount > 0)
                                        <span class="rounded bg-amber-100 px-1.5 py-0.5 text-[10px] font-semibold text-amber-600">{{ $unreadCount }}</span>
                                    @endif
                                </a>
                                @if($authUser->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-3.5 py-2 text-navy-900 hover:bg-navy-50 border-t border-border-subtle mt-1 pt-2">
                                        <i data-lucide="shield" class="h-3.5 w-3.5 text-teal-600"></i> Admin Portal
                                    </a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}" class="border-t border-border-subtle mt-1 pt-1">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2 px-3.5 py-2 text-danger-600 hover:bg-danger-50 cursor-pointer">
                                        <i data-lucide="log-out" class="h-3.5 w-3.5"></i> Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="hidden sm:flex items-center gap-2">
                            <x-ui.button href="{{ route('login') }}" variant="ghost" size="sm">Sign In</x-ui.button>
                            <x-ui.button href="{{ route('register') }}" variant="primary" size="sm">Register</x-ui.button>
                        </div>
                    @endif

                    {{-- Mobile Menu Toggle --}}
                    <button
                        type="button"
                        @click="mobileMenu = !mobileMenu"
                        class="lg:hidden inline-flex h-9 w-9 items-center justify-center rounded-md text-ink-700 hover:bg-slate-100 cursor-pointer"
                        aria-label="Open menu"
                    >
                        <i data-lucide="menu" class="h-5 w-5" x-show="!mobileMenu"></i>
                        <i data-lucide="x" class="h-5 w-5" x-show="mobileMenu" x-cloak></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Drawer --}}
        <div x-show="mobileMenu" x-cloak x-transition class="lg:hidden border-t border-border-subtle bg-white px-4 py-4 space-y-1">
            @foreach($navItems as $item)
                @if(!$item['auth'] || $authUser)
                    @php $active = request()->routeIs($item['route']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        class="flex items-center gap-2.5 px-3 py-2 rounded-md text-sm font-medium {{ $active ? 'bg-navy-50 text-navy-900 font-semibold' : 'text-ink-700 hover:bg-slate-100' }}"
                    >
                        <i data-lucide="{{ $item['icon'] }}" class="h-4 w-4 {{ $active ? 'text-teal-600' : 'text-ink-400' }}"></i>
                        {{ $item['label'] }}
                    </a>
                @endif
            @endforeach

            @if($authUser)
                <div class="grid grid-cols-2 gap-2 pt-3 mt-2 border-t border-border-subtle">
                    <x-ui.button href="{{ route('report.lost') }}" variant="amber" size="sm" class="w-full">Report Lost</x-ui.button>
                    <x-ui.button href="{{ route('report.found') }}" variant="secondary" size="sm" class="w-full">Report Found</x-ui.button>
                </div>
                <div class="pt-3 mt-2 border-t border-border-subtle space-y-1 text-sm">
                    <a href="{{ route('user.profile') }}" class="flex items-center gap-2 px-3 py-2 rounded-md text-ink-700 hover:bg-slate-100">
                        <i data-lucide="user-cog" class="h-4 w-4 text-ink-400"></i> Profile &amp; Settings
                    </a>
                    @if($authUser->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-3 py-2 rounded-md text-navy-900 hover:bg-navy-50">
                            <i data-lucide="shield" class="h-4 w-4 text-teal-600"></i> Admin Portal
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 rounded-md text-danger-600 hover:bg-danger-50 cursor-pointer">
                            <i data-lucide="log-out" class="h-4 w-4"></i> Sign Out
                        </button>
                    </form>
                </div>
            @else
                <div class="grid grid-cols-2 gap-2 pt-3 mt-2 border-t border-border-subtle">
                    <x-ui.button href="{{ route('login') }}" variant="outline" size="sm" class="w-full">Sign In</x-ui.button>
                    <x-ui.button href="{{ route('register') }}" variant="primary" size="sm" class="w-full">Register</x-ui.button>
                </div>
            @endif
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        @if(session('status'))
            <div class="mb-5">
                <x-ui.alert type="success">{{ session('status') }}</x-ui.alert>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Compact User Footer --}}
    <footer class="border-t border-border-subtle bg-white mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-ink-500">
            <p>&copy; {{ date('Y') }} FoundIt — Institutional Lost &amp; Found Property Management</p>
            <div class="flex items-center gap-4">
                <a href="{{ route('landing') }}" class="hover:text-navy-900">Public Home</a>
                <a href="{{ route('items.index') }}" class="hover:text-navy-900">Browse Items</a>
                @if($authUser)
                    <a href="{{ route('user.profile') }}" class="hover:text-navy-900">Account Settings</a>
                @endif
            </div>
        </div>
    </footer>

    <x-ui.toast />
    <x-ui.confirm-dialog />
</body>
</html>
