<?php

namespace App\Services;

use App\Models\OfferLetter;
use App\Models\OnboardingChecklist;
use App\Models\PermissionAudit;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class OfferWorkflowService
{
    public function issueToken(OfferLetter $offer, int $ttlDays = 7): string
    {
        if ($offer->approval_status !== 'approved') {
            throw new RuntimeException('Offer must be approved before sending.');
        }

        $plainToken = Str::random(64);

        $offer->update([
            'status' => 'sent',
            'sent_at' => now(),
            'response_token_hash' => hash('sha256', $plainToken),
            'token_expires_at' => now()->addDays($ttlDays),
            'terms_snapshot' => [
                'ctc' => $offer->ctc ?? null,
                'designation' => $offer->designation ?? null,
                'doj' => $offer->joining_date ?? null,
                'contract_id' => $offer->client_contract_id,
            ],
        ]);

        return $plainToken;
    }

    public function respondByToken(string $plainToken, string $decision, ?string $reason, ?string $ip): OfferLetter
    {
        $hash = hash('sha256', $plainToken);

        return DB::transaction(function () use ($hash, $decision, $reason, $ip) {
            /** @var OfferLetter|null $offer */
            $offer = OfferLetter::query()
                ->where('response_token_hash', $hash)
                ->lockForUpdate()
                ->first();

            if (! $offer || $offer->status !== 'sent') {
                throw new RuntimeException('Invalid or already processed offer link.');
            }

            if ($offer->token_expires_at && now()->greaterThan($offer->token_expires_at)) {
                $offer->update(['status' => 'expired']);
                throw new RuntimeException('This offer link has expired.');
            }

            if ($decision === 'accept') {
                $offer->update([
                    'status' => 'accepted',
                    'responded_at' => now(),
                    'ip_address' => $ip,
                    'response_token_hash' => null, // single-use token
                ]);

                $this->seedOnboardingChecklist($offer);
            } elseif ($decision === 'decline') {
                $offer->update([
                    'status' => 'declined',
                    'responded_at' => now(),
                    'ip_address' => $ip,
                    'decline_reason' => $reason,
                    'response_token_hash' => null,
                ]);
            } else {
                throw new RuntimeException('Unsupported offer response.');
            }

            return $offer->fresh();
        });
    }

    public function approve(OfferLetter $offer, User $approver): void
    {
        if ($offer->approval_status !== 'pending_approval') {
            throw new RuntimeException('Offer is not awaiting approval.');
        }

        DB::transaction(function () use ($offer, $approver) {
            $before = $offer->only(['approval_status', 'approved_by', 'approved_at']);

            $offer->update([
                'approval_status' => 'approved',
                'approved_by' => $approver->id,
                'approved_at' => now(),
            ]);

            PermissionAudit::create([
                'company_id' => $offer->company_id,
                'actor_id' => $approver->id,
                'action' => 'offer.approved',
                'target_id' => $offer->id,
                'meta' => json_encode(['before' => $before, 'after' => $offer->only(['approval_status', 'approved_by'])]),
            ]);
        });
    }

    private function seedOnboardingChecklist(OfferLetter $offer): void
    {
        $items = [
            ['aadhaar', 'Aadhaar Card Copy', true],
            ['pan', 'PAN Card Copy', true],
            ['bank_proof', 'Cancelled Cheque / Passbook', true],
            ['uan_decl', 'PF / UAN Declaration Form', true],
            ['esic_decl', 'ESIC Family Declaration', false],
            ['signed_nda', 'Signed NDA & Code of Conduct', true],
        ];

        foreach ($items as [$key, $label, $required]) {
            OnboardingChecklist::firstOrCreate(
                ['offer_letter_id' => $offer->id, 'item_key' => $key],
                [
                    'company_id' => $offer->company_id,
                    'candidate_id' => $offer->candidate_id,
                    'label' => $label,
                    'is_required' => $required,
                    'status' => 'pending',
                ]
            );
        }
    }
}
