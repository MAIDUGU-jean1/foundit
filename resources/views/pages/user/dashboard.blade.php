@extends('layouts.user')

@section('title', 'Dashboard — FoundIt')

@section('content')
    {{-- Welcome Header & Quick Actions --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-6 border-b border-border-subtle">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-ink-900">Welcome back, {{ $user['full_name'] }}</h1>
            <p class="mt-1 text-sm text-ink-500">
                {{ $user['department'] }} &bull; ID {{ $user['student_id'] }} &bull; Track your reports, ownership claims, and recoveries.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <x-ui.button href="{{ route('report.lost') }}" variant="amber" size="md">
                <i data-lucide="search-x" class="h-4 w-4"></i>
                Report Lost Item
            </x-ui.button>
            <x-ui.button href="{{ route('report.found') }}" variant="secondary" size="md">
                <i data-lucide="package-check" class="h-4 w-4"></i>
                Report Found Item
            </x-ui.button>
        </div>
    </div>

    {{-- Practical Overview Metrics --}}
    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-ui.stat-card label="My Lost Reports" :value="$myLostCount" icon="search-x" accent="amber" :href="route('user.reports')" subtext="Active & historical" />
        <x-ui.stat-card label="My Found Reports" :value="$myFoundCount" icon="package-check" accent="teal" :href="route('user.reports')" subtext="Items you logged" />
        <x-ui.stat-card label="Active Claims" :value="$pendingClaimsCount" icon="shield-check" accent="navy" :href="route('user.claims')" subtext="Pending or awaiting pickup" />
        <x-ui.stat-card label="Recovered Items" :value="$recoveredCount" icon="handshake" accent="teal" :href="route('user.claims')" subtext="Handover completed" />
    </div>

    {{-- Two-Column Practical Workspace --}}
    <div class="mt-8 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Left: Recent Reports & Ownership Claims --}}
        <div class="lg:col-span-8 space-y-6">
            {{-- My Recent Reports --}}
            <section class="bg-white rounded-md border border-border-subtle overflow-hidden">
                <div class="px-5 py-4 border-b border-border-subtle flex items-center justify-between gap-2">
                    <div>
                        <h2 class="text-sm font-bold text-ink-900">Your Recent Reports</h2>
                        <p class="text-xs text-ink-500">Lost and found items you have registered.</p>
                    </div>
                    <a href="{{ route('user.reports') }}" class="text-xs font-semibold text-navy-900 hover:text-teal-600">Manage all &rarr;</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-[11px] font-semibold uppercase tracking-wider text-ink-500 border-b border-border-subtle">
                            <tr>
                                <th class="px-5 py-3">Item</th>
                                <th class="px-4 py-3">Type</th>
                                <th class="px-4 py-3">Location</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border-subtle text-xs">
                            @foreach($recentReports as $report)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $report['photo'] }}" alt="" class="h-9 w-12 rounded border border-border-subtle object-cover shrink-0 bg-slate-100" />
                                            <div class="min-w-0">
                                                <p class="font-semibold text-ink-900 truncate max-w-[220px]">{{ $report['title'] }}</p>
                                                <p class="text-[11px] text-ink-400 font-mono">{{ $report['reference'] }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5"><x-ui.badge :status="$report['type']" size="xs" /></td>
                                    <td class="px-4 py-3.5 text-ink-700">{{ $report['location'] }}</td>
                                    <td class="px-4 py-3.5"><x-ui.badge :status="$report['status']" size="xs" /></td>
                                    <td class="px-5 py-3.5 text-right">
                                        <a href="{{ route('items.show', $report['id']) }}" class="font-semibold text-navy-900 hover:text-teal-600">View</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Ownership Claims Status --}}
            <section class="bg-white rounded-md border border-border-subtle overflow-hidden">
                <div class="px-5 py-4 border-b border-border-subtle flex items-center justify-between gap-2">
                    <div>
                        <h2 class="text-sm font-bold text-ink-900">Recent Ownership Claims</h2>
                        <p class="text-xs text-ink-500">Claims submitted to recover found property.</p>
                    </div>
                    <a href="{{ route('user.claims') }}" class="text-xs font-semibold text-navy-900 hover:text-teal-600">View all claims &rarr;</a>
                </div>

                <div class="divide-y divide-border-subtle">
                    @foreach($recentClaims as $claim)
                        <div class="px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="font-mono text-[11px] text-ink-400">{{ $claim['reference'] }}</span>
                                    <x-ui.badge :status="$claim['status']" size="xs" />
                                    @if($claim['status'] === 'APPROVED' && !$claim['recovery_recorded'])
                                        <x-ui.badge status="AWAITING_HANDOVER" size="xs" />
                                    @elseif($claim['recovery_recorded'])
                                        <x-ui.badge status="RECOVERED" size="xs" />
                                    @endif
                                </div>
                                <p class="mt-1 text-sm font-semibold text-ink-900 truncate">{{ $claim['item_title'] }}</p>
                                <p class="mt-0.5 text-xs text-ink-500">Submitted {{ $claim['submitted_at'] }} &bull; {{ $claim['item_location'] }}</p>
                            </div>
                            <x-ui.button href="{{ route('user.claims') }}" variant="outline" size="sm" class="shrink-0">
                                Track Claim
                            </x-ui.button>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        {{-- Right: Notifications & Quick Links --}}
        <aside class="lg:col-span-4 space-y-6">
            <section class="bg-white rounded-md border border-border-subtle overflow-hidden">
                <div class="px-5 py-4 border-b border-border-subtle flex items-center justify-between">
                    <h2 class="text-sm font-bold text-ink-900">Recent Notifications</h2>
                    <a href="{{ route('user.notifications') }}" class="text-xs font-semibold text-navy-900 hover:text-teal-600">See all</a>
                </div>

                <div class="divide-y divide-border-subtle">
                    @foreach($notifications as $notif)
                        <div class="px-5 py-3.5 {{ !$notif['is_read'] ? 'bg-navy-50/50' : '' }}">
                            <div class="flex items-start justify-between gap-2">
                                <p class="text-xs font-semibold text-ink-900 flex items-center gap-1.5">
                                    @if(!$notif['is_read'])
                                        <span class="h-2 w-2 rounded-full bg-amber-500 shrink-0"></span>
                                    @endif
                                    {{ $notif['title'] }}
                                </p>
                                <span class="text-[11px] text-ink-400 shrink-0">{{ $notif['created_at'] }}</span>
                            </div>
                            <p class="mt-1 text-xs text-ink-500 leading-relaxed line-clamp-2">{{ $notif['message'] }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="bg-navy-900 text-white rounded-md p-5">
                <div class="flex items-center gap-2 text-amber-400 text-xs font-semibold uppercase tracking-wider">
                    <i data-lucide="info" class="h-4 w-4"></i>
                    Property Desk Pickup Hours
                </div>
                <p class="mt-2 text-xs text-slate-300 leading-relaxed">
                    Once an ownership claim is approved, bring your university ID to <strong class="text-white">Student Affairs Building, Room 104</strong> (Mon–Fri, 8:00 AM – 5:00 PM) to complete physical handover.
                </p>
                <div class="mt-4">
                    <x-ui.button href="{{ route('items.index') }}" variant="secondary" size="sm" class="w-full">
                        Browse Campus Registry
                    </x-ui.button>
                </div>
            </section>
        </aside>
    </div>
@endsection

