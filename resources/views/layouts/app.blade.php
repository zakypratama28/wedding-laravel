<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Platform undangan pernikahan digital terlengkap')">
    <title>@yield('title', 'Weddintation') - Undangan Pernikahan Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/logo-weddintation.svg') }}">
    @vite(['resources/css/app.css', 'resources/css/landing.css'])
    @stack('styles')
</head>
<body>
    {{-- Navbar --}}
    <nav class="navbar" id="navbar">
        <div class="container">
            <a href="{{ route('home') }}" class="navbar-brand">
                <div class="navbar-brand-icon"><img src="{{ asset('assets/img/logo-weddintation.svg') }}" alt=""></div>
                <span class="navbar-brand-text">Weddintation</span>
            </a>
            <ul class="navbar-menu">
                <li><a href="{{ route('home') }}#features">Fitur</a></li>
                <li><a href="{{ route('templates') }}">Template</a></li>
                <li><a href="{{ route('aqiqah.landing') }}">Aqiqah</a></li>
                <li><a href="{{ route('home') }}#pricing">Harga</a></li>
                <li><a href="{{ route('faq') }}">FAQ</a></li>
                @auth
                    <li class="navbar-mobile-auth"><a href="{{ route('dashboard.index') }}">Dashboard</a></li>
                @else
                    <li class="navbar-mobile-auth"><a href="{{ route('login') }}">Masuk</a></li>
                    <li class="navbar-mobile-auth"><a href="{{ route('register') }}" class="btn btn-primary">Coba Gratis</a></li>
                @endauth
            </ul>
            <div class="navbar-actions">
                @auth
                    <a href="{{ route('dashboard.index') }}" class="btn btn-primary">
                        <i class="fas fa-th-large"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Coba Gratis</a>
                @endauth
            </div>
            <button class="mobile-toggle" aria-label="Buka menu" onclick="this.closest('nav').querySelector('.navbar-menu').classList.toggle('show')">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    @yield('content')

    {{-- Footer --}}
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div class="footer-brand">
                        <div class="footer-brand-icon"><img src="{{ asset('assets/img/logo-weddintation.svg') }}" alt=""></div>
                        <span class="footer-brand-text">Weddintation</span>
                    </div>
                    <p class="footer-description">Platform undangan digital untuk pernikahan dan aqiqah.</p>
                    <div class="social-links">
                        <a href="https://instagram.com/zkyypratama" class="social-link" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="https://wa.me/6289513754549" class="social-link" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div>
                    <h4 class="footer-title">Produk</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('templates') }}">Template Design</a></li>
                        <li><a href="{{ route('aqiqah.landing') }}">Undangan Aqiqah</a></li>
                        <li><a href="{{ route('home') }}#features">Fitur</a></li>
                        <li><a href="{{ route('home') }}#pricing">Harga</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="footer-title">Support</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('faq') }}">FAQ</a></li>
                        <li><a href="#">Hubungi Kami</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="footer-title">Legal</h4>
                    <ul class="footer-links">
                        <li><a href="#">Syarat & Ketentuan</a></li>
                        <li><a href="#">Kebijakan Privasi</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} Weddintation. All rights reserved.</p>
                <p>Made with <i class="fas fa-heart" style="color:#ef4444"></i> in Indonesia</p>
            </div>
        </div>
    </footer>

    <script>
        window.addEventListener('scroll', () => {
            document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 50);
        });
    </script>
    @stack('scripts')
</body>
</html>
