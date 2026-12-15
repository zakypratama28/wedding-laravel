@php
    $guestName = $guestName ?? request('to', request('guest', 'Tamu Undangan'));
    $eventTime = $invitation->event_time ? substr((string) $invitation->event_time, 0, 5) : '10:00';
    $countdownTarget = null;
    if ($invitation->event_date) {
        try { $countdownTarget = $invitation->event_date->copy()->setTimeFromTimeString($eventTime); }
        catch (\Throwable $e) { $countdownTarget = $invitation->event_date->copy()->setTime(10, 0); }
    }
    $mapQuery = trim(implode(' ', array_filter([$invitation->venue_name, $invitation->venue_address])));
    if ($mapQuery === '' && $invitation->venue_map_link && preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $invitation->venue_map_link, $m)) { $mapQuery = $m[1].','.$m[2]; }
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
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --kraft: #e6d2b5;
            --cream: #fbf4e8;
            --paper: #fffaf1;
            --brown: #5a3e2b;
            --ink: #3f2d22;
            --olive: #7d8c5c;
            --terra: #c46a4a;
            --gold: #c8a45c;
            --muted: #857064;
            --line: rgba(90, 62, 43, .18);
            --display: 'Fraunces', Georgia, serif;
            --sans: 'Nunito', 'Segoe UI', sans-serif;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { font-family: var(--sans); background: var(--cream); color: var(--ink); line-height: 1.75; overflow-x: hidden; }
        body.locked { overflow: hidden; }
        body::before { content: ''; position: fixed; inset: 0; z-index: 0; pointer-events: none; background: url('{{ asset('assets/img/themes/aqiqah/kraft-lines.svg') }}') repeat; background-size: 220px 220px; opacity: .55; animation: paperDrift 80s linear infinite; }
        @keyframes paperDrift { to { background-position: 220px 440px; } }
        img { display: block; max-width: 100%; }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }

        /* Cover */
        .cover { position: fixed; inset: 0; z-index: 9999; display: flex; align-items: center; justify-content: center; padding: 18px; overflow: hidden; background: @if($coverPhoto) linear-gradient(180deg, rgba(251, 244, 232, .82), rgba(251, 244, 232, .95)), url('{{ $coverPhoto }}') center / cover no-repeat, @endif linear-gradient(160deg, #f4e7d2 0%, #e9d4b6 55%, #f7eddd 100%); transition: transform .9s cubic-bezier(.77, 0, .18, 1) .35s, opacity .7s ease .35s; }
        .cover.is-open { transform: translateY(-100%); opacity: 0; pointer-events: none; }
        @if(! $coverPhoto)
            .cover { background: linear-gradient(160deg, #f4e7d2 0%, #e9d4b6 55%, #f7eddd 100%), url('{{ asset('assets/img/themes/aqiqah/kraft-lines.svg') }}') repeat; }
        @endif
        .cover-leaf { position: absolute; width: min(170px, 38vw); pointer-events: none; opacity: .85; animation: leafSway 8s ease-in-out infinite; transform-origin: bottom center; }
        .cover-leaf.tl { top: -10px; left: -10px; }
        .cover-leaf.br { bottom: -20px; right: -10px; transform: rotate(180deg); animation-delay: -3s; }
        @keyframes leafSway { 50% { transform: rotate(3deg) translateY(4px); } }
        .cover-leaf.br { animation-name: leafSwayBr; }
        @keyframes leafSwayBr { 50% { transform: rotate(183deg) translateY(4px); } }
        .cover-card { position: relative; z-index: 3; width: min(430px, 100%); max-height: calc(100vh - 34px); padding: 28px 24px 26px; text-align: center; background: rgba(255, 250, 241, .9); border-radius: 8px; box-shadow: 0 22px 55px rgba(90, 62, 43, .22); border: 1px solid rgba(255, 255, 255, .8); animation: coverIn 1.05s ease both; transition: transform .7s ease, opacity .55s ease; }
        .cover-card::before { content: ''; position: absolute; inset: 9px; border: 1px dashed rgba(125, 140, 92, .4); border-radius: 4px; pointer-events: none; }
        .cover.is-open .cover-card { transform: scale(.96) translateY(-18px); opacity: 0; }
        @keyframes coverIn { from { opacity: 0; transform: translateY(18px) scale(.96); } to { opacity: 1; transform: none; } }
        .cover-tape { position: absolute; top: -12px; left: 50%; transform: translateX(-50%) rotate(-2deg); width: 96px; height: 24px; background: rgba(196, 106, 74, .38); box-shadow: 0 2px 4px rgba(0,0,0,.08); }
        .cover-kicker { position: relative; font-size: .64rem; font-weight: 800; letter-spacing: .22em; text-transform: uppercase; color: var(--olive); }
        .cover-photo { position: relative; width: min(170px, 48vw); aspect-ratio: 4 / 5; margin: 14px auto 12px; background: #fff; padding: 8px 8px 22px; box-shadow: 0 12px 24px rgba(90, 62, 43, .2); transform: rotate(-2.5deg); }
        .cover-photo-inner { width: 100%; height: 100%; overflow: hidden; background: linear-gradient(145deg, #efe2cb, #d9c3a2); display: grid; place-items: center; }
        .cover-photo img { width: 100%; height: 100%; object-fit: cover; }
        .cover-photo .monogram { font-family: var(--display); font-size: 2.7rem; color: var(--brown); }
        .cover-title { font-family: var(--display); font-size: .82rem; font-weight: 600; color: var(--terra); letter-spacing: .1em; text-transform: uppercase; }
        .cover-names { font-family: var(--display); font-size: clamp(1.65rem, 6.6vw, 2.45rem); font-weight: 700; line-height: 1.12; color: var(--ink); margin: 2px 0; }
        .cover-nick { font-family: var(--display); font-style: italic; color: var(--muted); font-size: 1rem; }
        .cover-date { font-size: .8rem; font-weight: 700; color: var(--brown); margin-top: 4px; }
        .cover-countdown { display: flex; justify-content: center; gap: 7px; margin-top: 12px; }
        .count-box { min-width: 48px; padding: 7px 5px 6px; border-radius: 8px; background: var(--paper); border: 1px solid var(--line); }
        .count-box strong { display: block; font-family: var(--display); font-size: 1.05rem; line-height: 1; color: var(--terra); }
        .count-box small { display: block; margin-top: 3px; font-size: .43rem; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; color: var(--muted); }
        .cover-guest { width: fit-content; max-width: 100%; margin: 12px auto 0; padding: 6px 18px; border-top: 1px dashed var(--line); border-bottom: 1px dashed var(--line); color: var(--muted); font-size: .6rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
        .cover-guest strong { display: block; margin-top: 2px; color: var(--ink); font-family: var(--display); font-size: 1.08rem; letter-spacing: 0; text-transform: none; }
        .open-btn { display: inline-flex; align-items: center; gap: 8px; margin-top: 13px; padding: 11px 24px; border: none; border-radius: 999px; background: var(--olive); color: #fff; font-size: .64rem; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; cursor: pointer; box-shadow: 0 9px 20px rgba(125, 140, 92, .35); animation: pulseOlive 2.8s ease-in-out infinite; }
        .open-btn:hover { background: #6c7a4f; }
        @keyframes pulseOlive { 0%, 100% { box-shadow: 0 9px 20px rgba(125, 140, 92, .35), 0 0 0 0 rgba(125, 140, 92, .3); } 50% { box-shadow: 0 9px 20px rgba(125, 140, 92, .35), 0 0 0 10px rgba(125, 140, 92, 0); } }

        /* Page */
        .page { position: relative; z-index: 1; padding: 22px 0 110px; }
        .container { width: min(100% - 32px, 720px); margin: 0 auto; }
        .card { position: relative; margin-bottom: 20px; padding: 34px 28px; background: var(--paper); border: 1px solid rgba(90, 62, 43, .14); border-radius: 14px; box-shadow: 0 14px 30px rgba(90, 62, 43, .1); }
        .card::before { content: ''; position: absolute; inset: 8px; border: 1px dashed rgba(125, 140, 92, .28); border-radius: 9px; pointer-events: none; }
        .card > * { position: relative; z-index: 1; }
        .card--rustic { background: linear-gradient(160deg, #f3e6d2, #ead8be); }
        .card-head { margin-bottom: 20px; text-align: center; }
        .kicker { font-size: .6rem; font-weight: 800; letter-spacing: .2em; text-transform: uppercase; color: var(--terra); }
        .section-title { margin-top: 4px; font-family: var(--display); font-size: clamp(1.5rem, 5vw, 2.1rem); font-weight: 700; line-height: 1.18; color: var(--brown); }
        .leaf-divider { display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 9px; color: var(--olive); font-size: .75rem; }
        .leaf-divider::before, .leaf-divider::after { content: ''; width: 46px; height: 1px; background: var(--line); }
        .section-text { font-size: .92rem; line-height: 1.85; color: var(--muted); text-align: center; }
        .quote { text-align: center; padding: 14px 16px; border-radius: 12px; background: #f5ead9; border: 1px dashed rgba(90, 62, 43, .2); }
        .quote p { font-family: var(--display); font-size: 1rem; font-style: italic; line-height: 1.8; color: var(--brown); }
        .quote-ref { margin-top: 6px; font-size: .62rem; font-weight: 800; letter-spacing: .12em; color: var(--terra); text-transform: uppercase; }
        .greeting { margin-top: 18px; font-family: var(--display); font-size: 1.12rem; color: var(--brown); text-align: center; }

        /* Events */
        .event-card { text-align: center; padding: 24px 18px; border-radius: 14px; background: #fff; border: 1px solid var(--line); box-shadow: 0 8px 18px rgba(90, 62, 43, .07); }
        .event-icon { width: 48px; height: 48px; margin: 0 auto 10px; display: grid; place-items: center; border-radius: 50%; background: #eef1e3; color: var(--olive); font-size: 1.05rem; }
        .event-title { font-family: var(--display); font-size: 1.18rem; color: var(--brown); }
        .event-date { margin-top: 4px; color: var(--terra); font-size: .82rem; font-weight: 800; }
        .event-time { color: var(--muted); font-size: .85rem; }
        .event-place { margin-top: 10px; color: var(--muted); font-size: .88rem; line-height: 1.7; }
        .event-place strong { display: block; color: var(--brown); }
        .btn-rustic { display: inline-flex; align-items: center; gap: 6px; margin-top: 12px; padding: 9px 16px; border: 1.5px solid var(--olive); color: var(--olive); background: transparent; font-size: .6rem; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; border-radius: 999px; }
        .btn-rustic:hover { background: var(--olive); color: #fff; }
        .map-frame { aspect-ratio: 16 / 9; margin-top: 18px; overflow: hidden; border: 5px solid #fff; border-radius: 12px; box-shadow: 0 10px 22px rgba(90, 62, 43, .12); }
        .map-frame iframe { width: 100%; height: 100%; border: 0; display: block; }
        .event-countdown { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; max-width: 440px; margin: 18px auto 0; }
        .event-countdown .count-box { background: #fff; }
        .event-countdown .count-box strong { font-size: 1.45rem; }
        .countdown-ended { display: none; text-align: center; margin-top: 14px; font-family: var(--display); color: var(--olive); }

        .notes-list { display: grid; gap: 10px; max-width: 540px; margin: 0 auto; }
        .note-item { display: flex; align-items: center; gap: 10px; padding: 11px 15px; background: #fff; border-radius: 10px; border: 1px solid var(--line); font-size: .87rem; color: var(--muted); }
        .note-item i { color: var(--olive); font-size: .62rem; }

        /* Baby */
        .baby-wrap { text-align: center; }
        .baby-photo { width: min(185px, 52vw); aspect-ratio: 4 / 5; margin: 0 auto 16px; background: #fff; padding: 8px 8px 24px; box-shadow: 0 14px 28px rgba(90, 62, 43, .18); transform: rotate(1.8deg); }
        .baby-photo-inner { width: 100%; height: 100%; overflow: hidden; background: linear-gradient(145deg, #efe2cb, #d9c3a2); display: grid; place-items: center; }
        .baby-photo img { width: 100%; height: 100%; object-fit: cover; }
        .baby-photo .monogram { font-family: var(--display); font-size: 3rem; color: var(--brown); }
        .baby-name { font-family: var(--display); font-size: clamp(1.55rem, 5.4vw, 2.2rem); color: var(--brown); line-height: 1.15; }
        .baby-nick { font-family: var(--display); font-style: italic; color: var(--terra); font-size: 1.04rem; }
        .baby-order { color: var(--muted); font-size: .87rem; margin-top: 6px; }
        .baby-order strong { color: var(--brown); }
        .baby-meta { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin-top: 12px; }
        .baby-meta span { padding: 5px 13px; border-radius: 999px; background: #f3e6d2; font-size: .74rem; font-weight: 700; color: var(--brown); }
        .meaning-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-top: 22px; }
        .meaning-box { padding: 18px; border-radius: 12px; background: #fff; border: 1px dashed rgba(125, 140, 92, .45); }
        .meaning-box h3 { font-family: var(--display); font-size: .98rem; color: var(--olive); margin-bottom: 6px; }
        .meaning-box p { font-size: .86rem; line-height: 1.75; color: var(--muted); }

        /* Gallery */
        .gallery-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; }
        .gallery-item { display: block; aspect-ratio: 4 / 5; overflow: hidden; background: #fff; padding: 7px 7px 20px; box-shadow: 0 12px 24px rgba(90, 62, 43, .16); }
        .gallery-item:nth-child(odd) { transform: rotate(-1.5deg); }
        .gallery-item:nth-child(even) { transform: rotate(1.5deg); }
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s ease; }
        .gallery-item:hover img { transform: scale(1.05); }

        /* Gift */
        .gift-card { max-width: 420px; margin: 0 auto; padding: 22px 18px; text-align: center; border-radius: 14px; background: #fff; border: 1px dashed rgba(125, 140, 92, .5); }
        .gift-note { text-align: center; color: var(--muted); font-size: .87rem; margin-bottom: 12px; }
        .gift-bank { font-family: var(--display); font-size: 1rem; color: var(--brown); }
        .gift-number { margin: 4px 0 2px; font-size: 1.25rem; color: var(--ink); font-weight: 800; overflow-wrap: anywhere; }
        .gift-owner { color: var(--muted); font-size: .78rem; }
        .copy-btn { margin-top: 10px; padding: 8px 16px; border: none; border-radius: 999px; background: var(--olive); color: #fff; font-size: .6rem; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; cursor: pointer; }
        .copy-btn:hover { background: #6c7a4f; }

        /* RSVP */
        .field { display: flex; flex-direction: column; gap: 4px; margin-bottom: 10px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .field label { color: var(--brown); font-size: .6rem; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
        .field input, .field select, .field textarea { width: 100%; padding: 10px 12px; border: 1.5px solid #e7d9c4; background: #fffdf8; color: var(--ink); font-size: .88rem; outline: none; border-radius: 10px; }
        .field input:focus, .field select:focus, .field textarea:focus { border-color: var(--olive); }
        .field textarea { min-height: 92px; resize: vertical; }
        .submit-btn { width: 100%; padding: 12px 14px; border: none; border-radius: 10px; background: var(--olive); color: #fff; font-size: .64rem; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; cursor: pointer; }
        .submit-btn:hover { background: #6c7a4f; }
        .alert { margin-bottom: 12px; padding: 10px 12px; border-radius: 10px; background: #f3e6d2; color: var(--brown); font-size: .82rem; border: 1px dashed var(--line); }
        .alert ul { margin: 0; padding-left: 16px; }
        .wishes { display: grid; gap: 8px; max-height: 340px; margin-top: 16px; overflow-y: auto; }
        .wish { padding: 11px 14px; border-radius: 10px; background: #f8efe1; border-left: 3px solid var(--olive); }
        .wish-author { color: var(--brown); font-weight: 800; font-size: .82rem; }
        .wish-text { color: var(--muted); font-size: .8rem; overflow-wrap: anywhere; }

        .closing { text-align: center; background: linear-gradient(160deg, #5a3e2b, #46301f); color: var(--cream); }
        .closing::before { border-color: rgba(255, 255, 255, .18); }
        .closing .section-title { color: var(--cream); }
        .closing .kicker { color: #e3cfa9; }
        .closing-names { font-family: var(--display); font-size: clamp(1.5rem, 5vw, 2.1rem); color: #f3e6d2; margin-top: 4px; }
        .closing-note { max-width: 520px; margin: 10px auto 0; color: rgba(251, 244, 232, .78); font-size: .88rem; }
        .closing-salam { margin-top: 14px; color: #e3cfa9; font-size: .82rem; font-weight: 700; }
        .credit { margin-top: 18px; font-size: .52rem; letter-spacing: .16em; text-transform: uppercase; color: rgba(251, 244, 232, .4); }

        .aq-music-btn { position: fixed; right: 18px; bottom: 24px; z-index: 950; display: grid; place-items: center; width: 44px; height: 44px; border: 2px solid #fff; border-radius: 50%; background: var(--olive); color: #fff; cursor: pointer; box-shadow: 0 8px 20px rgba(90, 62, 43, .25); }
        .aq-music-btn.playing i { animation: spin 4s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        @media (max-width: 768px) {
            .container { width: min(100% - 20px, 720px); }
            .card { padding: 28px 18px; }
            .form-row { grid-template-columns: 1fr; gap: 0; }
            .meaning-grid { grid-template-columns: 1fr; }
            .cover-card { padding: 24px 16px 20px; }
        }
        @media (max-width: 420px) {
            .cover-names { font-size: 1.52rem; }
            .cover-countdown { gap: 4px; }
            .count-box { min-width: 40px; padding: 6px 3px 5px; }
            .count-box strong { font-size: .9rem; }
            .count-box small { font-size: .38rem; }
            .gallery-grid { gap: 9px; }
        }
        @media (prefers-reduced-motion: reduce) {
            body::before, .cover-leaf, .cover-card, .open-btn, .aq-music-btn.playing i, .gallery-item img { animation: none !important; transition: none !important; }
            .motion-reveal { opacity: 1 !important; transform: none !important; }
        }
    </style>
</head>
<body class="locked">

<section class="cover" id="cover">
    <img class="cover-leaf tl" src="{{ asset('assets/img/themes/aqiqah/leaf-sprig.svg') }}" alt="" aria-hidden="true">
    <img class="cover-leaf br" src="{{ asset('assets/img/themes/aqiqah/leaf-sprig.svg') }}" alt="" aria-hidden="true">
    <div class="cover-card">
        <span class="cover-tape" aria-hidden="true"></span>
        <p class="cover-kicker">Undangan Tasyakuran</p>
        <div class="cover-photo">
            <div class="cover-photo-inner">
                @if($babyPhoto)<img src="{{ $babyPhoto }}" alt="Foto {{ $invitation->baby_name }}">@else<span class="monogram">{{ $initial }}</span>@endif
            </div>
        </div>
        <p class="cover-title">{{ $invitation->event_title }}</p>
        <h1 class="cover-names">{{ $invitation->baby_name }}</h1>
        @if($invitation->baby_nickname)<p class="cover-nick">{{ $invitation->baby_nickname }}</p>@endif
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
                <div class="leaf-divider"><i class="fas fa-leaf"></i></div>
            </div>
            <div class="quote">
                @if($invitation->opening_quote)
                    <p>{!! nl2br(e($invitation->opening_quote)) !!}</p>
                @else
                    <p>“Dengan penuh rasa syukur atas karunia Allah SWT, kami mengundang Bapak/Ibu/Saudara/i untuk berbagi kebahagiaan di tasyakuran aqiqah buah hati kami.”</p>
                @endif
            </div>
            <p class="greeting">Assalamu’alaikum Warahmatullahi Wabarakatuh</p>
            <p class="section-text" style="margin-top:8px">Merupakan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa terbaik untuk {{ $invitation->baby_name }}.</p>
        </section>

        <section class="card" id="events">
            <div class="card-head">
                <p class="kicker">Save the Date</p>
                <h2 class="section-title">Waktu &amp; Tempat</h2>
                <div class="leaf-divider"><i class="fas fa-leaf"></i></div>
            </div>
            <div class="event-card">
                <div class="event-icon"><i class="fas fa-calendar-days"></i></div>
                <h3 class="event-title">{{ $invitation->event_title }}</h3>
                <p class="event-date">{{ $eventDate }}</p>
                <p class="event-time">{{ $eventTime }} WIB — selesai</p>
                <p class="event-place"><strong>{{ $invitation->venue_name ?? 'Tempat Acara' }}</strong>{{ $invitation->venue_address ?? 'Alamat akan segera diinformasikan' }}</p>
                @if($mapUrl)<a class="btn-rustic" href="{{ $mapUrl }}" target="_blank" rel="noopener"><i class="fas fa-map-marker-alt"></i> Lihat Lokasi</a>@endif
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
            @if($mapEmbedUrl)<div class="map-frame"><iframe src="{{ $mapEmbedUrl }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen title="Peta lokasi acara"></iframe></div>@endif
        </section>

        <section class="card card--rustic" id="baby">
            <div class="card-head">
                <p class="kicker">Buah Hati Kami</p>
                <h2 class="section-title">Si Kecil</h2>
                <div class="leaf-divider"><i class="fas fa-leaf"></i></div>
            </div>
            <div class="baby-wrap">
                <div class="baby-photo">
                    <div class="baby-photo-inner">
                        @if($babyPhoto)<img src="{{ $babyPhoto }}" alt="Foto {{ $invitation->baby_name }}">@else<span class="monogram">{{ $initial }}</span>@endif
                    </div>
                </div>
                <h3 class="baby-name">{{ $invitation->baby_name }}</h3>
                @if($invitation->baby_nickname)<p class="baby-nick">{{ $invitation->baby_nickname }}</p>@endif
                <p class="baby-order">
                    @if($invitation->baby_gender_label || $invitation->child_order_label){{ $invitation->baby_gender_label ?? 'Ananda' }}@if($invitation->child_order_label) {{ $invitation->child_order_label }}@endif dari @else Buah hati dari @endif
                    <strong>{{ $invitation->father_name ?: 'Bapak' }}</strong> &amp; <strong>{{ $invitation->mother_name ?: 'Ibu' }}</strong>
                </p>
                @if($invitation->baby_birth_date_formatted || $invitation->baby_birth_place)
                    <div class="baby-meta">
                        @if($invitation->baby_birth_date_formatted)<span><i class="fas fa-calendar"></i> {{ $invitation->baby_birth_date_formatted }}</span>@endif
                        @if($invitation->baby_birth_place)<span><i class="fas fa-map-marker-alt"></i> {{ $invitation->baby_birth_place }}</span>@endif
                    </div>
                @endif
            </div>
            @if($invitation->name_meaning || $invitation->parents_message)
                <div class="meaning-grid">
                    @if($invitation->name_meaning)<div class="meaning-box"><h3>Arti Nama</h3><p>{!! nl2br(e($invitation->name_meaning)) !!}</p></div>@endif
                    @if($invitation->parents_message)<div class="meaning-box"><h3>Doa &amp; Harapan</h3><p>{!! nl2br(e($invitation->parents_message)) !!}</p></div>@endif
                </div>
            @endif
        </section>

        @if(count($notes))
            <section class="card" id="notes">
                <div class="card-head">
                    <p class="kicker">Susunan Acara</p>
                    <h2 class="section-title">Rangkaian Tasyakuran</h2>
                    <div class="leaf-divider"><i class="fas fa-leaf"></i></div>
                </div>
                <div class="notes-list">
                    @foreach($notes as $note)<div class="note-item"><i class="fas fa-leaf"></i><span>{{ $note }}</span></div>@endforeach
                </div>
            </section>
        @endif

        @if(count($gallery))
            <section class="card" id="gallery">
                <div class="card-head">
                    <p class="kicker">Sweet Moments</p>
                    <h2 class="section-title">Galeri</h2>
                    <div class="leaf-divider"><i class="fas fa-leaf"></i></div>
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
                <p class="kicker">RSVP &amp; Doa</p>
                <h2 class="section-title">Ucapan untuk Si Kecil</h2>
                <div class="leaf-divider"><i class="fas fa-leaf"></i></div>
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
                    @foreach($wishes as $wish)<article class="wish"><p class="wish-author">{{ $wish->guest_name }}</p><p class="wish-text">{{ $wish->message }}</p></article>@endforeach
                </div>
            @endif
        </section>

        @if($hasGift)
            <section class="gift-card" id="gift" style="margin-bottom:20px">
                <p class="kicker">Tanda Kasih</p>
                <h2 class="section-title" style="margin-bottom:10px">Amplop Digital</h2>
                <p class="gift-note">Doa restu Anda adalah hadiah terindah. Bila berkenan memberi tanda kasih, dapat melalui:</p>
                <p class="gift-bank">{{ $invitation->bank_name ?? 'Rekening' }}</p>
                <p class="gift-number">{{ $invitation->bank_account_number ?? '-' }}</p>
                <p class="gift-owner">{{ $invitation->bank_account_name ?? $invitation->baby_name }}</p>
                @if($invitation->bank_account_number)<button type="button" class="copy-btn" data-copy="{{ $invitation->bank_account_number }}"><i class="fas fa-copy"></i> Salin Nomor</button>@endif
            </section>
        @endif

        <section class="card closing">
            <div class="card-head">
                <p class="kicker">Terima Kasih</p>
                <h2 class="section-title">Jazakumullahu Khairan</h2>
                <div class="leaf-divider" style="color:#e3cfa9"><i class="fas fa-leaf"></i></div>
            </div>
            <p class="closing-note">Terima kasih atas kehadiran, doa, dan restu yang diberikan untuk buah hati kami. Semoga Allah membalas kebaikan Anda semua.</p>
            <p class="closing-names">{{ $invitation->father_name ?: 'Kami' }} &amp; {{ $invitation->mother_name ?: 'Keluarga' }}</p>
            <p class="closing-salam">Wassalamu’alaikum Warahmatullahi Wabarakatuh</p>
            <p class="credit">Kayu Manis · Weddintation</p>
        </section>
    </main>
</div>

@if($musicUrl)
    <audio id="bgMusic" loop preload="none"><source src="{{ $musicUrl }}" type="{{ $musicType }}"></audio>
    <button type="button" class="aq-music-btn" id="musicToggle" onclick="toggleAudio()" aria-label="Putar atau hentikan musik"><i class="fas fa-music" id="musicIcon"></i></button>
@endif

<noscript><style>.cover{display:none!important}body.locked{overflow:auto!important}</style></noscript>

<script>
    const cover = document.getElementById('cover');
    const audio = document.getElementById('bgMusic');
    const musicButton = document.getElementById('musicToggle');
    const musicIcon = document.getElementById('musicIcon');

    function openInvitation() {
        if (!cover) return;
        cover.classList.add('is-open');
        document.body.classList.remove('locked');
        if (audio) audio.play().then(function () { if (musicButton) musicButton.classList.add('playing'); if (musicIcon) musicIcon.className = 'fas fa-pause'; }).catch(function () {});
        window.setTimeout(function () { cover.style.display = 'none'; }, 1400);
    }
    function toggleAudio() {
        if (!audio || !musicButton || !musicIcon) return;
        if (audio.paused) { audio.play(); musicButton.classList.add('playing'); musicIcon.className = 'fas fa-pause'; }
        else { audio.pause(); musicButton.classList.remove('playing'); musicIcon.className = 'fas fa-music'; }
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
            if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(value).then(done).catch(done); }
            else { const input = document.createElement('textarea'); input.value = value; input.style.position = 'fixed'; input.style.opacity = '0'; document.body.appendChild(input); input.select(); document.execCommand('copy'); document.body.removeChild(input); done(); }
        });
    });
</script>

@include('invitation-templates.partials.aqiqah-nav')
</body>
</html>
