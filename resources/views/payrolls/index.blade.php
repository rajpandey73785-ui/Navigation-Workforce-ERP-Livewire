<x-layouts::app :title="__('Payroll')">
    @php
        $payrollsData = $payrolls ?? collect();
        $totalPayrolls = method_exists($payrollsData, 'total') ? $payrollsData->total() : $payrollsData->count();
    @endphp

    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-2xs">
            <div class="flex items-center gap-3">
                <h1 class="text-sm font-semibold uppercase tracking-wider text-slate-800">
                    Payroll
                </h1>
                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium tabular-nums text-slate-700">
                    {{ number_format($totalPayrolls) }}
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('payrolls.index') }}"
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
                            <th class="px-4 py-3">Period</th>
                            <th class="px-4 py-3">Net Pay</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white text-slate-700">
                        @forelse ($payrollsData as $payroll)
                            <tr class="hover:bg-slate-50/80">
                                <td class="px-4 py-3 font-medium text-slate-900">
                                    {{ $payroll->employee->name ?? ('Employee #' . ($payroll->employee_id ?? $payroll->id)) }}
                                </td>
                                <td class="px-4 py-3 tabular-nums text-slate-500">
                                    {{ $payroll->period ?? $payroll->month ?? '—' }}
                                </td>
                                <td class="px-4 py-3 tabular-nums font-medium text-slate-900">
                                    {{ isset($payroll->net_salary) ? number_format((float) $payroll->net_salary, 2) : '—' }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-medium text-amber-800">
                                        {{ $payroll->status ?? 'Draft' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('payrolls.edit', $payroll) }}" class="text-slate-600 hover:underline" wire:navigate>Edit</a>
                                        @if (Route::has('payrolls.approve'))
                                            <form method="POST" action="{{ route('payrolls.approve', $payroll) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="text-emerald-700 hover:underline">Approve</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-slate-500">
                                    No payroll records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($payrollsData, 'links'))
                <div class="border-t border-slate-100 px-4 py-3">
                    {{ $payrollsData->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts::app>