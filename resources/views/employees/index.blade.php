<x-layouts::app :title="__('Employees List')">
    @php
        $statusFilter = request('status');
        $employeesData = $employees ?? collect();
        $totalEmployees = method_exists($employeesData, 'total') ? $employeesData->total() : $employeesData->count();
    @endphp

    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-2xs">
            <div class="flex items-center gap-3">
                <h1 class="text-sm font-semibold uppercase tracking-wider text-slate-800">
                    Employees List
                </h1>
                @if ($statusFilter)
                    <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-700">
                        {{ str_replace('_', ' ', $statusFilter) }}
                    </span>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('employees.create') }}"
                   class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-blue-700"
                   wire:navigate>
                    + Create Employees
                </a>

                <a href="{{ route('employees.index') }}"
                   class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-xs font-medium text-slate-700 hover:bg-slate-100"
                   title="Refresh"
                   wire:navigate>
                    ?
                </a>

                <div x-data="{ open: false }" class="relative">
                    <button type="button"
                            @click="open = !open"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-100">
                        <span>Import</span>
                        <span>?</span>
                    </button>

                    <div x-show="open"
                         @click.outside="open = false"
                         x-cloak
                         class="absolute right-0 z-30 mt-1.5 w-60 rounded-lg border border-slate-200 bg-white py-1 shadow-lg">
                        <a href="{{ route('employees.create') }}"
                           class="block px-3.5 py-2 text-xs text-slate-700 hover:bg-slate-50"
                           wire:navigate>
                            Employees Details Import
                        </a>
                        <a href="{{ Route::has('attendances.index') ? route('attendances.index') : route('employees.index') }}"
                           class="block px-3.5 py-2 text-xs text-slate-700 hover:bg-slate-50"
                           wire:navigate>
                            Employees Leave Detail Import
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @include('partials.workforce-status-strip')

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-2xs">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="bg-slate-50 font-semibold uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="px-4 py-3">Employee</th>
                            <th class="px-4 py-3">Code</th>
                            <th class="px-4 py-3">Client / Role</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white text-slate-700">
                        @forelse ($employeesData as $employee)
                            <tr class="hover:bg-slate-50/80">
                                <td class="px-4 py-3 font-medium text-slate-900">
                                    {{ $employee->name ?? $employee->full_name ?? ('Employee #' . $employee->id) }}
                                </td>
                                <td class="px-4 py-3 tabular-nums text-slate-500">
                                    {{ $employee->employee_code ?? $employee->code ?? '—' }}
                                </td>
                                <td class="px-4 py-3">
                                    {{ $employee->designation ?? $employee->role ?? '—' }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700">
                                        {{ $employee->status ?? 'Active' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('employees.show', $employee) }}" class="text-blue-600 hover:underline" wire:navigate>View</a>
                                        <a href="{{ route('employees.edit', $employee) }}" class="text-slate-600 hover:underline" wire:navigate>Edit</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-slate-500">
                                    No employees found for this filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($employeesData, 'links'))
                <div class="border-t border-slate-100 px-4 py-3">
                    {{ $employeesData->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts::app>