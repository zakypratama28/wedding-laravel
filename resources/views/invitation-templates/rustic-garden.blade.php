<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rustic Garden - {{ $invitation->couple_title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --rustic-green: #4A6348;
            --rustic-sage: #7A9A71;
            --rustic-sage-light: #EBF1EA;
            --rustic-brown: #664E3D;
            --rustic-wood: #3D2D22;
            --bg-kraft: #F7F4EE;
            --bg-card: #FFFFFF;
            --text-main: #332B25;
            --text-sub: #665D56;
            --border-leaf: #C8D6C5;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-kraft);
            color: var(--text-main);
            line-height: 1.8;
            overflow-x: hidden;
        }

        /* Banner */
        .guest-banner {
            background: var(--rustic-wood);
            color: var(--rustic-sage-light);
            text-align: center;
            padding: 0.85rem 1rem;
            font-size: 0.9rem;
            letter-spacing: 1.5px;
            position: sticky;
            top: 0;
            z-index: 1001;
        }
        .guest-banner strong { color: #fff; }

        /* Navbar */
        .navbar {
            background: rgba(247, 244, 238, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-leaf);
            padding: 1rem 0;
            position: sticky;
            top: 42px;
            z-index: 1000;
        }
        .nav-container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .nav-logo {
            font-family: 'Great Vibes', cursive;
            font-size: 2rem;
            color: var(--rustic-green);
            text-decoration: none;
        }
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 1.75rem;
        }
        .nav-menu a {
            color: var(--text-main);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            transition: 0.3s;
        }
        .nav-menu a:hover { color: var(--rustic-green); }
        .nav-toggle { display: none; background: none; border: none; color: var(--rustic-green); font-size: 1.4rem; cursor: pointer; }

        /* Hero */
        .hero {
            min-height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 5rem 1.5rem;
            background: linear-gradient(rgba(247, 244, 238, 0.82), rgba(235, 241, 234, 0.88)), url('{{ $invitation->cover_photo_url }}') center/cover fixed;
        }
        .hero-box {
            max-width: 800px;
            background: rgba(255, 255, 255, 0.88);
            border: 2px solid var(--border-leaf);
            border-radius: 24px;
            padding: 4rem 2.5rem;
            box-shadow: 0 15px 45px rgba(61, 45, 34, 0.08);
        }
        .leaf-icon {
            font-size: 2rem;
            color: var(--rustic-sage);
            margin-bottom: 1rem;
        }
        .hero-names {
            font-family: 'Great Vibes', cursive;
            font-size: 4.5rem;
            color: var(--rustic-green);
            line-height: 1.15;
            margin: 0.5rem 0 1.25rem;
        }
        .hero-names span {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            display: block;
            color: var(--rustic-brown);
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
            background: var(--rustic-sage-light);
            border: 1px solid var(--border-leaf);
            border-radius: 12px;
            padding: 0.85rem 1.25rem;
            min-width: 85px;
            text-align: center;
        }
        .countdown-num {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--rustic-green);
            display: block;
            line-height: 1;
        }
        .countdown-unit {
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--text-sub);
        }

        /* Section */
        .section {
            padding: 6.5rem 1.5rem;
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
            font-family: 'Great Vibes', cursive;
            font-size: 2.5rem;
            color: var(--rustic-sage);
            margin-bottom: 0.25rem;
        }
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.75rem;
            color: var(--rustic-wood);
        }
        .botanical-divider {
            color: var(--rustic-sage);
            margin: 1rem auto;
            font-size: 1.2rem;
        }

        /* Couple */
        .couple-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3.5rem;
        }
        .couple-card {
            background: #fff;
            border: 1px solid var(--border-leaf);
            border-radius: 20px;
            padding: 3rem 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(74, 99, 72, 0.06);
        }
        .couple-photo {
            width: 200px;
            height: 200px;
            margin: 0 auto 1.5rem;
            border-radius: 50%;
            padding: 6px;
            background: linear-gradient(135deg, var(--rustic-sage), var(--rustic-green));
        }
        .couple-photo img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #fff;
        }
        .couple-name {
            font-family: 'Great Vibes', cursive;
            font-size: 3rem;
            color: var(--rustic-green);
            margin-bottom: 0.5rem;
        }

        /* Events */
        .events-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2.5rem;
        }
        .event-card {
            background: #fff;
            border: 1px solid var(--border-leaf);
            border-radius: 18px;
            padding: 3.5rem 2rem;
            text-align: center;
            border-top: 5px solid var(--rustic-green);
            box-shadow: 0 10px 30px rgba(74, 99, 72, 0.06);
        }
        .event-icon {
            width: 70px;
            height: 70px;
            background: var(--rustic-sage-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.25rem;
            font-size: 1.75rem;
            color: var(--rustic-green);
        }
        .btn-rustic {
            display: inline-block;
            margin-top: 1.5rem;
            padding: 0.85rem 2rem;
            background: var(--rustic-green);
            color: #fff;
            border-radius: 30px;
            text-decoration: none;
            font-size: 0.85rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-rustic:hover {
            background: var(--rustic-wood);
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
            aspect-ratio: 4/3;
            border: 2px solid var(--border-leaf);
            box-shadow: 0 10px 30px rgba(74, 99, 72, 0.08);
        }
        .story-photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .story-date-badge {
            display: inline-block;
            padding: 0.35rem 1rem;
            background: var(--rustic-sage-light);
            border-radius: 20px;
            color: var(--rustic-green);
            font-size: 0.8rem;
            letter-spacing: 2px;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        .story-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--rustic-wood);
            margin-bottom: 0.75rem;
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
            border: 2px solid var(--border-leaf);
            aspect-ratio: 1;
        }
        .gallery-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.4s;
        }
        .gallery-card:hover img { transform: scale(1.08); }

        /* Amplop Digital */
        .amplop-card {
            max-width: 580px;
            margin: 0 auto;
            background: #fff;
            border: 2px solid var(--border-leaf);
            border-radius: 20px;
            padding: 3.5rem 2.5rem;
            text-align: center;
            box-shadow: 0 12px 35px rgba(74, 99, 72, 0.08);
        }
        .amplop-number {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--rustic-green);
            letter-spacing: 3px;
            margin: 1rem 0;
            background: var(--rustic-sage-light);
            padding: 0.85rem 1.5rem;
            border-radius: 12px;
        }

        /* RSVP */
        .rsvp-box {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid var(--border-leaf);
            border-radius: 20px;
            padding: 3rem 2.5rem;
            box-shadow: 0 12px 35px rgba(74, 99, 72, 0.08);
        }
        .form-input-rustic {
            width: 100%;
            padding: 1rem 1.25rem;
            background: var(--rustic-sage-light);
            border: 1px solid var(--border-leaf);
            border-radius: 10px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.95rem;
            margin-bottom: 1.25rem;
            transition: 0.3s;
        }
        .form-input-rustic:focus {
            outline: none;
            border-color: var(--rustic-green);
            background: #fff;
        }

        /* Wishes */
        .wishes-wrapper {
            max-width: 700px;
            margin: 3.5rem auto 0;
        }
        .wish-item {
            background: #fff;
            border-left: 4px solid var(--rustic-green);
            border-radius: 8px;
            padding: 1.25rem 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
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
            background: var(--rustic-green);
            color: #fff;
            border: 2px solid #fff;
            font-size: 1.25rem;
            cursor: pointer;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
        }
        .music-btn.playing { animation: spin 4s linear infinite; }
        @keyframes spin { 100% { transform: rotate(360deg); } }

        /* Footer */
        .footer {
            background: var(--rustic-wood);
            color: #fff;
            padding: 4.5rem 1.5rem;
            text-align: center;
        }
        .footer-logo {
            font-family: 'Great Vibes', cursive;
            font-size: 3.5rem;
            color: var(--rustic-sage-light);
            margin-bottom: 0.5rem;
        }

        @media (max-width: 768px) {
            /* Navbar */
            .navbar { position: sticky; top: 0; z-index: 999; }
            .nav-menu { display: none; flex-direction: column; position: absolute; top: 100%; left: 0; right: 0; background: var(--rustic-cream, #f5f0e8); padding: 1rem; gap: 0.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
            .nav-menu.mobile-open { display: flex; }
            .nav-toggle { display: block; }
            .nav-logo { max-width: 140px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

            /* Hero */
            .hero { min-height: 100svh; }
            .hero-names { font-size: 2.8rem; line-height: 1.1; }

            /* Countdown — 4-kolom grid */
            .countdown-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.5rem; max-width: 360px; margin: 2rem auto; }
            .countdown-box { min-width: 0; padding: 0.75rem 0.25rem; }
            .countdown-num { font-size: 1.6rem; }
            .countdown-unit { font-size: 0.65rem; }

            /* Layout */
            .couple-wrapper { grid-template-columns: 1fr; gap: 2.5rem; }
            .events-grid { grid-template-columns: 1fr; }
            .story-row, .story-row.reverse { grid-template-columns: 1fr; direction: ltr; gap: 2rem; }
            .story-img-wrap { order: -1; }
            .gallery-grid { grid-template-columns: 1fr 1fr; }

            /* Amplop */
            .amplop-number { font-size: 1.6rem; word-break: break-all; }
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

    <!-- Guest Personal Banner -->
    <div class="guest-banner">
        Kepada Yth. Bapak/Ibu/Sahabat: <strong>{{ $guestName }}</strong>
    </div>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="#home" class="nav-logo">{{ substr($invitation->bride_name, 0, 1) }} & {{ substr($invitation->groom_name, 0, 1) }}</a>
            <ul class="nav-menu">
                <li><a href="#home">Home</a></li>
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
            <div class="leaf-icon"><i class="fas fa-leaf"></i></div>
            <p style="letter-spacing:4px;text-transform:uppercase;font-size:0.85rem;color:var(--text-sub)">Rustic Wedding Celebration</p>
            <h1 class="hero-names">
                {{ $invitation->bride_name }}
                <span>&amp;</span>
                {{ $invitation->groom_name }}
            </h1>
            <p style="font-family:'Playfair Display',serif;font-size:1.2rem;color:var(--rustic-brown);margin-bottom:1.5rem">
                {{ $invitation->wedding_date_formatted ?? 'Hari Bahagia' }}
            </p>

            <div class="countdown-grid" id="countdown">
                <div class="countdown-box"><span class="countdown-num" id="days">00</span><span class="countdown-unit">Hari</span></div>
                <div class="countdown-box"><span class="countdown-num" id="hours">00</span><span class="countdown-unit">Jam</span></div>
                <div class="countdown-box"><span class="countdown-num" id="minutes">00</span><span class="countdown-unit">Menit</span></div>
                <div class="countdown-box"><span class="countdown-num" id="seconds">00</span><span class="countdown-unit">Detik</span></div>
            </div>

            <a href="#events" class="btn-rustic">Rangkaian Acara</a>
        </div>
    </section>

    <!-- Couple Section -->
    <section class="section" id="couple">
        <div class="section-container">
            <div class="section-head">
                <p class="section-subtitle">Dua Jiwa</p>
                <h2 class="section-title">Mempelai Pengantin</h2>
                <div class="botanical-divider">🌿 &bull; 🌿 &bull; 🌿</div>
            </div>

            <div class="couple-wrapper">
                <!-- Bride -->
                <div class="couple-card">
                    <div class="couple-photo">
                        <img src="{{ $invitation->bride_photo_url }}" alt="{{ $invitation->bride_name }}">
                    </div>
                    <h3 class="couple-name">{{ $invitation->bride_name }}</h3>
                    <p style="color:var(--text-sub);line-height:1.7">
                        Putri tercinta dari:<br>
                        <strong>Bapak {{ $invitation->bride_father ?? '-' }}</strong><br>
                        &amp; <strong>Ibu {{ $invitation->bride_mother ?? '-' }}</strong>
                    </p>
                </div>

                <!-- Groom -->
                <div class="couple-card">
                    <div class="couple-photo">
                        <img src="{{ $invitation->groom_photo_url }}" alt="{{ $invitation->groom_name }}">
                    </div>
                    <h3 class="couple-name">{{ $invitation->groom_name }}</h3>
                    <p style="color:var(--text-sub);line-height:1.7">
                        Putra tercinta dari:<br>
                        <strong>Bapak {{ $invitation->groom_father ?? '-' }}</strong><br>
                        &amp; <strong>Ibu {{ $invitation->groom_mother ?? '-' }}</strong>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Events Section -->
    <section class="section" id="events" style="background:var(--rustic-sage-light)">
        <div class="section-container">
            <div class="section-head">
                <p class="section-subtitle">Save The Date</p>
                <h2 class="section-title">Waktu &amp; Tempat Acara</h2>
                <div class="botanical-divider">🌿 &bull; 🌿 &bull; 🌿</div>
            </div>

            <div class="events-grid">
                <!-- Akad -->
                <div class="event-card">
                    <div class="event-icon"><i class="fas fa-ring"></i></div>
                    <h3 style="font-family:'Playfair Display',serif;font-size:1.75rem;margin-bottom:0.75rem;color:var(--rustic-wood)">Akad Nikah</h3>
                    <p style="font-size:1.1rem;font-weight:600;color:var(--rustic-green);margin-bottom:0.75rem">
                        {{ $invitation->akad_date?->format('d F Y') ?? $invitation->wedding_date_formatted ?? '-' }}
                        &bull; {{ $invitation->akad_time ?? '09:00' }} WIB
                    </p>
                    <p style="color:var(--text-sub);font-size:0.95rem;line-height:1.7">
                        <strong>{{ $invitation->venue_name ?? 'Lokasi Akad' }}</strong><br>
                        {{ $invitation->venue_address ?? '-' }}
                    </p>
                </div>

                <!-- Resepsi -->
                <div class="event-card">
                    <div class="event-icon"><i class="fas fa-glass-cheers"></i></div>
                    <h3 style="font-family:'Playfair Display',serif;font-size:1.75rem;margin-bottom:0.75rem;color:var(--rustic-wood)">Resepsi Pernikahan</h3>
                    <p style="font-size:1.1rem;font-weight:600;color:var(--rustic-green);margin-bottom:0.75rem">
                        {{ $invitation->wedding_date_formatted ?? '-' }}
                        &bull; {{ $invitation->wedding_time ?? '11:00' }} WIB
                    </p>
                    <p style="color:var(--text-sub);font-size:0.95rem;line-height:1.7">
                        <strong>{{ $invitation->reception_venue ?? $invitation->venue_name ?? 'Lokasi Resepsi' }}</strong><br>
                        {{ $invitation->reception_address ?? $invitation->venue_address ?? '-' }}
                    </p>
                </div>
            </div>

            @if($invitation->venue_map_link)
            <div style="text-align:center;margin-top:3rem">
                <a href="{{ $invitation->venue_map_link }}" target="_blank" class="btn-rustic">
                    <i class="fas fa-map-marked-alt"></i> Petunjuk Arah (Google Maps)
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
                <p class="section-subtitle">Our Journey</p>
                <h2 class="section-title">Kisah Cinta Kami</h2>
                <div class="botanical-divider">🌿 &bull; 🌿 &bull; 🌿</div>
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
                        <div class="story-photo-box" style="display:flex;align-items:center;justify-content:center;background:#EBF1EA">
                            <i class="fas fa-heart" style="font-size:3rem;color:var(--rustic-sage);opacity:0.5"></i>
                        </div>
                        @endif
                    </div>
                    <div>
                        @if(!empty($m['date']))<span class="story-date-badge">{{ $m['date'] }}</span>@endif
                        <h3 class="story-title">{{ $m['title'] ?? 'Momen Berharga' }}</h3>
                        @if(!empty($m['description']))<p style="color:var(--text-sub);line-height:1.8;font-size:0.95rem">{{ $m['description'] }}</p>@endif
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
                <p class="section-subtitle">Our Journey</p>
                <h2 class="section-title">Kisah Cinta Kami</h2>
                <div class="botanical-divider">🌿 &bull; 🌿 &bull; 🌿</div>
            </div>
            <div style="max-width:750px;margin:0 auto;text-align:center;color:var(--text-sub);font-size:1.05rem;line-height:2">
                {!! nl2br(e($invitation->love_story)) !!}
            </div>
        </div>
    </section>
    @endif

    <!-- Gallery -->
    <section class="section" id="gallery" style="background:var(--rustic-sage-light)">
        <div class="section-container">
            <div class="section-head">
                <p class="section-subtitle">Momen Terindah</p>
                <h2 class="section-title">Galeri Foto</h2>
                <div class="botanical-divider">🌿 &bull; 🌿 &bull; 🌿</div>
            </div>

            <div class="gallery-grid">
                @foreach($invitation->gallery_photo_urls as $img)
                <div class="gallery-card">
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
                <div class="botanical-divider">🌿 &bull; 🌿 &bull; 🌿</div>
                <p style="color:var(--text-sub);max-width:550px;margin:1rem auto 0">
                    Doa restu Anda adalah hadiah terindah. Bagi keluarga dan sahabat yang ingin memberikan tanda kasih secara digital, dapat melalui rekening berikut:
                </p>
            </div>

            <div class="amplop-card">
                <div style="font-size:2.5rem;color:var(--rustic-green);margin-bottom:0.75rem"><i class="fas fa-gift"></i></div>
                <p style="font-family:'Playfair Display',serif;font-size:1.75rem;color:var(--rustic-wood);font-weight:700">{{ $invitation->bank_name }}</p>
                <div class="amplop-number">{{ $invitation->bank_account_number }}</div>
                <p style="color:var(--text-sub);margin-bottom:1.5rem">Atas Nama: <strong>{{ $invitation->bank_account_name }}</strong></p>
                <button type="button" class="btn-rustic" style="width:100%" onclick="salinRekening('{{ $invitation->bank_account_number }}', this)">
                    <i class="fas fa-copy"></i> Salin Nomor Rekening
                </button>
            </div>
        </div>
    </section>
    @endif

    <!-- RSVP Section -->
    <section class="section" id="rsvp" style="background:var(--rustic-sage-light)">
        <div class="section-container">
            <div class="section-head">
                <p class="section-subtitle">Konfirmasi</p>
                <h2 class="section-title">RSVP &amp; Doa Restu</h2>
                <div class="botanical-divider">🌿 &bull; 🌿 &bull; 🌿</div>
            </div>

            @if(session('rsvp_success'))
            <div style="background:#10b981;color:#fff;padding:1.25rem;border-radius:10px;max-width:600px;margin:0 auto 2rem;text-align:center">
                {{ session('rsvp_success') }}
            </div>
            @endif
            @if(session('wish_success'))
            <div style="background:var(--rustic-green);color:#fff;padding:1.25rem;border-radius:10px;max-width:600px;margin:0 auto 2rem;text-align:center">
                {{ session('wish_success') }}
            </div>
            @endif

            <div class="rsvp-box">
                <form method="POST" action="{{ route('invitation.rsvp', $invitation->invitation_code) }}">
                    @csrf
                    <input type="text" name="name" class="form-input-rustic" value="{{ old('name', $guestName !== 'Tamu Undangan' ? $guestName : '') }}" required placeholder="Nama Lengkap Anda">
                    <input type="tel" name="phone" class="form-input-rustic" value="{{ old('phone') }}" placeholder="Nomor WhatsApp">
                    <select name="rsvp_status" class="form-input-rustic" required>
                        <option value="attending">Ya, Saya Akan Hadir</option>
                        <option value="not_attending">Maaf, Tidak Bisa Hadir</option>
                        <option value="maybe">Masih Ragu</option>
                    </select>
                    <input type="number" name="attending_count" class="form-input-rustic" value="1" min="1" max="10" placeholder="Jumlah Orang Hadir">
                    <textarea name="message" class="form-input-rustic" rows="4" placeholder="Tuliskan ucapan dan doa restu..."></textarea>
                    <button type="submit" class="btn-rustic" style="width:100%"><i class="fas fa-paper-plane"></i> Kirim RSVP &amp; Doa</button>
                </form>
            </div>

            <!-- Wishes -->
            @if($invitation->wishes->isNotEmpty())
            <div class="wishes-wrapper">
                <h3 style="font-family:'Playfair Display',serif;font-size:1.8rem;text-align:center;color:var(--rustic-wood);margin-bottom:1.5rem">
                    Doa Sahabat &amp; Kerabat
                </h3>
                @foreach($invitation->wishes as $w)
                <div class="wish-item">
                    <p style="font-weight:700;color:var(--rustic-green)"><i class="fas fa-user-circle"></i> {{ $w->guest_name }}</p>
                    <p style="color:var(--text-sub);font-size:0.95rem;margin-top:0.25rem">{{ $w->message }}</p>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </section>

    <!-- Music Floater -->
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
        <p style="color:var(--rustic-sage-light);font-size:0.9rem;letter-spacing:1px">
            Thank you for celebrating this joyful day with us!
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

        function salinRekening(rek, btn) {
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
