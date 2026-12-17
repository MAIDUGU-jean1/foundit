@extends('layouts.admin')

@section('title', 'Admin Dashboard — FoundIt')
@section('page-title', 'Dashboard')

@section('content')
    {{-- Signature Stat Card Grid (Matching Uploaded Reference Layout) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
        <x-ui.stat-card label="Registered Users" :value="$stats['users']" icon="users" accent="navy" :href="route('admin.users')" />
        <x-ui.stat-card label="Lost Reports" :value="$stats['lost']" icon="search-x" accent="amber" :href="route('admin.items')" />
        <x-ui.stat-card label="Found Reports" :value="$stats['found']" icon="package-check" accent="teal" :href="route('admin.items')" />
        <x-ui.stat-card label="Pending Claims" :value="$stats['pending_claims']" icon="clock" accent="amber" :href="route('admin.claims')" />
        <x-ui.stat-card label="Approved Claims" :value="$stats['approved_claims']" icon="file-check-2" accent="navy" :href="route('admin.claims')" />
        <x-ui.stat-card label="Recovered Items" :value="$stats['recoveries']" icon="handshake" accent="teal" :href="route('admin.recoveries')" />
    </div>

    {{-- Main Operational Workspace --}}
    <div class="mt-6 grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        {{-- Left 8 Columns: Recent Reports & Recent Ownership Claims --}}
        <div class="xl:col-span-8 space-y-6">
            {{-- Recently Submitted Reports --}}
            <section class="bg-white rounded-md border border-border-subtle overflow-hidden">
                <div class="px-5 py-4 border-b border-border-subtle flex items-center justify-between gap-2">
                    <div>
                        <h2 class="text-sm font-bold text-ink-900">Recently Submitted Reports</h2>
                        <p class="text-xs text-ink-500">Latest lost and found property entries logged across campus.</p>
                    </div>
                    <x-ui.button href="{{ route('admin.items') }}" variant="outline" size="sm">Manage Items</x-ui.button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-[11px] font-semibold uppercase tracking-wider text-ink-500 border-b border-border-subtle">
                            <tr>
                                <th class="px-5 py-3">Item / Ref</th>
                                <th class="px-4 py-3">Type</th>
                                <th class="px-4 py-3">Reporter</th>
                                <th class="px-4 py-3">Location</th>
                                <th class="px-4 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border-subtle text-xs">
                            @foreach($recentReports as $item)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-5 py-3.5">
                                        <p class="font-semibold text-ink-900">{{ $item['title'] }}</p>
                                        <p class="text-[11px] font-mono text-ink-400">{{ $item['reference'] }} &bull; {{ $item['category'] }}</p>
                                    </td>
                                    <td class="px-4 py-3.5"><x-ui.badge :status="$item['type']" size="xs" /></td>
                                    <td class="px-4 py-3.5 text-ink-700">{{ $item['reporter_name'] }}</td>
                                    <td class="px-4 py-3.5 text-ink-700">{{ $item['location'] }}</td>
                                    <td class="px-4 py-3.5"><x-ui.badge :status="$item['status']" size="xs" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Recent Ownership Claims Queue --}}
            <section class="bg-white rounded-md border border-border-subtle overflow-hidden">
                <div class="px-5 py-4 border-b border-border-subtle flex items-center justify-between gap-2">
                    <div>
                        <h2 class="text-sm font-bold text-ink-900">Recent Ownership Claims</h2>
                        <p class="text-xs text-ink-500">Claims requiring verification against confidential item records.</p>
                    </div>
                    <x-ui.button href="{{ route('admin.claims') }}" variant="secondary" size="sm">Open Claim Queue</x-ui.button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-[11px] font-semibold uppercase tracking-wider text-ink-500 border-b border-border-subtle">
                            <tr>
                                <th class="px-5 py-3">Claim Ref</th>
                                <th class="px-4 py-3">Item</th>
                                <th class="px-4 py-3">Claimant</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border-subtle text-xs">
                            @foreach($recentClaims as $claim)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-5 py-3.5 font-mono text-ink-700">{{ $claim['reference'] }}</td>
                                    <td class="px-4 py-3.5">
                                        <p class="font-semibold text-ink-900 truncate max-w-[210px]">{{ $claim['item_title'] }}</p>
                                        <p class="text-[11px] text-ink-400">{{ $claim['submitted_at'] }}</p>
                                    </td>
                                    <td class="px-4 py-3.5 text-ink-700">{{ $claim['claimant_name'] }}</td>
                                    <td class="px-4 py-3.5">
                                        <x-ui.badge :status="$claim['status']" size="xs" />
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <a href="{{ route('admin.claims') }}" class="font-semibold text-navy-900 hover:text-teal-600">Review &rarr;</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        {{-- Right 4 Columns: Administrative Activity & Quick Operations --}}
        <aside class="xl:col-span-4 space-y-6">
            <section class="bg-white rounded-md border border-border-subtle overflow-hidden">
                <div class="px-5 py-4 border-b border-border-subtle">
                    <h2 class="text-sm font-bold text-ink-900">Recent Administrative Activity</h2>
                    <p class="text-xs text-ink-500">Audit trail of recent verifications and handovers.</p>
                </div>

                <div class="divide-y divide-border-subtle">
                    @foreach($activity as $log)
                        @php
                            $dot = match($log['tone']) {
                                'teal' => 'bg-teal-600',
                                'danger' => 'bg-danger-600',
                                'amber' => 'bg-amber-500',
                                default => 'bg-navy-900',
                            };
                        @endphp
                        <div class="px-5 py-3.5 flex items-start gap-3">
                            <span class="mt-1.5 h-2 w-2 rounded-full shrink-0 {{ $dot }}"></span>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-medium text-ink-900 leading-snug">{{ $log['action'] }}</p>
                                <p class="mt-0.5 text-[11px] text-ink-500">{{ $log['actor'] }} &bull; {{ $log['time'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="bg-white rounded-md border border-border-subtle p-5 space-y-3">
                <h2 class="text-sm font-bold text-ink-900">Quick Desk Actions</h2>
                <div class="grid grid-cols-1 gap-2">
                    <x-ui.button href="{{ route('admin.claims') }}" variant="primary" size="sm" class="w-full justify-between">
                        <span>Review Pending Ownership Claims</span>
                        <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                    </x-ui.button>
                    <x-ui.button href="{{ route('admin.recoveries') }}" variant="secondary" size="sm" class="w-full justify-between">
                        <span>Record Physical Handover</span>
                        <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                    </x-ui.button>
                    <x-ui.button href="{{ route('admin.locations') }}" variant="outline" size="sm" class="w-full justify-between">
                        <span>Manage Campus Locations</span>
                        <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                    </x-ui.button>
                </div>
            </section>
        </aside>
    </div>
@endsection

