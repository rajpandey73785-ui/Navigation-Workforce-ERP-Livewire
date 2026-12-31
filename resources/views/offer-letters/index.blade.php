<x-layouts::app :title="__('Offer Letters')">
    @php
        $offersData = $offerLetters ?? $offers ?? collect();
        $totalOffers = method_exists($offersData, 'total') ? $offersData->total() : $offersData->count();
    @endphp

    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-2xs">
            <div class="flex items-center gap-3">
                <h1 class="text-sm font-semibold uppercase tracking-wider text-slate-800">
                    Offer Letters
                </h1>
                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium tabular-nums text-slate-700">
                    {{ number_format($totalOffers) }}
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if (Route::has('offer-letters.create'))
                    <a href="{{ route('offer-letters.create') }}"
                       class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-blue-700"
                       wire:navigate>
                        + Create Offer
                    </a>
                @endif

                @if (Route::has('offer-letters.export.bulk'))
                    <a href="{{ route('offer-letters.export.bulk') }}"
                       class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-100">
                        Export Bulk
                    </a>
                @endif

                <a href="{{ route('offer-letters.index') }}"
                   class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-xs font-medium text-slate-700 hover:bg-slate-100"
                   title="Refresh"
                   wire:navigate>
                    ?
                </a>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-2xs">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="bg-slate-50 font-semibold uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="px-4 py-3">Candidate / Employee</th>
                            <th class="px-4 py-3">Reference</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white text-slate-700">
                        @forelse ($offersData as $offer)
                            <tr class="hover:bg-slate-50/80">
                                <td class="px-4 py-3 font-medium text-slate-900">
                                    {{ $offer->employee->name ?? $offer->candidate_name ?? ('Offer #' . $offer->id) }}
                                </td>
                                <td class="px-4 py-3 tabular-nums text-slate-500">
                                    {{ $offer->reference_number ?? $offer->reference ?? '—' }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-medium text-slate-700">
                                        {{ $offer->status ?? 'Draft' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        @if (Route::has('offer-letters.show'))
                                            <a href="{{ route('offer-letters.show', $offer) }}" class="text-blue-600 hover:underline" wire:navigate>View</a>
                                        @endif
                                        @if (Route::has('offer-letters.download'))
                                            <a href="{{ route('offer-letters.download', $offer) }}" class="text-slate-600 hover:underline">Download</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-10 text-center text-slate-500">
                                    No offer letters found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($offersData, 'links'))
                <div class="border-t border-slate-100 px-4 py-3">
                    {{ $offersData->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts::app>