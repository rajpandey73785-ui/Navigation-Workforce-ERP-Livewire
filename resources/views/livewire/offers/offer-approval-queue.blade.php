<div class="p-6 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">Offer Approval Queue</h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400">Maker-checker approvals, audit logging, and tokenized candidate links.</p>
        </div>
        <a href="{{ route('offer-letters.index') }}" class="inline-flex items-center rounded-lg border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-700 dark:text-zinc-200">
            All Offer Letters
        </a>
    </div>

    @if (session()->has('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    @if ($generatedLink)
        <div class="rounded-xl border border-indigo-200 bg-indigo-50 p-4 dark:border-indigo-800 dark:bg-indigo-950/40 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="text-sm">
                <div class="font-semibold text-indigo-900 dark:text-indigo-200">Candidate Offer Link (Offer #{{ $activeOfferId }})</div>
                <div class="font-mono text-xs text-indigo-700 dark:text-indigo-300 break-all mt-1">{{ $generatedLink }}</div>
            </div>
            <button type="button" onclick="navigator.clipboard.writeText(@js($generatedLink))" class="rounded-lg bg-indigo-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-indigo-500 shrink-0">
                Copy Link
            </button>
        </div>
    @endif

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-xs font-semibold uppercase text-zinc-500">Pending Approval</p>
            <p class="mt-2 text-2xl font-bold text-amber-600">{{ $stats['pending'] }}</p>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-xs font-semibold uppercase text-zinc-500">Approved</p>
            <p class="mt-2 text-2xl font-bold text-indigo-600">{{ $stats['approved'] }}</p>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-xs font-semibold uppercase text-zinc-500">Sent</p>
            <p class="mt-2 text-2xl font-bold text-zinc-900 dark:text-white">{{ $stats['sent'] }}</p>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-xs font-semibold uppercase text-zinc-500">Accepted</p>
            <p class="mt-2 text-2xl font-bold text-emerald-600">{{ $stats['accepted'] }}</p>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row gap-3">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search offer # or candidate..." class="w-full sm:max-w-sm rounded-lg border border-zinc-300 bg-white px-3.5 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900" />
        <select wire:model.live="approvalFilter" class="rounded-lg border border-zinc-300 bg-white px-3.5 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">
            <option value="">All Approval States</option>
            <option value="draft">Draft</option>
            <option value="pending_approval">Pending Approval</option>
            <option value="approved">Approved</option>
            <option value="rejected">Rejected</option>
        </select>
    </div>

    <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800 text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-800/60 text-left text-xs font-semibold uppercase text-zinc-500">
                    <tr>
                        <th class="px-4 py-3">Offer</th>
                        <th class="px-4 py-3">Candidate</th>
                        <th class="px-4 py-3">Approval</th>
                        <th class="px-4 py-3">Offer Status</th>
                        <th class="px-4 py-3 text-right">Workflow Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse ($offers as $offer)
                        <tr>
                            <td class="px-4 py-3.5 font-semibold">#{{ $offer->id }}</td>
                            <td class="px-4 py-3.5">{{ $offer->candidate->name ?? 'Candidate #' . $offer->candidate_id }}</td>
                            <td class="px-4 py-3.5 text-xs font-medium">{{ str($offer->approval_status ?? 'draft')->replace('_', ' ')->title() }}</td>
                            <td class="px-4 py-3.5 text-xs">{{ ucfirst((string) $offer->status) }}</td>
                            <td class="px-4 py-3.5 text-right space-x-2 whitespace-nowrap">
                                @if (($offer->approval_status ?? 'draft') === 'draft' || $offer->approval_status === 'rejected')
                                    <button wire:click="submitForApproval({{ $offer->id }})" class="rounded bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-800 hover:bg-amber-200">
                                        Submit
                                    </button>
                                @endif
                                @if ($offer->approval_status === 'pending_approval')
                                    <button wire:click="approveOffer({{ $offer->id }})" class="rounded bg-emerald-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-emerald-500">
                                        Approve
                                    </button>
                                    <button wire:click="rejectOffer({{ $offer->id }})" class="rounded bg-rose-100 px-2.5 py-1 text-xs font-semibold text-rose-700 hover:bg-rose-200">
                                        Reject
                                    </button>
                                @endif
                                @if ($offer->approval_status === 'approved')
                                    <button wire:click="issueLink({{ $offer->id }})" class="rounded bg-indigo-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-indigo-500">
                                        Issue Link
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-sm text-zinc-500">No offer letters found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-zinc-100 dark:border-zinc-800">{{ $offers->links() }}</div>
    </div>
</div>