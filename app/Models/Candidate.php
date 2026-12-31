<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string|null $phone
 * @property int|null $company_id
 */
class Candidate extends Model
{
    protected $fillable = [
        'candidate_code',
        'full_name',
        'mobile',
        'email',
        'date_of_birth',
        'gender',
        'address',
        'city',
        'state',
        'postal_code',
        'highest_qualification',
        'experience_years',
        'current_employer',
        'skills',
        'designation',
        'department',
        'client_id',
        'site_name',
        'proposed_joining_date',
        'current_salary',
        'expected_salary',
        'notice_period_days',
        'status',
        'consent_given',
        'consent_at',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'proposed_joining_date' => 'date',
            'consent_at' => 'datetime',
            'consent_given' => 'boolean',
            'experience_years' => 'decimal:2',
            'current_salary' => 'decimal:2',
            'expected_salary' => 'decimal:2',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function convertedEmployee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'converted_employee_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(CandidateDocument::class);
    }

    /** @return HasMany<OnboardingChecklist, $this> */
    public function onboardingChecklists(): HasMany
    {
        return $this->hasMany(OnboardingChecklist::class);
    }
}
