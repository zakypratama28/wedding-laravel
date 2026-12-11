<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Walimatul 'Ursy - {{ $invitation->couple_title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Cinzel:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --islamic-navy: #0A1628;
            --islamic-navy-deep: #060E1A;
            --islamic-navy-light: #162B4D;
            --gold-royal: #D4AF37;
            --gold-bright: #F5D77F;
            --gold-dark: #9E7D1A;
            --gold-gradient: linear-gradient(135deg, #F9E29D 0%, #D4AF37 50%, #A68222 100%);
            --cream: #FFFDF9;
            --border-gold: rgba(212, 175, 55, 0.4);
            --card-bg: rgba(16, 33, 58, 0.75);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--islamic-navy);
            color: var(--cream);
            line-height: 1.8;
            overflow-x: hidden;
        }

        /* Top Border Line */
        .top-pattern-line {
            height: 10px;
            background: repeating-linear-gradient(45deg, var(--gold-royal), var(--gold-royal) 10px, var(--islamic-navy-deep) 10px, var(--islamic-navy-deep) 20px);
            border-bottom: 2px solid var(--gold-bright);
        }

        /* Banner */
        .guest-banner {
            background: #040912;
            color: var(--gold-bright);
            text-align: center;
            padding: 0.85rem 1rem;
            font-size: 0.95rem;
            letter-spacing: 1.5px;
            border-bottom: 1px solid var(--border-gold);
            position: sticky;
            top: 0;
            z-index: 1001;
        }
        .guest-banner strong { color: #fff; }

        /* Navbar */
        .navbar {
            background: rgba(10, 22, 40, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-gold);
            padding: 1rem 0;
            position: sticky;
            top: 45px;
            z-index: 1000;
        }
        .nav-container {
            max-width: 1150px;
            margin: 0 auto;
            padding: 0 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .nav-logo {
            font-family: 'Cinzel', serif;
            font-size: 1.5rem;
            color: var(--gold-bright);
            text-decoration: none;
            font-weight: 700;
            letter-spacing: 1px;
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
        .nav-toggle { display: none; background: none; border: none; color: var(--gold-bright); font-size: 1.4rem; cursor: pointer; }

        /* Hero */
        .hero {
            position: relative;
            min-height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 5rem 1.5rem;
            background: linear-gradient(rgba(10, 22, 40, 0.85), rgba(6, 14, 26, 0.92)), url('{{ $invitation->cover_photo_url }}') center/cover fixed;
        }
        .hero-box {
            max-width: 820px;
            padding: 4rem 2.5rem;
            background: rgba(10, 22, 40, 0.85);
            border: 2px solid var(--gold-royal);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.7), inset 0 0 35px rgba(212, 175, 55, 0.15);
        }
        .bismillah {
            font-family: 'Amiri', serif;
            font-size: 2.2rem;
            color: var(--gold-bright);
            margin-bottom: 1rem;
        }
        .hero-names {
            font-family: 'Cinzel', serif;
            font-size: 3.5rem;
            color: #fff;
            line-height: 1.2;
            margin: 1rem 0;
            text-shadow: 0 4px 20px rgba(0,0,0,0.8);
        }
        .hero-names span {
            color: var(--gold-bright);
            font-size: 2.2rem;
            display: block;
            margin: 0.2rem 0;
            font-family: 'Amiri', serif;
        }

        /* Countdown */
        .countdown-grid {
            display: flex;
            justify-content: center;
            gap: 1.25rem;
            margin: 2rem 0;
            flex-wrap: wrap;
        }
        .countdown-item {
            background: rgba(6, 14, 26, 0.8);
            border: 1px solid var(--gold-royal);
            border-radius: 12px;
            padding: 0.85rem 1.25rem;
            min-width: 85px;
            text-align: center;
        }
        .countdown-num {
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

        /* Ayat Quran */
        .quran-box {
            max-width: 800px;
            margin: 0 auto;
            background: var(--card-bg);
            border: 1px solid var(--border-gold);
            border-radius: 20px;
            padding: 3rem 2.5rem;
            text-align: center;
            box-shadow: 0 10px 35px rgba(0,0,0,0.4);
        }
        .quran-arabic {
            font-family: 'Amiri', serif;
            font-size: 1.8rem;
            color: var(--gold-bright);
            line-height: 2.2;
            margin-bottom: 1.5rem;
            direction: rtl;
        }
        .quran-trans {
            color: rgba(255,255,255,0.85);
            font-size: 0.95rem;
            line-height: 1.8;
            font-style: italic;
        }

        /* Section */
        .section {
            padding: 6.5rem 1.5rem;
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
        .section-subtitle {
            font-family: 'Cinzel', serif;
            font-size: 0.95rem;
            letter-spacing: 4px;
            color: var(--gold-royal);
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }
        .section-title {
            font-family: 'Cinzel', serif;
            font-size: 2.5rem;
            color: #fff;
        }
        .divider-kubah {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            color: var(--gold-royal);
            font-size: 1.3rem;
            margin: 1rem auto 2rem;
        }
        .divider-kubah::before, .divider-kubah::after {
            content: '';
            width: 70px;
            height: 1px;
            background: var(--gold-gradient);
        }

        /* Couple */
        .couple-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3.5rem;
        }
        .couple-card {
            background: var(--card-bg);
            border: 1px solid var(--border-gold);
            border-radius: 20px;
            padding: 3rem 2rem;
            text-align: center;
            box-shadow: 0 12px 35px rgba(0,0,0,0.5);
        }
        .couple-photo-circle {
            width: 200px;
            height: 200px;
            margin: 0 auto 1.75rem;
            border-radius: 50%;
            padding: 6px;
            background: var(--gold-gradient);
            box-shadow: 0 8px 25px rgba(0,0,0,0.5);
        }
        .couple-photo-circle img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--islamic-navy);
        }
        .couple-name {
            font-family: 'Cinzel', serif;
            font-size: 2rem;
            color: var(--gold-bright);
            margin-bottom: 0.75rem;
        }

        /* Events */
        .events-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2.5rem;
        }
        .event-card {
            background: var(--card-bg);
            border: 1px solid var(--border-gold);
            border-radius: 18px;
            padding: 3.5rem 2rem;
            text-align: center;
            border-top: 5px solid var(--gold-royal);
            box-shadow: 0 12px 35px rgba(0,0,0,0.5);
        }
        .event-icon-circle {
            width: 75px;
            height: 75px;
            background: var(--gold-gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: var(--islamic-navy);
        }
        .btn-gold-outline {
            display: inline-block;
            margin-top: 1.5rem;
            padding: 0.75rem 2rem;
            border: 1px solid var(--gold-royal);
            border-radius: 30px;
            color: var(--gold-bright);
            text-decoration: none;
            font-size: 0.85rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-gold-outline:hover {
            background: var(--gold-royal);
            color: var(--islamic-navy);
        }

        /* Story Zigzag */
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
        .story-row.reverse { direction: rtl; }
        .story-row.reverse > * { direction: ltr; }
        .story-photo-box {
            border-radius: 16px;
            overflow: hidden;
            border: 3px solid var(--gold-royal);
            aspect-ratio: 4/3;
            box-shadow: 0 12px 35px rgba(0,0,0,0.5);
        }
        .story-photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .story-badge {
            display: inline-block;
            padding: 0.35rem 1rem;
            background: rgba(212, 175, 55, 0.15);
            border: 1px solid var(--gold-royal);
            border-radius: 20px;
            color: var(--gold-bright);
            font-size: 0.8rem;
            letter-spacing: 2px;
            margin-bottom: 0.5rem;
        }

        /* Gallery */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }
        .gallery-item {
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid var(--border-gold);
            aspect-ratio: 1;
        }
        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.4s;
        }
        .gallery-item:hover img { transform: scale(1.08); }

        /* Amplop Digital */
        .amplop-box {
            max-width: 580px;
            margin: 0 auto;
            background: var(--card-bg);
            border: 2px solid var(--gold-royal);
            border-radius: 20px;
            padding: 3.5rem 2.5rem;
            text-align: center;
            box-shadow: 0 15px 45px rgba(0,0,0,0.5);
        }
        .amplop-number-gold {
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: 3px;
            color: #fff;
            margin: 1rem 0;
            background: rgba(6, 14, 26, 0.7);
            padding: 0.85rem 1.5rem;
            border-radius: 12px;
            border: 1px dashed var(--gold-royal);
        }
        .btn-gold-block {
            width: 100%;
            padding: 1rem 2rem;
            background: var(--gold-gradient);
            color: var(--islamic-navy);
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
        .btn-gold-block:hover { opacity: 0.9; transform: translateY(-2px); }

        /* RSVP */
        .rsvp-form-card {
            max-width: 600px;
            margin: 0 auto;
            background: var(--card-bg);
            border: 1px solid var(--border-gold);
            border-radius: 20px;
            padding: 3rem 2.5rem;
            box-shadow: 0 15px 45px rgba(0,0,0,0.5);
        }
        .form-input-islamic {
            width: 100%;
            padding: 1rem 1.25rem;
            background: rgba(6, 14, 26, 0.75);
            border: 1px solid var(--border-gold);
            border-radius: 10px;
            color: #fff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.95rem;
            margin-bottom: 1.25rem;
            transition: 0.3s;
        }
        .form-input-islamic:focus {
            outline: none;
            border-color: var(--gold-bright);
        }
        .form-input-islamic option { background: var(--islamic-navy); color: #fff; }

        /* Wishes */
        .wishes-box {
            max-width: 700px;
            margin: 3.5rem auto 0;
        }
        .wish-card-item {
            background: rgba(6, 14, 26, 0.75);
            border-left: 4px solid var(--gold-royal);
            border-radius: 8px;
            padding: 1.25rem 1.5rem;
            margin-bottom: 1rem;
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
            color: var(--islamic-navy);
            border: 2px solid #fff;
            font-size: 1.25rem;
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
            background: #040912;
            border-top: 1px solid var(--border-gold);
            padding: 4.5rem 1.5rem 3rem;
            text-align: center;
        }

        @media (max-width: 768px) {
            .nav-menu { display: none; }
            .nav-toggle { display: block; }
            .hero-names { font-size: 2.75rem; }
            .couple-wrapper { grid-template-columns: 1fr; gap: 2.5rem; }
            .events-grid { grid-template-columns: 1fr; }
            .story-row, .story-row.reverse { grid-template-columns: 1fr; direction: ltr; gap: 2rem; }
            .gallery-grid { grid-template-columns: 1fr 1fr; }
            .amplop-number-gold { font-size: 1.6rem; }
            .section { padding: 4rem 1.25rem; }
            .countdown-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.5rem; max-width: 360px; margin: 0 auto; }
            .countdown-item { min-width: 0; padding: 0.75rem 0.25rem; }
            .countdown-val { font-size: 1.6rem; }
            .countdown-lbl { font-size: 0.65rem; }
        }
    </style>
</head>
<body>
    @php
        $guestName = isset($guestName) ? $guestName : request('to', request('guest', 'Tamu Undangan'));
    @endphp

@php
    $musicUrl = $invitation->background_music_url;
    $musicType = $invitation->background_music_type;
@endphp

    <div class="top-pattern-line"></div>

    <!-- Guest Personal Banner -->
    <div class="guest-banner">
        Kepada Yth. Bapak/Ibu/Saudara/i: <strong>{{ $guestName }}</strong>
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
            <p class="bismillah">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</p>
            <p style="letter-spacing:4px;text-transform:uppercase;font-size:0.85rem;color:var(--gold-royal)">Walimatul 'Ursy</p>
            <h1 class="hero-names">
                {{ $invitation->bride_name }}
                <span>&amp;</span>
                {{ $invitation->groom_name }}
            </h1>
            <p style="color:var(--gold-bright);letter-spacing:2px;font-size:1.15rem;margin-bottom:1.5rem">
                {{ $invitation->wedding_date_formatted ?? 'Hari Bahagia' }}
            </p>

            <div class="countdown-grid" id="countdown">
                <div class="countdown-item"><span class="countdown-num" id="days">00</span><span class="countdown-lbl">Hari</span></div>
                <div class="countdown-item"><span class="countdown-num" id="hours">00</span><span class="countdown-lbl">Jam</span></div>
                <div class="countdown-item"><span class="countdown-num" id="minutes">00</span><span class="countdown-lbl">Menit</span></div>
                <div class="countdown-item"><span class="countdown-num" id="seconds">00</span><span class="countdown-lbl">Detik</span></div>
            </div>

            <a href="#events" class="btn-gold-outline">Rangkaian Acara</a>
        </div>
    </section>

    <!-- Ayat Suci Section -->
    <section class="section" style="padding-top:2rem">
        <div class="section-container">
            <div class="quran-box">
                <p class="quran-arabic">
                    وَمِنْ آيَاتِهِ أَنْ خَلَقَ لَكُم مِّنْ أَنفُسِكُمْ أَزْوَاجًا لِّتَسْكُنُوا إِلَيْهَا وَجَعَلَ بَيْنَكُم مَّوَدَّةً وَرَحْمَةً ۚ إِنَّ فِي ذَٰلِكَ لَآيَاتٍ لِّقَوْمٍ يَتَفَكَّرُونَ
                </p>
                <p class="quran-trans">
                    "Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang. Sungguh, pada yang demikian itu benar-benar terdapat tanda-tanda bagi kaum yang berpikir."
                    <br><strong style="color:var(--gold-bright)">(QS. Ar-Rum: 21)</strong>
                </p>
            </div>
        </div>
    </section>

    <!-- Couple Section -->
    <section class="section" id="couple">
        <div class="section-container">
            <div class="section-head">
                <p class="section-subtitle">Dua Hati Bersatu</p>
                <h2 class="section-title">Mempelai Pengantin</h2>
                <div class="divider-kubah">❖</div>
                <p style="color:rgba(255,255,255,0.75);max-width:650px;margin:0 auto">
                    Dengan memohon ridho dan rahmat Allah SWT, kami bermaksud menyelenggarakan syukuran pernikahan putra-putri kami:
                </p>
            </div>

            <div class="couple-wrapper">
                <!-- Bride -->
                <div class="couple-card">
                    <div class="couple-photo-circle">
                        <img src="{{ $invitation->bride_photo_url }}" alt="{{ $invitation->bride_name }}">
                    </div>
                    <h3 class="couple-name">{{ $invitation->bride_name }}</h3>
                    <p style="color:rgba(255,255,255,0.85);font-size:1.1rem;line-height:1.7">
                        Putri tercinta dari:<br>
                        <strong>Bapak {{ $invitation->bride_father ?? '-' }}</strong><br>
                        &amp; <strong>Ibu {{ $invitation->bride_mother ?? '-' }}</strong>
                    </p>
                </div>

                <!-- Groom -->
                <div class="couple-card">
                    <div class="couple-photo-circle">
                        <img src="{{ $invitation->groom_photo_url }}" alt="{{ $invitation->groom_name }}">
                    </div>
                    <h3 class="couple-name">{{ $invitation->groom_name }}</h3>
                    <p style="color:rgba(255,255,255,0.85);font-size:1.1rem;line-height:1.7">
                        Putra tercinta dari:<br>
                        <strong>Bapak {{ $invitation->groom_father ?? '-' }}</strong><br>
                        &amp; <strong>Ibu {{ $invitation->groom_mother ?? '-' }}</strong>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Events Section -->
    <section class="section" id="events" style="background:rgba(6,14,26,0.75)">
        <div class="section-container">
            <div class="section-head">
                <p class="section-subtitle">Waktu &amp; Lokasi</p>
                <h2 class="section-title">Rangkaian Acara</h2>
                <div class="divider-kubah">❖</div>
            </div>

            <div class="events-grid">
                <!-- Akad -->
                <div class="event-card">
                    <div class="event-icon-circle"><i class="fas fa-ring"></i></div>
                    <h3 style="font-family:'Cinzel',serif;font-size:1.75rem;color:var(--gold-bright);margin-bottom:0.75rem">Akad Nikah</h3>
                    <p style="font-size:1.15rem;color:#fff;font-weight:600;margin-bottom:0.75rem">
                        {{ $invitation->akad_date?->format('d F Y') ?? $invitation->wedding_date_formatted ?? '-' }}
                        &bull; {{ $invitation->akad_time ?? '09:00' }} WIB
                    </p>
                    <p style="color:rgba(255,255,255,0.8);font-size:0.95rem;line-height:1.7">
                        <i class="fas fa-map-marker-alt" style="color:var(--gold-royal)"></i><br>
                        <strong>{{ $invitation->venue_name ?? 'Lokasi Akad' }}</strong><br>
                        {{ $invitation->venue_address ?? '-' }}
                    </p>
                </div>

                <!-- Resepsi -->
                <div class="event-card">
                    <div class="event-icon-circle"><i class="fas fa-glass-cheers"></i></div>
                    <h3 style="font-family:'Cinzel',serif;font-size:1.75rem;color:var(--gold-bright);margin-bottom:0.75rem">Walimatul 'Ursy / Resepsi</h3>
                    <p style="font-size:1.15rem;color:#fff;font-weight:600;margin-bottom:0.75rem">
                        {{ $invitation->wedding_date_formatted ?? '-' }}
                        &bull; {{ $invitation->wedding_time ?? '11:00' }} WIB
                    </p>
                    <p style="color:rgba(255,255,255,0.8);font-size:0.95rem;line-height:1.7">
                        <i class="fas fa-map-marker-alt" style="color:var(--gold-royal)"></i><br>
                        <strong>{{ $invitation->reception_venue ?? $invitation->venue_name ?? 'Lokasi Resepsi' }}</strong><br>
                        {{ $invitation->reception_address ?? $invitation->venue_address ?? '-' }}
                    </p>
                </div>
            </div>

            @if($invitation->venue_map_link)
            <div style="text-align:center;margin-top:3rem">
                <a href="{{ $invitation->venue_map_link }}" target="_blank" class="btn-gold-outline">
                    <i class="fas fa-map-marked-alt"></i> Petunjuk Arah Google Maps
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
                <p class="section-subtitle">Kisah Kasih</p>
                <h2 class="section-title">Perjalanan Cinta Kami</h2>
                <div class="divider-kubah">❖</div>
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
                            <i class="fas fa-heart" style="font-size:3rem;color:var(--gold-royal);opacity:0.4"></i>
                        </div>
                        @endif
                    </div>
                    <div>
                        @if(!empty($m['date']))<span class="story-badge">{{ $m['date'] }}</span>@endif
                        <h3 style="font-family:'Cinzel',serif;font-size:1.85rem;color:#fff;margin-bottom:0.75rem">{{ $m['title'] ?? 'Momen' }}</h3>
                        @if(!empty($m['description']))<p style="color:rgba(255,255,255,0.8);line-height:1.8;font-size:0.95rem">{{ $m['description'] }}</p>@endif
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
                <p class="section-subtitle">Kisah Kasih</p>
                <h2 class="section-title">Perjalanan Cinta Kami</h2>
                <div class="divider-kubah">❖</div>
            </div>
            <div style="max-width:750px;margin:0 auto;text-align:center;color:rgba(255,255,255,0.85);font-size:1.1rem;line-height:2">
                {!! nl2br(e($invitation->love_story)) !!}
            </div>
        </div>
    </section>
    @endif

    <!-- Gallery -->
    <section class="section" id="gallery" style="background:rgba(6,14,26,0.75)">
        <div class="section-container">
            <div class="section-head">
                <p class="section-subtitle">Momen Bahagia</p>
                <h2 class="section-title">Galeri Foto</h2>
                <div class="divider-kubah">❖</div>
            </div>

            <div class="gallery-grid">
                @foreach($invitation->gallery_photo_urls as $img)
                <div class="gallery-item">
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
                <p class="section-subtitle">Tanda Kasih</p>
                <h2 class="section-title">Amplop Digital</h2>
                <div class="divider-kubah">❖</div>
                <p style="color:rgba(255,255,255,0.7);max-width:600px;margin:0 auto">
                    Doa restu Anda merupakan karunia terindah. Bagi keluarga dan sahabat yang berkenan memberikan tanda kasih secara digital, dapat melalui rekening berikut:
                </p>
            </div>

            <div class="amplop-box">
                <div style="font-size:2.8rem;color:var(--gold-bright);margin-bottom:1rem"><i class="fas fa-wallet"></i></div>
                <p style="font-family:'Cinzel',serif;font-size:1.75rem;color:var(--gold-bright);font-weight:700">{{ $invitation->bank_name }}</p>
                <div class="amplop-number-gold">{{ $invitation->bank_account_number }}</div>
                <p style="color:rgba(255,255,255,0.85);font-size:1.1rem;margin-bottom:1.75rem">Atas Nama: <strong>{{ $invitation->bank_account_name }}</strong></p>
                <button type="button" class="btn-gold-block" onclick="salinNomor('{{ $invitation->bank_account_number }}', this)">
                    <i class="fas fa-copy"></i> Salin Nomor Rekening
                </button>
            </div>
        </div>
    </section>
    @endif

    <!-- RSVP Section -->
    <section class="section" id="rsvp" style="background:rgba(6,14,26,0.75)">
        <div class="section-container">
            <div class="section-head">
                <p class="section-subtitle">Konfirmasi</p>
                <h2 class="section-title">RSVP &amp; Doa Restu</h2>
                <div class="divider-kubah">❖</div>
            </div>

            @if(session('rsvp_success'))
            <div style="background:#10b981;color:#fff;padding:1.25rem;border-radius:12px;max-width:600px;margin:0 auto 2rem;text-align:center">
                {{ session('rsvp_success') }}
            </div>
            @endif
            @if(session('wish_success'))
            <div style="background:var(--gold-royal);color:var(--islamic-navy);padding:1.25rem;border-radius:12px;max-width:600px;margin:0 auto 2rem;text-align:center;font-weight:700">
                {{ session('wish_success') }}
            </div>
            @endif

            <div class="rsvp-form-card">
                <form method="POST" action="{{ route('invitation.rsvp', $invitation->invitation_code) }}">
                    @csrf
                    <input type="text" name="name" class="form-input-islamic" value="{{ old('name', $guestName !== 'Tamu Undangan' ? $guestName : '') }}" required placeholder="Nama Lengkap Anda">
                    <input type="tel" name="phone" class="form-input-islamic" value="{{ old('phone') }}" placeholder="Nomor WhatsApp">
                    <select name="rsvp_status" class="form-input-islamic" required>
                        <option value="attending">Insya Allah Hadir</option>
                        <option value="not_attending">Mohon Maaf, Belum Bisa Hadir</option>
                        <option value="maybe">Masih Belum Pasti</option>
                    </select>
                    <input type="number" name="attending_count" class="form-input-islamic" value="1" min="1" max="10" placeholder="Jumlah Orang Hadir">
                    <textarea name="message" class="form-input-islamic" rows="4" placeholder="Tuliskan ucapan dan doa restu..."></textarea>
                    <button type="submit" class="btn-gold-block"><i class="fas fa-paper-plane"></i> Kirim RSVP &amp; Doa</button>
                </form>
            </div>

            <!-- Wishes -->
            @if($invitation->wishes->isNotEmpty())
            <div class="wishes-box">
                <h3 style="font-family:'Cinzel',serif;font-size:1.8rem;color:var(--gold-bright);text-align:center;margin-bottom:1.5rem">
                    <i class="fas fa-comments"></i> Doa Restu Kerabat
                </h3>
                @foreach($invitation->wishes as $w)
                <div class="wish-card-item">
                    <p style="font-weight:700;color:var(--gold-bright)"><i class="fas fa-user-circle"></i> {{ $w->guest_name }}</p>
                    <p style="color:rgba(255,255,255,0.85);font-size:0.95rem;margin-top:0.25rem">{{ $w->message }}</p>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </section>

    <!-- Music Floater -->
    <div class="music-floater">
        <audio id="bgMusic" loop preload="auto">
            <source src="{{ $musicUrl }}" type="{{ $musicType }}">
        </audio>
        <button id="musicToggle" class="music-btn" onclick="toggleAudio()" title="Putar Musik">
            <i class="fas fa-music" id="musicIcon"></i>
        </button>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p style="font-family:'Cinzel',serif;font-size:2.2rem;color:var(--gold-bright);margin-bottom:0.75rem">
            {{ $invitation->couple_title }}
        </p>
        <p style="color:rgba(255,255,255,0.7);font-size:0.95rem;margin-bottom:0.5rem">
            "Barakallahu laka wa baraka 'alaika wa jama'a bainakuma fii khair"
        </p>
        <p style="color:rgba(255,255,255,0.4);font-size:0.85rem">
            Walimatul 'Ursy Digital &copy; {{ date('Y') }}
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
                document.getElementById('minutes').textContent = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60 * 60)).toString().padStart(2, '0');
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

        function salinNomor(rek, btn) {
            navigator.clipboard.writeText(rek).then(() => {
                const orig = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i> Nomor Rekening Berhasil Disalin!';
                btn.style.background = '#10b981';
                setTimeout(() => {
                    btn.innerHTML = orig;
                    btn.style.background = '';
                }, 2000);
            });
        }
    </script>
    @include('invitation-templates.partials.quick-nav')
</body>
</html>
