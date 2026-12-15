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
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;600;700;800&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --cream: #fff9e9;
            --paper: #fffdf6;
            --sunny: #f6c453;
            --teal: #2f9e8f;
            --teal-dark: #1f7a6e;
            --leaf: #86b96b;
            --coral: #ef8a72;
            --ink: #3d3a2f;
            --muted: #8a8472;
            --line: rgba(61, 58, 47, .13);
            --display: 'Baloo 2', 'Segoe UI', sans-serif;
            --sans: 'Nunito', 'Segoe UI', sans-serif;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { font-family: var(--sans); background: var(--cream); color: var(--ink); line-height: 1.75; overflow-x: hidden; }
        body.locked { overflow: hidden; }
        body::before { content: ''; position: fixed; inset: 0; z-index: 0; pointer-events: none; background: radial-gradient(circle at 12% 16%, rgba(246, 196, 83, .26), transparent 28%), radial-gradient(circle at 86% 44%, rgba(134, 185, 107, .26), transparent 30%), radial-gradient(circle at 20% 84%, rgba(47, 158, 143, .18), transparent 30%); }
        img { display: block; max-width: 100%; }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }

        /* Cover */
        .cover { position: fixed; inset: 0; z-index: 9999; display: flex; align-items: center; justify-content: center; padding: 16px; overflow: hidden; background: @if($coverPhoto) linear-gradient(180deg, rgba(255, 249, 233, .72), rgba(255, 249, 233, .94)), url('{{ $coverPhoto }}') center / cover no-repeat, @endif linear-gradient(155deg, #fff4d6 0%, #f3faea 52%, #e8f7f3 100%); transition: transform .9s cubic-bezier(.77, 0, .18, 1) .35s, opacity .7s ease .35s; }
        .cover.is-open { transform: translateY(-100%); opacity: 0; pointer-events: none; }
        .cover-animal { position: absolute; pointer-events: none; animation: bob 5.5s ease-in-out infinite; }
        .cover-animal.sun { top: 2%; right: 5%; width: min(110px, 24vw); animation: spinSlow 40s linear infinite; }
        @keyframes spinSlow { to { transform: rotate(360deg); } }
        .cover-animal.giraffe { top: 5%; left: 3%; width: min(96px, 22vw); }
        .cover-animal.elephant { bottom: 3%; right: 3%; width: min(112px, 26vw); animation-delay: -2s; }
        .cover-animal.bird { bottom: 8%; left: 4%; width: min(92px, 22vw); animation-delay: -1s; }
        @keyframes bob { 50% { transform: translateY(-9px) rotate(-2deg); } }
        .confetti { position: absolute; inset: 0; pointer-events: none; overflow: hidden; }
        .confetti span { position: absolute; left: var(--x); top: var(--y); width: var(--s); height: var(--s); border-radius: 50%; background: var(--c); opacity: .55; animation: floatDot var(--d) ease-in-out infinite; animation-delay: var(--delay); }
        @keyframes floatDot { 50% { transform: translate3d(var(--dx), var(--dy), 0) rotate(30deg); opacity: .95; } }
        .cover-card { position: relative; z-index: 3; width: min(430px, 100%); max-height: calc(100vh - 30px); padding: 24px 22px 22px; text-align: center; background: rgba(255, 253, 246, .9); border: 3px solid #fff; border-radius: 40px; box-shadow: 0 22px 55px rgba(47, 158, 143, .18), inset 0 0 0 2px rgba(246, 196, 83, .35); backdrop-filter: blur(8px); animation: coverIn 1.05s cubic-bezier(.2, .8, .2, 1) both; transition: transform .7s ease, opacity .55s ease; }
        .cover.is-open .cover-card { transform: scale(.95) translateY(-16px); opacity: 0; }
        @keyframes coverIn { from { opacity: 0; transform: translateY(20px) scale(.94); } to { opacity: 1; transform: none; } }
        .cover-tag { display: inline-flex; align-items: center; gap: 6px; padding: 5px 15px; border-radius: 999px; background: var(--sunny); color: #5b430f; font-family: var(--display); font-weight: 700; font-size: .72rem; letter-spacing: .06em; text-transform: uppercase; box-shadow: 0 6px 14px rgba(246, 196, 83, .32); }
        .cover-photo { width: min(160px, 46vw); aspect-ratio: 1; margin: 14px auto 10px; border-radius: 42% 58% 55% 45% / 48% 44% 56% 52%; overflow: hidden; border: 6px solid #fff; background: linear-gradient(145deg, #ffe9b8, #cdeee8); box-shadow: 0 14px 28px rgba(47, 158, 143, .2); display: grid; place-items: center; animation: blob 8s ease-in-out infinite; }
        @keyframes blob { 50% { border-radius: 55% 45% 48% 52% / 44% 56% 44% 56%; } }
        .cover-photo img { width: 100%; height: 100%; object-fit: cover; }
        .cover-photo .monogram { font-family: var(--display); font-size: 2.8rem; font-weight: 800; color: var(--teal-dark); }
        .cover-names { font-family: var(--display); font-size: clamp(1.7rem, 6.8vw, 2.55rem); font-weight: 800; line-height: 1.1; color: var(--ink); margin: 2px 0; }
        .cover-nick { font-style: italic; font-weight: 700; color: var(--teal); font-size: 1rem; }
        .cover-event { display: inline-block; margin-top: 4px; font-family: var(--display); font-weight: 700; font-size: .8rem; color: var(--coral); letter-spacing: .06em; text-transform: uppercase; }
        .cover-date { font-size: .8rem; font-weight: 700; color: var(--muted); margin-top: 2px; }
        .cover-countdown { display: flex; justify-content: center; gap: 7px; margin-top: 11px; }
        .count-box { min-width: 48px; padding: 7px 5px 6px; border-radius: 14px; background: #fff; box-shadow: 0 6px 14px rgba(61, 58, 47, .09); }
        .count-box strong { display: block; font-family: var(--display); font-size: 1.08rem; font-weight: 800; line-height: 1; color: var(--teal-dark); }
        .count-box small { display: block; margin-top: 3px; font-size: .43rem; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; color: var(--muted); }
        .cover-guest { width: fit-content; max-width: 100%; margin: 11px auto 0; padding: 6px 18px; border-radius: 999px; background: #fff; color: var(--muted); font-size: .6rem; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; box-shadow: 0 6px 14px rgba(61, 58, 47, .07); }
        .cover-guest strong { display: block; margin-top: 2px; color: var(--ink); font-family: var(--display); font-size: 1.08rem; font-weight: 700; letter-spacing: 0; text-transform: none; }
        .open-btn { display: inline-flex; align-items: center; gap: 8px; margin-top: 13px; padding: 11px 26px; border: none; border-radius: 999px; background: var(--teal); color: #fff; font-family: var(--display); font-size: .8rem; font-weight: 700; letter-spacing: .04em; cursor: pointer; box-shadow: 0 10px 22px rgba(47, 158, 143, .3); animation: pulseTeal 2.8s ease-in-out infinite; }
        .open-btn:hover { background: var(--teal-dark); }
        @keyframes pulseTeal { 0%, 100% { box-shadow: 0 10px 22px rgba(47, 158, 143, .3), 0 0 0 0 rgba(47, 158, 143, .28); } 50% { box-shadow: 0 10px 22px rgba(47, 158, 143, .3), 0 0 0 10px rgba(47, 158, 143, 0); } }

        /* Page */
        .page { position: relative; z-index: 1; padding: 22px 0 110px; }
        .container { width: min(100% - 32px, 720px); margin: 0 auto; }
        .card { position: relative; margin-bottom: 20px; padding: 34px 28px; background: var(--paper); border: 2px solid #fff; border-radius: 30px; box-shadow: 0 16px 36px rgba(61, 58, 47, .09); }
        .card-head { margin-bottom: 20px; text-align: center; }
        .kicker { display: inline-block; padding: 4px 13px; border-radius: 999px; background: #fff1c9; color: #8a640f; font-family: var(--display); font-size: .72rem; font-weight: 700; letter-spacing: .04em; }
        .kicker.teal { background: #dcf3ef; color: var(--teal-dark); }
        .kicker.coral { background: #fde6df; color: #b6533b; }
        .section-title { margin-top: 7px; font-family: var(--display); font-size: clamp(1.55rem, 5vw, 2.15rem); font-weight: 800; line-height: 1.15; color: var(--ink); }
        .dot-divider { display: flex; align-items: center; justify-content: center; gap: 6px; margin-top: 8px; }
        .dot-divider span { width: 7px; height: 7px; border-radius: 50%; background: var(--sunny); display: inline-block; }
        .dot-divider span:nth-child(2) { background: var(--teal); }
        .dot-divider span:nth-child(3) { background: var(--coral); }
        .section-text { font-size: .93rem; line-height: 1.85; color: var(--muted); text-align: center; }
        .quote { text-align: center; padding: 14px 16px; border-radius: 20px; background: #fff4d8; }
        .quote p { font-family: var(--display); font-weight: 600; font-size: 1rem; line-height: 1.75; color: #5b430f; }
        .quote-ref { margin-top: 6px; font-size: .62rem; font-weight: 800; letter-spacing: .1em; color: #a37a1a; text-transform: uppercase; }
        .greeting { margin-top: 18px; font-family: var(--display); font-size: 1.05rem; font-weight: 700; color: var(--teal-dark); text-align: center; }

        /* Baby */
        .baby-top { text-align: center; }
        .baby-photo { width: min(185px, 52vw); aspect-ratio: 1; margin: 0 auto 14px; border-radius: 42% 58% 55% 45% / 48% 44% 56% 52%; overflow: hidden; border: 6px solid #fff; background: linear-gradient(145deg, #ffe9b8, #cdeee8); box-shadow: 0 14px 28px rgba(47, 158, 143, .18); display: grid; place-items: center; }
        .baby-photo img { width: 100%; height: 100%; object-fit: cover; }
        .baby-photo .monogram { font-family: var(--display); font-size: 3rem; font-weight: 800; color: var(--teal-dark); }
        .baby-name { font-family: var(--display); font-size: clamp(1.6rem, 5.5vw, 2.25rem); font-weight: 800; color: var(--ink); line-height: 1.12; }
        .baby-nick { font-style: italic; font-weight: 700; color: var(--coral); font-size: 1rem; }
        .baby-order { color: var(--muted); font-size: .88rem; margin-top: 6px; }
        .baby-order strong { color: var(--ink); }
        .baby-meta { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin-top: 12px; }
        .baby-meta span { padding: 6px 14px; border-radius: 999px; background: #f0f8ee; border: 1px solid #d9ead3; font-size: .74rem; font-weight: 700; color: #4f7a3f; }
        .meaning-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-top: 22px; }
        .meaning-box { padding: 18px; border-radius: 20px; background: #fff6e0; border: 2px dashed #f2d692; }
        .meaning-box.teal { background: #e9f8f5; border-color: #b3e2db; }
        .meaning-box h3 { font-family: var(--display); font-size: 1rem; font-weight: 700; color: var(--teal-dark); margin-bottom: 5px; }
        .meaning-box p { font-size: .86rem; line-height: 1.75; color: var(--muted); }

        /* Events */
        .event-card { text-align: center; padding: 24px 18px; border-radius: 24px; background: #eef9f7; border: 2px dashed #acdcd5; }
        .event-card .event-icon { width: 52px; height: 52px; margin: 0 auto 10px; display: grid; place-items: center; border-radius: 18px; background: var(--teal); color: #fff; font-size: 1.1rem; transform: rotate(-4deg); }
        .event-title { font-family: var(--display); font-size: 1.18rem; font-weight: 700; color: var(--ink); }
        .event-date { color: var(--teal-dark); font-weight: 800; font-size: .84rem; margin-top: 4px; }
        .event-time { color: var(--muted); font-size: .86rem; }
        .event-place { margin-top: 10px; color: var(--muted); font-size: .88rem; line-height: 1.7; }
        .event-place strong { display: block; color: var(--ink); }
        .btn-fun { display: inline-flex; align-items: center; gap: 6px; margin-top: 12px; padding: 9px 17px; border: none; border-radius: 999px; background: var(--coral); color: #fff; font-family: var(--display); font-weight: 700; font-size: .78rem; box-shadow: 0 8px 16px rgba(239, 138, 114, .28); }
        .btn-fun:hover { filter: brightness(.96); }
        .map-frame { aspect-ratio: 16 / 9; margin-top: 18px; overflow: hidden; border: 5px solid #fff; border-radius: 22px; box-shadow: 0 10px 24px rgba(61, 58, 47, .1); }
        .map-frame iframe { width: 100%; height: 100%; border: 0; display: block; }
        .event-countdown { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; max-width: 440px; margin: 18px auto 0; }
        .event-countdown .count-box { box-shadow: 0 8px 16px rgba(61, 58, 47, .08); }
        .event-countdown .count-box strong { font-size: 1.5rem; }
        .countdown-ended { display: none; text-align: center; margin-top: 14px; font-family: var(--display); font-weight: 700; color: var(--teal-dark); }

        .notes-list { display: grid; gap: 10px; max-width: 540px; margin: 0 auto; }
        .note-item { display: flex; align-items: center; gap: 10px; padding: 11px 15px; border-radius: 16px; background: #fff4d8; font-size: .87rem; font-weight: 600; color: #6f571c; }
        .note-item i { color: var(--coral); font-size: .62rem; }

        /* Gallery */
        .gallery-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; }
        .gallery-item { display: block; aspect-ratio: 4 / 5; overflow: hidden; border-radius: 24px; border: 5px solid #fff; box-shadow: 0 12px 24px rgba(61, 58, 47, .12); background: #f5eedb; }
        .gallery-item:nth-child(odd) { transform: rotate(-1.5deg); }
        .gallery-item:nth-child(even) { transform: rotate(1.5deg); }
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s ease; }
        .gallery-item:hover img { transform: scale(1.05); }

        /* Gift */
        .gift-card { max-width: 420px; margin: 0 auto; padding: 22px 18px; text-align: center; border-radius: 24px; background: #eef9f7; border: 2px dashed #acdcd5; }
        .gift-note { text-align: center; color: var(--muted); font-size: .87rem; margin-bottom: 12px; }
        .gift-bank { font-family: var(--display); font-weight: 700; font-size: 1rem; color: var(--teal-dark); }
        .gift-number { margin: 4px 0 2px; font-size: 1.25rem; font-weight: 800; color: var(--ink); overflow-wrap: anywhere; }
        .gift-owner { color: var(--muted); font-size: .78rem; }
        .copy-btn { margin-top: 10px; padding: 8px 16px; border: none; border-radius: 999px; background: var(--teal); color: #fff; font-family: var(--display); font-weight: 700; font-size: .78rem; cursor: pointer; }
        .copy-btn:hover { background: var(--teal-dark); }

        /* RSVP */
        .field { display: flex; flex-direction: column; gap: 4px; margin-bottom: 10px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .field label { color: var(--teal-dark); font-family: var(--display); font-weight: 700; font-size: .78rem; }
        .field input, .field select, .field textarea { width: 100%; padding: 11px 13px; border: 2px solid #e9e3d2; background: #fffdf6; color: var(--ink); font-size: .9rem; outline: none; border-radius: 14px; }
        .field input:focus, .field select:focus, .field textarea:focus { border-color: var(--teal); }
        .field textarea { min-height: 92px; resize: vertical; }
        .submit-btn { width: 100%; padding: 12px 14px; border: none; border-radius: 14px; background: var(--teal); color: #fff; font-family: var(--display); font-size: .9rem; font-weight: 700; cursor: pointer; }
        .submit-btn:hover { background: var(--teal-dark); }
        .alert { margin-bottom: 12px; padding: 10px 12px; border-radius: 14px; background: #e9f8f5; color: var(--teal-dark); font-size: .84rem; font-weight: 600; border: 1px solid #b3e2db; }
        .alert ul { margin: 0; padding-left: 16px; }
        .wishes { display: grid; gap: 8px; max-height: 340px; margin-top: 16px; overflow-y: auto; }
        .wish { padding: 11px 14px; border-radius: 16px; background: #fff4d8; }
        .wish-author { color: #8a640f; font-weight: 800; font-size: .84rem; }
        .wish-text { color: var(--muted); font-size: .82rem; overflow-wrap: anywhere; }

        .closing { text-align: center; background: linear-gradient(160deg, #e9f8f5, #fff4d8); border-color: #fff; }
        .closing-names { font-family: var(--display); font-size: clamp(1.5rem, 5vw, 2.1rem); font-weight: 800; color: var(--teal-dark); margin-top: 4px; }
        .closing-note { max-width: 520px; margin: 10px auto 0; color: var(--muted); font-size: .88rem; }
        .closing-salam { margin-top: 14px; color: #4f7a3f; font-size: .84rem; font-weight: 700; }
        .credit { margin-top: 18px; font-size: .52rem; letter-spacing: .16em; text-transform: uppercase; color: rgba(138, 132, 114, .55); }

        .aq-music-btn { position: fixed; right: 18px; bottom: 24px; z-index: 950; display: grid; place-items: center; width: 44px; height: 44px; border: 2px solid #fff; border-radius: 50%; background: var(--coral); color: #fff; cursor: pointer; box-shadow: 0 8px 20px rgba(239, 138, 114, .3); }
        .aq-music-btn.playing i { animation: spin 4s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        @media (max-width: 768px) {
            .container { width: min(100% - 20px, 720px); }
            .card { padding: 28px 18px; border-radius: 24px; }
            .form-row { grid-template-columns: 1fr; gap: 0; }
            .meaning-grid { grid-template-columns: 1fr; }
            .cover-card { padding: 22px 16px 18px; border-radius: 30px; }
            .cover-animal.giraffe, .cover-animal.bird { opacity: .55; }
        }
        @media (max-width: 420px) {
            .cover-names { font-size: 1.55rem; }
            .cover-countdown { gap: 4px; }
            .count-box { min-width: 40px; padding: 6px 3px 5px; }
            .count-box strong { font-size: .9rem; }
            .count-box small { font-size: .38rem; }
            .gallery-grid { gap: 9px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .cover-animal, .cover-card, .cover-photo, .open-btn, .confetti span, .aq-music-btn.playing i, .gallery-item img { animation: none !important; transition: none !important; }
            .motion-reveal { opacity: 1 !important; transform: none !important; }
        }
    </style>
</head>
<body class="locked">

<section class="cover" id="cover">
    <img class="cover-animal sun" src="{{ asset('assets/img/themes/aqiqah/sun.svg') }}" alt="" aria-hidden="true">
    <img class="cover-animal giraffe" src="{{ asset('assets/img/themes/aqiqah/giraffe.svg') }}" alt="" aria-hidden="true">
    <img class="cover-animal elephant" src="{{ asset('assets/img/themes/aqiqah/elephant.svg') }}" alt="" aria-hidden="true">
    <img class="cover-animal bird" src="{{ asset('assets/img/themes/aqiqah/bird.svg') }}" alt="" aria-hidden="true">
    <div class="confetti" aria-hidden="true">
        @php $colors = ['#f6c453', '#2f9e8f', '#86b96b', '#ef8a72']; @endphp
        @for($i = 0; $i < 18; $i++)
            <span style="--x:{{ 5 + ($i * 19) % 90 }}%; --y:{{ 5 + ($i * 23) % 88 }}%; --c:{{ $colors[$i % 4] }}; --s:{{ 6 + ($i % 3) * 2 }}px; --d:{{ 4 + ($i % 5) }}s; --delay:-{{ $i % 6 }}s; --dx:{{ ($i % 2 ? 1 : -1) * (8 + ($i % 4) * 4) }}px; --dy:{{ -10 - ($i % 4) * 5 }}px"></span>
        @endfor
    </div>

    <div class="cover-card">
        <span class="cover-tag"><i class="fas fa-star"></i> {{ $invitation->event_title }}</span>
        <div class="cover-photo">
            @if($babyPhoto)<img src="{{ $babyPhoto }}" alt="Foto {{ $invitation->baby_name }}">@else<span class="monogram">{{ $initial }}</span>@endif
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
                <span class="kicker">Bismillahirrahmanirrahim</span>
                <h2 class="section-title">Selamat Datang!</h2>
                <div class="dot-divider"><span></span><span></span><span></span></div>
            </div>
            <div class="quote">
                @if($invitation->opening_quote)
                    <p>{!! nl2br(e($invitation->opening_quote)) !!}</p>
                @else
                    <p>Dengan penuh rasa syukur atas kehadiran buah hati kami, kami mengundang Bapak/Ibu/Saudara/i untuk berbagi kebahagiaan di hari tasyakuran aqiqahnya.</p>
                @endif
            </div>
            <p class="greeting">Assalamu’alaikum Warahmatullahi Wabarakatuh</p>
            <p class="section-text" style="margin-top:8px">Merupakan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa terbaik untuk {{ $invitation->baby_name }}.</p>
        </section>

        <section class="card" id="baby">
            <div class="card-head">
                <span class="kicker teal">Our Little Star</span>
                <h2 class="section-title">Si Kecil</h2>
                <div class="dot-divider"><span></span><span></span><span></span></div>
            </div>
            <div class="baby-top">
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
                    @if($invitation->parents_message)<div class="meaning-box teal"><h3>Doa &amp; Harapan</h3><p>{!! nl2br(e($invitation->parents_message)) !!}</p></div>@endif
                </div>
            @endif
        </section>

        <section class="card" id="events">
            <div class="card-head">
                <span class="kicker coral">Save the Date</span>
                <h2 class="section-title">Waktu &amp; Tempat</h2>
                <div class="dot-divider"><span></span><span></span><span></span></div>
            </div>
            <div class="event-card">
                <div class="event-icon"><i class="fas fa-calendar-days"></i></div>
                <h3 class="event-title">{{ $invitation->event_title }}</h3>
                <p class="event-date">{{ $eventDate }}</p>
                <p class="event-time">{{ $eventTime }} WIB — selesai</p>
                <p class="event-place"><strong>{{ $invitation->venue_name ?? 'Tempat Acara' }}</strong>{{ $invitation->venue_address ?? 'Alamat akan segera diinformasikan' }}</p>
                @if($mapUrl)<a class="btn-fun" href="{{ $mapUrl }}" target="_blank" rel="noopener"><i class="fas fa-map-marker-alt"></i> Lihat Lokasi</a>@endif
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

        @if(count($notes))
            <section class="card" id="notes">
                <div class="card-head">
                    <span class="kicker">Susunan Acara</span>
                    <h2 class="section-title">Rangkaian Tasyakuran</h2>
                    <div class="dot-divider"><span></span><span></span><span></span></div>
                </div>
                <div class="notes-list">
                    @foreach($notes as $note)<div class="note-item"><i class="fas fa-star"></i><span>{{ $note }}</span></div>@endforeach
                </div>
            </section>
        @endif

        @if(count($gallery))
            <section class="card" id="gallery">
                <div class="card-head">
                    <span class="kicker coral">Sweet Moments</span>
                    <h2 class="section-title">Galeri</h2>
                    <div class="dot-divider"><span></span><span></span><span></span></div>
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
                <span class="kicker teal">RSVP &amp; Doa</span>
                <h2 class="section-title">Ucapan untuk Si Kecil</h2>
                <div class="dot-divider"><span></span><span></span><span></span></div>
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
                <span class="kicker teal">Tanda Kasih</span>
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
                <span class="kicker">Terima Kasih</span>
                <h2 class="section-title">Sampai Jumpa!</h2>
                <div class="dot-divider"><span></span><span></span><span></span></div>
            </div>
            <p class="closing-note">Terima kasih atas kehadiran, doa, dan restu yang diberikan untuk buah hati kami. Semoga Allah membalas kebaikan Anda semua.</p>
            <p class="closing-names">{{ $invitation->father_name ?: 'Kami' }} &amp; {{ $invitation->mother_name ?: 'Keluarga' }}</p>
            <p class="closing-salam">Wassalamu’alaikum Warahmatullahi Wabarakatuh</p>
            <p class="credit">Kebun Ceria · Weddintation</p>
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
