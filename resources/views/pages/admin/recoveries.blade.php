@extends('layouts.admin')

@section('title', 'Recovery Management — FoundIt Admin')
@section('page-title', 'Recovery Management')
@section('page-subtitle', 'Record physical item handovers separately from claim approvals and audit completed recoveries.')

@section('content')
    <div
        x-data="{
            awaiting: @js($awaitingHandover),
            recoveries: @js($recoveries),
            handoverModal: false,
            targetClaim: null,
            handoverRef: '',
            handoverNotes: '',
            idVerified: false,
            openHandover(claim) {
                this.targetClaim = claim;
                this.handoverRef = 'REC-2026-' + Math.floor(304 + Math.random() * 90);
                this.handoverNotes = '';
                this.idVerified = false;
                this.handoverModal = true;
            },
            confirmHandover() {
                if (!this.idVerified) {
                    $store.toast.show('Please confirm that the claimant presented valid identification.', 'warning', 'ID Check Required');
                    return;
                }
                const c = this.targetClaim;
                this.recoveries.unshift({
                    id: Date.now(),
                    handover_reference: this.handoverRef,
                    item_reference: c.item_reference,
                    item_title: c.item_title,
                    claim_reference: c.reference,
                    claimant_name: c.claimant_name,
                    claimant_email: c.claimant_email,
                    admin_name: '{{ $admin['full_name'] }}',
                    recovered_at: 'Just now',
                    handover_notes: this.handoverNotes || 'Valid ID verified and physical item released at Property Desk.',
                });
                this.awaiting = this.awaiting.filter(a => a.id !== c.id);
                this.handoverModal = false;
                $store.toast.show('Physical recovery ' + this.handoverRef + ' recorded successfully.', 'success', 'Handover Recorded');
            }
        }"
        class="space-y-6"
    >
        <x-ui.alert type="info" title="Claim Approval vs. Physical Recovery">
            Approving an ownership claim authorizes collection, but does <strong>not</strong> mark the item as physically returned. Record each handover below only after verifying the claimant's ID in person.
        </x-ui.alert>

        {{-- Section 1: Approved Claims Awaiting Physical Handover --}}
        <section class="bg-white rounded-md border border-border-subtle overflow-hidden">
            <div class="px-5 py-4 border-b border-border-subtle flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-bold text-ink-900">Approved Claims Awaiting Physical Handover</h2>
                    <p class="text-xs text-ink-500">Claimants authorized to pick up their items at the Property Desk.</p>
                </div>
                <span class="px-2.5 py-1 rounded bg-amber-100 text-amber-600 text-xs font-bold" x-text="awaiting.length + ' awaiting'"></span>
            </div>

            <template x-if="awaiting.length === 0">
                <div class="p-8 text-center text-xs text-ink-500">
                    All approved ownership claims have been physically handed over.
                </div>
            </template>

            <div x-show="awaiting.length > 0" class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-[11px] font-semibold uppercase tracking-wider text-ink-500 border-b border-border-subtle">
                        <tr>
                            <th class="px-5 py-3">Approved Claim</th>
                            <th class="px-4 py-3">Item</th>
                            <th class="px-4 py-3">Claimant</th>
                            <th class="px-4 py-3">Approved On</th>
                            <th class="px-5 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle text-xs">
                        <template x-for="claim in awaiting" :key="claim.id">
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5 font-mono font-semibold text-ink-900" x-text="claim.reference"></td>
                                <td class="px-4 py-3.5">
                                    <p class="font-semibold text-ink-900" x-text="claim.item_title"></p>
                                    <p class="text-[11px] text-ink-400" x-text="claim.item_reference"></p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <p class="font-medium text-ink-900" x-text="claim.claimant_name"></p>
                                    <p class="text-[11px] text-ink-400" x-text="claim.claimant_email"></p>
                                </td>
                                <td class="px-4 py-3.5 text-ink-500" x-text="claim.reviewed_at"></td>
                                <td class="px-5 py-3.5 text-right">
                                    <x-ui.button type="button" variant="secondary" size="sm" @click="openHandover(claim)">
                                        <i data-lucide="handshake" class="h-3.5 w-3.5"></i>
                                        Record Handover
                                    </x-ui.button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Section 2: Completed Recovery History --}}
        <section class="bg-white rounded-md border border-border-subtle overflow-hidden">
            <div class="px-5 py-4 border-b border-border-subtle">
                <h2 class="text-sm font-bold text-ink-900">Completed Recovery History</h2>
                <p class="text-xs text-ink-500">Permanent log of physically returned items and responsible administrators.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-[11px] font-semibold uppercase tracking-wider text-ink-500 border-b border-border-subtle">
                        <tr>
                            <th class="px-5 py-3">Handover Ref</th>
                            <th class="px-4 py-3">Recovered Item</th>
                            <th class="px-4 py-3">Claimant</th>
                            <th class="px-4 py-3">Recovery Date</th>
                            <th class="px-4 py-3">Admin Responsible</th>
                            <th class="px-5 py-3">Handover Notes</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle text-xs">
                        <template x-for="rec in recoveries" :key="rec.id">
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5 font-mono font-semibold text-teal-700" x-text="rec.handover_reference"></td>
                                <td class="px-4 py-3.5">
                                    <p class="font-semibold text-ink-900" x-text="rec.item_title"></p>
                                    <p class="text-[11px] text-ink-400" x-text="rec.item_reference + ' • Claim ' + rec.claim_reference"></p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <p class="font-medium text-ink-900" x-text="rec.claimant_name"></p>
                                    <p class="text-[11px] text-ink-400" x-text="rec.claimant_email"></p>
                                </td>
                                <td class="px-4 py-3.5 text-ink-600 whitespace-nowrap" x-text="rec.recovered_at"></td>
                                <td class="px-4 py-3.5 text-ink-700 font-medium" x-text="rec.admin_name"></td>
                                <td class="px-5 py-3.5 text-ink-600 max-w-xs leading-relaxed" x-text="rec.handover_notes"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Record Physical Handover Modal --}}
        <x-ui.modal show="handoverModal" title="Record Physical Recovery Handover" subtitle="Complete only when the item is physically handed over to the verified claimant." maxWidth="max-w-lg">
            <template x-if="targetClaim">
                <form @submit.prevent="confirmHandover" class="space-y-4">
                    <div class="rounded-md bg-slate-50 border border-border-subtle p-3.5 text-xs space-y-1">
                        <p><span class="text-ink-500">Item:</span> <strong class="text-ink-900" x-text="targetClaim.item_title"></strong></p>
                        <p><span class="text-ink-500">Approved Claim:</span> <span class="font-mono" x-text="targetClaim.reference"></span></p>
                        <p><span class="text-ink-500">Claimant:</span> <strong x-text="targetClaim.claimant_name"></strong> (<span x-text="targetClaim.claimant_email"></span>)</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-ink-700 mb-1">Handover Reference Number</label>
                        <input type="text" x-model="handoverRef" required class="w-full rounded-md border border-border-strong px-3 py-2 text-xs font-mono text-ink-900" />
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-ink-700 mb-1">Handover Notes</label>
                        <textarea x-model="handoverNotes" rows="3" placeholder="e.g. Claimant presented valid Student ID, unlocked device in person, and signed the release register." class="w-full rounded-md border border-border-strong px-3 py-2 text-xs text-ink-900"></textarea>
                    </div>

                    <label class="flex items-start gap-2.5 text-xs text-ink-800 cursor-pointer">
                        <input type="checkbox" x-model="idVerified" class="mt-0.5 rounded border-border-strong text-teal-600" />
                        <span>I confirm that the claimant's physical identification has been verified and the item has been handed over.</span>
                    </label>

                    <div class="pt-3 border-t border-border-subtle flex items-center justify-end gap-2">
                        <x-ui.button type="button" variant="outline" size="sm" @click="handoverModal = false">Cancel</x-ui.button>
                        <x-ui.button type="submit" variant="secondary" size="sm">Confirm Physical Recovery</x-ui.button>
                    </div>
                </form>
            </template>
        </x-ui.modal>
    </div>
@endsection

