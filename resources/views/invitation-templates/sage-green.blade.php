<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sage Green - {{ $invitation->couple_title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Playfair+Display:ital,wght@0,600;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --sage-primary: #587B58;
            --sage-light: #8FA88F;
            --sage-soft: #EEF3EE;
            --sage-dark: #354E35;
            --bg-warm: #FAF9F6;
            --card-bg: #FFFFFF;
            --text-dark: #2A362A;
            --text-sub: #5E6D5E;
            --border-sage: #D5E2D5;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-warm);
            color: var(--text-dark);
            line-height: 1.8;
            overflow-x: hidden;
        }

        /* Banner */
        .guest-banner {
            background: var(--sage-dark);
            color: var(--sage-soft);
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
            background: rgba(250, 249, 246, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-sage);
            padding: 1.1rem 0;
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
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--sage-primary);
            text-decoration: none;
            letter-spacing: 1px;
        }
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 1.75rem;
        }
        .nav-menu a {
            color: var(--text-dark);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            transition: 0.3s;
        }
        .nav-menu a:hover { color: var(--sage-primary); }
        .nav-toggle { display: none; background: none; border: none; color: var(--sage-primary); font-size: 1.4rem; cursor: pointer; }

        /* Hero */
        .hero {
            min-height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 5rem 1.5rem;
            background: linear-gradient(rgba(250, 249, 246, 0.82), rgba(238, 243, 238, 0.88)), url('{{ $invitation->cover_photo_url }}') center/cover fixed;
        }
        .hero-box {
            max-width: 800px;
            background: rgba(255, 255, 255, 0.9);
            border: 2px solid var(--border-sage);
            border-radius: 24px;
            padding: 4rem 2.5rem;
            box-shadow: 0 15px 45px rgba(53, 78, 53, 0.08);
        }
        .hero-names {
            font-family: 'Cormorant Garamond', serif;
            font-size: 4.5rem;
            font-weight: 600;
            color: var(--sage-dark);
            line-height: 1.15;
            margin: 0.5rem 0 1.25rem;
        }
        .hero-names span {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 2.2rem;
            display: block;
            color: var(--sage-light);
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
            background: var(--sage-soft);
            border: 1px solid var(--border-sage);
            border-radius: 12px;
            padding: 0.85rem 1.25rem;
            min-width: 85px;
            text-align: center;
        }
        .countdown-num {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--sage-primary);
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
            font-size: 0.85rem;
            letter-spacing: 3px;
            color: var(--sage-primary);
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 0.5rem;
            display: block;
        }
        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3rem;
            color: var(--sage-dark);
        }
        .sage-divider {
            color: var(--sage-primary);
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
            border: 1px solid var(--border-sage);
            border-radius: 20px;
            padding: 3rem 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(53, 78, 53, 0.05);
        }
        .couple-photo {
            width: 200px;
            height: 200px;
            margin: 0 auto 1.5rem;
            border-radius: 50%;
            padding: 6px;
            background: linear-gradient(135deg, var(--sage-light), var(--sage-primary));
        }
        .couple-photo img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #fff;
        }
        .couple-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5rem;
            color: var(--sage-dark);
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
            border: 1px solid var(--border-sage);
            border-radius: 18px;
            padding: 3.5rem 2rem;
            text-align: center;
            border-top: 5px solid var(--sage-primary);
            box-shadow: 0 10px 30px rgba(53, 78, 53, 0.05);
        }
        .btn-sage {
            display: inline-block;
            margin-top: 1.5rem;
            padding: 0.85rem 2rem;
            background: var(--sage-primary);
            color: #fff;
            border-radius: 30px;
            text-decoration: none;
            font-size: 0.85rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-sage:hover {
            background: var(--sage-dark);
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
            border: 2px solid var(--border-sage);
            box-shadow: 0 10px 30px rgba(53, 78, 53, 0.08);
        }
        .story-photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .story-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.2rem;
            color: var(--sage-dark);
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
            border: 2px solid var(--border-sage);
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
            border: 2px solid var(--border-sage);
            border-radius: 20px;
            padding: 3.5rem 2.5rem;
            text-align: center;
            box-shadow: 0 12px 35px rgba(53, 78, 53, 0.08);
        }
        .amplop-number {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.4rem;
            font-weight: 700;
            color: var(--sage-dark);
            letter-spacing: 3px;
            margin: 1rem 0;
            background: var(--sage-soft);
            padding: 0.85rem 1.5rem;
            border-radius: 12px;
        }

        /* RSVP */
        .rsvp-box {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid var(--border-sage);
            border-radius: 20px;
            padding: 3rem 2.5rem;
            box-shadow: 0 12px 35px rgba(53, 78, 53, 0.08);
        }
        .form-input-sage {
            width: 100%;
            padding: 1rem 1.25rem;
            background: var(--sage-soft);
            border: 1px solid var(--border-sage);
            border-radius: 10px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.95rem;
            margin-bottom: 1.25rem;
            transition: 0.3s;
        }
        .form-input-sage:focus {
            outline: none;
            border-color: var(--sage-primary);
            background: #fff;
        }

        /* Wishes */
        .wishes-wrapper {
            max-width: 700px;
            margin: 3.5rem auto 0;
        }
        .wish-item {
            background: #fff;
            border-left: 4px solid var(--sage-primary);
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
            background: var(--sage-primary);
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
            background: var(--sage-dark);
            color: #fff;
            padding: 4.5rem 1.5rem;
            text-align: center;
        }
        .footer-logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3rem;
            color: var(--sage-soft);
            margin-bottom: 0.5rem;
        }

        @media (max-width: 768px) {
            /* Navbar */
            .navbar { position: sticky; top: 0; z-index: 999; }
            .nav-menu { display: none; flex-direction: column; position: absolute; top: 100%; left: 0; right: 0; background: var(--sage-light, #f0f4ee); padding: 1rem; gap: 0.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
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

@php
    $musicUrl = $invitation->background_music_url;
    $musicType = $invitation->background_music_type;
@endphp

    <!-- Guest Personal Banner -->
    <div class="guest-banner">
        Kepada Yth. Bapak/Ibu/Sahabat: <strong>{{ $guestName }}</strong>
    </div>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="#home" class="nav-logo">{{ substr($invitation->bride_name, 0, 1) }} &amp; {{ substr($invitation->groom_name, 0, 1) }}</a>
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
            <div style="font-size:2rem;color:var(--sage-primary);margin-bottom:0.75rem"><i class="fas fa-feather-alt"></i></div>
            <p style="letter-spacing:4px;text-transform:uppercase;font-size:0.85rem;color:var(--text-sub)">The Wedding of</p>
            <h1 class="hero-names">
                {{ $invitation->bride_name }}
                <span>&amp;</span>
                {{ $invitation->groom_name }}
            </h1>
            <p style="font-size:1.15rem;color:var(--sage-dark);letter-spacing:1px;margin-bottom:1.5rem">
                {{ $invitation->wedding_date_formatted ?? 'Hari Bahagia' }}
            </p>

            <div class="countdown-grid" id="countdown">
                <div class="countdown-box"><span class="countdown-num" id="days">00</span><span class="countdown-unit">Hari</span></div>
                <div class="countdown-box"><span class="countdown-num" id="hours">00</span><span class="countdown-unit">Jam</span></div>
                <div class="countdown-box"><span class="countdown-num" id="minutes">00</span><span class="countdown-unit">Menit</span></div>
                <div class="countdown-box"><span class="countdown-num" id="seconds">00</span><span class="countdown-unit">Detik</span></div>
            </div>

            <a href="#events" class="btn-sage">Rangkaian Acara</a>
        </div>
    </section>

    <!-- Couple Section -->
    <!-- Story Zigzag -->
    @if($invitation->love_story_milestones && count($invitation->love_story_milestones) > 0)
    <section class="section" id="story">
        <div class="section-container">
            <div class="section-head">
                <span class="section-subtitle">Our Story</span>
                <h2 class="section-title">Kisah Kasih Kami</h2>
                <div class="sage-divider">🌿 &bull; 🌿 &bull; 🌿</div>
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
                        <div class="story-photo-box" style="display:flex;align-items:center;justify-content:center;background:var(--sage-soft)">
                            <i class="fas fa-heart" style="font-size:3rem;color:var(--sage-light);opacity:0.5"></i>
                        </div>
                        @endif
                    </div>
                    <div>
                        @if(!empty($m['date']))<p style="font-size:0.8rem;letter-spacing:2px;color:var(--sage-primary);text-transform:uppercase;margin-bottom:0.5rem;font-weight:600">{{ $m['date'] }}</p>@endif
                        <h3 class="story-title">{{ $m['title'] ?? 'Momen' }}</h3>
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
                <span class="section-subtitle">Our Story</span>
                <h2 class="section-title">Kisah Kasih Kami</h2>
                <div class="sage-divider">🌿 &bull; 🌿 &bull; 🌿</div>
            </div>
            <div style="max-width:750px;margin:0 auto;text-align:center;color:var(--text-sub);font-size:1.05rem;line-height:2">
                {!! nl2br(e($invitation->love_story)) !!}
            </div>
        </div>
    </section>
    @endif

    <section class="section" id="couple">
        <div class="section-container">
            <div class="section-head">
                <span class="section-subtitle">Dua Hati Bersatu</span>
                <h2 class="section-title">Mempelai Pengantin</h2>
                <div class="sage-divider">🌿 &bull; 🌿 &bull; 🌿</div>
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
    <section class="section" id="events" style="background:var(--sage-soft)">
        <div class="section-container">
            <div class="section-head">
                <span class="section-subtitle">Save The Date</span>
                <h2 class="section-title">Waktu &amp; Tempat Acara</h2>
                <div class="sage-divider">🌿 &bull; 🌿 &bull; 🌿</div>
            </div>

            <div class="events-grid">
                <!-- Akad -->
                <div class="event-card">
                    <div style="font-size:2rem;color:var(--sage-primary);margin-bottom:1rem"><i class="fas fa-ring"></i></div>
                    <h3 style="font-family:'Cormorant Garamond',serif;font-size:2rem;margin-bottom:0.75rem;color:var(--sage-dark)">Akad Nikah</h3>
                    <p style="font-size:1.1rem;font-weight:600;color:var(--sage-primary);margin-bottom:0.75rem">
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
                    <div style="font-size:2rem;color:var(--sage-primary);margin-bottom:1rem"><i class="fas fa-glass-cheers"></i></div>
                    <h3 style="font-family:'Cormorant Garamond',serif;font-size:2rem;margin-bottom:0.75rem;color:var(--sage-dark)">Resepsi Pernikahan</h3>
                    <p style="font-size:1.1rem;font-weight:600;color:var(--sage-primary);margin-bottom:0.75rem">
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
                <a href="{{ $invitation->venue_map_link }}" target="_blank" class="btn-sage">
                    <i class="fas fa-map-marked-alt"></i> Petunjuk Arah (Google Maps)
                </a>
            </div>
            @endif
        </div>
    </section>

    <!-- Gallery -->
    <section class="section" id="gallery" style="background:var(--sage-soft)">
        <div class="section-container">
            <div class="section-head">
                <span class="section-subtitle">Moments</span>
                <h2 class="section-title">Galeri Foto</h2>
                <div class="sage-divider">🌿 &bull; 🌿 &bull; 🌿</div>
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
                <span class="section-subtitle">Tanda Kasih</span>
                <h2 class="section-title">Amplop Digital</h2>
                <div class="sage-divider">🌿 &bull; 🌿 &bull; 🌿</div>
                <p style="color:var(--text-sub);max-width:550px;margin:1rem auto 0">
                    Doa restu Anda adalah hadiah terindah bagi kami. Bagi yang berkenan memberikan tanda kasih secara digital:
                </p>
            </div>

            <div class="amplop-card">
                <div style="font-size:2.5rem;color:var(--sage-primary);margin-bottom:0.75rem"><i class="fas fa-gift"></i></div>
                <p style="font-family:'Cormorant Garamond',serif;font-size:1.8rem;color:var(--sage-dark);font-weight:700">{{ $invitation->bank_name }}</p>
                <div class="amplop-number">{{ $invitation->bank_account_number }}</div>
                <p style="color:var(--text-sub);margin-bottom:1.5rem">Atas Nama: <strong>{{ $invitation->bank_account_name }}</strong></p>
                <button type="button" class="btn-sage" style="width:100%" onclick="salinRekening('{{ $invitation->bank_account_number }}', this)">
                    <i class="fas fa-copy"></i> Salin Nomor Rekening
                </button>
            </div>
        </div>
    </section>
    @endif

    <!-- RSVP Section -->
    <section class="section" id="rsvp" style="background:var(--sage-soft)">
        <div class="section-container">
            <div class="section-head">
                <span class="section-subtitle">Konfirmasi</span>
                <h2 class="section-title">RSVP &amp; Doa Restu</h2>
                <div class="sage-divider">🌿 &bull; 🌿 &bull; 🌿</div>
            </div>

            @if(session('rsvp_success'))
            <div style="background:#10b981;color:#fff;padding:1.25rem;border-radius:10px;max-width:600px;margin:0 auto 2rem;text-align:center">
                {{ session('rsvp_success') }}
            </div>
            @endif
            @if(session('wish_success'))
            <div style="background:var(--sage-primary);color:#fff;padding:1.25rem;border-radius:10px;max-width:600px;margin:0 auto 2rem;text-align:center">
                {{ session('wish_success') }}
            </div>
            @endif

            <div class="rsvp-box">
                <form method="POST" action="{{ route('invitation.rsvp', $invitation->invitation_code) }}">
                    @csrf
                    <input type="text" name="name" class="form-input-sage" value="{{ old('name', $guestName !== 'Tamu Undangan' ? $guestName : '') }}" required placeholder="Nama Lengkap Anda">
                    <input type="tel" name="phone" class="form-input-sage" value="{{ old('phone') }}" placeholder="Nomor WhatsApp">
                    <select name="rsvp_status" class="form-input-sage" required>
                        <option value="attending">Ya, Saya Akan Hadir</option>
                        <option value="not_attending">Maaf, Tidak Bisa Hadir</option>
                        <option value="maybe">Masih Ragu</option>
                    </select>
                    <input type="number" name="attending_count" class="form-input-sage" value="1" min="1" max="10" placeholder="Jumlah Orang Hadir">
                    <textarea name="message" class="form-input-sage" rows="4" placeholder="Tuliskan ucapan dan doa restu..."></textarea>
                    <button type="submit" class="btn-sage" style="width:100%"><i class="fas fa-paper-plane"></i> Kirim RSVP &amp; Doa</button>
                </form>
            </div>

            <!-- Wishes -->
            @if($invitation->wishes->isNotEmpty())
            <div class="wishes-wrapper">
                <h3 style="font-family:'Cormorant Garamond',serif;font-size:2rem;text-align:center;color:var(--sage-dark);margin-bottom:1.5rem">
                    Doa Sahabat &amp; Kerabat
                </h3>
                @foreach($invitation->wishes as $w)
                <div class="wish-item">
                    <p style="font-weight:700;color:var(--sage-primary)"><i class="fas fa-user-circle"></i> {{ $w->guest_name }}</p>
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
            <source src="{{ $musicUrl }}" type="{{ $musicType }}">
        </audio>
        <button id="musicToggle" class="music-btn" onclick="toggleAudio()" title="Putar Musik">
            <i class="fas fa-music" id="musicIcon"></i>
        </button>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p class="footer-logo">{{ $invitation->couple_title }}</p>
        <p style="color:var(--sage-soft);font-size:0.9rem;letter-spacing:1px">
            Thank you for being a part of our special celebration!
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
