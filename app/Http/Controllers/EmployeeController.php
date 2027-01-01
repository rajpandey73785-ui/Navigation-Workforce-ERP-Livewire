<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Employee;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with('client');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('employee_id', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%");
            });
        }

        $employees = $query->latest()->get();
        $clients = Client::all();

        return view('employees.index', compact('employees', 'clients'));
    }

    public function create(): View
    {
        $companyId = auth()->user()?->companyId();
        abort_if(! $companyId, 403, 'Your account is not linked to a company.');

        $clients = Client::where('company_id', $companyId)
            ->orderBy('company_name')
            ->get();

        return view('employees.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $companyId = auth()->user()?->companyId();
        abort_if(! $companyId, 403, 'Your account is not linked to a company.');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'joining_date' => 'nullable|date',
            'designation' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'salary' => 'nullable|numeric|min:0',
            'client_id' => 'nullable|exists:clients,id',
            'site_name' => 'nullable|string|max:255',
            'status' => 'required|in:Active,Inactive',
        ]);

        $validated['company_id'] = $companyId;
        $validated['employee_id'] = 'TEMP-'.Str::uuid();

        $employee = Employee::create($validated);

        $employee->update([
            'employee_id' => 'EMP'.str_pad($employee->id, 5, '0', STR_PAD_LEFT),
        ]);

        return redirect()->route('employees.index')
            ->with('success', 'Employee added successfully!');
    }

    public function edit(Employee $employee)
    {
        $clients = Client::all();

        return view('employees.edit', compact('employee', 'clients'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'joining_date' => 'nullable|date',
            'designation' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'salary' => 'nullable|numeric|min:0',
            'client_id' => 'nullable|exists:clients,id',
            'site_name' => 'nullable|string|max:255',
            'status' => 'required|in:Active,Inactive',
        ]);

        $employee->update($validated);

        return redirect()->route('employees.index')
            ->with('success', 'Employee updated successfully!');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully!');
    }
}
