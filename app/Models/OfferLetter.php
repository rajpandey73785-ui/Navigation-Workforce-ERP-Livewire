<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int|null $company_id
 * @property int|null $candidate_id
 */
class OfferLetter extends Model
{
    protected $fillable = [
        'employee_id',
        'client_id',
        'salary_structure_id',
        'letter_number',
        'letter_date',
        'joining_date',
        'contract_start_date',
        'contract_end_date',
        'designation',
        'department',
        'site_name',
        'probation_months',
        'notice_period_days',
        'status',
        'pdf_path',
        'salary_reference_path',
        'company_signature_path',
        'candidate_signature_path',
        'sent_at',
        'joined_at',
        'special_terms',
        'remarks',
        'created_by',
    ];

    protected $casts = [
        'letter_date' => 'date',
        'joining_date' => 'date',
        'contract_start_date' => 'date',
        'contract_end_date' => 'date',
        'sent_at' => 'date',
        'joined_at' => 'date',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function salaryStructure(): BelongsTo
    {
        return $this->belongsTo(
            EmployeeSalaryStructure::class,
            'salary_structure_id'
        );
    }

    /** @return BelongsTo<Candidate, $this> */
    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    /** @return BelongsTo<Company, $this> */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
