<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Client - {{ config('app.name') }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f1f5fb; color: #243b5a; }
        .wrap { max-width: 680px; margin: 30px auto; background: #fff; padding: 24px; border-radius: 12px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        label { display: block; font-size: 13px; margin-bottom: 4px; font-weight: bold; }
        input, select { width: 100%; padding: 9px 10px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; }
        .btn { margin-top: 16px; padding: 10px 16px; border-radius: 8px; border: 0; background: #1769aa; color: #fff; cursor: pointer; }
        .err { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 8px; margin-bottom: 12px; }
    </style>
</head>
<body>
<div class="wrap">
    <h2 style="margin-top:0;">Edit Client</h2>
    <p><a href="{{ route('clients.index') }}">&larr; Back to Clients</a></p>
    @if ($errors->any())<div class="err"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ route('clients.update', $client) }}">
        @csrf @method('PUT')
        <div class="grid">
            <div><label>Company Name *</label><input name="name" value="{{ old('name', $client->name) }}" required></div>
            <div><label>Contact Person</label><input name="contact_person" value="{{ old('contact_person', $client->contact_person) }}"></div>
            <div><label>Phone</label><input name="phone" value="{{ old('phone', $client->phone) }}"></div>
            <div><label>Email</label><input type="email" name="email" value="{{ old('email', $client->email) }}"></div>
            <div><label>City</label><input name="city" value="{{ old('city', $client->city) }}"></div>
            <div><label>GSTIN</label><input name="gstin" value="{{ old('gstin', $client->gstin) }}"></div>
            <div><label>Status *</label><select name="status"><option value="active" @selected(old('status', $client->status)==='active')>Active</option><option value="inactive" @selected(old('status', $client->status)==='inactive')>Inactive</option></select></div>
        </div>
        <button type="submit" class="btn">Update Client</button>
    </form>
</div>
</body>
</html>