<?php

namespace App\Livewire\Offers;

use App\Models\OfferLetter;
use App\Models\User;
use App\Services\OfferWorkflowService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class OfferApprovalQueue extends Component
{
    use WithPagination;

    public string $search = '';

    public string $approvalFilter = '';

    public ?string $generatedLink = null;

    public ?int $activeOfferId = null;

    public string $rejectReason = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingApprovalFilter(): void
    {
        $this->resetPage();
    }

    public function submitForApproval(int $offerId): void
    {
        $offer = $this->scopedOffer($offerId);
        $offer->update(['approval_status' => 'pending_approval']);
        session()->flash('success', "Offer #{$offer->id} submitted for approval.");
    }

    public function approveOffer(int $offerId, OfferWorkflowService $service): void
    {
        $offer = $this->scopedOffer($offerId);
        $service->approve($offer, Auth::user());
        session()->flash('success', "Offer #{$offer->id} approved and audited.");
    }

    public function rejectOffer(int $offerId): void
    {
        $offer = $this->scopedOffer($offerId);
        $offer->update([
            'approval_status' => 'rejected',
            'decline_reason' => $this->rejectReason !== '' ? $this->rejectReason : 'Rejected in approval queue.',
        ]);
        $this->rejectReason = '';
        $this->activeOfferId = null;
        session()->flash('success', "Offer #{$offer->id} rejected.");
    }

    public function issueLink(int $offerId, OfferWorkflowService $service): void
    {
        $offer = $this->scopedOffer($offerId);
        $plainToken = $service->issueToken($offer, 7);
        $this->activeOfferId = $offer->id;
        $this->generatedLink = route('offers.respond', ['token' => $plainToken]);
        session()->flash('success', 'Single-use offer link generated (expires in 7 days).');
    }

    private function scopedOffer(int $offerId): OfferLetter
    {
        $companyId = Auth::user() instanceof User ? Auth::user()->companyId() : null;

        return OfferLetter::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->findOrFail($offerId);
    }

    public function render(): View
    {
        $companyId = Auth::user() instanceof User ? Auth::user()->companyId() : null;

        $base = OfferLetter::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId));

        $stats = [
            'pending' => (clone $base)->where('approval_status', 'pending_approval')->count(),
            'approved' => (clone $base)->where('approval_status', 'approved')->count(),
            'sent' => (clone $base)->where('status', 'sent')->count(),
            'accepted' => (clone $base)->where('status', 'accepted')->count(),
        ];

        $offers = (clone $base)
            ->with(['candidate'])
            ->when($this->approvalFilter, fn ($q) => $q->where('approval_status', $this->approvalFilter))
            ->when($this->search, function ($q) {
                $term = '%'.$this->search.'%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('id', 'like', $term)
                        ->orWhereHas('candidate', fn ($c) => $c->where('name', 'like', $term));
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.offers.offer-approval-queue', compact('offers', 'stats'));
    }
}
