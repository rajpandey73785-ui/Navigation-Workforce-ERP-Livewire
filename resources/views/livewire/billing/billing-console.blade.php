<div class="p-6 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">Timesheet Batches &amp; GST Billing</h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400">Approve timesheet batches, enforce PO burn limits, and issue CGST/SGST or IGST invoices.</p>
        </div>
        <div class="flex items-center gap-2">
            <label class="text-xs text-zinc-500">Supplier State:</label>
            <input type="text" wire:model.live="supplierState" maxlength="4" class="w-16 rounded-lg border border-zinc-300 px-2.5 py-2 text-xs font-semibold uppercase dark:border-zinc-700 dark:bg-zinc-900" />
            <button wire:click="openBatchModal" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                + New Batch
            </button>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    @error('billing')
        <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $message }}</div>
    @enderror

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-xs font-semibold uppercase text-zinc-500">Open Batches</p>
            <p class="mt-2 text-2xl font-bold text-amber-600">{{ $stats['pending_batches'] }}</p>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-xs font-semibold uppercase text-zinc-500">Taxable Billed</p>
            <p class="mt-2 text-2xl font-bold text-zinc-900 dark:text-white">INR {{ number_format($stats['taxable_billed'], 0) }}</p>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-xs font-semibold uppercase text-zinc-500">GST Computed</p>
            <p class="mt-2 text-2xl font-bold text-indigo-600">INR {{ number_format($stats['gst_collected'], 0) }}</p>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-xs font-semibold uppercase text-zinc-500">Receivables Due</p>
            <p class="mt-2 text-2xl font-bold text-rose-600">INR {{ number_format($stats['receivables'], 0) }}</p>
        </div>
    </div>

    <!-- Timesheet Batches -->
    <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <div class="px-4 py-3 border-b border-zinc-100 dark:border-zinc-800 font-semibold text-sm">Timesheet Batches</div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800 text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-800/60 text-left text-xs font-semibold uppercase text-zinc-500">
                    <tr>
                        <th class="px-4 py-3">Batch / Contract</th>
                        <th class="px-4 py-3">Period</th>
                        <th class="px-4 py-3">Gross Payout</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse ($batches as $b)
                        <tr>
                            <td class="px-4 py-3.5">
                                <div class="font-semibold">{{ $b->batch_code }}</div>
                                <div class="text-xs text-zinc-500">{{ $b->contract->contract_code ?? '' }} - {{ $b->contract->client->name ?? '' }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-xs">{{ optional($b->period_start)->format('d M') }} to {{ optional($b->period_end)->format('d M Y') }}</td>
                            <td class="px-4 py-3.5 font-medium">INR {{ number_format((float) $b->gross_payout_amount, 2) }}</td>
                            <td class="px-4 py-3.5 text-xs font-semibold uppercase">{{ $b->status }}</td>
                            <td class="px-4 py-3.5 text-right space-x-2 whitespace-nowrap">
                                @if ($b->status === 'draft' || $b->status === 'submitted')
                                    <button wire:click="approveBatch({{ $b->id }})" class="rounded bg-emerald-600 px-3 py-1 text-xs font-semibold text-white hover:bg-emerald-500">Approve</button>
                                @endif
                                @if (in_array($b->status, ['approved', 'locked'], true))
                                    <button wire:click="generateInvoice({{ $b->id }})" class="rounded bg-indigo-600 px-3 py-1 text-xs font-semibold text-white hover:bg-indigo-500">Generate Invoice</button>
                                @endif
                                @if ($b->invoice)
                                    <span class="text-xs font-mono text-zinc-500">{{ $b->invoice->invoice_number }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-sm text-zinc-500">No timesheet batches yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-zinc-100 dark:border-zinc-800">{{ $batches->links() }}</div>
    </div>

    <!-- Client Invoices -->
    <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <div class="px-4 py-3 border-b border-zinc-100 dark:border-zinc-800 font-semibold text-sm">Client Invoices</div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800 text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-800/60 text-left text-xs font-semibold uppercase text-zinc-500">
                    <tr>
                        <th class="px-4 py-3">Invoice #</th>
                        <th class="px-4 py-3">Tax Split</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Due Date</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse ($invoices as $inv)
                        <tr>
                            <td class="px-4 py-3.5">
                                <div class="font-mono font-semibold">{{ $inv->invoice_number }}</div>
                                <div class="text-xs text-zinc-500">{{ $inv->contract->client->name ?? '' }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-xs">
                                @if ($inv->is_igst)
                                    IGST: INR {{ number_format((float) $inv->igst_amount, 2) }} ({{ $inv->place_of_supply_state }})
                                @else
                                    CGST+SGST: INR {{ number_format((float) ($inv->cgst_amount + $inv->sgst_amount), 2) }}
                                @endif
                            </td>
                            <td class="px-4 py-3.5 font-semibold">INR {{ number_format((float) $inv->total_amount, 2) }}</td>
                            <td class="px-4 py-3.5 text-xs">{{ optional($inv->due_date)->format('d M Y') }}</td>
                            <td class="px-4 py-3.5 text-xs font-semibold uppercase">{{ $inv->status }}</td>
                            <td class="px-4 py-3.5 text-right space-x-2 whitespace-nowrap"><a href="{{ route('invoices.print', $inv) }}" target="_blank" class="rounded border border-zinc-300 px-2.5 py-1 text-xs font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-700 dark:text-zinc-200">Print</a>
                                @if ($inv->status !== 'paid' && $inv->status !== 'void')
                                    <button wire:click="markPaid({{ $inv->id }})" class="rounded bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800 hover:bg-emerald-200">Mark Paid</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-zinc-500">No invoices generated yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-zinc-100 dark:border-zinc-800">{{ $invoices->links() }}</div>
    </div>

    @if ($showBatchModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-xl rounded-2xl border border-zinc-200 bg-white p-6 shadow-2xl dark:border-zinc-800 dark:bg-zinc-900">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold">New Timesheet Batch</h2>
                    <button wire:click="$set('showBatchModal', false)" class="text-zinc-400">x</button>
                </div>
                <form wire:submit="createBatch" class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium mb-1">Client Contract *</label>
                        <select wire:model="client_contract_id" class="w-full rounded-lg border border-zinc-300 px-3 py-2 dark:border-zinc-700 dark:bg-zinc-800">
                            <option value="">Select contract...</option>
                            @foreach ($contracts as $c)
                                <option value="{{ $c->id }}">{{ $c->contract_code }} - {{ $c->client->name ?? 'Client' }}</option>
                            @endforeach
                        </select>
                        @error('client_contract_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div><label class="block text-xs font-medium mb-1">Batch Code *</label><input type="text" wire:model="batch_code" class="w-full rounded-lg border border-zinc-300 px-3 py-2 dark:border-zinc-700 dark:bg-zinc-800" /></div>
                    <div><label class="block text-xs font-medium mb-1">Gross Payout (INR) *</label><input type="number" step="0.01" wire:model="gross_payout_amount" class="w-full rounded-lg border border-zinc-300 px-3 py-2 dark:border-zinc-700 dark:bg-zinc-800" /></div>
                    <div><label class="block text-xs font-medium mb-1">Period Start *</label><input type="date" wire:model="period_start" class="w-full rounded-lg border border-zinc-300 px-3 py-2 dark:border-zinc-700 dark:bg-zinc-800" /></div>
                    <div><label class="block text-xs font-medium mb-1">Period End *</label><input type="date" wire:model="period_end" class="w-full rounded-lg border border-zinc-300 px-3 py-2 dark:border-zinc-700 dark:bg-zinc-800" /></div>
                    <div><label class="block text-xs font-medium mb-1">Man Days</label><input type="number" step="0.01" wire:model="total_man_days" class="w-full rounded-lg border border-zinc-300 px-3 py-2 dark:border-zinc-700 dark:bg-zinc-800" /></div>
                    <div><label class="block text-xs font-medium mb-1">OT Hours</label><input type="number" step="0.01" wire:model="total_overtime_hours" class="w-full rounded-lg border border-zinc-300 px-3 py-2 dark:border-zinc-700 dark:bg-zinc-800" /></div>
                    <div class="sm:col-span-2 flex justify-end gap-3 pt-4 border-t border-zinc-100 dark:border-zinc-800">
                        <button type="button" wire:click="$set('showBatchModal', false)" class="rounded-lg border px-4 py-2 text-sm">Cancel</button>
                        <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white">Save Batch</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>