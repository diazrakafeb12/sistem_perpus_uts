<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f0f4f8;
            font-family: 'Segoe UI', sans-serif;
        }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 255px;
            height: 100vh;
            background: linear-gradient(180deg, #0d1b2a 0%, #1a3a5c 100%);
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.2);
            z-index: 100;
        }

        /* Logo area */
        .sidebar-brand {
            padding: 24px 20px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .sidebar-brand .brand-icon {
            width: 42px;
            height: 42px;
            background: rgba(255, 255, 255, 0.12);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            margin-bottom: 10px;
        }

        .sidebar-brand .brand-title {
            color: #ffffff;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin: 0;
        }

        .sidebar-brand .brand-subtitle {
            color: rgba(255, 255, 255, 0.45);
            font-size: 0.72rem;
            margin: 2px 0 0;
        }

        /* Nav label */
        .nav-label {
            color: rgba(255, 255, 255, 0.35);
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            padding: 18px 22px 6px;
        }

        /* Nav links */
        .sidebar-nav {
            flex: 1;
            padding: 8px 12px;
            overflow-y: auto;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 11px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s ease;
            margin-bottom: 2px;
        }

        .sidebar-nav a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            transform: translateX(3px);
        }

        .sidebar-nav a.active {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            font-weight: 600;
        }

        .sidebar-nav a .nav-icon {
            width: 30px;
            height: 30px;
            border-radius: 7px;
            background: rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            flex-shrink: 0;
            transition: background 0.2s;
        }

        .sidebar-nav a:hover .nav-icon,
        .sidebar-nav a.active .nav-icon {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Sidebar footer */
        .sidebar-footer {
            padding: 14px 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .sidebar-footer a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: rgba(255, 255, 255, 0.5);
            text-decoration: none;
            font-size: 0.82rem;
            padding: 8px 10px;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .sidebar-footer a:hover {
            background: rgba(255, 0, 0, 0.12);
            color: #ff7675;
        }

        /* ── Topbar ── */
        .topbar {
            position: fixed;
            top: 0;
            left: 255px;
            right: 0;
            height: 62px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            z-index: 99;
            box-shadow: 0 1px 6px rgba(0, 0, 0, 0.05);
        }

        .topbar-left {
            font-size: 0.82rem;
            color: #94a3b8;
        }

        .topbar-left span {
            color: #0d1b2a;
            font-weight: 600;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .topbar-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #0d1b2a, #1a3a5c);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: 700;
        }

        .topbar-name {
            font-size: 0.85rem;
            font-weight: 600;
            color: #0d1b2a;
        }

        /* ── Main Content ── */
        .main-content {
            margin-left: 255px;
            padding-top: 62px;
            min-height: 100vh;
            background: #f0f4f8;
        }
    </style>
</head>
<body>

{{-- ── Sidebar ── --}}
<div class="sidebar">

    {{-- Brand --}}
    <div class="sidebar-brand">
        <div class="brand-icon">📚</div>
        <p class="brand-title">Perpustakaan</p>
        <p class="brand-subtitle">Sistem Manajemen Buku</p>
    </div>

    {{-- Navigation --}}
    <div class="sidebar-nav">
        <div class="nav-label">Menu Utama</div>

        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-speedometer2"></i></span>
            Dashboard
        </a>

        <a href="{{ route('books.index') }}"
           class="{{ request()->routeIs('books.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-book-fill"></i></span>
            Buku
        </a>

        <a href="{{ route('categories.index') }}"
           class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-tags-fill"></i></span>
            Kategori
        </a>

        <a href="{{ route('racks.index') }}"
           class="{{ request()->routeIs('racks.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-archive-fill"></i></span>
            Rak
        </a>

        <div class="nav-label">Pengguna</div>

        <a href="{{ route('anggota.index') }}"
           class="{{ request()->routeIs('anggota.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-people-fill"></i></span>
            Anggota
        </a>

        @if(isRole('admin'))
        <a href="{{ route('petugas.index') }}"
           class="{{ request()->routeIs('petugas.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-person-badge-fill"></i></span>
            Petugas
        </a>
        @endif
    </div>

    {{-- Footer --}}
    <div class="sidebar-footer">
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="bi bi-box-arrow-left"></i> Keluar
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>
    </div>

</div>

{{-- ── Topbar ── --}}
<div class="topbar">
    <div class="topbar-left">
        Selamat datang, <span>{{ auth()->user()->nama ?? 'Pengguna' }}</span>
    </div>
    <div class="topbar-right">
        <div class="topbar-avatar">
            {{ strtoupper(substr(auth()->user()->nama ?? 'U', 0, 1)) }}
        </div>
        <span class="topbar-name">{{ auth()->user()->nama ?? 'Pengguna' }}</span>
    </div>
</div>

{{-- ── Content ── --}}
<div class="main-content">
    @yield('content')
</div>

</body>
</html>