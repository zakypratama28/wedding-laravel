<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Geometric - {{ $invitation->couple_title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Syne:wght@500;600;700;800&family=Playfair+Display:ital,wght@0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --bg-dark: #0D0F12;
            --bg-card: #15181E;
            --bg-card-light: #1D222A;
            --accent-copper: #D97D54;
            --accent-gold: #E5A967;
            --accent-gradient: linear-gradient(135deg, #E5A967 0%, #D97D54 100%);
            --text-light: #F3F4F6;
            --text-muted: #9CA3AF;
            --border-geo: rgba(229, 169, 103, 0.25);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-dark);
            color: var(--text-light);
            line-height: 1.8;
            overflow-x: hidden;
        }

        /* Geometric Header Strip */
        .geo-strip {
            height: 8px;
            background: linear-gradient(90deg, #D97D54, #E5A967, #D97D54);
        }

        /* Banner */
        .guest-banner {
            background: #080A0D;
            color: var(--accent-gold);
            text-align: center;
            padding: 0.85rem 1rem;
            font-size: 0.85rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            border-bottom: 1px solid var(--border-geo);
            position: sticky;
            top: 0;
            z-index: 1001;
        }
        .guest-banner strong { color: #fff; }

        /* Navbar */
        .navbar {
            background: rgba(13, 15, 18, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-geo);
            padding: 1.1rem 0;
            position: sticky;
            top: 42px;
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
            font-family: 'Syne', sans-serif;
            font-size: 1.35rem;
            font-weight: 800;
            color: #fff;
            text-decoration: none;
            letter-spacing: 1px;
        }
        .nav-logo span { color: var(--accent-gold); }
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 1.75rem;
        }
        .nav-menu a {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            transition: 0.3s;
        }
        .nav-menu a:hover { color: var(--accent-gold); }
        .nav-toggle { display: none; background: none; border: none; color: #fff; font-size: 1.3rem; cursor: pointer; }

        /* Hero */
        .hero {
            min-height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 6rem 1.5rem;
            position: relative;
            background: linear-gradient(rgba(13, 15, 18, 0.82), rgba(13, 15, 18, 0.92)), url('{{ $invitation->cover_photo_url }}') center/cover fixed;
        }
        .hero-box {
            max-width: 820px;
            background: rgba(21, 24, 30, 0.85);
            border: 1px solid var(--border-geo);
            border-radius: 20px;
            padding: 4.5rem 2.5rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.6);
            position: relative;
        }
        .hero-box::before {
            content: '';
            position: absolute;
            inset: 12px;
            border: 1px dashed rgba(229, 169, 103, 0.2);
            border-radius: 14px;
            pointer-events: none;
        }
        .hero-tag {
            font-size: 0.8rem;
            letter-spacing: 5px;
            text-transform: uppercase;
            color: var(--accent-gold);
            margin-bottom: 1.25rem;
            font-weight: 600;
        }
        .hero-names {
            font-family: 'Syne', sans-serif;
            font-size: 3.8rem;
            font-weight: 800;
            color: #fff;
            line-height: 1.15;
            margin-bottom: 1.25rem;
        }
        .hero-names span {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 2.2rem;
            display: block;
            color: var(--accent-copper);
            font-weight: 400;
        }
        .hero-date {
            font-size: 1.1rem;
            color: var(--text-light);
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* Countdown */
        .countdown-flex {
            display: flex;
            justify-content: center;
            gap: 1.25rem;
            margin: 2.5rem 0;
            flex-wrap: wrap;
        }
        .countdown-cell {
            background: var(--bg-card-light);
            border: 1px solid var(--border-geo);
            border-radius: 12px;
            padding: 0.85rem 1.5rem;
            min-width: 85px;
            text-align: center;
        }
        .countdown-val {
            font-family: 'Syne', sans-serif;
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--accent-gold);
            display: block;
            line-height: 1;
        }
        .countdown-lbl {
            font-size: 0.7rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-top: 0.35rem;
        }

        /* Sections */
        .section {
            padding: 6.5rem 1.5rem;
        }
        .section-alt { background: var(--bg-card); }
        .section-container {
            max-width: 1050px;
            margin: 0 auto;
        }
        .section-head {
            text-align: center;
            margin-bottom: 4rem;
        }
        .section-badge {
            font-size: 0.75rem;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--accent-gold);
            margin-bottom: 0.5rem;
            display: block;
            font-weight: 600;
        }
        .section-title {
            font-family: 'Syne', sans-serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: #fff;
        }
        .geo-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            color: var(--accent-copper);
            font-size: 1rem;
            margin: 1.25rem auto 0;
        }
        .geo-divider::before, .geo-divider::after {
            content: '';
            width: 50px;
            height: 1px;
            background: var(--accent-gradient);
        }

        /* Couple */
        .couple-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3.5rem;
        }
        .couple-box {
            background: var(--bg-card);
            border: 1px solid var(--border-geo);
            border-radius: 18px;
            padding: 3rem 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            position: relative;
        }
        .section-alt .couple-box { background: var(--bg-dark); }
        .couple-photo-hex {
            width: 200px;
            height: 200px;
            margin: 0 auto 1.75rem;
            border-radius: 24px;
            padding: 5px;
            background: var(--accent-gradient);
            box-shadow: 0 8px 25px rgba(0,0,0,0.5);
        }
        .couple-photo-hex img {
            width: 100%;
            height: 100%;
            border-radius: 20px;
            object-fit: cover;
        }
        .couple-person-name {
            font-family: 'Syne', sans-serif;
            font-size: 1.9rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 0.5rem;
        }

        /* Events */
        .events-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2.5rem;
        }
        .event-card {
            background: var(--bg-dark);
            border: 1px solid var(--border-geo);
            border-radius: 18px;
            padding: 3.5rem 2rem;
            text-align: center;
            border-top: 4px solid var(--accent-gold);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .btn-geo {
            display: inline-block;
            margin-top: 1.5rem;
            padding: 0.85rem 2rem;
            background: var(--accent-gradient);
            color: var(--bg-dark);
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.85rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            font-weight: 700;
            transition: 0.3s;
        }
        .btn-geo:hover {
            opacity: 0.9;
            transform: translateY(-2px);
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
            border-radius: 14px;
            overflow: hidden;
            border: 2px solid var(--border-geo);
            aspect-ratio: 4/3;
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
        }
        .story-photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .story-tag {
            font-size: 0.75rem;
            letter-spacing: 2px;
            color: var(--accent-gold);
            text-transform: uppercase;
            margin-bottom: 0.5rem;
            display: inline-block;
        }
        .story-title {
            font-family: 'Syne', sans-serif;
            font-size: 1.85rem;
            color: #fff;
            margin-bottom: 0.75rem;
        }

        /* Gallery */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }
        .gallery-card {
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid var(--border-geo);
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
            background: var(--bg-card);
            border: 1px solid var(--border-geo);
            border-radius: 20px;
            padding: 3.5rem 2.5rem;
            text-align: center;
            box-shadow: 0 15px 45px rgba(0,0,0,0.4);
        }
        .amplop-number {
            font-family: 'Syne', sans-serif;
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--accent-gold);
            letter-spacing: 3px;
            margin: 1.25rem 0;
            background: var(--bg-dark);
            padding: 0.85rem 1.5rem;
            border-radius: 10px;
            border: 1px dashed var(--border-geo);
        }

        /* RSVP */
        .rsvp-card {
            max-width: 600px;
            margin: 0 auto;
            background: var(--bg-card);
            border: 1px solid var(--border-geo);
            border-radius: 20px;
            padding: 3rem 2.5rem;
            box-shadow: 0 15px 45px rgba(0,0,0,0.4);
        }
        .form-input-geo {
            width: 100%;
            padding: 1rem 1.25rem;
            background: var(--bg-dark);
            border: 1px solid var(--border-geo);
            border-radius: 8px;
            color: #fff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.95rem;
            margin-bottom: 1.25rem;
            transition: 0.3s;
        }
        .form-input-geo:focus {
            outline: none;
            border-color: var(--accent-gold);
        }
        .form-input-geo option { background: var(--bg-dark); color: #fff; }

        /* Wishes */
        .wishes-wrap {
            max-width: 700px;
            margin: 3.5rem auto 0;
        }
        .wish-card {
            background: var(--bg-card);
            border-left: 4px solid var(--accent-copper);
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
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--accent-gradient);
            color: var(--bg-dark);
            border: 2px solid #fff;
            font-size: 1.2rem;
            cursor: pointer;
            box-shadow: 0 5px 20px rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
        }
        .music-btn.playing { animation: spin 4s linear infinite; }
        @keyframes spin { 100% { transform: rotate(360deg); } }

        /* Footer */
        .footer {
            background: #080A0D;
            border-top: 1px solid var(--border-geo);
            padding: 4.5rem 1.5rem 3rem;
            text-align: center;
        }

        @media (max-width: 768px) {
            .nav-menu { display: none; }
            .nav-toggle { display: block; }
            .hero-names { font-size: 2.8rem; }
            .couple-grid { grid-template-columns: 1fr; gap: 2.5rem; }
            .events-grid { grid-template-columns: 1fr; }
            .story-row, .story-row.reverse { grid-template-columns: 1fr; direction: ltr; gap: 2rem; }
            .gallery-grid { grid-template-columns: 1fr 1fr; }
            .amplop-number { font-size: 1.6rem; }
            .section { padding: 4rem 1.25rem; }
            .countdown-flex { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.5rem; max-width: 360px; margin: 2rem auto; }
            .countdown-cell { min-width: 0; padding: 0.75rem 0.25rem; }
            .countdown-val { font-size: 1.6rem; }
            .countdown-lbl { font-size: 0.65rem; }
        }
    </style>
</head>
<body>
    @php
        $guestName = isset($guestName) ? $guestName : request('to', request('guest', 'Tamu Undangan'));
    @endphp

    <div class="geo-strip"></div>

    <!-- Guest Personal Banner -->
    <div class="guest-banner">
        Kepada Yth. Bapak/Ibu/Saudara/i: <strong>{{ $guestName }}</strong>
    </div>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="#home" class="nav-logo">{{ substr($invitation->bride_name, 0, 1) }}<span>&amp;</span>{{ substr($invitation->groom_name, 0, 1) }}</a>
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
            <p class="hero-tag">The Wedding Celebration</p>
            <h1 class="hero-names">
                {{ $invitation->bride_name }}
                <span>&amp;</span>
                {{ $invitation->groom_name }}
            </h1>
            <p class="hero-date">{{ $invitation->wedding_date_formatted ?? 'Save The Date' }}</p>

            <div class="countdown-flex" id="countdown">
                <div class="countdown-cell"><span class="countdown-val" id="days">00</span><span class="countdown-lbl">Hari</span></div>
                <div class="countdown-cell"><span class="countdown-val" id="hours">00</span><span class="countdown-lbl">Jam</span></div>
                <div class="countdown-cell"><span class="countdown-val" id="minutes">00</span><span class="countdown-lbl">Menit</span></div>
                <div class="countdown-cell"><span class="countdown-val" id="seconds">00</span><span class="countdown-lbl">Detik</span></div>
            </div>

            <a href="#events" class="btn-geo">Rangkaian Acara</a>
        </div>
    </section>

    <!-- Couple Section -->
    <section class="section" id="couple">
        <div class="section-container">
            <div class="section-head">
                <span class="section-badge">The Happy Couple</span>
                <h2 class="section-title">Mempelai Pengantin</h2>
                <div class="geo-divider">◈</div>
            </div>

            <div class="couple-grid">
                <!-- Bride -->
                <div class="couple-box">
                    <div class="couple-photo-hex">
                        <img src="{{ $invitation->bride_photo_url }}" alt="{{ $invitation->bride_name }}">
                    </div>
                    <h3 class="couple-person-name">{{ $invitation->bride_name }}</h3>
                    <p style="color:var(--text-muted);line-height:1.7">
                        Putri tercinta dari:<br>
                        <strong>Bapak {{ $invitation->bride_father ?? '-' }}</strong><br>
                        &amp; <strong>Ibu {{ $invitation->bride_mother ?? '-' }}</strong>
                    </p>
                </div>

                <!-- Groom -->
                <div class="couple-box">
                    <div class="couple-photo-hex">
                        <img src="{{ $invitation->groom_photo_url }}" alt="{{ $invitation->groom_name }}">
                    </div>
                    <h3 class="couple-person-name">{{ $invitation->groom_name }}</h3>
                    <p style="color:var(--text-muted);line-height:1.7">
                        Putra tercinta dari:<br>
                        <strong>Bapak {{ $invitation->groom_father ?? '-' }}</strong><br>
                        &amp; <strong>Ibu {{ $invitation->groom_mother ?? '-' }}</strong>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Events Section -->
    <section class="section section-alt" id="events">
        <div class="section-container">
            <div class="section-head">
                <span class="section-badge">Save The Date</span>
                <h2 class="section-title">Waktu &amp; Lokasi</h2>
                <div class="geo-divider">◈</div>
            </div>

            <div class="events-grid">
                <!-- Akad -->
                <div class="event-card">
                    <div style="font-size:2rem;color:var(--accent-gold);margin-bottom:1rem"><i class="fas fa-ring"></i></div>
                    <h3 style="font-family:'Syne',sans-serif;font-size:1.75rem;color:#fff;margin-bottom:0.75rem">Akad Nikah</h3>
                    <p style="font-size:1.1rem;font-weight:600;color:var(--accent-copper);margin-bottom:0.75rem">
                        {{ $invitation->akad_date?->format('d F Y') ?? $invitation->wedding_date_formatted ?? '-' }}
                        &bull; {{ $invitation->akad_time ?? '09:00' }} WIB
                    </p>
                    <p style="color:var(--text-muted);font-size:0.95rem;line-height:1.7">
                        <strong>{{ $invitation->venue_name ?? 'Lokasi Akad' }}</strong><br>
                        {{ $invitation->venue_address ?? '-' }}
                    </p>
                </div>

                <!-- Resepsi -->
                <div class="event-card">
                    <div style="font-size:2rem;color:var(--accent-gold);margin-bottom:1rem"><i class="fas fa-glass-cheers"></i></div>
                    <h3 style="font-family:'Syne',sans-serif;font-size:1.75rem;color:#fff;margin-bottom:0.75rem">Resepsi Pernikahan</h3>
                    <p style="font-size:1.1rem;font-weight:600;color:var(--accent-copper);margin-bottom:0.75rem">
                        {{ $invitation->wedding_date_formatted ?? '-' }}
                        &bull; {{ $invitation->wedding_time ?? '11:00' }} WIB
                    </p>
                    <p style="color:var(--text-muted);font-size:0.95rem;line-height:1.7">
                        <strong>{{ $invitation->reception_venue ?? $invitation->venue_name ?? 'Lokasi Resepsi' }}</strong><br>
                        {{ $invitation->reception_address ?? $invitation->venue_address ?? '-' }}
                    </p>
                </div>
            </div>

            @if($invitation->venue_map_link)
            <div style="text-align:center;margin-top:3rem">
                <a href="{{ $invitation->venue_map_link }}" target="_blank" class="btn-geo">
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
                <span class="section-badge">Timeline</span>
                <h2 class="section-title">Kisah Cinta Kami</h2>
                <div class="geo-divider">◈</div>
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
                        <div class="story-photo-box" style="display:flex;align-items:center;justify-content:center;background:var(--bg-card)">
                            <i class="fas fa-heart" style="font-size:3rem;color:var(--accent-copper);opacity:0.4"></i>
                        </div>
                        @endif
                    </div>
                    <div>
                        @if(!empty($m['date']))<span class="story-tag">{{ $m['date'] }}</span>@endif
                        <h3 class="story-title">{{ $m['title'] ?? 'Momen' }}</h3>
                        @if(!empty($m['description']))<p style="color:var(--text-muted);line-height:1.8;font-size:0.95rem">{{ $m['description'] }}</p>@endif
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
                <span class="section-badge">Timeline</span>
                <h2 class="section-title">Kisah Cinta Kami</h2>
                <div class="geo-divider">◈</div>
            </div>
            <div style="max-width:750px;margin:0 auto;text-align:center;color:var(--text-muted);font-size:1.05rem;line-height:2">
                {!! nl2br(e($invitation->love_story)) !!}
            </div>
        </div>
    </section>
    @endif

    <!-- Gallery -->
    <section class="section section-alt" id="gallery">
        <div class="section-container">
            <div class="section-head">
                <span class="section-badge">Memories</span>
                <h2 class="section-title">Galeri Foto</h2>
                <div class="geo-divider">◈</div>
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
                <span class="section-badge">Wedding Gift</span>
                <h2 class="section-title">Amplop Digital</h2>
                <div class="geo-divider">◈</div>
                <p style="color:var(--text-muted);max-width:550px;margin:1rem auto 0">
                    Doa restu Anda adalah anugerah terbesar bagi kami. Bagi keluarga dan kerabat yang ingin memberikan tanda kasih secara digital, dapat melalui rekening berikut:
                </p>
            </div>

            <div class="amplop-card">
                <div style="font-size:2.5rem;color:var(--accent-gold);margin-bottom:0.75rem"><i class="fas fa-wallet"></i></div>
                <p style="font-family:'Syne',sans-serif;font-size:1.75rem;color:#fff;font-weight:700">{{ $invitation->bank_name }}</p>
                <div class="amplop-number">{{ $invitation->bank_account_number }}</div>
                <p style="color:var(--text-muted);margin-bottom:1.75rem">Atas Nama: <strong style="color:#fff">{{ $invitation->bank_account_name }}</strong></p>
                <button type="button" class="btn-geo" style="width:100%" onclick="salinRekening('{{ $invitation->bank_account_number }}', this)">
                    <i class="fas fa-copy"></i> Salin Nomor Rekening
                </button>
            </div>
        </div>
    </section>
    @endif

    <!-- RSVP Section -->
    <section class="section section-alt" id="rsvp">
        <div class="section-container">
            <div class="section-head">
                <span class="section-badge">Reservation</span>
                <h2 class="section-title">RSVP &amp; Doa Restu</h2>
                <div class="geo-divider">◈</div>
            </div>

            @if(session('rsvp_success'))
            <div style="background:#10b981;color:#fff;padding:1.25rem;border-radius:10px;max-width:600px;margin:0 auto 2rem;text-align:center">
                {{ session('rsvp_success') }}
            </div>
            @endif
            @if(session('wish_success'))
            <div style="background:var(--accent-copper);color:#fff;padding:1.25rem;border-radius:10px;max-width:600px;margin:0 auto 2rem;text-align:center">
                {{ session('wish_success') }}
            </div>
            @endif

            <div class="rsvp-card">
                <form method="POST" action="{{ route('invitation.rsvp', $invitation->invitation_code) }}">
                    @csrf
                    <input type="text" name="name" class="form-input-geo" value="{{ old('name', $guestName !== 'Tamu Undangan' ? $guestName : '') }}" required placeholder="Nama Lengkap Anda">
                    <input type="tel" name="phone" class="form-input-geo" value="{{ old('phone') }}" placeholder="Nomor WhatsApp">
                    <select name="rsvp_status" class="form-input-geo" required>
                        <option value="attending">Ya, Saya Akan Hadir</option>
                        <option value="not_attending">Maaf, Tidak Bisa Hadir</option>
                        <option value="maybe">Masih Ragu</option>
                    </select>
                    <input type="number" name="attending_count" class="form-input-geo" value="1" min="1" max="10" placeholder="Jumlah Orang Hadir">
                    <textarea name="message" class="form-input-geo" rows="4" placeholder="Tuliskan ucapan dan doa restu..."></textarea>
                    <button type="submit" class="btn-geo" style="width:100%"><i class="fas fa-paper-plane"></i> Kirim RSVP &amp; Doa</button>
                </form>
            </div>

            <!-- Wishes -->
            @if($invitation->wishes->isNotEmpty())
            <div class="wishes-wrap">
                <h3 style="font-family:'Syne',sans-serif;font-size:1.8rem;text-align:center;color:#fff;margin-bottom:1.5rem">
                    Doa Kerabat &amp; Sahabat
                </h3>
                @foreach($invitation->wishes as $w)
                <div class="wish-card">
                    <p style="font-weight:700;color:var(--accent-gold)"><i class="fas fa-user-circle"></i> {{ $w->guest_name }}</p>
                    <p style="color:var(--text-muted);font-size:0.95rem;margin-top:0.25rem">{{ $w->message }}</p>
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
        <p style="font-family:'Syne',sans-serif;font-size:2rem;font-weight:800;color:#fff;margin-bottom:0.5rem">
            {{ $invitation->couple_title }}
        </p>
        <p style="color:var(--text-muted);font-size:0.85rem;letter-spacing:2px;text-transform:uppercase">
            Digital Wedding Invitation &bull; All Rights Reserved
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
