<!DOCTYPE html>
<html>
<head>
    <title>Company Signature Settings</title>
    <style>
        body{font-family:Arial;background:#f3f6fb;padding:35px}
        .panel{background:white;padding:28px;border-radius:12px;max-width:650px;margin:auto}
        input,button{padding:12px;margin-top:12px}
        button{background:#173b63;color:white;border:0;border-radius:6px;cursor:pointer}
        img{max-width:220px;max-height:110px;display:block;margin:15px 0}
        .success{color:green}
    </style>
</head>
<body>
<div class="panel">
    <h2>Company Signature Settings</h2>
    <p>{{ $company->company_name }}</p>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if($company->signatory_signature_path && \Illuminate\Support\Facades\Storage::disk('local')->exists($company->signatory_signature_path))
        <h3>Current Signature</h3>
        <img src="{{ route('company-signature.preview') }}" alt="Company signature">
    @else
        <p>No company signature uploaded yet.</p>
    @endif

    <form method="POST" action="{{ route('company-signature.update') }}" enctype="multipart/form-data">
        @csrf
        <label>Upload / Replace Company Signature (PNG/JPG)</label><br>
        <input type="file" name="signature" accept=".png,.jpg,.jpeg" required>
        @error('signature')<p style="color:red">{{ $message }}</p>@enderror
        <br>
        <button type="submit">Save Company Signature</button>
    </form>

    <p><a href="{{ route('offer-letters.index') }}">Back to Offer Letters</a></p>
</div>
</body>
</html>
