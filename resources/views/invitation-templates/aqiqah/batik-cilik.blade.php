@php
    $guestName = $guestName ?? request('to', request('guest', 'Tamu Undangan'));
    $eventTime = $invitation->event_time ? substr((string) $invitation->event_time, 0, 5) : '10:00';
    $countdownTarget = null;
    if ($invitation->event_date) {
        try {
            $countdownTarget = $invitation->event_date->copy()->setTimeFromTimeString($eventTime);
        } catch (\Throwable $e) {
            $countdownTarget = $invitation->event_date->copy()->setTime(10, 0);
        }
    }
    $mapQuery = trim(implode(' ', array_filter([$invitation->venue_name, $invitation->venue_address])));
    if ($mapQuery === '' && $invitation->venue_map_link && preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $invitation->venue_map_link, $m)) {
        $mapQuery = $m[1].','.$m[2];
    }
    $mapEmbedUrl = $mapQuery !== '' ? 'https://www.google.com/maps?q='.rawurlencode($mapQuery).'&output=embed' : null;
    $mapUrl = $invitation->venue_map_link ?: ($mapQuery !== '' ? 'https://www.google.com/maps?q='.rawurlencode($mapQuery) : null);
    $gallery = $invitation->gallery_photo_urls;
    $wishes = $invitation->wishes ?? collect();
    $hasGift = $invitation->bank_name || $invitation->bank_account_number;
    $babyPhoto = $invitation->baby_photo_url;
    $coverPhoto = $invitation->cover_photo_url;
    $eventDate = $invitation->event_date_formatted ?? 'Tanggal Bahagia';
    $musicUrl = $invitation->background_music_url;
    $musicType = $invitation->background_music_type;
    $initial = mb_strtoupper(mb_substr($invitation->baby_name ?? 'A', 0, 1));
    $notes = array_values(array_filter(preg_split('/\r\n|\r|\n/', trim((string) $invitation->event_notes)) ?: []));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="{{ $invitation->event_title }} {{ $invitation->baby_name }} — {{ $eventDate }}">
    <title>{{ $invitation->event_title }} — {{ $invitation->baby_name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Noto+Serif+Javanese:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --sogan: #2a160c;
            --sogan-2: #3d2214;
            --sogan-3: #58341f;
            --gold: #d4af37;
            --gold-light: #f0d27a;
            --gold-deep: #8a6d1f;
            --cream: #fbf5e6;
            --cream-2: #f2e7d2;
            --ink: #25140c;
            --muted: #8e765f;
            --line: rgba(212, 175, 55, .35);
            --serif: 'Cormorant Garamond', Georgia, serif;
            --display: 'Cinzel Decorative', Georgia, serif;
            --java: 'Noto Serif Javanese', serif;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { font-family: var(--serif); background: var(--sogan); color: var(--cream); line-height: 1.75; overflow-x: hidden; }
        body.locked { overflow: hidden; }
        body::before {
            content: ''; position: fixed; inset: 0; z-index: 0; pointer-events: none;
            background: url('{{ asset('assets/img/themes/traditional-javanese/batik.svg') }}') repeat;
            opacity: .22;
            animation: batikDrift 60s linear infinite;
        }
        @keyframes batikDrift { to { background-position: 280px 280px; } }
        img { display: block; max-width: 100%; }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }

        /* Cover */
        .cover {
            position: fixed; inset: 0; z-index: 9999;
            display: flex; align-items: center; justify-content: center; padding: 18px; overflow: hidden;
            background:
                radial-gradient(circle at 50% 34%, rgba(212, 175, 55, .14), transparent 38%),
                linear-gradient(180deg, rgba(27, 13, 7, .55), rgba(27, 13, 7, .94)),
                url('{{ asset('assets/img/themes/traditional-javanese/batik.svg') }}') var(--sogan);
            transition: transform .9s cubic-bezier(.77, 0, .18, 1) .35s, opacity .7s ease .35s;
        }
        .cover.is-open { transform: translateY(-100%); opacity: 0; pointer-events: none; }
        .cover-gunungan { position: absolute; top: -10px; left: 50%; width: min(320px, 78vw); transform: translateX(-50%); opacity: .42; pointer-events: none; animation: gununganFloat 9s ease-in-out infinite; }
        @keyframes gununganFloat { 50% { transform: translate(-50%, 9px); } }
        .cover-corner { position: absolute; z-index: 1; width: min(170px, 30vw); opacity: .6; pointer-events: none; }
        .cover-corner--tl { top: 0; left: 0; }
        .cover-corner--br { right: 0; bottom: 0; transform: rotate(180deg); }
        .gold-dust { position: absolute; inset: 0; z-index: 0; pointer-events: none; overflow: hidden; }
        .gold-dust span { position: absolute; left: var(--x); top: var(--y); width: 3px; height: 3px; border-radius: 50%; background: var(--gold-light); box-shadow: 0 0 9px rgba(240, 210, 122, .7); animation: dustFloat var(--d) ease-in-out infinite; animation-delay: var(--delay); opacity: .7; }
        @keyframes dustFloat { 0%, 100% { transform: translate3d(0, 0, 0); opacity: .15; } 50% { transform: translate3d(var(--dx), var(--dy), 0); opacity: .95; } }
        .cover-card {
            position: relative; z-index: 3; width: min(430px, 100%); max-height: calc(100vh - 34px);
            padding: 18px 22px 22px; text-align: center;
            border: 1px solid var(--line); outline: 1px solid rgba(212, 175, 55, .18); outline-offset: 7px;
            background: rgba(42, 22, 12, .55); backdrop-filter: blur(3px);
            animation: coverIn 1.1s cubic-bezier(.2, .7, .2, 1) both;
            transition: transform .7s ease, opacity .55s ease;
        }
        .cover.is-open .cover-card { transform: scale(.96) translateY(-18px); opacity: 0; }
        @keyframes coverIn { from { opacity: 0; transform: scale(.92); } to { opacity: 1; transform: none; } }
        .aksara { font-family: var(--java); font-size: clamp(1rem, 3.4vw, 1.3rem); color: var(--gold-light); margin-bottom: 8px; opacity: .9; animation: aksaraIn 1.4s ease both .4s, aksaraGlow 5s ease-in-out 1.8s infinite; }
        @keyframes aksaraIn { from { opacity: 0; letter-spacing: .2em; } to { opacity: .9; letter-spacing: .02em; } }
        @keyframes aksaraGlow { 50% { text-shadow: 0 0 18px rgba(240, 210, 122, .55); } }
        .cover-photo-wrap { position: relative; width: min(200px, 50vw); margin: 0 auto 12px; }
        .cover-photo { position: relative; z-index: 1; width: 100%; aspect-ratio: 3 / 4; overflow: hidden; border-radius: 110px 110px 14px 14px; border: 2px solid var(--gold); box-shadow: 0 0 0 6px var(--sogan), 0 0 0 7px rgba(212, 175, 55, .3), 0 20px 40px rgba(0, 0, 0, .3); background: var(--sogan-2); display: grid; place-items: center; }
        .cover-photo img { width: 100%; height: 100%; object-fit: cover; transition: transform 8s ease; }
        .cover:hover .cover-photo img { transform: scale(1.04); }
        .cover-photo .monogram { font-family: var(--display); font-size: 3rem; color: var(--gold-light); }
        .cover-gunungan-small { position: absolute; z-index: 0; top: -42px; left: 50%; width: 82%; transform: translateX(-50%); opacity: .55; }
        .cover-label { font-size: .58rem; letter-spacing: .28em; text-transform: uppercase; color: var(--gold); }
        .cover-names { margin: 4px 0 0; font-family: var(--display); font-size: clamp(1.65rem, 6.4vw, 2.5rem); font-weight: 700; line-height: 1.15; color: var(--cream); }
        .cover-nick { font-style: italic; font-size: .95rem; color: var(--gold); }
        .cover-event { margin-top: 5px; color: var(--gold-light); font-size: .7rem; letter-spacing: .12em; text-transform: uppercase; }
        .cover-date { margin-top: 2px; color: var(--muted); font-size: .74rem; letter-spacing: .06em; }
        .cover-countdown { display: flex; justify-content: center; gap: 7px; margin-top: 11px; }
        .count-box { min-width: 45px; padding: 7px 5px 6px; border: 1px solid var(--line); background: rgba(0, 0, 0, .16); }
        .count-box strong { display: block; font-family: var(--display); font-size: 1rem; line-height: 1; color: var(--gold-light); }
        .count-box small { display: block; margin-top: 3px; font-size: .43rem; letter-spacing: .08em; text-transform: uppercase; color: var(--muted); }
        .cover-guest { width: fit-content; max-width: 100%; margin: 11px auto 0; padding: 6px 18px; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); color: var(--muted); font-size: .6rem; letter-spacing: .12em; text-transform: uppercase; }
        .cover-guest strong { display: block; margin-top: 2px; color: var(--cream); font-family: var(--serif); font-size: 1rem; letter-spacing: 0; text-transform: none; }
        .open-btn { display: inline-flex; align-items: center; gap: 8px; margin-top: 12px; padding: 10px 22px; border: 1px solid var(--gold); border-radius: 999px; background: var(--gold); color: #2a160c; font-size: .62rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; cursor: pointer; animation: pulseGold 2.8s ease-in-out infinite; }
        .open-btn:hover { background: var(--gold-light); }
        @keyframes pulseGold { 0%, 100% { box-shadow: 0 0 0 0 rgba(212, 175, 55, .3); } 50% { box-shadow: 0 0 0 9px rgba(212, 175, 55, 0); } }

        /* Page */
        .page { position: relative; z-index: 1; padding: 16px 0 110px; }
        .container { width: min(100% - 32px, 760px); margin: 0 auto; }
        .card { position: relative; margin-bottom: 16px; padding: 34px 28px; background: var(--cream); color: var(--ink); border: 1px solid rgba(212, 175, 55, .4); box-shadow: 0 16px 36px rgba(0, 0, 0, .16); }
        .card::before { content: ''; position: absolute; inset: 8px; border: 1px solid rgba(212, 175, 55, .2); pointer-events: none; }
        .card > * { position: relative; z-index: 1; }
        .card--dark { background: var(--sogan-2); color: var(--cream); }
        .card--dark::before { border-color: rgba(212, 175, 55, .18); }
        .card-head { margin-bottom: 22px; text-align: center; }
        .kicker { font-size: .58rem; font-weight: 600; letter-spacing: .24em; text-transform: uppercase; color: var(--gold-deep); }
        .card--dark .kicker { color: var(--gold); }
        .section-title { margin-top: 4px; font-family: var(--display); font-size: clamp(1.55rem, 5vw, 2.25rem); font-weight: 700; line-height: 1.15; color: var(--sogan); }
        .card--dark .section-title { color: var(--cream); }
        .batik-divider { width: 84px; height: 14px; margin: 12px auto 0; background: url('{{ asset('assets/img/themes/traditional-javanese/batik.svg') }}') center / 80px 80px; opacity: .65; animation: batikWeave 7s linear infinite; }
        @keyframes batikWeave { to { background-position: 160px 0; } }
        .section-text { font-size: .92rem; line-height: 1.85; color: #6c5948; text-align: center; }
        .card--dark .section-text { color: var(--muted); }
        .arsa { font-family: var(--java); color: var(--gold-deep); font-size: 1.2rem; text-align: center; }
        .card--dark .arsa { color: var(--gold-light); }
        .quote { text-align: center; padding: 6px 0 10px; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); }
        .quote p { font-size: 1.02rem; font-style: italic; line-height: 1.8; color: #6c5948; }
        .quote-ref { margin-top: 7px; font-size: .6rem; letter-spacing: .14em; color: var(--gold-deep); }
        .greeting { margin-top: 20px; font-family: var(--display); font-size: 1.1rem; color: var(--sogan); text-align: center; }

        /* Baby */
        .baby-wrap { text-align: center; }
        .baby-photo { width: min(175px, 46vw); aspect-ratio: 3 / 4; margin: 0 auto 14px; overflow: hidden; border-radius: 999px 999px 14px 14px; border: 4px solid var(--cream-2); box-shadow: 0 0 0 1px var(--gold), 0 12px 26px rgba(42, 22, 12, .18); background: var(--sogan-2); display: grid; place-items: center; }
        .baby-photo img { width: 100%; height: 100%; object-fit: cover; }
        .baby-photo .monogram { font-family: var(--display); font-size: 3rem; color: var(--gold-light); }
        .baby-name { font-family: var(--display); font-size: clamp(1.55rem, 5.4vw, 2.2rem); color: var(--sogan); line-height: 1.15; }
        .baby-nick { font-style: italic; color: var(--gold-deep); font-size: 1.05rem; }
        .baby-order { color: #76614f; font-size: .86rem; margin-top: 6px; }
        .baby-order strong { color: var(--sogan); font-weight: 600; }
        .baby-meta { display: flex; justify-content: center; gap: 8px; flex-wrap: wrap; margin-top: 12px; }
        .baby-meta span { padding: 5px 13px; border: 1px solid var(--line); background: rgba(255, 253, 246, .5); font-size: .74rem; color: #6c5948; }
        .meaning-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-top: 22px; text-align: left; }
        .meaning-box { padding: 18px; border: 1px solid var(--line); background: rgba(255, 253, 246, .5); }
        .meaning-box h3 { font-family: var(--display); font-size: .95rem; color: var(--sogan); margin-bottom: 5px; }
        .meaning-box p { font-size: .85rem; line-height: 1.75; color: #6c5948; }

        /* Events */
        .event-card { text-align: center; padding: 22px 18px; border: 1px solid var(--line); background: rgba(255, 253, 246, .5); }
        .event-icon { width: 44px; height: 44px; margin: 0 auto 8px; display: grid; place-items: center; border: 1px solid var(--gold); border-radius: 50%; color: var(--gold-deep); }
        .event-title { font-family: var(--display); font-size: 1.15rem; color: var(--sogan); }
        .event-date { margin-top: 4px; color: var(--gold-deep); font-size: .78rem; font-weight: 600; }
        .event-time { color: #76614f; font-size: .82rem; }
        .event-place { margin-top: 9px; color: #6c5948; font-size: .86rem; line-height: 1.7; }
        .event-place strong { display: block; color: var(--sogan); font-weight: 600; }
        .gold-btn { display: inline-flex; align-items: center; gap: 6px; margin-top: 10px; padding: 8px 14px; border: 1px solid var(--gold-deep); color: var(--gold-deep); font-size: .58rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
        .gold-btn:hover { background: var(--gold); color: var(--sogan); }
        .map-frame { aspect-ratio: 16 / 9; margin-top: 18px; overflow: hidden; border: 4px solid var(--cream-2); }
        .map-frame iframe { width: 100%; height: 100%; border: 0; display: block; }
        .countdown { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; max-width: 440px; margin: 16px auto 0; }
        .countdown .count-box { border-color: var(--line); background: rgba(255, 253, 246, .5); }
        .countdown .count-box strong { color: var(--sogan); font-size: 1.45rem; }
        .countdown .count-box small { color: var(--gold-deep); }
        .countdown-ended { display: none; text-align: center; margin-top: 14px; font-family: var(--display); color: var(--gold-light); }

        .notes-list { display: grid; gap: 10px; max-width: 560px; margin: 0 auto; }
        .note-item { display: flex; align-items: center; gap: 10px; padding: 10px 14px; border-left: 2px solid var(--gold); background: rgba(255, 253, 246, .5); font-size: .87rem; color: #6c5948; }
        .note-item i { color: var(--gold-deep); font-size: .6rem; }

        /* Gallery */
        .gallery-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; }
        .gallery-item { aspect-ratio: 1; overflow: hidden; border: 3px solid var(--cream-2); box-shadow: 0 0 0 1px var(--line); }
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s ease; }
        .gallery-item:hover img { transform: scale(1.05); }

        /* Gift */
        .gift-note { text-align: center; color: #76614f; font-size: .86rem; margin-bottom: 14px; }
        .gift-card { max-width: 420px; margin: 0 auto; padding: 20px 16px; text-align: center; border: 1px solid var(--line); background: var(--cream-2); }
        .gift-bank { font-family: var(--display); font-size: .95rem; color: var(--sogan); }
        .gift-number { margin: 4px 0 2px; font-size: 1.2rem; color: var(--sogan); overflow-wrap: anywhere; }
        .gift-owner { color: #76614f; font-size: .74rem; }
        .copy-btn { margin-top: 9px; padding: 6px 12px; border: 1px solid var(--gold-deep); background: transparent; color: var(--gold-deep); font-size: .56rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; cursor: pointer; }
        .copy-btn:hover { background: var(--gold); color: var(--sogan); }

        /* RSVP */
        .field { display: flex; flex-direction: column; gap: 4px; margin-bottom: 10px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .field label { color: var(--gold-deep); font-size: .58rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; }
        .field input, .field select, .field textarea { width: 100%; padding: 9px 11px; border: 1px solid var(--line); background: #fffdf7; color: var(--sogan); font-size: .86rem; outline: none; }
        .field input:focus, .field select:focus, .field textarea:focus { border-color: var(--gold-deep); }
        .field textarea { min-height: 92px; resize: vertical; }
        .submit-btn { width: 100%; padding: 10px 14px; border: 1px solid var(--gold-deep); background: var(--gold); color: var(--sogan); font-size: .6rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; cursor: pointer; }
        .submit-btn:hover { background: var(--gold-light); }
        .alert { margin-bottom: 12px; padding: 10px 12px; border: 1px solid var(--line); color: var(--gold-deep); font-size: .8rem; }
        .alert ul { margin: 0; padding-left: 16px; }
        .wishes { display: grid; gap: 8px; max-height: 340px; margin-top: 16px; overflow-y: auto; }
        .wish { padding: 10px 12px; border-left: 2px solid var(--gold); background: var(--cream-2); }
        .wish-author { color: var(--sogan); font-weight: 600; font-size: .8rem; }
        .wish-text { color: #76614f; font-size: .77rem; overflow-wrap: anywhere; }

        .closing { text-align: center; }
        .closing-names { font-family: var(--display); font-size: clamp(1.5rem, 5vw, 2.2rem); color: var(--gold-light); }
        .closing-note { max-width: 540px; margin: 10px auto 0; color: var(--muted); font-size: .86rem; }
        .closing-salam { margin-top: 14px; color: var(--gold-light); font-size: .8rem; }
        .credit { margin-top: 18px; font-size: .52rem; letter-spacing: .16em; text-transform: uppercase; color: rgba(251, 245, 230, .35); }

        .aq-music-btn { position: fixed; right: 18px; bottom: 24px; z-index: 950; display: grid; place-items: center; width: 44px; height: 44px; border: 1px solid var(--line); border-radius: 50%; background: var(--sogan); color: var(--gold-light); cursor: pointer; box-shadow: 0 8px 20px rgba(0, 0, 0, .25); }
        .aq-music-btn.playing i { animation: spin 4s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        @media (max-width: 768px) {
            .container { width: min(100% - 20px, 760px); }
            .card { padding: 28px 18px; }
            .form-row { grid-template-columns: 1fr; gap: 0; }
            .meaning-grid { grid-template-columns: 1fr; }
            .cover-card { padding: 14px 16px 18px; }
            .cover-gunungan-small { top: -30px; }
            .cover-photo-wrap { width: min(175px, 48vw); }
        }
        @media (max-width: 420px) {
            .cover-names { font-size: 1.55rem; }
            .cover-countdown { gap: 4px; }
            .count-box { min-width: 39px; padding: 6px 3px 5px; }
            .count-box strong { font-size: .85rem; }
            .count-box small { font-size: .38rem; }
            .cover-corner { width: 100px; }
            .gallery-grid { gap: 5px; }
        }
        @media (prefers-reduced-motion: reduce) {
            body::before, .cover-card, .cover-gunungan, .cover-photo img, .open-btn, .aksara, .gold-dust span, .batik-divider, .aq-music-btn.playing i, .gallery-item img { animation: none !important; transition: none !important; }
            .motion-reveal { opacity: 1 !important; transform: none !important; }
        }
    </style>
</head>
<body class="locked">

<section class="cover" id="cover">
    <img class="cover-gunungan" src="{{ asset('assets/img/themes/traditional-javanese/gunungan.svg') }}" alt="" aria-hidden="true">
    <img class="cover-corner cover-corner--tl" src="{{ asset('assets/img/themes/traditional-javanese/kraton-corner.svg') }}" alt="" aria-hidden="true">
    <img class="cover-corner cover-corner--br" src="{{ asset('assets/img/themes/traditional-javanese/kraton-corner.svg') }}" alt="" aria-hidden="true">
    <div class="gold-dust" aria-hidden="true">
        @for($i = 0; $i < 14; $i++)
            <span style="--x:{{ 8 + ($i * 19) % 84 }}%; --y:{{ 12 + ($i * 31) % 70 }}%; --d:{{ 5 + ($i % 5) }}s; --delay:-{{ $i % 6 }}s; --dx:{{ ($i % 2 ? 1 : -1) * (6 + ($i % 4) * 3) }}px; --dy:{{ -10 - ($i % 4) * 5 }}px"></span>
        @endfor
    </div>

    <div class="cover-card">
        <p class="aksara">ꦱꦸꦒꦼꦁ ꦫꦮꦸꦃ</p>
        <div class="cover-photo-wrap">
            <img class="cover-gunungan-small" src="{{ asset('assets/img/themes/traditional-javanese/gunungan.svg') }}" alt="" aria-hidden="true">
            <div class="cover-photo">
                @if($babyPhoto)
                    <img src="{{ $babyPhoto }}" alt="Foto {{ $invitation->baby_name }}">
                @else
                    <span class="monogram">{{ $initial }}</span>
                @endif
            </div>
        </div>
        <p class="cover-label">Serat Ulem {{ $invitation->event_title }}</p>
        <h1 class="cover-names">{{ $invitation->baby_name }}</h1>
        @if($invitation->baby_nickname)<p class="cover-nick">{{ $invitation->baby_nickname }}</p>@endif
        <p class="cover-event">{{ $invitation->event_title }}</p>
        <p class="cover-date">{{ $eventDate }} · {{ $eventTime }} WIB</p>

        <div class="cover-countdown countdown-group">
            <div class="count-box"><strong class="js-days">00</strong><small>Dinten</small></div>
            <div class="count-box"><strong class="js-hours">00</strong><small>Jam</small></div>
            <div class="count-box"><strong class="js-minutes">00</strong><small>Menit</small></div>
            <div class="count-box"><strong class="js-seconds">00</strong><small>Detik</small></div>
        </div>
        <p class="countdown-ended" data-countdown-ended>Hari Tasyakuran Telah Tiba</p>

        <div class="cover-guest">Kepada Yth.<strong>{{ $guestName }}</strong></div>
        <button type="button" class="open-btn" onclick="openInvitation()"><i class="fas fa-envelope-open"></i> Buka Undangan</button>
    </div>
</section>

<div class="page">
    <main class="container">
        <section class="card" id="home">
            <div class="card-head">
                <p class="kicker">Serat Ulem</p>
                <h2 class="section-title">{{ $invitation->event_title }}</h2>
                <div class="batik-divider"></div>
            </div>
            <p class="arsa">ꦩꦸꦒꦶ ꦫꦲꦪꦸ ꦱꦒꦸꦁ ꦢꦸꦩꦢꦶ</p>
            <div class="quote">
                @if($invitation->opening_quote)
                    <p>{!! nl2br(e($invitation->opening_quote)) !!}</p>
                @else
                    <p>“Mugi Rahayu Sagung Dumadi” — semoga keselamatan dan kebahagiaan senantiasa menyertai seluruh makhluk.</p>
                @endif
            </div>
            <p class="greeting">Sugeng Rawuh, Bapak/Ibu/Saudara/i</p>
            <p class="section-text" style="margin-top:6px">Nyuwun lumunturing sih nugraha Gusti Ingkang Maha Welas Asih, keparenga kula ngaturaken serat ulem {{ strtolower($invitation->event_title) }} putra-putri kula.</p>
        </section>

        <section class="card" id="baby">
            <div class="card-head">
                <p class="kicker">Putra-Putri Kula</p>
                <h2 class="section-title">Si Cilik</h2>
                <div class="batik-divider"></div>
            </div>
            <div class="baby-wrap">
                <div class="baby-photo">
                    @if($babyPhoto)
                        <img src="{{ $babyPhoto }}" alt="Foto {{ $invitation->baby_name }}">
                    @else
                        <span class="monogram">{{ $initial }}</span>
                    @endif
                </div>
                <h3 class="baby-name">{{ $invitation->baby_name }}</h3>
                @if($invitation->baby_nickname)<p class="baby-nick">{{ $invitation->baby_nickname }}</p>@endif
                <p class="baby-order">
                    @if($invitation->baby_gender_label || $invitation->child_order_label)
                        {{ $invitation->baby_gender_label ?? 'Ananda' }}@if($invitation->child_order_label) {{ $invitation->child_order_label }}@endif saking
                    @else
                        Buah hati saking
                    @endif
                    <strong>{{ $invitation->father_name ?: 'Bapak' }}</strong> &amp; <strong>{{ $invitation->mother_name ?: 'Ibu' }}</strong>
                </p>
                @if($invitation->baby_birth_date_formatted || $invitation->baby_birth_place)
                    <div class="baby-meta">
                        @if($invitation->baby_birth_date_formatted)<span><i class="fas fa-calendar"></i> {{ $invitation->baby_birth_date_formatted }}</span>@endif
                        @if($invitation->baby_birth_place)<span><i class="fas fa-map-marker-alt"></i> {{ $invitation->baby_birth_place }}</span>@endif
                    </div>
                @endif
            </div>
        </section>

        <section class="card" id="events">
            <div class="card-head">
                <p class="kicker">Reroncening Adicara</p>
                <h2 class="section-title">Wekdal &amp; Papan</h2>
                <div class="batik-divider"></div>
            </div>
            <div class="event-card">
                <div class="event-icon"><i class="fas fa-calendar-days"></i></div>
                <h3 class="event-title">{{ $invitation->event_title }}</h3>
                <p class="event-date">{{ $eventDate }}</p>
                <p class="event-time">{{ $eventTime }} WIB — rampung</p>
                <p class="event-place">
                    <strong>{{ $invitation->venue_name ?? 'Papan Acara' }}</strong>
                    {{ $invitation->venue_address ?? 'Alamat badhe kawedharaken' }}
                </p>
                @if($mapUrl)
                    <a class="gold-btn" href="{{ $mapUrl }}" target="_blank" rel="noopener"><i class="fas fa-map-marker-alt"></i> Mirsani Papan</a>
                @endif
            </div>
            @if($countdownTarget)
                <div class="countdown">
                    <div class="count-box"><strong class="js-days">00</strong><small>Dinten</small></div>
                    <div class="count-box"><strong class="js-hours">00</strong><small>Jam</small></div>
                    <div class="count-box"><strong class="js-minutes">00</strong><small>Menit</small></div>
                    <div class="count-box"><strong class="js-seconds">00</strong><small>Detik</small></div>
                </div>
                <p class="countdown-ended" data-countdown-ended>Hari Tasyakuran Telah Tiba</p>
            @endif
            @if($mapEmbedUrl)
                <div class="map-frame">
                    <iframe src="{{ $mapEmbedUrl }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen title="Peta lokasi acara"></iframe>
                </div>
            @endif
        </section>

        @if(count($notes))
            <section class="card" id="notes">
                <div class="card-head">
                    <p class="kicker">Reroncening Acara</p>
                    <h2 class="section-title">Tasyakuran</h2>
                    <div class="batik-divider"></div>
                </div>
                <div class="notes-list">
                    @foreach($notes as $note)
                        <div class="note-item"><i class="fas fa-star"></i><span>{{ $note }}</span></div>
                    @endforeach
                </div>
            </section>
        @endif

        @if($invitation->name_meaning || $invitation->parents_message)
            <section class="card card--dark" id="story">
                <div class="card-head">
                    <p class="kicker">Pamuji &amp; Pangestu</p>
                    <h2 class="section-title">Arti Nama &amp; Pangestu</h2>
                    <div class="batik-divider"></div>
                </div>
                <div class="meaning-grid">
                    @if($invitation->name_meaning)
                        <div class="meaning-box">
                            <h3>Arti Nama</h3>
                            <p>{!! nl2br(e($invitation->name_meaning)) !!}</p>
                        </div>
                    @endif
                    @if($invitation->parents_message)
                        <div class="meaning-box">
                            <h3>Pangestu</h3>
                            <p>{!! nl2br(e($invitation->parents_message)) !!}</p>
                        </div>
                    @endif
                </div>
            </section>
        @endif

        @if(count($gallery))
            <section class="card" id="gallery">
                <div class="card-head">
                    <p class="kicker">Pepetan</p>
                    <h2 class="section-title">Galeri</h2>
                    <div class="batik-divider"></div>
                </div>
                <div class="gallery-grid">
                    @foreach($gallery as $index => $photo)
                        <a class="gallery-item" href="{{ $photo }}" target="_blank" rel="noopener"><img src="{{ $photo }}" alt="Foto {{ $invitation->baby_name }} {{ $index + 1 }}" loading="lazy"></a>
                    @endforeach
                </div>
            </section>
        @endif

        <section class="card" id="rsvp">
            <div class="card-head">
                <p class="kicker">Pawartos</p>
                <h2 class="section-title">Donga Pangestu</h2>
                <div class="batik-divider"></div>
            </div>
            @if(session('rsvp_success'))<div class="alert"><i class="fas fa-check-circle"></i> {{ session('rsvp_success') }}</div>@endif
            @if($errors->any())<div class="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <form method="POST" action="{{ route('aqiqah.rsvp', $invitation->invitation_code) }}">
                @csrf
                <div class="form-row">
                    <div class="field"><label for="name">Nama</label><input id="name" type="text" name="name" value="{{ old('name', $guestName !== 'Tamu Undangan' ? $guestName : '') }}" required placeholder="Nama Anda"></div>
                    <div class="field"><label for="phone">Kontak</label><input id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx"></div>
                </div>
                <div class="form-row">
                    <div class="field"><label for="rsvp_status">Rawuh</label><select id="rsvp_status" name="rsvp_status" required><option value="attending" {{ old('rsvp_status') === 'attending' ? 'selected' : '' }}>Badhe rawuh</option><option value="not_attending" {{ old('rsvp_status') === 'not_attending' ? 'selected' : '' }}>Mboten saged rawuh</option><option value="maybe" {{ old('rsvp_status') === 'maybe' ? 'selected' : '' }}>Dereng tamtu</option></select></div>
                    <div class="field"><label for="attending_count">Cacah Tamu</label><input id="attending_count" type="number" name="attending_count" value="{{ old('attending_count', 1) }}" min="1" max="10"></div>
                </div>
                <div class="field"><label for="message">Donga Pangestu</label><textarea id="message" name="message" rows="4" placeholder="Tuliskan doa dan ucapan...">{{ old('message') }}</textarea></div>
                <button type="submit" class="submit-btn"><i class="fas fa-paper-plane"></i> Kirim Konfirmasi</button>
            </form>
            @if($wishes->isNotEmpty())
                <div class="wishes">
                    @foreach($wishes as $wish)
                        <article class="wish"><p class="wish-author">{{ $wish->guest_name }}</p><p class="wish-text">{{ $wish->message }}</p></article>
                    @endforeach
                </div>
            @endif
        </section>

        @if($hasGift)
            <section class="card" id="gift">
                <div class="card-head">
                    <p class="kicker">Tanda Kasih</p>
                    <h2 class="section-title">Kado</h2>
                    <div class="batik-divider"></div>
                </div>
                <p class="gift-note">Tanpa mengurangi rasa hormat, bagi Bapak/Ibu/Saudara/i yang ingin memberikan tanda kasih, dapat melalui rekening berikut.</p>
                <div class="gift-card">
                    <p class="gift-bank">{{ $invitation->bank_name ?? 'Rekening' }}</p>
                    <p class="gift-number">{{ $invitation->bank_account_number ?? '-' }}</p>
                    <p class="gift-owner">{{ $invitation->bank_account_name ?? $invitation->baby_name }}</p>
                    @if($invitation->bank_account_number)
                        <button type="button" class="copy-btn" data-copy="{{ $invitation->bank_account_number }}"><i class="fas fa-copy"></i> Salin</button>
                    @endif
                </div>
            </section>
        @endif

        <section class="card card--dark closing">
            <div class="card-head">
                <p class="kicker">Matur Nuwun</p>
                <h2 class="section-title">Atur Panuwun</h2>
                <div class="batik-divider"></div>
            </div>
            <p class="closing-names">{{ $invitation->father_name ?: 'Kami' }} &amp; {{ $invitation->mother_name ?: 'Keluarga' }}</p>
            <p class="closing-note">Atas rawuh lan donga pangestunipun, kula sakulawarga ngaturaken agunging panuwun.</p>
            <p class="closing-salam">Mugi tansah pinaringan rahayu lan bagya mulya.</p>
            <p class="credit">Batik Cilik · Weddintation</p>
        </section>
    </main>
</div>

@if($musicUrl)
    <audio id="bgMusic" loop preload="none"><source src="{{ $musicUrl }}" type="{{ $musicType }}"></audio>
    <button type="button" class="aq-music-btn" id="musicToggle" onclick="toggleAudio()" aria-label="Putar atau hentikan musik"><i class="fas fa-music" id="musicIcon"></i></button>
@endif

<noscript>
    <style>
        .cover { display: none !important; }
        body.locked { overflow: auto !important; }
    </style>
</noscript>

<script>
    const cover = document.getElementById('cover');
    const audio = document.getElementById('bgMusic');
    const musicButton = document.getElementById('musicToggle');
    const musicIcon = document.getElementById('musicIcon');

    function openInvitation() {
        if (!cover) return;
        cover.classList.add('is-open');
        document.body.classList.remove('locked');
        if (audio) {
            audio.play().then(function () {
                if (musicButton) musicButton.classList.add('playing');
                if (musicIcon) musicIcon.className = 'fas fa-pause';
            }).catch(function () {});
        }
        window.setTimeout(function () { cover.style.display = 'none'; }, 1400);
    }

    function toggleAudio() {
        if (!audio || !musicButton || !musicIcon) return;
        if (audio.paused) {
            audio.play();
            musicButton.classList.add('playing');
            musicIcon.className = 'fas fa-pause';
        } else {
            audio.pause();
            musicButton.classList.remove('playing');
            musicIcon.className = 'fas fa-music';
        }
    }

    @if($countdownTarget)
        const target = new Date(@json($countdownTarget->toIso8601String())).getTime();
        function tickCountdown() {
            const distance = target - Date.now();
            const ended = distance <= 0;
            document.querySelectorAll('.countdown-group, .countdown').forEach(function (node) { node.style.display = ended ? 'none' : ''; });
            document.querySelectorAll('[data-countdown-ended]').forEach(function (node) { node.style.display = ended ? 'block' : 'none'; });
            if (ended) return;
            const pad = function (value) { return String(value).padStart(2, '0'); };
            const values = [Math.floor(distance / 86400000), Math.floor((distance % 86400000) / 3600000), Math.floor((distance % 3600000) / 60000), Math.floor((distance % 60000) / 1000)];
            ['.js-days', '.js-hours', '.js-minutes', '.js-seconds'].forEach(function (selector, index) {
                document.querySelectorAll(selector).forEach(function (node) { node.textContent = pad(values[index]); });
            });
        }
        tickCountdown();
        window.setInterval(tickCountdown, 1000);
    @endif

    document.querySelectorAll('[data-copy]').forEach(function (button) {
        button.addEventListener('click', function () {
            const value = button.getAttribute('data-copy');
            const original = button.innerHTML;
            const done = function () { button.innerHTML = '<i class="fas fa-check"></i> Tersalin'; window.setTimeout(function () { button.innerHTML = original; }, 1800); };
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(value).then(done).catch(done);
            } else {
                const input = document.createElement('textarea');
                input.value = value; input.style.position = 'fixed'; input.style.opacity = '0'; document.body.appendChild(input); input.select(); document.execCommand('copy'); document.body.removeChild(input); done();
            }
        });
    });
</script>

@include('invitation-templates.partials.aqiqah-nav')
</body>
</html>
