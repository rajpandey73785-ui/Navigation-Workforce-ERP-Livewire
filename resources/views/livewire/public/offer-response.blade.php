<div class="max-w-xl mx-auto p-6 bg-white rounded-xl shadow space-y-4">
    <h1 class="text-xl font-semibold">Offer Letter Response</h1>

    @error('offer')
        <div class="p-3 rounded bg-red-50 text-red-700 text-sm">{{ $message }}</div>
    @enderror

    @if ($message)
        <div class="p-3 rounded bg-green-50 text-green-700 text-sm">{{ $message }}</div>
    @endif

    @if (!$offer && !$completed)
        <p class="text-sm text-gray-600">Invalid or expired offer link.</p>
    @elseif (!$completed)
        <p class="text-sm text-gray-700">
            Candidate: <strong>{{ $offer->candidate->name ?? 'Candidate' }}</strong>
        </p>

        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" wire:model="acceptedTerms">
            <span>I accept the offer terms &amp; conditions.</span>
        </label>
        @error('acceptedTerms')
            <div class="text-xs text-red-600">{{ $message }}</div>
        @enderror

        <div class="flex gap-3">
            <button type="button" wire:click="accept" class="px-4 py-2 bg-emerald-600 text-white rounded">
                Accept Offer
            </button>
        </div>

        <div class="pt-4 border-t space-y-2">
            <textarea wire:model="declineReason" rows="2" class="w-full border rounded p-2 text-sm" placeholder="Reason for declining..."></textarea>
            @error('declineReason')
                <div class="text-xs text-red-600">{{ $message }}</div>
            @enderror
            <button type="button" wire:click="decline" class="px-4 py-2 bg-red-600 text-white rounded">
                Decline Offer
            </button>
        </div>
    @endif
</div>