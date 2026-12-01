<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Walimatul 'Ursy - {{ $invitation->couple_title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&family=Cinzel:wght@400;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --bg-maroon-deep: #420409;
            --bg-maroon: #630811;
            --bg-maroon-light: #7E121C;
            --gold-bright: #F7D070;
            --gold: #D4AF37;
            --gold-dark: #9E7D1A;
            --gold-gradient: linear-gradient(135deg, #F9E29D 0%, #D4AF37 50%, #9E7D1A 100%);
            --text-gold: #F7D070;
            --cream: #FFFDF9;
            --cream-soft: #F9F3EA;
            --dark-card: rgba(45, 4, 8, 0.75);
            --border-gold: rgba(212, 175, 55, 0.4);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-maroon-deep);
            color: var(--cream);
            line-height: 1.8;
            overflow-x: hidden;
        }

        /* Bugis Geometric Pattern Border */
        .bugis-pattern-bar {
            height: 12px;
            background: repeating-linear-gradient(45deg, var(--gold) 0, var(--gold) 10px, var(--bg-maroon) 10px, var(--bg-maroon) 20px);
            border-bottom: 2px solid var(--gold-bright);
        }

        /* Guest Banner */
        .guest-banner {
            background: #250205;
            color: var(--gold-bright);
            text-align: center;
            padding: 0.85rem 1rem;
            font-size: 0.95rem;
            letter-spacing: 1.5px;
            border-bottom: 1px solid var(--gold);
            position: sticky;
            top: 0;
            z-index: 1001;
        }
        .guest-banner strong {
            color: #fff;
            text-shadow: 0 0 10px rgba(247, 208, 112, 0.5);
        }

        /* Navbar */
        .navbar {
            background: rgba(45, 4, 8, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            border-bottom: 1px solid var(--border-gold);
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
            font-family: 'Cinzel Decorative', serif;
            font-size: 1.5rem;
            color: var(--gold-bright);
            text-decoration: none;
            font-weight: 700;
        }
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 1.75rem;
        }
        .nav-menu a {
            color: var(--cream);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            transition: 0.3s;
        }
        .nav-menu a:hover { color: var(--gold-bright); }
        .nav-toggle { display: none; background: none; border: none; color: var(--gold-bright); font-size: 1.5rem; cursor: pointer; }

        /* Typography */
        .font-ethnic { font-family: 'Cinzel Decorative', serif; }
        .font-serif { font-family: 'Cormorant Garamond', serif; }
        .font-classic { font-family: 'Cinzel', serif; }

        /* Hero */
        .hero {
            position: relative;
            min-height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 5rem 1.5rem;
            background: linear-gradient(rgba(50, 4, 8, 0.78), rgba(30, 2, 5, 0.88)), url('{{ $invitation->cover_photo_url }}') center/cover fixed;
        }
        .hero-box {
            max-width: 800px;
            padding: 3.5rem 2rem;
            background: rgba(35, 2, 6, 0.82);
            border: 2px solid var(--gold);
            border-radius: 20px;
            box-shadow: 0 15px 50px rgba(0,0,0,0.6), inset 0 0 30px rgba(212, 175, 55, 0.15);
            position: relative;
        }
        .hero-box::before, .hero-box::after {
            content: '❖';
            position: absolute;
            font-size: 1.5rem;
            color: var(--gold-bright);
        }
        .hero-box::before { top: 10px; left: 15px; }
        .hero-box::after { bottom: 10px; right: 15px; }

        .hero-bismillah {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            color: var(--gold-bright);
            margin-bottom: 1rem;
            letter-spacing: 2px;
        }
        .hero-tagline {
            font-size: 0.95rem;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 1.25rem;
        }
        .hero-names {
            font-family: 'Cinzel Decorative', serif;
            font-size: 3.5rem;
            font-weight: 700;
            color: #fff;
            line-height: 1.2;
            text-shadow: 0 4px 20px rgba(0,0,0,0.8);
            margin-bottom: 1rem;
        }
        .hero-names span {
            color: var(--gold-bright);
            display: block;
            font-size: 2.2rem;
            margin: 0.2rem 0;
        }
        .hero-bugis-title {
            font-family: 'Cormorant Garamond', serif;
            font-style: italic;
            font-size: 1.35rem;
            color: #F9E29D;
            margin-bottom: 2rem;
        }

        /* Countdown */
        .countdown-grid {
            display: flex;
            justify-content: center;
            gap: 1.25rem;
            margin: 2rem 0;
            flex-wrap: wrap;
        }
        .countdown-box {
            background: rgba(10, 0, 2, 0.7);
            border: 1px solid var(--gold);
            border-radius: 12px;
            padding: 0.85rem 1.25rem;
            min-width: 85px;
            text-align: center;
        }
        .countdown-val {
            font-family: 'Cinzel', serif;
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--gold-bright);
            display: block;
            line-height: 1;
        }
        .countdown-lbl {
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
        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }
        .section-subtitle {
            font-family: 'Cinzel Decorative', serif;
            font-size: 1.2rem;
            color: var(--gold);
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }
        .section-title {
            font-family: 'Cinzel', serif;
            font-size: 2.5rem;
            color: #fff;
            margin-bottom: 1rem;
        }
        .ornament-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            color: var(--gold);
            font-size: 1.2rem;
            margin: 1rem auto 2rem;
        }
        .ornament-divider::before, .ornament-divider::after {
            content: '';
            width: 80px;
            height: 1px;
            background: var(--gold-gradient);
        }

        /* Couple Section */
        .couple-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3.5rem;
        }
        .couple-card {
            background: var(--dark-card);
            border: 1px solid var(--border-gold);
            border-radius: 18px;
            padding: 3rem 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
            position: relative;
        }
        .couple-img-wrap {
            width: 200px;
            height: 200px;
            margin: 0 auto 1.75rem;
            border-radius: 50%;
            padding: 6px;
            background: var(--gold-gradient);
            box-shadow: 0 8px 25px rgba(0,0,0,0.5);
        }
        .couple-img-wrap img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--bg-maroon-deep);
        }
        .couple-title {
            font-family: 'Cinzel Decorative', serif;
            font-size: 1.8rem;
            color: var(--gold-bright);
            margin-bottom: 0.75rem;
        }
        .couple-parent {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.2rem;
            color: rgba(255,255,255,0.85);
            line-height: 1.6;
        }

        /* Events Section */
        .events-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2.5rem;
        }
        .event-card {
            background: var(--dark-card);
            border: 1px solid var(--border-gold);
            border-radius: 16px;
            padding: 3rem 2rem;
            text-align: center;
            border-top: 5px solid var(--gold);
            box-shadow: 0 12px 35px rgba(0,0,0,0.4);
        }
        .event-icon-box {
            width: 75px;
            height: 75px;
            background: var(--gold-gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: var(--bg-maroon-deep);
        }
        .event-card-title {
            font-family: 'Cinzel', serif;
            font-size: 1.75rem;
            color: var(--gold-bright);
            margin-bottom: 0.75rem;
        }
        .event-datetime {
            font-size: 1.1rem;
            color: #fff;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        .event-venue {
            color: rgba(255,255,255,0.8);
            font-size: 0.95rem;
            line-height: 1.7;
        }
        .btn-maps {
            display: inline-block;
            margin-top: 1.5rem;
            padding: 0.75rem 1.75rem;
            border: 1px solid var(--gold);
            border-radius: 30px;
            color: var(--gold-bright);
            text-decoration: none;
            font-size: 0.85rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-maps:hover {
            background: var(--gold);
            color: var(--bg-maroon-deep);
        }

        /* Zigzag Story */
        .story-timeline {
            max-width: 950px;
            margin: 0 auto;
        }
        .story-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            margin-bottom: 4.5rem;
        }
        .story-row.reverse {
            direction: rtl;
        }
        .story-row.reverse > * {
            direction: ltr;
        }
        .story-photo-box {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            border: 3px solid var(--gold);
            aspect-ratio: 4/3;
            box-shadow: 0 12px 35px rgba(0,0,0,0.5);
        }
        .story-photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .story-text-box {
            padding: 1rem;
        }
        .story-date-badge {
            display: inline-block;
            padding: 0.35rem 1rem;
            background: rgba(212, 175, 55, 0.15);
            border: 1px solid var(--gold);
            border-radius: 20px;
            color: var(--gold-bright);
            font-size: 0.8rem;
            letter-spacing: 2px;
            margin-bottom: 0.75rem;
            text-transform: uppercase;
        }
        .story-title {
            font-family: 'Cinzel', serif;
            font-size: 1.85rem;
            color: #fff;
            margin-bottom: 0.75rem;
        }
        .story-desc {
            color: rgba(255,255,255,0.78);
            line-height: 1.8;
            font-size: 0.95rem;
        }

        /* Gallery */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }
        .gallery-card {
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid var(--border-gold);
            aspect-ratio: 1;
            position: relative;
        }
        .gallery-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .gallery-card:hover img {
            transform: scale(1.08);
        }

        /* Amplop Digital */
        .amplop-box {
            max-width: 580px;
            margin: 0 auto;
            background: var(--dark-card);
            border: 2px solid var(--gold);
            border-radius: 20px;
            padding: 3rem 2.5rem;
            text-align: center;
            box-shadow: 0 15px 45px rgba(0,0,0,0.5);
        }
        .amplop-icon {
            font-size: 2.75rem;
            color: var(--gold-bright);
            margin-bottom: 1rem;
        }
        .amplop-bank {
            font-family: 'Cinzel', serif;
            font-size: 1.75rem;
            color: var(--gold-bright);
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .amplop-number {
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: 3px;
            color: #fff;
            margin-bottom: 0.5rem;
            background: rgba(0,0,0,0.3);
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            border: 1px dashed var(--gold);
        }
        .amplop-name {
            color: rgba(255,255,255,0.85);
            font-size: 1.1rem;
            margin-bottom: 1.75rem;
        }
        .btn-gold {
            display: inline-block;
            width: 100%;
            padding: 1rem 2rem;
            background: var(--gold-gradient);
            color: var(--bg-maroon-deep);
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
        .btn-gold:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        /* RSVP */
        .rsvp-form-box {
            max-width: 600px;
            margin: 0 auto;
            background: var(--dark-card);
            border: 1px solid var(--border-gold);
            border-radius: 20px;
            padding: 3rem 2.5rem;
            box-shadow: 0 15px 45px rgba(0,0,0,0.5);
        }
        .form-group { margin-bottom: 1.5rem; }
        .form-input {
            width: 100%;
            padding: 1rem 1.25rem;
            background: rgba(15, 0, 3, 0.75);
            border: 1px solid var(--border-gold);
            border-radius: 10px;
            color: #fff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.95rem;
            transition: border-color 0.3s;
        }
        .form-input:focus {
            outline: none;
            border-color: var(--gold-bright);
        }
        .form-input option { background: var(--bg-maroon-deep); color: #fff; }

        /* Wishes */
        .wishes-box {
            max-width: 700px;
            margin: 3.5rem auto 0;
        }
        .wish-item {
            background: rgba(30, 2, 5, 0.7);
            border-left: 4px solid var(--gold);
            border-radius: 8px;
            padding: 1.25rem 1.5rem;
            margin-bottom: 1rem;
        }
        .wish-name {
            font-weight: 700;
            color: var(--gold-bright);
            font-size: 1rem;
        }
        .wish-text {
            color: rgba(255,255,255,0.85);
            font-size: 0.95rem;
            margin-top: 0.4rem;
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
            background: var(--gold-gradient);
            color: var(--bg-maroon-deep);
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
            background: #180103;
            border-top: 1px solid var(--border-gold);
            padding: 4rem 1.5rem 3rem;
            text-align: center;
        }
        .footer-logo {
            font-family: 'Cinzel Decorative', serif;
            font-size: 2.2rem;
            color: var(--gold-bright);
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            .nav-menu { display: none; }
            .nav-toggle { display: block; }
            .hero-names { font-size: 2.5rem; }
            .hero-names span { font-size: 1.8rem; }
            .couple-wrapper { grid-template-columns: 1fr; gap: 2.5rem; }
            .events-grid { grid-template-columns: 1fr; }
            .story-row, .story-row.reverse { grid-template-columns: 1fr; direction: ltr; gap: 2rem; }
            .gallery-grid { grid-template-columns: 1fr 1fr; }
            .amplop-number { font-size: 1.5rem; }
            .section { padding: 4rem 1.25rem; }
            .countdown-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.5rem; max-width: 360px; margin: 0 auto; }
            .countdown-box { min-width: 0; padding: 0.75rem 0.25rem; }
            .countdown-val { font-size: 1.6rem; }
            .countdown-lbl { font-size: 0.65rem; }
        }
    </style>
</head>
<body>
    @php
        $guestName = isset($guestName) ? $guestName : request('to', request('guest', 'Tamu Undangan'));
    @endphp

    <div class="bugis-pattern-bar"></div>

    <!-- Guest Personal Banner -->
    <div class="guest-banner">
        Kpd Yth. Bapak/Ibu/Saudara/i: <strong>{{ $guestName }}</strong>
    </div>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="#home" class="nav-logo">{{ substr($invitation->bride_name, 0, 1) }} & {{ substr($invitation->groom_name, 0, 1) }}</a>
            <ul class="nav-menu">
                <li><a href="#home">Beranda</a></li>
                <li><a href="#couple">Mempelai</a></li>
                <li><a href="#events">Acara</a></li>
                <li><a href="#story">Kisah</a></li>
                <li><a href="#gallery">Galeri</a></li>
                @if($invitation->bank_name)<li><a href="#amplop">Amplop</a></li>@endif
                <li><a href="#rsvp">RSVP</a></li>
            </ul>
            <button class="nav-toggle" onclick="toggleNav()"><i class="fas fa-bars"></i></button>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero" id="home">
        <div class="hero-box">
            <p class="hero-bismillah">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</p>
            <p class="hero-tagline">Pernikahan Adat Bugis Makassar</p>
            <h1 class="hero-names">
                {{ $invitation->bride_name }}
                <span>&amp;</span>
                {{ $invitation->groom_name }}
            </h1>
            <p class="hero-bugis-title">"Panggaukeng Ri Esso Mappasilariang"</p>
            <p style="color:var(--gold-bright);letter-spacing:2px;font-size:1.1rem;margin-bottom:1.5rem">
                {{ $invitation->wedding_date_formatted ?? 'Hari Bahagia' }}
            </p>

            <!-- Countdown -->
            <div class="countdown-grid" id="countdown">
                <div class="countdown-box"><span class="countdown-val" id="days">00</span><span class="countdown-lbl">Hari</span></div>
                <div class="countdown-box"><span class="countdown-val" id="hours">00</span><span class="countdown-lbl">Jam</span></div>
                <div class="countdown-box"><span class="countdown-val" id="minutes">00</span><span class="countdown-lbl">Menit</span></div>
                <div class="countdown-box"><span class="countdown-val" id="seconds">00</span><span class="countdown-lbl">Detik</span></div>
            </div>

            <a href="#events" class="btn-maps" style="margin-top:1rem;display:inline-block">
                <i class="fas fa-calendar-check"></i> Lihat Rangkaian Acara
            </a>
        </div>
    </section>

    <!-- Couple Section -->
    <section class="section" id="couple">
        <div class="section-container">
            <div class="section-header">
                <p class="section-subtitle">Mempelai Pengantin</p>
                <h2 class="section-title">Dua Hati Satu Ikatan Suci</h2>
                <div class="ornament-divider">❖</div>
                <p style="max-width:650px;margin:0 auto;color:rgba(255,255,255,0.75)">
                    Dengan memohon rahmat dan ridho Allah SWT, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri pernikahan putra-putri kami:
                </p>
            </div>

            <div class="couple-wrapper">
                <!-- Mempelai Wanita -->
                <div class="couple-card">
                    <div class="couple-img-wrap">
                        <img src="{{ $invitation->bride_photo_url }}" alt="{{ $invitation->bride_name }}">
                    </div>
                    <h3 class="couple-title">{{ $invitation->bride_name }}</h3>
                    <p class="couple-parent">
                        Putri tercinta dari:<br>
                        <strong>Bapak {{ $invitation->bride_father ?? '-' }}</strong><br>
                        &amp; <strong>Ibu {{ $invitation->bride_mother ?? '-' }}</strong>
                    </p>
                </div>

                <!-- Mempelai Pria -->
                <div class="couple-card">
                    <div class="couple-img-wrap">
                        <img src="{{ $invitation->groom_photo_url }}" alt="{{ $invitation->groom_name }}">
                    </div>
                    <h3 class="couple-title">{{ $invitation->groom_name }}</h3>
                    <p class="couple-parent">
                        Putra tercinta dari:<br>
                        <strong>Bapak {{ $invitation->groom_father ?? '-' }}</strong><br>
                        &amp; <strong>Ibu {{ $invitation->groom_mother ?? '-' }}</strong>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Events Section -->
    <section class="section" id="events" style="background:rgba(25,1,4,0.75)">
        <div class="section-container">
            <div class="section-header">
                <p class="section-subtitle">Waktu &amp; Tempat</p>
                <h2 class="section-title">Rangkaian Acara</h2>
                <div class="ornament-divider">❖</div>
            </div>

            <div class="events-grid">
                <!-- Akad Nikah -->
                <div class="event-card">
                    <div class="event-icon-box"><i class="fas fa-ring"></i></div>
                    <h3 class="event-card-title">Akad Nikah</h3>
                    <p class="event-datetime">
                        {{ $invitation->akad_date?->format('d F Y') ?? $invitation->wedding_date_formatted ?? '-' }}
                        <br>{{ $invitation->akad_time ?? '09:00' }} WITA
                    </p>
                    <p class="event-venue">
                        <i class="fas fa-map-marker-alt" style="color:var(--gold)"></i><br>
                        <strong>{{ $invitation->venue_name ?? 'Lokasi Akad' }}</strong><br>
                        {{ $invitation->venue_address ?? '-' }}
                    </p>
                </div>

                <!-- Resepsi -->
                <div class="event-card">
                    <div class="event-icon-box"><i class="fas fa-glass-cheers"></i></div>
                    <h3 class="event-card-title">Resepsi Pernikahan</h3>
                    <p class="event-datetime">
                        {{ $invitation->wedding_date_formatted ?? '-' }}
                        <br>{{ $invitation->wedding_time ?? '11:00' }} WITA
                    </p>
                    <p class="event-venue">
                        <i class="fas fa-map-marker-alt" style="color:var(--gold)"></i><br>
                        <strong>{{ $invitation->reception_venue ?? $invitation->venue_name ?? 'Lokasi Resepsi' }}</strong><br>
                        {{ $invitation->reception_address ?? $invitation->venue_address ?? '-' }}
                    </p>
                </div>
            </div>

            @if($invitation->venue_map_link)
            <div style="text-align:center;margin-top:3rem">
                <a href="{{ $invitation->venue_map_link }}" target="_blank" class="btn-maps">
                    <i class="fas fa-map-marked-alt"></i> Buka Petunjuk Arah (Google Maps)
                </a>
            </div>
            @endif
        </div>
    </section>

    <!-- Story Section (Zigzag) -->
    @if($invitation->love_story_milestones && count($invitation->love_story_milestones) > 0)
    <section class="section" id="story">
        <div class="section-container">
            <div class="section-header">
                <p class="section-subtitle">Kisah Kasih</p>
                <h2 class="section-title">Perjalanan Cinta Kami</h2>
                <div class="ornament-divider">❖</div>
            </div>

            <div class="story-timeline">
                @foreach($invitation->love_story_milestones as $idx => $m)
                @php $isRev = $idx % 2 !== 0; @endphp
                <div class="story-row {{ $isRev ? 'reverse' : '' }}">
                    <div>
                        @if(!empty($m['photo']))
                        <div class="story-photo-box">
                            <img src="{{ str_starts_with($m['photo'], 'http') ? $m['photo'] : asset('storage/'.$m['photo']) }}" alt="{{ $m['title'] ?? 'Momen' }}">
                        </div>
                        @else
                        <div class="story-photo-box" style="display:flex;align-items:center;justify-content:center;background:rgba(0,0,0,0.3)">
                            <i class="fas fa-heart" style="font-size:3rem;color:var(--gold);opacity:0.4"></i>
                        </div>
                        @endif
                    </div>
                    <div class="story-text-box">
                        @if(!empty($m['date']))<span class="story-date-badge">{{ $m['date'] }}</span>@endif
                        <h3 class="story-title">{{ $m['title'] ?? 'Momen Berharga' }}</h3>
                        @if(!empty($m['description']))<p class="story-desc">{{ $m['description'] }}</p>@endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @elseif($invitation->love_story)
    <section class="section" id="story">
        <div class="section-container">
            <div class="section-header">
                <p class="section-subtitle">Kisah Kasih</p>
                <h2 class="section-title">Perjalanan Cinta Kami</h2>
                <div class="ornament-divider">❖</div>
            </div>
            <div style="max-width:750px;margin:0 auto;text-align:center;color:rgba(255,255,255,0.85);font-size:1.05rem;line-height:2">
                {!! nl2br(e($invitation->love_story)) !!}
            </div>
        </div>
    </section>
    @endif

    <!-- Gallery Section -->
    <section class="section" id="gallery" style="background:rgba(20,1,3,0.8)">
        <div class="section-container">
            <div class="section-header">
                <p class="section-subtitle">Dokumentasi</p>
                <h2 class="section-title">Galeri Momen Bahagia</h2>
                <div class="ornament-divider">❖</div>
            </div>

            <div class="gallery-grid">
                @foreach($invitation->gallery_photo_urls as $img)
                <div class="gallery-card">
                    <img src="{{ $img }}" alt="Galeri Foto">
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Amplop Digital -->
    @if($invitation->bank_name)
    <section class="section" id="amplop">
        <div class="section-container">
            <div class="section-header">
                <p class="section-subtitle">Tanda Kasih</p>
                <h2 class="section-title">Amplop Digital</h2>
                <div class="ornament-divider">❖</div>
                <p style="color:rgba(255,255,255,0.7);max-width:600px;margin:0 auto">
                    Doa restu Anda merupakan karunia terindah bagi kami. Bagi keluarga dan sahabat yang ingin memberikan tanda kasih secara digital, dapat melalui rekening berikut:
                </p>
            </div>

            <div class="amplop-box">
                <div class="amplop-icon"><i class="fas fa-wallet"></i></div>
                <p class="amplop-bank">{{ $invitation->bank_name }}</p>
                <div class="amplop-number">{{ $invitation->bank_account_number }}</div>
                <p class="amplop-name">Atas Nama: <strong>{{ $invitation->bank_account_name }}</strong></p>
                <button type="button" class="btn-gold" onclick="copyRek('{{ $invitation->bank_account_number }}', this)">
                    <i class="fas fa-copy"></i> Salin Nomor Rekening
                </button>
            </div>
        </div>
    </section>
    @endif

    <!-- RSVP Section -->
    <section class="section" id="rsvp" style="background:rgba(25,1,4,0.75)">
        <div class="section-container">
            <div class="section-header">
                <p class="section-subtitle">Konfirmasi</p>
                <h2 class="section-title">Konfirmasi Kehadiran &amp; Doa</h2>
                <div class="ornament-divider">❖</div>
            </div>

            @if(session('rsvp_success'))
            <div style="background:rgba(16,185,129,0.25);border:1px solid #10b981;color:#fff;padding:1.25rem;border-radius:12px;max-width:600px;margin:0 auto 2rem;text-align:center">
                <i class="fas fa-check-circle"></i> {{ session('rsvp_success') }}
            </div>
            @endif
            @if(session('wish_success'))
            <div style="background:rgba(212,175,55,0.25);border:1px solid var(--gold);color:#fff;padding:1.25rem;border-radius:12px;max-width:600px;margin:0 auto 2rem;text-align:center">
                <i class="fas fa-heart"></i> {{ session('wish_success') }}
            </div>
            @endif

            <div class="rsvp-form-box">
                <form method="POST" action="{{ route('invitation.rsvp', $invitation->invitation_code) }}">
                    @csrf
                    <div class="form-group">
                        <input type="text" name="name" class="form-input" value="{{ old('name', $guestName !== 'Tamu Undangan' ? $guestName : '') }}" required placeholder="Nama Lengkap Anda">
                    </div>
                    <div class="form-group">
                        <input type="tel" name="phone" class="form-input" value="{{ old('phone') }}" placeholder="No. WhatsApp">
                    </div>
                    <div class="form-group">
                        <select name="rsvp_status" class="form-input" required>
                            <option value="attending">Ya, Saya Akan Hadir</option>
                            <option value="not_attending">Maaf, Tidak Bisa Hadir</option>
                            <option value="maybe">Masih Ragu / Belum Pasti</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <input type="number" name="attending_count" class="form-input" value="1" min="1" max="10" placeholder="Jumlah Orang yang Hadir">
                    </div>
                    <div class="form-group">
                        <textarea name="message" class="form-input" rows="4" placeholder="Tuliskan ucapan dan doa restu..."></textarea>
                    </div>
                    <button type="submit" class="btn-gold"><i class="fas fa-paper-plane"></i> Kirim Konfirmasi &amp; Ucapan</button>
                </form>
            </div>

            <!-- Wishes List -->
            @if($invitation->wishes->isNotEmpty())
            <div class="wishes-box">
                <h3 style="font-family:'Cinzel',serif;font-size:1.6rem;color:var(--gold-bright);text-align:center;margin-bottom:1.5rem">
                    <i class="fas fa-comments"></i> Doa Restu Para Tamu
                </h3>
                @foreach($invitation->wishes as $w)
                <div class="wish-item">
                    <div class="wish-name"><i class="fas fa-user-circle"></i> {{ $w->guest_name }}</div>
                    <div class="wish-text">{{ $w->message }}</div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </section>

    <!-- Floating Music Player -->
    <div class="music-floater">
        <audio id="bgMusic" loop preload="auto">
            <source src="{{ $invitation->custom_music ?? 'https://www.bensound.com/bensound-music/bensound-love.mp3' }}" type="audio/mpeg">
        </audio>
        <button id="musicToggle" class="music-btn" onclick="toggleAudio()" title="Putar Musik">
            <i class="fas fa-music" id="musicIcon"></i>
        </button>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p class="footer-logo">{{ $invitation->couple_title }}</p>
        <p style="color:var(--gold-bright);letter-spacing:2px;font-size:0.95rem;margin-bottom:0.75rem">
            "Kurru Sumange, Salama' Teppe' Na Mappaddeceng"
        </p>
        <p style="color:rgba(255,255,255,0.5);font-size:0.85rem">
            Undangan Pernikahan Digital Adat Bugis &copy; {{ date('Y') }}
        </p>
    </footer>

    <script>
        // Countdown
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

        // Music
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

        // Mobile Nav
        function toggleNav() {
            const m = document.querySelector('.nav-menu');
            m.style.display = (m.style.display === 'flex') ? 'none' : 'flex';
        }

        // Copy Rekening
        function copyRek(num, btn) {
            navigator.clipboard.writeText(num).then(() => {
                const orig = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i> Nomor Rekening Berhasil Disalin!';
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
