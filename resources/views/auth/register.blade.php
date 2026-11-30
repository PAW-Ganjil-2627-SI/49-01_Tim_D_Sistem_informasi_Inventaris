<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Informasi Inventaris</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { margin: 0; background: #f4f6f9; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px; }
        .auth-card { background: #fff; width: 100%; max-width: 420px; padding: 36px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.07); border-top: 5px solid #1c4e80; }
        h2 { margin: 0 0 6px; font-size: 22px; color: #111827; }
        p { margin: 0 0 22px; font-size: 14px; color: #6b7280; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #374151; }
        input, select { width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; margin-bottom: 14px; background: #fff; }
        input:focus, select:focus { outline: none; border-color: #1c4e80; }
        button { width: 100%; background: #1c4e80; color: #fff; border: none; padding: 11px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; margin-top: 4px; }
        button:hover { background: #153c63; }
        .link-row { text-align: center; margin-top: 18px; font-size: 13px; color: #6b7280; }
        .link-row a { color: #1c4e80; font-weight: 600; text-decoration: none; }
        .err { background: #fef2f2; color: #991b1b; padding: 10px; border-radius: 6px; font-size: 13px; margin-bottom: 14px; }
    </style>
</head>
<body>
    <div class="auth-card">
        <h2>Daftar Akun Baru</h2>
        <p>Pilih peran akses untuk mengelola modul inventaris</p>

        @if($errors->any())
            <div class="err">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf
            <label>Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Ahmad Ali Zaini" required>

            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>

            <label>Peran Akses (Role)</label>
            <select name="role" required>
                <option value="admin">Admin (Akses Penuh: Tambah, Edit, Hapus & Lihat)</option>
                <option value="user">User / Staff (Hanya Melihat & Cari Data)</option>
            </select>

            <label>Password</label>
            <input type="password" name="password" placeholder="Minimal 6 karakter" required>

            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" placeholder="Ulangi password" required>

            <button type="submit">Daftar Sekarang</button>
        </form>

        <div class="link-row">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </div>
</body>
</html>