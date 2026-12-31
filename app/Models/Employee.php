<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int|null $company_id
 */
class Employee extends Model
{
    protected $fillable = [
        'company_id',
        'employee_id',
        'name',
        'mobile',
        'email',
        'joining_date',
        'designation',
        'department',
        'salary',
        'client_id',
        'site_name',
        'status',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function salaryStructures(): HasMany
    {
        return $this->hasMany(EmployeeSalaryStructure::class);
    }

    public function offerLetters(): HasMany
    {
        return $this->hasMany(OfferLetter::class);
    }

    public function convertedCandidates(): HasMany
    {
        return $this->hasMany(Candidate::class, 'converted_employee_id');
    }
}
