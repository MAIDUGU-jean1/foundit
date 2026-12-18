@php
    $admin = auth()->user();
    $unreadAdminCount = count(array_filter(\App\Support\FoundItMockData::adminNotifications(), fn ($n) => ! $n['is_read']));
    $pendingClaimsCount = count(array_filter(\App\Support\FoundItMockData::claims(), fn ($c) => $c['status'] === 'PENDING'));

    $sidebarLinks = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'bar-chart-3'],
        ['label' => 'Item Management', 'route' => 'admin.items', 'icon' => 'package-search'],
        ['label' => 'Ownership Claims', 'route' => 'admin.claims', 'icon' => 'file-check-2', 'badge' => $pendingClaimsCount],
        ['label' => 'Recoveries', 'route' => 'admin.recoveries', 'icon' => 'handshake'],
        ['label' => 'Users', 'route' => 'admin.users', 'icon' => 'users'],
        ['label' => 'Categories', 'route' => 'admin.categories', 'icon' => 'tags'],
        ['label' => 'Locations', 'route' => 'admin.locations', 'icon' => 'map-pin'],
        ['label' => 'Notifications', 'route' => 'admin.notifications', 'icon' => 'bell', 'badge' => $unreadAdminCount],
        ['label' => 'Admin Profile', 'route' => 'admin.profile', 'icon' => 'user-cog'],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Dashboard — FoundIt')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="min-h-screen bg-canvas text-ink-900 antialiased"
    x-data="{
        sidebarOpen: true,
        mobileSidebar: false,
    }"
>
    {{-- Mobile Backdrop --}}
    <div
        x-show="mobileSidebar"
        x-cloak
        x-transition.opacity
        @click="mobileSidebar = false"
        class="fixed inset-0 z-40 bg-navy-950/60 lg:hidden"
    ></div>

    <div class="min-h-screen flex">
        {{-- Deep Navy Administrative Sidebar --}}
        <aside
            :class="[
                mobileSidebar ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
                sidebarOpen ? 'lg:w-64' : 'lg:w-20'
            ]"
            class="fixed inset-y-0 left-0 z-50 flex flex-col w-64 bg-navy-900 text-slate-200 border-r border-navy-950/60 transition-all duration-200 shrink-0"
        >
            {{-- Sidebar Top Brand Block --}}
            <div class="flex flex-col items-center justify-center px-4 py-5 border-b border-white/10">
                <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center gap-2">
                    <div class="flex h-14 w-14 items-center justify-center rounded-md bg-navy-950/70 border border-white/10 p-2 shadow-sm">
                        <x-brand-logo theme="dark" size="md" :iconOnly="true" />
                    </div>
                    <div x-show="sidebarOpen" class="text-center leading-tight">
                        <p class="text-[15px] font-bold tracking-wide text-amber-400">FoundIt Portal</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">Property Administration</p>
                    </div>
                </a>
            </div>

            {{-- Sidebar Scrollable Navigation --}}
            <nav class="flex-1 overflow-y-auto sidebar-scroll px-3 py-4 space-y-1" aria-label="Admin navigation">
                @foreach($sidebarLinks as $link)
                    @php $active = request()->routeIs($link['route']); @endphp
                    <a
                        href="{{ route($link['route']) }}"
                        title="{{ $link['label'] }}"
                        class="group relative flex items-center gap-3 rounded-md px-3 py-2.5 text-[13.5px] font-medium transition-colors {{ $active ? 'bg-teal-600 text-white shadow-xs' : 'text-slate-200 hover:bg-white/8 hover:text-white' }}"
                    >
                        @if($active)
                            <span class="absolute left-0 top-1 bottom-1 w-1 rounded-r bg-amber-400"></span>
                        @endif

                        <i
                            data-lucide="{{ $link['icon'] }}"
                            class="h-4.5 w-4.5 shrink-0 {{ $active ? 'text-white' : 'text-amber-400 group-hover:text-amber-300' }}"
                        ></i>

                        <span x-show="sidebarOpen" class="flex-1 truncate">{{ $link['label'] }}</span>

                        @if(!empty($link['badge']) && $link['badge'] > 0)
                            <span
                                x-show="sidebarOpen"
                                class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded text-[11px] font-bold {{ $active ? 'bg-navy-950/35 text-white' : 'bg-amber-500/20 text-amber-400' }}"
                            >
                                {{ $link['badge'] }}
                            </span>
                        @endif
                    </a>
                @endforeach

                <div x-show="sidebarOpen" class="pt-4 mt-4 border-t border-white/10">
                    <a
                        href="{{ route('user.dashboard') }}"
                        class="flex items-center gap-3 rounded-md px-3 py-2 text-xs font-medium text-slate-300 hover:bg-white/8 hover:text-white transition-colors"
                    >
                        <i data-lucide="external-link" class="h-4 w-4 text-teal-400 shrink-0"></i>
                        <span>View User Portal</span>
                    </a>
                </div>
            </nav>

            {{-- Pinned Bottom Logout Form --}}
            <div class="p-3 border-t border-white/10 bg-navy-950/30">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="flex items-center justify-center gap-2 w-full rounded-md border border-slate-500/40 bg-navy-950/40 px-3 py-2 text-xs font-semibold text-amber-400 hover:bg-navy-950/80 hover:border-amber-400/50 transition-colors cursor-pointer"
                    >
                        <i data-lucide="log-out" class="h-4 w-4 shrink-0"></i>
                        <span x-show="sidebarOpen">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Right Main Wrapper --}}
        <div
            :class="sidebarOpen ? 'lg:pl-64' : 'lg:pl-20'"
            class="flex-1 flex flex-col min-w-0 transition-all duration-200"
        >
            {{-- Signature Navy-to-Teal Top Navigation Bar --}}
            <header class="sticky top-0 z-30 h-14 admin-topbar-bg text-white shadow-sm">
                <div class="h-full px-4 sm:px-6 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <button
                            type="button"
                            @click="mobileSidebar = !mobileSidebar"
                            class="lg:hidden inline-flex h-9 w-9 items-center justify-center rounded-md text-amber-400 hover:bg-white/10 cursor-pointer"
                            aria-label="Open sidebar"
                        >
                            <i data-lucide="menu" class="h-5 w-5"></i>
                        </button>

                        <button
                            type="button"
                            @click="sidebarOpen = !sidebarOpen"
                            class="hidden lg:inline-flex h-9 w-9 items-center justify-center rounded-md text-amber-400 hover:bg-white/10 cursor-pointer"
                            aria-label="Toggle sidebar width"
                        >
                            <i data-lucide="menu" class="h-5 w-5"></i>
                        </button>

                        <span class="hidden sm:inline text-xs font-medium text-slate-200/90">
                            FoundIt Administrative Desk
                        </span>
                    </div>

                    <div class="flex items-center gap-3 sm:gap-4">
                        <a
                            href="{{ route('admin.notifications') }}"
                            class="relative inline-flex h-9 w-9 items-center justify-center rounded-md text-amber-400 hover:bg-white/10 transition-colors"
                            title="Admin Notifications"
                        >
                            <i data-lucide="bell" class="h-4.5 w-4.5"></i>
                            @if($unreadAdminCount > 0)
                                <span class="absolute top-1.5 right-1.5 h-2 w-2 rounded-full bg-amber-400 ring-2 ring-navy-900"></span>
                            @endif
                        </a>

                        @if($admin)
                            <a href="{{ route('admin.profile') }}" class="flex items-center gap-2.5 rounded-md px-2 py-1 hover:bg-white/10 transition-colors">
                                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-amber-500 text-navy-950 text-xs font-bold ring-2 ring-white/25">
                                    {{ $admin->initials() }}
                                </span>
                                <span class="hidden sm:block text-left leading-tight">
                                    <span class="block text-xs font-semibold text-white">{{ $admin->name }}</span>
                                    <span class="block text-[10px] text-slate-300">{{ $admin->role?->label() ?? 'Admin' }}</span>
                                </span>
                            </a>
                        @endif

                        <button
                            type="button"
                            onclick="window.toggleFoundItFullscreen()"
                            class="hidden sm:inline-flex h-9 w-9 items-center justify-center rounded-md text-amber-400 hover:bg-white/10 cursor-pointer"
                            title="Toggle fullscreen"
                        >
                            <i data-lucide="maximize-2" class="h-4 w-4"></i>
                        </button>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="inline-flex h-9 w-9 items-center justify-center rounded-md text-amber-400 hover:bg-white/10 transition-colors cursor-pointer"
                                title="Sign out"
                            >
                                <i data-lucide="log-out" class="h-4.5 w-4.5"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            {{-- Page Content Area --}}
            <main class="flex-1 px-4 sm:px-6 lg:px-8 py-6">
                @if(session('status'))
                    <div class="mb-5">
                        <x-ui.alert type="success">{{ session('status') }}</x-ui.alert>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-5">
                        <x-ui.alert type="danger">{{ $errors->first() }}</x-ui.alert>
                    </div>
                @endif

                <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <h1 class="text-2xl font-semibold tracking-tight text-ink-900">@yield('page-title', 'Dashboard')</h1>
                        @hasSection('page-subtitle')
                            <p class="mt-0.5 text-xs text-ink-500">@yield('page-subtitle')</p>
                        @endif
                    </div>

                    @hasSection('breadcrumbs')
                        @yield('breadcrumbs')
                    @else
                        <x-ui.breadcrumbs :items="[
                            ['label' => 'Home', 'href' => route('admin.dashboard')],
                            ['label' => trim($__env->yieldContent('page-title', 'Dashboard'))],
                        ]" />
                    @endif
                </div>

                @yield('content')
            </main>
        </div>
    </div>

    <x-ui.toast />
    <x-ui.confirm-dialog />
</body>
</html>
