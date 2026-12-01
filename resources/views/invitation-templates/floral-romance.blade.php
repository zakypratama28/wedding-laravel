<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undangan Pernikahan - {{ $invitation->couple_title }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;600;700&family=Lora:ital,wght@0,400;0,600;1,400&family=Nunito:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --dusty-rose: #e8b4b8;
            --rose-dark: #c97c82;
            --sage: #a8c8b4;
            --sage-dark: #7aaa92;
            --cream: #fdf5f0;
            --cream-dark: #f5e8e0;
            --text-dark: #4a3540;
            --text-mid: #7a6570;
            --text-light: #a89098;
            --white: #ffffff;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Nunito', sans-serif;
            background-color: var(--cream);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* Guest Banner */
        .guest-banner {
            background: linear-gradient(135deg, var(--dusty-rose), var(--sage));
            color: white;
            text-align: center;
            padding: 12px 20px;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .guest-banner span { font-weight: 700; font-size: 1rem; }

        /* Navbar */
        nav {
            background: rgba(253,245,240,0.95);
            backdrop-filter: blur(10px);
            padding: 15px 30px;
            display: flex;
            justify-content: center;
            gap: 30px;
            position: sticky;
            top: 44px;
            z-index: 999;
            border-bottom: 1px solid rgba(232,180,184,0.3);
            flex-wrap: wrap;
        }
        nav a {
            color: var(--text-mid);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: color 0.3s;
        }
        nav a:hover { color: var(--rose-dark); }

        /* SVG Floral Decorations */
        .floral-top {
            width: 100%;
            text-align: center;
            padding: 15px 0 0;
            line-height: 0;
        }
        .floral-divider {
            text-align: center;
            margin: 20px 0;
        }

        /* Hero Section */
        #hero {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            background-color: var(--cream);
        }
        .hero-bg {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            filter: brightness(0.55);
            z-index: 0;
        }
        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(232,180,184,0.3), rgba(168,200,180,0.3));
            z-index: 1;
        }
        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 40px 20px;
            color: white;
        }
        .hero-label {
            font-family: 'Nunito', sans-serif;
            font-size: 0.85rem;
            letter-spacing: 4px;
            text-transform: uppercase;
            margin-bottom: 20px;
            opacity: 0.9;
        }
        .hero-names {
            font-family: 'Dancing Script', cursive;
            font-size: clamp(3rem, 10vw, 6rem);
            line-height: 1.1;
            margin-bottom: 15px;
            text-shadow: 2px 4px 20px rgba(0,0,0,0.3);
        }
        .hero-and {
            font-family: 'Lora', serif;
            font-style: italic;
            font-size: 1.5rem;
            margin: 5px 0;
            opacity: 0.9;
        }
        .hero-date {
            font-family: 'Lora', serif;
            font-size: 1.1rem;
            margin-top: 20px;
            letter-spacing: 2px;
            opacity: 0.9;
        }
        .hero-scroll {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 2;
            animation: bounce 2s infinite;
            color: white;
            font-size: 1.5rem;
            opacity: 0.8;
        }
        @keyframes bounce {
            0%, 100% { transform: translateX(-50%) translateY(0); }
            50% { transform: translateX(-50%) translateY(10px); }
        }

        /* Countdown */
        #countdown {
            background: white;
            padding: 50px 20px;
            text-align: center;
        }
        .countdown-grid {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 30px;
        }
        .countdown-item {
            background: linear-gradient(135deg, var(--dusty-rose), var(--rose-dark));
            color: white;
            padding: 20px 30px;
            border-radius: 15px;
            min-width: 90px;
            box-shadow: 0 8px 25px rgba(232,180,184,0.4);
        }
        .countdown-num {
            font-family: 'Dancing Script', cursive;
            font-size: 3rem;
            line-height: 1;
            display: block;
        }
        .countdown-label {
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 5px;
            opacity: 0.9;
        }

        /* Section styles */
        section { padding: 80px 20px; }
        .section-label {
            font-family: 'Nunito', sans-serif;
            font-size: 0.8rem;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--rose-dark);
            margin-bottom: 10px;
        }
        .section-title {
            font-family: 'Dancing Script', cursive;
            font-size: clamp(2.2rem, 6vw, 3.5rem);
            color: var(--text-dark);
            margin-bottom: 15px;
        }
        .section-subtitle {
            font-family: 'Lora', serif;
            font-style: italic;
            color: var(--text-mid);
            font-size: 1rem;
            margin-bottom: 40px;
        }
        .section-header { text-align: center; }

        /* Couple Section */
        #couple {
            background: var(--cream-dark);
        }
        .couple-grid {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            gap: 40px;
            align-items: center;
            max-width: 900px;
            margin: 0 auto;
        }
        .couple-card { text-align: center; }
        .couple-photo-wrap {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            overflow: hidden;
            margin: 0 auto 20px;
            border: 5px solid var(--dusty-rose);
            box-shadow: 0 10px 40px rgba(232,180,184,0.4);
        }
        .couple-photo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .couple-photo-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--dusty-rose), var(--sage));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: white;
        }
        .couple-name {
            font-family: 'Dancing Script', cursive;
            font-size: 2rem;
            color: var(--text-dark);
            margin-bottom: 8px;
        }
        .couple-parents {
            font-size: 0.85rem;
            color: var(--text-mid);
            line-height: 1.6;
        }
        .couple-and {
            font-family: 'Dancing Script', cursive;
            font-size: 4rem;
            color: var(--dusty-rose);
        }

        /* Events */
        #events { background: white; }
        .events-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            max-width: 800px;
            margin: 0 auto;
        }
        .event-card {
            background: var(--cream);
            border: 2px solid var(--dusty-rose);
            border-radius: 20px;
            padding: 35px 25px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .event-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--dusty-rose), var(--sage));
        }
        .event-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        .event-type {
            font-family: 'Dancing Script', cursive;
            font-size: 2rem;
            color: var(--rose-dark);
            margin-bottom: 15px;
        }
        .event-detail {
            font-family: 'Lora', serif;
            font-size: 0.95rem;
            color: var(--text-mid);
            line-height: 1.8;
            margin-bottom: 8px;
        }
        .event-detail strong { color: var(--text-dark); }
        .btn-maps {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 25px;
            background: var(--sage);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            transition: background 0.3s, transform 0.2s;
        }
        .btn-maps:hover { background: var(--sage-dark); transform: translateY(-2px); }

        /* Story */
        #story { background: var(--cream-dark); }
        .story-zigzag { max-width: 900px; margin: 0 auto; }
        .story-item {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
            margin-bottom: 60px;
        }
        .story-item.reverse .story-text { order: -1; }
        .story-photo {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(0,0,0,0.12);
        }
        .story-photo img {
            width: 100%;
            height: 300px;
            object-fit: cover;
        }
        .story-photo-placeholder {
            width: 100%;
            height: 300px;
            background: linear-gradient(135deg, var(--dusty-rose), var(--sage));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
        }
        .story-milestone-date {
            font-size: 0.8rem;
            letter-spacing: 3px;
            color: var(--rose-dark);
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        .story-milestone-title {
            font-family: 'Dancing Script', cursive;
            font-size: 2rem;
            color: var(--text-dark);
            margin-bottom: 15px;
        }
        .story-milestone-desc {
            font-family: 'Lora', serif;
            color: var(--text-mid);
            line-height: 1.8;
            font-size: 0.95rem;
        }
        .story-text-only {
            max-width: 700px;
            margin: 0 auto;
            text-align: center;
            font-family: 'Lora', serif;
            font-style: italic;
            color: var(--text-mid);
            font-size: 1.05rem;
            line-height: 1.9;
        }

        /* Gallery */
        #gallery { background: white; }
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            max-width: 1000px;
            margin: 0 auto;
        }
        .gallery-item {
            border-radius: 15px;
            overflow: hidden;
            aspect-ratio: 1;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .gallery-item:hover { transform: scale(1.03); }
        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .gallery-empty {
            text-align: center;
            color: var(--text-light);
            font-style: italic;
            padding: 40px;
        }

        /* Amplop Digital */
        #amplop { background: linear-gradient(135deg, var(--text-dark), #2d1f25); }
        #amplop .section-title { color: var(--dusty-rose); }
        #amplop .section-label { color: var(--sage); }
        .amplop-card {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(232,180,184,0.4);
            border-radius: 20px;
            padding: 35px;
            max-width: 450px;
            margin: 0 auto;
            text-align: center;
        }
        .amplop-bank {
            font-family: 'Dancing Script', cursive;
            font-size: 1.8rem;
            color: var(--dusty-rose);
            margin-bottom: 10px;
        }
        .amplop-account {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            letter-spacing: 2px;
            margin: 10px 0;
        }
        .amplop-name {
            color: rgba(255,255,255,0.7);
            font-size: 0.9rem;
            margin-bottom: 20px;
        }
        .btn-copy {
            background: var(--dusty-rose);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Nunito', sans-serif;
        }
        .btn-copy:hover { background: var(--rose-dark); transform: translateY(-2px); }

        /* RSVP */
        #rsvp { background: var(--cream); }
        .rsvp-form {
            max-width: 550px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.08);
            border: 1px solid rgba(232,180,184,0.3);
        }
        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-mid);
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid rgba(232,180,184,0.3);
            border-radius: 12px;
            font-family: 'Nunito', sans-serif;
            font-size: 0.95rem;
            color: var(--text-dark);
            background: var(--cream);
            transition: border-color 0.3s;
            outline: none;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            border-color: var(--dusty-rose);
        }
        .btn-submit {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--dusty-rose), var(--rose-dark));
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Nunito', sans-serif;
            transition: all 0.3s;
            letter-spacing: 1px;
        }
        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(232,180,184,0.5);
        }
        .flash-success {
            background: linear-gradient(135deg, var(--sage), var(--sage-dark));
            color: white;
            padding: 15px 25px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 25px;
            font-weight: 600;
        }
        .flash-error {
            background: #fee;
            color: #c0392b;
            padding: 15px 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        /* Wishes */
        #wishes { background: var(--cream-dark); }
        .wishes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            max-width: 1000px;
            margin: 0 auto;
        }
        .wish-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
            border-left: 4px solid var(--dusty-rose);
            position: relative;
        }
        .wish-quote {
            font-family: 'Lora', serif;
            font-style: italic;
            color: var(--text-mid);
            line-height: 1.7;
            margin-bottom: 15px;
        }
        .wish-name {
            font-weight: 700;
            color: var(--rose-dark);
            font-size: 0.9rem;
        }
        .wish-attendance {
            font-size: 0.8rem;
            color: var(--text-light);
            margin-top: 4px;
        }
        .wish-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            color: var(--dusty-rose);
            font-size: 1.5rem;
            opacity: 0.4;
        }

        /* Music Player */
        .music-player {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 9999;
        }
        .music-btn {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--dusty-rose), var(--rose-dark));
            border: none;
            color: white;
            font-size: 1.3rem;
            cursor: pointer;
            box-shadow: 0 8px 25px rgba(232,180,184,0.5);
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .music-btn:hover { transform: scale(1.1); }
        .music-btn.playing { animation: pulse-music 1.5s ease-in-out infinite; }
        @keyframes pulse-music {
            0%, 100% { box-shadow: 0 8px 25px rgba(232,180,184,0.5); }
            50% { box-shadow: 0 8px 40px rgba(232,180,184,0.8), 0 0 0 10px rgba(232,180,184,0.1); }
        }

        /* Footer */
        footer {
            background: var(--text-dark);
            color: rgba(255,255,255,0.7);
            text-align: center;
            padding: 40px 20px;
        }
        footer .footer-names {
            font-family: 'Dancing Script', cursive;
            font-size: 2.5rem;
            color: var(--dusty-rose);
            margin-bottom: 10px;
        }
        footer p { font-size: 0.85rem; line-height: 1.8; }

        /* Responsive */
        @media (max-width: 768px) {
            nav { gap: 15px; padding: 12px 15px; }
            nav a { font-size: 0.75rem; }
            .couple-grid {
                grid-template-columns: 1fr;
                text-align: center;
            }
            .couple-and { order: 2; font-size: 3rem; }
            .couple-card:last-child { order: 3; }
            .events-grid { grid-template-columns: 1fr; }
            .story-item { grid-template-columns: 1fr; }
            .story-item.reverse .story-text { order: 0; }
            .rsvp-form { padding: 25px; }
            .music-player { bottom: 20px; right: 20px; }
            .countdown-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.5rem; max-width: 360px; margin: 0 auto; }
            .countdown-item { min-width: 0; padding: 0.75rem 0.25rem; border-radius: 10px; }
            .countdown-num { font-size: 1.8rem; }
            .countdown-label { font-size: 0.65rem; letter-spacing: 1px; }
        }
        @media (max-width: 480px) {
            .guest-banner { font-size: 0.8rem; padding: 10px 15px; }
            nav { top: 40px; }
        }
    </style>
</head>
<body>

    <!-- Guest Banner -->
    <div class="guest-banner">
        <i class="fas fa-envelope-open-heart"></i> Kepada Yth. <span>{{ $guestName ?? 'Tamu Undangan' }}</span>
    </div>

    <!-- Navbar -->
    <nav>
        <a href="#hero">Beranda</a>
        <a href="#couple">Mempelai</a>
        <a href="#events">Acara</a>
        <a href="#story">Kisah</a>
        <a href="#gallery">Galeri</a>
        <a href="#rsvp">RSVP</a>
        @if($invitation->bank_name)
        <a href="#amplop">Amplop</a>
        @endif
    </nav>

    <!-- Hero -->
    <section id="hero">
        @if($invitation->cover_photo_url)
        <div class="hero-bg" style="background-image: url('{{ $invitation->cover_photo_url }}')"></div>
        @else
        <div class="hero-bg" style="background: linear-gradient(135deg, #e8b4b8, #a8c8b4)"></div>
        @endif
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <!-- Floral SVG Decoration -->
            <svg width="120" height="60" viewBox="0 0 120 60" style="margin-bottom:20px;opacity:0.8">
                <circle cx="20" cy="30" r="8" fill="#e8b4b8" opacity="0.7"/>
                <circle cx="35" cy="20" r="6" fill="#f7d1d4" opacity="0.7"/>
                <circle cx="35" cy="40" r="6" fill="#c8e0d4" opacity="0.7"/>
                <circle cx="50" cy="30" r="10" fill="#fdf5f0" opacity="0.5"/>
                <circle cx="70" cy="30" r="10" fill="#fdf5f0" opacity="0.5"/>
                <circle cx="85" cy="30" r="8" fill="#e8b4b8" opacity="0.7"/>
                <circle cx="100" cy="20" r="6" fill="#f7d1d4" opacity="0.7"/>
                <circle cx="100" cy="40" r="6" fill="#c8e0d4" opacity="0.7"/>
            </svg>
            <p class="hero-label">Undangan Pernikahan</p>
            <div class="hero-names">
                {{ $invitation->bride_name }}<br>
                <span class="hero-and">& </span>{{ $invitation->groom_name }}
            </div>
            <p class="hero-date">{{ $invitation->wedding_date_formatted }}</p>
        </div>
        <div class="hero-scroll"><i class="fas fa-chevron-down"></i></div>
    </section>

    <!-- Countdown -->
    <div id="countdown">
        <p class="section-label" style="text-align:center">Menghitung Hari</p>
        <h2 class="section-title" style="text-align:center;font-family:'Dancing Script',cursive;font-size:2.5rem;color:var(--text-dark)">Hari Bahagia Kami</h2>
        <div class="countdown-grid">
            <div class="countdown-item">
                <span class="countdown-num" id="cd-days">0</span>
                <span class="countdown-label">Hari</span>
            </div>
            <div class="countdown-item">
                <span class="countdown-num" id="cd-hours">0</span>
                <span class="countdown-label">Jam</span>
            </div>
            <div class="countdown-item">
                <span class="countdown-num" id="cd-minutes">0</span>
                <span class="countdown-label">Menit</span>
            </div>
            <div class="countdown-item">
                <span class="countdown-num" id="cd-seconds">0</span>
                <span class="countdown-label">Detik</span>
            </div>
        </div>
    </div>

    <!-- Couple -->
    <section id="couple">
        <div class="section-header">
            <p class="section-label">Mempelai</p>
            <h2 class="section-title">Dua Hati Menyatu</h2>
            <p class="section-subtitle">Yang insya Allah akan melangsungkan pernikahan</p>
        </div>
        <div class="couple-grid">
            <div class="couple-card">
                <div class="couple-photo-wrap">
                    @if($invitation->bride_photo_url)
                    <img src="{{ $invitation->bride_photo_url }}" alt="{{ $invitation->bride_name }}">
                    @else
                    <div class="couple-photo-placeholder"><i class="fas fa-heart"></i></div>
                    @endif
                </div>
                <h3 class="couple-name">{{ $invitation->bride_name }}</h3>
                <p class="couple-parents">
                    Putri dari<br>
                    <strong>{{ $invitation->bride_father }}</strong> & <strong>{{ $invitation->bride_mother }}</strong>
                </p>
            </div>
            <div class="couple-and">&</div>
            <div class="couple-card">
                <div class="couple-photo-wrap">
                    @if($invitation->groom_photo_url)
                    <img src="{{ $invitation->groom_photo_url }}" alt="{{ $invitation->groom_name }}">
                    @else
                    <div class="couple-photo-placeholder"><i class="fas fa-heart"></i></div>
                    @endif
                </div>
                <h3 class="couple-name">{{ $invitation->groom_name }}</h3>
                <p class="couple-parents">
                    Putra dari<br>
                    <strong>{{ $invitation->groom_father }}</strong> & <strong>{{ $invitation->groom_mother }}</strong>
                </p>
            </div>
        </div>
    </section>

    <!-- Events -->
    <section id="events">
        <div class="section-header">
            <p class="section-label">Acara</p>
            <h2 class="section-title">Rangkaian Acara</h2>
            <p class="section-subtitle">Dengan penuh kebahagiaan, kami mengundang kehadiran Anda</p>
        </div>
        <div class="events-grid">
            @if($invitation->akad_date || $invitation->akad_time)
            <div class="event-card">
                <div class="event-icon">🕌</div>
                <h3 class="event-type">Akad Nikah</h3>
                @if($invitation->akad_date)
                <p class="event-detail"><strong>{{ $invitation->akad_date }}</strong></p>
                @endif
                @if($invitation->akad_time)
                <p class="event-detail">Pukul {{ $invitation->akad_time }}</p>
                @endif
                <p class="event-detail">{{ $invitation->venue_name }}</p>
                <p class="event-detail">{{ $invitation->venue_address }}</p>
                @if($invitation->venue_map_link)
                <a href="{{ $invitation->venue_map_link }}" target="_blank" class="btn-maps">
                    <i class="fas fa-map-marker-alt"></i> Lihat Lokasi
                </a>
                @endif
            </div>
            @endif
            <div class="event-card">
                <div class="event-icon">💐</div>
                <h3 class="event-type">Resepsi</h3>
                <p class="event-detail"><strong>{{ $invitation->wedding_date_formatted }}</strong></p>
                <p class="event-detail">Pukul {{ $invitation->wedding_time }}</p>
                <p class="event-detail">{{ $invitation->reception_venue ?? $invitation->venue_name }}</p>
                <p class="event-detail">{{ $invitation->reception_address ?? $invitation->venue_address }}</p>
                @if($invitation->venue_map_link)
                <a href="{{ $invitation->venue_map_link }}" target="_blank" class="btn-maps">
                    <i class="fas fa-map-marker-alt"></i> Lihat Lokasi
                </a>
                @endif
            </div>
        </div>
    </section>

    <!-- Story -->
    @if($invitation->love_story || $invitation->love_story_milestones)
    <section id="story">
        <div class="section-header">
            <p class="section-label">Kisah Cinta</p>
            <h2 class="section-title">Cerita Kita</h2>
            <p class="section-subtitle">Setiap momen adalah kenangan indah yang abadi</p>
        </div>
        @if($invitation->love_story_milestones && count($invitation->love_story_milestones) > 0)
        <div class="story-zigzag">
            @foreach($invitation->love_story_milestones as $index => $milestone)
            <div class="story-item {{ $index % 2 !== 0 ? 'reverse' : '' }}">
                <div class="story-photo">
                    @if(!empty($milestone['photo']))
                    <img src="{{ str_starts_with($milestone['photo'], 'http') ? $milestone['photo'] : asset('storage/' . $milestone['photo']) }}" alt="{{ $milestone['title'] ?? '' }}">
                    @else
                    <div class="story-photo-placeholder"><i class="fas fa-heart"></i></div>
                    @endif
                </div>
                <div class="story-text">
                    @if(!empty($milestone['date']))
                    <p class="story-milestone-date">{{ $milestone['date'] }}</p>
                    @endif
                    <h3 class="story-milestone-title">{{ $milestone['title'] ?? 'Momen Spesial' }}</h3>
                    <p class="story-milestone-desc">{{ $milestone['description'] ?? '' }}</p>
                </div>
            </div>
            @endforeach
        </div>
        @elseif($invitation->love_story)
        <div class="story-text-only">
            {!! nl2br(e($invitation->love_story)) !!}
        </div>
        @endif
    </section>
    @endif

    <!-- Gallery -->
    <section id="gallery">
        <div class="section-header">
            <p class="section-label">Galeri</p>
            <h2 class="section-title">Momen Indah</h2>
            <p class="section-subtitle">Kenangan yang kami abadikan bersama</p>
        </div>
        @if($invitation->gallery_photo_urls && count($invitation->gallery_photo_urls) > 0)
        <div class="gallery-grid">
            @foreach($invitation->gallery_photo_urls as $photo)
            <div class="gallery-item">
                <img src="{{ $photo }}" alt="Gallery Photo">
            </div>
            @endforeach
        </div>
        @else
        <div class="gallery-empty"><i class="fas fa-images fa-3x" style="margin-bottom:15px;color:var(--dusty-rose)"></i><br>Galeri akan hadir segera</div>
        @endif
    </section>

    <!-- Amplop Digital -->
    @if($invitation->bank_name)
    <section id="amplop" style="background: linear-gradient(135deg, var(--text-dark), #2d1f25); padding:80px 20px;">
        <div class="section-header" style="margin-bottom:40px;">
            <p class="section-label" style="color:var(--sage)">Amplop Digital</p>
            <h2 class="section-title" style="color:var(--dusty-rose)">Kirim Hadiah</h2>
            <p class="section-subtitle" style="color:rgba(255,255,255,0.6)">Doa dan kehadiran Anda adalah hadiah terbaik bagi kami</p>
        </div>
        <div class="amplop-card">
            <i class="fas fa-wallet" style="font-size:2rem;color:var(--dusty-rose);margin-bottom:15px;display:block"></i>
            <p class="amplop-bank">{{ $invitation->bank_name }}</p>
            <p class="amplop-account" id="acc-number">{{ $invitation->bank_account_number }}</p>
            <p class="amplop-name">a.n. {{ $invitation->bank_account_name }}</p>
            <button class="btn-copy" onclick="copyAccount()">
                <i class="fas fa-copy"></i> Salin Nomor Rekening
            </button>
            <p id="copy-msg" style="color:var(--sage);margin-top:10px;font-size:0.85rem;display:none"><i class="fas fa-check"></i> Tersalin!</p>
        </div>
    </section>
    @endif

    <!-- RSVP -->
    <section id="rsvp">
        <div class="section-header">
            <p class="section-label">Konfirmasi</p>
            <h2 class="section-title">RSVP</h2>
            <p class="section-subtitle">Mohon konfirmasi kehadiran Anda</p>
        </div>
        @if(session('rsvp_success'))
        <div class="flash-success" style="max-width:550px;margin:0 auto 20px">
            <i class="fas fa-check-circle"></i> {{ session('rsvp_success') }}
        </div>
        @endif
        @if(session('wish_success'))
        <div class="flash-success" style="max-width:550px;margin:0 auto 20px">
            <i class="fas fa-check-circle"></i> {{ session('wish_success') }}
        </div>
        @endif
        <form class="rsvp-form" action="{{ route('invitation.rsvp', $invitation->invitation_code) }}" method="POST">
            @csrf
            @if($errors->any())
            <div class="flash-error">
                @foreach($errors->all() as $error)
                <p><i class="fas fa-exclamation-circle"></i> {{ $error }}</p>
                @endforeach
            </div>
            @endif
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $guestName ?? '') }}" placeholder="Nama Anda" required>
            </div>
            <div class="form-group">
                <label>Konfirmasi Kehadiran</label>
                <select name="attendance">
                    <option value="hadir">Insya Allah Hadir</option>
                    <option value="tidak_hadir">Tidak Dapat Hadir</option>
                    <option value="masih_ragu">Masih Ragu</option>
                </select>
            </div>
            <div class="form-group">
                <label>Jumlah Tamu</label>
                <input type="number" name="guest_count" value="1" min="1" max="10">
            </div>
            <div class="form-group">
                <label>Pesan & Ucapan</label>
                <textarea name="message" rows="4" placeholder="Tuliskan ucapan dan doa terbaik Anda..."></textarea>
            </div>
            <button type="submit" class="btn-submit">
                <i class="fas fa-paper-plane"></i> Kirim RSVP
            </button>
        </form>
    </section>

    <!-- Wishes Wall -->
    @if($invitation->wishes && $invitation->wishes->count() > 0)
    <section id="wishes">
        <div class="section-header">
            <p class="section-label">Ucapan</p>
            <h2 class="section-title">Doa & Ucapan</h2>
            <p class="section-subtitle">Doa indah dari orang-orang tersayang</p>
        </div>
        <div class="wishes-grid">
            @foreach($invitation->wishes->take(12) as $wish)
            <div class="wish-card">
                <i class="fas fa-quote-left wish-icon"></i>
                <p class="wish-quote">{{ $wish->message }}</p>
                <p class="wish-name">{{ $wish->name }}</p>
                @if($wish->attendance)
                <p class="wish-attendance">
                    @if($wish->attendance === 'hadir') ✅ Hadir
                    @elseif($wish->attendance === 'tidak_hadir') ❌ Tidak Hadir
                    @else 🤔 Masih Ragu
                    @endif
                </p>
                @endif
            </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Music Player -->
    @if(isset($invitation->custom_music) && $invitation->custom_music)
    <div class="music-player">
        <audio id="bg-music" loop>
            <source src="{{ asset('storage/' . $invitation->custom_music) }}" type="audio/mpeg">
        </audio>
        <button class="music-btn" id="music-btn" onclick="toggleMusic()" title="Musik">
            <i class="fas fa-music" id="music-icon"></i>
        </button>
    </div>
    @endif

    <!-- Footer -->
    <footer>
        <!-- Floral SVG -->
        <svg width="80" height="40" viewBox="0 0 80 40" style="margin-bottom:15px;opacity:0.5">
            <circle cx="10" cy="20" r="5" fill="#e8b4b8"/>
            <circle cx="25" cy="12" r="4" fill="#f7d1d4"/>
            <circle cx="25" cy="28" r="4" fill="#c8e0d4"/>
            <circle cx="40" cy="20" r="7" fill="#fdf5f0" opacity="0.4"/>
            <circle cx="55" cy="20" r="5" fill="#e8b4b8"/>
            <circle cx="70" cy="12" r="4" fill="#f7d1d4"/>
            <circle cx="70" cy="28" r="4" fill="#c8e0d4"/>
        </svg>
        <p class="footer-names">{{ $invitation->bride_name }} & {{ $invitation->groom_name }}</p>
        <p>{{ $invitation->wedding_date_formatted }}</p>
        <p style="margin-top:20px;font-size:0.8rem;opacity:0.5">Dibuat dengan ❤️ dari kami untuk Anda</p>
    </footer>

    <script>
        // Countdown Timer
        (function() {
            const weddingDate = new Date("{{ $invitation->wedding_date_formatted }} {{ $invitation->wedding_time ?? '00:00' }}");
            function updateCountdown() {
                const now = new Date();
                const diff = weddingDate - now;
                if (diff <= 0) {
                    document.getElementById('countdown').innerHTML = '<p style="text-align:center;font-family:Dancing Script,cursive;font-size:2rem;color:var(--rose-dark)">Hari yang Membahagiakan Telah Tiba! 💕</p>';
                    return;
                }
                const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((diff % (1000 * 60)) / 1000);
                const el = function(id) { return document.getElementById(id); };
                if (el('cd-days')) el('cd-days').textContent = String(days).padStart(2, '0');
                if (el('cd-hours')) el('cd-hours').textContent = String(hours).padStart(2, '0');
                if (el('cd-minutes')) el('cd-minutes').textContent = String(minutes).padStart(2, '0');
                if (el('cd-seconds')) el('cd-seconds').textContent = String(seconds).padStart(2, '0');
            }
            updateCountdown();
            setInterval(updateCountdown, 1000);
        })();

        // Music Player
        function toggleMusic() {
            const audio = document.getElementById('bg-music');
            const btn = document.getElementById('music-btn');
            const icon = document.getElementById('music-icon');
            if (!audio) return;
            if (audio.paused) {
                audio.play();
                btn.classList.add('playing');
                icon.className = 'fas fa-pause';
            } else {
                audio.pause();
                btn.classList.remove('playing');
                icon.className = 'fas fa-music';
            }
        }
        // Auto-play attempt
        window.addEventListener('click', function autoPlay() {
            const audio = document.getElementById('bg-music');
            if (audio && audio.paused) {
                audio.play().then(() => {
                    const btn = document.getElementById('music-btn');
                    const icon = document.getElementById('music-icon');
                    if(btn) btn.classList.add('playing');
                    if(icon) icon.className = 'fas fa-pause';
                }).catch(() => {});
            }
            window.removeEventListener('click', autoPlay);
        }, { once: true });

        // Copy Account
        function copyAccount() {
            const accNum = document.getElementById('acc-number');
            if (!accNum) return;
            navigator.clipboard.writeText(accNum.textContent.trim()).then(() => {
                const msg = document.getElementById('copy-msg');
                if (msg) { msg.style.display = 'block'; setTimeout(() => msg.style.display = 'none', 3000); }
            }).catch(() => {
                const range = document.createRange();
                range.selectNode(accNum);
                window.getSelection().removeAllRanges();
                window.getSelection().addRange(range);
                document.execCommand('copy');
                window.getSelection().removeAllRanges();
            });
        }

        // Smooth scroll
        document.querySelectorAll('nav a[href^="#"]').forEach(a => {
            a.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });
    </script>
    @include('invitation-templates.partials.quick-nav')
</body>
</html>
