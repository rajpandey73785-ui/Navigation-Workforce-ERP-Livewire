<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalaryTemplate extends Model
{
    protected $fillable = [
        'template_name',
        'designation',
        'basic_salary',
        'hra',
        'special_allowance',
        'conveyance',
        'other_allowance',
        'bonus',
        'employee_pf',
        'employee_esi',
        'employer_pf',
        'employer_esi',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'basic_salary' => 'decimal:2',
        'hra' => 'decimal:2',
    ];

    public function employeeSalaryStructures(): HasMany
    {
        return $this->hasMany(EmployeeSalaryStructure::class);
    }
}
