<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $fillable = [
        'company_name',
        'legal_name',
        'slug',
        'email',
        'phone',
        'website',
        'gstin',
        'pan',
        'address',
        'city',
        'state',
        'postal_code',
        'country',
        'logo_path',
        'letterhead_path',
        'brand_color',
        'signatory_name',
        'signatory_designation',
        'signatory_signature_path',
        'status',
        'verified_by',
        'verified_at',
        'rejection_reason',
        'settings',
    ];

    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
            'settings' => 'array',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }

    public function clients(): HasMany
    {
        return $this->hasMany(Client::class);
    }

    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class);
    }

    public function candidateDocuments(): HasMany
    {
        return $this->hasMany(CandidateDocument::class);
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
