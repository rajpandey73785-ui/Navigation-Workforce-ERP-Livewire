<?php

namespace App\Livewire\Public;

use App\Models\OfferLetter;
use App\Services\OfferWorkflowService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Request;
use Livewire\Attributes\Layout;
use Livewire\Component;

class OfferResponse extends Component
{
    public string $token;

    public ?OfferLetter $offer = null;

    public bool $acceptedTerms = false;

    public string $declineReason = '';

    public ?string $message = null;

    public bool $completed = false;

    public function mount(string $token): void
    {
        $this->token = $token;
        $this->offer = OfferLetter::query()
            ->with(['candidate', 'company'])
            ->where('response_token_hash', hash('sha256', $token))
            ->first();
    }

    public function accept(OfferWorkflowService $service): void
    {
        if (! $this->acceptedTerms) {
            $this->addError('acceptedTerms', 'Please accept the terms & conditions to proceed.');

            return;
        }

        try {
            $this->offer = $service->respondByToken($this->token, 'accept', null, Request::ip());
            $this->completed = true;
            $this->message = 'Offer accepted. Your onboarding checklist is now active.';
        } catch (\Throwable $e) {
            $this->addError('offer', $e->getMessage());
        }
    }

    public function decline(OfferWorkflowService $service): void
    {
        $this->validate([
            'declineReason' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        try {
            $this->offer = $service->respondByToken($this->token, 'decline', $this->declineReason, Request::ip());
            $this->completed = true;
            $this->message = 'Offer declined. Our recruitment team has been notified.';
        } catch (\Throwable $e) {
            $this->addError('offer', $e->getMessage());
        }
    }

    #[Layout('layouts.guest')]
    public function render(): View
    {
        return view('livewire.public.offer-response');
    }
}
