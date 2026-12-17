@extends('layouts.admin')

@section('title', 'Ownership Claim Management — FoundIt Admin')
@section('page-title', 'Ownership Claim Management')
@section('page-subtitle', 'Compare confidential item records side-by-side with claimant ownership evidence before approving or rejecting.')

@section('content')
    <div
        x-data="{
            claims: @js($claims),
            statusFilter: 'ALL',
            reviewModal: false,
            selected: null,
            reviewNotes: '',
            get filtered() {
                if (this.statusFilter === 'ALL') return this.claims;
                return this.claims.filter(c => c.status === this.statusFilter);
            },
            openReview(claim) {
                this.selected = claim;
                this.reviewNotes = claim.admin_notes || '';
                this.reviewModal = true;
            },
            approveClaim() {
                if (!this.selected) return;
                const claim = this.selected;
                const notes = this.reviewNotes.trim() || 'Ownership evidence verified against confidential item record.';
                $store.confirm.ask({
                    title: 'Approve Ownership Claim ' + claim.reference + '?',
                    message: 'Approving authorizes the claimant to collect the item at the Property Desk. Remember: physical handover must still be recorded separately in Recovery Management.',
                    confirmLabel: 'Approve Claim',
                    variant: 'success',
                    onConfirm: () => {
                        claim.status = 'APPROVED';
                        claim.admin_notes = notes;
                        claim.reviewed_at = 'Just now';
                        this.reviewModal = false;
                        $store.toast.show('Claim ' + claim.reference + ' approved. Proceed to Recoveries once handed over.', 'success', 'Claim Approved');
                    }
                });
            },
            rejectClaim() {
                if (!this.selected) return;
                if (this.reviewNotes.trim().length < 10) {
                    $store.toast.show('Please enter review notes explaining why this claim is being rejected.', 'warning', 'Review Notes Required');
                    return;
                }
                const claim = this.selected;
                const notes = this.reviewNotes.trim();
                $store.confirm.ask({
                    title: 'Reject Ownership Claim ' + claim.reference + '?',
                    message: 'The claimant will be notified that their ownership evidence did not match the item record.',
                    confirmLabel: 'Reject Claim',
                    variant: 'danger',
                    onConfirm: () => {
                        claim.status = 'REJECTED';
                        claim.admin_notes = notes;
                        claim.reviewed_at = 'Just now';
                        this.reviewModal = false;
                        $store.toast.show('Claim ' + claim.reference + ' has been rejected.', 'info', 'Claim Rejected');
                    }
                });
            }
        }"
    >
        {{-- Status Filter Tabs --}}
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <div class="flex flex-wrap items-center gap-2">
                @foreach(['ALL' => 'All Claims', 'PENDING' => 'Pending Review', 'APPROVED' => 'Approved', 'REJECTED' => 'Rejected', 'CANCELLED' => 'Cancelled'] as $code => $label)
                    <button
                        type="button"
                        @click="statusFilter = '{{ $code }}'"
                        :class="statusFilter === '{{ $code }}' ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-ink-700 border-border-subtle hover:bg-slate-50'"
                        class="px-3.5 py-1.5 rounded-md border text-xs font-semibold transition-colors cursor-pointer"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            <a href="{{ route('admin.recoveries') }}" class="text-xs font-semibold text-teal-700 hover:underline">
                Go to Physical Recovery Handovers &rarr;
            </a>
        </div>

        {{-- Claims Table --}}
        <div class="bg-white rounded-md border border-border-subtle overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-[11px] font-semibold uppercase tracking-wider text-ink-500 border-b border-border-subtle">
                        <tr>
                            <th class="px-5 py-3">Claim Ref</th>
                            <th class="px-4 py-3">Claimed Item</th>
                            <th class="px-4 py-3">Claimant</th>
                            <th class="px-4 py-3">Submitted</th>
                            <th class="px-4 py-3">Claim Status</th>
                            <th class="px-4 py-3">Handover</th>
                            <th class="px-5 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle text-xs">
                        <template x-for="claim in filtered" :key="claim.id">
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5 font-mono font-semibold text-ink-900" x-text="claim.reference"></td>
                                <td class="px-4 py-3.5">
                                    <p class="font-semibold text-ink-900 truncate max-w-[220px]" x-text="claim.item_title"></p>
                                    <p class="text-[11px] text-ink-400" x-text="claim.item_reference + ' • ' + claim.item_location"></p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <p class="font-medium text-ink-900" x-text="claim.claimant_name"></p>
                                    <p class="text-[11px] text-ink-400" x-text="claim.claimant_email"></p>
                                </td>
                                <td class="px-4 py-3.5 text-ink-500" x-text="claim.submitted_at"></td>
                                <td class="px-4 py-3.5">
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 text-[11px] font-semibold rounded border"
                                        :class="{
                                            'bg-amber-100 text-amber-600 border-amber-500/30': claim.status === 'PENDING',
                                            'bg-teal-100 text-teal-700 border-teal-600/25': claim.status === 'APPROVED',
                                            'bg-danger-100 text-danger-700 border-danger-600/25': claim.status === 'REJECTED',
                                            'bg-slate-100 text-slate-600 border-slate-300': claim.status === 'CANCELLED',
                                        }"
                                        x-text="claim.status"
                                    ></span>
                                </td>
                                <td class="px-4 py-3.5 text-ink-600">
                                    <span x-show="claim.recovery_recorded" class="text-teal-700 font-semibold">Recorded</span>
                                    <span x-show="claim.status === 'APPROVED' && !claim.recovery_recorded" class="text-amber-600 font-semibold">Pending Pickup</span>
                                    <span x-show="claim.status !== 'APPROVED'" class="text-ink-400">—</span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <x-ui.button type="button" variant="primary" size="sm" @click="openReview(claim)">
                                        <span x-text="claim.status === 'PENDING' ? 'Review Evidence' : 'View Record'"></span>
                                    </x-ui.button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Dedicated Side-by-Side Claim Verification Workspace Modal --}}
        <x-ui.modal show="reviewModal" title="Ownership Claim Verification" subtitle="Compare confidential item records with the claimant's submitted proof of ownership." maxWidth="max-w-4xl">
            <template x-if="selected">
                <div class="space-y-5">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        {{-- Left Column: Confidential Item Record --}}
                        <div class="rounded-md border border-navy-900/20 bg-navy-50/40 p-4 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-navy-900">1. Reported Item Record</span>
                                <span class="font-mono text-[11px] text-ink-500" x-text="selected.item_reference"></span>
                            </div>
                            <div class="flex items-center gap-3">
                                <img :src="selected.item_photo" alt="" class="h-16 w-24 rounded border border-border-subtle object-cover bg-white shrink-0" />
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-ink-900 leading-snug" x-text="selected.item_title"></p>
                                    <p class="text-xs text-ink-500 mt-0.5" x-text="selected.item_location"></p>
                                </div>
                            </div>
                            <div class="rounded border border-amber-500/35 bg-amber-50 p-3 text-xs">
                                <p class="font-bold text-amber-600 uppercase text-[10px] tracking-wider mb-1">Private Identifying Details on File</p>
                                <p class="text-ink-900 leading-relaxed" x-text="selected.item_private_details"></p>
                            </div>
                        </div>

                        {{-- Right Column: Claimant & Evidence --}}
                        <div class="rounded-md border border-teal-600/25 bg-teal-50/35 p-4 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-teal-700">2. Claimant &amp; Evidence</span>
                                <span class="font-mono text-[11px] text-ink-500" x-text="selected.reference"></span>
                            </div>
                            <div class="text-xs space-y-0.5">
                                <p class="text-sm font-bold text-ink-900" x-text="selected.claimant_name"></p>
                                <p class="text-ink-600" x-text="selected.claimant_email + ' • ' + selected.claimant_phone"></p>
                                <p class="text-ink-400">Submitted <span x-text="selected.submitted_at"></span></p>
                            </div>
                            <div class="rounded border border-border-subtle bg-white p-3 text-xs">
                                <p class="font-bold text-ink-700 uppercase text-[10px] tracking-wider mb-1">Submitted Ownership Evidence</p>
                                <p class="text-ink-900 leading-relaxed" x-text="selected.ownership_evidence"></p>
                            </div>
                        </div>
                    </div>

                    {{-- Admin Review Notes --}}
                    <div>
                        <label class="block text-xs font-semibold text-ink-900 mb-1">Administrator Review Notes</label>
                        <textarea
                            x-model="reviewNotes"
                            rows="3"
                            placeholder="Document how the claimant's evidence matches or fails to match the private identifying record..."
                            class="w-full rounded-md border border-border-strong px-3.5 py-2 text-sm text-ink-900 focus:border-navy-900 focus:outline-none"
                        ></textarea>
                    </div>

                    <x-ui.alert type="info">
                        Approving a claim authorizes pickup at the Property Desk. Physical handover must be recorded separately under <strong>Recoveries</strong> once the claimant collects the item.
                    </x-ui.alert>

                    <div class="pt-3 border-t border-border-subtle flex flex-wrap items-center justify-between gap-2">
                        <x-ui.button type="button" variant="outline" size="sm" @click="reviewModal = false">Close</x-ui.button>
                        <div class="flex items-center gap-2" x-show="selected.status === 'PENDING'">
                            <x-ui.button type="button" variant="danger" size="sm" @click="rejectClaim()">
                                <i data-lucide="x-circle" class="h-4 w-4"></i>
                                Reject Claim
                            </x-ui.button>
                            <x-ui.button type="button" variant="secondary" size="sm" @click="approveClaim()">
                                <i data-lucide="check-circle-2" class="h-4 w-4"></i>
                                Approve Claim
                            </x-ui.button>
                        </div>
                    </div>
                </div>
            </template>
        </x-ui.modal>
    </div>
@endsection

