@extends('layouts.user')

@section('title', 'Report Lost Item — FoundIt')

@section('content')
    <div
        x-data="{
            title: '',
            category: '',
            dateLost: '',
            location: '',
            description: '',
            privateDetails: '',
            error: '',
            submit() {
                this.error = '';
                if (!this.title || !this.category || !this.dateLost || !this.location || !this.description) {
                    this.error = 'Please complete all required fields before submitting your lost item report.';
                    return;
                }
                $store.toast.show('Your lost item report has been logged in the FoundIt registry.', 'success', 'Report Submitted');
                setTimeout(() => window.location.href = '{{ route('user.reports') }}', 800);
            }
        }"
        class="max-w-3xl mx-auto"
    >
        <div class="pb-6 border-b border-border-subtle">
            <x-ui.breadcrumbs :items="[
                ['label' => 'Dashboard', 'href' => route('user.dashboard')],
                ['label' => 'Report Lost Item'],
            ]" />
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-ink-900">Report a Lost Item</h1>
            <p class="mt-1 text-sm text-ink-500">
                Provide accurate details to help finders and administrators identify your missing belonging.
            </p>
        </div>

        <template x-if="error">
            <div class="mt-5">
                <x-ui.alert type="danger" title="Missing Information">
                    <span x-text="error"></span>
                </x-ui.alert>
            </div>
        </template>

        <form @submit.prevent="submit" class="mt-6 space-y-6" novalidate>
            {{-- Section 1: Public Item Details --}}
            <section class="bg-white rounded-md border border-border-subtle p-6 space-y-4">
                <div class="flex items-center justify-between gap-2 pb-3 border-b border-border-subtle">
                    <div>
                        <h2 class="text-sm font-bold text-ink-900">1. Item Summary &amp; Location</h2>
                        <p class="text-xs text-ink-500">Shown in the campus registry so finders can recognize the item.</p>
                    </div>
                    <x-ui.badge status="PUBLIC" size="xs" />
                </div>

                <div>
                    <label for="lost_title" class="block text-sm font-medium text-ink-900 mb-1">Item Title <span class="text-danger-600">*</span></label>
                    <input
                        id="lost_title"
                        type="text"
                        x-model="title"
                        placeholder="e.g. Dark Rim Prescription Eyeglasses in Grey Case"
                        required
                        class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                    />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="lost_cat" class="block text-sm font-medium text-ink-900 mb-1">Category <span class="text-danger-600">*</span></label>
                        <select id="lost_cat" x-model="category" required class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 bg-white focus:border-navy-900 focus:outline-none">
                            <option value="">Select category...</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat['id'] }}">{{ $cat['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="lost_date" class="block text-sm font-medium text-ink-900 mb-1">Date Lost <span class="text-danger-600">*</span></label>
                        <input id="lost_date" type="date" x-model="dateLost" required class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none" />
                    </div>
                </div>

                <div>
                    <label for="lost_loc" class="block text-sm font-medium text-ink-900 mb-1">Last Known Campus Location <span class="text-danger-600">*</span></label>
                    <select id="lost_loc" x-model="location" required class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 bg-white focus:border-navy-900 focus:outline-none">
                        <option value="">Select location...</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc['id'] }}">{{ $loc['name'] }} — {{ $loc['parent_name'] !== '—' ? $loc['parent_name'] : 'Main' }} ({{ ucfirst(strtolower($loc['type'])) }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="lost_desc" class="block text-sm font-medium text-ink-900 mb-1">Public Description <span class="text-danger-600">*</span></label>
                    <textarea
                        id="lost_desc"
                        x-model="description"
                        rows="3"
                        required
                        placeholder="Describe color, general appearance, and where around the building it may have been misplaced. Do not include serial numbers or private codes here."
                        class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                    ></textarea>
                </div>
            </section>

            {{-- Section 2: Photograph --}}
            <section class="bg-white rounded-md border border-border-subtle p-6">
                <div class="flex items-center justify-between gap-2 pb-3 mb-4 border-b border-border-subtle">
                    <div>
                        <h2 class="text-sm font-bold text-ink-900">2. Item Photograph (Optional)</h2>
                        <p class="text-xs text-ink-500">Upload a previous photo of the item if you have one.</p>
                    </div>
                    <x-ui.badge status="PUBLIC" size="xs" />
                </div>
                <x-ui.file-upload name="lost_photo" label="Upload Photograph" />
            </section>

            {{-- Section 3: Private Identifying Information --}}
            <section class="bg-amber-50/50 rounded-md border border-amber-500/35 p-6 space-y-4">
                <div class="flex items-center justify-between gap-2 pb-3 border-b border-amber-500/20">
                    <div>
                        <h2 class="text-sm font-bold text-ink-900">3. Additional Private Identifying Information</h2>
                        <p class="text-xs text-ink-600">Hidden from public listings. Used exclusively by administrators to verify ownership.</p>
                    </div>
                    <x-ui.badge status="PRIVATE" size="xs" />
                </div>

                <div>
                    <label for="lost_private" class="block text-sm font-medium text-ink-900 mb-1">Confidential Identifiers</label>
                    <textarea
                        id="lost_private"
                        x-model="privateDetails"
                        rows="3"
                        placeholder="e.g. Serial number suffix, engravings, hidden scratches, contents inside pockets, device lockscreen wallpaper..."
                        class="w-full rounded-md border border-border-strong bg-white px-3.5 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                    ></textarea>
                </div>
            </section>

            {{-- Actions --}}
            <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 pt-2">
                <x-ui.button href="{{ route('user.dashboard') }}" variant="outline" size="md" class="w-full sm:w-auto">Cancel</x-ui.button>
                <x-ui.button type="submit" variant="primary" size="lg" class="w-full sm:w-auto">
                    <i data-lucide="send" class="h-4 w-4"></i>
                    Submit Lost Item Report
                </x-ui.button>
            </div>
        </form>
    </div>
@endsection

