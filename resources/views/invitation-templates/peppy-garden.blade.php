@php
    $brideInitial = mb_strtoupper(mb_substr($invitation->bride_name ?? 'K', 0, 1));
    $groomInitial = mb_strtoupper(mb_substr($invitation->groom_name ?? 'B', 0, 1));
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

    $mapEmbedUrl = $mapQuery !== ''
        ? 'https://www.google.com/maps?q='.rawurlencode($mapQuery).'&output=embed'
        : null;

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
            .'&ctz=Asia/Jakarta'
            .'&location='.rawurlencode($location);
    }

    $instagramHandle = function (?string $value): ?string {
        if (! $value) {
            return null;
        }

        $value = preg_replace('~^https?://(www\.)?instagram\.com/~i', '', trim($value));
        $value = trim($value, "@/ \t\n\r\0\x0B");

        return $value !== '' ? $value : null;
    };

    $brideInstagram = $instagramHandle($invitation->bride_instagram);
    $groomInstagram = $instagramHandle($invitation->groom_instagram);

    $gallery = array_slice($invitation->gallery_photo_urls ?? [], 0, 12);
    $milestones = $invitation->love_story_milestones ?? [];
    $hasStory = ($milestones && count($milestones) > 0) || $invitation->love_story;

    $bankLogo = function (?string $name): ?string {
        $name = strtolower($name ?? '');

        if (str_contains($name, 'bri')) {
            return asset('assets/img/themes/peppy-garden/bri.svg');
        }

        if (str_contains($name, 'bsi')) {
            return asset('assets/img/themes/peppy-garden/bsi.svg');
        }

        return null;
    };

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
    <meta name="description" content="{{ $invitation->couple_title }} — Undangan Pernikahan">
    <title>{{ $invitation->couple_title }} — Peppy Garden</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Arizonia&family=Baskervville:ital,wght@0,400;0,500;1,400&family=Great+Vibes&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --green: #608e60;
            --green-dark: #476b47;
            --green-soft: #83a083;
            --green-light: #e9f1e9;
            --peach: #e8b679;
            --peach-hover: #caa272;
            --peach-light: #faf2e7;
            --paper: #fffdf9;
            --white: #ffffff;
            --ink: #2b2323;
            --muted: #716b60;
            --line: rgba(96, 142, 96, .25);
            --shadow: 0 12px 32px rgba(43, 35, 35, .12);
            --serif: 'Baskervville', Georgia, serif;
            --script: 'Arizonia', cursive;
            --great: 'Great Vibes', cursive;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: var(--serif);
            background-color: var(--green-light);
            color: var(--ink);
            line-height: 1.7;
            overflow-x: hidden;
        }
        body.locked { overflow: hidden; }
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            z-index: 0;
            background: url('{{ asset('assets/img/themes/peppy-garden/flower-1.png') }}') center / contain no-repeat;
            opacity: .62;
            pointer-events: none;
        }
        img { display: block; max-width: 100%; }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }
        .page { position: relative; z-index: 1; width: min(100% - 24px, 760px); margin: 0 auto; padding: 18px 0 90px; }
        .card {
            position: relative;
            margin-bottom: 18px;
            padding: 34px 30px 46px;
            border-radius: 20px;
            background-color: var(--white);
            background-image: url('{{ asset('assets/img/themes/peppy-garden/Asset 6.png') }}'), url('{{ asset('assets/img/themes/peppy-garden/Asset 7.png') }}');
            background-repeat: no-repeat, no-repeat;
            background-size: 42% auto, 55% auto;
            background-position: top right, bottom center;
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        .card > * { position: relative; z-index: 1; }
        .card::before {
            content: '';
            position: absolute;
            inset: 10px;
            border: 1px solid rgba(96, 142, 96, .13);
            border-radius: 14px;
            pointer-events: none;
        }
        .card-body { position: relative; z-index: 1; }
        .section-title {
            font-family: var(--script);
            font-size: clamp(2.2rem, 7vw, 3.2rem);
            font-weight: 400;
            line-height: 1;
            color: var(--green-dark);
            text-align: center;
        }
        .section-kicker {
            margin-bottom: 5px;
            text-align: center;
            color: var(--peach-hover);
            font-size: .62rem;
            font-weight: 600;
            letter-spacing: .24em;
            text-transform: uppercase;
        }
        .section-text { color: var(--muted); font-size: .9rem; line-height: 1.8; }
        .green-line {
            width: 64px;
            height: 1px;
            margin: 14px auto 22px;
            background: var(--green);
            opacity: .55;
        }

        /* ── Cover ─────────────────────────────────────── */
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
                radial-gradient(circle at 50% 20%, rgba(232, 182, 121, .24), transparent 36%),
                var(--green);
            transition: transform .9s cubic-bezier(.77, 0, .18, 1) .35s, opacity .7s ease .35s;
        }
        .cover::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url('{{ asset('assets/img/themes/peppy-garden/flower-1.png') }}') center / contain no-repeat;
            opacity: .28;
            pointer-events: none;
        }
        .cover.is-open { transform: translateY(-100%); opacity: 0; pointer-events: none; }
        .cover-card {
            position: relative;
            z-index: 2;
            width: min(430px, 100%);
            max-height: calc(100vh - 36px);
            overflow: hidden;
            border-radius: 24px;
            background: var(--paper);
            box-shadow: 0 28px 70px rgba(43, 35, 35, .34);
            text-align: center;
            animation: coverIn 1.1s cubic-bezier(.2, .7, .2, 1) both;
            transition: transform .7s ease, opacity .55s ease;
        }
        .cover.is-open .cover-card { transform: scale(.96) translateY(-18px); opacity: 0; }
        @keyframes coverIn {
            from { opacity: 0; transform: scale(.9); }
            to { opacity: 1; transform: none; }
        }
        .cover-banner { width: 100%; height: auto; max-height: 175px; object-fit: cover; }
        .cover-corner { position: absolute; z-index: 2; pointer-events: none; opacity: .9; }
        .cover-corner--tl { top: 0; left: 0; width: 28%; }
        .cover-corner--tr { top: 0; right: 0; width: 28%; transform: scaleX(-1); }
        .cover-corner--bl { bottom: 0; left: 0; width: 26%; }
        .cover-corner--br { right: 0; bottom: 0; width: 26%; transform: scaleX(-1); }
        .cover-content { position: relative; z-index: 3; padding: 16px 24px 28px; }
        .cover-label {
            font-size: .6rem;
            letter-spacing: .22em;
            text-transform: uppercase;
            color: var(--green-dark);
        }
        .cover-names {
            margin: 3px 0 0;
            font-family: var(--script);
            font-size: clamp(2.9rem, 12vw, 4rem);
            font-weight: 400;
            line-height: .9;
            color: var(--green-dark);
        }
        .cover-names span { display: block; }
        .cover-names em {
            display: block;
            margin: -2px 0;
            font-family: var(--great);
            font-size: .45em;
            font-style: normal;
            color: var(--peach-hover);
        }
        .cover-date {
            margin-top: 8px;
            font-size: .72rem;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--muted);
        }
        .cover-countdown { display: flex; justify-content: center; gap: 7px; margin-top: 12px; }
        .count-pill {
            min-width: 44px;
            padding: 7px 5px 6px;
            border-radius: 50%;
            background: var(--green);
            color: #fff;
            box-shadow: 0 5px 12px rgba(96, 142, 96, .25);
        }
        .count-pill strong { display: block; font-size: .95rem; line-height: 1; }
        .count-pill small { display: block; margin-top: 3px; font-size: .42rem; letter-spacing: .08em; text-transform: uppercase; opacity: .75; }
        .cover-guest {
            width: fit-content;
            max-width: 100%;
            margin: 12px auto 0;
            padding: 7px 18px;
            border-top: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
            color: var(--muted);
            font-size: .62rem;
            letter-spacing: .1em;
            text-transform: uppercase;
        }
        .cover-guest strong { display: block; margin-top: 2px; color: var(--ink); font-family: var(--serif); font-size: 1rem; letter-spacing: 0; text-transform: none; }
        .open-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 14px;
            padding: 10px 24px;
            border: 0;
            border-radius: 999px;
            background: var(--green);
            color: #fff;
            font-size: .65rem;
            font-weight: 600;
            letter-spacing: .12em;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow: 0 0 0 0 rgba(96, 142, 96, .34);
            animation: pulseGreen 2.8s ease-in-out infinite;
        }
        .open-btn:hover { background: var(--green-dark); }
        @keyframes pulseGreen {
            0%, 100% { box-shadow: 0 0 0 0 rgba(96, 142, 96, .3); }
            50% { box-shadow: 0 0 0 9px rgba(96, 142, 96, 0); }
        }
        .cover.end .cover-countdown { display: none; }
        .cover-end-note { display: none; margin-top: 12px; font-family: var(--script); font-size: 1.5rem; color: var(--green-dark); }
        .cover.end .cover-end-note { display: block; }

        /* ── Top nav ───────────────────────────────────── */
        .top-nav {
            position: sticky;
            top: 0;
            z-index: 900;
            margin-bottom: 18px;
            border-radius: 0 0 16px 16px;
            background: rgba(255, 253, 249, .94);
            border-bottom: 1px solid var(--line);
            box-shadow: 0 6px 18px rgba(43, 35, 35, .05);
            backdrop-filter: blur(10px);
        }
        .top-nav-inner { display: flex; align-items: center; justify-content: space-between; gap: 18px; padding: 12px 18px; }
        .top-nav-brand { font-family: var(--script); font-size: 1.8rem; color: var(--green-dark); white-space: nowrap; }
        .top-nav-links { display: flex; align-items: center; gap: 20px; }
        .top-nav-links a { color: var(--muted); font-size: .6rem; letter-spacing: .12em; text-transform: uppercase; }
        .top-nav-links a:hover { color: var(--green-dark); }

        /* ── Quote / opening ───────────────────────────── */
        .quote-card { text-align: center; }
        .arabic { direction: rtl; color: var(--green-dark); font-size: clamp(1.4rem, 4.5vw, 1.8rem); line-height: 2; margin-bottom: 12px; }
        .quote-text { max-width: 620px; margin: 0 auto; font-style: italic; color: var(--muted); font-size: .92rem; line-height: 1.8; }
        .quote-ref { margin-top: 8px; color: var(--peach-hover); font-size: .6rem; letter-spacing: .14em; }
        .greeting { margin-top: 22px; font-family: var(--script); font-size: 1.8rem; color: var(--green-dark); }
        .opening-copy { max-width: 580px; margin: 6px auto 0; color: var(--muted); font-size: .88rem; }

        /* ── Couple ────────────────────────────────────── */
        .couple-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; text-align: center; }
        .couple-photo {
            width: min(190px, 44vw);
            aspect-ratio: 1;
            margin: 0 auto 12px;
            border-radius: 50%;
            overflow: hidden;
            border: 5px solid var(--green-light);
            box-shadow: 0 0 0 1px var(--green), 0 12px 24px rgba(43, 35, 35, .14);
        }
        .couple-photo img { width: 100%; height: 100%; object-fit: cover; }
        .couple-role { color: var(--peach-hover); font-size: .56rem; letter-spacing: .2em; text-transform: uppercase; }
        .couple-name { margin: 2px 0 4px; font-family: var(--script); font-size: clamp(2rem, 6vw, 2.7rem); font-weight: 400; color: var(--green-dark); line-height: 1; }
        .couple-parents { color: var(--muted); font-size: .76rem; line-height: 1.7; }
        .couple-parents strong { color: var(--ink); font-weight: 400; }
        .ig-link { display: inline-flex; align-items: center; gap: 5px; margin-top: 7px; color: var(--green); font-size: .65rem; }
        .ig-link:hover { color: var(--peach-hover); }
        .amp { align-self: center; font-family: var(--script); font-size: 3rem; color: var(--peach-hover); line-height: 1; }

        /* ── Events ────────────────────────────────────── */
        .event-block { padding: 20px 0; text-align: center; border-bottom: 1px dashed var(--line); }
        .event-block:last-of-type { border-bottom: 0; }
        .event-label { color: var(--green-dark); font-family: var(--script); font-size: 2rem; line-height: 1; }
        .event-date { margin-top: 4px; color: var(--peach-hover); font-size: .72rem; font-weight: 600; letter-spacing: .08em; }
        .event-time { color: var(--muted); font-size: .76rem; }
        .event-place { margin-top: 8px; color: var(--muted); font-size: .8rem; line-height: 1.7; }
        .event-place strong { display: block; color: var(--ink); font-weight: 400; }
        .event-links { display: flex; justify-content: center; flex-wrap: wrap; gap: 8px; margin-top: 10px; }
        .green-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 13px;
            border: 1px solid var(--green);
            border-radius: 6px;
            color: var(--green-dark);
            font-size: .58rem;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
            transition: background .2s ease, color .2s ease;
        }
        .green-btn:hover { background: var(--green); color: #fff; }
        .map-frame { aspect-ratio: 16 / 9; margin-top: 18px; overflow: hidden; border: 4px solid var(--green-light); border-radius: 12px; }
        .map-frame iframe { width: 100%; height: 100%; border: 0; display: block; }

        /* ── Countdown card ────────────────────────────── */
        .countdown-card { text-align: center; background-color: var(--green); background-image: none; color: #fff; }
        .countdown-card .section-title { color: #fff; }
        .countdown-card .section-kicker { color: var(--peach); }
        .countdown-grid { display: flex; justify-content: center; gap: 8px; margin-top: 14px; }
        .countdown-grid .count-pill { background: rgba(255, 255, 255, .16); box-shadow: none; }
        .countdown-note { margin-top: 16px; font-family: var(--script); font-size: 1.7rem; color: var(--peach); }
        .countdown-ended { display: none; }

        /* ── Story ─────────────────────────────────────── */
        .story-list { position: relative; max-width: 600px; margin: 0 auto; }
        .story-item { position: relative; padding: 0 0 22px 25px; border-left: 1px solid var(--line); }
        .story-item:last-child { padding-bottom: 0; }
        .story-item::before { content: ''; position: absolute; top: 6px; left: -4px; width: 7px; height: 7px; border-radius: 50%; background: var(--peach); box-shadow: 0 0 0 3px var(--peach-light); }
        .story-date { color: var(--peach-hover); font-size: .6rem; letter-spacing: .12em; text-transform: uppercase; }
        .story-title { color: var(--green-dark); font-family: var(--script); font-size: 1.7rem; line-height: 1.1; }
        .story-desc { color: var(--muted); font-size: .82rem; line-height: 1.7; }
        .story-text { text-align: center; color: var(--muted); font-size: .9rem; line-height: 1.8; }

        /* ── Gallery ───────────────────────────────────── */
        .gallery-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; }
        .gallery-item { position: relative; aspect-ratio: 1; overflow: hidden; border-radius: 8px; background: var(--green-light); }
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s ease; }
        .gallery-item:hover img { transform: scale(1.06); }
        .gallery-item::after { content: '\f00e'; font-family: 'Font Awesome 6 Free'; font-weight: 900; position: absolute; inset: 0; display: grid; place-items: center; color: #fff; background: rgba(96, 142, 96, .45); opacity: 0; transition: opacity .3s ease; }
        .gallery-item:hover::after { opacity: 1; }

        /* ── Gift ──────────────────────────────────────── */
        .gift-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-top: 14px; }
        .gift-card { padding: 18px 14px; text-align: center; border: 1px solid var(--line); border-radius: 12px; background: var(--peach-light); }
        .gift-logo { height: 30px; margin: 0 auto 8px; object-fit: contain; }
        .gift-bank { color: var(--green-dark); font-size: .68rem; font-weight: 600; }
        .gift-number { margin: 4px 0 2px; color: var(--ink); font-size: 1.1rem; letter-spacing: .04em; overflow-wrap: anywhere; }
        .gift-owner { color: var(--muted); font-size: .7rem; }
        .copy-btn { margin-top: 10px; padding: 7px 10px; border: 1px solid var(--green); border-radius: 5px; background: transparent; color: var(--green-dark); font-size: .55rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; cursor: pointer; }
        .copy-btn:hover { background: var(--green); color: #fff; }
        .gift-note { text-align: center; color: var(--muted); font-size: .85rem; line-height: 1.7; }

        /* ── RSVP ──────────────────────────────────────── */
        .form-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
        .field { display: flex; flex-direction: column; gap: 4px; margin-bottom: 10px; }
        .field label { color: var(--green-dark); font-size: .6rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; }
        .field input, .field select, .field textarea { width: 100%; padding: 9px 11px; border: 1px solid var(--line); border-radius: 6px; background: var(--white); color: var(--ink); font-size: .85rem; outline: none; }
        .field input:focus, .field select:focus, .field textarea:focus { border-color: var(--green); }
        .field textarea { min-height: 92px; resize: vertical; }
        .submit-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; width: 100%; padding: 10px 15px; border: 0; border-radius: 6px; background: var(--green); color: #fff; font-size: .62rem; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; cursor: pointer; }
        .submit-btn:hover { background: var(--green-dark); }
        .alert { margin-bottom: 12px; padding: 10px 12px; border: 1px solid var(--line); border-radius: 6px; background: var(--green-light); color: var(--green-dark); font-size: .8rem; }
        .alert ul { margin: 0; padding-left: 16px; }
        .wishes { display: grid; gap: 8px; max-height: 360px; margin-top: 18px; overflow-y: auto; }
        .wish { padding: 11px 13px; border-left: 2px solid var(--peach); background: var(--peach-light); border-radius: 0 6px 6px 0; }
        .wish-author { color: var(--green-dark); font-weight: 600; font-size: .82rem; }
        .wish-text { color: var(--muted); font-size: .78rem; overflow-wrap: anywhere; }

        /* ── Closing ───────────────────────────────────── */
        .closing-card { text-align: center; padding-bottom: 32px; }
        .closing-names { font-family: var(--script); font-size: clamp(2.4rem, 8vw, 3.3rem); color: var(--green-dark); line-height: 1; }
        .closing-note { max-width: 540px; margin: 12px auto 0; color: var(--muted); font-size: .85rem; }
        .closing-salam { margin-top: 18px; color: var(--green-dark); font-size: .82rem; }
        .credit { margin-top: 22px; color: var(--peach-hover); font-size: .54rem; letter-spacing: .14em; text-transform: uppercase; }

        /* ── Motion ────────────────────────────────────── */
        [data-reveal] { opacity: 0; transform: translate3d(0, 26px, 0); transition: opacity .8s ease, transform .8s cubic-bezier(.2, .7, .2, 1); transition-delay: var(--delay, 0ms); }
        [data-reveal="left"] { transform: translate3d(-26px, 0, 0); }
        [data-reveal="right"] { transform: translate3d(26px, 0, 0); }
        [data-reveal="zoom"] { transform: scale(.94); }
        [data-reveal].is-revealed { opacity: 1; transform: none; }
        [data-words] .word { display: inline-block; opacity: 0; transform: translateY(6px); transition: opacity .45s ease, transform .45s ease; transition-delay: calc(var(--word-index, 0) * 38ms); }
        [data-words].is-revealed .word { opacity: 1; transform: none; }
        .count-pill strong.tick { animation: countPulse .35s ease; }
        @keyframes countPulse { 50% { transform: translateY(-2px) scale(1.08); } }
        .card { transition: transform .35s ease, box-shadow .35s ease; }
        @media (min-width: 769px) { .card:hover { transform: translateY(-3px); box-shadow: 0 18px 42px rgba(43, 35, 35, .15); } }
        .music-btn { position: fixed; right: 18px; bottom: 24px; z-index: 950; display: grid; place-items: center; width: 44px; height: 44px; border: 1px solid var(--line); border-radius: 50%; background: var(--green); color: #fff; box-shadow: 0 8px 20px rgba(43, 35, 35, .22); cursor: pointer; }
        .music-btn.playing i { animation: spin 4s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* ── Responsive ────────────────────────────────── */
        @media (max-width: 768px) {
            .top-nav { display: none; }
            .page { width: min(100% - 16px, 760px); padding-top: 12px; }
            .card { padding: 26px 18px 38px; border-radius: 16px; background-size: 56% auto, 68% auto; }
            .cover-card { max-height: calc(100vh - 28px); }
            .cover-content { padding: 12px 18px 22px; }
            .couple-grid { grid-template-columns: 1fr; gap: 14px; }
            .amp { display: none; }
            .form-row { grid-template-columns: 1fr; gap: 0; }
            .gift-grid { grid-template-columns: 1fr; }
            .gallery-grid { gap: 6px; }
            .cover-banner { max-height: 135px; }
            .cover-wayang { width: 25vw; }
        }
        @media (max-width: 420px) {
            .cover-names { font-size: 2.8rem; }
            .cover-date { font-size: .65rem; }
            .cover-countdown { gap: 5px; }
            .count-pill { min-width: 39px; padding: 6px 4px 5px; }
            .count-pill strong { font-size: .84rem; }
            .cover-corner--tl, .cover-corner--tr { width: 24%; }
            .cover-corner--bl, .cover-corner--br { width: 22%; }
            .gallery-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (prefers-reduced-motion: reduce) {
            .cover-card, .open-btn, .music-btn.playing i, .count-pill strong.tick { animation: none !important; }
            [data-reveal], [data-words] .word { opacity: 1; transform: none; transition: none; }
            .card { transition: none; }
        }
    </style>
</head>
<body class="locked">

    <section class="cover" id="cover">
        <div class="cover-card">
            <img class="cover-banner" src="{{ asset('assets/img/themes/peppy-garden/Asset 5.png') }}" alt="">
            <img class="cover-corner cover-corner--tl" src="{{ asset('assets/img/themes/peppy-garden/Asset 1.png') }}" alt="" aria-hidden="true">
            <img class="cover-corner cover-corner--tr" src="{{ asset('assets/img/themes/peppy-garden/Asset 3.png') }}" alt="" aria-hidden="true">
            <img class="cover-corner cover-corner--bl" src="{{ asset('assets/img/themes/peppy-garden/Asset 2.png') }}" alt="" aria-hidden="true">
            <img class="cover-corner cover-corner--br" src="{{ asset('assets/img/themes/peppy-garden/Asset 4.png') }}" alt="" aria-hidden="true">

            <div class="cover-content">
                <p class="cover-label">Undangan Pernikahan</p>
                <h1 class="cover-names">
                    <span>{{ $invitation->bride_name }}</span>
                    <em>&amp;</em>
                    <span>{{ $invitation->groom_name }}</span>
                </h1>
                <p class="cover-date">{{ $invitation->wedding_date_formatted ?? 'Tanggal Bahagia' }}</p>

                <div class="cover-countdown countdown-group">
                    <div class="count-pill"><strong class="js-days">00</strong><small>Hari</small></div>
                    <div class="count-pill"><strong class="js-hours">00</strong><small>Jam</small></div>
                    <div class="count-pill"><strong class="js-minutes">00</strong><small>Menit</small></div>
                    <div class="count-pill"><strong class="js-seconds">00</strong><small>Detik</small></div>
                </div>
                <p class="cover-end-note countdown-ended">Hari Bahagia Telah Tiba</p>

                <div class="cover-guest">
                    Kepada:
                    <strong>{{ $guestName }}</strong>
                </div>

                <button type="button" class="open-btn" onclick="openInvitation()">
                    <i class="fas fa-envelope-open"></i> Buka Undangan
                </button>
            </div>
        </div>
    </section>

    <div class="page">
        <nav class="top-nav" aria-label="Navigasi undangan">
            <div class="top-nav-inner">
                <a href="#home" class="top-nav-brand">{{ $brideInitial }} &amp; {{ $groomInitial }}</a>
                <div class="top-nav-links">
                    <a href="#home">Home</a>
                    <a href="#couple">Mempelai</a>
                    <a href="#events">Acara</a>
                    @if($hasStory)<a href="#story">Kisah</a>@endif
                    @if($gallery)<a href="#gallery">Galeri</a>@endif
                    @if($invitation->bank_name || $invitation->bank_account_number || $invitation->bank_name_2 || $invitation->bank_account_number_2)<a href="#gift">Kado</a>@endif
                    <a href="#rsvp">RSVP</a>
                </div>
            </div>
        </nav>

        <main>
            <section class="card quote-card" id="home" data-reveal>
                <p class="section-kicker">Sugeng Rawuh</p>
                <h2 class="section-title">Undangan Pernikahan</h2>
                <div class="green-line"></div>

                <div class="quote">
                    @if($invitation->opening_quote)
                        <p class="quote-text" style="white-space:pre-line">{{ $invitation->opening_quote }}</p>
                    @else
                        <p class="arabic">وَمِنْ كُلِّ شَيْءٍ خَلَقْنَا زَوْجَيْنِ لَعَلَّكُمْ تَذَكَّرُوْنَ</p>
                        <p class="quote-text">“Dan segala sesuatu Kami ciptakan berpasang-pasangan supaya kamu mengingat kebesaran Allah.”</p>
                        <p class="quote-ref">QS. Adz-Dzariyat: 49</p>
                    @endif
                </div>

                <p class="greeting" data-words>Assalamu’alaikum Warahmatullahi Wabarakatuh</p>
                <p class="opening-copy">Kami mohon doa dan restunya atas pernikahan kami.</p>
            </section>

            <section class="card" id="couple" data-reveal>
                <div class="section-kicker">The Bride &amp; The Groom</div>
                <h2 class="section-title">Mempelai</h2>
                <div class="green-line"></div>

                <div class="couple-grid">
                    <article data-reveal="left">
                        <div class="couple-photo"><img src="{{ $invitation->bride_photo_url }}" alt="Mempelai wanita"></div>
                        <p class="couple-role">The Bride</p>
                        <h3 class="couple-name">{{ $invitation->bride_name }}</h3>
                        <p class="couple-parents">Putri dari<br><strong>Bapak {{ $invitation->bride_father ?? '-' }}</strong> &amp; <strong>Ibu {{ $invitation->bride_mother ?? '-' }}</strong></p>
                        @if($brideInstagram)<a class="ig-link" href="https://instagram.com/{{ $brideInstagram }}" target="_blank" rel="noopener"><i class="fab fa-instagram"></i> &#64;{{ $brideInstagram }}</a>@endif
                    </article>

                    <div class="amp">&amp;</div>

                    <article data-reveal="right" style="--delay:100ms">
                        <div class="couple-photo"><img src="{{ $invitation->groom_photo_url }}" alt="Mempelai pria"></div>
                        <p class="couple-role">The Groom</p>
                        <h3 class="couple-name">{{ $invitation->groom_name }}</h3>
                        <p class="couple-parents">Putra dari<br><strong>Bapak {{ $invitation->groom_father ?? '-' }}</strong> &amp; <strong>Ibu {{ $invitation->groom_mother ?? '-' }}</strong></p>
                        @if($groomInstagram)<a class="ig-link" href="https://instagram.com/{{ $groomInstagram }}" target="_blank" rel="noopener"><i class="fab fa-instagram"></i> &#64;{{ $groomInstagram }}</a>@endif
                    </article>
                </div>
            </section>

            <section class="card" id="events" data-reveal>
                <div class="section-kicker">Save The Date</div>
                <h2 class="section-title">Acara</h2>
                <div class="green-line"></div>
                <p class="section-text" style="text-align:center">Kami bermaksud mengundang Bapak/Ibu/Saudara/i dalam acara pernikahan kami.</p>

                <div class="event-block">
                    <p class="event-label">Akad Nikah</p>
                    <p class="event-date">{{ $invitation->akad_date?->translatedFormat('l, d F Y') ?? $invitation->wedding_date_formatted ?? '-' }}</p>
                    <p class="event-time">{{ $akadTime }} WIB — selesai</p>
                    <p class="event-place"><strong>{{ $invitation->venue_name ?? 'Tempat Akad' }}</strong>{{ $invitation->venue_address ?? '-' }}</p>
                    <div class="event-links">
                        @if($akadMapUrl)<a class="green-btn" href="{{ $akadMapUrl }}" target="_blank" rel="noopener"><i class="fas fa-map-marker-alt"></i> Navigasi Map</a>@endif
                        @if($calendarUrl)<a class="green-btn" href="{{ $calendarUrl }}" target="_blank" rel="noopener"><i class="fas fa-calendar-plus"></i> Simpan Tanggal</a>@endif
                    </div>
                </div>

                <div class="event-block">
                    <p class="event-label">Resepsi</p>
                    <p class="event-date">{{ $invitation->wedding_date_formatted ?? '-' }}</p>
                    <p class="event-time">{{ $weddingTime }} WIB — selesai</p>
                    <p class="event-place"><strong>{{ $invitation->reception_venue ?? $invitation->venue_name ?? 'Tempat Resepsi' }}</strong>{{ $invitation->reception_address ?? $invitation->venue_address ?? '-' }}</p>
                    @if($receptionMapUrl)<div class="event-links"><a class="green-btn" href="{{ $receptionMapUrl }}" target="_blank" rel="noopener"><i class="fas fa-map-marker-alt"></i> Navigasi Map</a></div>@endif
                </div>

                @if($mapEmbedUrl)
                    <div class="map-frame" data-reveal="zoom"><iframe src="{{ $mapEmbedUrl }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen title="Peta lokasi acara"></iframe></div>
                @endif
            </section>

            <section class="card countdown-card" data-reveal>
                <div class="section-kicker">Countdown</div>
                <h2 class="section-title">Menuju Hari Bahagia</h2>
                <div class="countdown-grid countdown-group">
                    <div class="count-pill"><strong class="js-days">00</strong><small>Hari</small></div>
                    <div class="count-pill"><strong class="js-hours">00</strong><small>Jam</small></div>
                    <div class="count-pill"><strong class="js-minutes">00</strong><small>Menit</small></div>
                    <div class="count-pill"><strong class="js-seconds">00</strong><small>Detik</small></div>
                </div>
                <p class="countdown-note countdown-ended">Hari Bahagia Telah Tiba</p>
            </section>

            @if($hasStory)
                <section class="card" id="story" data-reveal>
                    <div class="section-kicker">Our Story</div>
                    <h2 class="section-title">Kisah Cinta</h2>
                    <div class="green-line"></div>

                    @if($milestones && count($milestones) > 0)
                        <div class="story-list">
                            @foreach($milestones as $milestone)
                                <article class="story-item" data-reveal>
                                    @if(!empty($milestone['date']))<p class="story-date">{{ $milestone['date'] }}</p>@endif
                                    <h3 class="story-title">{{ $milestone['title'] ?? 'Momen Spesial' }}</h3>
                                    @if(!empty($milestone['description']))<p class="story-desc">{{ $milestone['description'] }}</p>@endif
                                </article>
                            @endforeach
                        </div>
                    @else
                        <p class="story-text">{!! nl2br(e($invitation->love_story)) !!}</p>
                    @endif
                </section>
            @endif

            @if($gallery)
                <section class="card" id="gallery" data-reveal>
                    <div class="section-kicker">Momen Terindah</div>
                    <h2 class="section-title">Galeri</h2>
                    <div class="green-line"></div>
                    <div class="gallery-grid">
                        @foreach($gallery as $index => $photo)
                            <a class="gallery-item" href="{{ $photo }}" target="_blank" rel="noopener" data-reveal="zoom" style="--delay:{{ ($index % 3) * 60 }}ms">
                                <img src="{{ $photo }}" alt="Foto {{ $invitation->couple_title }} {{ $index + 1 }}" loading="lazy">
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif

            @if($invitation->bank_name || $invitation->bank_account_number || $invitation->bank_name_2 || $invitation->bank_account_number_2)
                <section class="card" id="gift" data-reveal>
                    <div class="section-kicker">Wedding Gift</div>
                    <h2 class="section-title">Kado</h2>
                    <div class="green-line"></div>
                    <p class="gift-note">Doa restu Anda merupakan karunia yang sangat berarti bagi kedua mempelai. Namun jika memberi adalah ungkapan tanda kasih, Anda dapat menggunakan rekening berikut.</p>

                    <div class="gift-grid">
                        @if($invitation->bank_name || $invitation->bank_account_number)
                            <article class="gift-card" data-reveal>
                                @if($logo = $bankLogo($invitation->bank_name))
                                    <img class="gift-logo" src="{{ $logo }}" alt="{{ $invitation->bank_name }}">
                                @endif
                                <p class="gift-bank">{{ $invitation->bank_name ?? 'Rekening 1' }}</p>
                                <p class="gift-number">{{ $invitation->bank_account_number ?? '-' }}</p>
                                <p class="gift-owner">{{ $invitation->bank_account_name ?? $invitation->couple_title }}</p>
                                @if($invitation->bank_account_number)
                                    <button type="button" class="copy-btn" data-copy="{{ $invitation->bank_account_number }}"><i class="fas fa-copy"></i> Salin Nomor</button>
                                @endif
                            </article>
                        @endif

                        @if($invitation->bank_name_2 || $invitation->bank_account_number_2)
                            <article class="gift-card" data-reveal style="--delay:100ms">
                                @if($logo = $bankLogo($invitation->bank_name_2))
                                    <img class="gift-logo" src="{{ $logo }}" alt="{{ $invitation->bank_name_2 }}">
                                @endif
                                <p class="gift-bank">{{ $invitation->bank_name_2 ?? 'Rekening 2' }}</p>
                                <p class="gift-number">{{ $invitation->bank_account_number_2 ?? '-' }}</p>
                                <p class="gift-owner">{{ $invitation->bank_account_name_2 ?? $invitation->couple_title }}</p>
                                @if($invitation->bank_account_number_2)
                                    <button type="button" class="copy-btn" data-copy="{{ $invitation->bank_account_number_2 }}"><i class="fas fa-copy"></i> Salin Nomor</button>
                                @endif
                            </article>
                        @endif
                    </div>
                </section>
            @endif

            <section class="card" id="rsvp" data-reveal>
                <div class="section-kicker">RSVP</div>
                <h2 class="section-title">Konfirmasi Kehadiran</h2>
                <div class="green-line"></div>

                @if(session('rsvp_success'))
                    <div class="alert"><i class="fas fa-check-circle"></i> {{ session('rsvp_success') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                @endif

                <form method="POST" action="{{ route('invitation.rsvp', $invitation->invitation_code) }}">
                    @csrf
                    <div class="form-row">
                        <div class="field">
                            <label for="name">Nama Lengkap</label>
                            <input id="name" type="text" name="name" value="{{ old('name', $guestName !== 'Tamu Undangan' ? $guestName : '') }}" required placeholder="Nama Anda">
                        </div>
                        <div class="field">
                            <label for="phone">Nomor HP / WhatsApp</label>
                            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="field">
                            <label for="rsvp_status">Kehadiran</label>
                            <select id="rsvp_status" name="rsvp_status" required>
                                <option value="attending" {{ old('rsvp_status') === 'attending' ? 'selected' : '' }}>Ya, saya akan hadir</option>
                                <option value="not_attending" {{ old('rsvp_status') === 'not_attending' ? 'selected' : '' }}>Maaf, tidak bisa hadir</option>
                                <option value="maybe" {{ old('rsvp_status') === 'maybe' ? 'selected' : '' }}>Masih mungkin</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="attending_count">Jumlah Tamu</label>
                            <input id="attending_count" type="number" name="attending_count" value="{{ old('attending_count', 1) }}" min="1" max="10">
                        </div>
                    </div>
                    <div class="field">
                        <label for="message">Ucapan &amp; Doa</label>
                        <textarea id="message" name="message" rows="4" placeholder="Tuliskan pesan untuk kedua mempelai...">{{ old('message') }}</textarea>
                    </div>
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

            <section class="card closing-card" data-reveal>
                <div class="section-kicker">Thank You</div>
                <h2 class="section-title">Terima Kasih</h2>
                <div class="green-line"></div>
                <p class="closing-names">{{ $invitation->couple_title }}</p>
                <p class="closing-note">Atas kehadiran dan doa restunya, kami ucapkan terima kasih.</p>
                <p class="closing-salam">Wassalamu’alaikum Warahmatullahi Wabarakatuh</p>
                <p class="credit">Peppy Garden · Weddintation</p>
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
            [data-reveal], [data-words] .word { opacity: 1 !important; transform: none !important; }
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
            window.setTimeout(initReveal, 250);

            if (audio) {
                audio.play().then(function () {
                    if (musicButton) musicButton.classList.add('playing');
                    if (musicIcon) musicIcon.className = 'fas fa-pause';
                }).catch(function () {});
            }

            window.setTimeout(function () { cover.style.display = 'none'; }, 1350);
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
            const countdownTarget = new Date(@json($countdownTarget->toIso8601String())).getTime();
            const dayNodes = document.querySelectorAll('.js-days');
            const hourNodes = document.querySelectorAll('.js-hours');
            const minuteNodes = document.querySelectorAll('.js-minutes');
            const secondNodes = document.querySelectorAll('.js-seconds');
            const endedNodes = document.querySelectorAll('.countdown-ended');
            const countdownGroups = document.querySelectorAll('.countdown-group');

            function updateCountdown() {
                const distance = countdownTarget - Date.now();
                const ended = distance <= 0;
                countdownGroups.forEach(function (group) { group.style.display = ended ? 'none' : ''; });
                endedNodes.forEach(function (node) { node.style.display = ended ? 'block' : 'none'; });
                if (ended) return;

                const pad = function (value) { return String(value).padStart(2, '0'); };
                const values = [
                    Math.floor(distance / 86400000),
                    Math.floor((distance % 86400000) / 3600000),
                    Math.floor((distance % 3600000) / 60000),
                    Math.floor((distance % 60000) / 1000),
                ];

                [dayNodes, hourNodes, minuteNodes, secondNodes].forEach(function (nodes, index) {
                    nodes.forEach(function (node) {
                        node.textContent = pad(values[index]);
                        if (index === 3) {
                            node.classList.remove('tick');
                            void node.offsetWidth;
                            node.classList.add('tick');
                        }
                    });
                });
            }

            updateCountdown();
            window.setInterval(updateCountdown, 1000);
        @endif

        document.querySelectorAll('[data-copy]').forEach(function (button) {
            button.addEventListener('click', function () {
                const value = button.getAttribute('data-copy');
                const original = button.innerHTML;
                const done = function () {
                    button.innerHTML = '<i class="fas fa-check"></i> Tersalin';
                    window.setTimeout(function () { button.innerHTML = original; }, 1800);
                };

                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(value).then(done).catch(done);
                } else {
                    const input = document.createElement('textarea');
                    input.value = value;
                    input.style.position = 'fixed';
                    input.style.opacity = '0';
                    document.body.appendChild(input);
                    input.select();
                    document.execCommand('copy');
                    document.body.removeChild(input);
                    done();
                }
            });
        });

        document.querySelectorAll('[data-words]').forEach(function (element) {
            const words = element.textContent.trim().split(/\s+/);
            element.textContent = '';
            words.forEach(function (word, index) {
                const span = document.createElement('span');
                span.className = 'word';
                span.style.setProperty('--word-index', index);
                span.textContent = word;
                element.appendChild(span);
                if (index < words.length - 1) element.appendChild(document.createTextNode(' '));
            });
        });

        const revealItems = document.querySelectorAll('[data-reveal]');
        let revealStarted = false;

        function initReveal() {
            if (revealStarted) return;
            revealStarted = true;

            if ('IntersectionObserver' in window && revealItems.length) {
                const observer = new IntersectionObserver(function (entries, obs) {
                    entries.forEach(function (entry) {
                        if (!entry.isIntersecting) return;
                        entry.target.classList.add('is-revealed');
                        obs.unobserve(entry.target);
                    });
                }, { threshold: .12, rootMargin: '0px 0px -8% 0px' });
                revealItems.forEach(function (item) { observer.observe(item); });
            } else {
                revealItems.forEach(function (item) { item.classList.add('is-revealed'); });
            }
        }

        const topNav = document.querySelector('.top-nav');
        window.addEventListener('scroll', function () {
            if (topNav) topNav.classList.toggle('scrolled', window.scrollY > 24);
        }, { passive: true });
    </script>

    @include('invitation-templates.partials.quick-nav')
</body>
</html>
