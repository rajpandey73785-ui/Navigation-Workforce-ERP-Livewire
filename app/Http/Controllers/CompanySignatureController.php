<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanySignatureController extends Controller
{
    public function edit()
    {
        $company = Company::findOrFail(auth()->user()->company_id);

        return view('company.signature', compact('company'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'signature' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        $company = Company::findOrFail(auth()->user()->company_id);
        $oldPath = $company->signatory_signature_path;

        $newPath = $request->file('signature')->store(
            'companies/'.$company->id.'/branding',
            'local'
        );

        $company->update(['signatory_signature_path' => $newPath]);

        if ($oldPath && $oldPath !== $newPath) {
            Storage::disk('local')->delete($oldPath);
        }

        return back()->with('success', 'Company signature saved successfully.');
    }
}
