@extends('layouts.user')

@section('title', 'Browse & Search Items — FoundIt')

@section('content')
    <div
        x-data="{
            items: @js($items),
            query: @js($initialQuery),
            type: @js($initialType),
            category: @js($initialCategory),
            location: '',
            dateFrom: '',
            sort: 'newest',
            get filtered() {
                return this.items
                    .filter(item => {
                        const q = this.query.trim().toLowerCase();
                        const matchQ = !q || item.title.toLowerCase().includes(q)
                            || item.description.toLowerCase().includes(q)
                            || item.location.toLowerCase().includes(q)
                            || item.reference.toLowerCase().includes(q);
                        const matchType = !this.type || item.type === this.type;
                        const matchCat = !this.category || item.category === this.category;
                        const matchLoc = !this.location || item.location_path.toLowerCase().includes(this.location.toLowerCase());
                        const matchDate = !this.dateFrom || item.incident_date >= this.dateFrom;
                        return matchQ && matchType && matchCat && matchLoc && matchDate;
                    })
                    .sort((a, b) => {
                        if (this.sort === 'oldest') return a.incident_date.localeCompare(b.incident_date);
                        if (this.sort === 'title') return a.title.localeCompare(b.title);
                        return b.incident_date.localeCompare(a.incident_date);
                    });
            },
            resetFilters() {
                this.query = '';
                this.type = '';
                this.category = '';
                this.location = '';
                this.dateFrom = '';
                this.sort = 'newest';
            }
        }"
    >
        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-border-subtle">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-ink-900">Browse &amp; Search Reported Items</h1>
                <p class="mt-1 text-sm text-ink-500">
                    Search lost and found property across campus. Confidential identifying details are hidden for owner security.
                </p>
            </div>
            <div class="flex items-center gap-2">
                <x-ui.button href="{{ route('report.lost') }}" variant="outline" size="sm">Report Lost</x-ui.button>
                <x-ui.button href="{{ route('report.found') }}" variant="secondary" size="sm">Report Found</x-ui.button>
            </div>
        </div>

        {{-- Filter & Search Bar --}}
        <div class="mt-6 bg-white rounded-md border border-border-subtle p-4 space-y-4">
            <div class="flex flex-col lg:flex-row gap-3">
                {{-- Search Input --}}
                <div class="relative flex-1">
                    <i data-lucide="search" class="h-4 w-4 text-ink-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <input
                        type="text"
                        x-model="query"
                        placeholder="Search by item title, keywords, location, or reference code..."
                        class="w-full rounded-md border border-border-strong pl-9 pr-3 py-2 text-sm text-ink-900 placeholder:text-ink-400 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                    />
                </div>

                {{-- Segmented Lost / Found Filter --}}
                <div class="inline-flex rounded-md border border-border-strong bg-slate-50 p-0.5 self-start">
                    <button
                        type="button"
                        @click="type = ''"
                        :class="type === '' ? 'bg-navy-900 text-white shadow-xs' : 'text-ink-700 hover:text-ink-900'"
                        class="px-3.5 py-1.5 text-xs font-semibold rounded transition-colors cursor-pointer"
                    >
                        All
                    </button>
                    <button
                        type="button"
                        @click="type = 'FOUND'"
                        :class="type === 'FOUND' ? 'bg-teal-600 text-white shadow-xs' : 'text-ink-700 hover:text-ink-900'"
                        class="px-3.5 py-1.5 text-xs font-semibold rounded transition-colors cursor-pointer"
                    >
                        Found
                    </button>
                    <button
                        type="button"
                        @click="type = 'LOST'"
                        :class="type === 'LOST' ? 'bg-amber-500 text-navy-950 shadow-xs' : 'text-ink-700 hover:text-ink-900'"
                        class="px-3.5 py-1.5 text-xs font-semibold rounded transition-colors cursor-pointer"
                    >
                        Lost
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-1">
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-500 mb-1">Category</label>
                    <select x-model="category" class="w-full rounded-md border border-border-strong px-3 py-2 text-xs text-ink-900 bg-white focus:border-navy-900 focus:outline-none">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat['name'] }}">{{ $cat['name'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-500 mb-1">Campus Location</label>
                    <select x-model="location" class="w-full rounded-md border border-border-strong px-3 py-2 text-xs text-ink-900 bg-white focus:border-navy-900 focus:outline-none">
                        <option value="">All Locations</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc['name'] }}">{{ $loc['name'] }} ({{ ucfirst(strtolower($loc['type'])) }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-500 mb-1">Incident Date From</label>
                    <input type="date" x-model="dateFrom" class="w-full rounded-md border border-border-strong px-3 py-1.5 text-xs text-ink-900 bg-white focus:border-navy-900 focus:outline-none" />
                </div>

                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-500 mb-1">Sort By</label>
                    <select x-model="sort" class="w-full rounded-md border border-border-strong px-3 py-2 text-xs text-ink-900 bg-white focus:border-navy-900 focus:outline-none">
                        <option value="newest">Most Recent Incident</option>
                        <option value="oldest">Oldest Incident First</option>
                        <option value="title">Title (A – Z)</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center justify-between pt-2 border-t border-border-subtle text-xs text-ink-500">
                <p>Showing <strong class="text-ink-900" x-text="filtered.length"></strong> matching items</p>
                <button type="button" @click="resetFilters()" class="text-navy-700 hover:text-navy-900 font-medium hover:underline cursor-pointer">
                    Clear all filters
                </button>
            </div>
        </div>

        {{-- Results Grid --}}
        <div class="mt-6">
            <template x-if="filtered.length === 0">
                <x-ui.empty-state
                    icon="search-x"
                    title="No matching items found"
                    description="No reported items match your current search criteria. Try broadening your filters or submit a lost item report."
                >
                    <div class="flex items-center gap-2">
                        <x-ui.button type="button" variant="outline" size="sm" @click="resetFilters()">Reset Filters</x-ui.button>
                        <x-ui.button href="{{ route('report.lost') }}" variant="primary" size="sm">Report Lost Item</x-ui.button>
                    </div>
                </x-ui.empty-state>
            </template>

            <div x-show="filtered.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <template x-for="item in filtered" :key="item.id">
                    <article class="group flex flex-col bg-white rounded-md border border-border-subtle overflow-hidden hover:border-navy-900/30 hover:shadow-sm transition-all">
                        <a :href="'/items/' + item.id" class="relative block aspect-[16/10] bg-slate-100 overflow-hidden">
                            <img :src="item.photo" :alt="item.title" class="h-full w-full object-cover group-hover:scale-[1.02] transition-transform duration-200" />
                            <div class="absolute top-2.5 left-2.5">
                                <span
                                    class="inline-flex items-center px-2 py-0.5 text-[11px] font-semibold rounded border"
                                    :class="item.type === 'FOUND' ? 'bg-teal-100 text-teal-700 border-teal-600/25' : 'bg-amber-100 text-amber-600 border-amber-500/30'"
                                    x-text="item.type === 'FOUND' ? 'Found' : 'Lost'"
                                ></span>
                            </div>
                            <div class="absolute top-2.5 right-2.5">
                                <span
                                    class="inline-flex items-center px-2 py-0.5 text-[11px] font-semibold rounded border bg-white/95 text-ink-700 border-border-subtle"
                                    x-text="item.status.replace('_', ' ')"
                                ></span>
                            </div>
                        </a>

                        <div class="flex flex-1 flex-col p-4">
                            <div class="flex items-center justify-between gap-2 text-xs text-ink-500">
                                <span class="font-medium text-navy-900/80" x-text="item.category"></span>
                                <span class="font-mono text-[11px] text-ink-400" x-text="item.reference"></span>
                            </div>
                            <h3 class="mt-1.5 text-[15px] font-semibold text-ink-900 leading-snug line-clamp-2 group-hover:text-navy-900">
                                <a :href="'/items/' + item.id" x-text="item.title"></a>
                            </h3>
                            <p class="mt-1.5 text-xs text-ink-500 line-clamp-2 leading-relaxed" x-text="item.description"></p>
                            <div class="mt-auto pt-3.5 mt-3 border-t border-border-subtle/80 flex items-center justify-between gap-2 text-xs text-ink-500">
                                <span class="truncate font-medium" x-text="item.location"></span>
                                <span class="shrink-0 text-ink-400" x-text="item.incident_date"></span>
                            </div>
                        </div>
                    </article>
                </template>
            </div>

            <div x-show="filtered.length > 0" class="mt-6">
                <x-ui.pagination :from="1" :to="count($items)" :total="count($items)" :currentPage="1" :lastPage="1" />
            </div>
        </div>
    </div>
@endsection

