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
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --cream: #fffaf4;
            --peach: #f7d8c6;
            --pink: #f4c6d4;
            --blue: #cfe4f1;
            --blue-2: #a9cfe6;
            --sage: #b8d4c2;
            --butter: #f6e3a9;
            --ink: #4b3f3a;
            --muted: #8a7a72;
            --line: rgba(138, 122, 114, .16);
            --display: 'Playfair Display', Georgia, serif;
            --sans: 'Quicksand', 'Segoe UI', sans-serif;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { font-family: var(--sans); background: var(--cream); color: var(--ink); line-height: 1.75; overflow-x: hidden; }
        body.locked { overflow: hidden; }
        body::before {
            content: ''; position: fixed; inset: 0; z-index: 0; pointer-events: none;
            background:
                radial-gradient(circle at 12% 14%, rgba(244, 198, 212, .35), transparent 30%),
                radial-gradient(circle at 88% 42%, rgba(207, 228, 241, .45), transparent 32%),
                radial-gradient(circle at 22% 82%, rgba(184, 212, 194, .3), transparent 30%);
        }
        img { display: block; max-width: 100%; }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }

        /* Cover */
        .cover {
            position: fixed; inset: 0; z-index: 9999;
            display: flex; align-items: center; justify-content: center; padding: 18px; overflow: hidden;
            background:
                @if($coverPhoto) linear-gradient(180deg, rgba(255, 250, 244, .58), rgba(255, 250, 244, .88)), url('{{ $coverPhoto }}') center / cover no-repeat, @endif
                linear-gradient(160deg, #fdeee4 0%, #eaf4fa 48%, #f7e7ec 100%);
            transition: transform .9s cubic-bezier(.77, 0, .18, 1) .35s, opacity .7s ease .35s;
        }
        .cover.is-open { transform: translateY(-100%); opacity: 0; pointer-events: none; }
        .cloud { position: absolute; pointer-events: none; opacity: .9; }
        .cloud-1 { top: 4%; left: -30px; width: min(220px, 48vw); animation: cloudDrift 22s ease-in-out infinite; }
        .cloud-2 { bottom: 2%; right: -30px; width: min(250px, 54vw); animation: cloudDrift 26s ease-in-out infinite reverse; }
        @keyframes cloudDrift { 50% { transform: translateX(26px) translateY(-8px); } }
        .balloon { position: absolute; width: min(72px, 16vw); pointer-events: none; animation: balloonBob 7s ease-in-out infinite; transform-origin: bottom center; }
        .balloon-1 { top: 10%; right: 8%; }
        .balloon-2 { bottom: 16%; left: 6%; width: min(52px, 12vw); animation-delay: -2.4s; opacity: .8; }
        @keyframes balloonBob { 50% { transform: translateY(-12px) rotate(4deg); } }
        .confetti { position: absolute; inset: 0; pointer-events: none; overflow: hidden; }
        .confetti span { position: absolute; left: var(--x); top: var(--y); width: 7px; height: 7px; border-radius: 50%; background: var(--c); opacity: .55; animation: confettiFloat var(--d) ease-in-out infinite; animation-delay: var(--delay); }
        @keyframes confettiFloat { 50% { transform: translate3d(var(--dx), var(--dy), 0) scale(1.2); opacity: .9; } }
        .cover-card {
            position: relative; z-index: 3; width: min(430px, 100%); max-height: calc(100vh - 32px);
            padding: 26px 24px 24px; text-align: center;
            background: rgba(255, 255, 255, .78); border: 2px solid #fff; border-radius: 34px;
            box-shadow: 0 22px 60px rgba(150, 118, 100, .18), inset 0 0 0 1px rgba(244, 198, 212, .5);
            backdrop-filter: blur(8px);
            animation: coverIn 1.1s cubic-bezier(.2, .7, .2, 1) both;
            transition: transform .7s ease, opacity .55s ease;
        }
        .cover.is-open .cover-card { transform: scale(.96) translateY(-18px); opacity: 0; }
        @keyframes coverIn { from { opacity: 0; transform: scale(.94) translateY(16px); } to { opacity: 1; transform: none; } }
        .cover-tag { display: inline-flex; align-items: center; gap: 6px; padding: 5px 14px; border-radius: 999px; background: #fff; color: #c07a8c; font-size: .62rem; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; box-shadow: 0 6px 14px rgba(192, 122, 140, .14); }
        .cover-photo {
            width: min(155px, 46vw); aspect-ratio: 1; margin: 14px auto 10px; position: relative; display: grid; place-items: center;
            border-radius: 46% 54% 52% 48% / 48% 46% 54% 52%;
            background: linear-gradient(145deg, #f7d8c6, #cfe4f1);
            border: 5px solid #fff; box-shadow: 0 14px 28px rgba(120, 140, 160, .22);
            overflow: hidden;
        }
        .cover-photo img { width: 100%; height: 100%; object-fit: cover; }
        .cover-photo .monogram { font-family: var(--display); font-size: 2.6rem; color: #a56b7c; }
        .cover-title { font-size: .68rem; font-weight: 700; letter-spacing: .2em; text-transform: uppercase; color: #a56b7c; margin-top: 4px; }
        .cover-names { font-family: var(--display); font-size: clamp(1.7rem, 6.8vw, 2.45rem); font-weight: 700; line-height: 1.15; color: var(--ink); margin: 2px 0; }
        .cover-nick { font-style: italic; color: #8a7a72; font-family: var(--display); font-size: 1rem; }
        .cover-date { font-size: .78rem; color: #7d6d66; margin-top: 4px; letter-spacing: .04em; }
        .cover-countdown { display: flex; justify-content: center; gap: 7px; margin-top: 12px; }
        .count-box { min-width: 48px; padding: 8px 5px 6px; border-radius: 14px; background: #fff; box-shadow: 0 6px 14px rgba(150, 118, 100, .1); }
        .count-box strong { display: block; font-family: var(--display); font-size: 1.05rem; line-height: 1; color: #a56b7c; }
        .count-box small { display: block; margin-top: 3px; font-size: .43rem; letter-spacing: .1em; text-transform: uppercase; color: #a3948c; font-weight: 700; }
        .cover-guest { width: fit-content; max-width: 100%; margin: 12px auto 0; padding: 7px 18px; border-radius: 999px; background: #fff; color: #a3948c; font-size: .6rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; box-shadow: 0 6px 14px rgba(150, 118, 100, .08); }
        .cover-guest strong { display: block; margin-top: 2px; color: var(--ink); font-family: var(--display); font-size: 1.05rem; letter-spacing: 0; text-transform: none; }
        .open-btn { display: inline-flex; align-items: center; gap: 8px; margin-top: 14px; padding: 11px 26px; border: none; border-radius: 999px; background: linear-gradient(135deg, #e8a9b8, #c98d9e); color: #fff; font-size: .64rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; cursor: pointer; box-shadow: 0 10px 22px rgba(201, 141, 158, .35); animation: pulsePink 2.8s ease-in-out infinite; }
        .open-btn:hover { filter: brightness(1.04); }
        @keyframes pulsePink { 0%, 100% { box-shadow: 0 10px 22px rgba(201, 141, 158, .35), 0 0 0 0 rgba(201, 141, 158, .3); } 50% { box-shadow: 0 10px 22px rgba(201, 141, 158, .35), 0 0 0 10px rgba(201, 141, 158, 0); } }

        /* Page */
        .page { position: relative; z-index: 1; padding: 24px 0 110px; }
        .container { width: min(100% - 32px, 720px); margin: 0 auto; }
        .card {
            position: relative; margin-bottom: 20px; padding: 34px 28px;
            background: rgba(255, 255, 255, .82); border: 2px solid #fff; border-radius: 30px;
            box-shadow: 0 16px 36px rgba(150, 118, 100, .1);
            backdrop-filter: blur(5px);
        }
        .card-head { margin-bottom: 20px; text-align: center; }
        .kicker { display: inline-block; padding: 4px 12px; border-radius: 999px; background: #fdeff3; color: #b06e82; font-size: .6rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .section-title { margin-top: 8px; font-family: var(--display); font-size: clamp(1.5rem, 5vw, 2.1rem); font-weight: 700; line-height: 1.18; color: var(--ink); }
        .cloud-divider { display: flex; align-items: center; justify-content: center; gap: 6px; margin-top: 8px; color: #c98d9e; font-size: .7rem; }
        .cloud-divider::before, .cloud-divider::after { content: ''; width: 40px; height: 2px; border-radius: 2px; background: #f4c6d4; }
        .section-text { font-size: .92rem; line-height: 1.85; color: var(--muted); text-align: center; }
        .quote { text-align: center; padding: 14px 16px; border-radius: 20px; background: linear-gradient(135deg, #fff7f2, #f3f9fd); }
        .quote p { font-size: .98rem; font-style: italic; line-height: 1.8; color: #6b5d56; }
        .quote-ref { margin-top: 6px; font-size: .62rem; letter-spacing: .12em; color: #b06e82; text-transform: uppercase; font-weight: 700; }
        .greeting { margin-top: 18px; font-family: var(--display); font-size: 1.08rem; color: #a56b7c; text-align: center; }

        /* Events */
        .event-card { text-align: center; padding: 24px 18px; border-radius: 24px; background: linear-gradient(160deg, #fff7f2, #eef7fc); border: 1px dashed #e7c7d0; }
        .event-icon { width: 50px; height: 50px; margin: 0 auto 10px; display: grid; place-items: center; border-radius: 18px; background: #fff; color: #c98d9e; font-size: 1.1rem; box-shadow: 0 8px 16px rgba(201, 141, 158, .16); }
        .event-title { font-family: var(--display); font-size: 1.15rem; color: var(--ink); }
        .event-date { margin-top: 4px; color: #b06e82; font-size: .82rem; font-weight: 700; letter-spacing: .04em; }
        .event-time { color: var(--muted); font-size: .85rem; }
        .event-place { margin-top: 10px; color: var(--muted); font-size: .88rem; line-height: 1.7; }
        .event-place strong { display: block; color: var(--ink); font-weight: 700; }
        .btn-soft { display: inline-flex; align-items: center; gap: 6px; margin-top: 12px; padding: 9px 17px; border: 1.5px solid #c98d9e; color: #b06e82; background: #fff; font-size: .6rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; border-radius: 999px; }
        .btn-soft:hover { background: #c98d9e; color: #fff; }
        .map-frame { aspect-ratio: 16 / 9; margin-top: 18px; overflow: hidden; border: 4px solid #fff; border-radius: 22px; box-shadow: 0 10px 24px rgba(150, 118, 100, .12); }
        .map-frame iframe { width: 100%; height: 100%; border: 0; display: block; }
        .event-countdown { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; max-width: 440px; margin: 18px auto 0; }
        .event-countdown .count-box { background: #fff; box-shadow: 0 8px 16px rgba(150, 118, 100, .1); }
        .event-countdown .count-box strong { font-size: 1.45rem; }
        .countdown-ended { display: none; text-align: center; margin-top: 14px; font-family: var(--display); color: #b06e82; }

        .notes-list { display: grid; gap: 10px; max-width: 540px; margin: 0 auto; }
        .note-item { display: flex; align-items: center; gap: 10px; padding: 11px 15px; border-radius: 16px; background: #fff; border: 1px solid var(--line); font-size: .87rem; color: var(--muted); font-weight: 500; }
        .note-item i { color: #c98d9e; font-size: .62rem; }

        /* Baby */
        .baby-top { display: flex; flex-direction: column; align-items: center; text-align: center; }
        .baby-photo { width: min(190px, 56vw); aspect-ratio: 1; border-radius: 46% 54% 52% 48% / 48% 46% 54% 52%; overflow: hidden; border: 6px solid #fff; box-shadow: 0 14px 30px rgba(150, 118, 100, .18); background: linear-gradient(145deg, #f7d8c6, #cfe4f1); display: grid; place-items: center; }
        .baby-photo img { width: 100%; height: 100%; object-fit: cover; }
        .baby-photo .monogram { font-family: var(--display); font-size: 3.2rem; color: #a56b7c; }
        .baby-name { margin-top: 14px; font-family: var(--display); font-size: clamp(1.55rem, 5.4vw, 2.2rem); color: var(--ink); line-height: 1.15; }
        .baby-nick { font-style: italic; color: #b06e82; font-family: var(--display); font-size: 1.02rem; }
        .baby-order { color: var(--muted); font-size: .87rem; margin-top: 6px; }
        .baby-order strong { color: var(--ink); font-weight: 700; }
        .baby-meta { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin-top: 12px; }
        .baby-meta span { padding: 6px 14px; border-radius: 999px; background: #fff; border: 1px solid var(--line); font-size: .73rem; color: #7d6d66; font-weight: 600; }
        .meaning-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-top: 22px; }
        .meaning-box { padding: 18px; border-radius: 22px; background: #fff; border: 1px solid var(--line); }
        .meaning-box h3 { font-family: var(--display); font-size: .98rem; color: #a56b7c; margin-bottom: 6px; }
        .meaning-box p { font-size: .85rem; line-height: 1.75; color: var(--muted); }

        /* Gallery */
        .gallery-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; }
        .gallery-item { display: block; aspect-ratio: 4 / 5; overflow: hidden; border-radius: 18px; border: 6px solid #fff; box-shadow: 0 12px 24px rgba(150, 118, 100, .14); background: #f3ece7; }
        .gallery-item:nth-child(odd) { transform: rotate(-1.5deg); }
        .gallery-item:nth-child(even) { transform: rotate(1.5deg); }
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s ease; }
        .gallery-item:hover img { transform: scale(1.05); }

        /* Gift */
        .gift-card { max-width: 420px; margin: 0 auto; padding: 22px 18px; text-align: center; border-radius: 24px; background: #fff; border: 1px dashed #e7c7d0; }
        .gift-note { text-align: center; color: var(--muted); font-size: .86rem; margin-bottom: 12px; }
        .gift-bank { font-family: var(--display); font-size: 1rem; color: #a56b7c; }
        .gift-number { margin: 4px 0 2px; font-size: 1.25rem; color: var(--ink); overflow-wrap: anywhere; font-weight: 600; }
        .gift-owner { color: var(--muted); font-size: .78rem; }
        .copy-btn { margin-top: 10px; padding: 8px 16px; border: none; border-radius: 999px; background: #f4c6d4; color: #7d4658; font-size: .6rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; cursor: pointer; }
        .copy-btn:hover { background: #e8a9b8; color: #fff; }

        /* RSVP */
        .field { display: flex; flex-direction: column; gap: 4px; margin-bottom: 10px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .field label { color: #a56b7c; font-size: .6rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .field input, .field select, .field textarea { width: 100%; padding: 11px 13px; border: 1.5px solid #f0dbe2; background: #fffdfb; color: var(--ink); font-size: .88rem; outline: none; border-radius: 14px; }
        .field input:focus, .field select:focus, .field textarea:focus { border-color: #e8a9b8; }
        .field textarea { min-height: 92px; resize: vertical; }
        .submit-btn { width: 100%; padding: 12px 14px; border: none; border-radius: 14px; background: linear-gradient(135deg, #e8a9b8, #c98d9e); color: #fff; font-size: .64rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; cursor: pointer; }
        .submit-btn:hover { filter: brightness(1.04); }
        .alert { margin-bottom: 12px; padding: 10px 12px; border-radius: 14px; background: #fff5f8; color: #a55a70; font-size: .82rem; border: 1px solid #f4d5de; }
        .alert ul { margin: 0; padding-left: 16px; }
        .wishes { display: grid; gap: 8px; max-height: 340px; margin-top: 16px; overflow-y: auto; }
        .wish { padding: 11px 14px; border-radius: 16px; background: #fff7fa; border: 1px solid #f6dde5; }
        .wish-author { color: #a55a70; font-weight: 700; font-size: .82rem; }
        .wish-text { color: var(--muted); font-size: .8rem; overflow-wrap: anywhere; }

        .closing { text-align: center; background: linear-gradient(160deg, #eaf4fa, #fdeef3); border-color: #fff; }
        .closing-names { font-family: var(--display); font-size: clamp(1.5rem, 5vw, 2.1rem); color: #a56b7c; margin-top: 4px; }
        .closing-note { max-width: 520px; margin: 10px auto 0; color: var(--muted); font-size: .88rem; }
        .closing-salam { margin-top: 14px; color: #8f5868; font-size: .82rem; font-weight: 600; }
        .credit { margin-top: 18px; font-size: .52rem; letter-spacing: .16em; text-transform: uppercase; color: rgba(122, 100, 92, .45); }

        .aq-music-btn { position: fixed; right: 18px; bottom: 24px; z-index: 950; display: grid; place-items: center; width: 44px; height: 44px; border: 2px solid #fff; border-radius: 50%; background: #e8a9b8; color: #fff; cursor: pointer; box-shadow: 0 8px 20px rgba(150, 118, 100, .25); }
        .aq-music-btn.playing i { animation: spin 4s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        @media (max-width: 768px) {
            .container { width: min(100% - 20px, 720px); }
            .card { padding: 28px 18px; border-radius: 24px; }
            .form-row { grid-template-columns: 1fr; gap: 0; }
            .meaning-grid { grid-template-columns: 1fr; }
            .cover-card { padding: 22px 16px 18px; border-radius: 28px; }
            .cloud-1, .cloud-2 { opacity: .6; }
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
            .cloud-1, .cloud-2, .balloon, .confetti span, .cover-card, .open-btn, .aq-music-btn.playing i, .gallery-item img { animation: none !important; transition: none !important; }
            .motion-reveal { opacity: 1 !important; transform: none !important; }
        }
    </style>
</head>
<body class="locked">

<section class="cover" id="cover">
    <img class="cloud cloud-1" src="{{ asset('assets/img/themes/aqiqah/cloud.svg') }}" alt="" aria-hidden="true">
    <img class="cloud cloud-2" src="{{ asset('assets/img/themes/aqiqah/cloud.svg') }}" alt="" aria-hidden="true">
    <img class="balloon balloon-1" src="{{ asset('assets/img/themes/aqiqah/balloon.svg') }}" alt="" aria-hidden="true">
    <img class="balloon balloon-2" src="{{ asset('assets/img/themes/aqiqah/balloon.svg') }}" alt="" aria-hidden="true">
    <div class="confetti" aria-hidden="true">
        @for($i = 0; $i < 16; $i++)
            @php $colors = ['#f4c6d4', '#cfe4f1', '#b8d4c2', '#f6e3a9']; @endphp
            <span style="--x:{{ 5 + ($i * 21) % 90 }}%; --y:{{ 6 + ($i * 27) % 86 }}%; --c:{{ $colors[$i % 4] }}; --d:{{ 5 + ($i % 5) }}s; --delay:-{{ $i % 6 }}s; --dx:{{ ($i % 2 ? 1 : -1) * (7 + ($i % 4) * 3) }}px; --dy:{{ -8 - ($i % 4) * 5 }}px"></span>
        @endfor
    </div>

    <div class="cover-card">
        <span class="cover-tag"><i class="fas fa-cloud"></i> {{ $invitation->event_title }}</span>
        <div class="cover-photo">
            @if($babyPhoto)
                <img src="{{ $babyPhoto }}" alt="Foto {{ $invitation->baby_name }}">
            @else
                <span class="monogram">{{ $initial }}</span>
            @endif
        </div>
        <p class="cover-title">Undangan Tasyakuran</p>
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
                <span class="kicker">Bismillahirrahmanirrahim</span>
                <h2 class="section-title">Selamat Datang</h2>
                <div class="cloud-divider"><i class="fas fa-cloud"></i></div>
            </div>
            <div class="quote">
                @if($invitation->opening_quote)
                    <p>{!! nl2br(e($invitation->opening_quote)) !!}</p>
                @else
                    <p>“Dengan penuh rasa syukur atas kehadiran buah hati kami, kami mengundang Bapak/Ibu/Saudara/i untuk berbagi kebahagiaan di hari tasyakuran aqiqahnya.”</p>
                @endif
            </div>
            <p class="greeting">Assalamu’alaikum Warahmatullahi Wabarakatuh</p>
            <p class="section-text" style="margin-top:8px">Merupakan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa terbaik untuk {{ $invitation->baby_name }}.</p>
        </section>

        <section class="card" id="events">
            <div class="card-head">
                <span class="kicker">Save the Date</span>
                <h2 class="section-title">Waktu &amp; Tempat</h2>
                <div class="cloud-divider"><i class="fas fa-cloud"></i></div>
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
                    <a class="btn-soft" href="{{ $mapUrl }}" target="_blank" rel="noopener"><i class="fas fa-map-marker-alt"></i> Lihat Lokasi</a>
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
                    <span class="kicker">Susunan Acara</span>
                    <h2 class="section-title">Rangkaian Tasyakuran</h2>
                    <div class="cloud-divider"><i class="fas fa-cloud"></i></div>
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
                <span class="kicker">Our Little One</span>
                <h2 class="section-title">Si Kecil</h2>
                <div class="cloud-divider"><i class="fas fa-cloud"></i></div>
            </div>
            <div class="baby-top">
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
                    <span class="kicker">Sweet Moments</span>
                    <h2 class="section-title">Galeri</h2>
                    <div class="cloud-divider"><i class="fas fa-cloud"></i></div>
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
                <span class="kicker">RSVP &amp; Doa</span>
                <h2 class="section-title">Ucapan untuk Si Kecil</h2>
                <div class="cloud-divider"><i class="fas fa-cloud"></i></div>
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
            <section class="gift-card" id="gift" style="margin-bottom:20px">
                <span class="kicker">Tanda Kasih</span>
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
                <span class="kicker">Terima Kasih</span>
                <h2 class="section-title">Sampai Jumpa!</h2>
                <div class="cloud-divider"><i class="fas fa-cloud"></i></div>
            </div>
            <p class="closing-note">Terima kasih atas kehadiran, doa, dan restu yang diberikan untuk buah hati kami. Semoga Allah membalas kebaikan Anda semua.</p>
            <p class="closing-names">{{ $invitation->father_name ?: 'Kami' }} &amp; {{ $invitation->mother_name ?: 'Keluarga' }}</p>
            <p class="closing-salam">Wassalamu’alaikum Warahmatullahi Wabarakatuh</p>
            <p class="credit">Awan Manis · Weddintation</p>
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
