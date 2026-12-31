<x-layouts::app :title="__('Attendance')">
    @php
        $attendancesData = $attendances ?? collect();
        $totalRecords = method_exists($attendancesData, 'total') ? $attendancesData->total() : $attendancesData->count();
    @endphp

    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-2xs">
            <div class="flex items-center gap-3">
                <h1 class="text-sm font-semibold uppercase tracking-wider text-slate-800">
                    Attendance
                </h1>
                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium tabular-nums text-slate-700">
                    {{ number_format($totalRecords) }}
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if (Route::has('attendances.summary'))
                    <a href="{{ route('attendances.summary') }}"
                       class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-blue-700"
                       wire:navigate>
                        Summary
                    </a>
                @endif

                <a href="{{ route('attendances.index') }}"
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
                            <th class="px-4 py-3">Employee</th>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Remarks</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white text-slate-700">
                        @forelse ($attendancesData as $record)
                            <tr class="hover:bg-slate-50/80">
                                <td class="px-4 py-3 font-medium text-slate-900">
                                    {{ $record->employee->name ?? ('Employee #' . ($record->employee_id ?? $record->id)) }}
                                </td>
                                <td class="px-4 py-3 tabular-nums text-slate-500">
                                    {{ $record->date ?? $record->attendance_date ?? '—' }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full bg-blue-50 px-2.5 py-0.5 text-[11px] font-medium text-blue-700">
                                        {{ $record->status ?? 'Present' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-slate-500">
                                    {{ $record->remarks ?? $record->notes ?? '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-10 text-center text-slate-500">
                                    No attendance records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($attendancesData, 'links'))
                <div class="border-t border-slate-100 px-4 py-3">
                    {{ $attendancesData->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts::app>