<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Weddintation</title>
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
            <div class="sidebar-brand-icon"><img src="{{ asset('assets/img/logo-weddintation.svg') }}" alt=""></div>
            <span>Weddintation</span>
        </div>
        <nav class="sidebar-nav">
            @php
                $sidebarWedding = auth()->user()->invitations()->first();
                $sidebarAqiqah = auth()->user()->aqiqahInvitations()->first();
                $sidebarGuestsUrl = $sidebarWedding
                    ? route('dashboard.guests.index', $sidebarWedding)
                    : ($sidebarAqiqah ? route('dashboard.aqiqah.guests.index', $sidebarAqiqah) : '#');
            @endphp
            <ul>
                <li class="nav-section">Menu Utama</li>
                <li>
                    <a href="{{ route('dashboard.index') }}" class="{{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
                        <i class="fas fa-home"></i><span class="nav-text">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('dashboard.invitations.index') }}" class="{{ request()->routeIs('dashboard.invitations*') ? 'active' : '' }}">
                        <i class="fas fa-envelope-open-text"></i><span class="nav-text">Undangan Pernikahan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('dashboard.aqiqah.index') }}" class="{{ request()->routeIs('dashboard.aqiqah*') ? 'active' : '' }}">
                        <i class="fas fa-baby"></i><span class="nav-text">Undangan Aqiqah</span>
                    </a>
                </li>
                <li>
                    <a href="{{ request()->routeIs('dashboard.guests*', 'dashboard.aqiqah.guests*') ? '#' : $sidebarGuestsUrl }}"
                       class="{{ request()->routeIs('dashboard.guests*', 'dashboard.aqiqah.guests*') ? 'active' : '' }}">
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
                    <a href="{{ route('dashboard.profile.edit') }}" class="{{ request()->routeIs('dashboard.profile*') ? 'active' : '' }}">
                        <i class="fas fa-user-circle"></i><span class="nav-text">Profil Saya</span>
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
            <div class="sidebar-user">
                <div class="sidebar-avatar">{{ auth()->user()->initials }}</div>
                <div class="sidebar-footer-text">
                    <div class="name">{{ auth()->user()->name }}</div>
                    <div class="role">Customer</div>
                </div>
            </div>
        </div>
    </aside>
    <div class="mobile-overlay" id="mobileOverlay" onclick="document.getElementById('sidebar').classList.remove('mobile-open');this.classList.remove('active')"></div>

    {{-- Main Content --}}
    <main class="main-content">
        <header class="main-header">
            <div class="header-left">
                <button class="sidebar-toggle" onclick="document.getElementById('sidebar').classList.toggle('mobile-open');document.getElementById('mobileOverlay').classList.toggle('active')">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="page-title">@yield('page_title', 'Dashboard')</h1>
            </div>
            <div class="header-right">
                <div class="header-user">
                    <div class="header-user-avatar">{{ auth()->user()->initials ?? substr(auth()->user()->name, 0, 1) }}</div>
                    <div class="header-user-name">{{ auth()->user()->name }}</div>
                </div>
            </div>
        </header>

        <div class="page-content">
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
