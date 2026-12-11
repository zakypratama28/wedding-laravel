@php
    $brideInitial = mb_strtoupper(mb_substr($invitation->bride_name ?? 'R', 0, 1));
    $groomInitial = mb_strtoupper(mb_substr($invitation->groom_name ?? 'S', 0, 1));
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
    <title>{{ $invitation->couple_title }} — Wayang Kencana</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&family=Philosopher:ital,wght@0,400;0,700;1,400&family=Pinyon+Script&family=Noto+Serif+Javanese:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --night: #070504;
            --night-2: #100b08;
            --night-3: #1a110b;
            --gold: #d4af37;
            --gold-light: #f0d27a;
            --gold-deep: #a47d25;
            --cream: #f7ead0;
            --muted: #b9a77d;
            --line: rgba(212, 175, 55, .3);
            --serif: 'Cinzel Decorative', Georgia, serif;
            --body: 'Philosopher', Georgia, serif;
            --script: 'Pinyon Script', cursive;
            --java: 'Noto Serif Javanese', serif;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: var(--body);
            background: var(--night);
            color: var(--cream);
            line-height: 1.75;
            overflow-x: hidden;
        }
        body.locked { overflow: hidden; }
        img { display: block; max-width: 100%; }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }
        .container { width: min(100% - 40px, 1060px); margin: 0 auto; }
        .center { text-align: center; }

        /* ── SVG ornament defaults ─────────────────────── */
        .svg-defs { position: absolute; width: 0; height: 0; overflow: hidden; }
        .ornament {
            display: block;
            color: var(--gold);
            fill: none;
            stroke: currentColor;
            stroke-width: 1.6;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .ornament--thin { stroke-width: 1.1; }

        /* ── Cover ─────────────────────────────────────── */
        .cover {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow: hidden;
            background: var(--night);
            transition: transform .9s cubic-bezier(.77, 0, .18, 1) .38s, opacity .7s ease .38s;
        }
        .cover.is-open { transform: translateY(-100%); opacity: 0; pointer-events: none; }
        .cover-bg {
            position: absolute;
            inset: 0;
            background-position: center;
            background-size: cover;
            filter: brightness(.36) saturate(.75);
            transform: scale(1.08);
            animation: coverZoom 20s ease-out both;
            transition: transform 1s ease, opacity .8s ease;
        }
        .cover-overlay {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 50% 38%, rgba(212, 175, 55, .12), transparent 36%),
                linear-gradient(180deg, rgba(7, 5, 4, .55) 0%, rgba(7, 5, 4, .80) 55%, rgba(7, 5, 4, .98) 100%);
            transition: opacity .7s ease;
        }
        .cover.is-open .cover-frame { transform: translateY(-32px) scale(.985); opacity: 0; }
        .cover.is-open .cover-overlay { opacity: 0; transition-delay: .08s; }
        .cover.is-open .cover-bg { animation: none; transform: scale(1.16); opacity: 0; transition-delay: .15s; }
        .cover.is-open .cover-wayang { opacity: 0; transform: translateY(24px); }
        .cover.is-open .cover-fireflies { opacity: 0; }
        @keyframes coverZoom {
            from { transform: scale(1.16); }
            to { transform: scale(1.08); }
        }
        .cover-frame {
            position: relative;
            z-index: 4;
            width: min(430px, 100%);
            padding: 0 10px;
            text-align: center;
            border: 0;
            outline: 0;
            background: transparent;
            backdrop-filter: none;
            transition: transform .75s cubic-bezier(.2, .7, .2, 1), opacity .55s ease;
        }
        .cover-frame::before,
        .cover-frame::after { display: none; }

        .cover-art {
            position: relative;
            z-index: 3;
            width: min(315px, 70vw);
            aspect-ratio: 1;
            margin: 0 auto 8px;
        }
        .cover-floral {
            position: absolute;
            inset: 0;
            background-position: center;
            background-repeat: no-repeat;
            background-size: contain;
            filter: drop-shadow(0 0 18px rgba(212, 175, 55, .18));
        }
        .cover-photo-circle {
            position: absolute;
            inset: 18.5%;
            border-radius: 50%;
            overflow: hidden;
            border: 1px solid rgba(212, 175, 55, .9);
            box-shadow: 0 0 0 4px rgba(7, 5, 4, .85), 0 0 0 5px rgba(212, 175, 55, .35);
        }
        .cover-photo-circle img { width: 100%; height: 100%; object-fit: cover; }
        .cover-cloud-ornament {
            position: absolute;
            z-index: -1;
            width: 64%;
            opacity: .58;
            pointer-events: none;
            animation: cloudShake 7s ease-in-out infinite;
        }
        .cover-cloud-ornament--a { top: -2%; right: -18%; }
        .cover-cloud-ornament--b { bottom: 3%; left: -18%; --flip: -1; animation-duration: 8s; animation-direction: reverse; }
        .cover-cloud-ornament--c { top: 23%; left: -22%; width: 42%; opacity: .34; animation-duration: 10s; }
        @keyframes cloudShake {
            0%, 100% { transform: translateY(0) scaleX(var(--flip, 1)); }
            50% { transform: translateY(-5px) scaleX(var(--flip, 1)); }
        }
        .cover-bottom-cloud {
            position: absolute;
            bottom: -6px;
            z-index: 1;
            width: 45%;
            opacity: .38;
            pointer-events: none;
            animation: cloudShake 8s ease-in-out infinite;
        }
        .cover-bottom-cloud--left { left: -8%; }
        .cover-bottom-cloud--right { right: -8%; --flip: -1; animation-direction: reverse; }

        .cover-kicker {
            font-size: .58rem;
            letter-spacing: .32em;
            text-transform: uppercase;
            color: var(--gold-light);
            margin-bottom: 13px;
        }
        .cover-photo-wrap {
            position: relative;
            width: min(230px, 58vw);
            aspect-ratio: 1;
            margin: 0 auto 14px;
        }
        .cover-photo {
            position: absolute;
            inset: 15%;
            border-radius: 50%;
            overflow: hidden;
            border: 1px solid var(--gold);
            box-shadow: 0 0 0 5px var(--night), 0 0 0 6px rgba(212, 175, 55, .35);
        }
        .cover-photo img { width: 100%; height: 100%; object-fit: cover; }
        .cover-ring {
            position: absolute;
            inset: -3%;
            width: 106%;
            height: 106%;
            color: var(--gold);
            animation: spinSlow 90s linear infinite;
            pointer-events: none;
        }
        .cover-ring .ornament { width: 100%; height: 100%; }
        .cover-cloud {
            position: absolute;
            width: 58%;
            color: var(--gold);
            opacity: .55;
            pointer-events: none;
        }
        .cover-cloud--a { top: 8%; right: -13%; animation: cloudFloat 9s ease-in-out infinite; }
        .cover-cloud--b { bottom: 4%; left: -15%; transform: scaleX(-1); animation: cloudFloat 11s ease-in-out infinite reverse; }

        .cover-names {
            font-family: var(--serif);
            font-size: clamp(2.1rem, 7.6vw, 3.05rem);
            font-weight: 700;
            line-height: 1.08;
            color: var(--cream);
            text-shadow: 0 2px 18px rgba(212, 175, 55, .18);
        }
        .cover-names span { display: block; }
        .cover-names em {
            display: block;
            margin: 2px 0 2px 12px;
            font-family: var(--script);
            font-size: .72em;
            font-style: normal;
            color: var(--gold);
        }
        .cover-date {
            margin-top: 9px;
            font-size: .66rem;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: var(--muted);
        }
        .cover-guest {
            width: fit-content;
            max-width: 100%;
            margin: 13px auto 0;
            padding: 7px 18px;
            border-top: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
            color: var(--muted);
            font-size: .62rem;
            letter-spacing: .12em;
            text-transform: uppercase;
        }
        .cover-guest strong {
            display: block;
            margin-top: 2px;
            font-family: var(--body);
            font-size: 1.05rem;
            letter-spacing: 0;
            text-transform: none;
            color: var(--cream);
            overflow-wrap: anywhere;
        }
        .cover-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 13px;
            padding: 11px 24px;
            border: 1px solid var(--gold);
            border-radius: 999px;
            background: var(--gold);
            color: #1b1208;
            font-size: .64rem;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow: 0 0 0 0 rgba(212, 175, 55, .35);
            animation: pulseGold 2.8s ease-in-out infinite;
            transition: background .2s ease, color .2s ease;
        }
        .cover-btn:hover { background: var(--gold-light); color: #120d08; }
        @keyframes pulseGold {
            0%, 100% { box-shadow: 0 0 0 0 rgba(212, 175, 55, .32); }
            50% { box-shadow: 0 0 0 9px rgba(212, 175, 55, 0); }
        }
        .cover-hint {
            margin-top: 10px;
            font-size: .5rem;
            letter-spacing: .24em;
            text-transform: uppercase;
            color: rgba(247, 234, 208, .38);
        }

        .cover-wayang {
            position: absolute;
            bottom: -8px;
            z-index: 2;
            width: min(200px, 30vw);
            color: var(--gold);
            opacity: .82;
            pointer-events: none;
            transition: opacity .5s ease, transform .5s ease;
            filter: drop-shadow(0 0 14px rgba(212, 175, 55, .22));
        }
        .cover-wayang img { display: block; width: 100%; height: auto; }
        .cover-wayang--left { left: -8px; animation: wayangSway 7s ease-in-out infinite; transform-origin: 50% 100%; }
        .cover-wayang--right { right: -8px; animation: wayangSway 8s ease-in-out infinite reverse; transform-origin: 50% 100%; }
        .cover-wayang .ornament { width: 100%; height: auto; }
        @keyframes wayangSway {
            0%, 100% { transform: rotate(-1.5deg) translateY(0); }
            50% { transform: rotate(1.5deg) translateY(-5px); }
        }
        .cover-fireflies { position: absolute; inset: 0; z-index: 1; overflow: hidden; pointer-events: none; transition: opacity .5s ease; }
        .firefly {
            position: absolute;
            left: var(--x);
            top: var(--y);
            width: 3px;
            height: 3px;
            border-radius: 50%;
            background: var(--gold-light);
            box-shadow: 0 0 8px 2px rgba(240, 210, 122, .45);
            animation: fireflyFloat var(--d) ease-in-out infinite;
            animation-delay: var(--delay);
            opacity: .75;
        }
        @keyframes fireflyFloat {
            0%, 100% { transform: translate3d(0, 0, 0); opacity: .2; }
            50% { transform: translate3d(var(--dx), var(--dy), 0); opacity: .95; }
        }
        @keyframes spinSlow { to { transform: rotate(360deg); } }
        @keyframes cloudFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-7px); }
        }

        /* ── Top nav ───────────────────────────────────── */
        .top-nav {
            position: sticky;
            top: 0;
            z-index: 900;
            background: rgba(7, 5, 4, .94);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(12px);
            transition: box-shadow .3s ease;
        }
        .top-nav.scrolled { box-shadow: 0 10px 28px rgba(0, 0, 0, .4); }
        .top-nav-inner { display: flex; align-items: center; justify-content: space-between; gap: 22px; padding: 13px 0; }
        .top-nav-brand { font-family: var(--serif); font-size: 1.2rem; color: var(--gold-light); white-space: nowrap; }
        .top-nav-links { display: flex; align-items: center; gap: 24px; }
        .top-nav-links a {
            font-size: .62rem;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: var(--muted);
            transition: color .2s ease;
        }
        .top-nav-links a:hover { color: var(--gold-light); }

        /* ── Sections ──────────────────────────────────── */
        .section { position: relative; padding: 88px 0; }
        .section[id] { scroll-margin-top: 70px; }
        .section-dark { background: var(--night); }
        .section-deep { background: var(--night-2); }
        .section-head { max-width: 700px; margin: 0 auto 42px; text-align: center; }
        .kicker {
            margin-bottom: 9px;
            font-size: .58rem;
            font-weight: 700;
            letter-spacing: .32em;
            text-transform: uppercase;
            color: var(--gold);
        }
        .h2 {
            font-family: var(--serif);
            font-size: clamp(1.9rem, 4.5vw, 2.65rem);
            font-weight: 700;
            line-height: 1.15;
            color: var(--cream);
        }
        .lead { margin-top: 11px; color: var(--muted); font-size: .9rem; }
        .divider-gold {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin: 16px auto 0;
            color: var(--gold);
        }
        .divider-gold::before,
        .divider-gold::after {
            content: '';
            width: 54px;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--gold));
        }
        .divider-gold::after { background: linear-gradient(90deg, var(--gold), transparent); }
        .divider-gold span { font-size: .65rem; }

        /* ── Opening / quote ───────────────────────────── */
        .opening { position: relative; overflow: hidden; }
        .opening-gunungan {
            width: min(180px, 45vw);
            margin: 0 auto 22px;
            color: var(--gold);
            opacity: .55;
            animation: floatSlow 8s ease-in-out infinite;
        }
        .opening-gunungan .ornament { width: 100%; height: auto; }
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
        .arabic {
            direction: rtl;
            font-size: clamp(1.45rem, 4.5vw, 1.9rem);
            line-height: 2;
            color: var(--gold-light);
            margin-bottom: 13px;
        }
        .quote-box {
            max-width: 720px;
            margin: 0 auto;
            padding: 26px 0;
            border-top: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
        }
        .quote-text {
            max-width: 640px;
            margin: 0 auto;
            color: var(--muted);
            font-size: .96rem;
            font-style: italic;
            line-height: 1.8;
        }
        .quote-ref { margin-top: 10px; font-size: .61rem; letter-spacing: .16em; color: var(--gold); }
        .greeting {
            margin: 28px auto 8px;
            font-family: var(--serif);
            font-size: 1.25rem;
            color: var(--gold-light);
        }
        .opening-copy { max-width: 640px; margin: 10px auto 0; color: var(--muted); font-size: .9rem; }

        /* ── Couple ────────────────────────────────────── */
        .couple-grid {
            display: grid;
            grid-template-columns: 1fr 0.25fr 1fr;
            align-items: center;
            gap: 22px;
            max-width: 880px;
            margin: 0 auto;
            text-align: center;
        }
        .couple-photo-wrap {
            position: relative;
            width: min(230px, 58vw);
            aspect-ratio: 1;
            margin: 0 auto 18px;
        }
        .couple-photo {
            position: absolute;
            inset: 14%;
            border-radius: 50%;
            overflow: hidden;
            border: 1px solid var(--gold);
            box-shadow: 0 0 0 5px var(--night-2), 0 0 0 6px rgba(212, 175, 55, .3);
        }
        .couple-photo img { width: 100%; height: 100%; object-fit: cover; }
        .couple-photo-wrap .cover-ring { inset: -2%; width: 104%; height: 104%; }
        .role { font-size: .56rem; font-weight: 700; letter-spacing: .26em; text-transform: uppercase; color: var(--gold); }
        .couple-name {
            margin: 7px 0 6px;
            font-family: var(--serif);
            font-size: clamp(1.55rem, 3.8vw, 2.25rem);
            font-weight: 700;
            line-height: 1.15;
            color: var(--cream);
            overflow-wrap: anywhere;
        }
        .couple-parents { color: var(--muted); font-size: .8rem; line-height: 1.8; }
        .couple-parents strong { color: var(--cream); font-weight: 400; }
        .ig-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 9px;
            color: var(--gold-light);
            font-size: .64rem;
            letter-spacing: .06em;
        }
        .ig-link:hover { color: var(--cream); }
        .amp {
            font-family: var(--script);
            font-size: 2.6rem;
            color: var(--gold);
            line-height: 1;
        }

        /* ── Events ────────────────────────────────────── */
        .events { overflow: hidden; }
        .gunungan-divider { width: min(220px, 55vw); margin: 0 auto 28px; color: var(--gold); opacity: .5; }
        .gunungan-divider .ornament { width: 100%; height: auto; }
        .event-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 22px; max-width: 860px; margin: 0 auto; }
        .event-card {
            position: relative;
            padding: 30px 24px;
            text-align: center;
            border: 1px solid var(--line);
            background: linear-gradient(180deg, rgba(212, 175, 55, .045), transparent);
            transition: transform .35s ease, box-shadow .35s ease;
        }
        .event-card:hover { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(0, 0, 0, .35); }
        .event-icon { display: grid; place-items: center; width: 42px; height: 42px; margin: 0 auto 12px; border: 1px solid var(--line); border-radius: 50%; color: var(--gold); }
        .event-label { font-size: .58rem; font-weight: 700; letter-spacing: .22em; text-transform: uppercase; color: var(--gold); }
        .event-date { margin: 6px 0 4px; font-family: var(--serif); font-size: 1.4rem; color: var(--cream); }
        .event-time { color: var(--gold-light); font-size: .75rem; letter-spacing: .08em; }
        .event-place { margin-top: 13px; color: var(--muted); font-size: .8rem; line-height: 1.75; }
        .event-place strong { display: block; color: var(--cream); font-weight: 400; }
        .event-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 14px;
            padding-bottom: 3px;
            border-bottom: 1px solid var(--line);
            color: var(--gold-light);
            font-size: .59rem;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
        }
        .event-actions { display: flex; justify-content: center; flex-wrap: wrap; gap: 14px; margin-top: 26px; }
        .outline-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 17px;
            border: 1px solid var(--line);
            color: var(--gold-light);
            font-size: .6rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            transition: background .2s ease, color .2s ease;
        }
        .outline-btn:hover { background: var(--gold); color: #1b1208; }
        .map-frame {
            max-width: 840px;
            aspect-ratio: 16 / 9;
            margin: 30px auto 0;
            border: 1px solid var(--line);
            overflow: hidden;
        }
        .map-frame iframe { width: 100%; height: 100%; border: 0; display: block; }

        /* ── Countdown ─────────────────────────────────── */
        .countdown-section { background: var(--night-3); }
        .countdown {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 8px;
            max-width: 620px;
            margin: 0 auto;
        }
        .count-cell { padding: 18px 5px 15px; text-align: center; border: 1px solid var(--line); background: rgba(0, 0, 0, .15); }
        .count-num { display: block; font-family: var(--serif); font-size: clamp(1.9rem, 5vw, 2.7rem); line-height: 1; color: var(--gold-light); }
        .count-label { display: block; margin-top: 7px; font-size: .48rem; letter-spacing: .2em; text-transform: uppercase; color: var(--muted); }
        .countdown-note { margin-top: 20px; font-family: var(--serif); font-size: 1.3rem; color: var(--gold); }

        /* ── Story ─────────────────────────────────────── */
        .story-list { max-width: 680px; margin: 0 auto; position: relative; }
        .story-item { position: relative; padding: 0 0 26px 26px; border-left: 1px solid var(--line); }
        .story-item:last-child { padding-bottom: 0; }
        .story-item::before { content: ''; position: absolute; top: 5px; left: -4px; width: 7px; height: 7px; border-radius: 50%; background: var(--gold); box-shadow: 0 0 10px rgba(212, 175, 55, .7); }
        .story-date { font-size: .58rem; letter-spacing: .18em; text-transform: uppercase; color: var(--gold); }
        .story-title { margin: 3px 0 5px; font-family: var(--serif); font-size: 1.25rem; color: var(--cream); }
        .story-desc { color: var(--muted); font-size: .85rem; line-height: 1.75; }
        .story-text { max-width: 680px; margin: 0 auto; text-align: center; color: var(--muted); font-size: .9rem; line-height: 1.9; }

        /* ── Gallery ───────────────────────────────────── */
        .gallery-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; }
        .gallery-item { position: relative; aspect-ratio: 1; overflow: hidden; border: 1px solid var(--line); }
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; filter: saturate(.75); transition: transform .6s ease, filter .4s ease; }
        .gallery-item:hover img { transform: scale(1.06); filter: saturate(1); }
        .gallery-item::after { content: '\f00e'; font-family: 'Font Awesome 6 Free'; font-weight: 900; position: absolute; inset: 0; display: grid; place-items: center; color: var(--gold-light); background: rgba(7, 5, 4, .3); opacity: 0; transition: opacity .3s ease; }
        .gallery-item:hover::after { opacity: 1; }

        /* ── Gift ──────────────────────────────────────── */
        .gift-grid { display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; max-width: 860px; margin: 0 auto; }
        .gift-card { flex: 0 1 360px; padding: 28px 22px; text-align: center; border: 1px solid var(--line); background: rgba(212, 175, 55, .035); }
        .gift-bank { color: var(--gold); font-size: .58rem; letter-spacing: .2em; text-transform: uppercase; }
        .gift-number { margin: 5px 0 3px; font-family: var(--serif); font-size: 1.7rem; color: var(--cream); overflow-wrap: anywhere; }
        .gift-owner { color: var(--muted); font-size: .8rem; }
        .copy-btn { margin-top: 14px; padding: 8px 15px; border: 1px solid var(--line); background: transparent; color: var(--gold-light); font-size: .58rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; cursor: pointer; }
        .copy-btn:hover { background: var(--gold); color: #1b1208; }
        .gift-note { max-width: 620px; margin: 0 auto 28px; text-align: center; color: var(--muted); font-size: .86rem; }

        /* ── RSVP ──────────────────────────────────────── */
        .rsvp-card { max-width: 760px; margin: 0 auto; padding: 34px; border: 1px solid var(--line); background: rgba(0, 0, 0, .18); }
        .form-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .field { display: flex; flex-direction: column; gap: 5px; margin-bottom: 14px; }
        .field label { font-size: .58rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: var(--gold); }
        .field input, .field select, .field textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--line);
            border-radius: 0;
            background: rgba(7, 5, 4, .55);
            color: var(--cream);
            font-size: .88rem;
            outline: none;
        }
        .field input::placeholder, .field textarea::placeholder { color: rgba(185, 167, 125, .45); }
        .field input:focus, .field select:focus, .field textarea:focus { border-color: var(--gold); }
        .field textarea { resize: vertical; min-height: 100px; }
        .submit-btn { display: inline-flex; align-items: center; justify-content: center; gap: 7px; width: 100%; padding: 12px 18px; border: 1px solid var(--gold); background: var(--gold); color: #1b1208; font-size: .62rem; font-weight: 700; letter-spacing: .15em; text-transform: uppercase; cursor: pointer; transition: background .2s ease; }
        .submit-btn:hover { background: var(--gold-light); }
        .alert { margin-bottom: 16px; padding: 11px 14px; border: 1px solid var(--line); color: var(--gold-light); font-size: .82rem; }
        .alert ul { margin: 0; padding-left: 18px; }
        .wishes { display: grid; gap: 10px; max-height: 420px; margin-top: 24px; overflow-y: auto; padding-right: 4px; }
        .wish { padding: 14px 16px; border-left: 2px solid var(--gold); background: rgba(212, 175, 55, .04); }
        .wish-author { font-family: var(--serif); color: var(--gold-light); font-size: 1.05rem; }
        .wish-text { margin-top: 3px; color: var(--muted); font-size: .83rem; overflow-wrap: anywhere; }

        /* ── Closing ───────────────────────────────────── */
        .closing { padding: 82px 0 78px; text-align: center; background: var(--night-2); border-top: 1px solid var(--line); overflow: hidden; }
        .closing-gunungan { width: min(180px, 40vw); margin: 0 auto 16px; color: var(--gold); opacity: .45; }
        .closing-names { font-family: var(--serif); font-size: clamp(1.9rem, 5.5vw, 2.8rem); color: var(--cream); }
        .closing-note { max-width: 620px; margin: 14px auto 0; color: var(--muted); font-size: .88rem; }
        .closing-salam { margin-top: 24px; font-family: var(--serif); font-size: 1.15rem; color: var(--gold-light); }
        .credit { margin-top: 28px; font-size: .54rem; letter-spacing: .2em; text-transform: uppercase; color: rgba(185, 167, 125, .4); }

        /* ── Motion ────────────────────────────────────── */
        [data-reveal] { opacity: 0; transform: translate3d(0, 24px, 0); transition: opacity .85s ease, transform .85s cubic-bezier(.2, .7, .2, 1); transition-delay: var(--delay, 0ms); will-change: opacity, transform; }
        [data-reveal="left"] { transform: translate3d(-24px, 0, 0); }
        [data-reveal="right"] { transform: translate3d(24px, 0, 0); }
        [data-reveal="zoom"] { transform: scale(.94); }
        [data-reveal].is-revealed { opacity: 1; transform: none; will-change: auto; }
        [data-words] .word { display: inline-block; opacity: 0; transform: translateY(7px); transition: opacity .5s ease, transform .5s ease; transition-delay: calc(var(--word-index, 0) * 42ms); }
        [data-words].is-revealed .word { opacity: 1; transform: none; }
        .section-head .kicker::after { content: ''; display: block; width: 38px; height: 1px; margin: 9px auto 0; background: var(--gold); transform: scaleX(0); transform-origin: center; transition: transform .8s ease .2s; }
        .section-head.is-revealed .kicker::after { transform: scaleX(1); }
        .event-card.is-revealed .event-icon { animation: iconIn .8s ease both; }
        @keyframes iconIn { from { opacity: 0; transform: scale(.7) rotate(-8deg); } to { opacity: 1; transform: none; } }
        .count-num.tick { animation: numPulse .35s ease; }
        @keyframes numPulse { 50% { transform: translateY(-3px) scale(1.05); color: var(--cream); } }
        .music-btn { position: fixed; right: 18px; bottom: 24px; z-index: 950; display: grid; place-items: center; width: 46px; height: 46px; border: 1px solid var(--line); border-radius: 50%; background: rgba(7, 5, 4, .9); color: var(--gold); font-size: .95rem; cursor: pointer; backdrop-filter: blur(8px); }
        .music-btn.playing i { animation: spinSlow 4s linear infinite; }

        /* ── Responsive ────────────────────────────────── */
        @media (max-width: 900px) {
            .event-grid { grid-template-columns: 1fr; }
            .map-frame { aspect-ratio: 4 / 3; }
            .cover-wayang { width: 150px; opacity: .55; }
        }
        @media (max-width: 768px) {
            .top-nav { display: none; }
            .container { width: min(100% - 32px, 1060px); }
            .section { padding: 66px 0; }
            .couple-grid { grid-template-columns: 1fr; gap: 16px; }
            .amp { font-size: 2rem; }
            .form-row { grid-template-columns: 1fr; gap: 0; }
            .rsvp-card { padding: 22px 16px; }
            .gallery-grid { gap: 7px; }
            .cover-wayang { width: 120px; opacity: .4; }
            .cover-fireflies { opacity: .7; }
            .cover-frame { padding: 17px 13px 14px; }
            .cover-photo-wrap { width: min(205px, 56vw); }
        }
        @media (max-width: 480px) {
            .cover-names { font-size: 1.7rem; }
            .cover-date { font-size: .58rem; }
            .cover-photo-wrap { width: 190px; }
            .gallery-grid { grid-template-columns: repeat(2, 1fr); }
            .countdown { gap: 5px; }
            .count-cell { padding: 14px 3px 12px; }
            .count-num { font-size: 1.65rem; }
            .count-label { font-size: .42rem; letter-spacing: .13em; }
            .gift-card { padding: 22px 16px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .cover-bg,
            .cover-btn,
            .cover-wayang,
            .cover-fireflies .firefly,
            .cover-ring,
            .cover-cloud,
            .opening-gunungan,
            .event-card.is-revealed .event-icon,
            .count-num.tick,
            .music-btn.playing i {
                animation: none !important;
            }
            [data-reveal], [data-words] .word { opacity: 1; transform: none; transition: none; }
            .cover, .cover-bg, .cover-overlay, .cover-frame, .cover-wayang, .cover-fireflies { transition: none; }
        }
    </style>
</head>
<body class="locked">

<svg class="svg-defs" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">
    <symbol id="wk-groom" viewBox="0 0 180 280">
        <path d="M88 22c13 0 23 10 23 23 0 11-7 20-18 22l2 12c19 6 33 19 41 39 8 20 8 43 0 63-8 20-22 37-39 49-7 5-14 8-22 9"/>
        <path d="M68 66c-4-17-1-31 9-43l11 15 12-21 13 21 15-14c4 20-1 34-13 44"/>
        <path d="M62 103c-18 22-28 50-28 79 0 20 6 38 18 54"/>
        <path d="M116 102c18 22 28 50 28 79 0 17-4 32-12 46"/>
        <path d="M84 78c9 8 18 8 27 0"/>
        <circle cx="101" cy="47" r="2.2" fill="currentColor" stroke="none"/>
        <path d="M74 118c10 6 21 6 31 0M72 141c12 7 24 7 36 0M72 164c12 7 26 7 38 0"/>
        <path d="M44 190c12-10 27-11 40-3M134 190c-12-10-27-11-40-3"/>
    </symbol>
    <symbol id="wk-bride" viewBox="0 0 180 280">
        <path d="M89 25c14 0 24 10 24 23 0 11-7 20-18 22l2 13c18 6 31 18 38 36 8 20 7 43-2 62-8 18-21 33-35 45-7 6-15 10-24 12"/>
        <path d="M69 70c-7-17-5-32 6-44 4 11 10 18 17 21 8-13 17-18 28-16 6 11 4 25-5 36"/>
        <path d="M63 106c-17 22-26 49-26 77 0 21 7 39 20 55"/>
        <path d="M117 105c17 22 26 49 26 77 0 18-5 34-15 48"/>
        <path d="M76 80c9 7 18 7 27 0"/>
        <circle cx="102" cy="50" r="2" fill="currentColor" stroke="none"/>
        <path d="M76 119c10 6 20 6 30 0M75 142c11 7 22 7 33 0M76 165c11 6 23 6 34 0"/>
        <path d="M50 195c12-11 27-12 40-4M130 195c-12-11-27-12-40-4"/>
        <circle cx="91" cy="180" r="5"/>
        <path d="M84 180h14"/>
    </symbol>
    <symbol id="wk-gunungan" viewBox="0 0 240 320">
        <path d="M120 12c31 39 69 74 89 120 18 42 12 88-6 128-18 40-49 54-83 54s-65-14-83-54c-18-40-24-86-6-128C51 86 89 51 120 12Z"/>
        <path d="M120 42v252M120 96c-25 6-44 23-55 48M120 96c25 6 44 23 55 48"/>
        <path d="M120 145c-21 8-36 21-44 42M120 145c21 8 36 21 44 42M120 196c-14 8-24 19-30 34M120 196c14 8 24 19 30 34"/>
        <path d="M84 74c-9 8-16 17-22 27M156 74c9 8 16 17 22 27"/>
        <circle cx="120" cy="78" r="6"/>
    </symbol>
    <symbol id="wk-cloud" viewBox="0 0 300 120">
        <path d="M10 86c22 0 29-25 51-25 13 0 22 9 29 19 9-24 29-39 54-39 27 0 48 18 55 44 20-10 43-5 58 10-23 7-51 9-82 9H50c-19 0-32-5-40-18Z"/>
        <path d="M45 83c15-15 37-15 53 0M107 79c12-19 42-21 60-1M183 86c14-13 36-11 48 4"/>
    </symbol>
    <symbol id="wk-ring" viewBox="0 0 360 360">
        <circle cx="180" cy="180" r="158"/>
        <circle cx="180" cy="180" r="144" stroke-dasharray="3 9"/>
        <g>
            <path d="M180 22c14 28 14 51 0 70-14-19-14-42 0-70Z"/>
            <path d="M180 22c14 28 14 51 0 70-14-19-14-42 0-70Z" transform="rotate(30 180 180)"/>
            <path d="M180 22c14 28 14 51 0 70-14-19-14-42 0-70Z" transform="rotate(60 180 180)"/>
            <path d="M180 22c14 28 14 51 0 70-14-19-14-42 0-70Z" transform="rotate(90 180 180)"/>
            <path d="M180 22c14 28 14 51 0 70-14-19-14-42 0-70Z" transform="rotate(120 180 180)"/>
            <path d="M180 22c14 28 14 51 0 70-14-19-14-42 0-70Z" transform="rotate(150 180 180)"/>
            <path d="M180 22c14 28 14 51 0 70-14-19-14-42 0-70Z" transform="rotate(180 180 180)"/>
            <path d="M180 22c14 28 14 51 0 70-14-19-14-42 0-70Z" transform="rotate(210 180 180)"/>
            <path d="M180 22c14 28 14 51 0 70-14-19-14-42 0-70Z" transform="rotate(240 180 180)"/>
            <path d="M180 22c14 28 14 51 0 70-14-19-14-42 0-70Z" transform="rotate(270 180 180)"/>
            <path d="M180 22c14 28 14 51 0 70-14-19-14-42 0-70Z" transform="rotate(300 180 180)"/>
            <path d="M180 22c14 28 14 51 0 70-14-19-14-42 0-70Z" transform="rotate(330 180 180)"/>
        </g>
    </symbol>
    <symbol id="wk-corner" viewBox="0 0 220 220">
        <path d="M12 208C58 168 88 124 96 68C100 40 116 20 146 10"/>
        <path d="M46 174c18-10 38-10 56-2M64 148c18-8 36-8 52 0M79 120c16-8 32-8 47-1M89 92c13-8 27-8 40-2"/>
        <path d="M42 184c-8-18-4-36 12-50M60 156c-8-17-4-34 12-46M78 128c-8-16-4-31 10-42"/>
        <circle cx="148" cy="9" r="2.2" fill="currentColor" stroke="none"/>
        <circle cx="104" cy="171" r="1.6" fill="currentColor" stroke="none"/>
        <circle cx="128" cy="90" r="1.6" fill="currentColor" stroke="none"/>
    </symbol>
</svg>

<nav class="top-nav" aria-label="Navigasi undangan">
    <div class="container top-nav-inner">
        <a href="#home" class="top-nav-brand">{{ $brideInitial }} &amp; {{ $groomInitial }}</a>
        <div class="top-nav-links">
            <a href="#home">Home</a>
            <a href="#couple">Mempelai</a>
            <a href="#events">Acara</a>
            @if($hasStory)<a href="#story">Cerita</a>@endif
            @if($gallery)<a href="#gallery">Galeri</a>@endif
            @if($invitation->bank_name || $invitation->bank_account_number || $invitation->bank_name_2 || $invitation->bank_account_number_2)<a href="#gift">Amplop</a>@endif
            <a href="#rsvp">RSVP</a>
        </div>
    </div>
</nav>

<section class="cover" id="cover">
    <div class="cover-bg" style="background-image:url('{{ $invitation->cover_photo_url }}')" aria-hidden="true"></div>
    <div class="cover-overlay" aria-hidden="true"></div>

    <div class="cover-fireflies" aria-hidden="true">
        @for($i = 0; $i < 14; $i++)
            <span class="firefly" style="--x:{{ 8 + ($i * 17) % 84 }}%; --y:{{ 12 + ($i * 29) % 72 }}%; --d:{{ 5 + ($i % 5) }}s; --delay:-{{ ($i % 7) }}s; --dx:{{ ($i % 2 ? 1 : -1) * (8 + ($i % 4) * 4) }}px; --dy:{{ -10 - ($i % 5) * 4 }}px"></span>
        @endfor
    </div>

    <div class="cover-wayang cover-wayang--left" aria-hidden="true"><img src="{{ asset('assets/img/themes/wayang-kencana/rama.svg') }}" alt=""></div>
    <div class="cover-wayang cover-wayang--right" aria-hidden="true"><img src="{{ asset('assets/img/themes/wayang-kencana/shinta.svg') }}" alt=""></div>

    <img class="cover-bottom-cloud cover-bottom-cloud--left" src="{{ asset('assets/img/themes/wayang-kencana/megamendung_2.svg') }}" alt="" aria-hidden="true">
    <img class="cover-bottom-cloud cover-bottom-cloud--right" src="{{ asset('assets/img/themes/wayang-kencana/megamendung_1.svg') }}" alt="" aria-hidden="true">

    <div class="cover-frame">
        <p class="cover-kicker">Undangan Pernikahan</p>

        <div class="cover-art">
            <img class="cover-cloud-ornament cover-cloud-ornament--a" src="{{ asset('assets/img/themes/wayang-kencana/megamendung_1.svg') }}" alt="" aria-hidden="true">
            <img class="cover-cloud-ornament cover-cloud-ornament--b" src="{{ asset('assets/img/themes/wayang-kencana/megamendung_2.svg') }}" alt="" aria-hidden="true">
            <img class="cover-cloud-ornament cover-cloud-ornament--c" src="{{ asset('assets/img/themes/wayang-kencana/megamendung_2.svg') }}" alt="" aria-hidden="true">

            <div class="cover-floral" style="background-image:url('{{ asset('assets/img/themes/wayang-kencana/flower-circle.svg') }}')">
                <div class="cover-photo-circle">
                    <img src="{{ $invitation->cover_photo_url }}" alt="Foto {{ $invitation->couple_title }}">
                </div>
            </div>
        </div>

        <h1 class="cover-names">
            <span>{{ $invitation->bride_name }}</span>
            <em>&amp;</em>
            <span>{{ $invitation->groom_name }}</span>
        </h1>
        <p class="cover-date">{{ $invitation->wedding_date_formatted ?? 'Tanggal Bahagia' }}</p>

        <div class="cover-guest">
            Kepada:
            <strong>{{ $guestName }}</strong>
        </div>

        <button type="button" class="cover-btn" onclick="openInvitation()">
            <i class="fas fa-envelope-open-text"></i> Buka Undangan
        </button>
    </div>
</section>

<main>
    <section class="section section-dark opening" id="home">
        <div class="container center">
            <svg class="opening-gunungan ornament ornament--thin" aria-hidden="true"><use href="#wk-gunungan"/></svg>
            <p class="kicker">Sugeng Rawuh</p>

            <div class="quote-box" data-reveal>
                @if($invitation->opening_quote)
                    <p class="quote-text" style="white-space:pre-line">{{ $invitation->opening_quote }}</p>
                @else
                    <p class="arabic">وَمِنْ كُلِّ شَيْءٍ خَلَقْنَا زَوْجَيْنِ لَعَلَّكُمْ تَذَكَّرُوْنَ</p>
                    <p class="quote-text">“Dan segala sesuatu Kami ciptakan berpasang-pasangan supaya kamu mengingat kebesaran Allah.”</p>
                    <p class="quote-ref">QS. Adz-Dzariyat: 49</p>
                @endif
            </div>

            <p class="greeting" data-reveal data-words style="--delay:80ms">Assalamu’alaikum Warahmatullahi Wabarakatuh</p>
            <p class="opening-copy" data-reveal data-words style="--delay:140ms">Kami mohon doa dan restunya atas pernikahan kami.</p>
        </div>
    </section>

    <section class="section section-deep" id="couple">
        <div class="container">
            <div class="section-head" data-reveal>
                <p class="kicker">The Bride &amp; The Groom</p>
                <h2 class="h2">Mempelai</h2>
                <div class="divider-gold"><span>❖</span></div>
            </div>

            <div class="couple-grid">
                <article data-reveal="left">
                    <div class="couple-photo-wrap">
                        <div class="couple-photo"><img src="{{ $invitation->bride_photo_url }}" alt="Mempelai wanita"></div>
                        <svg class="cover-ring ornament ornament--thin" aria-hidden="true"><use href="#wk-ring"/></svg>
                    </div>
                    <p class="role">The Bride</p>
                    <h3 class="couple-name">{{ $invitation->bride_name }}</h3>
                    <p class="couple-parents">Putri dari<br><strong>Bapak {{ $invitation->bride_father ?? '-' }}</strong> &amp; <strong>Ibu {{ $invitation->bride_mother ?? '-' }}</strong></p>
                    @if($brideInstagram)
                        <a class="ig-link" href="https://instagram.com/{{ $brideInstagram }}" target="_blank" rel="noopener"><i class="fab fa-instagram"></i> &#64;{{ $brideInstagram }}</a>
                    @endif
                </article>

                <div class="amp" data-reveal style="--delay:100ms">&amp;</div>

                <article data-reveal="right" style="--delay:140ms">
                    <div class="couple-photo-wrap">
                        <div class="couple-photo"><img src="{{ $invitation->groom_photo_url }}" alt="Mempelai pria"></div>
                        <svg class="cover-ring ornament ornament--thin" aria-hidden="true"><use href="#wk-ring"/></svg>
                    </div>
                    <p class="role">The Groom</p>
                    <h3 class="couple-name">{{ $invitation->groom_name }}</h3>
                    <p class="couple-parents">Putra dari<br><strong>Bapak {{ $invitation->groom_father ?? '-' }}</strong> &amp; <strong>Ibu {{ $invitation->groom_mother ?? '-' }}</strong></p>
                    @if($groomInstagram)
                        <a class="ig-link" href="https://instagram.com/{{ $groomInstagram }}" target="_blank" rel="noopener"><i class="fab fa-instagram"></i> &#64;{{ $groomInstagram }}</a>
                    @endif
                </article>
            </div>
        </div>
    </section>

    <section class="section events" id="events">
        <div class="container">
            <div class="section-head" data-reveal>
                <p class="kicker">Save The Date</p>
                <h2 class="h2">Acara</h2>
                <p class="lead">Kami bermaksud mengundang Bapak/Ibu/Saudara/i dalam acara pernikahan kami.</p>
            </div>

            <svg class="gunungan-divider ornament ornament--thin" aria-hidden="true" data-reveal><use href="#wk-gunungan"/></svg>

            <div class="event-grid">
                <article class="event-card" data-reveal>
                    <div class="event-icon"><i class="fas fa-ring"></i></div>
                    <p class="event-label">Akad Nikah</p>
                    <h3 class="event-date">{{ $invitation->akad_date?->translatedFormat('l, d F Y') ?? $invitation->wedding_date_formatted ?? '-' }}</h3>
                    <p class="event-time">{{ $akadTime }} WIB — selesai</p>
                    <p class="event-place"><strong>{{ $invitation->venue_name ?? 'Tempat Akad' }}</strong>{{ $invitation->venue_address ?? '-' }}</p>
                    @if($akadMapUrl)<a href="{{ $akadMapUrl }}" target="_blank" rel="noopener" class="event-link"><i class="fas fa-location-dot"></i> Navigasi Map</a>@endif
                </article>

                <article class="event-card" data-reveal style="--delay:120ms">
                    <div class="event-icon"><i class="fas fa-glass-cheers"></i></div>
                    <p class="event-label">Resepsi</p>
                    <h3 class="event-date">{{ $invitation->wedding_date_formatted ?? '-' }}</h3>
                    <p class="event-time">{{ $weddingTime }} WIB — selesai</p>
                    <p class="event-place"><strong>{{ $invitation->reception_venue ?? $invitation->venue_name ?? 'Tempat Resepsi' }}</strong>{{ $invitation->reception_address ?? $invitation->venue_address ?? '-' }}</p>
                    @if($receptionMapUrl)<a href="{{ $receptionMapUrl }}" target="_blank" rel="noopener" class="event-link"><i class="fas fa-location-dot"></i> Navigasi Map</a>@endif
                </article>
            </div>

            @if($calendarUrl || $receptionMapUrl)
                <div class="event-actions" data-reveal>
                    @if($calendarUrl)<a href="{{ $calendarUrl }}" target="_blank" rel="noopener" class="outline-btn"><i class="fas fa-calendar-plus"></i> Simpan Tanggal</a>@endif
                    @if($receptionMapUrl)<a href="{{ $receptionMapUrl }}" target="_blank" rel="noopener" class="outline-btn"><i class="fas fa-route"></i> Petunjuk Lokasi</a>@endif
                </div>
            @endif

            @if($mapEmbedUrl)
                <div class="map-frame" data-reveal="zoom"><iframe src="{{ $mapEmbedUrl }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen title="Peta lokasi acara"></iframe></div>
            @endif
        </div>
    </section>

    <section class="section countdown-section">
        <div class="container center">
            <p class="kicker">Countdown</p>
            <h2 class="h2">Menuju Hari Bahagia</h2>
            <p class="lead">Kami menantikan kehadiran dan doa restu dari Bapak/Ibu/Saudara/i.</p>
            <div class="countdown" id="countdown" data-reveal aria-label="Hitung mundur hari pernikahan">
                <div class="count-cell"><span class="count-num" id="days">00</span><span class="count-label">Hari</span></div>
                <div class="count-cell"><span class="count-num" id="hours">00</span><span class="count-label">Jam</span></div>
                <div class="count-cell"><span class="count-num" id="minutes">00</span><span class="count-label">Menit</span></div>
                <div class="count-cell"><span class="count-num" id="seconds">00</span><span class="count-label">Detik</span></div>
            </div>
            <p class="countdown-note" id="countdownNote" hidden>Hari Bahagia Telah Tiba</p>
        </div>
    </section>

    @if($hasStory)
        <section class="section section-deep" id="story">
            <div class="container">
                <div class="section-head" data-reveal>
                    <p class="kicker">Our Story</p>
                    <h2 class="h2">Kisah Cinta</h2>
                    <div class="divider-gold"><span>❖</span></div>
                </div>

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
                    <p class="story-text" data-reveal>{!! nl2br(e($invitation->love_story)) !!}</p>
                @endif
            </div>
        </section>
    @endif

    @if($gallery)
        <section class="section section-dark" id="gallery">
            <div class="container">
                <div class="section-head" data-reveal>
                    <p class="kicker">Galeri</p>
                    <h2 class="h2">Momen Bahagia</h2>
                    <div class="divider-gold"><span>❖</span></div>
                </div>
                <div class="gallery-grid">
                    @foreach($gallery as $index => $photo)
                        <a class="gallery-item" href="{{ $photo }}" target="_blank" rel="noopener" data-reveal="zoom" style="--delay:{{ ($index % 3) * 80 }}ms">
                            <img src="{{ $photo }}" alt="Foto {{ $invitation->couple_title }} {{ $index + 1 }}" loading="lazy">
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($invitation->bank_name || $invitation->bank_account_number || $invitation->bank_name_2 || $invitation->bank_account_number_2)
        <section class="section section-deep" id="gift">
            <div class="container">
                <div class="section-head" data-reveal>
                    <p class="kicker">Wedding Gift</p>
                    <h2 class="h2">Tanda Kasih</h2>
                </div>
                <p class="gift-note" data-reveal>Tanpa mengurangi rasa hormat, bagi Bapak/Ibu/Saudara/i yang ingin memberikan tanda kasih untuk kami, dapat melalui:</p>
                <div class="gift-grid">
                    @if($invitation->bank_name || $invitation->bank_account_number)
                        <article class="gift-card" data-reveal>
                            <p class="gift-bank">{{ $invitation->bank_name ?? 'Rekening 1' }}</p>
                            <p class="gift-number">{{ $invitation->bank_account_number ?? '-' }}</p>
                            <p class="gift-owner">{{ $invitation->bank_account_name ?? $invitation->couple_title }}</p>
                            @if($invitation->bank_account_number)
                                <button type="button" class="copy-btn" data-copy="{{ $invitation->bank_account_number }}"><i class="fas fa-copy"></i> Salin Nomor</button>
                            @endif
                        </article>
                    @endif
                    @if($invitation->bank_name_2 || $invitation->bank_account_number_2)
                        <article class="gift-card" data-reveal style="--delay:120ms">
                            <p class="gift-bank">{{ $invitation->bank_name_2 ?? 'Rekening 2' }}</p>
                            <p class="gift-number">{{ $invitation->bank_account_number_2 ?? '-' }}</p>
                            <p class="gift-owner">{{ $invitation->bank_account_name_2 ?? $invitation->couple_title }}</p>
                            @if($invitation->bank_account_number_2)
                                <button type="button" class="copy-btn" data-copy="{{ $invitation->bank_account_number_2 }}"><i class="fas fa-copy"></i> Salin Nomor</button>
                            @endif
                        </article>
                    @endif
                </div>
            </div>
        </section>
    @endif

    <section class="section section-dark" id="rsvp">
        <div class="container">
            <div class="section-head" data-reveal>
                <p class="kicker">RSVP</p>
                <h2 class="h2">Konfirmasi Kehadiran</h2>
                <p class="lead">Merupakan suatu kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.</p>
            </div>

            <div class="rsvp-card" data-reveal>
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
            </div>
        </div>
    </section>

    <footer class="closing" id="thanks">
        <div class="container" data-reveal>
            <svg class="closing-gunungan ornament ornament--thin" aria-hidden="true"><use href="#wk-gunungan"/></svg>
            <p class="kicker">Matur Nuwun</p>
            <h2 class="closing-names">{{ $invitation->couple_title }}</h2>
            <p class="closing-note">Suatu kebahagiaan dan kehormatan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu kepada kami.</p>
            <p class="closing-salam">Wassalamu’alaikum Warahmatullahi Wabarakatuh</p>
            <p class="credit">Wayang Kencana · Weddintation</p>
        </div>
    </footer>
</main>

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
        window.setTimeout(initReveal, 300);

        if (audio) {
            audio.play().then(function () {
                if (musicButton) musicButton.classList.add('playing');
                if (musicIcon) musicIcon.className = 'fas fa-pause';
            }).catch(function () {});
        }

        window.setTimeout(function () { cover.style.display = 'none'; }, 1450);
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
        const countdownEl = document.getElementById('countdown');
        const countdownNote = document.getElementById('countdownNote');

        function updateCountdown() {
            const distance = countdownTarget - Date.now();
            const ended = distance <= 0;
            if (countdownEl) countdownEl.style.display = ended ? 'none' : '';
            if (countdownNote) countdownNote.hidden = !ended;
            if (ended) return;

            const pad = function (value) { return String(value).padStart(2, '0'); };
            const days = Math.floor(distance / 86400000);
            const hours = Math.floor((distance % 86400000) / 3600000);
            const minutes = Math.floor((distance % 3600000) / 60000);
            const seconds = Math.floor((distance % 60000) / 1000);

            document.getElementById('days').textContent = pad(days);
            document.getElementById('hours').textContent = pad(hours);
            document.getElementById('minutes').textContent = pad(minutes);
            document.getElementById('seconds').textContent = pad(seconds);

            const secondsEl = document.getElementById('seconds');
            if (secondsEl) {
                secondsEl.classList.remove('tick');
                void secondsEl.offsetWidth;
                secondsEl.classList.add('tick');
            }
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

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!reduceMotion) {
        const topNav = document.querySelector('.top-nav');
        window.addEventListener('scroll', function () {
            if (!topNav) return;
            topNav.classList.toggle('scrolled', window.scrollY > 24);
        }, { passive: true });
    }
</script>

@include('invitation-templates.partials.quick-nav')
</body>
</html>
