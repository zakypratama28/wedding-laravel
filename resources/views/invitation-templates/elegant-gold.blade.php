<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Wedding Invitation - {{ $invitation->couple_title }}">
    <title>{{ $invitation->couple_title }} - Wedding Invitation</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Josefin+Sans:wght@300;400;500;600;700&family=Great+Vibes&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <style>
        :root {
            --gold: #c9a45c;
            --gold-light: #d4b577;
            --gold-dark: #a88a42;
            --dark: #1a1a1a;
            --dark-light: #2d2d2d;
            --white: #ffffff;
            --cream: #fdf8f0;
            --text-dark: #333333;
            --text-light: #666666;
            --font-display: 'Cormorant Garamond', serif;
            --font-body: 'Josefin Sans', sans-serif;
            --font-script: 'Great Vibes', cursive;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { font-family: var(--font-body); font-size: 16px; line-height: 1.8; color: var(--text-dark); background: var(--cream); overflow-x: hidden; }
        
        /* Guest Personal Banner */
        .guest-banner { background: #111; color: var(--gold); text-align: center; padding: 0.75rem 1rem; font-size: 0.9rem; letter-spacing: 1px; border-bottom: 1px solid var(--gold); position: relative; z-index: 1001; }
        .guest-banner strong { color: #fff; text-transform: capitalize; }

        /* Navigation */
        .navbar { position: fixed; top: 38px; left: 0; right: 0; z-index: 1000; padding: 1.25rem 0; transition: all 0.4s ease; }
        .navbar.scrolled { background: rgba(26, 26, 26, 0.95); backdrop-filter: blur(10px); padding: 0.75rem 0; top: 0; }
        .nav-container { max-width: 1200px; margin: 0 auto; padding: 0 2rem; display: flex; align-items: center; justify-content: space-between; }
        .nav-logo { font-family: var(--font-script); font-size: 2rem; color: var(--white); text-decoration: none; }
        .nav-menu { display: flex; list-style: none; gap: 2.5rem; }
        .nav-menu a { color: var(--white); text-decoration: none; font-size: 0.875rem; font-weight: 500; letter-spacing: 2px; text-transform: uppercase; transition: color 0.3s ease; }
        .nav-menu a:hover { color: var(--gold); }
        .mobile-toggle { display: none; background: none; border: none; color: var(--white); font-size: 1.5rem; cursor: pointer; }
        
        /* Hero Section */
        .hero { height: 100vh; min-height: 700px; background: linear-gradient(rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.55)), url('{{ $invitation->cover_photo_url }}') center/cover fixed; display: flex; align-items: center; justify-content: center; text-align: center; color: var(--white); position: relative; padding: 0 1rem; }
        .hero-subtitle { font-family: var(--font-body); font-size: 1rem; letter-spacing: 8px; text-transform: uppercase; color: var(--gold); margin-bottom: 1rem; }
        .hero-title { font-family: var(--font-display); font-size: 5rem; font-weight: 400; margin-bottom: 1rem; line-height: 1.1; }
        .hero-ampersand { font-family: var(--font-script); font-size: 4rem; color: var(--gold); display: block; margin: 0.5rem 0; }
        .hero-date { font-size: 1.125rem; letter-spacing: 4px; margin-bottom: 2rem; }
        .hero-btn { display: inline-block; padding: 1rem 3rem; border: 2px solid var(--gold); color: var(--gold); text-decoration: none; font-size: 0.875rem; letter-spacing: 3px; text-transform: uppercase; transition: all 0.3s ease; background: rgba(0,0,0,0.3); }
        .hero-btn:hover { background: var(--gold); color: var(--dark); }
        .scroll-down { position: absolute; bottom: 2rem; left: 50%; transform: translateX(-50%); color: var(--white); font-size: 1.5rem; animation: bounce 2s infinite; text-decoration: none; }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateX(-50%) translateY(0); }
            40% { transform: translateX(-50%) translateY(-10px); }
            60% { transform: translateX(-50%) translateY(-5px); }
        }
        
        /* Section Styles */
        .section { padding: 6rem 2rem; }
        .section-dark { background: var(--dark); color: var(--white); }
        .section-light { background: var(--cream); }
        .container { max-width: 1100px; margin: 0 auto; }
        .section-header { text-align: center; margin-bottom: 4rem; }
        .section-subtitle { font-family: var(--font-script); font-size: 2.5rem; color: var(--gold); margin-bottom: 0.5rem; }
        .section-title { font-family: var(--font-display); font-size: 2.75rem; font-weight: 400; margin-bottom: 1rem; }
        .section-desc { max-width: 600px; margin: 0 auto; color: var(--text-light); }
        .section-dark .section-desc { color: rgba(255, 255, 255, 0.7); }
        
        /* Couple Section */
        .couple-section { background: linear-gradient(rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0.75)), url('{{ $invitation->cover_photo_url }}') center/cover fixed; padding: 8rem 2rem; text-align: center; color: var(--white); }
        .couple-date { font-size: 1.5rem; letter-spacing: 4px; color: var(--gold); margin-bottom: 1rem; }
        .couple-tagline { font-family: var(--font-display); font-size: 2.5rem; margin-bottom: 3rem; }
        .couple-profiles { display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; max-width: 900px; margin: 0 auto; }
        .couple-profile { text-align: center; background: rgba(26,26,26,0.6); padding: 2.5rem 1.5rem; border-radius: 12px; border: 1px solid rgba(201,164,92,0.3); backdrop-filter: blur(5px); }
        .couple-img { width: 180px; height: 180px; border-radius: 50%; object-fit: cover; border: 5px solid var(--gold); margin-bottom: 1.5rem; box-shadow: 0 8px 25px rgba(0,0,0,0.3); }
        .couple-name { font-family: var(--font-display); font-size: 2rem; margin-bottom: 0.5rem; color: var(--gold); }
        .couple-bio { color: rgba(255, 255, 255, 0.85); font-size: 0.95rem; line-height: 1.6; }
        
        /* Countdown */
        .countdown { display: flex; justify-content: center; gap: 2rem; margin: 3rem 0; flex-wrap: wrap; }
        .countdown-item { text-align: center; background: rgba(26,26,26,0.8); padding: 1rem 1.5rem; border-radius: 8px; border: 1px solid var(--gold); min-width: 90px; }
        .countdown-number { font-family: var(--font-display); font-size: 3.5rem; color: var(--gold); display: block; line-height: 1; }
        .countdown-label { font-size: 0.75rem; letter-spacing: 3px; text-transform: uppercase; color: rgba(255, 255, 255, 0.7); }
        
        /* Events Section */
        .events-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; }
        .event-card { background: var(--white); padding: 3rem; text-align: center; border-radius: 8px; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08); transition: transform 0.3s ease, box-shadow 0.3s ease; border-top: 4px solid var(--gold); }
        .event-card:hover { transform: translateY(-10px); box-shadow: 0 20px 50px rgba(0, 0, 0, 0.12); }
        .event-icon { width: 80px; height: 80px; background: var(--gold); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 2rem; color: var(--white); }
        .event-title { font-family: var(--font-display); font-size: 1.75rem; margin-bottom: 0.5rem; }
        .event-date { color: var(--gold-dark); font-weight: 600; margin-bottom: 1rem; }
        .event-location { color: var(--text-light); }
        
        /* Story Timeline */
        .timeline { position: relative; padding: 2rem 0; max-width: 900px; margin: 0 auto; }
        .timeline::before { content: ''; position: absolute; left: 50%; transform: translateX(-50%); width: 2px; height: 100%; background: var(--gold); }
        .timeline-item { display: flex; margin-bottom: 4rem; position: relative; }
        .timeline-item:nth-child(odd) { flex-direction: row-reverse; }
        .timeline-content { width: 45%; padding: 2rem; background: var(--dark-light); border-radius: 8px; position: relative; border-left: 3px solid var(--gold); text-align: left; }
        .timeline-item:nth-child(odd) .timeline-content { text-align: right; border-left: none; border-right: 3px solid var(--gold); }
        .timeline-dot { position: absolute; width: 20px; height: 20px; background: var(--gold); border-radius: 50%; top: 2rem; }
        .timeline-item:nth-child(odd) .timeline-dot { left: -62px; }
        .timeline-item:nth-child(even) .timeline-dot { right: -62px; }
        .timeline-date { color: var(--gold); font-size: 0.875rem; letter-spacing: 2px; margin-bottom: 0.5rem; }
        .timeline-title { font-family: var(--font-display); font-size: 1.5rem; margin-bottom: 1rem; color: #fff; }
        .timeline-desc { color: rgba(255, 255, 255, 0.8); font-size: 0.95rem; }
        
        /* Gallery Grid */
        .gallery-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
        .gallery-item { position: relative; overflow: hidden; border-radius: 8px; aspect-ratio: 1; box-shadow: 0 8px 25px rgba(0,0,0,0.1); border: 2px solid #fff; }
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
        .gallery-item:hover img { transform: scale(1.1); }
        .gallery-overlay { position: absolute; inset: 0; background: rgba(201, 164, 92, 0.8); display: flex; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.3s ease; }
        .gallery-item:hover .gallery-overlay { opacity: 1; }
        .gallery-overlay i { font-size: 2.5rem; color: var(--white); }
        
        /* RSVP Section */
        .rsvp-section { background: linear-gradient(rgba(0, 0, 0, 0.85), rgba(0, 0, 0, 0.85)), url('{{ $invitation->cover_photo_url }}') center/cover fixed; padding: 8rem 2rem; text-align: center; }
        .rsvp-form { max-width: 550px; margin: 0 auto; text-align: left; }
        .form-group { margin-bottom: 1.5rem; }
        .form-control { width: 100%; padding: 1rem 1.5rem; background: rgba(255,255,255,0.08); border: 1px solid rgba(255, 255, 255, 0.3); color: var(--white); font-family: var(--font-body); font-size: 1rem; border-radius: 6px; transition: border-color 0.3s ease; }
        .form-control::placeholder { color: rgba(255, 255, 255, 0.5); }
        .form-control:focus { outline: none; border-color: var(--gold); }
        .form-control option { background: #222; color: #fff; }
        .btn-gold { display: inline-block; width: 100%; padding: 1rem 3rem; background: var(--gold); color: var(--dark); border: none; font-family: var(--font-body); font-size: 0.9rem; font-weight: 700; letter-spacing: 3px; text-transform: uppercase; cursor: pointer; transition: all 0.3s ease; border-radius: 6px; }
        .btn-gold:hover { background: var(--gold-dark); color: #fff; }
        
        /* Wishes List */
        .wishes-list { max-width: 700px; margin: 3rem auto 0; text-align: left; }
        .wish-card { background: rgba(255,255,255,0.95); padding: 1.25rem 1.5rem; border-radius: 8px; margin-bottom: 1rem; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-left: 4px solid var(--gold); }
        .wish-author { font-weight: 700; color: var(--dark); font-size: 1rem; }
        .wish-text { color: #444; margin-top: 0.25rem; font-size: 0.95rem; }

        /* Floating Audio Player */
        .music-player { position: fixed; bottom: 25px; right: 25px; z-index: 9999; }
        .music-btn { width: 50px; height: 50px; border-radius: 50%; background: var(--gold); color: var(--dark); border: 2px solid #fff; font-size: 1.25rem; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 5px 20px rgba(0,0,0,0.3); transition: all 0.3s ease; }
        .music-btn.playing { animation: spin 4s linear infinite; }
        @keyframes spin { 100% { transform: rotate(360deg); } }

        /* Footer */
        .footer { background: var(--dark); padding: 4rem 2rem; text-align: center; color: var(--white); border-top: 1px solid rgba(201,164,92,0.3); }
        .footer-logo { font-family: var(--font-script); font-size: 3rem; color: var(--gold); margin-bottom: 1.5rem; }
        .footer-text { color: rgba(255, 255, 255, 0.6); font-size: 0.875rem; }
        
        /* Zigzag Story */
        .story-section { background: var(--dark); padding: 6rem 2rem; }
        .story-item { display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center; margin-bottom: 5rem; }
        .story-item:last-child { margin-bottom: 0; }
        .story-item.reverse { direction: rtl; }
        .story-item.reverse > * { direction: ltr; }
        .story-photo { position: relative; border-radius: 12px; overflow: hidden; aspect-ratio: 4/3; }
        .story-photo img { width: 100%; height: 100%; object-fit: cover; }
        .story-photo::before { content: ''; position: absolute; inset: -8px; border: 2px solid var(--gold); border-radius: 16px; z-index: -1; opacity: 0.5; }
        .story-no-photo { background: rgba(201,164,92,0.1); border: 2px dashed rgba(201,164,92,0.4); border-radius: 12px; aspect-ratio: 4/3; display: flex; align-items: center; justify-content: center; }
        .story-year { font-size: 0.8rem; letter-spacing: 3px; color: var(--gold); text-transform: uppercase; margin-bottom: 0.5rem; }
        .story-title { font-family: var(--font-display); font-size: 2rem; color: #fff; margin-bottom: 1rem; }
        .story-desc { color: rgba(255,255,255,0.75); line-height: 1.8; }
        .story-icon { width: 50px; height: 50px; background: var(--gold); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem; }
        .story-icon i { color: var(--dark); font-size: 1.25rem; }

        /* Amplop Digital */
        .amplop-section { background: var(--dark-light); padding: 6rem 2rem; border-top: 1px solid rgba(201,164,92,0.2); border-bottom: 1px solid rgba(201,164,92,0.2); }
        .amplop-card { max-width: 520px; margin: 0 auto; background: rgba(201,164,92,0.07); border: 1px solid rgba(201,164,92,0.35); border-radius: 16px; padding: 2.5rem 2rem; text-align: center; }
        .amplop-icon { width: 70px; height: 70px; background: linear-gradient(135deg, var(--gold), var(--gold-dark)); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; box-shadow: 0 8px 25px rgba(201,164,92,0.3); }
        .amplop-icon i { font-size: 1.75rem; color: var(--dark); }
        .amplop-bank { font-size: 1.5rem; font-family: var(--font-display); color: var(--gold); margin-bottom: 0.4rem; }
        .amplop-rekening { font-size: 2rem; font-weight: 700; color: #fff; letter-spacing: 2px; margin-bottom: 0.4rem; font-family: var(--font-body); }
        .amplop-atas-nama { font-size: 0.95rem; color: rgba(255,255,255,0.65); letter-spacing: 1px; margin-bottom: 1.75rem; }
        .btn-copy { display: inline-flex; align-items: center; gap: 0.6rem; padding: 0.85rem 2.2rem; background: var(--gold); color: var(--dark); font-family: var(--font-body); font-size: 0.9rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; border: none; border-radius: 8px; cursor: pointer; transition: all 0.3s ease; }
        .btn-copy:hover { background: var(--gold-dark); color: #fff; }
        .amplop-note { margin-top: 1.25rem; font-size: 0.82rem; color: rgba(255,255,255,0.45); letter-spacing: 0.5px; }

        /* Responsive */
        @media (max-width: 992px) {
            .nav-menu { display: none; }
            .mobile-toggle { display: block; }
            .hero-title { font-size: 3.5rem; }
            .couple-profiles { grid-template-columns: 1fr; gap: 2.5rem; }
            .events-grid { grid-template-columns: 1fr; }
            .timeline::before { left: 0; }
            .timeline-item, .timeline-item:nth-child(odd) { flex-direction: row; }
            .timeline-content { width: 100%; margin-left: 2rem; text-align: left !important; border-left: 3px solid var(--gold) !important; border-right: none !important; }
            .timeline-dot, .timeline-item:nth-child(odd) .timeline-dot, .timeline-item:nth-child(even) .timeline-dot { left: -11px; right: auto; }
            .gallery-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 576px) {
            .hero-title { font-size: 2.75rem; }
            .hero-ampersand { font-size: 2.5rem; }
            .countdown { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.5rem; max-width: 360px; margin: 0 auto; }
            .countdown-item { min-width: 0; padding: 0.75rem 0.25rem; }
            .countdown-number { font-size: 1.6rem; }
            .countdown-label { font-size: 0.65rem; }
            .section { padding: 4rem 1.25rem; }
            .gallery-grid { grid-template-columns: 1fr; }
            .story-item, .story-item.reverse { grid-template-columns: 1fr; direction: ltr; gap: 2rem; }
            .story-photo, .story-no-photo { aspect-ratio: 16/9; }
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
        Kpd Yth. Bapak/Ibu/Saudara/i: <strong>{{ $guestName }}</strong>
    </div>

    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <a href="#home" class="nav-logo">{{ substr($invitation->bride_name, 0, 1) }} & {{ substr($invitation->groom_name, 0, 1) }}</a>
            <ul class="nav-menu">
                <li><a href="#home">Home</a></li>
                <li><a href="#couple">Mempelai</a></li>
                <li><a href="#events">Acara</a></li>
                <li><a href="#story">Cerita</a></li>
                <li><a href="#gallery">Galeri</a></li>
                @if($invitation->bank_name)<li><a href="#amplop">Amplop</a></li>@endif
                <li><a href="#rsvp">RSVP</a></li>
            </ul>
            <button class="mobile-toggle" onclick="toggleMenu()">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content">
            <p class="hero-subtitle animate__animated animate__fadeInDown">We Are Getting Married</p>
            <h1 class="hero-title animate__animated animate__fadeIn animate__delay-1s">
                {{ $invitation->bride_name }}
                <span class="hero-ampersand">&</span>
                {{ $invitation->groom_name }}
            </h1>
            <p class="hero-date animate__animated animate__fadeIn animate__delay-2s">
                {{ $invitation->wedding_date_formatted ?? 'Tanggal Bahagia' }} â€¢ {{ $invitation->venue_name ?? 'Lokasi Acara' }}
            </p>
            <a href="#rsvp" class="hero-btn animate__animated animate__fadeInUp animate__delay-3s"><i class="fas fa-envelope-open-text"></i> Save The Date</a>
        </div>
        <a href="#couple" class="scroll-down">
            <i class="fas fa-chevron-down"></i>
        </a>
    </section>

    <!-- Couple Section -->
    <section class="couple-section" id="couple">
        <div class="container">
            <p class="couple-date">{{ $invitation->wedding_date_formatted ?? 'Hari Bahagia Kami' }}</p>
            <h2 class="couple-tagline">We Invite You to Celebrate Our Wedding</h2>
            
            <!-- Countdown Timer -->
            <div class="countdown" id="countdown">
                <div class="countdown-item">
                    <span class="countdown-number" id="days">00</span>
                    <span class="countdown-label">Hari</span>
                </div>
                <div class="countdown-item">
                    <span class="countdown-number" id="hours">00</span>
                    <span class="countdown-label">Jam</span>
                </div>
                <div class="countdown-item">
                    <span class="countdown-number" id="minutes">00</span>
                    <span class="countdown-label">Menit</span>
                </div>
                <div class="countdown-item">
                    <span class="countdown-number" id="seconds">00</span>
                    <span class="countdown-label">Detik</span>
                </div>
            </div>
            
            <div class="couple-profiles">
                <!-- Mempelai Wanita -->
                <div class="couple-profile">
                    <img src="{{ $invitation->bride_photo_url }}" alt="{{ $invitation->bride_name }}" class="couple-img">
                    <h3 class="couple-name">{{ $invitation->bride_name }}</h3>
                    <p class="couple-bio">
                        Putri tercinta dari:<br>
                        <strong>Bapak {{ $invitation->bride_father ?? '-' }}</strong> & <strong>Ibu {{ $invitation->bride_mother ?? '-' }}</strong>
                    </p>
                </div>

                <!-- Mempelai Pria -->
                <div class="couple-profile">
                    <img src="{{ $invitation->groom_photo_url }}" alt="{{ $invitation->groom_name }}" class="couple-img">
                    <h3 class="couple-name">{{ $invitation->groom_name }}</h3>
                    <p class="couple-bio">
                        Putra tercinta dari:<br>
                        <strong>Bapak {{ $invitation->groom_father ?? '-' }}</strong> & <strong>Ibu {{ $invitation->groom_mother ?? '-' }}</strong>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Events Section -->
    <section class="section section-light" id="events">
        <div class="container">
            <div class="section-header">
                <p class="section-subtitle">Save The Date</p>
                <h2 class="section-title">Waktu & Lokasi Acara</h2>
                <p class="section-desc">Kami mengundang Anda untuk hadir dan memberikan doa restu pada hari bahagia kami.</p>
            </div>
            
            <div class="events-grid">
                <!-- Akad Nikah -->
                <div class="event-card">
                    <div class="event-icon">
                        <i class="fas fa-ring"></i>
                    </div>
                    <h3 class="event-title">Akad Nikah</h3>
                    <p class="event-date">
                        {{ $invitation->akad_date?->format('d F Y') ?? $invitation->wedding_date_formatted ?? '-' }} â€¢ {{ $invitation->akad_time ?? '09:00' }} WIB
                    </p>
                    <p class="event-location">
                        <i class="fas fa-map-marker-alt" style="color:var(--gold)"></i>
                        <strong>{{ $invitation->venue_name ?? 'Tempat Akad' }}</strong><br>
                        {{ $invitation->venue_address ?? '-' }}
                    </p>
                </div>

                <!-- Resepsi -->
                <div class="event-card">
                    <div class="event-icon">
                        <i class="fas fa-glass-cheers"></i>
                    </div>
                    <h3 class="event-title">Resepsi Pernikahan</h3>
                    <p class="event-date">
                        {{ $invitation->wedding_date_formatted ?? '-' }} â€¢ {{ $invitation->wedding_time ?? '11:00' }} WIB
                    </p>
                    <p class="event-location">
                        <i class="fas fa-map-marker-alt" style="color:var(--gold)"></i>
                        <strong>{{ $invitation->reception_venue ?? $invitation->venue_name ?? 'Tempat Resepsi' }}</strong><br>
                        {{ $invitation->reception_address ?? $invitation->venue_address ?? '-' }}
                    </p>
                </div>
            </div>

            @if($invitation->venue_map_link)
                <div style="text-align:center; margin-top:3rem">
                    <a href="{{ $invitation->venue_map_link }}" target="_blank" class="hero-btn" style="background:var(--gold); color:var(--dark); text-decoration:none">
                        <i class="fas fa-map-marked-alt"></i> Buka Petunjuk Lokasi (Google Maps)
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="section section-light" id="gallery">
        <div class="container">
            <div class="section-header">
                <p class="section-subtitle">Our Moments</p>
                <h2 class="section-title">Galeri Foto Pernikahan</h2>
                <p class="section-desc">Momen-momen indah yang telah kami lalui bersama.</p>
            </div>
            
            <div class="gallery-grid">
                @foreach($invitation->gallery_photo_urls as $idx => $photoUrl)
                    <div class="gallery-item">
                        <img src="{{ $photoUrl }}" alt="Galeri Foto {{ $idx + 1 }}">
                        <div class="gallery-overlay">
                            <i class="fas fa-heart"></i>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Story Section -->
    @if($invitation->love_story_milestones && count($invitation->love_story_milestones) > 0)
    <section class="story-section" id="story">
        <div class="container">
            <div class="section-header">
                <p class="section-subtitle">Our Love Story</p>
                <h2 class="section-title" style="color:#fff">Kisah Cinta Kami</h2>
                <p class="section-desc">Perjalanan cinta kami dari awal bertemu hingga memutuskan menikah.</p>
            </div>
            @foreach($invitation->love_story_milestones as $index => $milestone)
            @php $isReverse = $index % 2 !== 0; @endphp
            <div class="story-item {{ $isReverse ? 'reverse' : '' }}">
                <!-- Foto -->
                <div>
                    @if(!empty($milestone['photo']))
                        <div class="story-photo">
                            <img src="{{ str_starts_with($milestone['photo'], 'http') ? $milestone['photo'] : asset('storage/' . $milestone['photo']) }}" alt="{{ $milestone['title'] ?? 'Momen Cinta' }}">
                        </div>
                    @else
                        <div class="story-no-photo">
                            <i class="fas fa-heart" style="font-size:3rem;color:var(--gold);opacity:0.4"></i>
                        </div>
                    @endif
                </div>
                <!-- Konten -->
                <div class="story-content">
                    <div class="story-icon"><i class="fas fa-heart"></i></div>
                    @if(!empty($milestone['date']))<p class="story-year">{{ $milestone['date'] }}</p>@endif
                    <h3 class="story-title">{{ $milestone['title'] ?? 'Momen Spesial' }}</h3>
                    @if(!empty($milestone['description']))<p class="story-desc">{{ $milestone['description'] }}</p>@endif
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @elseif($invitation->love_story)
    <section class="story-section" id="story">
        <div class="container">
            <div class="section-header">
                <p class="section-subtitle">Our Love Story</p>
                <h2 class="section-title" style="color:#fff">Kisah Cinta Kami</h2>
            </div>
            <div style="max-width:700px;margin:0 auto;text-align:center;color:rgba(255,255,255,0.8);line-height:1.9;font-size:1.05rem">
                {!! nl2br(e($invitation->love_story)) !!}
            </div>
        </div>
    </section>
    @endif

    <!-- Amplop Digital Section -->
    @if($invitation->bank_name)
    <section class="amplop-section" id="amplop">
        <div class="container">
            <div class="section-header">
                <p class="section-subtitle" style="color:var(--gold)">Amplop Digital</p>
                <h2 class="section-title" style="color:#fff">Kirim Hadiah Pernikahan</h2>
                <p class="section-desc" style="color:rgba(255,255,255,0.65)">Doa restu Anda adalah hadiah terbesar kami. Namun jika berkenan mengirimkan amplop digital, kami menyediakan informasi rekening di bawah ini.</p>
            </div>
            <div class="amplop-card">
                <div class="amplop-icon">
                    <i class="fas fa-wallet"></i>
                </div>
                <p class="amplop-bank">{{ $invitation->bank_name }}</p>
                <p class="amplop-rekening">{{ $invitation->bank_account_number }}</p>
                <p class="amplop-atas-nama">a/n {{ $invitation->bank_account_name }}</p>
                <button class="btn-copy" onclick="copyRekening('{{ $invitation->bank_account_number }}', this)">
                    <i class="fas fa-copy"></i> Salin Nomor Rekening
                </button>
                <p class="amplop-note"><i class="fas fa-shield-alt"></i> Terimakasih atas kebaikan hati Anda 🙏</p>
            </div>
        </div>
    </section>
    @endif

    <!-- RSVP Section -->
    <section class="rsvp-section" id="rsvp">
        <div class="container">
            <div class="section-header">
                <p class="section-subtitle" style="color: var(--gold);">RSVP</p>
                <h2 class="section-title" style="color: var(--white);">Konfirmasi Kehadiran</h2>
                <p class="section-desc" style="color: rgba(255,255,255,0.8);">Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir.</p>
            </div>

            @if(session('rsvp_success'))
                <div style="background:rgba(16,185,129,0.25); border:1px solid #10b981; color:#fff; padding:1.25rem; border-radius:8px; margin:0 auto 2rem; max-width:550px; text-align:center">
                    <i class="fas fa-check-circle"></i> {{ session('rsvp_success') }}
                </div>
            @endif
            @if(session('wish_success'))
                <div style="background:rgba(201,164,92,0.25); border:1px solid var(--gold); color:#fff; padding:1.25rem; border-radius:8px; margin:0 auto 2rem; max-width:550px; text-align:center">
                    <i class="fas fa-heart"></i> {{ session('wish_success') }}
                </div>
            @endif
            
            <form method="POST" action="{{ route('invitation.rsvp', $invitation->invitation_code) }}" class="rsvp-form">
                @csrf
                <div class="form-group">
                    <input type="text" name="name" class="form-control" value="{{ old('name', $guestName !== 'Tamu Undangan' ? $guestName : '') }}" required placeholder="Nama Lengkap Anda">
                </div>
                <div class="form-group">
                    <input type="tel" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="Nomor WhatsApp / HP">
                </div>
                <div class="form-group">
                    <select name="rsvp_status" class="form-control" required>
                        <option value="attending">Ya, Saya Akan Hadir</option>
                        <option value="not_attending">Maaf, Tidak Bisa Hadir</option>
                        <option value="maybe">Masih Ragu / Mungkin</option>
                    </select>
                </div>
                <div class="form-group">
                    <input type="number" name="attending_count" class="form-control" value="1" min="1" max="10" placeholder="Jumlah Tamu Hadir">
                </div>
                <div class="form-group">
                    <textarea name="message" class="form-control" rows="4" placeholder="Tuliskan ucapan & doa restu untuk kedua mempelai..."></textarea>
                </div>
                <button type="submit" class="btn-gold"><i class="fas fa-paper-plane"></i> Kirim RSVP & Doa</button>
            </form>

            <!-- Wishes List -->
            @if($invitation->wishes->isNotEmpty())
            <div class="wishes-list">
                <h3 style="font-family:var(--font-display); font-size:2rem; color:var(--gold); margin-bottom:1.5rem; text-align:center">
                    <i class="fas fa-comments"></i> Ucapan Doa dari Sahabat & Kerabat
                </h3>
                @foreach($invitation->wishes as $wish)
                    <div class="wish-card">
                        <div class="wish-author"><i class="fas fa-user-circle" style="color:var(--gold)"></i> {{ $wish->guest_name }}</div>
                        <div class="wish-text">{{ $wish->message }}</div>
                    </div>
                @endforeach
            </div>
            @endif
        </div>
    </section>

    <!-- Floating Background Music Player -->
    <div class="music-player">
        <audio id="bgMusic" loop preload="auto">
            <source src="{{ $musicUrl }}" type="{{ $musicType }}">
        </audio>
        <button id="musicToggle" class="music-btn" onclick="toggleAudio()" title="Putar/Hentikan Musik">
            <i class="fas fa-music" id="musicIcon"></i>
        </button>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p class="footer-logo">{{ $invitation->bride_name }} & {{ $invitation->groom_name }}</p>
        <p class="footer-text">
            Thank you for being part of our special day!<br>
            Undangan Digital Pernikahan {{ $invitation->couple_title }}
        </p>
    </footer>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 100) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Countdown Timer
        function updateCountdown() {
            @if($invitation->wedding_date)
                const weddingTarget = new Date('{{ $invitation->wedding_date->format('Y-m-d') }}T{{ $invitation->wedding_time ?? '09:00' }}:00').getTime();
            @else
                const weddingTarget = new Date().getTime() + (30 * 24 * 60 * 60 * 1000);
            @endif

            const now = new Date().getTime();
            const distance = weddingTarget - now;

            if (distance > 0) {
                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                document.getElementById('days').textContent = days.toString().padStart(2, '0');
                document.getElementById('hours').textContent = hours.toString().padStart(2, '0');
                document.getElementById('minutes').textContent = minutes.toString().padStart(2, '0');
                document.getElementById('seconds').textContent = seconds.toString().padStart(2, '0');
            }
        }
        setInterval(updateCountdown, 1000);
        updateCountdown();

        // Music Player Toggle
        let audioPlayed = false;
        function toggleAudio() {
            const audio = document.getElementById('bgMusic');
            const btn = document.getElementById('musicToggle');
            const icon = document.getElementById('musicIcon');

            if (audio.paused) {
                audio.play().then(() => {
                    btn.classList.add('playing');
                    icon.className = 'fas fa-pause';
                }).catch(err => console.log('Autoplay prevented:', err));
            } else {
                audio.pause();
                btn.classList.remove('playing');
                icon.className = 'fas fa-music';
            }
        }

        // Auto play audio on first user click anywhere
        document.addEventListener('click', function autoPlayOnce() {
            if (!audioPlayed) {
                const audio = document.getElementById('bgMusic');
                audio.play().then(() => {
                    const btn = document.getElementById('musicToggle');
                    const icon = document.getElementById('musicIcon');
                    btn.classList.add('playing');
                    icon.className = 'fas fa-pause';
                }).catch(() => {});
                audioPlayed = true;
            }
        }, { once: true });

        // Mobile menu toggle
        function toggleMenu() {
            const menu = document.querySelector('.nav-menu');
            menu.style.display = (menu.style.display === 'flex') ? 'none' : 'flex';
        }

        // Copy Rekening to Clipboard
        function copyRekening(nomor, btn) {
            navigator.clipboard.writeText(nomor).then(() => {
                const original = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i> Tersalin!';
                btn.style.background = '#10b981';
                btn.style.color = '#fff';
                setTimeout(() => {
                    btn.innerHTML = original;
                    btn.style.background = '';
                    btn.style.color = '';
                }, 2000);
            }).catch(() => {
                // Fallback for older browsers
                const el = document.createElement('textarea');
                el.value = nomor;
                document.body.appendChild(el);
                el.select();
                document.execCommand('copy');
                document.body.removeChild(el);
                btn.innerHTML = '<i class="fas fa-check"></i> Tersalin!';
                setTimeout(() => { btn.innerHTML = '<i class="fas fa-copy"></i> Salin Nomor Rekening'; }, 2000);
            });
        }
    </script>
    @include('invitation-templates.partials.quick-nav')
</body>
</html>



