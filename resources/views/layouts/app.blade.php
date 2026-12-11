<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kala & Kata — Manajemen Inventaris')</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-page: #f4f1ea;
            --primary: #2d3b32;
            --primary-hover: #1f2822;
            --accent: #8c6239;
            --accent-light: #f3efe6;
            --text-main: #232b28;
            --text-muted: #6b7c73;
            --card-bg: #ffffff;
            --border-color: #e2ddd5;
            --danger: #b33939;
            --danger-hover: #9a2b2b;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-page);
            color: var(--text-main);
            margin: 0;
            padding: 30px 20px 50px;
        }
        .container { max-width: 1100px; margin: 0 auto; }
        .topbar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 14px 22px;
            margin-bottom: 24px;
        }
        .nav-links { display: flex; gap: 10px; align-items: center; }
        .nav-link {
            text-decoration: none;
            color: var(--text-muted);
            font-weight: 600;
            font-size: 13px;
            padding: 8px 14px;
            border-radius: 8px;
        }
        .nav-link.active, .nav-link:hover {
            background: var(--accent-light);
            color: var(--primary);
        }
        .user-meta { display: flex; align-items: center; gap: 12px; font-size: 13px; }
        .role-badge {
            background: var(--primary);
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .role-badge.staff { background: var(--accent); }
        .btn-logout {
            background: #fdf2f2;
            color: var(--danger);
            border: 1px solid #f0d0d0;
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }
        .alert-success {
            background-color: #edf7f1;
            color: #1f5c3a;
            border: 1px solid #b8dfc8;
            padding: 14px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
        }
        .alert-error {
            background-color: #fdf2f2;
            color: var(--danger);
            border: 1px solid #f0c5c5;
            padding: 14px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
        }
        .error-text {
            color: var(--danger);
            font-size: 12px;
            margin-top: 6px;
        }
        @yield('styles')
    </style>
</head>
<body>
    <div class="container">
        @auth
        <nav class="topbar">
            <div class="nav-links">
                <a href="{{ route('books.index') }}" class="nav-link {{ request()->routeIs('books.index') || request()->routeIs('buku.*') ? 'active' : '' }}">📚 Katalog Buku</a>
                <a href="{{ route('stock.index') }}" class="nav-link {{ request()->routeIs('stock.*') ? 'active' : '' }}">📦 Transaksi Stok</a>
            </div>
            <div class="user-meta">
                <span>{{ auth()->user()->name }}</span>
                <span class="role-badge {{ auth()->user()->isAdmin() ? '' : 'staff' }}">{{ auth()->user()->role }}</span>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-logout">Keluar</button>
                </form>
            </div>
        </nav>
        @endauth

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>
