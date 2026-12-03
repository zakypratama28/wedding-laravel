<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $invitation->couple_title }} - Wedding Invitation</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Italiana&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --bg-pure: #FFFFFF;
            --bg-off: #F8F9FA;
            --bg-warm: #FAF9F6;
            --text-dark: #121212;
            --text-muted: #555555;
            --text-light: #888888;
            --line-color: #E5E5E5;
            --accent-charcoal: #222222;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-pure);
            color: var(--text-dark);
            line-height: 1.8;
            overflow-x: hidden;
        }

        /* Guest Banner */
        .guest-banner {
            background: #111;
            color: #fff;
            text-align: center;
            padding: 0.85rem 1rem;
            font-size: 0.85rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            position: sticky;
            top: 0;
            z-index: 1001;
        }
        .guest-banner strong { color: #fff; font-weight: 700; }

        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--line-color);
            padding: 1.25rem 0;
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
            font-family: 'Italiana', serif;
            font-size: 1.6rem;
            color: var(--text-dark);
            text-decoration: none;
            letter-spacing: 2px;
        }
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 2rem;
        }
        .nav-menu a {
            color: var(--text-dark);
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            transition: 0.3s;
        }
        .nav-menu a:hover { color: var(--text-light); }
        .nav-toggle { display: none; background: none; border: none; font-size: 1.3rem; cursor: pointer; }

        /* Hero */
        .hero {
            min-height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 6rem 1.5rem;
            background: linear-gradient(rgba(255, 255, 255, 0.88), rgba(255, 255, 255, 0.92)), url('{{ $invitation->cover_photo_url }}') center/cover fixed;
        }
        .hero-inner {
            max-width: 750px;
        }
        .hero-subtitle {
            font-size: 0.85rem;
            letter-spacing: 6px;
            text-transform: uppercase;
            color: var(--text-light);
            margin-bottom: 1.5rem;
        }
        .hero-names {
            font-family: 'Italiana', serif;
            font-size: 4.5rem;
            font-weight: 400;
            color: var(--text-dark);
            line-height: 1.1;
            margin-bottom: 1.5rem;
        }
        .hero-names span {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 2.5rem;
            display: block;
            margin: 0.5rem 0;
            color: var(--text-muted);
        }
        .hero-date {
            font-size: 1.1rem;
            letter-spacing: 3px;
            color: var(--text-muted);
            margin-bottom: 2rem;
            text-transform: uppercase;
        }

        /* Countdown */
        .countdown-flex {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            margin: 2.5rem 0;
            flex-wrap: wrap;
        }
        .countdown-box {
            padding: 1rem 1.5rem;
            border-bottom: 2px solid var(--text-dark);
            min-width: 80px;
            text-align: center;
        }
        .countdown-digit {
            font-family: 'Italiana', serif;
            font-size: 2.5rem;
            color: var(--text-dark);
            display: block;
            line-height: 1;
        }
        .countdown-label {
            font-size: 0.7rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--text-light);
            margin-top: 0.25rem;
        }

        /* Section Components */
        .section {
            padding: 7rem 1.5rem;
        }
        .section-warm { background: var(--bg-warm); }
        .section-container {
            max-width: 1050px;
            margin: 0 auto;
        }
        .section-head {
            text-align: center;
            margin-bottom: 4.5rem;
        }
        .section-tag {
            font-size: 0.75rem;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--text-light);
            margin-bottom: 0.75rem;
            display: block;
        }
        .section-title {
            font-family: 'Italiana', serif;
            font-size: 3rem;
            font-weight: 400;
            color: var(--text-dark);
        }
        .divider-line {
            width: 50px;
            height: 1px;
            background: var(--text-dark);
            margin: 1.5rem auto 0;
        }

        /* Couple */
        .couple-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
        }
        .person-card {
            text-align: center;
            padding: 2rem;
        }
        .person-photo {
            width: 220px;
            height: 280px;
            margin: 0 auto 2rem;
            border-radius: 120px 120px 0 0;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            border: 1px solid var(--line-color);
        }
        .person-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .person-name {
            font-family: 'Italiana', serif;
            font-size: 2.2rem;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }
        .person-desc {
            font-family: 'Playfair Display', serif;
            font-size: 1.05rem;
            color: var(--text-muted);
            line-height: 1.6;
        }

        /* Events */
        .events-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
        }
        .event-minimal-box {
            background: var(--bg-pure);
            border: 1px solid var(--line-color);
            padding: 3.5rem 2.5rem;
            text-align: center;
            box-shadow: 0 5px 25px rgba(0,0,0,0.03);
            transition: 0.3s;
        }
        .event-minimal-box:hover {
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
            transform: translateY(-3px);
        }
        .event-type-badge {
            font-size: 0.75rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--text-light);
            margin-bottom: 1rem;
            display: block;
        }
        .event-box-title {
            font-family: 'Italiana', serif;
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        .btn-minimal {
            display: inline-block;
            margin-top: 1.75rem;
            padding: 0.85rem 2rem;
            border: 1px solid var(--text-dark);
            color: var(--text-dark);
            text-decoration: none;
            font-size: 0.8rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-minimal:hover {
            background: var(--text-dark);
            color: #fff;
        }

        /* Story Zigzag */
        .story-container {
            max-width: 950px;
            margin: 0 auto;
        }
        .story-zigzag-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4.5rem;
            align-items: center;
            margin-bottom: 5rem;
        }
        .story-zigzag-row.reverse {
            direction: rtl;
        }
        .story-zigzag-row.reverse > * {
            direction: ltr;
        }
        .story-photo-frame {
            border-radius: 8px;
            overflow: hidden;
            aspect-ratio: 4/3;
            box-shadow: 0 8px 30px rgba(0,0,0,0.06);
            border: 1px solid var(--line-color);
        }
        .story-photo-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .story-date-badge {
            font-size: 0.75rem;
            letter-spacing: 3px;
            color: var(--text-light);
            text-transform: uppercase;
            margin-bottom: 0.5rem;
            display: block;
        }
        .story-milestone-title {
            font-family: 'Italiana', serif;
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        /* Gallery */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }
        .gallery-tile {
            aspect-ratio: 1;
            overflow: hidden;
            border-radius: 4px;
        }
        .gallery-tile img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }
        .gallery-tile:hover img {
            transform: scale(1.06);
        }

        /* Amplop */
        .amplop-minimal {
            max-width: 550px;
            margin: 0 auto;
            border: 1px solid var(--text-dark);
            padding: 3.5rem 2.5rem;
            text-align: center;
            background: #fff;
        }
        .amplop-number-big {
            font-family: 'Italiana', serif;
            font-size: 2.2rem;
            letter-spacing: 2px;
            margin: 1.25rem 0;
            color: var(--text-dark);
        }

        /* RSVP */
        .rsvp-form-minimal {
            max-width: 580px;
            margin: 0 auto;
        }
        .form-input-minimal {
            width: 100%;
            padding: 1rem 1.25rem;
            background: transparent;
            border: 1px solid var(--line-color);
            border-radius: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.95rem;
            margin-bottom: 1.25rem;
            transition: border-color 0.3s;
        }
        .form-input-minimal:focus {
            outline: none;
            border-color: var(--text-dark);
        }

        /* Wishes */
        .wishes-minimal {
            max-width: 650px;
            margin: 3.5rem auto 0;
        }
        .wish-item-minimal {
            border-bottom: 1px solid var(--line-color);
            padding: 1.25rem 0;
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
            background: #111;
            color: #fff;
            border: 1px solid #fff;
            font-size: 1.1rem;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
        }
        .music-btn.playing { animation: spin 4s linear infinite; }
        @keyframes spin { 100% { transform: rotate(360deg); } }

        /* Footer */
        .footer {
            border-top: 1px solid var(--line-color);
            padding: 5rem 1.5rem;
            text-align: center;
            background: var(--bg-warm);
        }
        .footer-logo {
            font-family: 'Italiana', serif;
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            .nav-menu { display: none; }
            .nav-toggle { display: block; }
            .hero-names { font-size: 3rem; }
            .couple-layout { grid-template-columns: 1fr; gap: 3rem; }
            .events-cards { grid-template-columns: 1fr; }
            .story-zigzag-row, .story-zigzag-row.reverse { grid-template-columns: 1fr; direction: ltr; gap: 2rem; }
            .gallery-grid { grid-template-columns: 1fr 1fr; }
            .section { padding: 4.5rem 1.25rem; }
            .countdown-flex { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.5rem; max-width: 360px; margin: 2rem auto; }
            .countdown-box { min-width: 0; padding: 0.75rem 0.25rem; }
            .countdown-digit { font-size: 1.6rem; }
            .countdown-label { font-size: 0.65rem; }
        }
    </style>
</head>
<body>
    @php
        $guestName = isset($guestName) ? $guestName : request('to', request('guest', 'Tamu Undangan'));
    @endphp

    <!-- Guest Personal Banner -->
    <div class="guest-banner">
        Dear Mr./Ms./Family: <strong>{{ $guestName }}</strong>
    </div>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="#home" class="nav-logo">{{ substr($invitation->bride_name, 0, 1) }} & {{ substr($invitation->groom_name, 0, 1) }}</a>
            <ul class="nav-menu">
                <li><a href="#home">Home</a></li>
                <li><a href="#couple">The Couple</a></li>
                <li><a href="#events">Events</a></li>
                <li><a href="#story">Story</a></li>
                <li><a href="#gallery">Gallery</a></li>
                @if($invitation->bank_name)<li><a href="#amplop">Gift</a></li>@endif
                <li><a href="#rsvp">RSVP</a></li>
            </ul>
            <button class="nav-toggle" onclick="toggleNav()"><i class="fas fa-bars"></i></button>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero" id="home">
        <div class="hero-inner">
            <p class="hero-subtitle">The Wedding Celebration of</p>
            <h1 class="hero-names">
                {{ $invitation->bride_name }}
                <span>and</span>
                {{ $invitation->groom_name }}
            </h1>
            <p class="hero-date">{{ $invitation->wedding_date_formatted ?? 'Save The Date' }}</p>

            <div class="countdown-flex" id="countdown">
                <div class="countdown-box"><span class="countdown-digit" id="days">00</span><span class="countdown-label">Days</span></div>
                <div class="countdown-box"><span class="countdown-digit" id="hours">00</span><span class="countdown-label">Hours</span></div>
                <div class="countdown-box"><span class="countdown-digit" id="minutes">00</span><span class="countdown-label">Mins</span></div>
                <div class="countdown-box"><span class="countdown-digit" id="seconds">00</span><span class="countdown-label">Secs</span></div>
            </div>

            <a href="#events" class="btn-minimal">View Details</a>
        </div>
    </section>

    <!-- Couple Section -->
    <section class="section" id="couple">
        <div class="section-container">
            <div class="section-head">
                <span class="section-tag">Together as One</span>
                <h2 class="section-title">The Bride &amp; Groom</h2>
                <div class="divider-line"></div>
            </div>

            <div class="couple-layout">
                <!-- Bride -->
                <div class="person-card">
                    <div class="person-photo">
                        <img src="{{ $invitation->bride_photo_url }}" alt="{{ $invitation->bride_name }}">
                    </div>
                    <h3 class="person-name">{{ $invitation->bride_name }}</h3>
                    <p class="person-desc">
                        Beloved daughter of<br>
                        <strong>Mr. {{ $invitation->bride_father ?? '-' }}</strong><br>
                        &amp; <strong>Mrs. {{ $invitation->bride_mother ?? '-' }}</strong>
                    </p>
                </div>

                <!-- Groom -->
                <div class="person-card">
                    <div class="person-photo">
                        <img src="{{ $invitation->groom_photo_url }}" alt="{{ $invitation->groom_name }}">
                    </div>
                    <h3 class="person-name">{{ $invitation->groom_name }}</h3>
                    <p class="person-desc">
                        Beloved son of<br>
                        <strong>Mr. {{ $invitation->groom_father ?? '-' }}</strong><br>
                        &amp; <strong>Mrs. {{ $invitation->groom_mother ?? '-' }}</strong>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Events Section -->
    <section class="section section-warm" id="events">
        <div class="section-container">
            <div class="section-head">
                <span class="section-tag">Save The Date</span>
                <h2 class="section-title">Wedding Schedule</h2>
                <div class="divider-line"></div>
            </div>

            <div class="events-cards">
                <!-- Akad -->
                <div class="event-minimal-box">
                    <span class="event-type-badge">Holy Matrimony / Akad</span>
                    <h3 class="event-box-title">The Ceremony</h3>
                    <p style="font-size:1.1rem;color:var(--text-dark);font-weight:600;margin-bottom:0.75rem">
                        {{ $invitation->akad_date?->format('d F Y') ?? $invitation->wedding_date_formatted ?? '-' }}
                        &bull; {{ $invitation->akad_time ?? '09:00' }} WIB
                    </p>
                    <p style="color:var(--text-muted);font-size:0.95rem;line-height:1.7">
                        <strong>{{ $invitation->venue_name ?? 'Venue' }}</strong><br>
                        {{ $invitation->venue_address ?? '-' }}
                    </p>
                </div>

                <!-- Resepsi -->
                <div class="event-minimal-box">
                    <span class="event-type-badge">Reception</span>
                    <h3 class="event-box-title">The Celebration</h3>
                    <p style="font-size:1.1rem;color:var(--text-dark);font-weight:600;margin-bottom:0.75rem">
                        {{ $invitation->wedding_date_formatted ?? '-' }}
                        &bull; {{ $invitation->wedding_time ?? '11:00' }} WIB
                    </p>
                    <p style="color:var(--text-muted);font-size:0.95rem;line-height:1.7">
                        <strong>{{ $invitation->reception_venue ?? $invitation->venue_name ?? 'Reception Venue' }}</strong><br>
                        {{ $invitation->reception_address ?? $invitation->venue_address ?? '-' }}
                    </p>
                </div>
            </div>

            @if($invitation->venue_map_link)
            <div style="text-align:center;margin-top:3rem">
                <a href="{{ $invitation->venue_map_link }}" target="_blank" class="btn-minimal">
                    <i class="fas fa-map-marker-alt"></i> Google Maps Direction
                </a>
            </div>
            @endif
        </div>
    </section>

    <!-- Gallery -->
    <section class="section section-warm" id="gallery">
        <div class="section-container">
            <div class="section-head">
                <span class="section-tag">Captured Moments</span>
                <h2 class="section-title">Photo Gallery</h2>
                <div class="divider-line"></div>
            </div>

            <div class="gallery-grid">
                @foreach($invitation->gallery_photo_urls as $img)
                <div class="gallery-tile">
                    <img src="{{ $img }}" alt="Gallery Image">
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Story Zigzag -->
    @if($invitation->love_story_milestones && count($invitation->love_story_milestones) > 0)
    <section class="section" id="story">
        <div class="section-container">
            <div class="section-head">
                <span class="section-tag">How It Began</span>
                <h2 class="section-title">Our Love Journey</h2>
                <div class="divider-line"></div>
            </div>

            <div class="story-container">
                @foreach($invitation->love_story_milestones as $idx => $m)
                @php $isRev = $idx % 2 !== 0; @endphp
                <div class="story-zigzag-row {{ $isRev ? 'reverse' : '' }}">
                    <div>
                        @if(!empty($m['photo']))
                        <div class="story-photo-frame">
                            <img src="{{ str_starts_with($m['photo'], 'http') ? $m['photo'] : asset('storage/'.$m['photo']) }}" alt="{{ $m['title'] ?? 'Story Photo' }}">
                        </div>
                        @else
                        <div class="story-photo-frame" style="display:flex;align-items:center;justify-content:center;background:#F0F0F0">
                            <i class="fas fa-heart" style="font-size:3rem;color:#ccc"></i>
                        </div>
                        @endif
                    </div>
                    <div>
                        @if(!empty($m['date']))<span class="story-date-badge">{{ $m['date'] }}</span>@endif
                        <h3 class="story-milestone-title">{{ $m['title'] ?? 'Milestone' }}</h3>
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
                <span class="section-tag">How It Began</span>
                <h2 class="section-title">Our Love Story</h2>
                <div class="divider-line"></div>
            </div>
            <div style="max-width:700px;margin:0 auto;text-align:center;color:var(--text-muted);font-size:1.05rem;line-height:2">
                {!! nl2br(e($invitation->love_story)) !!}
            </div>
        </div>
    </section>
    @endif

    <!-- Amplop Digital -->
    @if($invitation->bank_name)
    <section class="section" id="amplop">
        <div class="section-container">
            <div class="section-head">
                <span class="section-tag">Wedding Gift</span>
                <h2 class="section-title">Digital Envelope</h2>
                <div class="divider-line"></div>
                <p style="color:var(--text-muted);max-width:550px;margin:1.5rem auto 0;font-size:0.95rem">
                    Your presence and blessings are our greatest gifts. However, if you wish to honor us with a digital token of love, you may transfer through:
                </p>
            </div>

            <div class="amplop-minimal">
                <p style="font-size:0.9rem;letter-spacing:2px;text-transform:uppercase;color:var(--text-light)">Bank Transfer</p>
                <p style="font-family:'Italiana',serif;font-size:1.8rem;margin-top:0.5rem">{{ $invitation->bank_name }}</p>
                <div class="amplop-number-big">{{ $invitation->bank_account_number }}</div>
                <p style="color:var(--text-muted);margin-bottom:1.75rem">a/n <strong>{{ $invitation->bank_account_name }}</strong></p>
                <button type="button" class="btn-minimal" style="width:100%" onclick="copyBank('{{ $invitation->bank_account_number }}', this)">
                    <i class="fas fa-copy"></i> Copy Account Number
                </button>
            </div>
        </div>
    </section>
    @endif

    <!-- RSVP -->
    <section class="section section-warm" id="rsvp">
        <div class="section-container">
            <div class="section-head">
                <span class="section-tag">Attendance</span>
                <h2 class="section-title">RSVP &amp; Best Wishes</h2>
                <div class="divider-line"></div>
            </div>

            @if(session('rsvp_success'))
            <div style="background:#10b981;color:#fff;padding:1.25rem;max-width:580px;margin:0 auto 2rem;text-align:center">
                {{ session('rsvp_success') }}
            </div>
            @endif
            @if(session('wish_success'))
            <div style="background:#111;color:#fff;padding:1.25rem;max-width:580px;margin:0 auto 2rem;text-align:center">
                {{ session('wish_success') }}
            </div>
            @endif

            <div class="rsvp-form-minimal">
                <form method="POST" action="{{ route('invitation.rsvp', $invitation->invitation_code) }}">
                    @csrf
                    <input type="text" name="name" class="form-input-minimal" value="{{ old('name', $guestName !== 'Tamu Undangan' ? $guestName : '') }}" required placeholder="Your Full Name">
                    <input type="tel" name="phone" class="form-input-minimal" value="{{ old('phone') }}" placeholder="WhatsApp Number">
                    <select name="rsvp_status" class="form-input-minimal" required>
                        <option value="attending">Yes, I Will Attend</option>
                        <option value="not_attending">Sorry, Cannot Attend</option>
                        <option value="maybe">Undecided</option>
                    </select>
                    <input type="number" name="attending_count" class="form-input-minimal" value="1" min="1" max="10" placeholder="Number of Guests">
                    <textarea name="message" class="form-input-minimal" rows="4" placeholder="Send your warmest prayers and wishes..."></textarea>
                    <button type="submit" class="btn-minimal" style="width:100%"><i class="fas fa-paper-plane"></i> Submit RSVP</button>
                </form>
            </div>

            <!-- Wishes -->
            @if($invitation->wishes->isNotEmpty())
            <div class="wishes-minimal">
                <h3 style="font-family:'Italiana',serif;font-size:1.8rem;text-align:center;margin-bottom:1.5rem">
                    Wishes from Loved Ones
                </h3>
                @foreach($invitation->wishes as $w)
                <div class="wish-item-minimal">
                    <p style="font-weight:700;color:var(--text-dark)">{{ $w->guest_name }}</p>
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
        <button id="musicToggle" class="music-btn" onclick="toggleAudio()" title="Toggle Music">
            <i class="fas fa-music" id="musicIcon"></i>
        </button>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p class="footer-logo">{{ $invitation->couple_title }}</p>
        <p style="color:var(--text-muted);font-size:0.85rem;letter-spacing:2px;text-transform:uppercase">
            With Love &bull; Wedding of {{ $invitation->couple_title }}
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

        function copyBank(num, btn) {
            navigator.clipboard.writeText(num).then(() => {
                const orig = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i> Account Number Copied!';
                btn.style.background = '#111';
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
