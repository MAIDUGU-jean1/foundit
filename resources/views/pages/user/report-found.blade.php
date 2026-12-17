@extends('layouts.user')

@section('title', 'Report Found Item — FoundIt')

@section('content')
    <div
        x-data="{
            title: '',
            category: '',
            dateFound: '',
            location: '',
            description: '',
            privateDetails: '',
            error: '',
            submit() {
                this.error = '';
                if (!this.title || !this.category || !this.dateFound || !this.location || !this.description || !this.privateDetails) {
                    this.error = 'Please complete all required fields, including at least one private identifying detail for ownership verification.';
                    return;
                }
                $store.toast.show('Thank you! Your found item report has been logged for verification.', 'success', 'Found Item Registered');
                setTimeout(() => window.location.href = '{{ route('user.reports') }}', 800);
            }
        }"
        class="max-w-3xl mx-auto"
    >
        <div class="pb-6 border-b border-border-subtle">
            <x-ui.breadcrumbs :items="[
                ['label' => 'Dashboard', 'href' => route('user.dashboard')],
                ['label' => 'Report Found Item'],
            ]" />
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-ink-900">Report a Found Item</h1>
            <p class="mt-1 text-sm text-ink-500">
                Register a discovered belonging so its rightful owner can locate and claim it through verified administrative review.
            </p>
        </div>

        <div class="mt-5">
            <x-ui.alert type="warning" title="Keep Identifying Details Private">
                Do not put serial numbers, matric numbers, wallet contents, or hidden markings in the public description or photograph. Enter those only in Section 3 so administrators can verify genuine owners.
            </x-ui.alert>
        </div>

        <template x-if="error">
            <div class="mt-4">
                <x-ui.alert type="danger" title="Missing Information">
                    <span x-text="error"></span>
                </x-ui.alert>
            </div>
        </template>

        <form @submit.prevent="submit" class="mt-6 space-y-6" novalidate>
            {{-- Section 1: Public Details --}}
            <section class="bg-white rounded-md border border-border-subtle p-6 space-y-4">
                <div class="flex items-center justify-between gap-2 pb-3 border-b border-border-subtle">
                    <div>
                        <h2 class="text-sm font-bold text-ink-900">1. Found Item Summary &amp; Location</h2>
                        <p class="text-xs text-ink-500">Visible to campus members browsing the FoundIt directory.</p>
                    </div>
                    <x-ui.badge status="PUBLIC" size="xs" />
                </div>

                <div>
                    <label for="found_title" class="block text-sm font-medium text-ink-900 mb-1">Item Title <span class="text-danger-600">*</span></label>
                    <input
                        id="found_title"
                        type="text"
                        x-model="title"
                        placeholder="e.g. Matte Navy Wireless Headphones"
                        required
                        class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                    />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="found_cat" class="block text-sm font-medium text-ink-900 mb-1">Category <span class="text-danger-600">*</span></label>
                        <select id="found_cat" x-model="category" required class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 bg-white focus:border-navy-900 focus:outline-none">
                            <option value="">Select category...</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat['id'] }}">{{ $cat['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="found_date" class="block text-sm font-medium text-ink-900 mb-1">Date Found <span class="text-danger-600">*</span></label>
                        <input id="found_date" type="date" x-model="dateFound" required class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none" />
                    </div>
                </div>

                <div>
                    <label for="found_loc" class="block text-sm font-medium text-ink-900 mb-1">Location Found <span class="text-danger-600">*</span></label>
                    <select id="found_loc" x-model="location" required class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 bg-white focus:border-navy-900 focus:outline-none">
                        <option value="">Select campus location...</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc['id'] }}">{{ $loc['name'] }} — {{ $loc['parent_name'] !== '—' ? $loc['parent_name'] : 'Main' }} ({{ ucfirst(strtolower($loc['type'])) }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="found_desc" class="block text-sm font-medium text-ink-900 mb-1">General Public Description <span class="text-danger-600">*</span></label>
                    <textarea
                        id="found_desc"
                        x-model="description"
                        rows="3"
                        required
                        placeholder="Describe general appearance and where it was found without giving away secret identifiers."
                        class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                    ></textarea>
                </div>
            </section>

            {{-- Section 2: Photograph --}}
            <section class="bg-white rounded-md border border-border-subtle p-6">
                <div class="flex items-center justify-between gap-2 pb-3 mb-4 border-b border-border-subtle">
                    <div>
                        <h2 class="text-sm font-bold text-ink-900">2. Item Photograph</h2>
                        <p class="text-xs text-ink-500">Cover or avoid capturing barcodes, ID numbers, or sensitive labels.</p>
                    </div>
                    <x-ui.badge status="PUBLIC" size="xs" />
                </div>
                <x-ui.file-upload name="found_photo" label="Upload Photograph" />
            </section>

            {{-- Section 3: Private Identifying Details --}}
            <section class="bg-amber-50/50 rounded-md border border-amber-500/35 p-6 space-y-4">
                <div class="flex items-center justify-between gap-2 pb-3 border-b border-amber-500/20">
                    <div>
                        <h2 class="text-sm font-bold text-ink-900">3. Private Identifying Details <span class="text-danger-600">*</span></h2>
                        <p class="text-xs text-ink-600">Never exposed publicly. Used strictly by administrators to evaluate ownership claims.</p>
                    </div>
                    <x-ui.badge status="PRIVATE" size="xs" />
                </div>

                <div>
                    <label for="found_private" class="block text-sm font-medium text-ink-900 mb-1">Confidential Verification Notes <span class="text-danger-600">*</span></label>
                    <textarea
                        id="found_private"
                        x-model="privateDetails"
                        rows="3"
                        required
                        placeholder="e.g. Specific brand/model, serial number suffix, initials etched inside cover, contents inside bag or wallet..."
                        class="w-full rounded-md border border-border-strong bg-white px-3.5 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                    ></textarea>
                </div>
            </section>

            <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 pt-2">
                <x-ui.button href="{{ route('user.dashboard') }}" variant="outline" size="md" class="w-full sm:w-auto">Cancel</x-ui.button>
                <x-ui.button type="submit" variant="secondary" size="lg" class="w-full sm:w-auto">
                    <i data-lucide="package-check" class="h-4 w-4"></i>
                    Register Found Item
                </x-ui.button>
            </div>
        </form>
    </div>
@endsection

