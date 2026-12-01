{{-- Cinematic Story — original Blade adaptation inspired by Weddingly-Free (MIT, Copyright (c) 2024 Peter Shaan). --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Undangan pernikahan {{ $invitation->couple_title }}">
    <title>{{ $invitation->couple_title }} — Cinematic Story</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Great+Vibes&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @php
        $guestName = isset($guestName) ? $guestName : request('to', request('guest', 'Tamu Undangan'));
        $gallery = array_slice($invitation->gallery_photo_urls, 0, 6);
        $cover = $invitation->cover_photo_url;
        $storyBg = $gallery[0] ?? $cover;
        $countdownBg = $gallery[1] ?? $cover;
        $giftBg = $gallery[2] ?? $cover;
        $wishes = $invitation->wishes->take(10);
    @endphp

    <style>
        :root {
            --ink: #0a0a0b;
            --ink-2: #121214;
            --ivory: #f4efe8;
            --silver: #c7c2ba;
            --muted: #8d8881;
            --gold: #b9a27e;
            --line: rgba(244, 239, 232, .22);
            --display: 'Cormorant Garamond', serif;
            --signature: 'Great Vibes', cursive;
            --body: 'Jost', sans-serif;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: var(--body);
            color: var(--ivory);
            background: var(--ink);
            line-height: 1.6;
            overflow-x: hidden;
        }
        body.locked { overflow: hidden; }
        img { max-width: 100%; display: block; }
        a { color: inherit; }
        ::selection { background: var(--gold); color: var(--ink); }

        .label {
            font-size: .58rem;
            font-weight: 500;
            letter-spacing: .34em;
            text-transform: uppercase;
            color: var(--gold);
        }
        .signature { font-family: var(--signature); font-size: 2rem; color: var(--gold); line-height: 1; }
        .btn-line {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 22px;
            border: 1px solid rgba(244, 239, 232, .55);
            border-radius: 999px;
            background: transparent;
            color: var(--ivory);
            font-family: var(--body);
            font-size: .6rem;
            font-weight: 500;
            letter-spacing: .2em;
            text-transform: uppercase;
            text-decoration: none;
            cursor: pointer;
            transition: background .25s ease, color .25s ease, border-color .25s ease;
        }
        .btn-line:hover { background: var(--ivory); color: var(--ink); border-color: var(--ivory); }

        /* ── Cinematic intro ───────────────────────────── */
        .intro {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: grid;
            place-items: center;
            text-align: center;
            overflow: hidden;
            background: var(--ink);
            transition: opacity .9s ease, visibility .9s ease;
        }
        .intro.is-open { opacity: 0; visibility: hidden; pointer-events: none; }
        .intro-bg {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            opacity: .52;
            filter: grayscale(.18);
            animation: kenburns 24s ease-in-out infinite alternate;
        }
        .intro::after {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 50% 38%, transparent 0%, rgba(10, 10, 11, .28) 48%, rgba(10, 10, 11, .88) 100%),
                linear-gradient(180deg, rgba(10, 10, 11, .35), rgba(10, 10, 11, .82));
        }
        .intro-content { position: relative; z-index: 2; width: min(720px, calc(100% - 44px)); }
        .intro-kicker { font-size: .64rem; letter-spacing: .46em; text-transform: uppercase; color: var(--gold); margin-bottom: 18px; min-height: 1.4em; }
        .intro-names {
            font-family: var(--display);
            font-size: clamp(2.6rem, 8vw, 5.6rem);
            font-weight: 500;
            line-height: .98;
            letter-spacing: .02em;
            text-transform: uppercase;
            min-height: 1.2em;
        }
        .intro-names span { font-family: var(--signature); text-transform: none; color: var(--gold); font-size: .64em; }
        .intro-guest { margin: 26px 0 24px; font-size: .78rem; letter-spacing: .12em; color: var(--silver); }
        .intro-guest strong { color: var(--ivory); font-weight: 500; }
        .intro-foot {
            position: absolute;
            bottom: 22px;
            left: 0; right: 0;
            z-index: 2;
            font-size: .52rem;
            letter-spacing: .28em;
            text-transform: uppercase;
            color: rgba(244, 239, 232, .4);
        }
        .cursor::after { content: '|'; margin-left: 2px; animation: blink 1s step-end infinite; color: var(--gold); }

        /* ── Split stage ───────────────────────────────── */
        .stage { display: grid; grid-template-columns: minmax(0, 1.55fr) minmax(360px, .85fr); height: 100vh; overflow: hidden; }

        .visual { position: relative; height: 100vh; overflow: hidden; background: var(--ink); }
        .visual-bg {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            animation: kenburns 26s ease-in-out infinite alternate;
        }
        .visual-shade {
            position: absolute;
            inset: 0;
            background:
                linear-gradient(90deg, rgba(10, 10, 11, .08) 0%, rgba(10, 10, 11, .18) 45%, rgba(10, 10, 11, .8) 100%),
                linear-gradient(0deg, rgba(10, 10, 11, .9) 0%, transparent 58%);
        }
        .visual-content { position: absolute; left: clamp(26px, 4vw, 56px); bottom: clamp(34px, 6vh, 64px); z-index: 2; max-width: 620px; }
        .visual-content .label { margin-bottom: 12px; }
        .visual-names {
            font-family: var(--display);
            font-size: clamp(2.4rem, 4.4vw, 4.8rem);
            font-weight: 500;
            line-height: .96;
            letter-spacing: .015em;
            text-transform: uppercase;
        }
        .visual-names span { font-family: var(--signature); text-transform: none; color: var(--gold); font-size: .62em; margin: 0 6px; }
        .visual-meta { margin-top: 16px; font-size: .66rem; letter-spacing: .22em; text-transform: uppercase; color: var(--silver); }
        .visual-meta strong { color: var(--ivory); font-weight: 500; }
        .visual-scroll {
            position: absolute;
            right: clamp(18px, 2.4vw, 34px);
            bottom: clamp(26px, 5vh, 54px);
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 10px;
            writing-mode: vertical-rl;
            font-size: .52rem;
            letter-spacing: .3em;
            text-transform: uppercase;
            color: rgba(244, 239, 232, .5);
        }

        .panel {
            height: 100vh;
            overflow-y: auto;
            scroll-snap-type: y mandatory;
            scroll-behavior: smooth;
            background: var(--ink-2);
            scrollbar-width: none;
        }
        .panel::-webkit-scrollbar { display: none; }

        .slide {
            position: relative;
            min-height: 100vh;
            scroll-snap-align: start;
            display: flex;
            align-items: flex-end;
            padding: clamp(36px, 6vh, 62px) clamp(24px, 3.2vw, 40px);
            background-size: cover;
            background-position: center;
            overflow: hidden;
        }
        .slide::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(10, 10, 11, .25) 0%, rgba(10, 10, 11, .55) 46%, rgba(10, 10, 11, .92) 100%);
        }
        .slide--center { align-items: center; text-align: center; }
        .slide--center::after { background: radial-gradient(circle at 50% 45%, rgba(10, 10, 11, .35), rgba(10, 10, 11, .9)); }
        .slide--plain { background: var(--ink-2); }
        .slide--plain::after { display: none; }
        .slide-content { position: relative; z-index: 2; width: 100%; }
        .slide h1 {
            font-family: var(--display);
            font-size: clamp(2.1rem, 3.5vw, 3.2rem);
            font-weight: 500;
            line-height: 1.02;
            letter-spacing: .01em;
            text-transform: uppercase;
            margin: 10px 0 12px;
        }
        .slide h2 { font-family: var(--display); font-size: clamp(1.7rem, 2.7vw, 2.4rem); font-weight: 500; line-height: 1.1; }
        .slide p { font-size: .88rem; color: var(--silver); }
        .slide p strong { color: var(--ivory); font-weight: 500; }
        .slide .lead { max-width: 100%; }
        .slide .btn-line { margin-top: 22px; }
        .quote {
            font-family: var(--display);
            font-size: clamp(1.45rem, 2.4vw, 2rem);
            font-style: italic;
            line-height: 1.45;
            color: var(--ivory);
            margin: 18px 0;
        }
        .quote-sign { margin-top: 18px; }

        .divider { width: 52px; height: 1px; background: var(--gold); margin: 18px 0; }
        .slide--center .divider { margin: 18px auto; }

        .event { margin-top: 22px; padding-top: 18px; border-top: 1px solid var(--line); }
        .event:first-of-type { margin-top: 18px; }
        .event-name { font-family: var(--display); font-size: 1.35rem; color: var(--ivory); }
        .event-meta { margin-top: 4px; font-size: .7rem; letter-spacing: .12em; text-transform: uppercase; color: var(--gold); }
        .event-place { margin-top: 8px; font-size: .82rem; color: var(--silver); }
        .event-place strong { color: var(--ivory); font-weight: 500; }
        .event-link { display: inline-flex; align-items: center; gap: 7px; margin-top: 10px; font-size: .58rem; letter-spacing: .16em; text-transform: uppercase; color: var(--gold); text-decoration: none; border-bottom: 1px solid rgba(185, 162, 126, .4); padding-bottom: 2px; }
        .event-link:hover { color: var(--ivory); }

        .countdown { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-top: 24px; }
        .count { text-align: center; padding: 12px 4px; border: 1px solid var(--line); background: rgba(245, 242, 238, .04); }
        .count b { display: block; font-family: var(--display); font-size: clamp(1.7rem, 3vw, 2.4rem); font-weight: 500; line-height: 1; color: var(--ivory); }
        .count span { display: block; margin-top: 6px; font-size: .46rem; letter-spacing: .2em; text-transform: uppercase; color: var(--muted); }

        .gallery-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 20px; }
        .gallery-grid figure { overflow: hidden; border: 1px solid rgba(244, 239, 232, .2); background: #111; }
        .gallery-grid img { width: 100%; aspect-ratio: 4 / 5; object-fit: cover; transition: transform .6s ease; }
        .gallery-grid figure:hover img { transform: scale(1.05); }

        .story-list { margin-top: 18px; display: grid; gap: 18px; }
        .story-item { padding-left: 16px; border-left: 1px solid var(--line); }
        .story-year { font-size: .56rem; letter-spacing: .2em; text-transform: uppercase; color: var(--gold); }
        .story-title { font-family: var(--display); font-size: 1.35rem; margin-top: 2px; color: var(--ivory); }
        .story-desc { margin-top: 4px; font-size: .82rem; color: var(--silver); }

        .form { margin-top: 20px; display: grid; gap: 12px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .field label { display: block; font-size: .54rem; letter-spacing: .18em; text-transform: uppercase; color: var(--muted); margin-bottom: 5px; }
        .field input, .field select, .field textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid var(--line);
            border-radius: 0;
            background: rgba(244, 239, 232, .055);
            color: var(--ivory);
            font-family: var(--body);
            font-size: .86rem;
            transition: border-color .2s ease, background .2s ease;
        }
        .field textarea { resize: vertical; min-height: 90px; }
        .field input:focus, .field select:focus, .field textarea:focus { outline: none; border-color: var(--gold); background: rgba(244, 239, 232, .09); }
        .field select option { background: var(--ink); color: var(--ivory); }
        .form .btn-line { width: 100%; margin-top: 2px; }

        .alert { margin-bottom: 14px; padding: 10px 12px; border: 1px solid var(--line); font-size: .78rem; text-align: center; }
        .alert-error { border-color: rgba(217, 45, 32, .6); color: #fecdca; background: rgba(217, 45, 32, .12); }
        .alert-success { border-color: rgba(6, 118, 71, .6); color: #abefc6; background: rgba(6, 118, 71, .12); }

        .wishes { margin-top: 24px; display: grid; gap: 10px; }
        .wish { padding: 12px 14px; border-left: 1px solid var(--gold); background: rgba(244, 239, 232, .04); }
        .wish-author { font-size: .64rem; letter-spacing: .12em; text-transform: uppercase; color: var(--gold); }
        .wish-text { margin-top: 4px; font-size: .8rem; color: var(--silver); }

        .gift-card { margin-top: 20px; padding: 20px 18px; border: 1px solid var(--line); background: rgba(244, 239, 232, .045); }
        .gift-bank { font-family: var(--display); font-size: 1.5rem; color: var(--ivory); }
        .gift-number { font-size: 1.35rem; letter-spacing: .08em; margin: 2px 0; overflow-wrap: anywhere; }
        .gift-owner { font-size: .74rem; color: var(--muted); margin-bottom: 14px; }

        /* ── Menu ──────────────────────────────────────── */
        .menu-toggle {
            position: fixed;
            top: 18px; right: 20px;
            z-index: 1000;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            border: 1px solid rgba(244, 239, 232, .34);
            border-radius: 999px;
            background: rgba(10, 10, 11, .55);
            color: var(--ivory);
            font-family: var(--body);
            font-size: .56rem;
            letter-spacing: .2em;
            text-transform: uppercase;
            cursor: pointer;
            backdrop-filter: blur(8px);
        }
        .menu-overlay {
            position: fixed;
            inset: 0;
            z-index: 1200;
            display: none;
            flex-direction: column;
            justify-content: center;
            padding: 40px 28px;
            background: rgba(10, 10, 11, .98);
            text-align: center;
        }
        .menu-overlay.open { display: flex; }
        .menu-close {
            position: absolute;
            top: 18px; right: 20px;
            width: 42px; height: 42px;
            border: 1px solid var(--line);
            border-radius: 50%;
            background: transparent;
            color: var(--ivory);
            font-size: 1rem;
            cursor: pointer;
        }
        .menu-links { display: grid; gap: 8px; margin-top: 24px; }
        .menu-links a {
            font-family: var(--display);
            font-size: clamp(1.7rem, 5vw, 2.6rem);
            color: var(--ivory);
            text-decoration: none;
            line-height: 1.1;
            transition: color .2s ease;
        }
        .menu-links a:hover { color: var(--gold); }
        .menu-note { margin-top: 26px; font-size: .54rem; letter-spacing: .24em; text-transform: uppercase; color: var(--muted); }

        .music-btn {
            position: fixed;
            right: 18px; bottom: 18px;
            z-index: 1000;
            width: 44px; height: 44px;
            border: 1px solid rgba(244, 239, 232, .36);
            border-radius: 50%;
            background: rgba(10, 10, 11, .72);
            color: var(--gold);
            font-size: .95rem;
            cursor: pointer;
            backdrop-filter: blur(8px);
        }
        .music-btn.playing i { animation: spin 4s linear infinite; }

        .reveal { opacity: 0; transform: translateY(22px); transition: opacity .9s ease, transform .9s ease; }
        .reveal.visible { opacity: 1; transform: none; }

        @keyframes kenburns { 0% { transform: scale(1) translate3d(0, 0, 0); } 100% { transform: scale(1.08) translate3d(0, -1.5%, 0); } }
        @keyframes blink { 50% { opacity: 0; } }
        @keyframes spin { to { transform: rotate(360deg); } }

        @media (max-width: 900px) {
            .stage { display: block; height: auto; overflow: visible; }
            .visual { display: none; }
            .panel { height: auto; overflow: visible; scroll-snap-type: none; }
            .slide { min-height: 100svh; padding: 46px 22px; scroll-snap-align: none; }
            .slide h1 { font-size: clamp(2rem, 8vw, 2.8rem); }
            .gallery-grid { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 480px) {
            .form-row { grid-template-columns: 1fr; }
            .countdown { gap: 6px; }
            .count { padding: 10px 2px; }
            .count b { font-size: 1.55rem; }
            .count span { font-size: .4rem; letter-spacing: .12em; }
            .menu-toggle { top: 12px; right: 12px; }
            .music-btn { right: 12px; bottom: 12px; }
        }

        @media (prefers-reduced-motion: reduce) {
            * { animation-duration: .001ms !important; animation-iteration-count: 1 !important; transition-duration: .001ms !important; }
            .reveal { opacity: 1; transform: none; }
        }
    </style>
</head>
<body class="locked">

    <div class="intro" id="intro">
        <div class="intro-bg" style="background-image:url('{{ $cover }}')"></div>
        <div class="intro-content">
            <p class="intro-kicker" id="introKicker">THE WEDDING OF</p>
            <h1 class="intro-names" id="introNames">{{ $invitation->couple_title }}</h1>
            <p class="intro-guest">Kepada <strong>{{ $guestName }}</strong></p>
            <button type="button" class="btn-line" onclick="openInvitation()">Open Invitation <i class="fas fa-arrow-down"></i></button>
        </div>
        <p class="intro-foot">A story told in frames</p>
    </div>

    <div class="stage">
        <aside class="visual" aria-label="Foto utama pernikahan">
            <div class="visual-bg" style="background-image:url('{{ $cover }}')"></div>
            <div class="visual-shade"></div>
            <div class="visual-content">
                <p class="label">The Wedding Of</p>
                <h2 class="visual-names">
                    {{ $invitation->bride_name }}
                    <span>&</span>
                    {{ $invitation->groom_name }}
                </h2>
                <p class="visual-meta">
                    <strong>{{ $invitation->wedding_date_formatted ?? 'Tanggal Bahagia' }}</strong>
                    @if($invitation->venue_name) &nbsp;·&nbsp; {{ $invitation->venue_name }} @endif
                </p>
            </div>
            <p class="visual-scroll"><span>Scroll</span><i class="fas fa-arrow-down"></i></p>
        </aside>

        <main class="panel" id="panel">
            <section class="slide slide--center" id="quote" style="background-image:linear-gradient(180deg, rgba(10,10,11,.55), rgba(10,10,11,.92)),url('{{ $cover }}')">
                <div class="slide-content reveal">
                    <p class="label">A Beginning</p>
                    <blockquote class="quote">“Dua jiwa, satu cerita. Hari ini kami menulis babak baru — dan kami ingin Anda menjadi bagiannya.”</blockquote>
                    <div class="divider"></div>
                    <p class="signature">{{ $invitation->bride_name }} &amp; {{ $invitation->groom_name }}</p>
                </div>
            </section>

            <section class="slide" id="groom" style="background-image:linear-gradient(180deg, rgba(10,10,11,.18), rgba(10,10,11,.92)),url('{{ $invitation->groom_photo_url }}')">
                <div class="slide-content reveal">
                    <p class="label">The Groom</p>
                    <h1>{{ $invitation->groom_name }}</h1>
                    <p class="signature">With love,</p>
                    <p class="lead" style="margin-top:14px">Putra tercinta dari<br><strong>Bapak {{ $invitation->groom_father ?? '-' }}</strong> &amp; <strong>Ibu {{ $invitation->groom_mother ?? '-' }}</strong></p>
                </div>
            </section>

            <section class="slide" id="bride" style="background-image:linear-gradient(180deg, rgba(10,10,11,.18), rgba(10,10,11,.92)),url('{{ $invitation->bride_photo_url }}')">
                <div class="slide-content reveal">
                    <p class="label">The Bride</p>
                    <h1>{{ $invitation->bride_name }}</h1>
                    <p class="signature">With love,</p>
                    <p class="lead" style="margin-top:14px">Putri tercinta dari<br><strong>Bapak {{ $invitation->bride_father ?? '-' }}</strong> &amp; <strong>Ibu {{ $invitation->bride_mother ?? '-' }}</strong></p>
                </div>
            </section>

            @if(($invitation->love_story_milestones && count($invitation->love_story_milestones) > 0) || $invitation->love_story)
            <section class="slide" id="story" style="background-image:linear-gradient(180deg, rgba(10,10,11,.5), rgba(10,10,11,.94)),url('{{ $storyBg }}')">
                <div class="slide-content reveal">
                    <p class="label">Our Story</p>
                    <h1>A Journey In Love</h1>

                    @if($invitation->love_story_milestones && count($invitation->love_story_milestones) > 0)
                        <div class="story-list">
                            @foreach($invitation->love_story_milestones as $milestone)
                                <article class="story-item">
                                    @if(!empty($milestone['date']))<p class="story-year">{{ $milestone['date'] }}</p>@endif
                                    <h3 class="story-title">{{ $milestone['title'] ?? 'Momen Spesial' }}</h3>
                                    @if(!empty($milestone['description']))<p class="story-desc">{!! nl2br(e($milestone['description'])) !!}</p>@endif
                                </article>
                            @endforeach
                        </div>
                    @else
                        <p style="margin-top:18px">{!! nl2br(e($invitation->love_story)) !!}</p>
                    @endif
                </div>
            </section>
            @endif

            <section class="slide" id="date" style="background-image:linear-gradient(180deg, rgba(10,10,11,.4), rgba(10,10,11,.94)),url('{{ $cover }}')">
                <div class="slide-content reveal">
                    <p class="label">Save The Date</p>
                    <h1>{{ $invitation->wedding_date_formatted ?? 'Tanggal Bahagia' }}</h1>

                    <div class="event">
                        <p class="event-name">Akad Nikah</p>
                        <p class="event-meta">
                            {{ $invitation->akad_date?->format('d F Y') ?? $invitation->wedding_date_formatted ?? '-' }}
                            @if($invitation->akad_time) · {{ $invitation->akad_time }} WIB @endif
                        </p>
                        <p class="event-place">
                            <strong>{{ $invitation->venue_name ?? 'Tempat Akad' }}</strong><br>
                            {{ $invitation->venue_address ?? '-' }}
                        </p>
                    </div>

                    <div class="event">
                        <p class="event-name">Resepsi</p>
                        <p class="event-meta">
                            {{ $invitation->wedding_date_formatted ?? '-' }}
                            @if($invitation->wedding_time) · {{ $invitation->wedding_time }} WIB @endif
                        </p>
                        <p class="event-place">
                            <strong>{{ $invitation->reception_venue ?? $invitation->venue_name ?? 'Tempat Resepsi' }}</strong><br>
                            {{ $invitation->reception_address ?? $invitation->venue_address ?? '-' }}
                        </p>
                    </div>

                    @if($invitation->venue_map_link)
                        <a href="{{ $invitation->venue_map_link }}" target="_blank" rel="noopener" class="event-link">
                            <i class="fas fa-location-dot"></i> Buka Petunjuk Lokasi
                        </a>
                    @endif
                </div>
            </section>

            <section class="slide slide--center" id="countdown" style="background-image:linear-gradient(180deg, rgba(10,10,11,.72), rgba(10,10,11,.94)),url('{{ $countdownBg }}')">
                <div class="slide-content reveal">
                    <p class="label">Almost Time</p>
                    <h2 style="margin-top:8px">Menuju Hari Bahagia</h2>
                    <div class="countdown" aria-label="Hitung mundur hari pernikahan">
                        <div class="count"><b id="days">00</b><span>Hari</span></div>
                        <div class="count"><b id="hours">00</b><span>Jam</span></div>
                        <div class="count"><b id="minutes">00</b><span>Menit</span></div>
                        <div class="count"><b id="seconds">00</b><span>Detik</span></div>
                    </div>
                </div>
            </section>

            <section class="slide slide--plain" id="gallery">
                <div class="slide-content reveal">
                    <p class="label">Frames</p>
                    <h1>Our Moments</h1>
                    <div class="gallery-grid">
                        @foreach($gallery as $index => $photoUrl)
                            <figure>
                                <img src="{{ $photoUrl }}" alt="Foto kebersamaan {{ $index + 1 }}">
                            </figure>
                        @endforeach
                    </div>
                </div>
            </section>

            @if($invitation->bank_name)
            <section class="slide" id="gift" style="background-image:linear-gradient(180deg, rgba(10,10,11,.55), rgba(10,10,11,.94)),url('{{ $giftBg }}')">
                <div class="slide-content reveal">
                    <p class="label">Wedding Gift</p>
                    <h1>Tanda Kasih</h1>
                    <p style="margin-top:8px">Kehadiran dan doa Anda adalah hadiah terindah. Jika berkenan memberi tanda kasih, kami menyediakan informasi berikut.</p>
                    <div class="gift-card">
                        <p class="gift-bank">{{ $invitation->bank_name }}</p>
                        <p class="gift-number">{{ $invitation->bank_account_number }}</p>
                        <p class="gift-owner">a/n {{ $invitation->bank_account_name }}</p>
                        <button type="button" class="btn-line" onclick="copyRekening('{{ $invitation->bank_account_number }}', this)">
                            <i class="fas fa-copy"></i> Salin Nomor Rekening
                        </button>
                    </div>
                </div>
            </section>
            @endif

            <section class="slide" id="rsvp" style="background-image:linear-gradient(180deg, rgba(10,10,11,.55), rgba(10,10,11,.94)),url('{{ $cover }}')">
                <div class="slide-content reveal">
                    <p class="label">RSVP</p>
                    <h1>Konfirmasi Kehadiran</h1>
                    <p style="margin-top:8px">Beritahu kami apakah Anda dapat hadir, dan tinggalkan doa untuk kedua mempelai.</p>

                    @if(session('rsvp_success'))
                        <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('rsvp_success') }}</div>
                    @endif
                    @if(session('wish_success'))
                        <div class="alert alert-success"><i class="fas fa-heart"></i> {{ session('wish_success') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-error">{{ $errors->first() }}</div>
                    @endif

                    <form method="POST" action="{{ route('invitation.rsvp', $invitation->invitation_code) }}" class="form">
                        @csrf
                        <div class="form-row">
                            <div class="field">
                                <label for="name">Nama Lengkap</label>
                                <input id="name" type="text" name="name" value="{{ old('name', $guestName !== 'Tamu Undangan' ? $guestName : '') }}" required placeholder="Nama Anda">
                            </div>
                            <div class="field">
                                <label for="phone">HP / WhatsApp</label>
                                <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="field">
                                <label for="rsvp_status">Kehadiran</label>
                                <select id="rsvp_status" name="rsvp_status" required>
                                    <option value="attending" {{ old('rsvp_status') === 'attending' ? 'selected' : '' }}>Hadir</option>
                                    <option value="not_attending" {{ old('rsvp_status') === 'not_attending' ? 'selected' : '' }}>Tidak hadir</option>
                                    <option value="maybe" {{ old('rsvp_status') === 'maybe' ? 'selected' : '' }}>Mungkin</option>
                                </select>
                            </div>
                            <div class="field">
                                <label for="attending_count">Jumlah Tamu</label>
                                <input id="attending_count" type="number" name="attending_count" value="{{ old('attending_count', 1) }}" min="1" max="10">
                            </div>
                        </div>
                        <div class="field">
                            <label for="message">Ucapan &amp; Doa</label>
                            <textarea id="message" name="message" rows="3" placeholder="Tuliskan pesan untuk kedua mempelai...">{{ old('message') }}</textarea>
                        </div>
                        <button type="submit" class="btn-line"><i class="fas fa-paper-plane"></i> Kirim RSVP</button>
                    </form>

                    @if($wishes->isNotEmpty())
                        <div class="wishes">
                            @foreach($wishes as $wish)
                                <article class="wish">
                                    <p class="wish-author">{{ $wish->guest_name }}</p>
                                    <p class="wish-text">{{ $wish->message }}</p>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>

            <section class="slide slide--center" id="thanks" style="background-image:linear-gradient(180deg, rgba(10,10,11,.6), rgba(10,10,11,.94)),url('{{ $cover }}')">
                <div class="slide-content reveal">
                    <p class="label">Thank You</p>
                    <h1 style="margin-top:10px">Terima Kasih</h1>
                    <p style="margin-top:10px">Atas kehadiran, doa, dan kasih yang telah Anda berikan untuk hari bahagia kami.</p>
                    <p class="signature" style="margin-top:18px">{{ $invitation->bride_name }} &amp; {{ $invitation->groom_name }}</p>
                </div>
            </section>
        </main>
    </div>

    <button type="button" class="menu-toggle" onclick="toggleMenu(true)" aria-label="Buka menu">
        <i class="fas fa-bars"></i> Menu
    </button>

    <div class="menu-overlay" id="menuOverlay" role="dialog" aria-label="Navigasi undangan">
        <button type="button" class="menu-close" onclick="toggleMenu(false)" aria-label="Tutup menu">
            <i class="fas fa-xmark"></i>
        </button>
        <p class="label">Chapters</p>
        <nav class="menu-links">
            <a href="#quote" onclick="goTo('quote')">A Beginning</a>
            <a href="#groom" onclick="goTo('groom')">The Groom</a>
            <a href="#bride" onclick="goTo('bride')">The Bride</a>
            <a href="#story" onclick="goTo('story')">Our Story</a>
            <a href="#date" onclick="goTo('date')">Save The Date</a>
            <a href="#countdown" onclick="goTo('countdown')">Countdown</a>
            <a href="#gallery" onclick="goTo('gallery')">Gallery</a>
            @if($invitation->bank_name)<a href="#gift" onclick="goTo('gift')">Wedding Gift</a>@endif
            <a href="#rsvp" onclick="goTo('rsvp')">RSVP</a>
            <a href="#thanks" onclick="goTo('thanks')">Thank You</a>
        </nav>
        <p class="menu-note">{{ $invitation->couple_title }}</p>
    </div>

    @if($invitation->custom_music)
        @php $musicUrl = str_starts_with($invitation->custom_music, 'http') ? $invitation->custom_music : asset('storage/'.$invitation->custom_music); @endphp
        <audio id="bgMusic" loop preload="auto">
            <source src="{{ $musicUrl }}" type="audio/mpeg">
        </audio>
        <button type="button" class="music-btn" id="musicToggle" onclick="toggleAudio()" aria-label="Putar atau hentikan musik">
            <i class="fas fa-music" id="musicIcon"></i>
        </button>
    @endif

    <noscript>
        <style>
            .intro { display: none !important; }
            body.locked { overflow: auto !important; }
        </style>
    </noscript>

    <script>
        const intro = document.getElementById('intro');
        const panel = document.getElementById('panel');
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function openInvitation() {
            intro.classList.add('is-open');
            document.body.classList.remove('locked');

            @if($invitation->custom_music)
            const audio = document.getElementById('bgMusic');
            if (audio) {
                audio.play().then(function () {
                    document.getElementById('musicToggle').classList.add('playing');
                    document.getElementById('musicIcon').className = 'fas fa-pause';
                }).catch(function () {});
            }
            @endif

            setTimeout(function () { intro.style.display = 'none'; }, 950);
        }

        function toggleMenu(open) {
            document.getElementById('menuOverlay').classList.toggle('open', open);
        }

        function goTo(id) {
            toggleMenu(false);
            const target = document.getElementById(id);
            if (target) {
                target.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
            }
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                toggleMenu(false);
            }
        });

        function updateCountdown() {
            @if($invitation->wedding_date)
                const target = new Date('{{ $invitation->wedding_date->format('Y-m-d') }}T{{ $invitation->wedding_time ?? '10:00' }}:00').getTime();
            @else
                const target = Date.now() + 30 * 24 * 60 * 60 * 1000;
            @endif

            const distance = target - Date.now();
            const pad = (value) => String(value).padStart(2, '0');
            const days = Math.max(0, Math.floor(distance / 86400000));
            const hours = Math.max(0, Math.floor((distance % 86400000) / 3600000));
            const minutes = Math.max(0, Math.floor((distance % 3600000) / 60000));
            const seconds = Math.max(0, Math.floor((distance % 60000) / 1000));

            document.getElementById('days').textContent = pad(days);
            document.getElementById('hours').textContent = pad(hours);
            document.getElementById('minutes').textContent = pad(minutes);
            document.getElementById('seconds').textContent = pad(seconds);
        }
        updateCountdown();
        setInterval(updateCountdown, 1000);

        function copyRekening(value, button) {
            const done = () => {
                const original = button.innerHTML;
                button.innerHTML = '<i class="fas fa-check"></i> Tersalin';
                setTimeout(() => { button.innerHTML = original; }, 1800);
            };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(value).then(done).catch(fallbackCopy);
            } else {
                fallbackCopy();
            }

            function fallbackCopy() {
                const input = document.createElement('textarea');
                input.value = value;
                document.body.appendChild(input);
                input.select();
                document.execCommand('copy');
                document.body.removeChild(input);
                done();
            }
        }

        @if($invitation->custom_music)
        function toggleAudio() {
            const audio = document.getElementById('bgMusic');
            const button = document.getElementById('musicToggle');
            const icon = document.getElementById('musicIcon');

            if (audio.paused) {
                audio.play().then(function () {
                    button.classList.add('playing');
                    icon.className = 'fas fa-pause';
                }).catch(function () {});
            } else {
                audio.pause();
                button.classList.remove('playing');
                icon.className = 'fas fa-music';
            }
        }
        @endif

        function typeIntro() {
            const kickerEl = document.getElementById('introKicker');
            const namesEl = document.getElementById('introNames');
            const kicker = 'THE WEDDING OF';
            const names = @json(strtoupper($invitation->couple_title));

            if (reduceMotion) {
                kickerEl.textContent = kicker;
                namesEl.textContent = names;
                return;
            }

            kickerEl.textContent = '';
            namesEl.textContent = '';
            kickerEl.classList.add('cursor');

            let index = 0;
            const typeKicker = setInterval(function () {
                kickerEl.textContent = kicker.slice(0, ++index);
                if (index >= kicker.length) {
                    clearInterval(typeKicker);
                    setTimeout(function () {
                        kickerEl.classList.remove('cursor');
                        namesEl.classList.add('cursor');
                        let nameIndex = 0;
                        const typeNames = setInterval(function () {
                            namesEl.textContent = names.slice(0, ++nameIndex);
                            if (nameIndex >= names.length) {
                                clearInterval(typeNames);
                                namesEl.classList.remove('cursor');
                            }
                        }, 70);
                    }, 350);
                }
            }, 55);
        }
        typeIntro();

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                root: window.matchMedia('(min-width: 901px)').matches ? panel : null,
                threshold: 0.18
            });

            document.querySelectorAll('.reveal').forEach(function (element) {
                observer.observe(element);
            });
        } else {
            document.querySelectorAll('.reveal').forEach(function (element) {
                element.classList.add('visible');
            });
        }
    </script>
    @include('invitation-templates.partials.quick-nav')
</body>
</html>
