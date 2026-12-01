<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pawiwahan Ageng - {{ $invitation->couple_title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --batik-deep: #1F140D;
            --batik-brown: #332014;
            --batik-sogan: #593922;
            --gold-kraton: #D4AF37;
            --gold-light: #F2D279;
            --cream-joglo: #FBF8F2;
            --cream-soft: #F2ECE0;
            --border-sogan: rgba(212, 175, 55, 0.35);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--batik-deep);
            color: var(--cream-joglo);
            line-height: 1.8;
            overflow-x: hidden;
        }

        /* Batik Parang Accent Line */
        .batik-line {
            height: 10px;
            background: repeating-linear-gradient(45deg, #593922, #593922 15px, #D4AF37 15px, #D4AF37 18px, #1F140D 18px, #1F140D 30px);
            border-bottom: 2px solid var(--gold-kraton);
        }

        /* Guest Banner */
        .guest-banner {
            background: #150D08;
            color: var(--gold-light);
            text-align: center;
            padding: 0.85rem 1rem;
            font-size: 0.95rem;
            letter-spacing: 1.5px;
            border-bottom: 1px solid var(--border-sogan);
            position: sticky;
            top: 0;
            z-index: 1001;
        }
        .guest-banner strong { color: #fff; }

        /* Navbar */
        .navbar {
            background: rgba(31, 20, 13, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            border-bottom: 1px solid var(--border-sogan);
            position: sticky;
            top: 45px;
            z-index: 1000;
        }
        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .nav-logo {
            font-family: 'Cinzel', serif;
            font-size: 1.4rem;
            color: var(--gold-light);
            text-decoration: none;
            font-weight: 700;
            letter-spacing: 2px;
        }
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 1.75rem;
        }
        .nav-menu a {
            color: var(--cream-joglo);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            transition: 0.3s;
        }
        .nav-menu a:hover { color: var(--gold-light); }
        .nav-toggle { display: none; background: none; border: none; color: var(--gold-light); font-size: 1.4rem; cursor: pointer; }

        /* Hero */
        .hero {
            position: relative;
            min-height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 5rem 1.5rem;
            background: linear-gradient(rgba(25, 15, 9, 0.8), rgba(15, 9, 5, 0.88)), url('{{ $invitation->cover_photo_url }}') center/cover fixed;
        }
        .hero-card {
            max-width: 820px;
            padding: 4rem 2rem;
            background: rgba(31, 20, 13, 0.88);
            border: 2px solid var(--gold-kraton);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.7), inset 0 0 40px rgba(212, 175, 55, 0.12);
        }
        .javanese-greeting {
            font-family: 'Cormorant Garamond', serif;
            font-style: italic;
            font-size: 1.4rem;
            color: var(--gold-light);
            margin-bottom: 0.5rem;
        }
        .hero-names {
            font-family: 'Cormorant Garamond', serif;
            font-size: 4rem;
            color: #fff;
            line-height: 1.15;
            margin: 1rem 0;
            text-shadow: 0 3px 15px rgba(0,0,0,0.8);
        }
        .hero-names span {
            color: var(--gold-kraton);
            display: block;
            font-size: 2.5rem;
            margin: 0.2rem 0;
            font-family: 'Cinzel', serif;
        }
        .hero-subtitle-jawa {
            font-size: 0.95rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--cream-joglo);
            opacity: 0.85;
            margin-bottom: 1.5rem;
        }

        /* Countdown */
        .countdown-wrap {
            display: flex;
            justify-content: center;
            gap: 1.25rem;
            margin: 2rem 0;
            flex-wrap: wrap;
        }
        .countdown-item {
            background: rgba(15, 9, 5, 0.85);
            border: 1px solid var(--gold-kraton);
            border-radius: 12px;
            padding: 0.85rem 1.25rem;
            min-width: 85px;
            text-align: center;
        }
        .countdown-num {
            font-family: 'Cinzel', serif;
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--gold-light);
            display: block;
            line-height: 1;
        }
        .countdown-unit {
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.7);
        }

        /* Sections */
        .section {
            padding: 6rem 1.5rem;
            position: relative;
        }
        .section-container {
            max-width: 1050px;
            margin: 0 auto;
        }
        .section-head {
            text-align: center;
            margin-bottom: 4rem;
        }
        .section-pretitle {
            font-family: 'Cinzel', serif;
            font-size: 0.9rem;
            letter-spacing: 4px;
            color: var(--gold-kraton);
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }
        .section-main-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3rem;
            color: #fff;
            margin-bottom: 0.75rem;
        }
        .ornament-gunungan {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            color: var(--gold-kraton);
            font-size: 1.3rem;
            margin: 1rem auto 2rem;
        }
        .ornament-gunungan::before, .ornament-gunungan::after {
            content: '';
            width: 70px;
            height: 1px;
            background: var(--gold-kraton);
        }

        /* Couple */
        .couple-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3.5rem;
        }
        .mempelai-card {
            background: rgba(40, 25, 16, 0.75);
            border: 1px solid var(--border-sogan);
            border-radius: 18px;
            padding: 3rem 2rem;
            text-align: center;
            box-shadow: 0 12px 35px rgba(0,0,0,0.5);
        }
        .mempelai-foto-frame {
            width: 200px;
            height: 200px;
            margin: 0 auto 1.75rem;
            border-radius: 50%;
            padding: 6px;
            background: linear-gradient(135deg, #F2D279, #D4AF37, #593922);
            box-shadow: 0 8px 25px rgba(0,0,0,0.6);
        }
        .mempelai-foto-frame img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--batik-deep);
        }
        .mempelai-nama {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.2rem;
            color: var(--gold-light);
            margin-bottom: 0.75rem;
        }
        .mempelai-tiyangsepuh {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.25rem;
            color: rgba(255,255,255,0.85);
            line-height: 1.6;
        }

        /* Events */
        .events-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2.5rem;
        }
        .acara-card {
            background: rgba(40, 25, 16, 0.75);
            border: 1px solid var(--border-sogan);
            border-radius: 16px;
            padding: 3rem 2rem;
            text-align: center;
            border-top: 5px solid var(--gold-kraton);
            box-shadow: 0 12px 35px rgba(0,0,0,0.5);
        }
        .acara-icon {
            width: 75px;
            height: 75px;
            background: linear-gradient(135deg, #F2D279, #D4AF37);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: var(--batik-deep);
        }
        .acara-judul {
            font-family: 'Cinzel', serif;
            font-size: 1.75rem;
            color: var(--gold-light);
            margin-bottom: 0.75rem;
        }
        .acara-waktu {
            font-size: 1.15rem;
            color: #fff;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        .btn-pandom {
            display: inline-block;
            margin-top: 1.5rem;
            padding: 0.75rem 1.75rem;
            border: 1px solid var(--gold-kraton);
            border-radius: 30px;
            color: var(--gold-light);
            text-decoration: none;
            font-size: 0.85rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-pandom:hover {
            background: var(--gold-kraton);
            color: var(--batik-deep);
        }

        /* Story Zigzag */
        .story-zigzag {
            max-width: 950px;
            margin: 0 auto;
        }
        .story-item {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            margin-bottom: 4.5rem;
        }
        .story-item.reverse { direction: rtl; }
        .story-item.reverse > * { direction: ltr; }
        .story-img-box {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            border: 3px solid var(--gold-kraton);
            aspect-ratio: 4/3;
            box-shadow: 0 12px 35px rgba(0,0,0,0.6);
        }
        .story-img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .story-date-tag {
            display: inline-block;
            padding: 0.3rem 1rem;
            background: rgba(212, 175, 55, 0.15);
            border: 1px solid var(--gold-kraton);
            border-radius: 20px;
            color: var(--gold-light);
            font-size: 0.8rem;
            letter-spacing: 2px;
            margin-bottom: 0.75rem;
        }
        .story-heading {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.2rem;
            color: #fff;
            margin-bottom: 0.75rem;
        }
        .story-narasi {
            color: rgba(255,255,255,0.8);
            line-height: 1.8;
            font-size: 0.95rem;
        }

        /* Gallery */
        .galeri-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }
        .galeri-card {
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid var(--border-sogan);
            aspect-ratio: 1;
        }
        .galeri-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.4s;
        }
        .galeri-card:hover img { transform: scale(1.08); }

        /* Amplop Digital */
        .amplop-kotak {
            max-width: 580px;
            margin: 0 auto;
            background: rgba(40, 25, 16, 0.85);
            border: 2px solid var(--gold-kraton);
            border-radius: 20px;
            padding: 3rem 2.5rem;
            text-align: center;
            box-shadow: 0 15px 45px rgba(0,0,0,0.6);
        }
        .amplop-rekening-box {
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: 3px;
            color: #fff;
            margin: 1rem 0;
            background: rgba(15, 9, 5, 0.8);
            padding: 0.85rem 1.5rem;
            border-radius: 10px;
            border: 1px dashed var(--gold-kraton);
        }
        .btn-salin {
            width: 100%;
            padding: 1rem 2rem;
            background: linear-gradient(135deg, #F2D279, #D4AF37);
            color: var(--batik-deep);
            border: none;
            border-radius: 30px;
            font-family: 'Cinzel', serif;
            font-size: 0.95rem;
            font-weight: 700;
            letter-spacing: 2px;
            cursor: pointer;
            transition: 0.3s;
            text-transform: uppercase;
        }
        .btn-salin:hover { opacity: 0.9; transform: translateY(-2px); }

        /* RSVP */
        .rsvp-form-container {
            max-width: 600px;
            margin: 0 auto;
            background: rgba(40, 25, 16, 0.85);
            border: 1px solid var(--border-sogan);
            border-radius: 20px;
            padding: 3rem 2.5rem;
            box-shadow: 0 15px 45px rgba(0,0,0,0.6);
        }
        .form-input-jawa {
            width: 100%;
            padding: 1rem 1.25rem;
            background: rgba(15, 9, 5, 0.75);
            border: 1px solid var(--border-sogan);
            border-radius: 10px;
            color: #fff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.95rem;
            margin-bottom: 1.25rem;
            transition: border-color 0.3s;
        }
        .form-input-jawa:focus {
            outline: none;
            border-color: var(--gold-light);
        }
        .form-input-jawa option { background: var(--batik-deep); color: #fff; }

        /* Wishes */
        .wishes-container {
            max-width: 700px;
            margin: 3.5rem auto 0;
        }
        .wish-bubble {
            background: rgba(31, 20, 13, 0.85);
            border-left: 4px solid var(--gold-kraton);
            border-radius: 8px;
            padding: 1.25rem 1.5rem;
            margin-bottom: 1rem;
        }
        .wish-pengirim {
            font-weight: 700;
            color: var(--gold-light);
        }

        /* Music */
        .music-floater {
            position: fixed;
            bottom: 25px;
            right: 25px;
            z-index: 9999;
        }
        .music-btn {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: linear-gradient(135deg, #F2D279, #D4AF37);
            color: var(--batik-deep);
            border: 2px solid #fff;
            font-size: 1.3rem;
            cursor: pointer;
            box-shadow: 0 5px 20px rgba(0,0,0,0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
        }
        .music-btn.playing { animation: spin 4s linear infinite; }
        @keyframes spin { 100% { transform: rotate(360deg); } }

        /* Footer */
        .footer {
            background: #110B07;
            border-top: 1px solid var(--border-sogan);
            padding: 4rem 1.5rem 3rem;
            text-align: center;
        }
        .footer-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.8rem;
            color: var(--gold-light);
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            /* Navbar */
            .navbar { position: sticky; top: 0; z-index: 999; }
            .nav-menu { display: none; flex-direction: column; position: absolute; top: 100%; left: 0; right: 0; background: var(--java-cream, #fdf8f0); padding: 1rem; gap: 0.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.2); }
            .nav-menu.mobile-open { display: flex; }
            .nav-toggle { display: block; }
            .nav-logo { max-width: 140px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

            /* Hero */
            .hero { min-height: 100svh; }
            .hero-names { font-size: 2.8rem; line-height: 1.1; }
            .hero-names span { font-size: 2rem; }

            /* Countdown — 4-kolom grid */
            .countdown-wrap { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.5rem; max-width: 360px; margin: 2rem auto; }
            .countdown-item { min-width: 0; padding: 0.75rem 0.25rem; }
            .countdown-num { font-size: 1.6rem; }
            .countdown-unit { font-size: 0.65rem; }

            /* Layout */
            .couple-grid { grid-template-columns: 1fr; gap: 2.5rem; }
            .events-layout { grid-template-columns: 1fr; }
            .story-item, .story-item.reverse { grid-template-columns: 1fr; direction: ltr; gap: 2rem; }
            .story-img-wrap { order: -1; }
            .galeri-grid { grid-template-columns: 1fr 1fr; }

            /* Amplop */
            .amplop-rekening-box { font-size: 1.5rem; word-break: break-all; }
            .amplop-card { padding: 1.5rem 1rem; }
            .copy-btn, .amplop-btn { width: 100%; text-align: center; }

            /* RSVP */
            .rsvp-grid, .rsvp-form-row { grid-template-columns: 1fr; }

            /* Section */
            .section { padding: 4rem 1.25rem; }
        }

        @media (max-width: 480px) {
            .hero-names { font-size: 2.2rem; }
            .guest-banner { font-size: 0.8rem; padding: 0.6rem 1rem; }
        }
    </style>
</head>
<body>
    @php
        $guestName = isset($guestName) ? $guestName : request('to', request('guest', 'Tamu Undangan'));
    @endphp

    <div class="batik-line"></div>

    <!-- Guest Personal Banner -->
    <div class="guest-banner">
        Katur Dhumateng Panjenenganipun: <strong>{{ $guestName }}</strong>
    </div>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="#home" class="nav-logo">{{ substr($invitation->bride_name, 0, 1) }} & {{ substr($invitation->groom_name, 0, 1) }}</a>
            <ul class="nav-menu">
                <li><a href="#home">Pambuka</a></li>
                <li><a href="#couple">Penganten</a></li>
                <li><a href="#events">Pawiwahan</a></li>
                <li><a href="#story">Cariyos</a></li>
                <li><a href="#gallery">Galeri</a></li>
                @if($invitation->bank_name)<li><a href="#amplop">Kado</a></li>@endif
                <li><a href="#rsvp">RSVP</a></li>
            </ul>
            <button class="nav-toggle" onclick="toggleNav()"><i class="fas fa-bars"></i></button>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero" id="home">
        <div class="hero-card">
            <p class="javanese-greeting">Serat Ulem Pawiwahan Ageng</p>
            <p class="hero-subtitle-jawa">Mugi Rahayu Sagung Dumadi</p>
            <h1 class="hero-names">
                {{ $invitation->bride_name }}
                <span>&amp;</span>
                {{ $invitation->groom_name }}
            </h1>
            <p style="color:var(--gold-light);letter-spacing:2px;font-size:1.15rem;margin-bottom:1.5rem">
                {{ $invitation->wedding_date_formatted ?? 'Dinten Ingkang Mulyo' }}
            </p>

            <!-- Countdown -->
            <div class="countdown-wrap" id="countdown">
                <div class="countdown-item"><span class="countdown-num" id="days">00</span><span class="countdown-unit">Dinten</span></div>
                <div class="countdown-item"><span class="countdown-num" id="hours">00</span><span class="countdown-unit">Jam</span></div>
                <div class="countdown-item"><span class="countdown-num" id="minutes">00</span><span class="countdown-unit">Menit</span></div>
                <div class="countdown-item"><span class="countdown-num" id="seconds">00</span><span class="countdown-unit">Detik</span></div>
            </div>

            <a href="#events" class="btn-pandom" style="margin-top:1rem;display:inline-block">
                <i class="fas fa-calendar-alt"></i> Mirsani Wekdal Acara
            </a>
        </div>
    </section>

    <!-- Couple Section -->
    <section class="section" id="couple">
        <div class="section-container">
            <div class="section-head">
                <p class="section-pretitle">Kekalih Penganten</p>
                <h2 class="section-main-title">Sri Panganten Sekalian</h2>
                <div class="ornament-gunungan">❖</div>
                <p style="max-width:650px;margin:0 auto;color:rgba(255,255,255,0.75)">
                    Nyuwun lumunturing sih nugraha Gusti Ingkang Maha Welas Asih, keparengo kula sakulawarga ngaturaken serat ulem pawiwahanipun putra-putri kula:
                </p>
            </div>

            <div class="couple-grid">
                <!-- Mempelai Wanita -->
                <div class="mempelai-card">
                    <div class="mempelai-foto-frame">
                        <img src="{{ $invitation->bride_photo_url }}" alt="{{ $invitation->bride_name }}">
                    </div>
                    <h3 class="mempelai-nama">{{ $invitation->bride_name }}</h3>
                    <p class="mempelai-tiyangsepuh">
                        Putri kinasih saking:<br>
                        <strong>Bapak {{ $invitation->bride_father ?? '-' }}</strong><br>
                        &amp; <strong>Ibu {{ $invitation->bride_mother ?? '-' }}</strong>
                    </p>
                </div>

                <!-- Mempelai Pria -->
                <div class="mempelai-card">
                    <div class="mempelai-foto-frame">
                        <img src="{{ $invitation->groom_photo_url }}" alt="{{ $invitation->groom_name }}">
                    </div>
                    <h3 class="mempelai-nama">{{ $invitation->groom_name }}</h3>
                    <p class="mempelai-tiyangsepuh">
                        Putra kinasih saking:<br>
                        <strong>Bapak {{ $invitation->groom_father ?? '-' }}</strong><br>
                        &amp; <strong>Ibu {{ $invitation->groom_mother ?? '-' }}</strong>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Events Section -->
    <section class="section" id="events" style="background:rgba(20,12,7,0.7)">
        <div class="section-container">
            <div class="section-head">
                <p class="section-pretitle">Reroncening Adicara</p>
                <h2 class="section-main-title">Wekdal &amp; Papan Palenggahan</h2>
                <div class="ornament-gunungan">❖</div>
            </div>

            <div class="events-layout">
                <!-- Akad Nikah -->
                <div class="acara-card">
                    <div class="acara-icon"><i class="fas fa-ring"></i></div>
                    <h3 class="acara-judul">Ijab Qobul</h3>
                    <p class="acara-waktu">
                        {{ $invitation->akad_date?->format('d F Y') ?? $invitation->wedding_date_formatted ?? '-' }}
                        <br>{{ $invitation->akad_time ?? '09:00' }} WIB
                    </p>
                    <p style="color:rgba(255,255,255,0.8);font-size:0.95rem;line-height:1.7">
                        <i class="fas fa-map-marker-alt" style="color:var(--gold-kraton)"></i><br>
                        <strong>{{ $invitation->venue_name ?? 'Papan Ijab' }}</strong><br>
                        {{ $invitation->venue_address ?? '-' }}
                    </p>
                </div>

                <!-- Resepsi -->
                <div class="acara-card">
                    <div class="acara-icon"><i class="fas fa-glass-cheers"></i></div>
                    <h3 class="acara-judul">Resepsi / Pahargyan</h3>
                    <p class="acara-waktu">
                        {{ $invitation->wedding_date_formatted ?? '-' }}
                        <br>{{ $invitation->wedding_time ?? '11:00' }} WIB
                    </p>
                    <p style="color:rgba(255,255,255,0.8);font-size:0.95rem;line-height:1.7">
                        <i class="fas fa-map-marker-alt" style="color:var(--gold-kraton)"></i><br>
                        <strong>{{ $invitation->reception_venue ?? $invitation->venue_name ?? 'Papan Pahargyan' }}</strong><br>
                        {{ $invitation->reception_address ?? $invitation->venue_address ?? '-' }}
                    </p>
                </div>
            </div>

            @if($invitation->venue_map_link)
            <div style="text-align:center;margin-top:3rem">
                <a href="{{ $invitation->venue_map_link }}" target="_blank" class="btn-pandom">
                    <i class="fas fa-map-marked-alt"></i> Pandom Dhateng Papan Palenggahan (Google Maps)
                </a>
            </div>
            @endif
        </div>
    </section>

    <!-- Story Zigzag -->
    @if($invitation->love_story_milestones && count($invitation->love_story_milestones) > 0)
    <section class="section" id="story">
        <div class="section-container">
            <div class="section-head">
                <p class="section-pretitle">Lampahing Katresnan</p>
                <h2 class="section-main-title">Cariyos Katresnan Sekalian</h2>
                <div class="ornament-gunungan">❖</div>
            </div>

            <div class="story-zigzag">
                @foreach($invitation->love_story_milestones as $idx => $m)
                @php $isRev = $idx % 2 !== 0; @endphp
                <div class="story-item {{ $isRev ? 'reverse' : '' }}">
                    <div>
                        @if(!empty($m['photo']))
                        <div class="story-img-box">
                            <img src="{{ str_starts_with($m['photo'], 'http') ? $m['photo'] : asset('storage/'.$m['photo']) }}" alt="{{ $m['title'] ?? 'Momen' }}">
                        </div>
                        @else
                        <div class="story-img-box" style="display:flex;align-items:center;justify-content:center;background:rgba(0,0,0,0.3)">
                            <i class="fas fa-heart" style="font-size:3rem;color:var(--gold-kraton);opacity:0.4"></i>
                        </div>
                        @endif
                    </div>
                    <div>
                        @if(!empty($m['date']))<span class="story-date-tag">{{ $m['date'] }}</span>@endif
                        <h3 class="story-heading">{{ $m['title'] ?? 'Momen' }}</h3>
                        @if(!empty($m['description']))<p class="story-narasi">{{ $m['description'] }}</p>@endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @elseif($invitation->love_story)
    <section class="section" id="story">
        <div class="section-container">
            <div class="section-head">
                <p class="section-pretitle">Lampahing Katresnan</p>
                <h2 class="section-main-title">Cariyos Katresnan Sekalian</h2>
                <div class="ornament-gunungan">❖</div>
            </div>
            <div style="max-width:750px;margin:0 auto;text-align:center;color:rgba(255,255,255,0.85);font-size:1.1rem;line-height:2">
                {!! nl2br(e($invitation->love_story)) !!}
            </div>
        </div>
    </section>
    @endif

    <!-- Gallery -->
    <section class="section" id="gallery" style="background:rgba(20,12,7,0.7)">
        <div class="section-container">
            <div class="section-head">
                <p class="section-pretitle">Momen Rinonce</p>
                <h2 class="section-main-title">Galeri Katresnan</h2>
                <div class="ornament-gunungan">❖</div>
            </div>

            <div class="galeri-grid">
                @foreach($invitation->gallery_photo_urls as $img)
                <div class="galeri-card">
                    <img src="{{ $img }}" alt="Galeri">
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Amplop Digital -->
    @if($invitation->bank_name)
    <section class="section" id="amplop">
        <div class="section-container">
            <div class="section-head">
                <p class="section-pretitle">Tandha Katresnan</p>
                <h2 class="section-main-title">Kado Digital</h2>
                <div class="ornament-gunungan">❖</div>
                <p style="color:rgba(255,255,255,0.7);max-width:600px;margin:0 auto">
                    Donga pangestu panjenengan dados peparing ingkang paling aji tumrap penganten kekalih. Menawi kepareng paring tandha tresna, saged lumantar rekening menika:
                </p>
            </div>

            <div class="amplop-kotak">
                <div style="font-size:2.8rem;color:var(--gold-light);margin-bottom:1rem"><i class="fas fa-wallet"></i></div>
                <p style="font-family:'Cinzel',serif;font-size:1.75rem;color:var(--gold-light);margin-bottom:0.5rem;font-weight:700">{{ $invitation->bank_name }}</p>
                <div class="amplop-rekening-box">{{ $invitation->bank_account_number }}</div>
                <p style="color:rgba(255,255,255,0.85);font-size:1.1rem;margin-bottom:1.75rem">Atas Nama: <strong>{{ $invitation->bank_account_name }}</strong></p>
                <button type="button" class="btn-salin" onclick="salinNomerRekening('{{ $invitation->bank_account_number }}', this)">
                    <i class="fas fa-copy"></i> Salin Nomer Rekening
                </button>
            </div>
        </div>
    </section>
    @endif

    <!-- RSVP Section -->
    <section class="section" id="rsvp" style="background:rgba(20,12,7,0.7)">
        <div class="section-container">
            <div class="section-head">
                <p class="section-pretitle">Palapuran Rawuh</p>
                <h2 class="section-main-title">Konfirmasi &amp; Donga Pangestu</h2>
                <div class="ornament-gunungan">❖</div>
            </div>

            @if(session('rsvp_success'))
            <div style="background:rgba(16,185,129,0.25);border:1px solid #10b981;color:#fff;padding:1.25rem;border-radius:12px;max-width:600px;margin:0 auto 2rem;text-align:center">
                <i class="fas fa-check-circle"></i> {{ session('rsvp_success') }}
            </div>
            @endif
            @if(session('wish_success'))
            <div style="background:rgba(212,175,55,0.25);border:1px solid var(--gold-kraton);color:#fff;padding:1.25rem;border-radius:12px;max-width:600px;margin:0 auto 2rem;text-align:center">
                <i class="fas fa-heart"></i> {{ session('wish_success') }}
            </div>
            @endif

            <div class="rsvp-form-container">
                <form method="POST" action="{{ route('invitation.rsvp', $invitation->invitation_code) }}">
                    @csrf
                    <input type="text" name="name" class="form-input-jawa" value="{{ old('name', $guestName !== 'Tamu Undangan' ? $guestName : '') }}" required placeholder="Asma Jangkep Panjenengan">
                    <input type="tel" name="phone" class="form-input-jawa" value="{{ old('phone') }}" placeholder="Nomer WhatsApp">
                    <select name="rsvp_status" class="form-input-jawa" required>
                        <option value="attending">Inggih, Kula Badhe Rawuh</option>
                        <option value="not_attending">Nyuwun Pangapunten, Dereng Saged Rawuh</option>
                        <option value="maybe">Taksih Rangu-rangu</option>
                    </select>
                    <input type="number" name="attending_count" class="form-input-jawa" value="1" min="1" max="10" placeholder="Gunggung Tamu Ingkang Rawuh">
                    <textarea name="message" class="form-input-jawa" rows="4" placeholder="Serat donga pangestu dhumateng kekalih penganten..."></textarea>
                    <button type="submit" class="btn-salin"><i class="fas fa-paper-plane"></i> Kirim Konfirmasi &amp; Donga</button>
                </form>
            </div>

            <!-- Wishes -->
            @if($invitation->wishes->isNotEmpty())
            <div class="wishes-container">
                <h3 style="font-family:'Cormorant Garamond',serif;font-size:2rem;color:var(--gold-light);text-align:center;margin-bottom:1.5rem">
                    <i class="fas fa-comments"></i> Donga Pangestu Para Rawuh
                </h3>
                @foreach($invitation->wishes as $w)
                <div class="wish-bubble">
                    <div class="wish-pengirim"><i class="fas fa-user-circle"></i> {{ $w->guest_name }}</div>
                    <div style="color:rgba(255,255,255,0.85);font-size:0.95rem;margin-top:0.4rem">{{ $w->message }}</div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </section>

    <!-- Floating Music -->
    <div class="music-floater">
        <audio id="bgMusic" loop preload="auto">
            <source src="{{ $invitation->custom_music ?? 'https://www.bensound.com/bensound-music/bensound-love.mp3' }}" type="audio/mpeg">
        </audio>
        <button id="musicToggle" class="music-btn" onclick="toggleAudio()" title="Gendhing Gamelan">
            <i class="fas fa-music" id="musicIcon"></i>
        </button>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p class="footer-title">{{ $invitation->couple_title }}</p>
        <p style="color:var(--gold-light);letter-spacing:2px;font-size:1rem;margin-bottom:0.75rem">
            "Mugi Gusti Kang Murbeng Dumadi Tansah Maringi Berkah Katresnan"
        </p>
        <p style="color:rgba(255,255,255,0.5);font-size:0.85rem">
            Pawiwahan Ageng Adat Jawi &copy; {{ date('Y') }}
        </p>
    </footer>

    <script>
        function updateCountdown() {
            @if($invitation->wedding_date)
                const target = new Date('{{ $invitation->wedding_date->format('Y-m-d') }}T{{ $invitation->wedding_time ?? '09:00' }}:00').getTime();
            @else
                const target = new Date().getTime() + (30 * 24 * 60 * 60 * 1000);
            @endif
            const now = new Date().getTime();
            const diff = target - now;

            if (diff > 0) {
                document.getElementById('days').textContent = Math.floor(diff / (1000 * 60 * 60 * 24)).toString().padStart(2, '0');
                document.getElementById('hours').textContent = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)).toString().padStart(2, '0');
                document.getElementById('minutes').textContent = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60)).toString().padStart(2, '0');
                document.getElementById('seconds').textContent = Math.floor((diff % (1000 * 60)) / 1000).toString().padStart(2, '0');
            }
        }
        setInterval(updateCountdown, 1000);
        updateCountdown();

        let played = false;
        function toggleAudio() {
            const audio = document.getElementById('bgMusic');
            const btn = document.getElementById('musicToggle');
            const icon = document.getElementById('musicIcon');
            if (audio.paused) {
                audio.play().then(() => {
                    btn.classList.add('playing');
                    icon.className = 'fas fa-pause';
                }).catch(() => {});
            } else {
                audio.pause();
                btn.classList.remove('playing');
                icon.className = 'fas fa-music';
            }
        }
        document.addEventListener('click', function() {
            if (!played) {
                const audio = document.getElementById('bgMusic');
                audio.play().then(() => {
                    document.getElementById('musicToggle').classList.add('playing');
                    document.getElementById('musicIcon').className = 'fas fa-pause';
                }).catch(() => {});
                played = true;
            }
        }, { once: true });

        function toggleNav() {
            const m = document.querySelector('.nav-menu');
            m.style.display = (m.style.display === 'flex') ? 'none' : 'flex';
        }

        function salinNomerRekening(rek, btn) {
            navigator.clipboard.writeText(rek).then(() => {
                const orig = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i> Nomer Rekening Kasalin!';
                btn.style.background = '#10b981';
                btn.style.color = '#fff';
                setTimeout(() => {
                    btn.innerHTML = orig;
                    btn.style.background = '';
                    btn.style.color = '';
                }, 2000);
            });
        }
    </script>
    @include('invitation-templates.partials.quick-nav')
</body>
</html>
