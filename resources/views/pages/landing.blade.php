@extends('layouts.public')

@section('title', 'FoundIt — University Lost & Found Property Management')

@section('content')
    {{-- Hero Section (Clean, institutional, no gimmicky blobs) --}}
    <section class="bg-navy-900 text-white border-b border-navy-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
            <div class="grid lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 rounded-md bg-white/10 border border-white/15 px-3 py-1 text-xs font-medium text-teal-100">
                        <i data-lucide="shield-check" class="h-3.5 w-3.5 text-amber-400"></i>
                        Official Institutional Lost &amp; Found Registry
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold tracking-tight leading-[1.15]">
                        Find misplaced belongings across campus through verified recovery.
                    </h1>

                    <p class="text-base text-slate-300 max-w-2xl leading-relaxed">
                        FoundIt helps students, faculty, and staff log lost property, register discovered items by exact campus location, submit confidential ownership claims, and complete documented handovers at the Property Desk.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <x-ui.button href="{{ route('report.lost') }}" variant="amber" size="lg">
                            <i data-lucide="search-x" class="h-4 w-4"></i>
                            Report Lost Item
                        </x-ui.button>
                        <x-ui.button href="{{ route('report.found') }}" variant="secondary" size="lg">
                            <i data-lucide="package-check" class="h-4 w-4"></i>
                            Report Found Item
                        </x-ui.button>
                        <x-ui.button href="{{ route('items.index') }}" variant="ghost" size="lg" class="text-white hover:bg-white/10 hover:text-white">
                            Browse All Items
                            <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </x-ui.button>
                    </div>
                </div>

                {{-- Practical Quick-Search Panel --}}
                <div class="lg:col-span-5">
                    <div class="rounded-md bg-white text-ink-900 p-6 shadow-lg border border-border-subtle">
                        <h2 class="text-base font-bold text-navy-900">Search Reported Property</h2>
                        <p class="text-xs text-ink-500 mt-1">Filter active lost and found reports by keyword, type, or campus location.</p>

                        <form action="{{ route('items.index') }}" method="GET" class="mt-4 space-y-3.5">
                            <div>
                                <label for="hero-q" class="block text-xs font-semibold text-ink-700 mb-1">What are you looking for?</label>
                                <div class="relative">
                                    <i data-lucide="search" class="h-4 w-4 text-ink-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                                    <input
                                        id="hero-q"
                                        type="text"
                                        name="q"
                                        placeholder="e.g. Laptop, Student ID, Headphones, Keys..."
                                        class="w-full rounded-md border border-border-strong pl-9 pr-3 py-2 text-sm text-ink-900 placeholder:text-ink-400 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                                    />
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label for="hero-type" class="block text-xs font-semibold text-ink-700 mb-1">Report Type</label>
                                    <select id="hero-type" name="type" class="w-full rounded-md border border-border-strong px-3 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none">
                                        <option value="">All Reports</option>
                                        <option value="FOUND">Found Items</option>
                                        <option value="LOST">Lost Items</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="hero-cat" class="block text-xs font-semibold text-ink-700 mb-1">Category</label>
                                    <select id="hero-cat" name="category" class="w-full rounded-md border border-border-strong px-3 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none">
                                        <option value="">All Categories</option>
                                        @foreach($categories as $cat)
                                            @if($cat['is_active'])
                                                <option value="{{ $cat['name'] }}">{{ $cat['name'] }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <x-ui.button type="submit" variant="primary" size="md" class="w-full">
                                <i data-lucide="search" class="h-4 w-4"></i>
                                Search Registry
                            </x-ui.button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Recently Reported Items Section --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-7">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">Live Campus Registry</p>
                <h2 class="mt-1 text-2xl font-bold tracking-tight text-ink-900">Recently Reported Lost &amp; Found Items</h2>
                <p class="mt-1 text-sm text-ink-500">Public summaries only. Private identifying details are withheld to protect rightful owners.</p>
            </div>
            <x-ui.button href="{{ route('items.index') }}" variant="outline" size="sm">
                View Full Directory
                <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
            </x-ui.button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($recentItems as $item)
                <x-ui.item-card :item="$item" />
            @endforeach
        </div>
    </section>

    {{-- How FoundIt Works (Clean Horizontal Process Band — Not Cards) --}}
    <section id="how-it-works" class="bg-white border-y border-border-subtle">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">Structured Process</p>
                <h2 class="mt-1 text-2xl font-bold tracking-tight text-ink-900">How FoundIt Works</h2>
                <p class="mt-2 text-sm text-ink-500 leading-relaxed">
                    Every report follows a clear institutional workflow designed to prevent fraudulent claims and ensure items reach their rightful owners.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-12">
                <div class="relative pt-2 border-t-2 border-navy-900">
                    <div class="flex items-center gap-2.5 text-navy-900 mb-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-amber-600">Step 01</span>
                        <i data-lucide="file-plus-2" class="h-4.5 w-4.5"></i>
                    </div>
                    <h3 class="text-base font-bold text-ink-900">Report Lost or Found Property</h3>
                    <p class="mt-2 text-sm text-ink-500 leading-relaxed">
                        Log the item title, category, campus building or room, incident date, and photograph. Sensitive details (serial numbers, contents, lockscreens) are stored privately for verification.
                    </p>
                </div>

                <div class="relative pt-2 border-t-2 border-teal-600">
                    <div class="flex items-center gap-2.5 text-navy-900 mb-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-teal-600">Step 02</span>
                        <i data-lucide="shield-check" class="h-4.5 w-4.5"></i>
                    </div>
                    <h3 class="text-base font-bold text-ink-900">Submit &amp; Verify Ownership Claim</h3>
                    <p class="mt-2 text-sm text-ink-500 leading-relaxed">
                        When you spot your item in the registry, submit a private ownership claim with proof. Property administrators compare your evidence against confidential records before approving.
                    </p>
                </div>

                <div class="relative pt-2 border-t-2 border-amber-500">
                    <div class="flex items-center gap-2.5 text-navy-900 mb-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-navy-700">Step 03</span>
                        <i data-lucide="handshake" class="h-4.5 w-4.5"></i>
                    </div>
                    <h3 class="text-base font-bold text-ink-900">Documented Physical Handover</h3>
                    <p class="mt-2 text-sm text-ink-500 leading-relaxed">
                        Claim approval authorizes collection. Present your university ID at the Property Desk, where an administrator records the physical recovery separately with a handover reference.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Ownership Verification, Trust & Safety (About Section) --}}
    <section id="about" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-6 space-y-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">Trust &amp; Accountability</p>
                <h2 class="text-2xl font-bold tracking-tight text-ink-900">Built for privacy and institutional oversight</h2>
                <p class="text-sm text-ink-500 leading-relaxed">
                    Posting lost and found items on informal group chats often exposes sensitive details and makes it easy for the wrong person to claim valuables. FoundIt replaces informal boards with an auditable registry managed by authorized campus personnel.
                </p>

                <ul class="pt-2 space-y-3 text-sm text-ink-700">
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="lock" class="h-4 w-4 text-teal-600 mt-0.5 shrink-0"></i>
                        <span><strong>Private Identifying Details:</strong> Serial numbers, engravings, wallet contents, and submitted claim evidence are never shown publicly.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="user-check" class="h-4 w-4 text-teal-600 mt-0.5 shrink-0"></i>
                        <span><strong>Administrative Review:</strong> Every ownership claim is independently evaluated by an administrator before release is authorized.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="clipboard-list" class="h-4 w-4 text-teal-600 mt-0.5 shrink-0"></i>
                        <span><strong>Separate Handover Record:</strong> Approving a claim does not close the case — physical handover is logged with date, administrator, and reference number.</span>
                    </li>
                </ul>
            </div>

            <div class="lg:col-span-6 bg-white rounded-md border border-border-subtle p-6 sm:p-8">
                <h3 class="text-base font-bold text-navy-900">Ready to report or recover an item?</h3>
                <p class="mt-1.5 text-sm text-ink-500 leading-relaxed">
                    Create a verified campus account to report misplaced belongings, track your ownership claims, and receive notifications when matching items are logged.
                </p>

                <div class="mt-6 grid sm:grid-cols-2 gap-3">
                    <x-ui.button href="{{ route('register') }}" variant="primary" size="md" class="w-full">
                        Create User Account
                    </x-ui.button>
                    <x-ui.button href="{{ route('login') }}" variant="outline" size="md" class="w-full">
                        Sign In to Portal
                    </x-ui.button>
                </div>

                <div class="mt-6 pt-5 border-t border-border-subtle flex flex-wrap items-center justify-between gap-2 text-xs text-ink-500">
                    <span>Evaluating the interface?</span>
                    <div class="flex items-center gap-3 font-medium">
                        <a href="{{ route('user.dashboard') }}" class="text-navy-900 hover:text-teal-600 underline underline-offset-2">Preview User Portal</a>
                        <span class="text-slate-300">&bull;</span>
                        <a href="{{ route('admin.dashboard') }}" class="text-navy-900 hover:text-teal-600 underline underline-offset-2">Preview Admin Dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

