<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    private function currentCompanyId(): int
    {
        $companyId = auth()->user()?->companyId();

        abort_if(
            ! $companyId,
            403,
            'Your account is not linked to a company.'
        );

        return (int) $companyId;
    }

    private function companyClient(Client $client, int $companyId): Client
    {
        return Client::query()
            ->where('company_id', $companyId)
            ->whereKey($client->getKey())->firstOrFail();
    }

    public function index(Request $request): View
    {
        $companyId = $this->currentCompanyId();

        $query = Client::query()
            ->where('company_id', $companyId);

        if ($request->filled('search')) {
            $search = (string) $request->input('search');

            $query->where(function ($q) use ($search): void {
                $q->where('company_name', 'like', "%{$search}%")
                    ->orWhere('contact_person', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%");
            });
        }

        $clients = $query->latest()->get();

        return view('clients.index', compact('clients'));
    }

    public function create(): View
    {
        $this->currentCompanyId();

        return view('clients.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $companyId = $this->currentCompanyId();

        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'contact_person' => ['required', 'string', 'max:255'],
            'mobile' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'gst_number' => ['nullable', 'string', 'max:20'],
        ]);

        $validated['company_id'] = $companyId;

        Client::create($validated);

        return redirect()
            ->route('clients.index')
            ->with('success', 'Client added successfully!');
    }

    public function edit(Client $client): View
    {
        $companyId = $this->currentCompanyId();

        $client = $this->companyClient($client, $companyId);

        return view('clients.edit', compact('client'));
    }

    public function update(
        Request $request,
        Client $client
    ): RedirectResponse {
        $companyId = $this->currentCompanyId();

        $client = $this->companyClient($client, $companyId);

        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'contact_person' => ['required', 'string', 'max:255'],
            'mobile' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'gst_number' => ['nullable', 'string', 'max:20'],
        ]);

        $client->update($validated);

        return redirect()
            ->route('clients.index')
            ->with('success', 'Client updated successfully!');
    }

    public function destroy(Client $client): RedirectResponse
    {
        $companyId = $this->currentCompanyId();

        $client = $this->companyClient($client, $companyId);
        $client->delete();

        return redirect()
            ->route('clients.index')
            ->with('success', 'Client deleted successfully!');
    }
}
