<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inventaris TEFA')</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="app-wrapper">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo-mark"><i class="fas fa-boxes"></i></div>
            <div>
                <span class="logo-title">Inventaris</span>
                <span class="logo-sub">TEFA</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-label">Menu</div>

            <a href="{{ route('dashboard') }}"
               class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-chart-pie"></i></span> Dashboard
            </a>

            <a href="{{ route('peminjam.index') }}"
               class="nav-item {{ request()->routeIs('peminjam.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-users"></i></span> Peminjam
            </a>

            <a href="{{ route('barang.index') }}"
               class="nav-item {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-box"></i></span> Barang
            </a>

            <a href="{{ route('peminjaman.index') }}"
               class="nav-item {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-clipboard-list"></i></span> Peminjaman
            </a>

            <div class="nav-section-label" style="margin-top:20px;">Akun</div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-item" style="color:rgba(255,255,255,.5)">
                    <span class="nav-icon" style="color:#e07070;"><i class="fas fa-sign-out-alt"></i></span>
                    Keluar
                </button>
            </form>
        </nav>

        <div class="sidebar-footer">
            <div class="user-chip">
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div>
                    <span class="user-name" style="display:block;font-size:13px;color:#fff;font-weight:500;">
                        {{ auth()->user()->name }}
                    </span>
                    <span style="display:block;font-size:11px;color:var(--gold);text-transform:capitalize;">
                        {{ auth()->user()->role }}
                    </span>
                </div>
            </div>
        </div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <button class="menu-toggle"
                    style="display:none;background:none;border:none;font-size:18px;cursor:pointer;"
                    onclick="document.getElementById('sidebar').classList.toggle('open')">
                <i class="fas fa-bars"></i>
            </button>
            <div class="page-breadcrumb">@yield('page-title', 'Dashboard')</div>
            <span style="font-size:13px;color:var(--text-muted);">
                {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
            </span>
        </header>

        <div class="content-area">
            @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>
<script>
setTimeout(() => {
    document.querySelectorAll('.alert').forEach(el => el.style.opacity = '0');
}, 4000);
</script>
</body>
</html>
