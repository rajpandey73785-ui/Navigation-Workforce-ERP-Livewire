<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - {{ config('app.name') }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f1f5fb; color: #243b5a; display: flex; min-height: 100vh; align-items: center; justify-content: center; }
        .card { width: 100%; max-width: 400px; background: #fff; padding: 28px; border-radius: 14px; box-shadow: 0 10px 30px rgba(20, 43, 74, 0.08); }
        h2 { margin: 0 0 6px; }
        p.sub { margin: 0 0 20px; color: #64748b; font-size: 14px; }
        label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px; }
        input[type="email"], input[type="password"] { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; margin-bottom: 14px; }
        .btn { width: 100%; padding: 11px; border: 0; border-radius: 8px; background: #1769aa; color: #fff; font-size: 15px; cursor: pointer; }
        .err { background: #fee2e2; color: #991b1b; padding: 10px 12px; border-radius: 8px; margin-bottom: 14px; font-size: 13px; }
        .row { display: flex; align-items: center; gap: 8px; margin-bottom: 16px; font-size: 13px; }
    </style>
</head>
<body>
<div class="card">
    <h2>{{ config('app.name') }}</h2>
    <p class="sub">Sign in to access workforce operations</p>

    @if ($errors->any())
        <div class="err">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required autofocus>

        <label>Password</label>
        <input type="password" name="password" required>

        <label class="row">
            <input type="checkbox" name="remember" value="1">
            Remember me
        </label>

        <button type="submit" class="btn">Sign In</button>
    </form>
</div>
</body>
</html>