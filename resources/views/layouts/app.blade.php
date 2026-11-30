<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Informasi Inventaris - Tim D')</title>
    <style>
        :root {
            --primary: #1c4e80;
            --primary-hover: #153c63;
            --primary-soft: rgba(28, 78, 128, 0.1);
            --bg-page: #f4f6f9;
            --text-dark: #1f2937;
            --text-muted: #6b7280;
            --border-light: #e5e7eb;
        }
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        body {
            margin: 0;
            background-color: var(--bg-page);
            color: var(--text-dark);
        }
        .navbar {
            background-color: var(--primary);
            color: #ffffff;
            padding: 0 40px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
        }
        .navbar-left {
            display: flex;
            align-items: center;
            gap: 32px;
        }
        .navbar-brand {
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
            text-decoration: none;
            letter-spacing: -0.3px;
        }
        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 22px;
        }
        .navbar-menu a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            padding: 6px 10px;
            border-radius: 6px;
            transition: 0.15s;
        }
        .navbar-menu a:hover,
        .navbar-menu a.active {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.16);
        }
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 13px;
        }
        .role-pill {
            background-color: rgba(255, 255, 255, 0.2);
            padding: 4px 10px;
            border-radius: 999px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
        }
        .btn-logout {
            background: #ffffff;
            color: var(--primary);
            border: none;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-logout:hover {
            background: #f3f4f6;
        }
        .main-wrapper {
            max-width: 1140px;
            margin: 32px auto;
            padding: 0 20px;
        }
        .content-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 28px 32px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 16px;
        }
        .page-title {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            color: #111827;
        }
        .page-subtitle {
            margin: 4px 0 0 0;
            font-size: 14px;
            color: var(--text-muted);
        }
        .btn-primary-blue {
            background-color: var(--primary);
            color: #ffffff;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary-blue:hover {
            background-color: var(--primary-hover);
        }
        .btn-outline {
            background: #ffffff;
            color: var(--primary);
            border: 1px solid var(--primary);
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }
        .btn-outline:hover {
            background: var(--primary-soft);
        }
        .btn-danger-sm {
            background: #fee2e2;
            color: #991b1b;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        .table-clean {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }
        .table-clean th {
            text-align: left;
            padding: 14px 12px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border-light);
        }
        .table-clean td {
            padding: 16px 12px;
            font-size: 14px;
            color: var(--text-dark);
            border-bottom: 1px solid #f3f4f6;
            vertical-align: middle;
        }
        .table-clean tr:hover td {
            background-color: #f9fafb;
        }
        .pill-badge {
            display: inline-block;
            padding: 5px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            background-color: #f3f4f6;
            color: #374151;
        }
        .pill-blue {
            background-color: var(--primary-soft);
            color: var(--primary);
        }
        .alert-box {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }
        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error   { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
    </style>
</head>
<body>
    @auth
    <nav class="navbar">
        <div class="navbar-left">
            <a href="{{ route('dashboard') }}" class="navbar-brand">Inventaris Tim D</a>
            <div class="navbar-menu">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('barangs.index') }}" class="{{ request()->routeIs('barangs.*') ? 'active' : '' }}">Barang</a>
                <a href="{{ route('raks.index') }}" class="{{ request()->routeIs('raks.*') ? 'active' : '' }}">Zonasi & Rak</a>
                <a href="{{ route('vendors.index') }}" class="{{ request()->routeIs('vendors.*') ? 'active' : '' }}">Vendor</a>
                <a href="{{ route('armada.index') }}" class="{{ request()->routeIs('armada.*') ? 'active' : '' }}">Armada</a>
            </div>
        </div>
        <div class="navbar-right">
            <span>{{ auth()->user()->name }}</span>
            <span class="role-pill">{{ auth()->user()->role }}</span>
            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="btn-logout">Keluar</button>
            </form>
        </div>
    </nav>
    @endauth

    <div class="main-wrapper">
        @if(session('success'))
            <div class="alert-box alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert-box alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>