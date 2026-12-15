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
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --night: #07142c;
            --night-2: #0c1f42;
            --night-3: #132b58;
            --sky: #9dc3ef;
            --gold: #e8c56b;
            --gold-light: #f6e7bd;
            --cream: #f7f3e8;
            --muted: #a8b6d1;
            --line: rgba(232, 197, 107, .28);
            --serif: 'Cormorant Garamond', Georgia, serif;
            --display: 'Cinzel', Georgia, serif;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { font-family: var(--serif); background: var(--night); color: var(--cream); line-height: 1.75; overflow-x: hidden; }
        body.locked { overflow: hidden; }
        body::before {
            content: ''; position: fixed; inset: 0; z-index: 0; pointer-events: none;
            background:
                radial-gradient(ellipse at 20% 12%, rgba(64, 110, 190, .35), transparent 46%),
                radial-gradient(ellipse at 82% 70%, rgba(232, 197, 107, .1), transparent 42%),
                url('{{ asset('assets/img/themes/aqiqah/stars.svg') }}') repeat;
            background-size: auto, auto, 180px 180px;
            opacity: .95;
            animation: starsDrift 80s linear infinite;
        }
        @keyframes starsDrift { to { background-position: 0 0, 0 0, 180px 360px; } }
        img { display: block; max-width: 100%; }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }

        /* Cover */
        .cover {
            position: fixed; inset: 0; z-index: 9999;
            display: flex; align-items: center; justify-content: center; padding: 18px; overflow: hidden;
            background:
                @if($coverPhoto) linear-gradient(180deg, rgba(5, 14, 34, .82), rgba(5, 14, 34, .95)), url('{{ $coverPhoto }}') center / cover no-repeat, @endif
                radial-gradient(ellipse at 50% 26%, rgba(96, 150, 230, .28), transparent 46%),
                linear-gradient(180deg, #07142c 0%, #0c2148 60%, #081731 100%);
            transition: transform .9s cubic-bezier(.77, 0, .18, 1) .35s, opacity .7s ease .35s;
        }
        .cover.is-open { transform: translateY(-100%); opacity: 0; pointer-events: none; }
        .cover-stars {
            position: absolute; inset: 0; pointer-events: none;
            background: url('{{ asset('assets/img/themes/aqiqah/stars.svg') }}') repeat;
            background-size: 180px 180px;
            opacity: .8;
            animation: starsPulse 6s ease-in-out infinite;
        }
        @keyframes starsPulse { 50% { opacity: .45; } }
        .cover-moon { position: absolute; top: 3%; right: 6%; width: min(170px, 38vw); opacity: .9; pointer-events: none; filter: drop-shadow(0 0 24px rgba(232, 197, 107, .35)); animation: moonFloat 9s ease-in-out infinite; }
        @keyframes moonFloat { 50% { transform: translateY(8px) rotate(-4deg); } }
        .shooting-star { position: absolute; top: 18%; left: -20%; width: 140px; height: 1px; background: linear-gradient(90deg, transparent, var(--gold-light)); opacity: 0; animation: shoot 7s ease-in infinite; }
        .shooting-star.two { top: 34%; animation-delay: 3.4s; }
        @keyframes shoot { 0%, 70% { opacity: 0; transform: translate(0, 0) rotate(18deg); } 75% { opacity: .9; } 100% { opacity: 0; transform: translate(130vw, 42vh) rotate(18deg); } }
        .twinkle { position: absolute; width: 3px; height: 3px; border-radius: 50%; background: var(--gold-light); box-shadow: 0 0 10px rgba(246, 231, 189, .8); animation: twinkle var(--d) ease-in-out infinite; animation-delay: var(--delay); opacity: .6; left: var(--x); top: var(--y); }
        @keyframes twinkle { 50% { opacity: 1; transform: scale(1.5); } }
        .cover-card {
            position: relative; z-index: 3; width: min(430px, 100%); max-height: calc(100vh - 32px);
            padding: 28px 24px 24px; text-align: center;
            border: 1px solid var(--line); border-radius: 26px;
            background: rgba(7, 20, 44, .66); backdrop-filter: blur(6px);
            box-shadow: 0 0 0 6px rgba(232, 197, 107, .06), 0 24px 60px rgba(0, 0, 0, .35);
            animation: coverIn 1.1s cubic-bezier(.2, .7, .2, 1) both;
            transition: transform .7s ease, opacity .55s ease;
        }
        .cover.is-open .cover-card { transform: scale(.96) translateY(-18px); opacity: 0; }
        @keyframes coverIn { from { opacity: 0; transform: translateY(18px) scale(.95); } to { opacity: 1; transform: none; } }
        .cover-star-icon { color: var(--gold); font-size: 1.1rem; margin-bottom: 4px; animation: starGlow 3s ease-in-out infinite; }
        @keyframes starGlow { 50% { text-shadow: 0 0 18px rgba(232, 197, 107, .8); } }
        .cover-kicker { font-size: .58rem; letter-spacing: .28em; text-transform: uppercase; color: var(--gold); }
        .cover-title { font-family: var(--display); font-size: .95rem; letter-spacing: .12em; text-transform: uppercase; color: var(--sky); margin-top: 2px; }
        .cover-photo {
            width: min(150px, 44vw); aspect-ratio: 1; margin: 14px auto 12px; border-radius: 50%;
            border: 1px solid var(--gold); padding: 6px; position: relative; display: grid; place-items: center;
        }
        .cover-photo::before { content: ''; position: absolute; inset: -8px; border-radius: 50%; border: 1px dashed rgba(232, 197, 107, .35); animation: spinSlow 40s linear infinite; }
        @keyframes spinSlow { to { transform: rotate(360deg); } }
        .cover-photo-inner { width: 100%; height: 100%; border-radius: 50%; overflow: hidden; display: grid; place-items: center; background: radial-gradient(circle at 30% 25%, #24457f, #0b1d3e); }
        .cover-photo-inner img { width: 100%; height: 100%; object-fit: cover; }
        .cover-photo .monogram { font-family: var(--display); font-size: 2.3rem; color: var(--gold-light); }
        .cover-names { font-family: var(--display); font-size: clamp(1.7rem, 6.8vw, 2.5rem); font-weight: 700; line-height: 1.12; color: var(--gold-light); text-shadow: 0 0 30px rgba(232, 197, 107, .25); }
        .cover-nick { font-style: italic; color: var(--sky); font-size: 1rem; }
        .cover-event { margin-top: 6px; font-size: .68rem; letter-spacing: .16em; text-transform: uppercase; color: var(--gold); }
        .cover-date { font-size: .78rem; color: var(--cream); margin-top: 2px; }
        .cover-countdown { display: flex; justify-content: center; gap: 7px; margin-top: 13px; }
        .count-box { min-width: 48px; padding: 7px 5px 6px; border: 1px solid var(--line); background: rgba(0, 0, 0, .22); border-radius: 10px; }
        .count-box strong { display: block; font-family: var(--display); font-size: 1.05rem; line-height: 1; color: var(--gold-light); }
        .count-box small { display: block; margin-top: 3px; font-size: .43rem; letter-spacing: .1em; text-transform: uppercase; color: var(--muted); }
        .cover-guest { width: fit-content; max-width: 100%; margin: 13px auto 0; padding: 6px 18px; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); color: var(--muted); font-size: .6rem; letter-spacing: .12em; text-transform: uppercase; }
        .cover-guest strong { display: block; margin-top: 2px; color: var(--cream); font-family: var(--serif); font-size: 1.05rem; letter-spacing: 0; text-transform: none; }
        .open-btn { display: inline-flex; align-items: center; gap: 8px; margin-top: 14px; padding: 10px 24px; border: 1px solid var(--gold); border-radius: 999px; background: linear-gradient(135deg, #f0d27a, #d4af37); color: #10213f; font-size: .62rem; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; cursor: pointer; animation: pulseGold 2.8s ease-in-out infinite; }
        .open-btn:hover { background: var(--gold-light); }
        @keyframes pulseGold { 0%, 100% { box-shadow: 0 0 0 0 rgba(232, 197, 107, .35); } 50% { box-shadow: 0 0 0 11px rgba(232, 197, 107, 0); } }

        /* Page */
        .page { position: relative; z-index: 1; padding: 24px 0 110px; }
        .container { width: min(100% - 32px, 760px); margin: 0 auto; }
        .card {
            position: relative; margin-bottom: 18px; padding: 36px 30px;
            background: rgba(12, 31, 66, .78); border: 1px solid var(--line); border-radius: 22px;
            box-shadow: 0 18px 44px rgba(0, 0, 0, .28); backdrop-filter: blur(6px);
        }
        .card::before { content: ''; position: absolute; inset: 9px; border: 1px solid rgba(232, 197, 107, .13); border-radius: 16px; pointer-events: none; }
        .card > * { position: relative; z-index: 1; }
        .card-head { margin-bottom: 22px; text-align: center; }
        .kicker { font-size: .58rem; font-weight: 600; letter-spacing: .24em; text-transform: uppercase; color: var(--gold); }
        .section-title { margin-top: 4px; font-family: var(--display); font-size: clamp(1.55rem, 5vw, 2.2rem); font-weight: 700; line-height: 1.16; color: var(--cream); }
        .star-divider { display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 10px; color: var(--gold); font-size: .65rem; }
        .star-divider::before, .star-divider::after { content: ''; width: 54px; height: 1px; background: linear-gradient(90deg, transparent, var(--gold)); }
        .star-divider::after { transform: scaleX(-1); }
        .section-text { font-size: .94rem; line-height: 1.85; color: var(--muted); text-align: center; }
        .quote { text-align: center; padding: 10px 0 12px; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); }
        .quote p { font-size: 1.05rem; font-style: italic; line-height: 1.8; color: var(--cream); }
        .quote-ref { margin-top: 8px; font-size: .62rem; letter-spacing: .14em; color: var(--gold); text-transform: uppercase; }
        .greeting { margin-top: 20px; font-family: var(--display); font-size: 1.08rem; color: var(--gold-light); text-align: center; }

        /* Events */
        .event-card { text-align: center; padding: 24px 18px; border: 1px solid var(--line); border-radius: 18px; background: rgba(7, 20, 44, .45); }
        .event-icon { width: 46px; height: 46px; margin: 0 auto 10px; display: grid; place-items: center; border-radius: 50%; background: rgba(232, 197, 107, .14); color: var(--gold-light); border: 1px solid var(--line); }
        .event-title { font-family: var(--display); font-size: 1.18rem; color: var(--gold-light); }
        .event-date { margin-top: 4px; color: var(--sky); font-size: .8rem; font-weight: 600; letter-spacing: .04em; }
        .event-time { color: var(--muted); font-size: .85rem; }
        .event-place { margin-top: 10px; color: var(--muted); font-size: .88rem; line-height: 1.7; }
        .event-place strong { display: block; color: var(--cream); font-weight: 600; }
        .btn-gold { display: inline-flex; align-items: center; gap: 6px; margin-top: 12px; padding: 8px 15px; border: 1px solid var(--gold); color: var(--gold-light); font-size: .58rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; border-radius: 999px; }
        .btn-gold:hover { background: var(--gold); color: var(--night); }
        .map-frame { aspect-ratio: 16 / 9; margin-top: 18px; overflow: hidden; border: 1px solid var(--line); border-radius: 16px; }
        .map-frame iframe { width: 100%; height: 100%; border: 0; display: block; filter: saturate(.85); }
        .event-countdown { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; max-width: 460px; margin: 18px auto 0; }
        .event-countdown .count-box { border-color: var(--line); background: rgba(7, 20, 44, .5); }
        .event-countdown .count-box strong { font-size: 1.5rem; }
        .countdown-ended { display: none; text-align: center; margin-top: 14px; font-family: var(--display); color: var(--gold-light); }

        .notes-list { display: grid; gap: 10px; max-width: 560px; margin: 0 auto; }
        .note-item { display: flex; align-items: center; gap: 10px; padding: 10px 14px; border: 1px solid var(--line); border-radius: 12px; background: rgba(7, 20, 44, .35); font-size: .88rem; color: var(--muted); }
        .note-item i { color: var(--gold); font-size: .6rem; }

        /* Baby */
        .baby-card { display: grid; grid-template-columns: 200px 1fr; gap: 24px; align-items: center; }
        .baby-photo {
            width: 100%; aspect-ratio: 1; border-radius: 50%; overflow: hidden; position: relative;
            border: 1px solid var(--gold); padding: 7px; display: grid; place-items: center;
        }
        .baby-photo::before { content: ''; position: absolute; inset: -9px; border-radius: 50%; border: 1px dashed rgba(232, 197, 107, .3); }
        .baby-photo-inner { width: 100%; height: 100%; border-radius: 50%; overflow: hidden; display: grid; place-items: center; background: radial-gradient(circle at 35% 25%, #274a86, #0a1d3e); }
        .baby-photo-inner img { width: 100%; height: 100%; object-fit: cover; }
        .baby-photo .monogram { font-family: var(--display); font-size: 3rem; color: var(--gold-light); }
        .baby-name { font-family: var(--display); font-size: clamp(1.5rem, 4.6vw, 2.05rem); color: var(--gold-light); line-height: 1.15; }
        .baby-nick { font-style: italic; color: var(--sky); font-size: 1.02rem; }
        .baby-order { color: var(--muted); font-size: .87rem; margin-top: 8px; }
        .baby-order strong { color: var(--cream); font-weight: 600; }
        .baby-meta { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 12px; }
        .baby-meta span { padding: 5px 12px; border: 1px solid var(--line); border-radius: 999px; font-size: .72rem; color: var(--sky); background: rgba(7, 20, 44, .4); }
        .meaning-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-top: 22px; }
        .meaning-box { padding: 18px; border: 1px solid var(--line); border-radius: 14px; background: rgba(7, 20, 44, .38); }
        .meaning-box h3 { font-family: var(--display); font-size: .92rem; color: var(--gold-light); margin-bottom: 6px; }
        .meaning-box p { font-size: .86rem; line-height: 1.75; color: var(--muted); }

        /* Gallery */
        .gallery-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; }
        .gallery-item { aspect-ratio: 1; overflow: hidden; border-radius: 14px; border: 1px solid var(--line); }
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s ease; }
        .gallery-item:hover img { transform: scale(1.05); }

        /* Gift */
        .gift-card { max-width: 420px; margin: 0 auto; padding: 22px 18px; text-align: center; border: 1px solid var(--line); border-radius: 18px; background: rgba(7, 20, 44, .45); }
        .gift-note { text-align: center; color: var(--muted); font-size: .88rem; margin-bottom: 12px; }
        .gift-bank { font-family: var(--display); font-size: 1rem; color: var(--gold-light); }
        .gift-number { margin: 4px 0 2px; font-size: 1.25rem; color: var(--cream); overflow-wrap: anywhere; }
        .gift-owner { color: var(--muted); font-size: .78rem; }
        .copy-btn { margin-top: 10px; padding: 7px 14px; border: 1px solid var(--gold); background: transparent; color: var(--gold-light); font-size: .58rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; cursor: pointer; border-radius: 999px; }
        .copy-btn:hover { background: var(--gold); color: var(--night); }

        /* RSVP */
        .field { display: flex; flex-direction: column; gap: 4px; margin-bottom: 10px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .field label { color: var(--gold); font-size: .58rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; }
        .field input, .field select, .field textarea { width: 100%; padding: 10px 12px; border: 1px solid var(--line); background: rgba(7, 20, 44, .55); color: var(--cream); font-size: .88rem; outline: none; border-radius: 10px; }
        .field input::placeholder, .field textarea::placeholder { color: rgba(168, 182, 209, .55); }
        .field input:focus, .field select:focus, .field textarea:focus { border-color: var(--gold); }
        .field textarea { min-height: 92px; resize: vertical; }
        .field select option { background: var(--night-2); color: var(--cream); }
        .submit-btn { width: 100%; padding: 11px 14px; border: 1px solid var(--gold); background: linear-gradient(135deg, #f0d27a, #d4af37); color: #10213f; font-size: .62rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; cursor: pointer; border-radius: 10px; }
        .submit-btn:hover { background: var(--gold-light); }
        .alert { margin-bottom: 12px; padding: 10px 12px; border: 1px solid var(--line); color: var(--gold-light); font-size: .82rem; background: rgba(7, 20, 44, .5); border-radius: 10px; }
        .alert ul { margin: 0; padding-left: 16px; }
        .wishes { display: grid; gap: 8px; max-height: 340px; margin-top: 16px; overflow-y: auto; }
        .wish { padding: 11px 13px; border-left: 2px solid var(--gold); background: rgba(7, 20, 44, .45); border-radius: 0 10px 10px 0; }
        .wish-author { color: var(--gold-light); font-weight: 600; font-size: .82rem; }
        .wish-text { color: var(--muted); font-size: .8rem; overflow-wrap: anywhere; }

        .closing { text-align: center; }
        .closing-names { font-family: var(--display); font-size: clamp(1.5rem, 5vw, 2.1rem); color: var(--gold-light); margin-top: 4px; }
        .closing-note { max-width: 540px; margin: 10px auto 0; color: var(--muted); font-size: .88rem; }
        .closing-salam { margin-top: 14px; color: var(--gold-light); font-size: .82rem; }
        .credit { margin-top: 18px; font-size: .52rem; letter-spacing: .16em; text-transform: uppercase; color: rgba(247, 243, 232, .35); }

        .aq-music-btn { position: fixed; right: 18px; bottom: 24px; z-index: 950; display: grid; place-items: center; width: 44px; height: 44px; border: 1px solid var(--line); border-radius: 50%; background: rgba(7, 20, 44, .92); color: var(--gold-light); cursor: pointer; box-shadow: 0 8px 20px rgba(0, 0, 0, .35); }
        .aq-music-btn.playing i { animation: spin 4s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        @media (max-width: 768px) {
            .container { width: min(100% - 20px, 760px); }
            .card { padding: 28px 18px; }
            .form-row { grid-template-columns: 1fr; gap: 0; }
            .baby-card { grid-template-columns: 1fr; text-align: center; }
            .baby-photo { width: min(180px, 54vw); margin: 0 auto; }
            .baby-meta { justify-content: center; }
            .meaning-grid { grid-template-columns: 1fr; }
            .cover-card { padding: 22px 16px 18px; }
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
            body::before, .cover-stars, .cover-moon, .twinkle, .shooting-star, .cover-photo::before, .cover-card, .open-btn, .aq-music-btn.playing i, .gallery-item img { animation: none !important; transition: none !important; }
            .motion-reveal { opacity: 1 !important; transform: none !important; }
        }
    </style>
</head>
<body class="locked">

<section class="cover" id="cover">
    <div class="cover-stars"></div>
    <img class="cover-moon" src="{{ asset('assets/img/themes/aqiqah/moon.svg') }}" alt="" aria-hidden="true">
    <span class="shooting-star"></span>
    <span class="shooting-star two"></span>
    <div aria-hidden="true">
        @for($i = 0; $i < 18; $i++)
            <span class="twinkle" style="--x:{{ 5 + ($i * 17) % 90 }}%; --y:{{ 6 + ($i * 23) % 86 }}%; --d:{{ 3 + ($i % 4) }}s; --delay:-{{ $i % 5 }}s"></span>
        @endfor
    </div>

    <div class="cover-card">
        <div class="cover-star-icon"><i class="fas fa-star"></i></div>
        <p class="cover-kicker">Undangan</p>
        <p class="cover-title">{{ $invitation->event_title }}</p>
        <div class="cover-photo">
            <div class="cover-photo-inner">
                @if($babyPhoto)
                    <img src="{{ $babyPhoto }}" alt="Foto {{ $invitation->baby_name }}">
                @else
                    <span class="monogram">{{ $initial }}</span>
                @endif
            </div>
        </div>
        <h1 class="cover-names">{{ $invitation->baby_name }}</h1>
        @if($invitation->baby_nickname)<p class="cover-nick">{{ $invitation->baby_nickname }}</p>@endif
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
                <h2 class="section-title">Selamat Datang</h2>
                <div class="star-divider"><i class="fas fa-star"></i></div>
            </div>
            <div class="quote">
                @if($invitation->opening_quote)
                    <p>{!! nl2br(e($invitation->opening_quote)) !!}</p>
                @else
                    <p>“Ya Tuhan kami, anugerahkanlah kepada kami pasangan kami dan keturunan kami sebagai penyenang hati, dan jadikanlah kami pemimpin bagi orang-orang yang bertakwa.”</p>
                    <p class="quote-ref">QS. Al-Furqan: 74</p>
                @endif
            </div>
            <p class="greeting">Assalamu’alaikum Warahmatullahi Wabarakatuh</p>
            <p class="section-text" style="margin-top:8px">Dengan penuh rasa syukur atas karunia Allah SWT, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri {{ strtolower($invitation->event_title) }} buah hati kami, {{ $invitation->baby_name }}.</p>
        </section>

        <section class="card" id="events">
            <div class="card-head">
                <p class="kicker">Insya Allah Dilaksanakan Pada</p>
                <h2 class="section-title">Waktu &amp; Tempat</h2>
                <div class="star-divider"><i class="fas fa-star"></i></div>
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
                <div class="event-countdown countdown">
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
                    <div class="star-divider"><i class="fas fa-star"></i></div>
                </div>
                <div class="notes-list">
                    @foreach($notes as $note)
                        <div class="note-item"><i class="fas fa-star"></i><span>{{ $note }}</span></div>
                    @endforeach
                </div>
            </section>
        @endif

        <section class="card" id="baby">
            <div class="card-head">
                <p class="kicker">Bintang Kecil Kami</p>
                <h2 class="section-title">Buah Hati</h2>
                <div class="star-divider"><i class="fas fa-star"></i></div>
            </div>
            <div class="baby-card">
                <div class="baby-photo">
                    <div class="baby-photo-inner">
                        @if($babyPhoto)
                            <img src="{{ $babyPhoto }}" alt="Foto {{ $invitation->baby_name }}">
                        @else
                            <span class="monogram">{{ $initial }}</span>
                        @endif
                    </div>
                </div>
                <div>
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
                </div>
            </div>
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

        @if(count($gallery))
            <section class="card" id="gallery">
                <div class="card-head">
                    <p class="kicker">Momen Kecil</p>
                    <h2 class="section-title">Galeri</h2>
                    <div class="star-divider"><i class="fas fa-star"></i></div>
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
                <p class="kicker">Konfirmasi &amp; Doa</p>
                <h2 class="section-title">Ucapan untuk Si Kecil</h2>
                <div class="star-divider"><i class="fas fa-star"></i></div>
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

        @if($hasGift)
            <section class="gift-card" id="gift" style="margin-bottom:18px">
                <p class="kicker">Tanda Kasih</p>
                <h2 class="section-title" style="margin-bottom:10px">Amplop Digital</h2>
                <p class="gift-note">Doa restu Anda adalah hadiah terindah. Bila berkenan memberi tanda kasih, dapat melalui:</p>
                <p class="gift-bank">{{ $invitation->bank_name ?? 'Rekening' }}</p>
                <p class="gift-number">{{ $invitation->bank_account_number ?? '-' }}</p>
                <p class="gift-owner">{{ $invitation->bank_account_name ?? $invitation->baby_name }}</p>
                @if($invitation->bank_account_number)
                    <button type="button" class="copy-btn" data-copy="{{ $invitation->bank_account_number }}"><i class="fas fa-copy"></i> Salin Nomor</button>
                @endif
            </section>
        @endif

        <section class="card closing">
            <div class="card-head">
                <p class="kicker">Terima Kasih</p>
                <h2 class="section-title">Jazakumullahu Khairan</h2>
                <div class="star-divider"><i class="fas fa-star"></i></div>
            </div>
            <p class="closing-note">Terima kasih atas kehadiran, doa, dan restu yang diberikan untuk buah hati kami. Semoga Allah membalas kebaikan Anda semua.</p>
            <p class="closing-names">{{ $invitation->father_name ?: 'Kami' }} &amp; {{ $invitation->mother_name ?: 'Keluarga' }}</p>
            <p class="closing-salam">Wassalamu’alaikum Warahmatullahi Wabarakatuh</p>
            <p class="credit">Bintang Kecil · Weddintation</p>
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
