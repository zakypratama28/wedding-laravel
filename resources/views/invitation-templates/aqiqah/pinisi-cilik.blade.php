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
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Noto+Sans+Buginese&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --maroon: #4a0710;
            --maroon-2: #2b0409;
            --maroon-3: #6b0d18;
            --gold: #d4af37;
            --gold-light: #f0d27a;
            --teal: #2b8a83;
            --cream: #fff9ec;
            --cream-2: #f5e8d2;
            --ink: #2a0a0c;
            --muted: #a58d75;
            --line: rgba(212, 175, 55, .38);
            --serif: 'Cormorant Garamond', Georgia, serif;
            --display: 'Cinzel', Georgia, serif;
            --bugis: 'Noto Sans Buginese', sans-serif;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { font-family: var(--serif); background: var(--maroon); color: var(--cream); line-height: 1.75; overflow-x: hidden; }
        body.locked { overflow: hidden; }
        body::before { content: ''; position: fixed; inset: 0; z-index: 0; pointer-events: none; background: url('{{ asset('assets/img/themes/basic-bugis/tenun.svg') }}') repeat; background-size: 240px 240px; opacity: .22; animation: tenunDrift 55s linear infinite; }
        @keyframes tenunDrift { to { background-position: 240px 240px; } }
        img { display: block; max-width: 100%; }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }

        /* Cover */
        .cover { position: fixed; inset: 0; z-index: 9999; display: flex; align-items: center; justify-content: center; padding: 18px; overflow: hidden; background: @if($coverPhoto) linear-gradient(180deg, rgba(20, 2, 5, .72), rgba(20, 2, 5, .95)), url('{{ $coverPhoto }}') center / cover no-repeat, @endif radial-gradient(circle at 50% 34%, rgba(43, 138, 131, .18), transparent 38%), linear-gradient(180deg, rgba(20, 2, 5, .72), rgba(20, 2, 5, .96)), url('{{ asset('assets/img/themes/basic-bugis/tenun.svg') }}') var(--maroon-2); transition: transform .9s cubic-bezier(.77, 0, .18, 1) .35s, opacity .7s ease .35s; }
        .cover.is-open { transform: translateY(-100%); opacity: 0; pointer-events: none; }
        .cover-pinisi { position: absolute; bottom: 2px; left: 50%; width: min(270px, 70vw); transform: translateX(-50%); opacity: .35; pointer-events: none; animation: pinisiSway 8s ease-in-out infinite; }
        @keyframes pinisiSway { 50% { transform: translate(-50%, 5px) rotate(-1.5deg); } }
        .cover-corner { position: absolute; width: min(165px, 28vw); opacity: .5; pointer-events: none; }
        .cover-corner--tl { top: 0; left: 0; }
        .cover-corner--br { right: 0; bottom: 0; transform: rotate(180deg); }
        .gold-dust { position: absolute; inset: 0; z-index: 0; pointer-events: none; overflow: hidden; }
        .gold-dust span { position: absolute; left: var(--x); top: var(--y); width: 3px; height: 3px; border-radius: 50%; background: var(--gold-light); box-shadow: 0 0 9px rgba(240, 210, 122, .7); animation: dustFloat var(--d) ease-in-out infinite; animation-delay: var(--delay); opacity: .7; }
        @keyframes dustFloat { 0%, 100% { transform: translate3d(0, 0, 0); opacity: .15; } 50% { transform: translate3d(var(--dx), var(--dy), 0); opacity: .95; } }
        .cover-card { position: relative; z-index: 3; width: min(430px, 100%); max-height: calc(100vh - 34px); padding: 20px 22px 22px; text-align: center; border: 1px solid var(--line); outline: 1px solid rgba(43, 138, 131, .35); outline-offset: 7px; background: rgba(43, 4, 9, .62); backdrop-filter: blur(3px); animation: coverIn 1.1s cubic-bezier(.2, .7, .2, 1) both; transition: transform .7s ease, opacity .55s ease; }
        .cover.is-open .cover-card { transform: scale(.96) translateY(-18px); opacity: 0; }
        @keyframes coverIn { from { opacity: 0; transform: scale(.92); } to { opacity: 1; transform: none; } }
        .lontara { font-family: var(--bugis); font-size: clamp(1.4rem, 4.4vw, 1.8rem); letter-spacing: .04em; color: var(--gold-light); margin-bottom: 8px; animation: lontaraGlow 5s ease-in-out infinite; }
        @keyframes lontaraGlow { 50% { text-shadow: 0 0 20px rgba(240, 210, 122, .55); } }
        .cover-photo-wrap { position: relative; width: min(190px, 50vw); margin: 0 auto 14px; }
        .cover-photo { width: 100%; aspect-ratio: 1; overflow: hidden; clip-path: polygon(50% 0, 100% 50%, 50% 100%, 0 50%); border: 2px solid var(--gold); background: var(--maroon-3); display: grid; place-items: center; box-shadow: 0 0 0 1px rgba(212, 175, 55, .4); }
        .cover-photo img { width: 100%; height: 100%; object-fit: cover; }
        .cover-photo .monogram { font-family: var(--display); font-size: 2.4rem; color: var(--gold-light); }
        .cover-label { font-size: .58rem; letter-spacing: .24em; text-transform: uppercase; color: var(--teal); }
        .cover-names { margin: 4px 0 0; font-family: var(--display); font-size: clamp(1.55rem, 6vw, 2.3rem); font-weight: 700; line-height: 1.12; color: var(--cream); }
        .cover-nick { font-style: italic; color: var(--gold-light); font-size: .95rem; }
        .cover-sub { margin-top: 4px; color: var(--gold-light); font-size: .66rem; letter-spacing: .1em; text-transform: uppercase; }
        .cover-date { margin-top: 3px; color: var(--muted); font-size: .72rem; letter-spacing: .06em; }
        .cover-countdown { display: flex; justify-content: center; gap: 7px; margin-top: 11px; }
        .count-box { min-width: 45px; padding: 7px 5px 6px; border: 1px solid rgba(43, 138, 131, .55); background: rgba(0, 0, 0, .2); }
        .count-box strong { display: block; font-family: var(--display); font-size: 1rem; line-height: 1; color: var(--gold-light); }
        .count-box small { display: block; margin-top: 3px; font-size: .43rem; letter-spacing: .08em; text-transform: uppercase; color: var(--muted); }
        .cover-guest { width: fit-content; max-width: 100%; margin: 11px auto 0; padding: 6px 18px; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); color: var(--muted); font-size: .6rem; letter-spacing: .12em; text-transform: uppercase; }
        .cover-guest strong { display: block; margin-top: 2px; color: var(--cream); font-family: var(--serif); font-size: 1.05rem; letter-spacing: 0; text-transform: none; }
        .open-btn { display: inline-flex; align-items: center; gap: 8px; margin-top: 12px; padding: 10px 22px; border: 1px solid var(--gold); border-radius: 999px; background: var(--gold); color: var(--maroon); font-size: .62rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; cursor: pointer; animation: pulseGold 2.8s ease-in-out infinite; }
        .open-btn:hover { background: var(--gold-light); }
        @keyframes pulseGold { 0%, 100% { box-shadow: 0 0 0 0 rgba(212, 175, 55, .3); } 50% { box-shadow: 0 0 0 9px rgba(212, 175, 55, 0); } }

        /* Page */
        .page { position: relative; z-index: 1; padding: 16px 0 110px; }
        .container { width: min(100% - 32px, 760px); margin: 0 auto; }
        .card { position: relative; margin-bottom: 16px; padding: 34px 28px; background: var(--cream); color: var(--ink); border: 1px solid rgba(212, 175, 55, .42); box-shadow: 0 16px 36px rgba(0, 0, 0, .18); }
        .card::before { content: ''; position: absolute; inset: 8px; border: 1px solid rgba(43, 138, 131, .25); pointer-events: none; }
        .card > * { position: relative; z-index: 1; }
        .card--dark { background: var(--maroon-2); color: var(--cream); }
        .card--dark::before { border-color: rgba(212, 175, 55, .2); }
        .card-head { margin-bottom: 22px; text-align: center; }
        .kicker { font-size: .58rem; font-weight: 600; letter-spacing: .24em; text-transform: uppercase; color: var(--teal); }
        .card--dark .kicker { color: var(--gold); }
        .section-title { margin-top: 4px; font-family: var(--display); font-size: clamp(1.55rem, 5vw, 2.25rem); font-weight: 700; line-height: 1.15; color: var(--maroon); }
        .card--dark .section-title { color: var(--cream); }
        .tenun-divider { width: 82px; height: 18px; margin: 12px auto 0; background: url('{{ asset('assets/img/themes/basic-bugis/tenun.svg') }}') center / 80px 80px; opacity: .75; }
        .section-text { font-size: .92rem; line-height: 1.85; color: #6b5148; text-align: center; }
        .card--dark .section-text { color: var(--muted); }
        .quote { text-align: center; padding: 8px 0 10px; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); }
        .quote p { font-size: 1.02rem; font-style: italic; line-height: 1.8; color: #6b5148; }
        .quote-ref { margin-top: 7px; font-size: .6rem; letter-spacing: .14em; color: var(--teal); }
        .greeting { margin-top: 20px; font-family: var(--display); font-size: 1.1rem; color: var(--maroon); text-align: center; }

        /* Baby */
        .baby-wrap { text-align: center; }
        .baby-photo { width: min(180px, 50vw); aspect-ratio: 1; margin: 0 auto 14px; overflow: hidden; clip-path: polygon(50% 0, 100% 50%, 50% 100%, 0 50%); background: var(--cream-2); box-shadow: 0 0 0 1px var(--gold); display: grid; place-items: center; }
        .baby-photo img { width: 100%; height: 100%; object-fit: cover; }
        .baby-photo .monogram { font-family: var(--display); font-size: 2.8rem; color: var(--maroon); }
        .baby-name { font-family: var(--display); font-size: clamp(1.55rem, 5.4vw, 2.2rem); color: var(--maroon); line-height: 1.15; }
        .baby-nick { font-style: italic; color: var(--teal); font-size: 1.05rem; }
        .baby-order { color: #7a5e52; font-size: .86rem; margin-top: 6px; }
        .baby-order strong { color: var(--maroon); font-weight: 600; }
        .baby-meta { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin-top: 12px; }
        .baby-meta span { padding: 5px 13px; border-radius: 999px; border: 1px solid rgba(43, 138, 131, .35); background: rgba(255, 249, 236, .55); font-size: .74rem; color: #6b5148; }
        .meaning-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-top: 22px; text-align: left; }
        .meaning-box { padding: 18px; border: 1px solid rgba(43, 138, 131, .35); background: rgba(255, 249, 236, .55); }
        .meaning-box h3 { font-family: var(--display); font-size: .95rem; color: var(--maroon); margin-bottom: 5px; }
        .meaning-box p { font-size: .85rem; line-height: 1.75; color: #6b5148; }

        /* Events */
        .event-card { text-align: center; padding: 22px 18px; border: 1px solid rgba(43, 138, 131, .35); background: rgba(255, 249, 236, .55); }
        .event-icon { width: 44px; height: 44px; margin: 0 auto 8px; display: grid; place-items: center; border-radius: 50%; border: 1px solid var(--teal); color: var(--teal); }
        .event-title { font-family: var(--display); font-size: 1.12rem; color: var(--maroon); }
        .event-date { margin-top: 4px; color: var(--teal); font-size: .78rem; font-weight: 600; }
        .event-time { color: #7a5e52; font-size: .82rem; }
        .event-place { margin-top: 9px; color: #6b5148; font-size: .86rem; line-height: 1.7; }
        .event-place strong { display: block; color: var(--maroon); font-weight: 600; }
        .gold-btn { display: inline-flex; align-items: center; gap: 6px; margin-top: 10px; padding: 8px 14px; border: 1px solid var(--gold); color: var(--maroon); font-size: .58rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; border-radius: 999px; }
        .gold-btn:hover { background: var(--gold); }
        .map-frame { aspect-ratio: 16 / 9; margin-top: 18px; overflow: hidden; border: 4px solid var(--cream-2); }
        .map-frame iframe { width: 100%; height: 100%; border: 0; display: block; }
        .countdown { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; max-width: 440px; margin: 16px auto 0; }
        .countdown .count-box { border-color: var(--line); background: rgba(255, 249, 236, .55); }
        .countdown .count-box strong { color: var(--maroon); font-size: 1.45rem; }
        .countdown .count-box small { color: var(--teal); }
        .countdown-ended { display: none; text-align: center; margin-top: 14px; font-family: var(--display); color: var(--gold-light); }

        .notes-list { display: grid; gap: 10px; max-width: 560px; margin: 0 auto; }
        .note-item { display: flex; align-items: center; gap: 10px; padding: 10px 14px; border-left: 2px solid var(--gold); background: rgba(255, 249, 236, .55); font-size: .87rem; color: #6b5148; }
        .note-item i { color: var(--teal); font-size: .62rem; }

        /* Gallery */
        .gallery-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; }
        .gallery-item { aspect-ratio: 1; overflow: hidden; border: 3px solid var(--cream-2); box-shadow: 0 0 0 1px var(--line); }
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s ease; }
        .gallery-item:hover img { transform: scale(1.05); }

        /* Gift */
        .gift-note { text-align: center; color: #7a5e52; font-size: .86rem; margin-bottom: 14px; }
        .gift-card { max-width: 420px; margin: 0 auto; padding: 20px 16px; text-align: center; border: 1px solid rgba(43, 138, 131, .35); background: var(--cream-2); }
        .gift-bank { font-family: var(--display); font-size: .95rem; color: var(--maroon); }
        .gift-number { margin: 4px 0 2px; font-size: 1.2rem; color: var(--maroon); overflow-wrap: anywhere; }
        .gift-owner { color: #7a5e52; font-size: .74rem; }
        .copy-btn { margin-top: 9px; padding: 6px 12px; border: 1px solid var(--teal); background: transparent; color: var(--teal); font-size: .56rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; cursor: pointer; border-radius: 999px; }
        .copy-btn:hover { background: var(--teal); color: #fff; }

        /* RSVP */
        .field { display: flex; flex-direction: column; gap: 4px; margin-bottom: 10px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .field label { color: var(--teal); font-size: .58rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; }
        .field input, .field select, .field textarea { width: 100%; padding: 9px 11px; border: 1px solid var(--line); background: #fffdf7; color: var(--maroon); font-size: .86rem; outline: none; }
        .field input:focus, .field select:focus, .field textarea:focus { border-color: var(--teal); }
        .field textarea { min-height: 92px; resize: vertical; }
        .submit-btn { width: 100%; padding: 10px 14px; border: 1px solid var(--maroon); background: var(--maroon); color: var(--cream); font-size: .6rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; cursor: pointer; }
        .submit-btn:hover { background: var(--maroon-3); }
        .alert { margin-bottom: 12px; padding: 10px 12px; border: 1px solid var(--line); color: var(--teal); font-size: .8rem; }
        .alert ul { margin: 0; padding-left: 16px; }
        .wishes { display: grid; gap: 8px; max-height: 340px; margin-top: 16px; overflow-y: auto; }
        .wish { padding: 10px 12px; border-left: 2px solid var(--gold); background: var(--cream-2); }
        .wish-author { color: var(--maroon); font-weight: 600; font-size: .8rem; }
        .wish-text { color: #7a5e52; font-size: .77rem; overflow-wrap: anywhere; }

        .closing { text-align: center; }
        .closing-names { font-family: var(--display); font-size: clamp(1.5rem, 5vw, 2.2rem); color: var(--gold-light); }
        .closing-note { max-width: 540px; margin: 10px auto 0; color: var(--muted); font-size: .86rem; }
        .closing-salam { margin-top: 14px; color: var(--gold-light); font-size: .8rem; }
        .credit { margin-top: 18px; font-size: .52rem; letter-spacing: .16em; text-transform: uppercase; color: rgba(255, 249, 236, .35); }

        .aq-music-btn { position: fixed; right: 18px; bottom: 24px; z-index: 950; display: grid; place-items: center; width: 44px; height: 44px; border: 1px solid var(--line); border-radius: 50%; background: var(--maroon-2); color: var(--gold-light); cursor: pointer; box-shadow: 0 8px 20px rgba(0, 0, 0, .25); }
        .aq-music-btn.playing i { animation: spin 4s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        @media (max-width: 768px) {
            .container { width: min(100% - 20px, 760px); }
            .card { padding: 28px 18px; }
            .form-row { grid-template-columns: 1fr; gap: 0; }
            .meaning-grid { grid-template-columns: 1fr; }
            .cover-card { padding: 16px 16px 18px; }
            .cover-photo-wrap { width: min(160px, 46vw); }
            .cover-pinisi { width: min(220px, 62vw); }
        }
        @media (max-width: 420px) {
            .cover-names { font-size: 1.5rem; }
            .cover-countdown { gap: 4px; }
            .count-box { min-width: 39px; padding: 6px 3px 5px; }
            .count-box strong { font-size: .85rem; }
            .count-box small { font-size: .38rem; }
            .gallery-grid { gap: 5px; }
        }
        @media (prefers-reduced-motion: reduce) {
            body::before, .cover-card, .cover-pinisi, .gold-dust span, .lontara, .open-btn, .aq-music-btn.playing i, .gallery-item img { animation: none !important; transition: none !important; }
            .motion-reveal { opacity: 1 !important; transform: none !important; }
        }
    </style>
</head>
<body class="locked">

<section class="cover" id="cover">
    <img class="cover-pinisi" src="{{ asset('assets/img/themes/basic-bugis/pinisi.svg') }}" alt="" aria-hidden="true">
    <img class="cover-corner cover-corner--tl" src="{{ asset('assets/img/themes/basic-bugis/tenun.svg') }}" alt="" aria-hidden="true">
    <img class="cover-corner cover-corner--br" src="{{ asset('assets/img/themes/basic-bugis/tenun.svg') }}" alt="" aria-hidden="true">
    <div class="gold-dust" aria-hidden="true">
        @for($i = 0; $i < 14; $i++)
            <span style="--x:{{ 8 + ($i * 21) % 84 }}%; --y:{{ 12 + ($i * 27) % 70 }}%; --d:{{ 5 + ($i % 5) }}s; --delay:-{{ $i % 6 }}s; --dx:{{ ($i % 2 ? 1 : -1) * (6 + ($i % 4) * 3) }}px; --dy:{{ -10 - ($i % 4) * 5 }}px"></span>
        @endfor
    </div>
    <div class="cover-card">
        <p class="lontara">ᨒᨚᨈᨑ</p>
        <div class="cover-photo-wrap">
            <div class="cover-photo">
                @if($babyPhoto)<img src="{{ $babyPhoto }}" alt="Foto {{ $invitation->baby_name }}">@else<span class="monogram">{{ $initial }}</span>@endif
            </div>
        </div>
        <p class="cover-label">Undangan {{ $invitation->event_title }}</p>
        <h1 class="cover-names">{{ $invitation->baby_name }}</h1>
        @if($invitation->baby_nickname)<p class="cover-nick">{{ $invitation->baby_nickname }}</p>@endif
        <p class="cover-sub">{{ $invitation->event_title }}</p>
        <p class="cover-date">{{ $eventDate }} · {{ $eventTime }} WITA</p>
        <div class="cover-countdown countdown-group">
            <div class="count-box"><strong class="js-days">00</strong><small>Esso</small></div>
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
                <p class="kicker">Pappaseng</p>
                <h2 class="section-title">Tasyakuran Aqiqah</h2>
                <div class="tenun-divider"></div>
            </div>
            <div class="quote">
                @if($invitation->opening_quote)
                    <p>{!! nl2br(e($invitation->opening_quote)) !!}</p>
                @else
                    <p>“Dan segala sesuatu Kami ciptakan berpasang-pasangan supaya kamu mengingat kebesaran Allah.”</p>
                    <p class="quote-ref">QS. Adz-Dzariyat: 49</p>
                @endif
            </div>
            <p class="greeting">Assalamu’alaikum Warahmatullahi Wabarakatuh</p>
            <p class="section-text" style="margin-top:6px">Dengan penuh rasa syukur, kami bermaksud mengundang Bapak/Ibu/Saudara/i untuk menghadiri {{ strtolower($invitation->event_title) }} buah hati kami dalam suasana keluarga.</p>
        </section>

        <section class="card" id="baby">
            <div class="card-head">
                <p class="kicker">Buah Hati Kami</p>
                <h2 class="section-title">Si Kecil</h2>
                <div class="tenun-divider"></div>
            </div>
            <div class="baby-wrap">
                <div class="baby-photo">
                    @if($babyPhoto)<img src="{{ $babyPhoto }}" alt="Foto {{ $invitation->baby_name }}">@else<span class="monogram">{{ $initial }}</span>@endif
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

        <section class="card" id="events">
            <div class="card-head">
                <p class="kicker">Adicara</p>
                <h2 class="section-title">Waktu &amp; Tempat</h2>
                <div class="tenun-divider"></div>
            </div>
            <div class="event-card">
                <div class="event-icon"><i class="fas fa-calendar-days"></i></div>
                <h3 class="event-title">{{ $invitation->event_title }}</h3>
                <p class="event-date">{{ $eventDate }}</p>
                <p class="event-time">{{ $eventTime }} WITA — selesai</p>
                <p class="event-place"><strong>{{ $invitation->venue_name ?? 'Tempat Acara' }}</strong>{{ $invitation->venue_address ?? 'Alamat akan segera diinformasikan' }}</p>
                @if($mapUrl)<a class="gold-btn" href="{{ $mapUrl }}" target="_blank" rel="noopener"><i class="fas fa-map-marker-alt"></i> Navigasi</a>@endif
            </div>
            @if($countdownTarget)
                <div class="countdown">
                    <div class="count-box"><strong class="js-days">00</strong><small>Esso</small></div>
                    <div class="count-box"><strong class="js-hours">00</strong><small>Jam</small></div>
                    <div class="count-box"><strong class="js-minutes">00</strong><small>Menit</small></div>
                    <div class="count-box"><strong class="js-seconds">00</strong><small>Detik</small></div>
                </div>
                <p class="countdown-ended" data-countdown-ended>Hari Tasyakuran Telah Tiba</p>
            @endif
            @if($mapEmbedUrl)<div class="map-frame"><iframe src="{{ $mapEmbedUrl }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen title="Peta lokasi acara"></iframe></div>@endif
        </section>

        @if(count($notes))
            <section class="card" id="notes">
                <div class="card-head">
                    <p class="kicker">Rangkaian Acara</p>
                    <h2 class="section-title">Tasyakuran</h2>
                    <div class="tenun-divider"></div>
                </div>
                <div class="notes-list">
                    @foreach($notes as $note)<div class="note-item"><i class="fas fa-star"></i><span>{{ $note }}</span></div>@endforeach
                </div>
            </section>
        @endif

        @if(count($gallery))
            <section class="card" id="gallery">
                <div class="card-head">
                    <p class="kicker">Dokumentasi</p>
                    <h2 class="section-title">Galeri</h2>
                    <div class="tenun-divider"></div>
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
                <p class="kicker">RSVP</p>
                <h2 class="section-title">Ucapan &amp; Doa</h2>
                <div class="tenun-divider"></div>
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
            <section class="card" id="gift">
                <div class="card-head">
                    <p class="kicker">Tanda Kasih</p>
                    <h2 class="section-title">Kado</h2>
                    <div class="tenun-divider"></div>
                </div>
                <p class="gift-note">Doa restu Anda sangat berarti. Jika memberi adalah tanda kasih, Anda dapat menggunakan rekening berikut.</p>
                <div class="gift-card">
                    <p class="gift-bank">{{ $invitation->bank_name ?? 'Rekening' }}</p>
                    <p class="gift-number">{{ $invitation->bank_account_number ?? '-' }}</p>
                    <p class="gift-owner">{{ $invitation->bank_account_name ?? $invitation->baby_name }}</p>
                    @if($invitation->bank_account_number)<button type="button" class="copy-btn" data-copy="{{ $invitation->bank_account_number }}"><i class="fas fa-copy"></i> Salin</button>@endif
                </div>
            </section>
        @endif

        <section class="card card--dark closing">
            <div class="card-head">
                <p class="kicker">Penutup</p>
                <h2 class="section-title">Terima Kasih</h2>
                <div class="tenun-divider"></div>
            </div>
            <p class="closing-names">{{ $invitation->father_name ?: 'Kami' }} &amp; {{ $invitation->mother_name ?: 'Keluarga' }}</p>
            <p class="closing-note">Atas kehadiran dan doa restunya, kami ucapkan terima kasih.</p>
            <p class="closing-salam">Wassalamu’alaikum Warahmatullahi Wabarakatuh</p>
            <p class="credit">Pinisi Cilik · Weddintation</p>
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
