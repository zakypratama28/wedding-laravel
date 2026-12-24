<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - Weddintation</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/css/admin.css'])
    @stack('styles')
</head>
<body>
<div>
    <aside class="admin-sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon"><img src="{{ asset('assets/img/logo-weddintation.svg') }}" alt=""></div>
            <div class="sidebar-brand-text">Admin Panel</div>
        </div>
        <nav class="sidebar-nav">
            <ul>
                <li class="nav-section">Overview</li>
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt"></i><span class="nav-text">Dashboard</span>
                    </a>
                </li>
                <li class="nav-section">Manajemen</li>
                <li>
                    <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i><span class="nav-text">Pengguna</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.invitations.index') }}" class="{{ request()->routeIs('admin.invitations*') ? 'active' : '' }}">
                        <i class="fas fa-envelope-open-text"></i><span class="nav-text">Undangan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.themes.index') }}" class="{{ request()->routeIs('admin.themes*') ? 'active' : '' }}">
                        <i class="fas fa-palette"></i><span class="nav-text">Tema</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.game.index') }}" class="{{ request()->routeIs('admin.game*') ? 'active' : '' }}">
                        <i class="fas fa-gamepad"></i><span class="nav-text">Game Pixel</span>
                    </a>
                </li>
                <li class="nav-section">Akun</li>
                <li>
                    <a href="{{ route('home') }}" target="_blank">
                        <i class="fas fa-external-link-alt"></i><span class="nav-text">Lihat Website</span>
                    </a>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" style="background:none;border:none;width:100%;text-align:left;cursor:pointer;display:flex;align-items:center;gap:.75rem;padding:.625rem 1rem;color:inherit;font-size:.9375rem;border-radius:8px;">
                            <i class="fas fa-sign-out-alt"></i><span class="nav-text">Keluar</span>
                        </button>
                    </form>
                </li>
            </ul>
        </nav>
        <div class="sidebar-footer">
            <div class="sidebar-user" style="padding:1rem;display:flex;align-items:center;gap:1rem;border-top:1px solid rgba(255,255,255,0.05);">
                <div class="user-avatar" style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#d4af37,#b8962e);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:600;">{{ auth()->user()->initials }}</div>
                <div class="sidebar-footer-text" style="color:#fff;">
                    <div class="name" style="font-size:.875rem;font-weight:600;">{{ auth()->user()->name }}</div>
                    <div class="role" style="font-size:.75rem;color:rgba(255,255,255,0.5);">Administrator</div>
                </div>
            </div>
        </div>
    </aside>
    <div class="mobile-overlay" id="mobileOverlay" onclick="document.getElementById('sidebar').classList.remove('open');this.classList.remove('show')"></div>

    <main class="admin-main">
        <div class="admin-header">
            <div class="admin-header-left">
                <button class="action-btn" onclick="document.getElementById('sidebar').classList.toggle('collapsed');">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="admin-page-title" style="font-size:1.125rem;">@yield('page_title', 'Admin Panel')</div>
            </div>
            <div class="admin-header-right">
                <span class="badge badge-warning" style="padding:.4rem .8rem"><i class="fas fa-crown"></i> Admin</span>
            </div>
        </div>

        <div class="admin-content">
            @if(session('success'))
                <div class="alert alert-success animate-fade-in"><i class="fas fa-check-circle"></i> <span>{{ session('success') }}</span></div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger animate-fade-in"><i class="fas fa-exclamation-circle"></i> <span>{{ session('error') }}</span></div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger animate-fade-in" style="background:#fee2e2;border:1px solid #f87171;color:#b91c1c;padding:1rem 1.25rem;border-radius:10px;margin-bottom:1.5rem">
                    <div style="font-weight:600;margin-bottom:0.5rem;display:flex;align-items:center;gap:0.5rem">
                        <i class="fas fa-exclamation-triangle"></i> Terdapat kesalahan pada pengisian form:
                    </div>
                    <ul style="margin:0;padding-left:1.25rem;font-size:0.875rem">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>
@stack('scripts')
</body>
</html>
