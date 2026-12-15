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
    $notes = preg_split('/\r\n|\r|\n/', trim((string) $invitation->event_notes)) ?: [];
    $notes = array_values(array_filter($notes));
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
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --cream: #fbf7ec;
            --cream-2: #f2ead8;
            --emerald: #0f5132;
            --emerald-2: #0a3b24;
            --emerald-3: #1b6b4a;
            --gold: #c8a45c;
            --gold-light: #e6c887;
            --ink: #17352a;
            --muted: #6f7d73;
            --line: rgba(200, 164, 92, .38);
            --serif: 'Cormorant Garamond', Georgia, serif;
            --display: 'Cinzel', Georgia, serif;
            --arabic: 'Amiri', serif;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { font-family: var(--serif); background: var(--cream); color: var(--ink); line-height: 1.75; overflow-x: hidden; }
        body.locked { overflow: hidden; }
        body::before {
            content: '';
            position: fixed; inset: 0; z-index: 0;
            background: url('{{ asset('assets/img/themes/aqiqah/arabesque.svg') }}') repeat;
            background-size: 160px 160px;
            opacity: .12;
            animation: patternDrift 70s linear infinite;
            pointer-events: none;
        }
        @keyframes patternDrift { to { background-position: 320px 320px; } }
        img { display: block; max-width: 100%; }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }

        /* Cover */
        .cover {
            position: fixed; inset: 0; z-index: 9999;
            display: flex; align-items: center; justify-content: center;
            padding: 18px; overflow: hidden;
            background:
                radial-gradient(circle at 50% 28%, rgba(230, 200, 135, .16), transparent 40%),
                linear-gradient(180deg, rgba(8, 40, 24, .82), rgba(8, 40, 24, .96)),
                @if($coverPhoto) url('{{ $coverPhoto }}') center / cover no-repeat, @endif
                url('{{ asset('assets/img/themes/aqiqah/arabesque.svg') }}') var(--emerald-2);
            transition: transform .9s cubic-bezier(.77, 0, .18, 1) .35s, opacity .7s ease .35s;
        }
        @if(! $coverPhoto)
            .cover { background: radial-gradient(circle at 50% 28%, rgba(230, 200, 135, .18), transparent 40%), linear-gradient(180deg, rgba(8, 40, 24, .92), rgba(8, 40, 24, .98)), url('{{ asset('assets/img/themes/aqiqah/arabesque.svg') }}') var(--emerald-2); }
        @endif
        .cover.is-open { transform: translateY(-100%); opacity: 0; pointer-events: none; }
        .cover-moon { position: absolute; top: 4%; left: 50%; transform: translateX(-50%); width: min(150px, 32vw); opacity: .5; pointer-events: none; animation: floatY 9s ease-in-out infinite; }
        .cover-lantern { position: absolute; top: 0; width: min(84px, 18vw); opacity: .65; pointer-events: none; animation: swing 7s ease-in-out infinite; transform-origin: top center; }
        .cover-lantern.left { left: 4%; }
        .cover-lantern.right { right: 4%; animation-delay: -2.5s; }
        @keyframes swing { 0%, 100% { transform: rotate(-2.5deg); } 50% { transform: rotate(2.5deg); } }
        @keyframes floatY { 50% { transform: translate(-50%, 10px); } }
        .gold-dust { position: absolute; inset: 0; z-index: 0; pointer-events: none; overflow: hidden; }
        .gold-dust span {
            position: absolute; left: var(--x); top: var(--y); width: 3px; height: 3px; border-radius: 50%;
            background: var(--gold-light); box-shadow: 0 0 9px rgba(230, 200, 135, .7);
            animation: dustFloat var(--d) ease-in-out infinite; animation-delay: var(--delay); opacity: .7;
        }
        @keyframes dustFloat { 0%, 100% { transform: translate3d(0, 0, 0); opacity: .15; } 50% { transform: translate3d(var(--dx), var(--dy), 0); opacity: .95; } }
        .cover-card {
            position: relative; z-index: 3; width: min(430px, 100%); max-height: calc(100vh - 32px);
            padding: 26px 24px 24px; text-align: center;
            border-radius: 220px 220px 14px 14px;
            border: 1px solid var(--line);
            outline: 1px solid rgba(200, 164, 92, .22);
            outline-offset: 7px;
            background: linear-gradient(180deg, rgba(10, 59, 36, .82), rgba(10, 59, 36, .94));
            backdrop-filter: blur(4px);
            animation: coverIn 1.1s cubic-bezier(.2, .7, .2, 1) both;
            transition: transform .7s ease, opacity .55s ease;
            overflow: hidden;
        }
        .cover.is-open .cover-card { transform: scale(.96) translateY(-18px); opacity: 0; }
        @keyframes coverIn { from { opacity: 0; transform: scale(.92) translateY(14px); } to { opacity: 1; transform: none; } }
        .cover-ornament { width: 46px; height: 46px; margin: 0 auto 8px; display: grid; place-items: center; border: 1px solid var(--line); border-radius: 50%; color: var(--gold-light); font-size: 1rem; }
        .cover-kicker { font-size: .58rem; letter-spacing: .28em; text-transform: uppercase; color: var(--gold); }
        .cover-bismillah { font-family: var(--arabic); font-size: 1.15rem; color: var(--gold-light); margin: 4px 0 8px; }
        .cover-photo {
            width: min(150px, 44vw); aspect-ratio: 1; margin: 0 auto 10px; border-radius: 50%;
            overflow: hidden; border: 2px solid var(--gold); box-shadow: 0 0 0 5px rgba(200, 164, 92, .15);
            display: grid; place-items: center; background: rgba(200, 164, 92, .12);
        }
        .cover-photo img { width: 100%; height: 100%; object-fit: cover; }
        .cover-photo .monogram { font-family: var(--display); font-size: 2.2rem; color: var(--gold-light); }
        .cover-names { font-family: var(--display); font-size: clamp(1.55rem, 6.4vw, 2.3rem); font-weight: 700; line-height: 1.15; color: var(--cream); margin: 4px 0 2px; }
        .cover-nickname { font-style: italic; color: var(--gold-light); font-size: .95rem; }
        .cover-event { margin-top: 6px; font-size: .68rem; letter-spacing: .16em; text-transform: uppercase; color: var(--gold); }
        .cover-date { font-size: .78rem; color: var(--cream); letter-spacing: .04em; margin-top: 2px; }
        .cover-countdown { display: flex; justify-content: center; gap: 7px; margin-top: 12px; }
        .count-box { min-width: 48px; padding: 7px 5px 6px; border: 1px solid var(--line); background: rgba(0, 0, 0, .16); border-radius: 8px; }
        .count-box strong { display: block; font-family: var(--display); font-size: 1.05rem; line-height: 1; color: var(--gold-light); }
        .count-box small { display: block; margin-top: 3px; font-size: .43rem; letter-spacing: .1em; text-transform: uppercase; color: rgba(251, 247, 236, .65); }
        .cover-guest { width: fit-content; max-width: 100%; margin: 12px auto 0; padding: 6px 18px; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); color: rgba(251, 247, 236, .65); font-size: .6rem; letter-spacing: .12em; text-transform: uppercase; }
        .cover-guest strong { display: block; margin-top: 2px; color: var(--cream); font-family: var(--serif); font-size: 1.05rem; letter-spacing: 0; text-transform: none; }
        .open-btn {
            display: inline-flex; align-items: center; gap: 8px; margin-top: 14px; padding: 10px 24px;
            border: 1px solid var(--gold); border-radius: 999px; background: var(--gold); color: #0a3b24;
            font-size: .62rem; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; cursor: pointer;
            animation: pulseGold 2.8s ease-in-out infinite;
        }
        .open-btn:hover { background: var(--gold-light); }
        @keyframes pulseGold { 0%, 100% { box-shadow: 0 0 0 0 rgba(200, 164, 92, .34); } 50% { box-shadow: 0 0 0 10px rgba(200, 164, 92, 0); } }

        /* Page */
        .page { position: relative; z-index: 1; padding: 22px 0 110px; }
        .container { width: min(100% - 32px, 760px); margin: 0 auto; }
        .card {
            position: relative; margin-bottom: 18px; padding: 36px 30px;
            background: rgba(255, 253, 247, .94); border: 1px solid var(--line); border-radius: 6px;
            box-shadow: 0 16px 36px rgba(15, 81, 50, .09);
        }
        .card::before { content: ''; position: absolute; inset: 8px; border: 1px solid rgba(200, 164, 92, .22); pointer-events: none; border-radius: 3px; }
        .card::after {
            content: ''; position: absolute; top: 0; left: 50%; transform: translateX(-50%);
            width: 70px; height: 4px; background: linear-gradient(90deg, transparent, var(--gold), transparent);
        }
        .card > * { position: relative; z-index: 1; }
        .card--dark { background: linear-gradient(160deg, var(--emerald-2), #0d4a2e); color: var(--cream); border-color: rgba(200, 164, 92, .45); }
        .card--dark::before { border-color: rgba(230, 200, 135, .18); }
        .card-head { margin-bottom: 22px; text-align: center; }
        .kicker { font-size: .58rem; font-weight: 600; letter-spacing: .24em; text-transform: uppercase; color: #8a6d1f; }
        .card--dark .kicker { color: var(--gold); }
        .section-title { margin-top: 4px; font-family: var(--display); font-size: clamp(1.55rem, 5vw, 2.2rem); font-weight: 700; line-height: 1.16; color: var(--emerald); }
        .card--dark .section-title { color: var(--cream); }
        .gold-divider { width: 96px; height: 18px; margin: 10px auto 0; background: url('{{ asset('assets/img/themes/aqiqah/arabesque.svg') }}') center / 90px 90px; opacity: .65; }
        .section-text { font-size: .93rem; line-height: 1.85; color: #5e6f64; text-align: center; }
        .quote { text-align: center; padding: 8px 0 12px; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); }
        .quote-arabic { font-family: var(--arabic); font-size: 1.25rem; color: var(--emerald); line-height: 2; direction: rtl; margin-bottom: 6px; }
        .quote p { font-size: 1.02rem; font-style: italic; line-height: 1.8; color: #4f6256; }
        .quote-ref { margin-top: 8px; font-size: .62rem; letter-spacing: .14em; color: #8a6d1f; text-transform: uppercase; }
        .greeting { margin-top: 20px; font-family: var(--display); font-size: 1.1rem; color: var(--emerald); text-align: center; }
        .parents-line { text-align: center; margin-top: 10px; color: #5e6f64; font-size: .9rem; }

        /* Baby */
        .baby-photo {
            width: min(190px, 55vw); aspect-ratio: 3 / 4; margin: 0 auto 16px; overflow: hidden;
            border-radius: 999px 999px 14px 14px; border: 4px solid var(--cream-2);
            box-shadow: 0 0 0 1px var(--gold), 0 14px 28px rgba(15, 81, 50, .16);
            background: linear-gradient(160deg, #e7f0e8, #f5eedb); display: grid; place-items: center;
            position: relative;
        }
        .baby-photo img { width: 100%; height: 100%; object-fit: cover; }
        .baby-photo .monogram { font-family: var(--display); font-size: 3.4rem; color: var(--emerald-3); }
        .baby-photo .baby-star { position: absolute; bottom: 10px; right: 12px; color: var(--gold); font-size: .9rem; }
        .baby-name { text-align: center; font-family: var(--display); font-size: clamp(1.6rem, 5.5vw, 2.3rem); color: var(--emerald); line-height: 1.15; }
        .baby-nick { text-align: center; font-style: italic; color: #8a6d1f; font-size: 1.05rem; margin-top: 2px; }
        .baby-order { text-align: center; color: #5e6f64; font-size: .88rem; margin-top: 8px; }
        .baby-order strong { color: var(--emerald); font-weight: 600; }
        .baby-meta { display: flex; justify-content: center; gap: 10px; flex-wrap: wrap; margin-top: 14px; }
        .baby-meta span { padding: 6px 14px; border: 1px solid var(--line); border-radius: 999px; font-size: .74rem; color: #53685a; background: rgba(255, 255, 255, .5); }
        .meaning-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-top: 22px; }
        .meaning-box { padding: 18px; border: 1px solid var(--line); border-radius: 6px; background: rgba(242, 234, 216, .45); }
        .meaning-box h3 { font-family: var(--display); font-size: .95rem; color: var(--emerald); margin-bottom: 6px; }
        .meaning-box p { font-size: .86rem; line-height: 1.75; color: #5e6f64; }

        /* Events */
        .event-card { text-align: center; padding: 24px 18px; border: 1px solid var(--line); border-radius: 6px; background: rgba(255, 255, 255, .55); }
        .event-icon { width: 46px; height: 46px; margin: 0 auto 10px; display: grid; place-items: center; border-radius: 50%; background: var(--emerald); color: var(--gold-light); }
        .event-title { font-family: var(--display); font-size: 1.2rem; color: var(--emerald); }
        .event-date { margin-top: 4px; color: #8a6d1f; font-size: .8rem; font-weight: 600; letter-spacing: .04em; }
        .event-time { color: #5e6f64; font-size: .85rem; }
        .event-place { margin-top: 10px; color: #5e6f64; font-size: .88rem; line-height: 1.7; }
        .event-place strong { display: block; color: var(--emerald); font-weight: 600; }
        .btn-gold { display: inline-flex; align-items: center; gap: 6px; margin-top: 12px; padding: 8px 15px; border: 1px solid #8a6d1f; color: #8a6d1f; font-size: .58rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; border-radius: 999px; }
        .btn-gold:hover { background: var(--gold); color: var(--emerald-2); }
        .map-frame { aspect-ratio: 16 / 9; margin-top: 18px; overflow: hidden; border: 4px solid var(--cream-2); border-radius: 6px; box-shadow: 0 0 0 1px var(--line); }
        .map-frame iframe { width: 100%; height: 100%; border: 0; display: block; }
        .countdown { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; max-width: 460px; margin: 16px auto 0; }
        .countdown .count-box { border-color: var(--line); background: rgba(255, 255, 255, .6); }
        .countdown .count-box strong { color: var(--emerald); font-size: 1.5rem; }
        .countdown .count-box small { color: #7d8c82; }
        .countdown-ended { display: none; text-align: center; margin-top: 14px; font-family: var(--display); color: #8a6d1f; }

        /* Notes */
        .notes-list { display: grid; gap: 10px; max-width: 560px; margin: 0 auto; }
        .note-item { display: flex; align-items: center; gap: 10px; padding: 10px 14px; border: 1px solid var(--line); border-radius: 6px; background: rgba(255, 255, 255, .5); font-size: .88rem; color: #53685a; }
        .note-item i { color: var(--gold); font-size: .7rem; }

        /* Gallery */
        .gallery-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; }
        .gallery-item { aspect-ratio: 1; overflow: hidden; border: 3px solid var(--cream-2); border-radius: 4px; box-shadow: 0 0 0 1px var(--line); }
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s ease; }
        .gallery-item:hover img { transform: scale(1.05); }

        /* Gift */
        .gift-note { text-align: center; color: #5e6f64; font-size: .88rem; margin-bottom: 16px; }
        .gift-card { max-width: 420px; margin: 0 auto; padding: 22px 18px; text-align: center; border: 1px solid var(--line); background: var(--cream-2); border-radius: 6px; }
        .gift-bank { font-family: var(--display); font-size: 1rem; color: var(--emerald); }
        .gift-number { margin: 4px 0 2px; font-size: 1.25rem; color: var(--emerald); overflow-wrap: anywhere; }
        .gift-owner { color: #5e6f64; font-size: .78rem; }
        .copy-btn { margin-top: 10px; padding: 7px 14px; border: 1px solid #8a6d1f; background: transparent; color: #8a6d1f; font-size: .58rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; cursor: pointer; border-radius: 999px; }
        .copy-btn:hover { background: var(--gold); color: var(--emerald-2); }

        /* RSVP */
        .field { display: flex; flex-direction: column; gap: 4px; margin-bottom: 10px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .field label { color: #8a6d1f; font-size: .58rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; }
        .field input, .field select, .field textarea { width: 100%; padding: 10px 12px; border: 1px solid var(--line); background: #fffdf7; color: var(--emerald); font-size: .88rem; outline: none; border-radius: 4px; }
        .field input:focus, .field select:focus, .field textarea:focus { border-color: var(--gold); }
        .field textarea { min-height: 92px; resize: vertical; }
        .submit-btn { width: 100%; padding: 11px 14px; border: 1px solid var(--emerald); background: var(--emerald); color: var(--cream); font-size: .62rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; cursor: pointer; border-radius: 4px; }
        .submit-btn:hover { background: var(--emerald-3); }
        .alert { margin-bottom: 12px; padding: 10px 12px; border: 1px solid var(--line); color: #8a6d1f; font-size: .82rem; background: rgba(255, 255, 255, .6); border-radius: 4px; }
        .alert ul { margin: 0; padding-left: 16px; }
        .wishes { display: grid; gap: 8px; max-height: 340px; margin-top: 16px; overflow-y: auto; }
        .wish { padding: 11px 13px; border-left: 2px solid var(--gold); background: var(--cream-2); border-radius: 0 4px 4px 0; }
        .wish-author { color: var(--emerald); font-weight: 600; font-size: .82rem; }
        .wish-text { color: #5e6f64; font-size: .8rem; overflow-wrap: anywhere; }

        .closing { text-align: center; }
        .closing-names { font-family: var(--display); font-size: clamp(1.5rem, 5vw, 2.1rem); color: var(--gold-light); margin-top: 4px; }
        .closing-note { max-width: 540px; margin: 10px auto 0; color: rgba(251, 247, 236, .75); font-size: .88rem; }
        .closing-salam { margin-top: 14px; color: var(--gold-light); font-size: .82rem; }
        .credit { margin-top: 18px; font-size: .52rem; letter-spacing: .16em; text-transform: uppercase; color: rgba(251, 247, 236, .38); }

        .aq-music-btn { position: fixed; right: 18px; bottom: 24px; z-index: 950; display: grid; place-items: center; width: 44px; height: 44px; border: 1px solid var(--line); border-radius: 50%; background: var(--emerald-2); color: var(--gold-light); cursor: pointer; box-shadow: 0 8px 20px rgba(0, 0, 0, .25); }
        .aq-music-btn.playing i { animation: spin 4s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        @media (max-width: 768px) {
            .container { width: min(100% - 20px, 760px); }
            .card { padding: 28px 18px; }
            .form-row { grid-template-columns: 1fr; gap: 0; }
            .meaning-grid { grid-template-columns: 1fr; }
            .cover-card { padding: 22px 16px 18px; }
            .cover-lantern { opacity: .4; }
        }
        @media (max-width: 420px) {
            .cover-names { font-size: 1.55rem; }
            .cover-countdown { gap: 4px; }
            .count-box { min-width: 40px; padding: 6px 3px 5px; }
            .count-box strong { font-size: .9rem; }
            .count-box small { font-size: .38rem; }
            .gallery-grid { gap: 5px; }
        }
        @media (prefers-reduced-motion: reduce) {
            body::before, .cover-card, .cover-moon, .cover-lantern, .gold-dust span, .open-btn, .aq-music-btn.playing i, .gallery-item img { animation: none !important; transition: none !important; }
            .aq-motion-reveal, .motion-reveal { opacity: 1 !important; transform: none !important; }
        }
    </style>
</head>
<body class="locked">

<section class="cover" id="cover">
    <img class="cover-moon" src="{{ asset('assets/img/themes/aqiqah/moon.svg') }}" alt="" aria-hidden="true">
    <img class="cover-lantern left" src="{{ asset('assets/img/themes/aqiqah/lantern.svg') }}" alt="" aria-hidden="true">
    <img class="cover-lantern right" src="{{ asset('assets/img/themes/aqiqah/lantern.svg') }}" alt="" aria-hidden="true">
    <div class="gold-dust" aria-hidden="true">
        @for($i = 0; $i < 16; $i++)
            <span style="--x:{{ 6 + ($i * 19) % 88 }}%; --y:{{ 8 + ($i * 29) % 82 }}%; --d:{{ 5 + ($i % 5) }}s; --delay:-{{ $i % 6 }}s; --dx:{{ ($i % 2 ? 1 : -1) * (6 + ($i % 4) * 3) }}px; --dy:{{ -10 - ($i % 4) * 5 }}px"></span>
        @endfor
    </div>

    <div class="cover-card">
        <div class="cover-ornament"><i class="fas fa-star"></i></div>
        <p class="cover-kicker">Undangan {{ $invitation->event_title }}</p>
        <p class="cover-bismillah">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</p>
        <div class="cover-photo">
            @if($babyPhoto)
                <img src="{{ $babyPhoto }}" alt="Foto {{ $invitation->baby_name }}">
            @else
                <span class="monogram">{{ $initial }}</span>
            @endif
        </div>
        <h1 class="cover-names">{{ $invitation->baby_name }}</h1>
        @if($invitation->baby_nickname)<p class="cover-nickname">{{ $invitation->baby_nickname }}</p>@endif
        <p class="cover-event">{{ $invitation->event_title }}</p>
        <p class="cover-date">{{ $eventDate }} · {{ $eventTime }} WIB</p>

        <div class="cover-countdown countdown-group">
            <div class="count-box"><strong class="js-days">00</strong><small>Hari</small></div>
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
                <p class="kicker">Bismillahirrahmanirrahim</p>
                <h2 class="section-title">{{ $invitation->event_title }}</h2>
                <div class="gold-divider"></div>
            </div>
            <div class="quote">
                @if($invitation->opening_quote)
                    <p>{!! nl2br(e($invitation->opening_quote)) !!}</p>
                @else
                    <p class="quote-arabic">كُلُّ غُلَامٍ رَهِينَةٌ بِعَقِيقَتِهِ</p>
                    <p>“Setiap anak tergadai dengan aqiqahnya, disembelih untuknya pada hari ketujuh, dicukur rambutnya, dan diberi nama.”</p>
                    <p class="quote-ref">HR. Abu Dawud</p>
                @endif
            </div>
            <p class="greeting">Assalamu’alaikum Warahmatullahi Wabarakatuh</p>
            <p class="section-text" style="margin-top:8px">Dengan memohon rahmat dan ridha Allah SWT, kami bermaksud mengundang Bapak/Ibu/Saudara/i untuk menghadiri {{ strtolower($invitation->event_title) }} buah hati kami.</p>
            @if($invitation->father_name || $invitation->mother_name)
                <p class="parents-line"><strong>{{ $invitation->father_name ?: 'Bapak' }}</strong> &amp; <strong>{{ $invitation->mother_name ?: 'Ibu' }}</strong></p>
            @endif
        </section>

        <section class="card" id="baby">
            <div class="card-head">
                <p class="kicker">Buah Hati Kami</p>
                <h2 class="section-title">Si Kecil</h2>
                <div class="gold-divider"></div>
            </div>
            <div class="baby-photo">
                @if($babyPhoto)
                    <img src="{{ $babyPhoto }}" alt="Foto {{ $invitation->baby_name }}">
                @else
                    <span class="monogram">{{ $initial }}</span>
                    <i class="fas fa-star baby-star"></i>
                @endif
            </div>
            <h3 class="baby-name">{{ $invitation->baby_name }}</h3>
            @if($invitation->baby_nickname)<p class="baby-nick">{{ $invitation->baby_nickname }}</p>@endif
            <p class="baby-order">
                @if($invitation->baby_gender_label || $invitation->child_order_label)
                    {{ $invitation->baby_gender_label ?? 'Ananda' }}@if($invitation->child_order_label) {{ $invitation->child_order_label }}@endif dari
                @else
                    Buah hati dari
                @endif
                <strong>{{ $invitation->father_name ?: 'Bapak' }}</strong> &amp; <strong>{{ $invitation->mother_name ?: 'Ibu' }}</strong>
            </p>
            @if($invitation->baby_birth_date_formatted || $invitation->baby_birth_place)
                <div class="baby-meta">
                    @if($invitation->baby_birth_date_formatted)<span><i class="fas fa-calendar"></i> {{ $invitation->baby_birth_date_formatted }}</span>@endif
                    @if($invitation->baby_birth_place)<span><i class="fas fa-map-marker-alt"></i> {{ $invitation->baby_birth_place }}</span>@endif
                </div>
            @endif
            @if($invitation->name_meaning || $invitation->parents_message)
                <div class="meaning-grid">
                    @if($invitation->name_meaning)
                        <div class="meaning-box">
                            <h3>Arti Nama</h3>
                            <p>{!! nl2br(e($invitation->name_meaning)) !!}</p>
                        </div>
                    @endif
                    @if($invitation->parents_message)
                        <div class="meaning-box">
                            <h3>Doa &amp; Harapan</h3>
                            <p>{!! nl2br(e($invitation->parents_message)) !!}</p>
                        </div>
                    @endif
                </div>
            @endif
        </section>

        <section class="card" id="events">
            <div class="card-head">
                <p class="kicker">Insya Allah Dilaksanakan Pada</p>
                <h2 class="section-title">Waktu &amp; Tempat</h2>
                <div class="gold-divider"></div>
            </div>
            <div class="event-card">
                <div class="event-icon"><i class="fas fa-calendar-days"></i></div>
                <h3 class="event-title">{{ $invitation->event_title }}</h3>
                <p class="event-date">{{ $eventDate }}</p>
                <p class="event-time">{{ $eventTime }} WIB — selesai</p>
                <p class="event-place">
                    <strong>{{ $invitation->venue_name ?? 'Tempat Acara' }}</strong>
                    {{ $invitation->venue_address ?? 'Alamat akan segera diinformasikan' }}
                </p>
                @if($mapUrl)
                    <a class="btn-gold" href="{{ $mapUrl }}" target="_blank" rel="noopener"><i class="fas fa-map-marker-alt"></i> Lihat Lokasi</a>
                @endif
            </div>
            @if($countdownTarget)
                <div class="countdown">
                    <div class="count-box"><strong class="js-days">00</strong><small>Hari</small></div>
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
                    <p class="kicker">Rangkaian Acara</p>
                    <h2 class="section-title">Tasyakuran</h2>
                    <div class="gold-divider"></div>
                </div>
                <div class="notes-list">
                    @foreach($notes as $note)
                        <div class="note-item"><i class="fas fa-star"></i><span>{{ $note }}</span></div>
                    @endforeach
                </div>
            </section>
        @endif

        @if(count($gallery))
            <section class="card" id="gallery">
                <div class="card-head">
                    <p class="kicker">Momen Kecil</p>
                    <h2 class="section-title">Galeri</h2>
                    <div class="gold-divider"></div>
                </div>
                <div class="gallery-grid">
                    @foreach($gallery as $index => $photo)
                        <a class="gallery-item" href="{{ $photo }}" target="_blank" rel="noopener"><img src="{{ $photo }}" alt="Foto {{ $invitation->baby_name }} {{ $index + 1 }}" loading="lazy"></a>
                    @endforeach
                </div>
            </section>
        @endif

        @if($hasGift)
            <section class="gift-card" id="gift" style="margin-bottom:18px">
                <p class="kicker">Tanda Kasih</p>
                <h2 class="section-title" style="margin-bottom:10px">Amplop Digital</h2>
                <p class="gift-note" style="margin-bottom:12px">Doa restu Anda adalah hadiah terindah. Bila berkenan memberi tanda kasih, dapat melalui:</p>
                <p class="gift-bank">{{ $invitation->bank_name ?? 'Rekening' }}</p>
                <p class="gift-number">{{ $invitation->bank_account_number ?? '-' }}</p>
                <p class="gift-owner">{{ $invitation->bank_account_name ?? $invitation->baby_name }}</p>
                @if($invitation->bank_account_number)
                    <button type="button" class="copy-btn" data-copy="{{ $invitation->bank_account_number }}"><i class="fas fa-copy"></i> Salin Nomor</button>
                @endif
            </section>
        @endif

        <section class="card" id="rsvp">
            <div class="card-head">
                <p class="kicker">Konfirmasi &amp; Doa</p>
                <h2 class="section-title">Ucapan untuk Si Kecil</h2>
                <div class="gold-divider"></div>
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
                    <div class="field"><label for="rsvp_status">Kehadiran</label><select id="rsvp_status" name="rsvp_status" required><option value="attending" {{ old('rsvp_status') === 'attending' ? 'selected' : '' }}>Hadir</option><option value="not_attending" {{ old('rsvp_status') === 'not_attending' ? 'selected' : '' }}>Tidak Hadir</option><option value="maybe" {{ old('rsvp_status') === 'maybe' ? 'selected' : '' }}>Mungkin</option></select></div>
                    <div class="field"><label for="attending_count">Jumlah Tamu</label><input id="attending_count" type="number" name="attending_count" value="{{ old('attending_count', 1) }}" min="1" max="10"></div>
                </div>
                <div class="field"><label for="message">Ucapan &amp; Doa</label><textarea id="message" name="message" rows="4" placeholder="Tuliskan doa terbaik untuk si kecil...">{{ old('message') }}</textarea></div>
                <button type="submit" class="submit-btn"><i class="fas fa-paper-plane"></i> Kirim Ucapan &amp; Konfirmasi</button>
            </form>
            @if($wishes->isNotEmpty())
                <div class="wishes">
                    @foreach($wishes as $wish)
                        <article class="wish"><p class="wish-author">{{ $wish->guest_name }}</p><p class="wish-text">{{ $wish->message }}</p></article>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="card card--dark closing">
            <div class="card-head">
                <p class="kicker">Terima Kasih</p>
                <h2 class="section-title">Jazakumullahu Khairan</h2>
                <div class="gold-divider"></div>
            </div>
            <p class="closing-note">Terima kasih atas kehadiran, doa, dan restu yang diberikan untuk buah hati kami. Semoga Allah membalas kebaikan Anda semua.</p>
            <p class="closing-names">{{ $invitation->father_name ?: 'Kami' }} &amp; {{ $invitation->mother_name ?: 'Keluarga' }}</p>
            <p class="closing-salam">Wassalamu’alaikum Warahmatullahi Wabarakatuh</p>
            <p class="credit">Taman Surga · Weddintation</p>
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
