<x-layouts::app :title="__('Client Management')">
    @php
        $clientsData = $clients ?? collect();
        $totalClients = method_exists($clientsData, 'total') ? $clientsData->total() : $clientsData->count();
    @endphp

    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-2xs">
            <div class="flex items-center gap-3">
                <h1 class="text-sm font-semibold uppercase tracking-wider text-slate-800">
                    Client Management
                </h1>
                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium tabular-nums text-slate-700">
                    {{ number_format($totalClients) }}
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('clients.create') }}"
                   class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-blue-700"
                   wire:navigate>
                    + Create Client
                </a>

                <a href="{{ route('clients.index') }}"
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
                            <th class="px-4 py-3">Client Name</th>
                            <th class="px-4 py-3">Code / GST</th>
                            <th class="px-4 py-3">Contact</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white text-slate-700">
                        @forelse ($clientsData as $client)
                            <tr class="hover:bg-slate-50/80">
                                <td class="px-4 py-3 font-medium text-slate-900">
                                    {{ $client->name ?? $client->company_name ?? ('Client #' . $client->id) }}
                                </td>
                                <td class="px-4 py-3 tabular-nums text-slate-500">
                                    {{ $client->gst_number ?? $client->code ?? '—' }}
                                </td>
                                <td class="px-4 py-3">
                                    {{ $client->contact_person ?? $client->email ?? '—' }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700">
                                        {{ $client->status ?? 'Active' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('clients.show', $client) }}" class="text-blue-600 hover:underline" wire:navigate>View</a>
                                        <a href="{{ route('clients.edit', $client) }}" class="text-slate-600 hover:underline" wire:navigate>Edit</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-slate-500">
                                    No clients found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($clientsData, 'links'))
                <div class="border-t border-slate-100 px-4 py-3">
                    {{ $clientsData->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts::app>