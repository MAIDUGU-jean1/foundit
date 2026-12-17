@extends('layouts.user')

@section('title', 'My Ownership Claims — FoundIt')

@section('content')
    <div
        x-data="{
            claims: @js($claims),
            filter: 'ALL',
            newClaimModal: false,
            selectedItemId: '{{ $claimableItems[0]['id'] ?? '' }}',
            evidenceText: '',
            get filtered() {
                if (this.filter === 'ALL') return this.claims;
                return this.claims.filter(c => c.status === this.filter);
            },
            submitNewClaim() {
                if (!this.selectedItemId || this.evidenceText.trim().length < 15) {
                    $store.toast.show('Select a found item and provide clear ownership evidence.', 'warning', 'Incomplete Claim');
                    return;
                }
                this.claims.unshift({
                    id: Date.now(),
                    reference: 'CLM-2026-' + Math.floor(510 + Math.random() * 80),
                    item_id: Number(this.selectedItemId),
                    item_title: this.$refs.itemSelect.options[this.$refs.itemSelect.selectedIndex].text,
                    item_location: 'Main Campus',
                    ownership_evidence: this.evidenceText,
                    status: 'PENDING',
                    submitted_at: 'Just now',
                    reviewed_at: null,
                    admin_notes: '',
                    recovery_recorded: false,
                });
                this.evidenceText = '';
                this.newClaimModal = false;
                $store.toast.show('Ownership claim submitted for administrative review.', 'success', 'Claim Submitted');
            },
            cancelClaim(claim) {
                $store.confirm.ask({
                    title: 'Cancel Ownership Claim?',
                    message: 'Are you sure you want to cancel claim ' + claim.reference + '? You can submit a new claim later if the item remains open.',
                    confirmLabel: 'Cancel Claim',
                    variant: 'danger',
                    onConfirm: () => {
                        claim.status = 'CANCELLED';
                        claim.admin_notes = 'Cancelled by claimant prior to administrative review.';
                        $store.toast.show('Claim ' + claim.reference + ' has been cancelled.', 'info');
                    }
                });
            }
        }"
    >
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-border-subtle">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-ink-900">Ownership Claims</h1>
                <p class="mt-1 text-sm text-ink-500">
                    Submit confidential proof of ownership and track review feedback and handover readiness.
                </p>
            </div>
            <x-ui.button type="button" variant="secondary" size="md" @click="newClaimModal = true">
                <i data-lucide="plus" class="h-4 w-4"></i>
                New Ownership Claim
            </x-ui.button>
        </div>

        {{-- Status Filter Tabs --}}
        <div class="mt-5 flex flex-wrap items-center gap-2">
            @foreach(['ALL' => 'All Claims', 'PENDING' => 'Pending', 'APPROVED' => 'Approved', 'REJECTED' => 'Rejected', 'CANCELLED' => 'Cancelled'] as $code => $label)
                <button
                    type="button"
                    @click="filter = '{{ $code }}'"
                    :class="filter === '{{ $code }}' ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-ink-700 border-border-subtle hover:bg-slate-50'"
                    class="px-3.5 py-1.5 rounded-md border text-xs font-semibold transition-colors cursor-pointer"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>

        {{-- Claims List --}}
        <div class="mt-5 space-y-4">
            <template x-if="filtered.length === 0">
                <x-ui.empty-state
                    icon="shield-check"
                    title="No claims in this category"
                    description="You do not have any ownership claims matching the selected status."
                />
            </template>

            <template x-for="claim in filtered" :key="claim.id">
                <article class="bg-white rounded-md border border-border-subtle p-5 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 pb-3.5 border-b border-border-subtle">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs text-ink-400" x-text="claim.reference"></span>
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 text-xs font-semibold rounded border"
                                    :class="{
                                        'bg-amber-100 text-amber-600 border-amber-500/30': claim.status === 'PENDING',
                                        'bg-teal-100 text-teal-700 border-teal-600/25': claim.status === 'APPROVED',
                                        'bg-danger-100 text-danger-700 border-danger-600/25': claim.status === 'REJECTED',
                                        'bg-slate-100 text-slate-600 border-slate-300': claim.status === 'CANCELLED',
                                    }"
                                    x-text="claim.status"
                                ></span>
                                <template x-if="claim.status === 'APPROVED' && !claim.recovery_recorded">
                                    <span class="inline-flex items-center px-2 py-0.5 text-[11px] font-semibold rounded border bg-amber-50 text-amber-600 border-amber-500/30">
                                        Awaiting Physical Handover
                                    </span>
                                </template>
                                <template x-if="claim.recovery_recorded">
                                    <span class="inline-flex items-center px-2 py-0.5 text-[11px] font-semibold rounded border bg-teal-50 text-teal-700 border-teal-600/25">
                                        Physical Recovery Completed
                                    </span>
                                </template>
                            </div>
                            <h2 class="text-base font-bold text-ink-900">
                                <a :href="'/items/' + claim.item_id" class="hover:text-navy-900 hover:underline" x-text="claim.item_title"></a>
                            </h2>
                            <p class="text-xs text-ink-500">
                                Submitted <span x-text="claim.submitted_at"></span>
                                <template x-if="claim.reviewed_at">
                                    <span> &bull; Reviewed <span x-text="claim.reviewed_at"></span></span>
                                </template>
                            </p>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <a :href="'/items/' + claim.item_id" class="px-3 py-1.5 rounded-md border border-border-strong bg-white text-xs font-medium text-ink-700 hover:bg-slate-50">
                                View Item
                            </a>
                            <template x-if="claim.status === 'PENDING'">
                                <button
                                    type="button"
                                    @click="cancelClaim(claim)"
                                    class="px-3 py-1.5 rounded-md border border-danger-600/30 bg-danger-50 text-xs font-medium text-danger-700 hover:bg-danger-100 cursor-pointer"
                                >
                                    Cancel Claim
                                </button>
                            </template>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                        <div class="rounded-md bg-slate-50 border border-border-subtle p-3.5">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="font-semibold text-ink-900">Your Submitted Ownership Evidence</span>
                                <span class="text-[10px] font-semibold uppercase text-amber-600 bg-amber-100 px-1.5 py-0.5 rounded">Private</span>
                            </div>
                            <p class="text-ink-700 leading-relaxed" x-text="claim.ownership_evidence"></p>
                        </div>

                        <div class="rounded-md bg-slate-50 border border-border-subtle p-3.5">
                            <p class="font-semibold text-ink-900 mb-1.5">Review Feedback &amp; Next Steps</p>
                            <template x-if="claim.admin_notes">
                                <p class="text-ink-700 leading-relaxed" x-text="claim.admin_notes"></p>
                            </template>
                            <template x-if="!claim.admin_notes && claim.status === 'PENDING'">
                                <p class="text-ink-500 leading-relaxed">Your evidence is queued for review by the Student Affairs Property Desk. You will be notified once a decision is recorded.</p>
                            </template>
                            <template x-if="claim.status === 'APPROVED' && !claim.recovery_recorded">
                                <p class="mt-2 text-teal-700 font-medium">
                                    Next step: Visit Student Affairs Room 104 with your university ID so an administrator can record your physical handover.
                                </p>
                            </template>
                        </div>
                    </div>
                </article>
            </template>
        </div>

        {{-- New Claim Modal --}}
        <x-ui.modal show="newClaimModal" title="Submit Ownership Claim" subtitle="Your ownership evidence is private and only visible to administrators." maxWidth="max-w-xl">
            <form @submit.prevent="submitNewClaim" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-ink-900 mb-1">Select Found Item <span class="text-danger-600">*</span></label>
                    <select x-ref="itemSelect" x-model="selectedItemId" class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 bg-white focus:border-navy-900 focus:outline-none">
                        @foreach($claimableItems as $ci)
                            <option value="{{ $ci['id'] }}">{{ $ci['reference'] }} — {{ $ci['title'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-ink-900 mb-1">Ownership Evidence <span class="text-danger-600">*</span></label>
                    <textarea
                        x-model="evidenceText"
                        rows="5"
                        required
                        placeholder="Provide specific identifying details (serial number, stickers, scratches, lockscreen, contents inside)..."
                        class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none focus:ring-2 focus:ring-navy-900/15"
                    ></textarea>
                </div>

                <div class="pt-3 border-t border-border-subtle flex items-center justify-end gap-2.5">
                    <x-ui.button type="button" variant="outline" size="sm" @click="newClaimModal = false">Cancel</x-ui.button>
                    <x-ui.button type="submit" variant="secondary" size="sm">Submit Claim</x-ui.button>
                </div>
            </form>
        </x-ui.modal>
    </div>
@endsection

