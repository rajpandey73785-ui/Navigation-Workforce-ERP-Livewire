<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $company_id
 * @property int $candidate_id
 * @property int|null $offer_letter_id
 * @property string $item_key
 * @property string $label
 * @property bool $is_required
 * @property string $status
 * @property string|null $remarks
 */
class OnboardingChecklist extends Model
{
    /** @use HasFactory<Factory<static>> */
    use HasFactory;

    protected $fillable = [
        'company_id', 'candidate_id', 'offer_letter_id', 'item_key',
        'label', 'is_required', 'status', 'remarks', 'verified_by', 'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'is_required' => 'boolean',
            'verified_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Company, $this> */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /** @return BelongsTo<Candidate, $this> */
    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    /** @return BelongsTo<OfferLetter, $this> */
    public function offerLetter(): BelongsTo
    {
        return $this->belongsTo(OfferLetter::class);
    }

    /** @return BelongsTo<User, $this> */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
