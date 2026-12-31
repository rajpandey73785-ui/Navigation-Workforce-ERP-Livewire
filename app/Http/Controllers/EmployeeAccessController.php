<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\PermissionAudit;
use App\Models\User;
use App\Models\UserPermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EmployeeAccessController extends Controller
{
    private array $modules = [
        'clients' => ['view', 'add', 'edit', 'delete'],
        'employees' => ['view', 'add', 'edit', 'delete'],
        'attendance' => ['view', 'add', 'delete'],
        'salary' => ['view', 'add', 'edit', 'delete'],
        'payroll' => ['view', 'add', 'edit', 'delete', 'approve'],
        'offer_letters' => ['view', 'add', 'edit', 'delete'],
    ];

    public function index()
    {
        $employees = Employee::with('user.permissions')
            ->orderBy('name')
            ->paginate(20);

        return view('employee-access.index', [
            'employees' => $employees,
            'modules' => $this->modules,
        ]);
    }

    public function createAccount(Employee $employee)
    {
        if ($employee->user_id || $employee->user()->exists()) {
            return back()->with('error', 'This employee already has a login account.');
        }

        if (! $employee->email) {
            return back()->with('error', 'Employee email is required before creating an account.');
        }

        if (User::where('email', $employee->email)->exists()) {
            return back()->with('error', 'This email is already linked to another account.');
        }

        DB::transaction(function () use ($employee) {
            $user = User::create([
                'name' => $employee->name,
                'email' => $employee->email,
                'password' => Hash::make(Str::random(64)),
            ]);

            $user->forceFill([
                'role' => 'employee',
                'is_active' => true,
                'email_verified_at' => null,
            ])->save();

            $employee->user_id = $user->id;
            $employee->save();

            PermissionAudit::create([
                'actor_user_id' => auth()->id(),
                'target_user_id' => $user->id,
                'employee_id' => $employee->id,
                'action' => 'account_created',
                'metadata' => [
                    'email' => $user->email,
                    'role' => 'employee',
                ],
            ]);
        });

        return back()->with(
            'success',
            'Employee login account created. Email verification and password setup are still pending.'
        );
    }

    public function updateStatus(Request $request, User $user)
    {
        abort_if($user->isOwner(), 403, 'Owner accounts cannot be changed here.');

        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $oldStatus = (bool) $user->is_active;
        $newStatus = (bool) $validated['is_active'];

        DB::transaction(function () use ($user, $oldStatus, $newStatus) {
            $user->is_active = $newStatus;
            $user->save();

            PermissionAudit::create([
                'actor_user_id' => auth()->id(),
                'target_user_id' => $user->id,
                'action' => $newStatus ? 'account_activated' : 'account_deactivated',
                'metadata' => [
                    'previous_status' => $oldStatus,
                    'new_status' => $newStatus,
                ],
            ]);
        });

        return back()->with('success', 'Employee account status updated.');
    }

    public function syncPermissions(Request $request, User $user)
    {
        abort_if($user->isOwner(), 403, 'Owner permissions cannot be changed here.');

        $allowedPermissions = [];

        foreach ($this->modules as $module => $permissions) {
            foreach ($permissions as $permission) {
                $allowedPermissions[] = $module.'.'.$permission;
            }
        }

        $validated = $request->validate([
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => [
                'string',
                Rule::in($allowedPermissions),
            ],
        ]);

        $newPermissions = $validated['permissions'] ?? [];

        $oldPermissions = $user->permissions()
            ->get()
            ->map(fn ($item) => $item->module.'.'.$item->permission)
            ->sort()
            ->values()
            ->all();

        DB::transaction(function () use (
            $user,
            $newPermissions,
            $oldPermissions
        ) {
            $user->permissions()->delete();

            foreach (array_unique($newPermissions) as $item) {
                [$module, $permission] = explode('.', $item, 2);

                UserPermission::create([
                    'user_id' => $user->id,
                    'module' => $module,
                    'permission' => $permission,
                    'granted_by' => auth()->id(),
                ]);
            }

            PermissionAudit::create([
                'actor_user_id' => auth()->id(),
                'target_user_id' => $user->id,
                'action' => 'permissions_updated',
                'metadata' => [
                    'previous_permissions' => $oldPermissions,
                    'new_permissions' => array_values(array_unique($newPermissions)),
                ],
            ]);
        });

        return back()->with('success', 'Employee permissions updated successfully.');
    }
}
