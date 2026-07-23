<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Wedding Invitation</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/css/dashboard.css'])
    @stack('styles')
</head>
<body>
<div class="dashboard-wrapper">
    {{-- Sidebar --}}
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon"><i class="fas fa-heart"></i></div>
            <span>Wedding Invitation</span>
        </div>
        <nav class="sidebar-nav">
            <ul>
                <li class="nav-section">Menu Utama</li>
                <li>
                    <a href="{{ route('dashboard.index') }}" class="{{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
                        <i class="fas fa-home"></i><span class="nav-text">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('dashboard.invitations.index') }}" class="{{ request()->routeIs('dashboard.invitations*') ? 'active' : '' }}">
                        <i class="fas fa-envelope-open-text"></i><span class="nav-text">Undangan Saya</span>
                    </a>
                </li>
                <li>
                    <a href="{{ request()->routeIs('dashboard.guests*') ? '#' : (auth()->user()->invitations()->first() ? route('dashboard.guests.index', auth()->user()->invitations()->first()) : '#') }}"
                       class="{{ request()->routeIs('dashboard.guests*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i><span class="nav-text">Daftar Tamu</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('dashboard.rsvp.index') }}" class="{{ request()->routeIs('dashboard.rsvp*') ? 'active' : '' }}">
                        <i class="fas fa-check-circle"></i>
                        <span class="nav-text">RSVP Tracker</span>
                        <span class="nav-badge">New</span>
                    </a>
                </li>
                <li class="nav-section">Akun</li>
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
            <div class="sidebar-user">
                <div class="sidebar-avatar">{{ auth()->user()->initials }}</div>
                <div class="sidebar-footer-text">
                    <div class="name">{{ auth()->user()->name }}</div>
                    <div class="role">Customer</div>
                </div>
            </div>
        </div>
    </aside>
    <div class="mobile-overlay" id="mobileOverlay" onclick="document.getElementById('sidebar').classList.remove('open');this.classList.remove('show')"></div>

    {{-- Main Content --}}
    <main class="dashboard-main">
        <div class="dashboard-topbar">
            <button class="sidebar-toggle" onclick="document.getElementById('sidebar').classList.toggle('open');document.getElementById('mobileOverlay').classList.toggle('show')">
                <i class="fas fa-bars"></i>
            </button>
            <div class="topbar-title">@yield('page_title', 'Dashboard')</div>
            <div class="topbar-actions">
                <span class="topbar-user">{{ auth()->user()->name }}</span>
            </div>
        </div>

        <div class="dashboard-content">
            @if(session('success'))
                <div class="alert alert-success animate-fade-in">
                    <i class="fas fa-check-circle"></i> <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger animate-fade-in">
                    <i class="fas fa-exclamation-circle"></i> <span>{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>
@stack('scripts')
</body>
</html>
