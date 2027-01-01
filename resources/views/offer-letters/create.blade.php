<x-layouts::app :title="'Create Offer Letter'">
    <div class="mx-auto max-w-4xl space-y-6 px-4 py-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-semibold text-slate-900">Create Offer Letter</h1>
                <p class="text-sm text-slate-500">
                    Navigation Staffing Solution Pvt. Ltd. — Issue a company-scoped offer letter with PF/ESIC structure.
                </p>
            </div>
            <a href="{{ route('offer-letters.index') }}"
               class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50"
               wire:navigate>
                Back to Offers
            </a>
        </div>

        <div class="rounded-lg border border-blue-100 bg-blue-50/70 px-4 py-3 text-xs text-slate-700">
            <span class="font-semibold text-slate-900">Sample Staffing Preset:</span>
            Client: <span class="font-medium">Blinkit / Quick-Commerce Hub (Akola)</span> &bull;
            Probation: <span class="font-medium">3 months</span> &bull;
            Notice: <span class="font-medium">30 days</span> &bull;
            Basic: <span class="font-medium">12000</span>, HRA: <span class="font-medium">4000</span>, PF/ESIC as applicable.
        </div>

        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <div class="mb-1 font-semibold">Please fix the following errors:</div>
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('offer-letters.store') }}"
              class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-700">Employee *</label>
                    <select name="employee_id" id="employee_id" required
                            class="w-full rounded-lg border-slate-300 text-sm">
                        <option value="">Select Employee</option>
                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}" @selected(old('employee_id') == $employee->id)>
                                {{ $employee->name }} ({{ $employee->employee_id ?? 'ID #' . $employee->id }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-700">Client (Deployment Site)</label>
                    <select name="client_id" class="w-full rounded-lg border-slate-300 text-sm">
                        <option value="">Select Client</option>
                        @foreach ($clients as $client)
                            <option value="{{ $client->id }}" @selected(old('client_id') == $client->id)>
                                {{ $client->company_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-700">Letter Date *</label>
                    <input type="date" name="letter_date"
                           value="{{ old('letter_date', now()->toDateString()) }}" required
                           class="w-full rounded-lg border-slate-300 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 border-t border-slate-100 pt-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-700">Probation Period (Months) *</label>
                    <input type="number" min="0" max="36" name="probation_months"
                           value="{{ old('probation_months', 3) }}" required
                           class="w-full rounded-lg border-slate-300 text-sm">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-700">Notice Period (Days) *</label>
                    <input type="number" min="0" max="365" name="notice_period_days"
                           value="{{ old('notice_period_days', 30) }}" required
                           class="w-full rounded-lg border-slate-300 text-sm">
                </div>
            </div>

            <div class="border-t border-slate-100 pt-4">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-slate-800">Salary Structure (Monthly INR)</h2>
                    <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700">
                        <input type="hidden" name="manual_salary" value="0">
                        <input type="checkbox" name="manual_salary" value="1"
                               @checked(old('manual_salary', '1') == '1')
                               class="rounded border-slate-300">
                        Enter manual salary breakdown
                    </label>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-700">Basic Salary</label>
                        <input type="number" step="0.01" min="0" name="basic_salary"
                               value="{{ old('basic_salary', 12000) }}"
                               class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-700">HRA</label>
                        <input type="number" step="0.01" min="0" name="hra"
                               value="{{ old('hra', 4000) }}"
                               class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-700">Special Allowance</label>
                        <input type="number" step="0.01" min="0" name="special_allowance"
                               value="{{ old('special_allowance', 2000) }}"
                               class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-700">Conveyance</label>
                        <input type="number" step="0.01" min="0" name="conveyance"
                               value="{{ old('conveyance', 1000) }}"
                               class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-700">Other Allowance</label>
                        <input type="number" step="0.01" min="0" name="other_allowance"
                               value="{{ old('other_allowance', 0) }}"
                               class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-700">Bonus / Incentive</label>
                        <input type="number" step="0.01" min="0" name="bonus"
                               value="{{ old('bonus', 0) }}"
                               class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-100 pt-4">
                <h2 class="mb-3 text-sm font-semibold text-slate-800">PF, ESI &amp; Deductions (Monthly INR)</h2>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-4">
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-700">Employee PF</label>
                        <input type="number" step="0.01" min="0" name="employee_pf"
                               value="{{ old('employee_pf', 1440) }}"
                               class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-700">Employee ESI</label>
                        <input type="number" step="0.01" min="0" name="employee_esi"
                               value="{{ old('employee_esi', 143) }}"
                               class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-700">Employer PF</label>
                        <input type="number" step="0.01" min="0" name="employer_pf"
                               value="{{ old('employer_pf', 1560) }}"
                               class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-700">Employer ESI</label>
                        <input type="number" step="0.01" min="0" name="employer_esi"
                               value="{{ old('employer_esi', 618) }}"
                               class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                </div>

                <div class="mt-4">
                    <label class="mb-1 block text-xs font-medium text-slate-700">Other Deduction</label>
                    <input type="number" step="0.01" min="0" name="other_deduction"
                           value="{{ old('other_deduction', 0) }}"
                           class="w-full max-w-xs rounded-lg border-slate-300 text-sm">
                </div>
            </div>

            <div class="border-t border-slate-100 pt-4">
                <label class="mb-1 block text-xs font-medium text-slate-700">Remarks / Deployment Notes</label>
                <textarea name="salary_revision_remarks" rows="3"
                          class="w-full rounded-lg border-slate-300 text-sm"
                          placeholder="e.g., Deployed at Akola dark store; subject to KYC & BGV verification.">{{ old('salary_revision_remarks', 'Deployed for client staffing operations subject to KYC and background verification.') }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-4">
                <a href="{{ route('offer-letters.index') }}"
                   class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Cancel
                </a>
                <button type="submit"
                        class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    Generate Offer Letter
                </button>
            </div>
        </form>
    </div>
</x-layouts::app>
