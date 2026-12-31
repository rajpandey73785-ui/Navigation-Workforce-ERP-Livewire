<x-layouts::app :title="__('Dashboard')">
    @php
        $totalEmployees = $totalEmployees ?? 0;
        $activeClients = $activeClients ?? 0;
        $todayAttendance = $todayAttendance ?? 0;
        $pendingPayroll = $pendingPayroll ?? 0;
        $payrollStatus = $payrollStatus ?? 'Not started';

        $workforceCards = $statusCards ?? [
            [
                'label' => 'Yet to Join',
                'count' => 0,
                'badge' => 'YJ',
                'tone' => 'bg-sky-100 text-sky-700',
                'href' => Route::has('employees.index') ? route('employees.index', ['status' => 'yet_to_join']) : '#',
            ],
            [
                'label' => 'Active Employees',
                'count' => $totalEmployees,
                'badge' => 'AE',
                'tone' => 'bg-rose-100 text-rose-700',
                'href' => Route::has('employees.index') ? route('employees.index') : '#',
            ],
            [
                'label' => 'Off-Boarded',
                'count' => 0,
                'badge' => 'OB',
                'tone' => 'bg-emerald-100 text-emerald-700',
                'href' => Route::has('employees.index') ? route('employees.index', ['status' => 'offboarded']) : '#',
            ],
            [
                'label' => 'Short Expiry',
                'count' => 0,
                'badge' => 'SE',
                'tone' => 'bg-amber-100 text-amber-700',
                'href' => Route::has('employees.index') ? route('employees.index', ['status' => 'expiring']) : '#',
            ],
            [
                'label' => 'F&F Pending',
                'count' => 0,
                'badge' => 'FF',
                'tone' => 'bg-yellow-100 text-yellow-800',
                'href' => Route::has('payrolls.index') ? route('payrolls.index') : '#',
            ],
        ];

        $offerCards = $offerCards ?? [
            ['label' => 'Offer Not Generated', 'count' => 0, 'badge' => 'NG', 'tone' => 'bg-amber-100 text-amber-700'],
            ['label' => 'Offer Not Released', 'count' => 0, 'badge' => 'NR', 'tone' => 'bg-rose-100 text-rose-700'],
            ['label' => 'Offer Rejected', 'count' => 0, 'badge' => 'RJ', 'tone' => 'bg-orange-100 text-orange-700'],
            ['label' => "Today's Joining", 'count' => $todayAttendance, 'badge' => 'TJ', 'tone' => 'bg-violet-100 text-violet-700'],
            ['label' => 'Joining Overdue', 'count' => 0, 'badge' => 'OD', 'tone' => 'bg-red-100 text-red-700'],
            ['label' => 'Offer Released', 'count' => 0, 'badge' => 'OR', 'tone' => 'bg-yellow-100 text-yellow-800'],
            ['label' => 'Offer Accepted', 'count' => 0, 'badge' => 'OA', 'tone' => 'bg-blue-100 text-blue-700'],
            ['label' => 'Onboarding Pending', 'count' => 0, 'badge' => 'OP', 'tone' => 'bg-emerald-100 text-emerald-700'],
        ];
    @endphp

    <div class="space-y-6">
        {{-- Top Toolbar --}}
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-2xs">
            <div class="flex items-center gap-3">
                <h1 class="text-sm font-semibold uppercase tracking-wider text-slate-800">
                    Workforce Control Center
                </h1>
                <span class="hidden text-xs text-slate-400 sm:inline">·</span>
                <span class="hidden text-xs text-slate-500 sm:inline">
                    {{ now()->format('D, d M Y') }}
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if (Route::has('employees.create'))
                    <a href="{{ route('employees.create') }}"
                       class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-blue-700">
                        + Create Employee
                    </a>
                @endif

                <a href="{{ url('/dashboard') }}"
                   class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-xs font-medium text-slate-700 hover:bg-slate-100"
                   title="Refresh">
                    ↻
                </a>

                <div x-data="{ open: false }" class="relative">
                    <button type="button"
                            @click="open = !open"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-100">
                        <span>Import</span>
                        <span>▾</span>
                    </button>

                    <div x-show="open"
                         @click.outside="open = false"
                         x-cloak
                         class="absolute right-0 z-30 mt-1.5 w-60 rounded-lg border border-slate-200 bg-white py-1 shadow-lg">
                        <a href="{{ Route::has('employees.index') ? route('employees.index') : '#' }}"
                           class="block px-3.5 py-2 text-xs text-slate-700 hover:bg-slate-50">
                            Employees Details Import
                        </a>
                        <a href="{{ Route::has('attendances.index') ? route('attendances.index') : '#' }}"
                           class="block px-3.5 py-2 text-xs text-slate-700 hover:bg-slate-50">
                            Employees Leave Detail Import
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- 5-Card Workforce Status Strip --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($workforceCards as $card)
                <a href="{{ $card['href'] ?? '#' }}"
                   class="group rounded-xl border border-slate-200 bg-white p-5 text-center shadow-2xs transition hover:border-blue-300 hover:shadow-sm">
                    <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-full text-xs font-bold {{ $card['tone'] }}">
                        {{ $card['badge'] }}
                    </div>
                    <p class="mt-3 text-xs font-medium text-slate-600 group-hover:text-slate-900">
                        {{ $card['label'] }}
                    </p>
                    <div class="my-3 border-t border-slate-100"></div>
                    <p class="text-xl font-semibold tabular-nums text-slate-900">
                        {{ number_format((int) ($card['count'] ?? 0)) }}
                    </p>
                </a>
            @endforeach
        </div>

        {{-- Offer Dashboard Section --}}
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-semibold text-slate-800">Offer Dashboard</h2>
                <span class="text-xs text-slate-500">
                    Active Clients: <strong class="tabular-nums text-slate-700">{{ number_format($activeClients) }}</strong>
                    · Payroll: <strong class="text-slate-700">{{ $payrollStatus }}</strong> ({{ number_format($pendingPayroll) }})
                </span>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-6">
                @foreach ($offerCards as $offer)
                    <div class="rounded-xl border border-slate-200 bg-white p-4 text-center shadow-2xs">
                        <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-full text-[11px] font-bold {{ $offer['tone'] }}">
                            {{ $offer['badge'] }}
                        </div>
                        <p class="mt-2.5 text-xs font-medium leading-snug text-slate-600">
                            {{ $offer['label'] }}
                        </p>
                        <div class="my-2.5 border-t border-slate-100"></div>
                        <p class="text-lg font-semibold tabular-nums text-slate-900">
                            {{ number_format((int) ($offer['count'] ?? 0)) }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layouts::app>