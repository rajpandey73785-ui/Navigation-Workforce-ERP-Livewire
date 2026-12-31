<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmployeeSalaryStructure extends Model
{
    protected $fillable = [
        'employee_id',
        'salary_template_id',
        'effective_from',
        'effective_to',
        'basic_salary',
        'hra',
        'special_allowance',
        'conveyance',
        'other_allowance',
        'bonus',
        'employee_pf',
        'employee_esi',
        'other_deduction',
        'employer_pf',
        'employer_esi',
        'gross_salary',
        'net_salary',
        'monthly_ctc',
        'annual_ctc',
        'revision_remarks',
        'created_by',
    ];

    protected $casts = [
        'effective_from' => 'date',
        'effective_to' => 'date',
        'basic_salary' => 'decimal:2',
        'gross_salary' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'monthly_ctc' => 'decimal:2',
        'annual_ctc' => 'decimal:2',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function salaryTemplate(): BelongsTo
    {
        return $this->belongsTo(SalaryTemplate::class);
    }

    public function offerLetters(): HasMany
    {
        return $this->hasMany(OfferLetter::class, 'salary_structure_id');
    }
}
