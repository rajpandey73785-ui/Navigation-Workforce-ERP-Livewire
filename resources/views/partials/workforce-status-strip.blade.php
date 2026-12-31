@php
    $cards = $cards ?? [
        ['label' => 'Yet to Join', 'count' => 0, 'badge' => 'YJ', 'tone' => 'bg-sky-100 text-sky-700', 'status' => 'yet_to_join'],
        ['label' => 'Active Employees', 'count' => $totalEmployees ?? 0, 'badge' => 'AE', 'tone' => 'bg-rose-100 text-rose-700', 'status' => 'active'],
        ['label' => 'Off-Boarded', 'count' => 0, 'badge' => 'OB', 'tone' => 'bg-emerald-100 text-emerald-700', 'status' => 'offboarded'],
        ['label' => 'Short Expiry', 'count' => 0, 'badge' => 'SE', 'tone' => 'bg-amber-100 text-amber-700', 'status' => 'expiring'],
        ['label' => 'F&F Pending', 'count' => 0, 'badge' => 'FF', 'tone' => 'bg-yellow-100 text-yellow-800', 'status' => 'fnf_pending'],
    ];
@endphp

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
    @foreach ($cards as $card)
        @php
            $href = Route::has('employees.index')
                ? route('employees.index', array_filter(['status' => $card['status'] ?? null]))
                : '#';
        @endphp
        <a href="{{ $href }}"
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