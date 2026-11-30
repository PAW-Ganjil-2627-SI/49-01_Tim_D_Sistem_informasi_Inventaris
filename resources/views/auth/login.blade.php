<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Informasi Inventaris</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { margin: 0; background: #f4f6f9; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .auth-card { background: #fff; width: 100%; max-width: 400px; padding: 36px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.07); border-top: 5px solid #1c4e80; }
        h2 { margin: 0 0 6px; font-size: 22px; color: #111827; }
        p { margin: 0 0 24px; font-size: 14px; color: #6b7280; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #374151; }
        input { width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; margin-bottom: 16px; }
        input:focus { outline: none; border-color: #1c4e80; }
        button { width: 100%; background: #1c4e80; color: #fff; border: none; padding: 11px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; }
        button:hover { background: #153c63; }
        .link-row { text-align: center; margin-top: 18px; font-size: 13px; color: #6b7280; }
        .link-row a { color: #1c4e80; font-weight: 600; text-decoration: none; }
        .err { background: #fef2f2; color: #991b1b; padding: 10px; border-radius: 6px; font-size: 13px; margin-bottom: 14px; }
    </style>
</head>
<body>
    <div class="auth-card">
        <h2>Masuk Sistem</h2>
        <p>Sistem Informasi Inventaris Gudang - Tim D</p>

        @if($errors->any())
            <div class="err">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="••••••••" required>

            <button type="submit">Masuk</button>
        </form>

        <div class="link-row">
            Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
        </div>
    </div>
</body>
</html>