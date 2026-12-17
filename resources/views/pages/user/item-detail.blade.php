@extends('layouts.user')

@section('title', $item['title'] . ' — FoundIt')

@section('content')
    <div
        x-data="{
            claimModal: false,
            evidence: '',
            contactPhone: '+234 803 412 8890',
            submitted: false,
            submitClaim() {
                if (this.evidence.trim().length < 15) {
                    $store.toast.show('Please provide detailed ownership evidence (at least 15 characters).', 'warning', 'More Detail Needed');
                    return;
                }
                this.claimModal = false;
                this.submitted = true;
                this.evidence = '';
                $store.toast.show('Your ownership claim has been submitted for administrative review.', 'success', 'Claim Submitted');
            }
        }"
    >
        {{-- Breadcrumbs --}}
        <div class="mb-5 flex items-center justify-between gap-2">
            <x-ui.breadcrumbs :items="[
                ['label' => 'Browse Items', 'href' => route('items.index')],
                ['label' => $item['category']],
                ['label' => $item['reference']],
            ]" />

            <a href="{{ route('items.index') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-navy-900 hover:underline">
                <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
                Back to Directory
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Left: Photo + Description --}}
            <div class="lg:col-span-7 space-y-5">
                <div class="bg-white rounded-md border border-border-subtle overflow-hidden">
                    <div class="aspect-[16/10] bg-slate-100">
                        <img src="{{ $item['photo'] }}" alt="{{ $item['title'] }}" class="h-full w-full object-cover" />
                    </div>
                    <div class="p-6">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-ui.badge :status="$item['type']" />
                            <x-ui.badge :status="$item['status']" />
                            <span class="font-mono text-xs text-ink-400 ml-auto">{{ $item['reference'] }}</span>
                        </div>

                        <h1 class="mt-3 text-xl sm:text-2xl font-bold text-ink-900 leading-snug">
                            {{ $item['title'] }}
                        </h1>

                        <div class="mt-4 pt-4 border-t border-border-subtle">
                            <h2 class="text-xs font-semibold uppercase tracking-wider text-ink-500">Public Description</h2>
                            <p class="mt-2 text-sm text-ink-700 leading-relaxed">{{ $item['description'] }}</p>
                        </div>
                    </div>
                </div>

                {{-- Explicit Privacy Protection Notice --}}
                <x-ui.alert type="info" title="Confidential Identifying Details Protected">
                    To prevent false ownership claims, sensitive identifying details (such as serial numbers, markings, or contents) are intentionally withheld from public view and are verified exclusively by Property Desk administrators.
                </x-ui.alert>
            </div>

            {{-- Right: Metadata & Context-Aware Action --}}
            <aside class="lg:col-span-5 space-y-5">
                <div class="bg-white rounded-md border border-border-subtle p-6">
                    <h2 class="text-sm font-bold text-ink-900 pb-3 border-b border-border-subtle">Report Details</h2>

                    <dl class="mt-4 space-y-3.5 text-sm">
                        <div class="flex items-start gap-3">
                            <i data-lucide="tag" class="h-4 w-4 text-ink-400 mt-0.5 shrink-0"></i>
                            <div>
                                <dt class="text-xs text-ink-500">Category</dt>
                                <dd class="font-medium text-ink-900">{{ $item['category'] }}</dd>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <i data-lucide="map-pin" class="h-4 w-4 text-teal-600 mt-0.5 shrink-0"></i>
                            <div>
                                <dt class="text-xs text-ink-500">Location</dt>
                                <dd class="font-medium text-ink-900">{{ $item['location'] }}</dd>
                                <dd class="text-xs text-ink-500 mt-0.5">{{ $item['location_path'] }}</dd>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <i data-lucide="calendar" class="h-4 w-4 text-ink-400 mt-0.5 shrink-0"></i>
                            <div>
                                <dt class="text-xs text-ink-500">Date {{ $item['type'] === 'FOUND' ? 'Found' : 'Lost' }}</dt>
                                <dd class="font-medium text-ink-900">{{ $item['incident_date'] }}</dd>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <i data-lucide="clock" class="h-4 w-4 text-ink-400 mt-0.5 shrink-0"></i>
                            <div>
                                <dt class="text-xs text-ink-500">Reported On</dt>
                                <dd class="font-medium text-ink-900">{{ $item['reported_at'] }}</dd>
                            </div>
                        </div>
                    </dl>

                    {{-- Context-Aware Action --}}
                    <div class="mt-6 pt-5 border-t border-border-subtle space-y-3">
                        <template x-if="submitted">
                            <x-ui.alert type="success" title="Claim Submitted">
                                Your ownership claim is now <strong>Pending Review</strong>. Track progress in
                                <a href="{{ route('user.claims') }}" class="underline font-semibold">My Claims</a>.
                            </x-ui.alert>
                        </template>

                        @if($item['type'] === 'FOUND')
                            @if($item['status'] === 'RESOLVED' || $item['status'] === 'CLOSED')
                                <x-ui.alert type="warning">
                                    This item has already been resolved and is no longer accepting new ownership claims.
                                </x-ui.alert>
                            @else
                                <x-ui.button type="button" variant="secondary" size="lg" class="w-full" @click="claimModal = true">
                                    <i data-lucide="shield-check" class="h-4 w-4"></i>
                                    Submit Ownership Claim
                                </x-ui.button>
                                <p class="text-xs text-ink-500 leading-relaxed">
                                    You will be asked to describe private identifying traits that prove this item belongs to you.
                                </p>
                            @endif
                        @else
                            <x-ui.button href="{{ route('report.found') }}" variant="primary" size="lg" class="w-full">
                                <i data-lucide="package-check" class="h-4 w-4"></i>
                                I Found This Item — Log Found Report
                            </x-ui.button>
                            <p class="text-xs text-ink-500 leading-relaxed">
                                Registering a found report allows administrators to verify and reunite it with the owner securely.
                            </p>
                        @endif
                    </div>
                </div>

                {{-- How Claiming Works --}}
                <div class="bg-white rounded-md border border-border-subtle p-5">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-navy-900">Verification &amp; Recovery Steps</h3>
                    <ol class="mt-3 space-y-2.5 text-xs text-ink-600 list-decimal list-inside leading-relaxed">
                        <li>Submit private proof of ownership (serial number, contents, unique marks).</li>
                        <li>A Property Desk administrator compares your evidence with confidential records.</li>
                        <li>Once approved, collect your item in person with valid ID to record physical handover.</li>
                    </ol>
                </div>
            </aside>
        </div>

        {{-- Related Items --}}
        @if(count($relatedItems) > 0)
            <section class="mt-10 pt-8 border-t border-border-subtle">
                <h2 class="text-base font-bold text-ink-900 mb-4">Other Items in {{ $item['category'] }}</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($relatedItems as $rel)
                        <x-ui.item-card :item="$rel" />
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Claim Submission Modal --}}
        <x-ui.modal show="claimModal" title="Submit Ownership Claim" subtitle="Item: {{ $item['title'] }} ({{ $item['reference'] }})" maxWidth="max-w-xl">
            <form @submit.prevent="submitClaim" class="space-y-4">
                <x-ui.alert type="info" title="Private Submission">
                    Your ownership evidence is strictly confidential and will only be viewed by authorized administrators reviewing your claim.
                </x-ui.alert>

                <div>
                    <label for="claim_evidence" class="block text-sm font-medium text-ink-900 mb-1">
                        Ownership Evidence <span class="text-danger-600">*</span>
                    </label>
                    <textarea
                        id="claim_evidence"
                        x-model="evidence"
                        rows="5"
                        required
                        placeholder="Describe specific details only the rightful owner would know: brand/model, serial number suffix, stickers, engravings, lockscreen wallpaper, or contents inside..."
                        class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 placeholder:text-ink-400 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                    ></textarea>
                </div>

                <div>
                    <label for="claim_phone" class="block text-sm font-medium text-ink-900 mb-1">Contact Phone Number</label>
                    <input
                        id="claim_phone"
                        type="tel"
                        x-model="contactPhone"
                        class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none"
                    />
                </div>

                <div class="pt-3 border-t border-border-subtle flex items-center justify-end gap-2.5">
                    <x-ui.button type="button" variant="outline" size="sm" @click="claimModal = false">Cancel</x-ui.button>
                    <x-ui.button type="submit" variant="secondary" size="sm">Submit Ownership Claim</x-ui.button>
                </div>
            </form>
        </x-ui.modal>
    </div>
@endsection

