<div class="p-6 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">Onboarding Checklist Board</h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400">Verify mandatory KYC/compliance documents and convert accepted candidates into employees.</p>
        </div>
        <a href="{{ route('offers.approvals') }}" class="inline-flex items-center rounded-lg border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-700 dark:text-zinc-200">
            Offer Approvals
        </a>
    </div>

    @if (session()->has('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    @error('convert')
        <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $message }}</div>
    @enderror

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-xs font-semibold uppercase text-zinc-500">Checklist Items</p>
            <p class="mt-2 text-2xl font-bold text-zinc-900 dark:text-white">{{ $stats['total'] }}</p>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-xs font-semibold uppercase text-zinc-500">Pending</p>
            <p class="mt-2 text-2xl font-bold text-amber-600">{{ $stats['pending'] }}</p>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-xs font-semibold uppercase text-zinc-500">Verified</p>
            <p class="mt-2 text-2xl font-bold text-emerald-600">{{ $stats['verified'] }}</p>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-xs font-semibold uppercase text-zinc-500">Rejected</p>
            <p class="mt-2 text-2xl font-bold text-rose-600">{{ $stats['rejected'] }}</p>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row gap-3">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search candidate or item..." class="w-full sm:max-w-sm rounded-lg border border-zinc-300 bg-white px-3.5 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900" />
        <select wire:model.live="statusFilter" class="rounded-lg border border-zinc-300 bg-white px-3.5 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">
            <option value="">All Item Statuses</option>
            <option value="pending">Pending</option>
            <option value="submitted">Submitted</option>
            <option value="verified">Verified</option>
            <option value="rejected">Rejected</option>
        </select>
    </div>

    <div class="space-y-4">
        @forelse ($candidates as $candidate)
            @php
                $items = $candidate->onboardingChecklists;
                $ready = $items->where('is_required', true)->where('status', '!=', 'verified')->isEmpty();
                $verifiedCount = $items->where('status', 'verified')->count();
                $pct = $items->count() > 0 ? round(($verifiedCount / $items->count()) * 100) : 0;
            @endphp

            <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-4">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-base font-bold text-zinc-900 dark:text-white">{{ $candidate->name ?? 'Candidate #' . $candidate->id }}</h2>
                            @if (($candidate->status ?? '') === 'converted')
                                <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">Converted</span>
                            @endif
                        </div>
                        <p class="text-xs text-zinc-500 mt-0.5">{{ $verifiedCount }} / {{ $items->count() }} verified ({{ $pct }}%)</p>
                    </div>

                    <button
                        wire:click="convertToEmployee({{ $candidate->id }})"
                        @disabled(!$ready || ($candidate->status ?? '') === 'converted')
                        class="rounded-lg px-4 py-2 text-xs font-semibold text-white transition {{ ($ready && ($candidate->status ?? '') !== 'converted') ? 'bg-indigo-600 hover:bg-indigo-500' : 'bg-zinc-400 cursor-not-allowed' }}">
                        {{ ($candidate->status ?? '') === 'converted' ? 'Employee Created' : 'Convert to Employee' }}
                    </button>
                </div>

                <div class="h-2 w-full rounded-full bg-zinc-200 dark:bg-zinc-800 overflow-hidden">
                    <div class="h-2 bg-emerald-500 rounded-full" style="width: {{ $pct }}%"></div>
                </div>

                <div class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @foreach ($items as $item)
                        <div class="py-3 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 text-sm">
                            <div>
                                <div class="font-medium text-zinc-900 dark:text-white">
                                    {{ $item->label }}
                                    @if ($item->is_required)
                                        <span class="ml-1 text-[11px] font-semibold text-rose-600">*Required</span>
                                    @endif
                                </div>
                                <div class="text-xs text-zinc-500">
                                    Status: <span class="font-semibold">{{ ucfirst($item->status) }}</span>
                                    @if ($item->remarks) • {{ $item->remarks }} @endif
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <input type="text" wire:model="remarks.{{ $item->id }}" placeholder="Remarks..." class="rounded-lg border border-zinc-300 px-2.5 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800" />
                                <button wire:click="verifyItem({{ $item->id }})" class="rounded bg-emerald-600 px-3 py-1 text-xs font-semibold text-white hover:bg-emerald-500">Verify</button>
                                <button wire:click="rejectItem({{ $item->id }})" class="rounded bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-700 hover:bg-rose-200">Reject</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="rounded-xl border border-zinc-200 bg-white p-10 text-center text-sm text-zinc-500 dark:border-zinc-800 dark:bg-zinc-900">
                No onboarding checklists yet. Accept an offer via <code>/offers/{token}</code> to auto-seed items.
            </div>
        @endforelse
    </div>

    <div>{{ $candidates->links() }}</div>
</div>