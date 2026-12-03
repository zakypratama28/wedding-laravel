<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Undangan pernikahan {{ $invitation->couple_title }}">
    <title>{{ $invitation->couple_title }} — The Wedding</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Manrope:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @php
        $guestName = isset($guestName) ? $guestName : request('to', request('guest', 'Tamu Undangan'));
        $brideInitial = mb_strtoupper(mb_substr($invitation->bride_name ?? 'A', 0, 1));
        $groomInitial = mb_strtoupper(mb_substr($invitation->groom_name ?? 'R', 0, 1));
        $gallery = array_slice($invitation->gallery_photo_urls, 0, 6);

        $musicCandidates = [
            'music/christian-ama-nothings-gonna-change-my-love-for-you.m4a',
            'music/christian-ama-nothings-gonna-change-my-love-for-you.mp3',
        ];
        $defaultMusic = null;

        foreach ($musicCandidates as $musicFile) {
            if (file_exists(public_path($musicFile))) {
                $defaultMusic = $musicFile;
                break;
            }
        }

        $musicSource = $invitation->custom_music ?: $defaultMusic;
        $musicUrl = null;
        $musicType = 'audio/mpeg';

        if ($musicSource) {
            $musicUrl = str_starts_with($musicSource, 'http')
                ? $musicSource
                : (str_starts_with($musicSource, 'music/') ? asset($musicSource) : asset('storage/'.$musicSource));

            $musicExtension = strtolower(pathinfo(parse_url($musicSource, PHP_URL_PATH) ?: $musicSource, PATHINFO_EXTENSION));
            $musicType = in_array($musicExtension, ['m4a', 'mp4'], true) ? 'audio/mp4' : 'audio/mpeg';
        }

        $countdownTarget = null;

        if ($invitation->wedding_date) {
            $countdownTime = $invitation->wedding_time ? substr((string) $invitation->wedding_time, 0, 5) : '10:00';

            try {
                $countdownTarget = $invitation->wedding_date->copy()->setTimeFromTimeString($countdownTime);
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
    @endphp

    <style>
        :root {
            --maroon: #4a0f1b;
            --maroon-2: #6b1a2a;
            --maroon-3: #2b0910;
            --ink: #241417;
            --rose: #c98b7a;
            --rose-light: #e6b7a8;
            --gold: #d8b08c;
            --gold-deep: #b98a61;
            --cream: #f7efe8;
            --cream-2: #efe2d7;
            --muted: #7a6669;
            --display: 'Cormorant Garamond', serif;
            --body: 'Manrope', sans-serif;
            --shadow: 0 24px 60px rgba(43, 9, 16, .16);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: var(--body);
            color: var(--ink);
            background: var(--cream);
            line-height: 1.7;
            overflow-x: hidden;
        }
        body.locked { overflow: hidden; }
        img { max-width: 100%; display: block; }
        a { color: inherit; }
        ::selection { background: var(--rose); color: #fff; }

        .container { width: min(1120px, calc(100% - 40px)); margin: 0 auto; }
        .section { padding: clamp(64px, 9vw, 118px) 0; position: relative; overflow: hidden; }
        .section-cream { background: var(--cream); }
        .section-blush { background: linear-gradient(180deg, var(--cream) 0%, #f2e3da 100%); }
        .section-maroon { background: var(--maroon); color: var(--cream); }
        .section-noir { background: var(--maroon-3); color: var(--cream); }

        .kicker {
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .36em;
            text-transform: uppercase;
            color: var(--gold-deep);
            margin-bottom: 14px;
        }
        .section-maroon .kicker, .section-noir .kicker { color: var(--gold); }
        .h2 {
            font-family: var(--display);
            font-weight: 600;
            font-size: clamp(2.1rem, 5vw, 3.4rem);
            line-height: 1.08;
            letter-spacing: -.01em;
        }
        .lead { max-width: 620px; color: var(--muted); margin-top: 14px; }
        .section-maroon .lead, .section-noir .lead { color: rgba(247, 239, 232, .72); }
        .section-head { max-width: 720px; margin: 0 auto 52px; text-align: center; }
        .section-head .lead { margin-left: auto; margin-right: auto; }

        .reveal { opacity: 0; transform: translateY(26px); transition: opacity .8s ease, transform .8s ease; }
        .reveal.visible { opacity: 1; transform: none; }
        @media (prefers-reduced-motion: reduce) {
            .reveal { opacity: 1; transform: none; transition: none; }
            * { animation-duration: .001ms !important; animation-iteration-count: 1 !important; }
        }

        /* ── Cover ─────────────────────────────────────── */
        .cover {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: grid;
            place-items: center;
            padding: 24px;
            overflow: hidden;
            background:
                radial-gradient(circle at 18% 12%, rgba(201, 139, 122, .22), transparent 32%),
                radial-gradient(circle at 84% 82%, rgba(216, 176, 140, .16), transparent 34%),
                linear-gradient(145deg, #6b1a2a 0%, #3a0a13 48%, #1a0509 100%);
            transition: transform .95s cubic-bezier(.77, 0, .18, 1), opacity .95s ease;
        }
        .cover.is-open { transform: translateY(-101%); opacity: 0; pointer-events: none; }
        .cover::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(216, 176, 140, .16) 1px, transparent 1px);
            background-size: 28px 28px;
            -webkit-mask-image: radial-gradient(circle at center, #000 18%, transparent 74%);
            mask-image: radial-gradient(circle at center, #000 18%, transparent 74%);
        }
        .cover::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 55%, rgba(15, 3, 6, .55));
            pointer-events: none;
        }

        .orb {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 28%, #f3c7b3 0%, #c98b7a 24%, #8f3342 52%, #3a0a13 78%, #1a0509 100%);
            box-shadow:
                inset -20px -24px 46px rgba(0, 0, 0, .6),
                inset 14px 16px 32px rgba(255, 255, 255, .18),
                0 34px 70px rgba(0, 0, 0, .5);
            animation: float 7s ease-in-out infinite;
        }
        .orb::after {
            content: '';
            position: absolute;
            width: 30%; height: 18%;
            top: 16%; left: 20%;
            border-radius: 50%;
            background: rgba(255, 255, 255, .34);
            filter: blur(7px);
            transform: rotate(-28deg);
        }
        .orb-1 { width: 170px; height: 170px; top: 8%; left: 6%; animation-delay: -1.2s; }
        .orb-2 { width: 82px; height: 82px; top: 24%; right: 10%; animation-delay: -3.4s; }
        .orb-3 { width: 120px; height: 120px; bottom: 10%; left: 12%; animation-delay: -2.1s; }
        .orb-4 { width: 54px; height: 54px; bottom: 24%; right: 16%; animation-delay: -4.6s; }
        .orb-5 { width: 36px; height: 36px; top: 48%; left: 18%; animation-delay: -5.2s; opacity: .7; }

        .ring {
            position: absolute;
            width: min(680px, 86vw);
            aspect-ratio: 1;
            border: 1px solid rgba(216, 176, 140, .34);
            border-radius: 50%;
            transform: perspective(900px) rotateX(66deg) rotateZ(16deg);
            box-shadow: 0 0 90px rgba(216, 176, 140, .16), inset 0 0 70px rgba(216, 176, 140, .08);
            animation: spin 28s linear infinite;
        }
        .ring::before, .ring::after {
            content: '';
            position: absolute;
            inset: 8%;
            border: 1px dashed rgba(216, 176, 140, .22);
            border-radius: 50%;
        }
        .ring::after { inset: 20%; border-style: solid; border-color: rgba(216, 176, 140, .14); }

        .cover-frame {
            position: absolute;
            inset: 14px;
            z-index: 1;
            border: 1px solid rgba(216, 176, 140, .44);
            border-radius: 22px;
            pointer-events: none;
        }
        .cover-frame::before {
            content: '';
            position: absolute;
            inset: 7px;
            border: 1px solid rgba(216, 176, 140, .16);
            border-radius: 16px;
        }
        .cover-frame::after {
            content: '';
            position: absolute;
            top: -5px;
            left: 50%;
            width: 8px;
            height: 8px;
            transform: translateX(-50%) rotate(45deg);
            background: var(--gold);
            box-shadow: 0 0 0 3px rgba(43, 9, 16, .9);
        }
        .cover-frame .corner {
            position: absolute;
            width: 28px;
            height: 28px;
            border-color: rgba(216, 176, 140, .9);
            border-style: solid;
        }
        .cover-frame .tl { top: -1px; left: -1px; border-width: 2px 0 0 2px; border-top-left-radius: 22px; }
        .cover-frame .tr { top: -1px; right: -1px; border-width: 2px 2px 0 0; border-top-right-radius: 22px; }
        .cover-frame .bl { bottom: -1px; left: -1px; border-width: 0 0 2px 2px; border-bottom-left-radius: 22px; }
        .cover-frame .br { bottom: -1px; right: -1px; border-width: 0 2px 2px 0; border-bottom-right-radius: 22px; }

        .cover-card {
            position: relative;
            z-index: 2;
            width: min(400px, 100%);
            max-height: calc(100svh - 56px);
            padding: 10px;
            display: flex;
            flex-direction: column;
            text-align: center;
            border: 1px solid rgba(216, 176, 140, .52);
            border-radius: 26px;
            background: linear-gradient(160deg, rgba(247, 239, 232, .13), rgba(247, 239, 232, .035));
            backdrop-filter: blur(16px);
            box-shadow: 0 44px 90px rgba(0, 0, 0, .46), inset 0 1px 0 rgba(255, 255, 255, .16);
            overflow: hidden;
        }
        .cover-card::before {
            content: '';
            position: absolute;
            inset: 6px;
            border: 1px solid rgba(216, 176, 140, .22);
            border-radius: 21px;
            pointer-events: none;
            z-index: 3;
        }
        .cover-photo {
            position: relative;
            flex: 0 0 auto;
            height: clamp(160px, 26vh, 250px);
            border: 1px solid rgba(216, 176, 140, .48);
            border-radius: 18px 18px 8px 8px;
            overflow: hidden;
            background: var(--maroon-3);
        }
        .cover-photo img { width: 100%; height: 100%; object-fit: cover; }
        .cover-photo::before {
            content: '';
            position: absolute;
            inset: 6px;
            border: 1px solid rgba(216, 176, 140, .4);
            border-radius: 13px 13px 4px 4px;
            z-index: 2;
            pointer-events: none;
        }
        .cover-photo::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 55%, rgba(43, 9, 16, .55));
            z-index: 1;
        }
        .cover-body {
            position: relative;
            z-index: 2;
            padding: 18px 20px 22px;
        }
        .cover-body::before {
            content: '';
            display: block;
            width: 48px;
            height: 1px;
            margin: 0 auto 14px;
            background: var(--gold);
            opacity: .8;
        }
        .cover-eyebrow { font-size: .58rem; letter-spacing: .46em; text-transform: uppercase; color: var(--gold); margin-bottom: 10px; }
        .monogram {
            font-family: var(--display);
            font-size: clamp(2.8rem, 10vw, 4.2rem);
            font-weight: 500;
            line-height: .9;
            color: var(--cream);
            text-shadow: 0 2px 0 #2b0910, 0 12px 34px rgba(0, 0, 0, .45);
        }
        .monogram span { display: inline-block; margin: 0 8px; font-style: italic; color: var(--rose-light); font-size: .58em; vertical-align: middle; }
        .cover-names { font-family: var(--display); font-size: 1.2rem; color: var(--cream); margin-top: 8px; letter-spacing: .02em; }
        .cover-date { margin-top: 5px; font-size: .66rem; letter-spacing: .22em; text-transform: uppercase; color: var(--gold); }
        .guest-box {
            display: block;
            width: fit-content;
            margin: 14px auto;
            padding: 9px 14px;
            border-top: 1px solid rgba(216, 176, 140, .26);
            border-bottom: 1px solid rgba(216, 176, 140, .26);
            max-width: 100%;
        }
        .guest-box span { display: block; font-size: .54rem; letter-spacing: .26em; text-transform: uppercase; color: rgba(247, 239, 232, .58); }
        .guest-box strong { display: block; font-family: var(--display); font-size: 1.2rem; color: var(--cream); margin-top: 2px; overflow-wrap: anywhere; }

        .btn-3d {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 26px;
            border: 0;
            border-radius: 999px;
            background: linear-gradient(180deg, #e3c2a3, var(--gold-deep));
            color: #2b0910;
            font-family: var(--body);
            font-size: .68rem;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 6px 0 #7c4e2e, 0 18px 34px rgba(0, 0, 0, .34);
            transition: transform .18s ease, box-shadow .18s ease;
        }
        .btn-3d:hover { transform: translateY(2px); box-shadow: 0 4px 0 #7c4e2e, 0 12px 24px rgba(0, 0, 0, .3); }
        .btn-3d:active { transform: translateY(6px); box-shadow: 0 0 0 #7c4e2e, 0 6px 14px rgba(0, 0, 0, .25); }

        .cover-hint { position: absolute; bottom: 22px; z-index: 2; font-size: .58rem; letter-spacing: .24em; text-transform: uppercase; color: rgba(247, 239, 232, .42); }

        /* ── Bottom Navigation ─────────────────────────── */
        .bottom-nav {
            position: fixed;
            left: 50%;
            bottom: calc(10px + env(safe-area-inset-bottom));
            transform: translateX(-50%);
            z-index: 950;
            width: min(720px, calc(100% - 20px));
            display: flex;
            align-items: stretch;
            gap: 2px;
            padding: 6px;
            border: 1px solid rgba(216, 176, 140, .28);
            border-radius: 18px;
            background: rgba(43, 9, 16, .92);
            backdrop-filter: blur(14px);
            box-shadow: 0 16px 40px rgba(0, 0, 0, .35), inset 0 1px 0 rgba(255, 255, 255, .08);
        }
        .bottom-nav a {
            flex: 1 1 0;
            min-width: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 3px;
            padding: 8px 2px 7px;
            border-radius: 12px;
            color: rgba(247, 239, 232, .62);
            text-decoration: none;
            font-size: .52rem;
            font-weight: 700;
            letter-spacing: .02em;
            text-transform: uppercase;
            line-height: 1;
            white-space: nowrap;
            transition: color .2s ease, background .2s ease;
        }
        .bottom-nav a i { font-size: .95rem; }
        .bottom-nav a span { max-width: 100%; overflow: hidden; text-overflow: ellipsis; }
        .bottom-nav a:hover { color: var(--gold); }
        .bottom-nav a.active {
            color: var(--gold);
            background: rgba(216, 176, 140, .12);
            box-shadow: inset 0 0 0 1px rgba(216, 176, 140, .16);
        }

        /* Notice demo digeser agar tidak menutupi bottom nav */
        .preview-notice { top: 16px !important; bottom: auto !important; }

        /* ── Hero ──────────────────────────────────────── */
        .hero {
            min-height: 100svh;
            display: grid;
            place-items: center;
            text-align: center;
            padding: 80px 20px 90px;
            color: var(--cream);
            background:
                linear-gradient(180deg, rgba(43, 9, 16, .55), rgba(43, 9, 16, .72)),
                url('{{ $invitation->cover_photo_url }}') center/cover no-repeat;
            position: relative;
            overflow: hidden;
        }
        .hero::after {
            content: '';
            position: absolute;
            width: min(760px, 92vw);
            aspect-ratio: 1;
            border: 1px solid rgba(216, 176, 140, .24);
            border-radius: 50%;
            top: 52%; left: 50%;
            transform: translate(-50%, -50%) perspective(900px) rotateX(68deg);
            pointer-events: none;
        }
        .hero-content { position: relative; z-index: 2; max-width: 820px; }
        .hero-kicker { font-size: .64rem; letter-spacing: .46em; text-transform: uppercase; color: var(--gold); margin-bottom: 22px; }
        .hero-title {
            font-family: var(--display);
            font-weight: 500;
            font-size: clamp(3rem, 9vw, 6.2rem);
            line-height: .95;
            letter-spacing: -.02em;
            text-shadow: 0 2px 0 rgba(43, 9, 16, .35), 0 18px 50px rgba(0, 0, 0, .42);
        }
        .hero-title .amp { display: block; font-size: .46em; font-style: italic; color: var(--rose-light); margin: 4px 0; }
        .hero-meta { margin-top: 26px; font-size: .74rem; letter-spacing: .24em; text-transform: uppercase; color: rgba(247, 239, 232, .78); }
        .hero-meta strong { color: var(--gold); font-weight: 700; }
        .hero-scroll {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 46px; height: 46px;
            margin-top: 38px;
            border-radius: 50%;
            border: 1px solid rgba(247, 239, 232, .36);
            color: var(--cream);
            text-decoration: none;
            animation: bob 2.2s ease-in-out infinite;
        }

        /* ── Couple ────────────────────────────────────── */
        .couple-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 26px; max-width: 900px; margin: 0 auto; }
        .couple-card {
            background: #fffaf5;
            border: 1px solid rgba(185, 138, 97, .24);
            border-radius: 24px;
            padding: 34px 26px;
            text-align: center;
            box-shadow: var(--shadow);
            position: relative;
        }
        .couple-card::before {
            content: '';
            position: absolute;
            inset: 10px;
            border: 1px solid rgba(185, 138, 97, .14);
            border-radius: 17px;
            pointer-events: none;
        }
        .couple-photo {
            width: 172px; height: 172px;
            margin: 0 auto 20px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--cream);
            outline: 1px solid rgba(185, 138, 97, .55);
            box-shadow: 0 18px 36px rgba(74, 15, 27, .22);
        }
        .couple-role { font-size: .58rem; letter-spacing: .3em; text-transform: uppercase; color: var(--gold-deep); margin-bottom: 6px; }
        .couple-name { font-family: var(--display); font-size: 2rem; font-weight: 600; line-height: 1.1; }
        .couple-parents { margin-top: 12px; font-size: .82rem; color: var(--muted); line-height: 1.7; }
        .couple-parents strong { color: var(--ink); }

        .countdown {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            max-width: 700px;
            margin: 42px auto 0;
        }
        .count-cell {
            padding: 18px 8px 14px;
            text-align: center;
            border-radius: 16px;
            background: linear-gradient(180deg, #fffaf5, #f1e1d5);
            border: 1px solid rgba(185, 138, 97, .24);
            box-shadow: inset 0 1px 0 #fff, 0 12px 26px rgba(74, 15, 27, .08);
        }
        .count-num { display: block; font-family: var(--display); font-size: clamp(1.9rem, 5vw, 2.8rem); font-weight: 600; line-height: 1; color: var(--maroon); }
        .count-label { display: block; margin-top: 6px; font-size: .52rem; letter-spacing: .24em; text-transform: uppercase; color: var(--muted); }
        .countdown-note {
            margin: 24px auto 0;
            text-align: center;
            font-family: var(--display);
            font-size: clamp(1.25rem, 4vw, 1.8rem);
            color: var(--maroon);
        }

        /* ── Events ────────────────────────────────────── */
        .event-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
        .event-card {
            padding: 32px 26px;
            border-radius: 24px;
            background: #fffaf5;
            border: 1px solid rgba(185, 138, 97, .22);
            box-shadow: var(--shadow);
            text-align: center;
            transition: transform .3s ease, box-shadow .3s ease;
        }
        .event-card:hover { transform: translateY(-6px); box-shadow: 0 30px 70px rgba(74, 15, 27, .2); }
        .event-icon {
            width: 64px; height: 64px;
            margin: 0 auto 18px;
            display: grid;
            place-items: center;
            border-radius: 18px;
            background: linear-gradient(145deg, var(--maroon-2), var(--maroon-3));
            color: var(--gold);
            font-size: 1.35rem;
            box-shadow: 0 12px 22px rgba(43, 9, 16, .28), inset 0 1px 0 rgba(255, 255, 255, .16);
            transform: perspective(500px) rotateX(8deg) rotateY(-8deg);
        }
        .event-name { font-family: var(--display); font-size: 1.8rem; font-weight: 600; }
        .event-date { margin-top: 8px; font-size: .72rem; letter-spacing: .16em; text-transform: uppercase; color: var(--gold-deep); font-weight: 700; }
        .event-place { margin-top: 14px; font-size: .9rem; color: var(--muted); }
        .event-place strong { display: block; color: var(--ink); }
        .event-map { display: inline-flex; align-items: center; gap: 8px; margin-top: 16px; font-size: .68rem; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; color: var(--maroon); text-decoration: none; border-bottom: 1px solid rgba(74, 15, 27, .28); padding-bottom: 3px; }
        .event-map:hover { color: var(--gold-deep); }
        .event-map-embed {
            max-width: 760px;
            margin: 32px auto 18px;
            border-radius: 22px;
            overflow: hidden;
            border: 1px solid rgba(185, 138, 97, .28);
            box-shadow: 0 24px 50px rgba(74, 15, 27, .14);
            background: #f1e1d5;
            aspect-ratio: 16 / 9;
        }
        .event-map-embed iframe { display: block; width: 100%; height: 100%; border: 0; }

        /* ── Story ─────────────────────────────────────── */
        .story-list { max-width: 900px; margin: 0 auto; display: grid; gap: 34px; }
        .story-item { display: grid; grid-template-columns: 1fr 1fr; gap: 32px; align-items: center; }
        .story-item > * { min-width: 0; }
        .story-item:nth-child(even) .story-photo { order: 2; }
        .story-photo {
            aspect-ratio: 4 / 3;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 26px 60px rgba(0, 0, 0, .28);
            border: 1px solid rgba(216, 176, 140, .3);
        }
        .story-photo img { width: 100%; height: 100%; object-fit: cover; }
        .story-empty {
            aspect-ratio: 4 / 3;
            border-radius: 22px;
            display: grid;
            place-items: center;
            background: rgba(216, 176, 140, .08);
            border: 1px dashed rgba(216, 176, 140, .36);
            color: var(--gold);
            font-size: 2rem;
        }
        .story-card {
            padding: 26px;
            border-radius: 20px;
            background: rgba(247, 239, 232, .055);
            border: 1px solid rgba(216, 176, 140, .24);
            backdrop-filter: blur(8px);
            overflow-wrap: anywhere;
        }
        .story-date { font-size: .62rem; letter-spacing: .24em; text-transform: uppercase; color: var(--gold); }
        .story-title { font-family: var(--display); font-size: 1.8rem; margin: 6px 0 8px; color: var(--cream); overflow-wrap: anywhere; }
        .story-desc { color: rgba(247, 239, 232, .72); font-size: .92rem; overflow-wrap: anywhere; word-break: break-word; }
        .story-text { max-width: 720px; margin: 0 auto; text-align: center; color: rgba(247, 239, 232, .78); font-size: 1.02rem; }

        /* ── Gallery ───────────────────────────────────── */
        .gallery-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
        .gallery-item {
            aspect-ratio: 1;
            border-radius: 18px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 18px 36px rgba(74, 15, 27, .16);
            border: 4px solid #fffaf5;
        }
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s ease; }
        .gallery-item::after {
            content: '\f004';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            inset: 0;
            display: grid;
            place-items: center;
            color: #fff;
            font-size: 1.4rem;
            background: rgba(74, 15, 27, .42);
            opacity: 0;
            transition: opacity .3s ease;
        }
        .gallery-item:hover img { transform: scale(1.08); }
        .gallery-item:hover::after { opacity: 1; }

        /* ── Gift ──────────────────────────────────────── */
        .gift-card {
            max-width: 520px;
            margin: 0 auto;
            padding: 34px 28px;
            text-align: center;
            border-radius: 24px;
            background: linear-gradient(160deg, rgba(247, 239, 232, .09), rgba(247, 239, 232, .025));
            border: 1px solid rgba(216, 176, 140, .34);
            box-shadow: 0 30px 70px rgba(0, 0, 0, .3);
        }
        .gift-icon {
            width: 58px; height: 58px;
            margin: 0 auto 18px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: linear-gradient(145deg, var(--gold), var(--gold-deep));
            color: var(--maroon-3);
            font-size: 1.3rem;
            box-shadow: 0 12px 24px rgba(216, 176, 140, .24);
        }
        .gift-bank { font-family: var(--display); font-size: 1.6rem; color: var(--gold); }
        .gift-number { font-size: clamp(1.5rem, 5vw, 2rem); font-weight: 700; letter-spacing: .06em; margin: 4px 0; overflow-wrap: anywhere; }
        .gift-owner { font-size: .82rem; color: rgba(247, 239, 232, .66); margin-bottom: 22px; }
        .btn-copy {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 11px 20px;
            border: 0;
            border-radius: 999px;
            background: var(--gold);
            color: var(--maroon-3);
            font-family: var(--body);
            font-size: .66rem;
            font-weight: 800;
            letter-spacing: .14em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background .2s ease, color .2s ease;
        }
        .btn-copy:hover { background: var(--cream); }

        /* ── RSVP & Wishes ─────────────────────────────── */
        .rsvp-card {
            max-width: 660px;
            margin: 0 auto;
            padding: clamp(26px, 5vw, 44px);
            border-radius: 26px;
            background: #fffaf5;
            border: 1px solid rgba(185, 138, 97, .22);
            box-shadow: var(--shadow);
        }
        .form-grid { display: grid; gap: 14px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .field label { display: block; font-size: .62rem; font-weight: 800; letter-spacing: .16em; text-transform: uppercase; color: var(--muted); margin-bottom: 7px; }
        .field input, .field select, .field textarea {
            width: 100%;
            padding: 13px 14px;
            border-radius: 12px;
            border: 1px solid rgba(185, 138, 97, .28);
            background: #fff;
            color: var(--ink);
            font-family: var(--body);
            font-size: .92rem;
            transition: border-color .2s ease, box-shadow .2s ease;
        }
        .field textarea { resize: vertical; min-height: 110px; }
        .field input:focus, .field select:focus, .field textarea:focus {
            outline: none;
            border-color: var(--maroon-2);
            box-shadow: 0 0 0 3px rgba(107, 26, 42, .1);
        }
        .form-submit {
            width: 100%;
            margin-top: 6px;
            padding: 15px 20px;
            border: 0;
            border-radius: 999px;
            background: linear-gradient(180deg, var(--maroon-2), var(--maroon-3));
            color: var(--cream);
            font-family: var(--body);
            font-size: .7rem;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow: 0 6px 0 #1a0509, 0 18px 30px rgba(43, 9, 16, .24);
            transition: transform .18s ease, box-shadow .18s ease;
        }
        .form-submit:hover { transform: translateY(2px); box-shadow: 0 4px 0 #1a0509, 0 12px 22px rgba(43, 9, 16, .2); }
        .form-submit:active { transform: translateY(6px); box-shadow: 0 0 0 #1a0509; }

        .alert { max-width: 660px; margin: 0 auto 18px; padding: 13px 16px; border-radius: 12px; font-size: .86rem; text-align: center; }
        .alert-error { background: #fef3f2; border: 1px solid #fecdca; color: #b42318; }
        .alert-success { background: #ecfdf3; border: 1px solid #abefc6; color: #067647; }

        .wishes { max-width: 760px; margin: 42px auto 0; display: grid; gap: 12px; }
        .wish {
            padding: 18px 20px;
            border-radius: 16px;
            background: rgba(255, 250, 245, .78);
            border: 1px solid rgba(185, 138, 97, .2);
            box-shadow: 0 10px 24px rgba(74, 15, 27, .06);
        }
        .wish-author { font-weight: 800; font-size: .86rem; color: var(--maroon); display: flex; align-items: center; gap: 8px; }
        .wish-author i { color: var(--gold-deep); }
        .wish-text { margin-top: 5px; font-size: .9rem; color: var(--muted); }

        /* ── Footer & Music ────────────────────────────── */
        .footer { background: var(--maroon-3); color: rgba(247, 239, 232, .62); text-align: center; padding: 54px 20px calc(104px + env(safe-area-inset-bottom)); }
        .footer-names { font-family: var(--display); font-size: clamp(2rem, 6vw, 3rem); color: var(--cream); }
        .footer-names span { color: var(--rose-light); font-style: italic; }
        .footer-note { margin-top: 10px; font-size: .72rem; letter-spacing: .14em; text-transform: uppercase; }

        .music-btn {
            position: fixed;
            right: 18px; bottom: calc(88px + env(safe-area-inset-bottom));
            z-index: 950;
            width: 48px; height: 48px;
            border-radius: 50%;
            border: 1px solid rgba(247, 239, 232, .4);
            background: rgba(43, 9, 16, .86);
            color: var(--gold);
            font-size: 1rem;
            cursor: pointer;
            backdrop-filter: blur(8px);
            box-shadow: 0 12px 26px rgba(0, 0, 0, .28);
        }
        .music-btn.playing i { animation: spin 4s linear infinite; }

        @keyframes float { 0%, 100% { transform: translateY(0) } 50% { transform: translateY(-18px) } }
        @keyframes spin { to { transform: rotate(360deg) } }
        @keyframes bob { 0%, 100% { transform: translateY(0) } 50% { transform: translateY(7px) } }

        @media (max-width: 900px) {
            .bottom-nav {
                bottom: calc(8px + env(safe-area-inset-bottom));
                width: calc(100% - 12px);
                padding: 5px;
                border-radius: 16px;
            }
            .bottom-nav a {
                gap: 2px;
                padding: 7px 1px 6px;
                font-size: .46rem;
            }
            .bottom-nav a i { font-size: .85rem; }
            .couple-grid, .event-grid, .story-item { grid-template-columns: 1fr; }
            .story-item:nth-child(even) .story-photo { order: 0; }
            .story-list { gap: 22px; }
            .story-item { gap: 16px; }
            .story-photo { aspect-ratio: 16 / 11; }
            .story-card { padding: 20px; }
            .story-title { font-size: 1.5rem; }
            .gallery-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 576px) {
            .section { padding: 62px 0; }
            .container { width: min(100% - 32px, 1120px); }
            .hero-title { font-size: clamp(2.6rem, 14vw, 3.6rem); }
            .countdown { gap: 7px; }
            .count-cell { padding: 14px 4px 12px; }
            .count-num { font-size: 1.7rem; }
            .count-label { font-size: .46rem; letter-spacing: .14em; }
            .form-row { grid-template-columns: 1fr; }
            .gallery-grid { gap: 9px; }
            .gallery-item { border-width: 3px; border-radius: 13px; }
            .story-photo { aspect-ratio: 4 / 3; }
            .story-card { padding: 18px; }
            .story-desc { font-size: .88rem; }
            .event-map-embed { aspect-ratio: 4 / 3; border-radius: 16px; margin-top: 24px; }
            .couple-photo { width: 148px; height: 148px; }
            .cover-card { padding: 8px; }
            .cover-frame { inset: 10px; }
            .cover-photo { height: 190px; }
            .cover-body { padding: 16px 16px 20px; }
            .orb-1 { width: 120px; height: 120px; }
            .orb-3 { width: 90px; height: 90px; }
        }

        @media (max-height: 720px) {
            .cover-photo { height: 150px; }
            .monogram { font-size: 2.6rem; }
            .cover-body { padding: 14px 16px 18px; }
            .cover-body::before { margin-bottom: 10px; }
            .cover-eyebrow { margin-bottom: 8px; }
            .cover-names { margin-top: 6px; }
            .guest-box { margin: 10px auto; padding: 7px 12px; }
            .btn-3d { padding: 12px 22px; }
        }

        /* ── Cover v2: layered Mughal assets ──────────── */
        .cover {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            padding: 16px 14px;
            background: var(--maroon-3);
        }
        .cover::before, .cover::after { display: none; }
        .cover-bg {
            position: absolute;
            inset: 0;
            z-index: 0;
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
        }
        .cover-bg::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(10, 3, 6, .28) 0%, rgba(10, 3, 6, .08) 38%, rgba(10, 3, 6, .9) 100%);
        }
        .cover-art {
            position: relative;
            z-index: 2;
            flex: 1 1 auto;
            width: 100%;
            min-height: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px 0 2px;
        }
        .cover-frame-img {
            position: absolute;
            max-width: 92vw;
            max-height: 92%;
            width: auto;
            height: auto;
            object-fit: contain;
            z-index: 1;
            opacity: .96;
            filter: drop-shadow(0 22px 40px rgba(0, 0, 0, .38));
        }
        .cover-photo {
            position: relative;
            z-index: 2;
            flex: 0 0 auto;
            width: min(330px, 84vw);
            aspect-ratio: 4 / 5;
            height: auto;
            border-radius: 150px 150px 16px 16px;
            overflow: hidden;
            border: 1px solid rgba(216, 176, 140, .72);
            box-shadow: 0 20px 50px rgba(0, 0, 0, .45);
        }
        .cover-photo img { position: relative; z-index: 0; width: 100%; height: 100%; object-fit: cover; }
        .cover-photo::before {
            content: '';
            display: block;
            position: absolute;
            inset: 8px;
            border: 1px solid rgba(216, 176, 140, .55);
            border-radius: 120px 120px 8px 8px;
            z-index: 2;
            pointer-events: none;
        }
        .cover-photo::after {
            content: '';
            display: block;
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 58%, rgba(43, 9, 16, .25));
            z-index: 1;
            pointer-events: none;
        }
        .cover-floral {
            position: absolute;
            z-index: 3;
            bottom: -6px;
            width: min(190px, 42vw);
            height: auto;
            opacity: .92;
            pointer-events: none;
        }
        .cover-floral.left { left: -5%; transform: rotate(-7deg); }
        .cover-floral.right { right: -5%; transform: scaleX(-1) rotate(-7deg); }
        .cover-ornament {
            position: absolute;
            z-index: 3;
            top: -2px;
            left: 50%;
            width: min(72px, 18vw);
            height: auto;
            transform: translateX(-50%);
            opacity: .9;
            pointer-events: none;
        }
        .cover-card {
            position: relative;
            z-index: 4;
            flex: 0 0 auto;
            display: block;
            width: min(400px, calc(100% - 8px));
            max-height: none;
            padding: 16px 18px 18px;
            overflow: visible;
            border: 1px solid rgba(216, 176, 140, .55);
            border-radius: 22px;
            background: linear-gradient(160deg, rgba(43, 9, 16, .9), rgba(26, 5, 9, .94));
            backdrop-filter: blur(14px);
            box-shadow: 0 24px 60px rgba(0, 0, 0, .5), inset 0 1px 0 rgba(255, 255, 255, .12);
        }
        .cover-card::before {
            inset: 6px;
            border-color: rgba(216, 176, 140, .24);
            border-radius: 17px;
        }
        .cover-body { padding: 0; }
        .cover-body::before { margin-bottom: 10px; }
        .cover-eyebrow { margin-bottom: 8px; }
        .monogram { font-size: clamp(2.5rem, 9vw, 3.6rem); }
        .cover-names { margin-top: 5px; font-size: 1.1rem; }
        .cover-date { margin-top: 3px; font-size: .62rem; }
        .guest-box { margin: 11px auto; padding: 7px 12px; }
        .guest-box strong { font-size: 1.1rem; }
        .btn-3d { padding: 11px 22px; box-shadow: 0 5px 0 #7c4e2e, 0 14px 28px rgba(0, 0, 0, .32); }

        @media (max-width: 576px) {
            .cover { padding: 12px 10px; }
            .cover-photo { width: min(320px, 84vw); }
            .cover-floral { width: min(160px, 40vw); bottom: -4px; }
            .cover-ornament { width: min(62px, 16vw); }
            .cover-card { padding: 14px 14px 16px; }
        }

        @media (max-height: 720px) {
            .cover { padding: 10px; }
            .cover-photo { width: min(240px, 68vw); }
            .cover-floral { width: min(130px, 34vw); }
            .cover-ornament { width: min(50px, 13vw); }
            .cover-card { padding: 12px 14px 14px; }
            .cover-body::before { margin-bottom: 7px; }
            .cover-eyebrow { margin-bottom: 5px; }
            .monogram { font-size: 2.4rem; }
            .cover-names { margin-top: 3px; }
            .guest-box { margin: 8px auto; padding: 6px 10px; }
            .btn-3d { padding: 10px 20px; }
        }
    </style>
</head>
<body class="locked">

    <div class="cover" id="cover">
        <div class="cover-bg" style="background-image:url('{{ asset('assets/img/themes/maroon-3d/background.webp') }}')" aria-hidden="true"></div>

        <div class="cover-art">
            <img class="cover-frame-img" src="{{ asset('assets/img/themes/maroon-3d/frame.webp') }}" alt="">
            <div class="cover-photo">
                <img src="{{ $invitation->cover_photo_url }}" alt="Foto pengantin {{ $invitation->couple_title }}">
            </div>
            <img class="cover-floral left" src="{{ asset('assets/img/themes/maroon-3d/floral.webp') }}" alt="">
            <img class="cover-floral right" src="{{ asset('assets/img/themes/maroon-3d/floral.webp') }}" alt="">
            <img class="cover-ornament" src="{{ asset('assets/img/themes/maroon-3d/ornament.webp') }}" alt="">
        </div>

        <div class="cover-card">
            <div class="cover-body">
                <p class="cover-eyebrow">The Wedding Of</p>
                <div class="monogram">{{ $brideInitial }}<span>&</span>{{ $groomInitial }}</div>
                <p class="cover-names">{{ $invitation->couple_title }}</p>
                <p class="cover-date">{{ $invitation->wedding_date_formatted ?? 'Tanggal Bahagia' }}</p>

                <div class="guest-box">
                    <span>Kepada Yth.</span>
                    <strong>{{ $guestName }}</strong>
                </div>

                <button type="button" class="btn-3d" onclick="openInvitation()">
                    Buka Undangan <i class="fas fa-arrow-down"></i>
                </button>
            </div>
        </div>
    </div>

    <div class="site" id="site">
        <header class="hero" id="home">
            <div class="hero-content">
                <p class="hero-kicker">We Are Getting Married</p>
                <h1 class="hero-title">
                    {{ $invitation->bride_name }}
                    <span class="amp">&</span>
                    {{ $invitation->groom_name }}
                </h1>
                <p class="hero-meta">
                    <strong>{{ $invitation->wedding_date_formatted ?? 'Tanggal Bahagia' }}</strong>
                    @if($invitation->venue_name) &nbsp;·&nbsp; {{ $invitation->venue_name }} @endif
                </p>
                <a href="#couple" class="hero-scroll" aria-label="Lihat detail">
                    <i class="fas fa-chevron-down"></i>
                </a>
            </div>
        </header>

        <section class="section section-cream" id="couple">
            <div class="container">
                <div class="section-head reveal">
                    <p class="kicker">Bride & Groom</p>
                    <h2 class="h2">Dua Hati, Satu Perjalanan</h2>
                    <p class="lead">Dengan penuh rasa syukur, kami mengundang Anda untuk menjadi bagian dari hari istimewa kami.</p>
                </div>

                <div class="couple-grid">
                    <article class="couple-card reveal">
                        <img class="couple-photo" src="{{ $invitation->bride_photo_url }}" alt="{{ $invitation->bride_name }}">
                        <p class="couple-role">The Bride</p>
                        <h3 class="couple-name">{{ $invitation->bride_name }}</h3>
                        <p class="couple-parents">
                            Putri tercinta dari<br>
                            <strong>Bapak {{ $invitation->bride_father ?? '-' }}</strong> &amp; <strong>Ibu {{ $invitation->bride_mother ?? '-' }}</strong>
                        </p>
                    </article>

                    <article class="couple-card reveal">
                        <img class="couple-photo" src="{{ $invitation->groom_photo_url }}" alt="{{ $invitation->groom_name }}">
                        <p class="couple-role">The Groom</p>
                        <h3 class="couple-name">{{ $invitation->groom_name }}</h3>
                        <p class="couple-parents">
                            Putra tercinta dari<br>
                            <strong>Bapak {{ $invitation->groom_father ?? '-' }}</strong> &amp; <strong>Ibu {{ $invitation->groom_mother ?? '-' }}</strong>
                        </p>
                    </article>
                </div>

                <div class="countdown reveal" id="countdown" aria-label="Hitung mundur hari pernikahan">
                    <div class="count-cell"><span class="count-num" id="days">00</span><span class="count-label">Hari</span></div>
                    <div class="count-cell"><span class="count-num" id="hours">00</span><span class="count-label">Jam</span></div>
                    <div class="count-cell"><span class="count-num" id="minutes">00</span><span class="count-label">Menit</span></div>
                    <div class="count-cell"><span class="count-num" id="seconds">00</span><span class="count-label">Detik</span></div>
                </div>
                <p class="countdown-note" id="countdownNote" hidden>Hari Bahagia Telah Tiba</p>
            </div>
        </section>

        <section class="section section-blush" id="events">
            <div class="container">
                <div class="section-head reveal">
                    <p class="kicker">Save The Date</p>
                    <h2 class="h2">Waktu &amp; Tempat</h2>
                    <p class="lead">Merupakan kebahagiaan bagi kami apabila Anda berkenan hadir dan memberikan doa restu.</p>
                </div>

                <div class="event-grid">
                    <article class="event-card reveal">
                        <div class="event-icon"><i class="fas fa-ring"></i></div>
                        <h3 class="event-name">Akad Nikah</h3>
                        <p class="event-date">
                            {{ $invitation->akad_date?->format('d F Y') ?? $invitation->wedding_date_formatted ?? '-' }}
                            @if($invitation->akad_time) · {{ $invitation->akad_time }} WIB @endif
                        </p>
                        <p class="event-place">
                            <strong>{{ $invitation->venue_name ?? 'Tempat Akad' }}</strong>
                            {{ $invitation->venue_address ?? '-' }}
                        </p>
                    </article>

                    <article class="event-card reveal">
                        <div class="event-icon"><i class="fas fa-glass-cheers"></i></div>
                        <h3 class="event-name">Resepsi</h3>
                        <p class="event-date">
                            {{ $invitation->wedding_date_formatted ?? '-' }}
                            @if($invitation->wedding_time) · {{ $invitation->wedding_time }} WIB @endif
                        </p>
                        <p class="event-place">
                            <strong>{{ $invitation->reception_venue ?? $invitation->venue_name ?? 'Tempat Resepsi' }}</strong>
                            {{ $invitation->reception_address ?? $invitation->venue_address ?? '-' }}
                        </p>
                    </article>
                </div>

                @if($mapEmbedUrl)
                    <div class="event-map-embed reveal">
                        <iframe src="{{ $mapEmbedUrl }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen
                                title="Peta lokasi {{ $invitation->venue_name ?? 'acara' }}"></iframe>
                    </div>
                @endif

                @if($invitation->venue_map_link)
                    <div style="text-align:center;margin-top:20px" class="reveal">
                        <a href="{{ $invitation->venue_map_link }}" target="_blank" rel="noopener" class="event-map">
                            <i class="fas fa-location-dot"></i> Buka Petunjuk Lokasi
                        </a>
                    </div>
                @endif
            </div>
        </section>

        @if(($invitation->love_story_milestones && count($invitation->love_story_milestones) > 0) || $invitation->love_story)
        <section class="section section-maroon" id="story">
            <div class="container">
                <div class="section-head reveal">
                    <p class="kicker">Our Love Story</p>
                    <h2 class="h2">Kisah yang Kami Tulis Bersama</h2>
                </div>

                @if($invitation->love_story_milestones && count($invitation->love_story_milestones) > 0)
                    <div class="story-list">
                        @foreach($invitation->love_story_milestones as $milestone)
                            <article class="story-item reveal">
                                <div class="story-photo">
                                    @if(!empty($milestone['photo']))
                                        <img src="{{ str_starts_with($milestone['photo'], 'http') ? $milestone['photo'] : asset('storage/'.$milestone['photo']) }}" alt="{{ $milestone['title'] ?? 'Momen Cinta' }}">
                                    @else
                                        <div class="story-empty"><i class="fas fa-heart"></i></div>
                                    @endif
                                </div>
                                <div class="story-card">
                                    @if(!empty($milestone['date']))<p class="story-date">{{ $milestone['date'] }}</p>@endif
                                    <h3 class="story-title">{{ $milestone['title'] ?? 'Momen Spesial' }}</h3>
                                    @if(!empty($milestone['description']))<p class="story-desc">{!! nl2br(e($milestone['description'])) !!}</p>@endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="story-text reveal">{!! nl2br(e($invitation->love_story)) !!}</div>
                @endif
            </div>
        </section>
        @endif

        <section class="section section-cream" id="gallery">
            <div class="container">
                <div class="section-head reveal">
                    <p class="kicker">Our Moments</p>
                    <h2 class="h2">Galeri Kebersamaan</h2>
                    <p class="lead">Potongan momen yang kami simpan rapi sebagai cerita perjalanan kami.</p>
                </div>

                <div class="gallery-grid">
                    @foreach($gallery as $index => $photoUrl)
                        <figure class="gallery-item reveal">
                            <img src="{{ $photoUrl }}" alt="Foto kebersamaan {{ $index + 1 }}">
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>

        @if($invitation->bank_name)
        <section class="section section-maroon" id="gift">
            <div class="container">
                <div class="section-head reveal">
                    <p class="kicker">Wedding Gift</p>
                    <h2 class="h2">Tanda Kasih</h2>
                    <p class="lead">Kehadiran dan doa Anda adalah hadiah terindah. Jika berkenan memberi tanda kasih, kami menyediakan informasi berikut.</p>
                </div>

                <div class="gift-card reveal">
                    <div class="gift-icon"><i class="fas fa-wallet"></i></div>
                    <p class="gift-bank">{{ $invitation->bank_name }}</p>
                    <p class="gift-number">{{ $invitation->bank_account_number }}</p>
                    <p class="gift-owner">a/n {{ $invitation->bank_account_name }}</p>
                    <button type="button" class="btn-copy" onclick="copyRekening('{{ $invitation->bank_account_number }}', this)">
                        <i class="fas fa-copy"></i> Salin Nomor Rekening
                    </button>
                </div>
            </div>
        </section>
        @endif

        <section class="section section-blush" id="rsvp">
            <div class="container">
                <div class="section-head reveal">
                    <p class="kicker">RSVP</p>
                    <h2 class="h2">Konfirmasi Kehadiran</h2>
                    <p class="lead">Beritahu kami apakah Anda dapat hadir, dan tinggalkan doa untuk kedua mempelai.</p>
                </div>

                @if(session('rsvp_success'))
                    <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('rsvp_success') }}</div>
                @endif
                @if(session('wish_success'))
                    <div class="alert alert-success"><i class="fas fa-heart"></i> {{ session('wish_success') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-error">
                        <i class="fas fa-circle-exclamation"></i> {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('invitation.rsvp', $invitation->invitation_code) }}" class="rsvp-card reveal">
                    @csrf
                    <div class="form-grid">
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
                        <button type="submit" class="form-submit"><i class="fas fa-paper-plane"></i> Kirim RSVP</button>
                    </div>
                </form>

                @if($invitation->wishes->isNotEmpty())
                    <div class="wishes">
                        @foreach($invitation->wishes as $wish)
                            <article class="wish reveal">
                                <p class="wish-author"><i class="fas fa-heart"></i> {{ $wish->guest_name }}</p>
                                <p class="wish-text">{{ $wish->message }}</p>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <footer class="footer">
            <p class="footer-names">{{ $invitation->bride_name }} <span>&</span> {{ $invitation->groom_name }}</p>
            <p class="footer-note">Terima kasih telah menjadi bagian dari hari bahagia kami</p>
        </footer>

        <nav class="bottom-nav" aria-label="Navigasi undangan">
            <a href="#home" class="active" aria-current="location"><i class="fas fa-house"></i><span>Home</span></a>
            <a href="#couple"><i class="fas fa-heart"></i><span>Mempelai</span></a>
            <a href="#events"><i class="fas fa-calendar-days"></i><span>Acara</span></a>
            @if(($invitation->love_story_milestones && count($invitation->love_story_milestones) > 0) || $invitation->love_story)
                <a href="#story"><i class="fas fa-book-open"></i><span>Cerita</span></a>
            @endif
            <a href="#gallery"><i class="fas fa-images"></i><span>Galeri</span></a>
            @if($invitation->bank_name)
                <a href="#gift"><i class="fas fa-gift"></i><span>Amplop</span></a>
            @endif
            <a href="#rsvp"><i class="fas fa-envelope-open-text"></i><span>RSVP</span></a>
        </nav>

        @if($musicUrl)
            <audio id="bgMusic" loop preload="auto">
                <source src="{{ $musicUrl }}" type="{{ $musicType }}">
            </audio>
            <button type="button" class="music-btn" id="musicToggle" onclick="toggleAudio()" aria-label="Putar atau hentikan musik">
                <i class="fas fa-music" id="musicIcon"></i>
            </button>
        @endif
    </div>

    <noscript>
        <style>
            .cover { display: none !important; }
            body.locked { overflow: auto !important; }
        </style>
    </noscript>

    <script>
        function openInvitation() {
            const cover = document.getElementById('cover');
            cover.classList.add('is-open');
            document.body.classList.remove('locked');
            setTimeout(updateActiveNav, 60);

            @if($musicUrl)
            const audio = document.getElementById('bgMusic');
            if (audio) {
                audio.play().then(function () {
                    const button = document.getElementById('musicToggle');
                    const icon = document.getElementById('musicIcon');
                    if (button) button.classList.add('playing');
                    if (icon) icon.className = 'fas fa-pause';
                }).catch(function () {});
            }
            @endif

            setTimeout(() => { cover.style.display = 'none'; }, 1000);
        }

        const bottomNav = document.querySelector('.bottom-nav');
        const navLinks = bottomNav ? Array.from(bottomNav.querySelectorAll('a')) : [];
        const navSections = navLinks
            .map(function (link) { return document.querySelector(link.getAttribute('href')); })
            .filter(Boolean);

        function updateActiveNav() {
            if (!navLinks.length) return;

            const marker = window.scrollY + 150;
            let current = navSections[0];

            navSections.forEach(function (section) {
                if (section.offsetTop <= marker) current = section;
            });

            navLinks.forEach(function (link) {
                const isActive = current && link.getAttribute('href') === '#' + current.id;
                link.classList.toggle('active', isActive);
                if (isActive) {
                    link.setAttribute('aria-current', 'location');
                } else {
                    link.removeAttribute('aria-current');
                }
            });
        }

        window.addEventListener('scroll', updateActiveNav, { passive: true });
        window.addEventListener('resize', updateActiveNav);
        updateActiveNav();

        function updateCountdown() {
            @if($countdownTarget)
                const target = new Date(@json($countdownTarget->toIso8601String())).getTime();
            @else
                const target = Date.now() + 30 * 24 * 60 * 60 * 1000;
            @endif

            const distance = target - Date.now();
            const countdown = document.getElementById('countdown');
            const note = document.getElementById('countdownNote');
            const ended = distance < 0;

            if (countdown) countdown.style.display = ended ? 'none' : '';
            if (note) note.hidden = ! ended;

            const pad = (value) => String(value).padStart(2, '0');
            const days = Math.max(0, Math.floor(distance / 86400000));
            const hours = Math.max(0, Math.floor((distance % 86400000) / 3600000));
            const minutes = Math.max(0, Math.floor((distance % 3600000) / 60000));
            const seconds = Math.max(0, Math.floor((distance % 60000) / 1000));

            document.getElementById('days').textContent = pad(days);
            document.getElementById('hours').textContent = pad(hours);
            document.getElementById('minutes').textContent = pad(minutes);
            document.getElementById('seconds').textContent = pad(seconds);
        }
        updateCountdown();
        setInterval(updateCountdown, 1000);

        function copyRekening(value, button) {
            const done = () => {
                const original = button.innerHTML;
                button.innerHTML = '<i class="fas fa-check"></i> Tersalin';
                setTimeout(() => { button.innerHTML = original; }, 1800);
            };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(value).then(done).catch(fallbackCopy);
            } else {
                fallbackCopy();
            }

            function fallbackCopy() {
                const input = document.createElement('textarea');
                input.value = value;
                document.body.appendChild(input);
                input.select();
                document.execCommand('copy');
                document.body.removeChild(input);
                done();
            }
        }

        @if($musicUrl)
        function toggleAudio() {
            const audio = document.getElementById('bgMusic');
            const button = document.getElementById('musicToggle');
            const icon = document.getElementById('musicIcon');

            if (audio.paused) {
                audio.play().then(function () {
                    button.classList.add('playing');
                    icon.className = 'fas fa-pause';
                }).catch(function () {});
            } else {
                audio.pause();
                button.classList.remove('playing');
                icon.className = 'fas fa-music';
            }
        }

        (function () {
            const audio = document.getElementById('bgMusic');
            const button = document.getElementById('musicToggle');

            if (audio && button) {
                audio.addEventListener('error', function () {
                    button.style.display = 'none';
                });
            }
        })();
        @endif

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });

            document.querySelectorAll('.reveal').forEach(function (element) {
                observer.observe(element);
            });
        } else {
            document.querySelectorAll('.reveal').forEach(function (element) {
                element.classList.add('visible');
            });
        }
    </script>
    @include('invitation-templates.partials.motion')
</body>
</html>
