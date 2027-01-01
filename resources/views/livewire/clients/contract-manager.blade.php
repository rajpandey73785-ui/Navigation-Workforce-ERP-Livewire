<div class="p-6 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">Client Contracts &amp; PO Manager</h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400">Track PO budgets, markup rules, GSTIN, headcount caps, and burn alerts.</p>
        </div>
        <button wire:click="openCreate" class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition">
            + New Contract
        </button>
    </div>

    @if (session()->has('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-xs font-medium uppercase tracking-wider text-zinc-500">Active Contracts</p>
            <p class="mt-2 text-2xl font-bold text-zinc-900 dark:text-white">{{ number_format($stats['active']) }}</p>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-xs font-medium uppercase tracking-wider text-zinc-500">Total PO Value</p>
            <p class="mt-2 text-2xl font-bold text-zinc-900 dark:text-white">₹{{ number_format($stats['po_total'], 0) }}</p>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-xs font-medium uppercase tracking-wider text-zinc-500">Consumed Value</p>
            <p class="mt-2 text-2xl font-bold text-indigo-600">₹{{ number_format($stats['consumed'], 0) }}</p>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-xs font-medium uppercase tracking-wider text-zinc-500">Burn Risk (≥80%)</p>
            <p class="mt-2 text-2xl font-bold {{ $stats['burn_risk'] > 0 ? 'text-rose-600' : 'text-emerald-600' }}">{{ number_format($stats['burn_risk']) }}</p>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row gap-3">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search client, contract code, PO number..." class="w-full sm:max-w-sm rounded-lg border border-zinc-300 bg-white px-3.5 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900" />
        <select wire:model.live="statusFilter" class="rounded-lg border border-zinc-300 bg-white px-3.5 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">
            <option value="">All Statuses</option>
            <option value="active">Active</option>
            <option value="draft">Draft</option>
            <option value="pending_approval">Pending Approval</option>
            <option value="suspended">Suspended</option>
            <option value="expired">Expired</option>
        </select>
    </div>

    <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800 text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-800/60 text-left text-xs font-semibold uppercase text-zinc-500">
                    <tr>
                        <th class="px-4 py-3">Contract / Client</th>
                        <th class="px-4 py-3">PO Burn</th>
                        <th class="px-4 py-3">Markup &amp; GST</th>
                        <th class="px-4 py-3">Validity</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse ($contracts as $c)
                        @php
                            $pct = $c->po_value > 0 ? min(100, round(($c->consumed_value / $c->po_value) * 100)) : 0;
                            $barColor = $pct >= 100 ? 'bg-rose-600' : ($pct >= 80 ? 'bg-amber-500' : 'bg-emerald-500');
                        @endphp
                        <tr>
                            <td class="px-4 py-3.5">
                                <div class="font-semibold text-zinc-900 dark:text-white">{{ $c->contract_code }}</div>
                                <div class="text-xs text-zinc-500">{{ $c->client->name ?? '—' }} @if($c->po_number) • PO: {{ $c->po_number }} @endif</div>
                            </td>
                            <td class="px-4 py-3.5 w-52">
                                <div class="flex justify-between text-xs mb-1">
                                    <span>₹{{ number_format($c->consumed_value, 0) }} / ₹{{ number_format($c->po_value, 0) }}</span>
                                    <span class="font-semibold">{{ $pct }}%</span>
                                </div>
                                <div class="h-2 w-full rounded-full bg-zinc-200 overflow-hidden">
                                    <div class="h-2 {{ $barColor }} rounded-full" style="width: {{ $pct }}%"></div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-xs">
                                <div>{{ $c->markup_type === 'percent' ? $c->markup_value.'%' : '₹'.$c->markup_value.' fixed' }} • GST {{ $c->gst_rate }}%</div>
                                <div class="text-zinc-400">{{ ucfirst($c->billing_cycle) }} • Net {{ $c->payment_terms_days }}d</div>
                            </td>
                            <td class="px-4 py-3.5 text-xs">{{ optional($c->effective_from)->format('d M Y') }} → {{ $c->effective_to ? $c->effective_to->format('d M Y') : 'Open' }}</td>
                            <td class="px-4 py-3.5 text-xs font-medium">{{ str($c->status)->replace('_', ' ')->title() }}</td>
                            <td class="px-4 py-3.5 text-right"><button wire:click="openEdit({{ $c->id }})" class="text-xs font-semibold text-indigo-600">Edit</button></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-sm text-zinc-500">No contracts yet. Click <strong>+ New Contract</strong>.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-zinc-100 dark:border-zinc-800">{{ $contracts->links() }}</div>
    </div>

    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-2xl rounded-2xl border border-zinc-200 bg-white p-6 shadow-2xl dark:border-zinc-800 dark:bg-zinc-900 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold">{{ $editingId ? 'Edit Contract' : 'New Client Contract' }}</h2>
                    <button wire:click="$set('showModal', false)" class="text-zinc-400">✕</button>
                </div>
                <form wire:submit="save" class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium mb-1">Client *</label>
                        <select wire:model="client_id" class="w-full rounded-lg border border-zinc-300 px-3 py-2 dark:border-zinc-700 dark:bg-zinc-800">
                            <option value="">Select client...</option>
                            @foreach ($clients as $cl) <option value="{{ $cl->id }}">{{ $cl->company_name ?? $cl->name }}</option> @endforeach
                        </select>
                        @error('client_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div><label class="block text-xs font-medium mb-1">Contract Code *</label><input type="text" wire:model="contract_code" class="w-full rounded-lg border border-zinc-300 px-3 py-2 dark:border-zinc-700 dark:bg-zinc-800" /></div>
                    <div><label class="block text-xs font-medium mb-1">PO Number</label><input type="text" wire:model="po_number" class="w-full rounded-lg border border-zinc-300 px-3 py-2 dark:border-zinc-700 dark:bg-zinc-800" /></div>
                    <div><label class="block text-xs font-medium mb-1">PO Value (₹) *</label><input type="number" step="0.01" wire:model="po_value" class="w-full rounded-lg border border-zinc-300 px-3 py-2 dark:border-zinc-700 dark:bg-zinc-800" /></div>
                    <div><label class="block text-xs font-medium mb-1">Headcount Cap</label><input type="number" wire:model="headcount_cap" class="w-full rounded-lg border border-zinc-300 px-3 py-2 dark:border-zinc-700 dark:bg-zinc-800" /></div>
                    <div><label class="block text-xs font-medium mb-1">State Code</label><input type="text" wire:model="state_code" maxlength="4" class="w-full rounded-lg border border-zinc-300 px-3 py-2 dark:border-zinc-700 dark:bg-zinc-800" /></div>
                    <div><label class="block text-xs font-medium mb-1">GSTIN</label><input type="text" wire:model="gstin" maxlength="15" class="w-full rounded-lg border border-zinc-300 px-3 py-2 dark:border-zinc-700 dark:bg-zinc-800" /></div>
                    <div><label class="block text-xs font-medium mb-1">Markup Type</label><select wire:model="markup_type" class="w-full rounded-lg border border-zinc-300 px-3 py-2 dark:border-zinc-700 dark:bg-zinc-800"><option value="percent">Percent (%)</option><option value="fixed">Fixed (₹)</option></select></div>
                    <div><label class="block text-xs font-medium mb-1">Markup Value *</label><input type="number" step="0.01" wire:model="markup_value" class="w-full rounded-lg border border-zinc-300 px-3 py-2 dark:border-zinc-700 dark:bg-zinc-800" /></div>
                    <div><label class="block text-xs font-medium mb-1">Effective From *</label><input type="date" wire:model="effective_from" class="w-full rounded-lg border border-zinc-300 px-3 py-2 dark:border-zinc-700 dark:bg-zinc-800" /></div>
                    <div><label class="block text-xs font-medium mb-1">Effective To</label><input type="date" wire:model="effective_to" class="w-full rounded-lg border border-zinc-300 px-3 py-2 dark:border-zinc-700 dark:bg-zinc-800" /></div>
                    <div><label class="block text-xs font-medium mb-1">Billing Cycle</label><select wire:model="billing_cycle" class="w-full rounded-lg border border-zinc-300 px-3 py-2 dark:border-zinc-700 dark:bg-zinc-800"><option value="monthly">Monthly</option><option value="biweekly">Biweekly</option><option value="weekly">Weekly</option></select></div>
                    <div><label class="block text-xs font-medium mb-1">Status</label><select wire:model="status" class="w-full rounded-lg border border-zinc-300 px-3 py-2 dark:border-zinc-700 dark:bg-zinc-800"><option value="active">Active</option><option value="draft">Draft</option><option value="pending_approval">Pending Approval</option><option value="suspended">Suspended</option><option value="expired">Expired</option></select></div>
                    <div class="sm:col-span-2 flex justify-end gap-3 pt-4 border-t border-zinc-100 dark:border-zinc-800">
                        <button type="button" wire:click="$set('showModal', false)" class="rounded-lg border px-4 py-2 text-sm">Cancel</button>
                        <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white">{{ $editingId ? 'Update Contract' : 'Save Contract' }}</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>