<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clients - {{ config('app.name') }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f1f5fb; color: #243b5a; }
        .wrap { max-width: 1000px; margin: 30px auto; background: #fff; padding: 24px; border-radius: 12px; }
        .top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; }
        .btn { display: inline-block; padding: 9px 14px; border-radius: 8px; text-decoration: none; background: #1769aa; color: #fff; border: 0; cursor: pointer; font-size: 14px; }
        .btn-muted { background: #e2e8f0; color: #1e293b; }
        .btn-danger { background: #dc2626; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; font-size: 14px; }
        th, td { padding: 10px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        .msg { background: #dcfce7; color: #166534; padding: 10px 14px; border-radius: 8px; margin-bottom: 14px; }
        .actions { display: flex; gap: 8px; align-items: center; }
        form { margin: 0; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="top">
        <div>
            <h2 style="margin:0;">Clients</h2>
            <small><a href="{{ route('dashboard') }}">&larr; Dashboard</a></small>
        </div>
        <a href="{{ route('clients.create') }}" class="btn">+ Add Client</a>
    </div>
    @if (session('status'))<div class="msg">{{ session('status') }}</div>@endif
    <table>
        <thead><tr><th>Name</th><th>Contact</th><th>City</th><th>GSTIN</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse ($clients as $client)
                <tr>
                    <td><strong>{{ $client->name }}</strong></td>
                    <td>{{ $client->contact_person ?? '-' }}<br><small>{{ $client->phone }}</small></td>
                    <td>{{ $client->city ?? '-' }}</td>
                    <td>{{ $client->gstin ?? '-' }}</td>
                    <td>{{ ucfirst($client->status) }}</td>
                    <td class="actions">
                        <a href="{{ route('clients.edit', $client) }}" class="btn btn-muted">Edit</a>
                        <form method="POST" action="{{ route('clients.destroy', $client) }}" onsubmit="return confirm('Delete client?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">No clients yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top:14px;">{{ $clients->links() }}</div>
</div>
</body>
</html>