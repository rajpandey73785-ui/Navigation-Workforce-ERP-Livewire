<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CompanySignatureController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeAccessController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeSalaryStructureController;
use App\Http\Controllers\OfferLetterController;
use App\Http\Controllers\OfferLetterExportController;
use App\Http\Controllers\PayoutController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\SalaryTemplateController;
use App\Livewire\Billing\BillingConsole;
use App\Livewire\Clients\ContractManager;
use App\Livewire\Offers\OfferApprovalQueue;
use App\Livewire\Onboarding\ChecklistBoard;
use App\Models\ClientInvoice;
use App\Models\Company;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Guest Authentication
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Authenticated Application
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'active'])->group(function () {

    Route::get('/', DashboardController::class)
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Clients
    |--------------------------------------------------------------------------
    */

    Route::resource('clients', ClientController::class)
        ->middleware([
            'index' => 'permission:clients,view',
            'show' => 'permission:clients,view',
            'create' => 'permission:clients,add',
            'store' => 'permission:clients,add',
            'edit' => 'permission:clients,edit',
            'update' => 'permission:clients,edit',
            'destroy' => 'permission:clients,delete',
        ]);

    /*
    |--------------------------------------------------------------------------
    | Employees
    |--------------------------------------------------------------------------
    */

    Route::resource('employees', EmployeeController::class)
        ->middleware([
            'index' => 'permission:employees,view',
            'show' => 'permission:employees,view',
            'create' => 'permission:employees,add',
            'store' => 'permission:employees,add',
            'edit' => 'permission:employees,edit',
            'update' => 'permission:employees,edit',
            'destroy' => 'permission:employees,delete',
        ]);

    Route::get(
        '/employees/{employee}/salary-history',
        [EmployeeSalaryStructureController::class, 'history']
    )->middleware('permission:salary,view')
        ->name('employees.salary-history');

    /*
    |--------------------------------------------------------------------------
    | Attendance
    |--------------------------------------------------------------------------
    */

    Route::get('/attendances', [AttendanceController::class, 'index'])
        ->middleware('permission:attendance,view')
        ->name('attendances.index');

    Route::post('/attendances', [AttendanceController::class, 'store'])
        ->middleware('permission:attendance,add')
        ->name('attendances.store');

    Route::get('/attendances/summary', [AttendanceController::class, 'summary'])
        ->middleware('permission:attendance,view')
        ->name('attendances.summary');

    Route::delete('/attendances/{attendance}', [AttendanceController::class, 'destroy'])
        ->middleware('permission:attendance,delete')
        ->name('attendances.destroy');

    /*
    |--------------------------------------------------------------------------
    | Employee Salary Structures
    |--------------------------------------------------------------------------
    */

    Route::get('/salary-structures', [EmployeeSalaryStructureController::class, 'index'])
        ->middleware('permission:salary,view')
        ->name('salary-structures.index');

    Route::post('/salary-structures', [EmployeeSalaryStructureController::class, 'store'])
        ->middleware('permission:salary,add')
        ->name('salary-structures.store');

    /*
    |--------------------------------------------------------------------------
    | Salary Templates
    |--------------------------------------------------------------------------
    */

    Route::get('/salary-templates', [SalaryTemplateController::class, 'index'])
        ->middleware('permission:salary,view')
        ->name('salary-templates.index');

    Route::post('/salary-templates', [SalaryTemplateController::class, 'store'])
        ->middleware('permission:salary,add')
        ->name('salary-templates.store');

    Route::delete('/salary-templates/{salaryTemplate}', [SalaryTemplateController::class, 'destroy'])
        ->middleware('permission:salary,delete')
        ->name('salary-templates.destroy');

    /*
    |--------------------------------------------------------------------------
    | Payroll
    |--------------------------------------------------------------------------
    */

    Route::get('/payrolls', [PayrollController::class, 'index'])
        ->middleware('permission:payroll,view')
        ->name('payrolls.index');

    Route::post('/payrolls', [PayrollController::class, 'store'])
        ->middleware('permission:payroll,add')
        ->name('payrolls.store');

    Route::get('/payrolls/{payroll}/edit', [PayrollController::class, 'edit'])
        ->middleware('permission:payroll,edit')
        ->name('payrolls.edit');

    Route::put('/payrolls/{payroll}', [PayrollController::class, 'update'])
        ->middleware('permission:payroll,edit')
        ->name('payrolls.update');

    Route::delete('/payrolls/{payroll}', [PayrollController::class, 'destroy'])
        ->middleware('permission:payroll,delete')
        ->name('payrolls.destroy');

    Route::post('/payrolls/{payroll}/approve', [PayrollController::class, 'approve'])
        ->middleware('permission:payroll,approve')
        ->name('payrolls.approve');

    /*
    |--------------------------------------------------------------------------
    | Payouts
    |--------------------------------------------------------------------------
    */

    Route::resource('payouts', PayoutController::class)
        ->middleware([
            'index' => 'permission:payroll,view',
            'show' => 'permission:payroll,view',
            'create' => 'permission:payroll,add',
            'store' => 'permission:payroll,add',
            'edit' => 'permission:payroll,edit',
            'update' => 'permission:payroll,edit',
            'destroy' => 'permission:payroll,delete',
        ]);

    /*
    |--------------------------------------------------------------------------
    | Offer Letters
    |--------------------------------------------------------------------------
    */

    Route::get('/offer-letters', [OfferLetterController::class, 'index'])
        ->middleware('permission:offer_letters,view')
        ->name('offer-letters.index');
    Route::get('/offer-letters/create', [OfferLetterController::class, 'create'])
        ->middleware('permission:offer_letters,add')
        ->name('offer-letters.create');

    Route::post('/offer-letters', [OfferLetterController::class, 'store'])
        ->middleware('permission:offer_letters,add')
        ->name('offer-letters.store');

    Route::get(
        '/offer-letters/employee/{employee}/salary-structures',
        [OfferLetterController::class, 'salaryStructures']
    )->middleware('permission:offer_letters,view')
        ->name('offer-letters.salary-structures');

    Route::get('/offer-letters/export/bulk', [OfferLetterExportController::class, 'bulk'])
        ->middleware('permission:offer_letters,view')
        ->name('offer-letters.export.bulk');

    Route::get(
        '/offer-letters/{offerLetter}/export',
        [OfferLetterExportController::class, 'individual']
    )->middleware('permission:offer_letters,view')
        ->name('offer-letters.export.individual');

    Route::get('/offer-letters/{offerLetter}', [OfferLetterController::class, 'show'])
        ->middleware('permission:offer_letters,view')
        ->name('offer-letters.show');

    Route::patch(
        '/offer-letters/{offerLetter}/status',
        [OfferLetterController::class, 'updateStatus']
    )->middleware('permission:offer_letters,edit')
        ->name('offer-letters.status');

    Route::get(
        '/offer-letters/{offerLetter}/reference',
        [OfferLetterController::class, 'reference']
    )->middleware('permission:offer_letters,view')
        ->name('offer-letters.reference');

    Route::get(
        '/offer-letters/{offerLetter}/download',
        [OfferLetterController::class, 'download']
    )->middleware('permission:offer_letters,view')
        ->name('offer-letters.download');

    /*
    |--------------------------------------------------------------------------
    | Company Signature
    |--------------------------------------------------------------------------
    */

    Route::get('/company-signature', [CompanySignatureController::class, 'edit'])
        ->middleware('owner')
        ->name('company-signature.edit');

    Route::post('/company-signature', [CompanySignatureController::class, 'update'])
        ->middleware('owner')
        ->name('company-signature.update');

    Route::get('/company-signature/preview', function () {
        $company = Company::findOrFail(Auth::user()->company_id);

        $path = $company->signatory_signature_path;

        abort_unless($path, 404);

        $disk = Storage::disk('local');
        abort_unless($disk->exists($path), 404);

        return response()->file($disk->path($path));
    })->middleware('owner')->name('company-signature.preview');

    /*
    |--------------------------------------------------------------------------
    | Employee Access Management
    |--------------------------------------------------------------------------
    */

    Route::middleware('owner')->group(function () {
        Route::get('/employee-access', [EmployeeAccessController::class, 'index'])
            ->name('employee-access.index');

        Route::post(
            '/employee-access/{employee}/account',
            [EmployeeAccessController::class, 'createAccount']
        )->name('employee-access.create-account');

        Route::put(
            '/employee-access/{user}/status',
            [EmployeeAccessController::class, 'updateStatus']
        )->name('employee-access.update-status');

        Route::put(
            '/employee-access/{user}/permissions',
            [EmployeeAccessController::class, 'syncPermissions']
        )->name('employee-access.permissions');
    });
});

/*
|--------------------------------------------------------------------------
| Livewire Profile / Appearance / Security Settings
|--------------------------------------------------------------------------
*/

require __DIR__.'/settings.php';

Route::middleware(['auth', 'verified'])->group(function (): void {
    Route::get('/invoices/{invoice}/print', function (ClientInvoice $invoice) {
        $companyId = auth()->user()?->companyId();

        abort_unless($companyId !== null && (int) $invoice->company_id === (int) $companyId, 403);

        $invoice->loadMissing(['contract', 'company']);

        return view('billing.invoice-print', [
            'invoice' => $invoice,
        ]);
    })->name('invoices.print');
});

Route::middleware(['auth', 'verified'])->group(function (): void {
    Route::get('/contracts', ContractManager::class)->name('contracts.index');
    Route::get('/onboarding-checklists', ChecklistBoard::class)->name('onboarding.checklists');
    Route::get('/offer-approvals', OfferApprovalQueue::class)->name('offers.approvals');
    Route::get('/billing', BillingConsole::class)->name('billing.console');
});
