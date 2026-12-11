@php
    $brideInitial = mb_strtoupper(mb_substr($invitation->bride_name ?? 'P', 0, 1));
    $groomInitial = mb_strtoupper(mb_substr($invitation->groom_name ?? 'P', 0, 1));
    $guestName = $guestName ?? request('to', request('guest', 'Tamu Undangan'));

    $weddingTime = $invitation->wedding_time ? substr((string) $invitation->wedding_time, 0, 5) : '10:00';
    $akadTime = $invitation->akad_time ? substr((string) $invitation->akad_time, 0, 5) : $weddingTime;

    $countdownTarget = null;
    if ($invitation->wedding_date) {
        try {
            $countdownTarget = $invitation->wedding_date->copy()->setTimeFromTimeString($weddingTime);
        } catch (\Throwable $e) {
            $countdownTarget = $invitation->wedding_date->copy()->setTime(10, 0);
        }
    }

    $mapQuery = trim(implode(' ', array_filter([
        $invitation->reception_venue ?? $invitation->venue_name,
        $invitation->reception_address ?? $invitation->venue_address,
    ])));
    if ($mapQuery === '' && $invitation->venue_map_link && preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $invitation->venue_map_link, $mapMatch)) {
        $mapQuery = $mapMatch[1].','.$mapMatch[2];
    }
    $mapEmbedUrl = $mapQuery !== '' ? 'https://www.google.com/maps?q='.rawurlencode($mapQuery).'&output=embed' : null;

    $mapLink = function (?string $name, ?string $address): ?string {
        $query = trim(($name ?? '').' '.($address ?? ''));
        return $query !== '' ? 'https://www.google.com/maps?q='.rawurlencode($query) : null;
    };
    $akadMapUrl = $invitation->venue_map_link ?: $mapLink($invitation->venue_name, $invitation->venue_address);
    $receptionMapUrl = $mapLink($invitation->reception_venue ?? $invitation->venue_name, $invitation->reception_address ?? $invitation->venue_address) ?: $invitation->venue_map_link;

    $calendarUrl = null;
    if ($invitation->wedding_date && $countdownTarget) {
        $calendarEnd = $countdownTarget->copy()->addHours(3);
        $location = trim(($invitation->reception_venue ?? $invitation->venue_name ?? '').' '.($invitation->reception_address ?? $invitation->venue_address ?? ''));
        $calendarUrl = 'https://www.google.com/calendar/render?action=TEMPLATE'
            .'&text='.rawurlencode('Pernikahan '.$invitation->couple_title)
            .'&dates='.$countdownTarget->format('Ymd\THis').'/'.$calendarEnd->format('Ymd\THis')
            .'&ctz=Asia/Jakarta&location='.rawurlencode($location);
    }

    $instagramHandle = function (?string $value): ?string {
        if (! $value) return null;
        $value = preg_replace('~^https?://(www\.)?instagram\.com/~i', '', trim($value));
        $value = trim($value, "@/ \t\n\r\0\x0B");
        return $value !== '' ? $value : null;
    };
    $brideInstagram = $instagramHandle($invitation->bride_instagram);
    $groomInstagram = $instagramHandle($invitation->groom_instagram);
    $gallery = array_slice($invitation->gallery_photo_urls ?? [], 0, 12);
    $milestones = $invitation->love_story_milestones ?? [];
    $hasStory = ($milestones && count($milestones) > 0) || $invitation->love_story;
    $hasAdat = filled($invitation->adat_notes);

    $musicSource = $invitation->custom_music;
    $musicUrl = null;
    $musicType = 'audio/mpeg';
    if ($musicSource) {
        $musicUrl = str_starts_with($musicSource, 'http')
            ? $musicSource
            : (str_starts_with($musicSource, 'music/') ? asset($musicSource) : asset('storage/'.$musicSource));
        $musicExtension = strtolower(pathinfo(parse_url($musicSource, PHP_URL_PATH) ?: $musicSource, PATHINFO_EXTENSION));
        $musicType = in_array($musicExtension, ['m4a', 'mp4'], true) ? 'audio/mp4' : 'audio/mpeg';
    }
@endphp

@php
    $musicUrl = $invitation->background_music_url;
    $musicType = $invitation->background_music_type;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="{{ $invitation->couple_title }} — Undangan Pernikahan Adat Bugis">
    <title>Panggaukeng Ri Esso Mappasilariang — {{ $invitation->couple_title }}</title>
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
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            z-index: 0;
            background: url('{{ asset('assets/img/themes/basic-bugis/tenun.svg') }}') repeat;
            opacity: .22;
            animation: tenunDrift 55s linear infinite;
            pointer-events: none;
        }
        @keyframes tenunDrift { to { background-position: 240px 240px; } }
        img { display: block; max-width: 100%; }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }
        .container { width: min(100% - 36px, 760px); margin: 0 auto; position: relative; z-index: 1; }
        .center { text-align: center; }

        .cover {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 18px;
            overflow: hidden;
            background:
                radial-gradient(circle at 50% 34%, rgba(43, 138, 131, .18), transparent 38%),
                linear-gradient(180deg, rgba(20, 2, 5, .55), rgba(20, 2, 5, .94)),
                url('{{ asset('assets/img/themes/basic-bugis/tenun.svg') }}') var(--maroon-2);
            transition: transform .9s cubic-bezier(.77, 0, .18, 1) .38s, opacity .7s ease .38s;
        }
        .cover.is-open { transform: translateY(-100%); opacity: 0; pointer-events: none; }
        .cover-pinisi {
            position: absolute;
            bottom: 4px;
            left: 50%;
            width: min(280px, 72vw);
            transform: translateX(-50%);
            opacity: .35;
            pointer-events: none;
            animation: pinisiSway 8s ease-in-out infinite;
        }
        @keyframes pinisiSway { 50% { transform: translate(-50%, 5px) rotate(-1.5deg); } }
        .cover-corner { position: absolute; width: min(170px, 28vw); opacity: .5; pointer-events: none; }
        .cover-corner--tl { top: 0; left: 0; }
        .cover-corner--br { right: 0; bottom: 0; transform: rotate(180deg); }
        .gold-dust { position: absolute; inset: 0; z-index: 0; pointer-events: none; overflow: hidden; }
        .gold-dust span { position: absolute; left: var(--x); top: var(--y); width: 3px; height: 3px; border-radius: 50%; background: var(--gold-light); box-shadow: 0 0 9px rgba(240, 210, 122, .7); animation: dustFloat var(--d) ease-in-out infinite; animation-delay: var(--delay); opacity: .7; }
        @keyframes dustFloat { 0%, 100% { transform: translate3d(0, 0, 0); opacity: .15; } 50% { transform: translate3d(var(--dx), var(--dy), 0); opacity: .95; } }
        .cover-card {
            position: relative;
            z-index: 3;
            width: min(430px, 100%);
            max-height: calc(100vh - 36px);
            padding: 18px 22px 22px;
            text-align: center;
            border: 1px solid var(--line);
            outline: 1px solid rgba(43, 138, 131, .35);
            outline-offset: 7px;
            background: rgba(43, 4, 9, .58);
            backdrop-filter: blur(3px);
            animation: coverIn 1.1s cubic-bezier(.2, .7, .2, 1) both;
            transition: transform .7s ease, opacity .55s ease;
        }
        .cover.is-open .cover-card { transform: scale(.96) translateY(-18px); opacity: 0; }
        @keyframes coverIn { from { opacity: 0; transform: scale(.92); } to { opacity: 1; transform: none; } }
        .lontara { font-family: var(--bugis); font-size: clamp(1.5rem, 4.6vw, 1.9rem); letter-spacing: .04em; color: var(--gold-light); margin-bottom: 10px; animation: lontaraGlow 5s ease-in-out infinite; }
        @keyframes lontaraGlow { 50% { text-shadow: 0 0 20px rgba(240, 210, 122, .55); } }
        .cover-photo-wrap { position: relative; width: min(220px, 55vw); margin: 0 auto 14px; }
        .cover-photo {
            width: 100%;
            aspect-ratio: 1;
            overflow: hidden;
            clip-path: polygon(50% 0, 100% 50%, 50% 100%, 0 50%);
            border: 2px solid var(--gold);
            background: var(--maroon-3);
            transform: scale(.92);
            box-shadow: 0 0 0 1px rgba(212, 175, 55, .4);
        }
        .cover-photo img { width: 100%; height: 100%; object-fit: cover; }
        .cover-label { font-size: .58rem; letter-spacing: .24em; text-transform: uppercase; color: var(--teal); }
        .cover-names { margin: 4px 0 0; font-family: var(--display); font-size: clamp(1.65rem, 6.5vw, 2.4rem); font-weight: 700; line-height: 1.1; color: var(--cream); }
        .cover-names span { display: block; }
        .cover-names em { display: block; font-family: var(--serif); font-size: .55em; font-style: italic; color: var(--gold); }
        .cover-sub { margin-top: 5px; color: var(--gold-light); font-size: .62rem; letter-spacing: .1em; }
        .cover-date { margin-top: 5px; color: var(--muted); font-size: .68rem; letter-spacing: .1em; text-transform: uppercase; }
        .cover-countdown { display: flex; justify-content: center; gap: 7px; margin-top: 12px; }
        .count-box { min-width: 45px; padding: 7px 5px 6px; border: 1px solid rgba(43, 138, 131, .55); background: rgba(0, 0, 0, .2); }
        .count-box strong { display: block; font-family: var(--display); font-size: 1rem; line-height: 1; color: var(--gold-light); }
        .count-box small { display: block; margin-top: 3px; font-size: .43rem; letter-spacing: .08em; text-transform: uppercase; color: var(--muted); }
        .cover-guest { width: fit-content; max-width: 100%; margin: 12px auto 0; padding: 6px 18px; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); color: var(--muted); font-size: .6rem; letter-spacing: .12em; text-transform: uppercase; }
        .cover-guest strong { display: block; margin-top: 2px; color: var(--cream); font-family: var(--serif); font-size: 1rem; letter-spacing: 0; text-transform: none; }
        .open-btn { display: inline-flex; align-items: center; gap: 8px; margin-top: 13px; padding: 10px 22px; border: 1px solid var(--gold); border-radius: 999px; background: var(--gold); color: var(--maroon); font-size: .62rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; cursor: pointer; animation: pulseGold 2.8s ease-in-out infinite; }
        .open-btn:hover { background: var(--gold-light); }
        @keyframes pulseGold { 0%, 100% { box-shadow: 0 0 0 0 rgba(212, 175, 55, .3); } 50% { box-shadow: 0 0 0 9px rgba(212, 175, 55, 0); } }

        .page { position: relative; z-index: 1; padding: 16px 0 90px; }
        .top-nav { position: sticky; top: 0; z-index: 900; margin-bottom: 16px; background: rgba(30, 3, 7, .96); border-bottom: 1px solid var(--line); backdrop-filter: blur(10px); }
        .top-nav-inner { display: flex; align-items: center; justify-content: space-between; gap: 18px; padding: 11px 18px; }
        .top-nav-brand { font-family: var(--display); font-size: .9rem; color: var(--gold-light); }
        .top-nav-links { display: flex; gap: 18px; }
        .top-nav-links a { font-size: .58rem; letter-spacing: .1em; text-transform: uppercase; color: var(--muted); }
        .top-nav-links a:hover { color: var(--gold-light); }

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
        .section-text { font-size: .9rem; line-height: 1.85; color: #6b5148; }
        .card--dark .section-text { color: var(--muted); }

        .quote { text-align: center; padding: 5px 0 10px; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); }
        .quote p { font-size: 1rem; font-style: italic; line-height: 1.8; color: #6b5148; }
        .quote-ref { margin-top: 7px; font-size: .6rem; letter-spacing: .14em; color: var(--teal); }
        .greeting { margin-top: 22px; font-family: var(--display); font-size: 1.1rem; color: var(--maroon); }

        .couple-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 22px; text-align: center; }
        .couple-photo { width: min(185px, 42vw); aspect-ratio: 1; margin: 0 auto 12px; overflow: hidden; clip-path: polygon(50% 0, 100% 50%, 50% 100%, 0 50%); background: var(--cream-2); box-shadow: 0 0 0 1px var(--gold); }
        .couple-photo img { width: 100%; height: 100%; object-fit: cover; }
        .role { font-size: .55rem; letter-spacing: .2em; text-transform: uppercase; color: var(--teal); }
        .couple-name { font-family: var(--display); font-size: clamp(1.3rem, 4vw, 1.8rem); color: var(--maroon); line-height: 1.15; margin: 2px 0 4px; }
        .couple-parents { color: #7a5e52; font-size: .78rem; line-height: 1.7; }
        .couple-parents strong { color: var(--maroon); font-weight: 500; }
        .ig-link { display: inline-flex; gap: 5px; margin-top: 7px; color: var(--teal); font-size: .62rem; }
        .events { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
        .event { padding: 18px; border: 1px solid rgba(43, 138, 131, .35); background: rgba(255, 249, 236, .55); }
        .event-title { font-family: var(--display); font-size: 1.05rem; color: var(--maroon); }
        .event-date { margin-top: 4px; color: var(--teal); font-size: .75rem; font-weight: 600; }
        .event-time { color: #7a5e52; font-size: .75rem; }
        .event-place { margin-top: 8px; color: #6b5148; font-size: .8rem; line-height: 1.7; }
        .event-place strong { display: block; color: var(--maroon); font-weight: 600; }
        .gold-btn { display: inline-flex; align-items: center; gap: 6px; margin-top: 10px; padding: 7px 12px; border: 1px solid var(--gold); color: var(--maroon); font-size: .56rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
        .gold-btn:hover { background: var(--gold); }
        .map-frame { aspect-ratio: 16/9; margin-top: 18px; overflow: hidden; border: 4px solid var(--cream-2); }
        .map-frame iframe { width: 100%; height: 100%; border: 0; display: block; }
        .countdown { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; max-width: 560px; margin: 12px auto 0; }
        .countdown .count-box { border-color: var(--line); }
        .countdown .count-box strong { font-size: 1.75rem; }
        .countdown-note { margin-top: 16px; font-family: var(--display); color: var(--gold-light); }
        .countdown-ended { display: none; }
        .adat-text { max-width: 620px; margin: 0 auto; text-align: center; color: #6b5148; font-size: .92rem; line-height: 1.9; white-space: pre-line; }

        .story-list { max-width: 610px; margin: 0 auto; }
        .story-item { position: relative; padding: 0 0 22px 24px; border-left: 1px solid rgba(43, 138, 131, .45); }
        .story-item::before { content: ''; position: absolute; top: 5px; left: -4px; width: 7px; height: 7px; border-radius: 50%; background: var(--gold); }
        .story-date { font-size: .58rem; letter-spacing: .14em; text-transform: uppercase; color: var(--teal); }
        .story-title { font-family: var(--display); font-size: 1.15rem; color: var(--maroon); }
        .story-desc { color: #7a5e52; font-size: .83rem; line-height: 1.7; }
        .story-text { text-align: center; color: #6b5148; font-size: .9rem; line-height: 1.85; }
        .gallery-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; }
        .gallery-item { aspect-ratio: 1; overflow: hidden; border: 3px solid var(--cream-2); box-shadow: 0 0 0 1px var(--line); }
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s ease; }
        .gallery-item:hover img { transform: scale(1.05); }
        .gift-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .gift-card { padding: 18px 14px; text-align: center; border: 1px solid rgba(43, 138, 131, .35); background: var(--cream-2); }
        .gift-bank { font-family: var(--display); font-size: .9rem; color: var(--maroon); }
        .gift-number { margin: 4px 0 2px; font-size: 1.1rem; color: var(--maroon); overflow-wrap: anywhere; }
        .gift-owner { color: #7a5e52; font-size: .72rem; }
        .copy-btn { margin-top: 9px; padding: 6px 10px; border: 1px solid var(--teal); background: transparent; color: var(--teal); font-size: .54rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; cursor: pointer; }
        .copy-btn:hover { background: var(--teal); color: #fff; }
        .gift-note { text-align: center; color: #7a5e52; font-size: .84rem; margin-bottom: 16px; }
        .field { display: flex; flex-direction: column; gap: 4px; margin-bottom: 10px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .field label { color: var(--teal); font-size: .58rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; }
        .field input, .field select, .field textarea { width: 100%; padding: 9px 11px; border: 1px solid var(--line); background: #fffdf7; color: var(--maroon); font-size: .85rem; outline: none; }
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
        .closing { text-align: center; background: var(--maroon-2); color: var(--cream); }
        .closing .section-title { color: var(--cream); }
        .closing-names { font-family: var(--display); font-size: clamp(1.7rem, 5vw, 2.5rem); color: var(--gold-light); }
        .closing-note { max-width: 550px; margin: 10px auto 0; color: var(--muted); font-size: .85rem; }
        .closing-salam { margin-top: 16px; color: var(--gold-light); font-size: .8rem; }
        .credit { margin-top: 20px; font-size: .52rem; letter-spacing: .16em; text-transform: uppercase; color: rgba(255, 249, 236, .35); }
        .music-btn { position: fixed; right: 18px; bottom: 24px; z-index: 950; display: grid; place-items: center; width: 44px; height: 44px; border: 1px solid var(--line); border-radius: 50%; background: var(--maroon-2); color: var(--gold-light); cursor: pointer; box-shadow: 0 8px 20px rgba(0, 0, 0, .25); }
        .music-btn.playing i { animation: spin 4s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        @media (max-width: 768px) {
            .top-nav { display: none; }
            .container { width: min(100% - 20px, 760px); }
            .card { padding: 28px 18px; }
            .couple-grid, .events, .gift-grid { grid-template-columns: 1fr; }
            .form-row { grid-template-columns: 1fr; gap: 0; }
            .cover-card { max-height: calc(100vh - 28px); padding: 14px 16px 18px; }
            .cover-photo-wrap { width: min(190px, 52vw); }
            .cover-pinisi { width: min(220px, 62vw); }
        }
        @media (max-width: 420px) {
            .cover-names { font-size: 1.55rem; }
            .cover-countdown { gap: 4px; }
            .count-box { min-width: 39px; padding: 6px 3px 5px; }
            .count-box strong { font-size: .85rem; }
            .count-box small { font-size: .38rem; }
            .gallery-grid { gap: 5px; }
        }
        @media (prefers-reduced-motion: reduce) {
            body::before, .cover-card, .cover-photo, .open-btn, .gold-dust span, .music-btn.playing i, .gallery-item img { animation: none !important; transition: none !important; }
            .countdown-ended { display: block; }
            .countdown-group { display: none; }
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
            <div class="cover-photo"><img src="{{ $invitation->cover_photo_url }}" alt="Foto {{ $invitation->couple_title }}"></div>
        </div>
        <p class="cover-label">Undangan Pernikahan Adat Bugis</p>
        <h1 class="cover-names"><span>{{ $invitation->bride_name }}</span><em>&amp;</em><span>{{ $invitation->groom_name }}</span></h1>
        <p class="cover-sub">Panggaukeng Ri Esso Mappasilariang</p>
        <p class="cover-date">{{ $invitation->wedding_date_formatted ?? 'Tanggal Bahagia' }}</p>

        <div class="cover-countdown countdown-group">
            <div class="count-box"><strong class="js-days">00</strong><small>Esso</small></div>
            <div class="count-box"><strong class="js-hours">00</strong><small>Jam</small></div>
            <div class="count-box"><strong class="js-minutes">00</strong><small>Menit</small></div>
            <div class="count-box"><strong class="js-seconds">00</strong><small>Detik</small></div>
        </div>
        <p class="countdown-note countdown-ended">Hari Bahagia Telah Tiba</p>

        <div class="cover-guest">Kepada Yth.<strong>{{ $guestName }}</strong></div>
        <button type="button" class="open-btn" onclick="openInvitation()"><i class="fas fa-envelope-open"></i> Buka Undangan</button>
    </div>
</section>

<div class="page">
    <nav class="top-nav" aria-label="Navigasi undangan">
        <div class="top-nav-inner">
            <a href="#home" class="top-nav-brand">{{ $brideInitial }} &amp; {{ $groomInitial }}</a>
            <div class="top-nav-links">
                <a href="#home">Pappaseng</a>
                <a href="#couple">Mempelai</a>
                <a href="#events">Acara</a>
                @if($hasAdat)<a href="#adat">Adat</a>@endif
                @if($hasStory)<a href="#story">Kisah</a>@endif
                @if($gallery)<a href="#gallery">Galeri</a>@endif
                @if($invitation->bank_name || $invitation->bank_account_number || $invitation->bank_name_2 || $invitation->bank_account_number_2)<a href="#gift">Kado</a>@endif
                <a href="#rsvp">RSVP</a>
            </div>
        </div>
    </nav>

    <main>
        <section class="card" id="home">
            <div class="card-head">
                <p class="kicker">Pappaseng</p>
                <h2 class="section-title">Panggaukeng Ri Esso Mappasilariang</h2>
                <div class="tenun-divider"></div>
            </div>
            <div class="quote">
                <p>“Dan segala sesuatu Kami ciptakan berpasang-pasangan supaya kamu mengingat kebesaran Allah.”</p>
                <p class="quote-ref">QS. Adz-Dzariyat: 49</p>
            </div>
            <p class="greeting">Assalamu’alaikum Warahmatullahi Wabarakatuh</p>
            <p class="section-text" style="text-align:center;margin-top:6px">Kami bermaksud mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan kami dalam suasana adat Bugis.</p>
        </section>

        <section class="card" id="couple">
            <div class="card-head">
                <p class="kicker">Mempelai</p>
                <h2 class="section-title">Dua Hati Satu Ikatan</h2>
                <div class="tenun-divider"></div>
            </div>
            <div class="couple-grid">
                <article>
                    <div class="couple-photo"><img src="{{ $invitation->bride_photo_url }}" alt="Mempelai wanita"></div>
                    <p class="role">Mempelai Wanita</p>
                    <h3 class="couple-name">{{ $invitation->bride_name }}</h3>
                    <p class="couple-parents">Putri dari<br><strong>Bapak {{ $invitation->bride_father ?? '-' }}</strong> &amp; <strong>Ibu {{ $invitation->bride_mother ?? '-' }}</strong></p>
                    @if($brideInstagram)<a class="ig-link" href="https://instagram.com/{{ $brideInstagram }}" target="_blank" rel="noopener"><i class="fab fa-instagram"></i> &#64;{{ $brideInstagram }}</a>@endif
                </article>
                <article>
                    <div class="couple-photo"><img src="{{ $invitation->groom_photo_url }}" alt="Mempelai pria"></div>
                    <p class="role">Mempelai Pria</p>
                    <h3 class="couple-name">{{ $invitation->groom_name }}</h3>
                    <p class="couple-parents">Putra dari<br><strong>Bapak {{ $invitation->groom_father ?? '-' }}</strong> &amp; <strong>Ibu {{ $invitation->groom_mother ?? '-' }}</strong></p>
                    @if($groomInstagram)<a class="ig-link" href="https://instagram.com/{{ $groomInstagram }}" target="_blank" rel="noopener"><i class="fab fa-instagram"></i> &#64;{{ $groomInstagram }}</a>@endif
                </article>
            </div>
        </section>

        <section class="card" id="events">
            <div class="card-head">
                <p class="kicker">Mappacci &amp; Mappenre Botting</p>
                <h2 class="section-title">Rangkaian Acara</h2>
                <div class="tenun-divider"></div>
            </div>
            <div class="events">
                <article class="event">
                    <h3 class="event-title">Akad Nikah</h3>
                    <p class="event-date">{{ $invitation->akad_date?->translatedFormat('l, d F Y') ?? $invitation->wedding_date_formatted ?? '-' }}</p>
                    <p class="event-time">{{ $akadTime }} WITA — selesai</p>
                    <p class="event-place"><strong>{{ $invitation->venue_name ?? 'Tempat Akad' }}</strong>{{ $invitation->venue_address ?? '-' }}</p>
                    @if($akadMapUrl)<a class="gold-btn" href="{{ $akadMapUrl }}" target="_blank" rel="noopener"><i class="fas fa-map-marker-alt"></i> Navigasi</a>@endif
                </article>
                <article class="event">
                    <h3 class="event-title">Resepsi</h3>
                    <p class="event-date">{{ $invitation->wedding_date_formatted ?? '-' }}</p>
                    <p class="event-time">{{ $weddingTime }} WITA — selesai</p>
                    <p class="event-place"><strong>{{ $invitation->reception_venue ?? $invitation->venue_name ?? 'Tempat Resepsi' }}</strong>{{ $invitation->reception_address ?? $invitation->venue_address ?? '-' }}</p>
                    @if($receptionMapUrl)<a class="gold-btn" href="{{ $receptionMapUrl }}" target="_blank" rel="noopener"><i class="fas fa-map-marker-alt"></i> Navigasi</a>@endif
                </article>
            </div>
            @if($calendarUrl)<div style="text-align:center;margin-top:14px"><a class="gold-btn" href="{{ $calendarUrl }}" target="_blank" rel="noopener"><i class="fas fa-calendar-plus"></i> Simpan Tanggal</a></div>@endif
            @if($mapEmbedUrl)<div class="map-frame"><iframe src="{{ $mapEmbedUrl }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen title="Peta lokasi acara"></iframe></div>@endif
        </section>

        @if($hasAdat)
            <section class="card" id="adat">
                <div class="card-head">
                    <p class="kicker">Rangkaian Adat</p>
                    <h2 class="section-title">Adat Bugis</h2>
                    <div class="tenun-divider"></div>
                </div>
                <p class="adat-text">{!! nl2br(e($invitation->adat_notes)) !!}</p>
            </section>
        @endif

        @if($hasStory)
            <section class="card card--dark" id="story">
                <div class="card-head">
                    <p class="kicker">Kisah Cinta</p>
                    <h2 class="section-title">Perjalanan Kami</h2>
                    <div class="tenun-divider"></div>
                </div>
                @if($milestones && count($milestones) > 0)
                    <div class="story-list">
                        @foreach($milestones as $milestone)
                            <article class="story-item">
                                @if(!empty($milestone['date']))<p class="story-date">{{ $milestone['date'] }}</p>@endif
                                <h3 class="story-title">{{ $milestone['title'] ?? 'Momen' }}</h3>
                                @if(!empty($milestone['description']))<p class="story-desc">{{ $milestone['description'] }}</p>@endif
                            </article>
                        @endforeach
                    </div>
                @elseif($invitation->love_story)
                    <p class="story-text">{!! nl2br(e($invitation->love_story)) !!}</p>
                @endif
            </section>
        @endif

        @if($gallery)
            <section class="card" id="gallery">
                <div class="card-head">
                    <p class="kicker">Dokumentasi</p>
                    <h2 class="section-title">Galeri</h2>
                    <div class="tenun-divider"></div>
                </div>
                <div class="gallery-grid">
                    @foreach($gallery as $index => $photo)
                        <a class="gallery-item" href="{{ $photo }}" target="_blank" rel="noopener"><img src="{{ $photo }}" alt="Foto {{ $invitation->couple_title }} {{ $index + 1 }}" loading="lazy"></a>
                    @endforeach
                </div>
            </section>
        @endif

        @if($invitation->bank_name || $invitation->bank_account_number || $invitation->bank_name_2 || $invitation->bank_account_number_2)
            <section class="card" id="gift">
                <div class="card-head">
                    <p class="kicker">Tanda Kasih</p>
                    <h2 class="section-title">Kado</h2>
                    <div class="tenun-divider"></div>
                </div>
                <p class="gift-note">Doa restu Anda sangat berarti. Jika memberi adalah tanda kasih, Anda dapat menggunakan rekening berikut.</p>
                <div class="gift-grid">
                    @if($invitation->bank_name || $invitation->bank_account_number)
                        <article class="gift-card">
                            <p class="gift-bank">{{ $invitation->bank_name ?? 'Rekening 1' }}</p>
                            <p class="gift-number">{{ $invitation->bank_account_number ?? '-' }}</p>
                            <p class="gift-owner">{{ $invitation->bank_account_name ?? $invitation->couple_title }}</p>
                            @if($invitation->bank_account_number)<button type="button" class="copy-btn" data-copy="{{ $invitation->bank_account_number }}"><i class="fas fa-copy"></i> Salin</button>@endif
                        </article>
                    @endif
                    @if($invitation->bank_name_2 || $invitation->bank_account_number_2)
                        <article class="gift-card">
                            <p class="gift-bank">{{ $invitation->bank_name_2 ?? 'Rekening 2' }}</p>
                            <p class="gift-number">{{ $invitation->bank_account_number_2 ?? '-' }}</p>
                            <p class="gift-owner">{{ $invitation->bank_account_name_2 ?? $invitation->couple_title }}</p>
                            @if($invitation->bank_account_number_2)<button type="button" class="copy-btn" data-copy="{{ $invitation->bank_account_number_2 }}"><i class="fas fa-copy"></i> Salin</button>@endif
                        </article>
                    @endif
                </div>
            </section>
        @endif

        <section class="card" id="rsvp">
            <div class="card-head">
                <p class="kicker">RSVP</p>
                <h2 class="section-title">Konfirmasi Kehadiran</h2>
                <div class="tenun-divider"></div>
            </div>
            @if(session('rsvp_success'))<div class="alert"><i class="fas fa-check-circle"></i> {{ session('rsvp_success') }}</div>@endif
            @if($errors->any())<div class="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <form method="POST" action="{{ route('invitation.rsvp', $invitation->invitation_code) }}">
                @csrf
                <div class="form-row">
                    <div class="field"><label for="name">Nama</label><input id="name" type="text" name="name" value="{{ old('name', $guestName !== 'Tamu Undangan' ? $guestName : '') }}" required placeholder="Nama Anda"></div>
                    <div class="field"><label for="phone">Kontak</label><input id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx"></div>
                </div>
                <div class="form-row">
                    <div class="field"><label for="rsvp_status">Kehadiran</label><select id="rsvp_status" name="rsvp_status" required><option value="attending" {{ old('rsvp_status') === 'attending' ? 'selected' : '' }}>Hadir</option><option value="not_attending" {{ old('rsvp_status') === 'not_attending' ? 'selected' : '' }}>Tidak Hadir</option><option value="maybe" {{ old('rsvp_status') === 'maybe' ? 'selected' : '' }}>Mungkin</option></select></div>
                    <div class="field"><label for="attending_count">Jumlah Tamu</label><input id="attending_count" type="number" name="attending_count" value="{{ old('attending_count', 1) }}" min="1" max="10"></div>
                </div>
                <div class="field"><label for="message">Ucapan &amp; Doa</label><textarea id="message" name="message" rows="4" placeholder="Tuliskan pesan untuk kedua mempelai...">{{ old('message') }}</textarea></div>
                <button type="submit" class="submit-btn"><i class="fas fa-paper-plane"></i> Kirim RSVP</button>
            </form>
            @if($invitation->wishes->isNotEmpty())
                <div class="wishes">
                    @foreach($invitation->wishes as $wish)
                        <article class="wish"><p class="wish-author">{{ $wish->guest_name }}</p><p class="wish-text">{{ $wish->message }}</p></article>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="card closing">
            <div class="card-head">
                <p class="kicker">Penutup</p>
                <h2 class="section-title">Terima Kasih</h2>
                <div class="tenun-divider"></div>
            </div>
            <p class="closing-names">{{ $invitation->couple_title }}</p>
            <p class="closing-note">Atas kehadiran dan doa restunya, kami ucapkan terima kasih.</p>
            <p class="closing-salam">Wassalamu’alaikum Warahmatullahi Wabarakatuh</p>
            <p class="credit">Lontara Kencana · Weddintation</p>
        </section>
    </main>
</div>

@if($musicUrl)
    <audio id="bgMusic" loop preload="none"><source src="{{ $musicUrl }}" type="{{ $musicType }}"></audio>
    <button type="button" class="music-btn" id="musicToggle" onclick="toggleAudio()" aria-label="Putar atau hentikan musik"><i class="fas fa-music" id="musicIcon"></i></button>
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
            document.querySelectorAll('.countdown-group').forEach(function (node) { node.style.display = ended ? 'none' : ''; });
            document.querySelectorAll('.countdown-ended').forEach(function (node) { node.style.display = ended ? 'block' : 'none'; });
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

@include('invitation-templates.partials.quick-nav')
</body>
</html>
