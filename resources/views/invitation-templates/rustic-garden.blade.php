@php
    $brideInitial = mb_strtoupper(mb_substr($invitation->bride_name ?? 'A', 0, 1));
    $groomInitial = mb_strtoupper(mb_substr($invitation->groom_name ?? 'R', 0, 1));
    $guestName = $guestName ?? request('to', request('guest', 'Tamu Undangan'));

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

    $musicSource = $invitation->custom_music;
    $musicUrl = null;
    $musicType = 'audio/mpeg';

    if (! $musicSource) {
        $musicCandidates = [
            'music/Christina-Perri-A-Thousand-Years-The-Piano-Guys.m4a',
            'music/Christina-Perri-A-Thousand-Years-The-Piano-Guys.mp3',
        ];

        foreach ($musicCandidates as $musicFile) {
            if (file_exists(public_path($musicFile))) {
                $musicSource = $musicFile;
                break;
            }
        }
    }

    if ($musicSource) {
        $musicUrl = str_starts_with($musicSource, 'http')
            ? $musicSource
            : (str_starts_with($musicSource, 'music/') ? asset($musicSource) : asset('storage/'.$musicSource));

        $musicExtension = strtolower(pathinfo(parse_url($musicSource, PHP_URL_PATH) ?: $musicSource, PATHINFO_EXTENSION));
        $musicType = in_array($musicExtension, ['m4a', 'mp4'], true) ? 'audio/mp4' : 'audio/mpeg';
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="{{ $invitation->couple_title }} — {{ $invitation->wedding_date_formatted ?? 'Undangan Pernikahan' }}">
    <title>{{ $invitation->couple_title }} — The Wedding Of</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Lora:ital,wght@0,400;0,500;1,400&family=Pinyon+Script&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --ivory: #fffcf3;
            --cream: #f5efe4;
            --sand: #e9dfcf;
            --gold: #a7945e;
            --gold-deep: #8a7642;
            --gold-soft: rgba(167, 148, 94, .28);
            --taupe: #8d776a;
            --ink: #252525;
            --muted: #6f6258;
            --shadow: 0 24px 60px rgba(37, 37, 37, .10);
            --serif: 'Cormorant Garamond', Georgia, serif;
            --sans: 'Poppins', system-ui, -apple-system, sans-serif;
            --script: 'Pinyon Script', cursive;
            --arabic: 'Amiri', serif;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: var(--sans);
            background: var(--ivory);
            color: var(--ink);
            line-height: 1.7;
            overflow-x: hidden;
        }
        body.locked { overflow: hidden; }
        img { display: block; max-width: 100%; }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }
        .container { width: min(100% - 40px, 1040px); margin: 0 auto; }
        .narrow { max-width: 760px; }
        .center { text-align: center; }

        /* ── Cover ─────────────────────────────────────── */
        .cover {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            overflow: hidden;
            transition: transform .85s cubic-bezier(.77, 0, .18, 1) .42s, opacity .7s ease .42s;
        }
        .cover.is-open { transform: translateY(-100%); opacity: 0; pointer-events: none; }
        .cover-bg {
            position: absolute;
            inset: 0;
            background-position: center;
            background-size: cover;
            transform: scale(1.04);
            transition: transform 1s ease, opacity .8s ease;
        }
        .cover-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(20, 16, 12, .50) 0%, rgba(20, 16, 12, .62) 45%, rgba(20, 16, 12, .88) 100%);
            transition: opacity .75s ease;
        }
        .cover-texture {
            position: absolute;
            inset: 0;
            z-index: 0;
            background: url('{{ asset('assets/img/themes/ivory-elegance/cover-texture.jpg') }}') center/cover;
            opacity: .16;
            mix-blend-mode: soft-light;
            pointer-events: none;
        }
        .cover-frame {
            position: relative;
            z-index: 2;
            width: min(560px, 100%);
            padding: clamp(30px, 6vw, 56px) clamp(22px, 6vw, 48px);
            text-align: center;
            border: 1px solid rgba(255, 252, 243, .42);
            outline: 1px solid rgba(167, 148, 94, .58);
            outline-offset: 8px;
            background: rgba(25, 19, 15, .26);
            backdrop-filter: blur(3px);
            transition: transform .75s cubic-bezier(.2, .7, .2, 1), opacity .6s ease;
        }
        .cover.is-open .cover-frame {
            transform: translateY(-34px) scale(.985);
            opacity: 0;
            transition-delay: 0s;
        }
        .cover.is-open .cover-overlay {
            opacity: 0;
            transition-delay: .10s;
        }
        .cover.is-open .cover-texture { opacity: 0; transition: opacity .5s ease; }
        .cover.is-open .cover-bg {
            animation: none;
            transform: scale(1.12) translateY(-3%);
            opacity: 0;
            transition-delay: .18s;
        }
        .cover.is-open .scroll-cue {
            opacity: 0;
            transition: opacity .3s ease;
        }
        .cover-frame::before,
        .cover-frame::after {
            content: '';
            position: absolute;
            width: 54px;
            height: 54px;
            border-color: var(--gold);
            border-style: solid;
            pointer-events: none;
        }
        .cover-frame::before { top: 10px; left: 10px; border-width: 1px 0 0 1px; }
        .cover-frame::after { right: 10px; bottom: 10px; border-width: 0 1px 1px 0; }
        .bismillah {
            font-family: var(--arabic);
            font-size: clamp(1.05rem, 3.5vw, 1.3rem);
            color: #e7d9b8;
            margin-bottom: 18px;
        }
        .cover-kicker {
            font-size: .64rem;
            letter-spacing: .38em;
            text-transform: uppercase;
            color: #e7d9b8;
            margin-bottom: 12px;
        }
        .cover-names {
            font-family: var(--serif);
            font-size: clamp(2.35rem, 8.5vw, 3.8rem);
            font-weight: 500;
            line-height: 1.02;
            color: var(--ivory);
        }
        .cover-names span {
            display: inline-block;
            font-family: var(--script);
            font-size: .68em;
            color: var(--gold);
            margin: 0 8px;
            vertical-align: middle;
        }
        .cover-date {
            margin-top: 16px;
            font-size: .68rem;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: rgba(255, 252, 243, .72);
        }
        .guest-box {
            width: fit-content;
            max-width: 100%;
            margin: 26px auto 0;
            padding: 11px 22px;
            border-top: 1px solid rgba(167, 148, 94, .55);
            border-bottom: 1px solid rgba(167, 148, 94, .55);
            color: rgba(255, 252, 243, .78);
            font-size: .68rem;
            letter-spacing: .12em;
            text-transform: uppercase;
        }
        .guest-box strong {
            display: block;
            margin-top: 2px;
            font-family: var(--serif);
            font-size: 1.25rem;
            font-weight: 600;
            letter-spacing: 0;
            text-transform: none;
            color: var(--ivory);
            overflow-wrap: anywhere;
        }
        .open-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            margin-top: 24px;
            padding: 13px 26px;
            border: 1px solid rgba(167, 148, 94, .8);
            border-radius: 999px;
            background: rgba(167, 148, 94, .16);
            color: var(--ivory);
            font-size: .7rem;
            font-weight: 600;
            letter-spacing: .14em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background .25s ease, color .25s ease, transform .25s ease;
        }
        .open-btn:hover { background: var(--gold); color: #211a12; transform: translateY(-1px); }
        .cover-hint {
            margin-top: 24px;
            font-size: .56rem;
            letter-spacing: .22em;
            text-transform: uppercase;
            color: rgba(255, 252, 243, .38);
        }

        /* ── Top Navigation (desktop) ──────────────────── */
        .top-nav {
            position: sticky;
            top: 0;
            z-index: 900;
            background: rgba(255, 252, 243, .94);
            border-bottom: 1px solid rgba(167, 148, 94, .25);
            backdrop-filter: blur(12px);
        }
        .top-nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            padding: 13px 0;
        }
        .top-nav-brand {
            font-family: var(--script);
            font-size: 1.75rem;
            color: var(--gold-deep);
            white-space: nowrap;
        }
        .top-nav-links { display: flex; align-items: center; gap: 26px; }
        .top-nav-links a {
            font-size: .66rem;
            font-weight: 600;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: var(--muted);
            transition: color .2s ease;
        }
        .top-nav-links a:hover { color: var(--gold-deep); }

        /* ── Sections ──────────────────────────────────── */
        .section { position: relative; padding: 92px 0; }
        .section[id] { scroll-margin-top: 72px; }
        .section-soft { background: var(--cream); }
        .section-soft,
        .rsvp-section {
            background-color: var(--cream);
            background-image:
                linear-gradient(rgba(255, 250, 240, .84), rgba(255, 250, 240, .90)),
                url('{{ asset('assets/img/themes/ivory-elegance/paper-texture.jpg') }}');
            background-size: cover;
            background-position: center;
        }
        .section-head { max-width: 700px; margin: 0 auto 46px; text-align: center; }
        .kicker {
            margin-bottom: 10px;
            font-size: .64rem;
            font-weight: 600;
            letter-spacing: .34em;
            text-transform: uppercase;
            color: var(--gold-deep);
        }
        .h2 {
            font-family: var(--serif);
            font-size: clamp(2rem, 4.5vw, 2.9rem);
            font-weight: 500;
            line-height: 1.1;
            color: var(--ink);
        }
        .lead { margin-top: 12px; color: var(--muted); font-size: .93rem; }

        /* ── Opening ───────────────────────────────────── */
        .opening { background: var(--ivory); }
        .opening::before {
            content: '';
            position: absolute;
            inset: 0;
            z-index: 0;
            background: url('{{ asset('assets/img/themes/ivory-elegance/paper-texture.jpg') }}') center/cover;
            opacity: .32;
            pointer-events: none;
        }
        .portrait {
            width: min(310px, 72vw);
            aspect-ratio: 3 / 4;
            margin: 0 auto 34px;
            border-radius: 170px 170px 18px 18px;
            overflow: hidden;
            border: 1px solid var(--gold);
            outline: 1px solid rgba(167, 148, 94, .3);
            outline-offset: 7px;
            box-shadow: var(--shadow);
        }
        .portrait img {
            position: relative;
            top: -8%;
            width: 100%;
            height: 116%;
            object-fit: cover;
        }
        .quote {
            max-width: 720px;
            margin: 0 auto;
            padding: 26px 0;
            border-top: 1px solid var(--gold-soft);
            border-bottom: 1px solid var(--gold-soft);
        }
        .arabic {
            direction: rtl;
            font-family: var(--arabic);
            font-size: clamp(1.5rem, 4.6vw, 2rem);
            line-height: 2;
            color: var(--gold-deep);
            margin-bottom: 14px;
        }
        .translation {
            max-width: 620px;
            margin: 0 auto;
            font-family: 'Lora', Georgia, serif;
            font-size: 1.02rem;
            font-style: italic;
            line-height: 1.65;
            color: var(--muted);
        }
        .quote-custom {
            font-family: 'Lora', Georgia, serif;
            font-size: .95rem;
            font-style: normal;
            line-height: 1.85;
            white-space: pre-line;
        }
        .quote-ref {
            margin-top: 12px;
            font-size: .66rem;
            font-weight: 600;
            letter-spacing: .16em;
            color: var(--gold-deep);
        }
        .greeting {
            margin: 34px auto 8px;
            font-family: var(--serif);
            font-size: 1.35rem;
            color: var(--ink);
        }
        .opening-copy {
            max-width: 640px;
            margin: 12px auto 0;
            color: var(--muted);
            font-family: 'Lora', Georgia, serif;
            font-size: .9rem;
            line-height: 1.8;
        }

        /* ── Couple ────────────────────────────────────── */
        .couple-grid {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 28px;
            max-width: 840px;
            margin: 0 auto;
            text-align: center;
        }
        .couple-card { padding: 8px 10px; }
        .role {
            font-size: .62rem;
            font-weight: 600;
            letter-spacing: .28em;
            text-transform: uppercase;
            color: var(--gold-deep);
        }
        .couple-name {
            margin: 8px 0 10px;
            font-family: var(--serif);
            font-size: clamp(1.85rem, 4.5vw, 2.6rem);
            font-weight: 500;
            line-height: 1.08;
            color: var(--ink);
            overflow-wrap: anywhere;
        }
        .couple-parents { color: var(--muted); font-size: .84rem; line-height: 1.8; }
        .couple-parents strong { color: var(--ink); font-weight: 500; }
        .ig-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 12px;
            color: var(--gold-deep);
            font-size: .68rem;
            font-weight: 600;
            letter-spacing: .08em;
        }
        .ig-link:hover { color: var(--ink); }
        .amp {
            font-family: var(--script);
            font-size: 2.5rem;
            color: var(--gold);
            line-height: 1;
        }

        /* ── Events ────────────────────────────────────── */
        .events { background: var(--cream); }
        .event-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px;
            max-width: 880px;
            margin: 0 auto;
        }
        .event-card {
            position: relative;
            padding: 36px 26px 32px;
            text-align: center;
            background: var(--ivory);
            border: 1px solid rgba(167, 148, 94, .34);
            box-shadow: 0 18px 40px rgba(37, 37, 37, .06);
        }
        .event-card::before {
            content: '';
            position: absolute;
            top: -1px;
            left: 50%;
            width: 64px;
            height: 2px;
            transform: translateX(-50%);
            background: var(--gold);
        }
        .event-icon {
            display: grid;
            place-items: center;
            width: 48px;
            height: 48px;
            margin: 0 auto 16px;
            border: 1px solid var(--gold-soft);
            border-radius: 50%;
            color: var(--gold-deep);
            font-size: 1rem;
        }
        .event-label {
            font-size: .64rem;
            font-weight: 600;
            letter-spacing: .24em;
            text-transform: uppercase;
            color: var(--gold-deep);
        }
        .event-date {
            margin: 8px 0 4px;
            font-family: var(--serif);
            font-size: 1.55rem;
            font-weight: 500;
            line-height: 1.2;
        }
        .event-time { color: var(--gold-deep); font-size: .8rem; letter-spacing: .08em; }
        .event-place { margin-top: 16px; color: var(--muted); font-size: .84rem; line-height: 1.75; }
        .event-place strong { display: block; color: var(--ink); font-weight: 600; }
        .event-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-top: 18px;
            padding-bottom: 3px;
            border-bottom: 1px solid var(--gold-soft);
            color: var(--gold-deep);
            font-size: .64rem;
            font-weight: 600;
            letter-spacing: .14em;
            text-transform: uppercase;
        }
        .event-link:hover { color: var(--ink); }
        .map-frame {
            max-width: 840px;
            aspect-ratio: 16 / 9;
            margin: 34px auto 0;
            overflow: hidden;
            border: 1px solid rgba(167, 148, 94, .34);
            box-shadow: 0 18px 40px rgba(37, 37, 37, .07);
        }
        .map-frame iframe { display: block; width: 100%; height: 100%; border: 0; }
        .calendar-row { margin-top: 28px; text-align: center; }
        .calendar-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            border: 1px solid var(--gold-soft);
            color: var(--gold-deep);
            font-size: .66rem;
            font-weight: 600;
            letter-spacing: .14em;
            text-transform: uppercase;
            transition: background .2s ease, color .2s ease;
        }
        .calendar-link:hover { background: var(--gold); color: var(--ivory); }

        /* ── Countdown ─────────────────────────────────── */
        .countdown-section { background: var(--ink); color: var(--ivory); }
        .countdown-section .kicker { color: var(--gold); }
        .countdown-section .h2 { color: var(--ivory); }
        .countdown-section .lead { color: rgba(255, 252, 243, .58); }
        .countdown {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
            max-width: 620px;
            margin: 0 auto;
        }
        .count-cell {
            padding: 20px 6px 17px;
            text-align: center;
            border: 1px solid rgba(167, 148, 94, .32);
            background: rgba(255, 252, 243, .035);
        }
        .count-num {
            display: block;
            font-family: var(--serif);
            font-size: clamp(2rem, 5vw, 2.8rem);
            font-weight: 500;
            line-height: 1;
            color: var(--gold);
        }
        .count-label {
            display: block;
            margin-top: 8px;
            font-size: .5rem;
            letter-spacing: .22em;
            text-transform: uppercase;
            color: rgba(255, 252, 243, .58);
        }
        .countdown-note {
            margin-top: 24px;
            font-family: var(--serif);
            font-size: 1.4rem;
            color: var(--gold);
        }

        /* ── Gift ──────────────────────────────────────── */
        .gift-grid { display: flex; flex-wrap: wrap; justify-content: center; gap: 22px; max-width: 900px; margin: 0 auto; }
        .gift-card {
            flex: 0 1 360px;
            padding: 30px 24px;
            text-align: center;
            background-color: var(--cream);
            background-image:
                linear-gradient(rgba(255, 252, 243, .78), rgba(255, 252, 243, .88)),
                url('{{ asset('assets/img/themes/ivory-elegance/gift-card-1.jpg') }}');
            background-size: cover;
            background-position: center;
            border: 1px solid rgba(167, 148, 94, .3);
        }
        .gift-card:nth-child(2) {
            background-image:
                linear-gradient(rgba(255, 252, 243, .78), rgba(255, 252, 243, .88)),
                url('{{ asset('assets/img/themes/ivory-elegance/gift-card-2.jpg') }}');
        }
        .gift-card .kicker { margin-bottom: 10px; }
        .gift-number {
            margin: 6px 0 4px;
            font-family: var(--serif);
            font-size: 1.8rem;
            font-weight: 500;
            letter-spacing: .04em;
            overflow-wrap: anywhere;
        }
        .gift-owner { color: var(--muted); font-size: .82rem; }
        .copy-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-top: 16px;
            padding: 9px 16px;
            border: 1px solid var(--gold-soft);
            background: transparent;
            color: var(--gold-deep);
            font-size: .62rem;
            font-weight: 600;
            letter-spacing: .12em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background .2s ease, color .2s ease;
        }
        .copy-btn:hover { background: var(--gold); color: var(--ivory); }
        .gift-note { max-width: 620px; margin: 0 auto 32px; text-align: center; color: var(--muted); font-family: 'Lora', Georgia, serif; font-size: .86rem; }

        /* ── RSVP ──────────────────────────────────────── */
        .rsvp-section { background-color: var(--cream); }
        .rsvp-card {
            max-width: 760px;
            margin: 0 auto;
            padding: 36px;
            background: var(--ivory);
            border: 1px solid rgba(167, 148, 94, .3);
            box-shadow: var(--shadow);
        }
        .form-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .field { display: flex; flex-direction: column; gap: 6px; margin-bottom: 16px; }
        .field label { font-size: .66rem; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; color: var(--gold-deep); }
        .field input, .field select, .field textarea {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid rgba(167, 148, 94, .32);
            border-radius: 0;
            background: #fffdf8;
            color: var(--ink);
            font-size: .9rem;
            outline: none;
            transition: border-color .2s ease;
        }
        .field input:focus, .field select:focus, .field textarea:focus { border-color: var(--gold); }
        .field textarea { resize: vertical; min-height: 104px; }
        .submit-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 13px 20px;
            border: 1px solid var(--gold);
            background: var(--gold);
            color: #211a12;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .16em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background .2s ease;
        }
        .submit-btn:hover { background: var(--gold-deep); color: var(--ivory); }
        .alert {
            margin-bottom: 18px;
            padding: 12px 15px;
            border: 1px solid rgba(167, 148, 94, .45);
            background: rgba(167, 148, 94, .1);
            color: var(--gold-deep);
            font-size: .84rem;
        }
        .alert ul { margin: 0; padding-left: 18px; }
        .wishes { display: grid; gap: 12px; max-height: 440px; margin-top: 28px; overflow-y: auto; padding-right: 4px; }
        .wish {
            padding: 16px 18px;
            background: var(--cream);
            border-left: 2px solid var(--gold);
        }
        .wish-author { font-family: var(--serif); font-size: 1.18rem; color: var(--ink); }
        .wish-text { margin-top: 4px; color: var(--muted); font-size: .85rem; overflow-wrap: anywhere; }

        /* ── Closing ───────────────────────────────────── */
        .closing { padding: 84px 0; text-align: center; background: var(--ink); color: var(--ivory); }
        .closing .kicker { color: var(--gold); }
        .closing-names { font-family: var(--serif); font-size: clamp(2rem, 6vw, 3.2rem); font-weight: 500; color: var(--ivory); }
        .closing-note { max-width: 620px; margin: 18px auto 0; color: rgba(255, 252, 243, .62); font-size: .9rem; }
        .closing-salam { margin-top: 26px; color: rgba(255, 252, 243, .82); font-family: var(--serif); font-size: 1.2rem; }
        .credit { margin-top: 32px; font-size: .58rem; letter-spacing: .22em; text-transform: uppercase; color: rgba(255, 252, 243, .32); }

        /* ── Music ─────────────────────────────────────── */
        .music-btn {
            position: fixed;
            right: 18px;
            bottom: 24px;
            z-index: 950;
            display: grid;
            place-items: center;
            width: 46px;
            height: 46px;
            border: 1px solid rgba(167, 148, 94, .55);
            border-radius: 50%;
            background: rgba(37, 37, 37, .9);
            color: var(--gold);
            font-size: .95rem;
            cursor: pointer;
            backdrop-filter: blur(8px);
            box-shadow: 0 12px 26px rgba(0, 0, 0, .2);
        }
        .music-btn.playing i { animation: spin 4s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* ── Motion ─────────────────────────────────────── */
        .cover-bg {
            animation: coverZoom 18s ease-out both;
        }
        @keyframes coverZoom {
            from { transform: scale(1.12); }
            to { transform: scale(1.04); }
        }

        .cover-frame > * {
            opacity: 0;
            transform: translateY(14px);
            animation: coverItem .85s cubic-bezier(.2, .7, .2, 1) forwards;
        }
        .cover-frame > :nth-child(1) { animation-delay: .10s; }
        .cover-frame > :nth-child(2) { animation-delay: .20s; }
        .cover-frame > :nth-child(3) { animation-delay: .32s; }
        .cover-frame > :nth-child(4) { animation-delay: .44s; }
        .cover-frame > :nth-child(5) { animation-delay: .56s; }
        .cover-frame > :nth-child(6) { animation-delay: .68s; }
        .cover-frame > :nth-child(7) { animation-delay: .80s; }
        @keyframes coverItem {
            to { opacity: 1; transform: none; }
        }

        .scroll-cue {
            position: absolute;
            bottom: 22px;
            left: 50%;
            z-index: 2;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 7px;
            color: rgba(255, 252, 243, .5);
            font-size: .48rem;
            letter-spacing: .28em;
            text-transform: uppercase;
        }
        .scroll-cue span {
            width: 1px;
            height: 30px;
            background: var(--gold);
            transform-origin: top;
            animation: cue 2.2s ease-in-out infinite;
        }
        .opening .scroll-cue { color: var(--gold-deep); }
        .opening .scroll-cue span { background: var(--gold); }
        @keyframes cue {
            0%, 100% { transform: scaleY(.35); opacity: .25; }
            50% { transform: scaleY(1); opacity: .9; }
        }

        [data-reveal] {
            opacity: 0;
            transform: translate3d(0, 28px, 0);
            transition: opacity .85s ease, transform .85s cubic-bezier(.2, .7, .2, 1);
            transition-delay: var(--delay, 0ms);
            will-change: opacity, transform;
        }
        [data-reveal="left"] { transform: translate3d(-28px, 0, 0); }
        [data-reveal="right"] { transform: translate3d(28px, 0, 0); }
        [data-reveal="zoom"] { transform: scale(.95); }
        [data-reveal="revealin"] { transform: perspective(900px) translate3d(0, 42px, -60px) scale(.94); }
        [data-reveal].is-revealed {
            opacity: 1;
            transform: none;
            will-change: auto;
        }

        .section-head .kicker::after {
            content: '';
            display: block;
            width: 44px;
            height: 1px;
            margin: 10px auto 0;
            background: var(--gold);
            transform: scaleX(0);
            transform-origin: center;
            transition: transform .8s ease .2s;
        }
        .section-head.is-revealed .kicker::after { transform: scaleX(1); }

        .portrait img {
            transition: transform 1.2s cubic-bezier(.2, .7, .2, 1);
        }
        .portrait:hover img { transform: scale(1.04); }

        .corner-floral {
            position: absolute;
            z-index: 1;
            width: min(180px, 26vw);
            color: var(--gold);
            opacity: .55;
            pointer-events: none;
        }
        .corner-floral svg {
            display: block;
            width: 100%;
            height: auto;
            transform-origin: 18% 82%;
            animation: floralSway 9s ease-in-out infinite;
        }
        .corner-floral--tl { top: 12px; left: 12px; }
        .corner-floral--br { right: 12px; bottom: 12px; transform: rotate(180deg); }
        .corner-floral--br svg { animation-delay: 2.4s; }
        @keyframes floralSway {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-6px) rotate(1.4deg); }
        }

        .spin-ornament {
            position: absolute;
            top: 46px;
            left: 50%;
            z-index: 0;
            width: min(430px, 92vw);
            transform: translateX(-50%);
            color: var(--gold);
            opacity: .24;
            pointer-events: none;
        }
        .spin-ornament svg {
            display: block;
            width: 100%;
            height: auto;
            animation: spinSlow 90s linear infinite;
        }
        @keyframes spinSlow { to { transform: rotate(360deg); } }
        .opening { overflow: hidden; }
        .opening .container { position: relative; z-index: 1; }

        [data-words] .word {
            display: inline-block;
            opacity: 0;
            transform: translateY(8px);
            transition: opacity .5s ease, transform .5s ease;
            transition-delay: calc(var(--word-index, 0) * 42ms);
        }
        [data-words].is-revealed .word {
            opacity: 1;
            transform: none;
        }

        .event-card {
            transition: transform .35s ease, box-shadow .35s ease;
        }
        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 28px 55px rgba(37, 37, 37, .11);
        }
        .event-card.is-revealed .event-icon {
            animation: iconIn .8s cubic-bezier(.2, .7, .2, 1) both;
        }
        @keyframes iconIn {
            from { opacity: 0; transform: scale(.7) rotate(-8deg); }
            to { opacity: 1; transform: none; }
        }

        .count-num.tick { animation: numPulse .35s ease; }
        @keyframes numPulse {
            50% { transform: translateY(-3px) scale(1.05); color: var(--ivory); }
        }

        .top-nav { transition: box-shadow .3s ease; }
        .top-nav.scrolled { box-shadow: 0 8px 24px rgba(37, 37, 37, .08); }

        @media (prefers-reduced-motion: reduce) {
            .cover-bg,
            .cover-frame > *,
            .scroll-cue span,
            .corner-floral svg,
            .spin-ornament svg,
            .event-card.is-revealed .event-icon,
            .count-num.tick {
                animation: none !important;
            }
            .cover-frame > * {
                opacity: 1;
                transform: none;
            }
            [data-reveal],
            [data-words] .word {
                opacity: 1;
                transform: none;
                transition: none;
            }
            .portrait img,
            .event-card,
            .top-nav,
            .cover,
            .cover-bg,
            .cover-overlay,
            .cover-frame {
                transition: none;
            }
        }

        /* ── Responsive ────────────────────────────────── */
        @media (max-width: 900px) {
            .top-nav { display: none; }
            .event-grid { grid-template-columns: 1fr; }
            .map-frame { aspect-ratio: 4 / 3; }
        }
        @media (max-width: 768px) {
            .section { padding: 68px 0; }
            .container { width: min(100% - 32px, 1040px); }
            .cover { padding: 16px; }
            .cover-frame { padding: 30px 20px; }
            .cover-frame::before, .cover-frame::after { width: 36px; height: 36px; }
            .couple-grid { grid-template-columns: 1fr; gap: 18px; }
            .amp { font-size: 1.9rem; }
            .form-row { grid-template-columns: 1fr; gap: 0; }
            .rsvp-card { padding: 24px 18px; }
            .wishes { max-height: 500px; }
            .closing { padding: 64px 0; }
        }
        @media (max-width: 480px) {
            .cover-names { font-size: 2.2rem; }
            .cover-date { font-size: .6rem; }
            .portrait { width: 240px; }
            .countdown { gap: 6px; }
            .count-cell { padding: 16px 4px 14px; }
            .count-num { font-size: 1.8rem; }
            .count-label { font-size: .44rem; letter-spacing: .14em; }
            .gift-card { padding: 24px 18px; }
            .gift-number { font-size: 1.55rem; }
        }
    </style>
</head>
<body class="locked">

    <nav class="top-nav" aria-label="Navigasi undangan">
        <div class="container top-nav-inner">
            <a href="#home" class="top-nav-brand">{{ $brideInitial }} & {{ $groomInitial }}</a>
            <div class="top-nav-links">
                <a href="#home">Home</a>
                <a href="#couple">Mempelai</a>
                <a href="#events">Acara</a>
                @if($invitation->bank_name || $invitation->bank_account_number || $invitation->bank_name_2 || $invitation->bank_account_number_2)
                    <a href="#gift">Amplop</a>
                @endif
                <a href="#rsvp">RSVP</a>
            </div>
        </div>
    </nav>

    <section class="cover" id="cover">
        <div class="cover-bg" style="background-image:url('{{ $invitation->cover_photo_url }}')" aria-hidden="true"></div>
        <div class="cover-overlay" aria-hidden="true"></div>
        <div class="cover-texture" aria-hidden="true"></div>

        <div class="corner-floral corner-floral--tl" aria-hidden="true">
            <svg viewBox="0 0 220 220" fill="none" stroke="currentColor" stroke-width="1.1" stroke-linecap="round">
                <path d="M12 208C58 168 88 124 96 68C100 40 116 20 146 10"/>
                <path d="M46 174C64 164 84 164 102 172"/>
                <path d="M64 148C82 140 100 140 116 148"/>
                <path d="M79 120C95 112 111 112 126 119"/>
                <path d="M89 92C102 84 116 84 129 90"/>
                <path d="M42 184C34 166 38 148 54 134"/>
                <path d="M60 156C52 139 56 122 72 110"/>
                <path d="M78 128C70 112 74 97 88 86"/>
                <circle cx="148" cy="9" r="2.2" fill="currentColor" stroke="none"/>
                <circle cx="104" cy="171" r="1.6" fill="currentColor" stroke="none"/>
                <circle cx="128" cy="90" r="1.6" fill="currentColor" stroke="none"/>
            </svg>
        </div>
        <div class="corner-floral corner-floral--br" aria-hidden="true">
            <svg viewBox="0 0 220 220" fill="none" stroke="currentColor" stroke-width="1.1" stroke-linecap="round">
                <path d="M12 208C58 168 88 124 96 68C100 40 116 20 146 10"/>
                <path d="M46 174C64 164 84 164 102 172"/>
                <path d="M64 148C82 140 100 140 116 148"/>
                <path d="M79 120C95 112 111 112 126 119"/>
                <path d="M89 92C102 84 116 84 129 90"/>
                <path d="M42 184C34 166 38 148 54 134"/>
                <path d="M60 156C52 139 56 122 72 110"/>
                <path d="M78 128C70 112 74 97 88 86"/>
                <circle cx="148" cy="9" r="2.2" fill="currentColor" stroke="none"/>
                <circle cx="104" cy="171" r="1.6" fill="currentColor" stroke="none"/>
                <circle cx="128" cy="90" r="1.6" fill="currentColor" stroke="none"/>
            </svg>
        </div>

        <div class="cover-frame">
            <p class="bismillah">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</p>
            <p class="cover-kicker">The Wedding Of</p>
            <h1 class="cover-names">{{ $invitation->bride_name }}<span>&</span>{{ $invitation->groom_name }}</h1>
            <p class="cover-date">{{ $invitation->wedding_date_formatted ?? 'Tanggal Bahagia' }}</p>

            <div class="guest-box">
                Kepada Yth.
                <strong>{{ $guestName }}</strong>
            </div>

            <button type="button" class="open-btn" onclick="openInvitation()">
                Buka Undangan <i class="fas fa-arrow-down"></i>
            </button>
            <p class="cover-hint">Wedding Invitation</p>
        </div>
    </section>

    <main>
        <section class="section opening" id="home">
            <div class="spin-ornament" aria-hidden="true">
                <svg viewBox="0 0 240 240" fill="none" stroke="currentColor" stroke-width="1">
                    <circle cx="120" cy="120" r="112" stroke-dasharray="2 9" opacity=".6"/>
                    <circle cx="120" cy="120" r="96"/>
                    <g opacity=".75">
                        <path d="M120 20C130 48 130 72 120 92C110 72 110 48 120 20Z"/>
                        <path d="M120 20C130 48 130 72 120 92C110 72 110 48 120 20Z" transform="rotate(45 120 120)"/>
                        <path d="M120 20C130 48 130 72 120 92C110 72 110 48 120 20Z" transform="rotate(90 120 120)"/>
                        <path d="M120 20C130 48 130 72 120 92C110 72 110 48 120 20Z" transform="rotate(135 120 120)"/>
                        <path d="M120 20C130 48 130 72 120 92C110 72 110 48 120 20Z" transform="rotate(180 120 120)"/>
                        <path d="M120 20C130 48 130 72 120 92C110 72 110 48 120 20Z" transform="rotate(225 120 120)"/>
                        <path d="M120 20C130 48 130 72 120 92C110 72 110 48 120 20Z" transform="rotate(270 120 120)"/>
                        <path d="M120 20C130 48 130 72 120 92C110 72 110 48 120 20Z" transform="rotate(315 120 120)"/>
                    </g>
                    <circle cx="120" cy="120" r="20"/>
                    <circle cx="120" cy="120" r="4" fill="currentColor" stroke="none"/>
                </svg>
            </div>

            <div class="container narrow center">
                <div class="portrait" data-reveal="revealin">
                    <img src="{{ $invitation->cover_photo_url }}" alt="Foto {{ $invitation->couple_title }}">
                </div>

                <p class="kicker">Bismillahirrahmanirrahim</p>

                <div class="quote" data-reveal>
                    @if($invitation->opening_quote)
                        <p class="translation quote-custom">{!! nl2br(e($invitation->opening_quote)) !!}</p>
                    @else
                        <p class="arabic">وَمِنْ آيَاتِهِ أَنْ خَلَقَ لَكُم مِّنْ أَنفُسِكُمْ أَزْوَاجًا لِّتَسْكُنُوا إِلَيْهَا وَجَعَلَ بَيْنَكُم مَّوَدَّةً وَرَحْمَةً</p>
                        <p class="translation">“Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang.”</p>
                        <p class="quote-ref">QS. Ar-Rum: 21</p>
                    @endif
                </div>

                <p class="greeting" data-reveal data-words style="--delay:80ms">Assalamu’alaikum Warahmatullahi Wabarakatuh</p>
                <p class="opening-copy" data-reveal data-words style="--delay:140ms">Maha Suci Allah yang telah menciptakan makhluk-Nya berpasang-pasangan. Ya Allah, semoga ridho-Mu tercurah mengiringi pernikahan kami:</p>
            </div>

            <div class="scroll-cue" aria-hidden="true">Scroll<span></span></div>
        </section>

        <section class="section section-soft" id="couple">
            <div class="container">
                <div class="section-head" data-reveal>
                    <p class="kicker">The Bride &amp; The Groom</p>
                    <h2 class="h2">Mempelai</h2>
                </div>

                <div class="couple-grid">
                    <article class="couple-card" data-reveal="left">
                        <p class="role">The Bride</p>
                        <h3 class="couple-name">{{ $invitation->bride_name }}</h3>
                        <p class="couple-parents">
                            Putri dari<br>
                            <strong>Bapak {{ $invitation->bride_father ?? '-' }}</strong> &amp; <strong>Ibu {{ $invitation->bride_mother ?? '-' }}</strong>
                        </p>
                        @if($brideInstagram)
                            <a class="ig-link" href="https://instagram.com/{{ $brideInstagram }}" target="_blank" rel="noopener">
                                <i class="fab fa-instagram"></i> &#64;{{ $brideInstagram }}
                            </a>
                        @endif
                    </article>

                    <div class="amp">&amp;</div>

                    <article class="couple-card" data-reveal="right" style="--delay:120ms">
                        <p class="role">The Groom</p>
                        <h3 class="couple-name">{{ $invitation->groom_name }}</h3>
                        <p class="couple-parents">
                            Putra dari<br>
                            <strong>Bapak {{ $invitation->groom_father ?? '-' }}</strong> &amp; <strong>Ibu {{ $invitation->groom_mother ?? '-' }}</strong>
                        </p>
                        @if($groomInstagram)
                            <a class="ig-link" href="https://instagram.com/{{ $groomInstagram }}" target="_blank" rel="noopener">
                                <i class="fab fa-instagram"></i> &#64;{{ $groomInstagram }}
                            </a>
                        @endif
                    </article>
                </div>
            </div>
        </section>

        <section class="section events" id="events">
            <div class="container">
                <div class="section-head" data-reveal>
                    <p class="kicker">Save The Date</p>
                    <h2 class="h2">Wedding Event</h2>
                    <p class="lead">Dengan memohon rahmat dan ridho Allah SWT, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan kami.</p>
                </div>

                <div class="event-grid">
                    <article class="event-card" data-reveal>
                        <div class="event-icon"><i class="fas fa-ring"></i></div>
                        <p class="event-label">Akad Nikah</p>
                        <h3 class="event-date">{{ $invitation->akad_date?->translatedFormat('l, d F Y') ?? $invitation->wedding_date_formatted ?? '-' }}</h3>
                        <p class="event-time">{{ $akadTime }} WIB — selesai</p>
                        <p class="event-place">
                            <strong>{{ $invitation->venue_name ?? 'Tempat Akad' }}</strong>
                            {{ $invitation->venue_address ?? '-' }}
                        </p>
                        @if($akadMapUrl)
                            <a href="{{ $akadMapUrl }}" target="_blank" rel="noopener" class="event-link">
                                <i class="fas fa-location-dot"></i> Buka Lokasi
                            </a>
                        @endif
                    </article>

                    <article class="event-card" data-reveal style="--delay:120ms">
                        <div class="event-icon"><i class="fas fa-glass-cheers"></i></div>
                        <p class="event-label">Walimatul ‘Urs</p>
                        <h3 class="event-date">{{ $invitation->wedding_date_formatted ?? '-' }}</h3>
                        <p class="event-time">{{ $weddingTime }} WIB — selesai</p>
                        <p class="event-place">
                            <strong>{{ $invitation->reception_venue ?? $invitation->venue_name ?? 'Tempat Resepsi' }}</strong>
                            {{ $invitation->reception_address ?? $invitation->venue_address ?? '-' }}
                        </p>
                        @if($receptionMapUrl)
                            <a href="{{ $receptionMapUrl }}" target="_blank" rel="noopener" class="event-link">
                                <i class="fas fa-location-dot"></i> Buka Lokasi
                            </a>
                        @endif
                    </article>
                </div>

                @if($mapEmbedUrl)
                    <div class="map-frame" data-reveal="zoom">
                        <iframe src="{{ $mapEmbedUrl }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen title="Peta lokasi acara"></iframe>
                    </div>
                @endif

                @if($calendarUrl)
                    <div class="calendar-row" data-reveal>
                        <a href="{{ $calendarUrl }}" target="_blank" rel="noopener" class="calendar-link">
                            <i class="fas fa-calendar-plus"></i> Save The Date
                        </a>
                    </div>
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

        @if($invitation->bank_name || $invitation->bank_account_number || $invitation->bank_name_2 || $invitation->bank_account_number_2)
            <section class="section" id="gift">
                <div class="container">
                    <div class="section-head" data-reveal>
                        <p class="kicker">Wedding Gift</p>
                        <h2 class="h2">Tanda Kasih</h2>
                    </div>
                    <p class="gift-note" data-reveal>Tanpa mengurangi rasa hormat, bagi Bapak/Ibu/Saudara/i yang ingin memberikan tanda kasih untuk kami, dapat melalui:</p>

                    <div class="gift-grid">
                        @if($invitation->bank_name || $invitation->bank_account_number)
                            <article class="gift-card" data-reveal="revealin">
                                <p class="kicker">{{ $invitation->bank_name ?? 'Rekening 1' }}</p>
                                <p class="gift-number">{{ $invitation->bank_account_number ?? '-' }}</p>
                                <p class="gift-owner">{{ $invitation->bank_account_name ?? $invitation->couple_title }}</p>
                                @if($invitation->bank_account_number)
                                    <button type="button" class="copy-btn" data-copy="{{ $invitation->bank_account_number }}">
                                        <i class="fas fa-copy"></i> Salin Nomor
                                    </button>
                                @endif
                            </article>
                        @endif

                        @if($invitation->bank_name_2 || $invitation->bank_account_number_2)
                            <article class="gift-card" data-reveal="revealin" style="--delay:120ms">
                                <p class="kicker">{{ $invitation->bank_name_2 ?? 'Rekening 2' }}</p>
                                <p class="gift-number">{{ $invitation->bank_account_number_2 ?? '-' }}</p>
                                <p class="gift-owner">{{ $invitation->bank_account_name_2 ?? $invitation->couple_title }}</p>
                                @if($invitation->bank_account_number_2)
                                    <button type="button" class="copy-btn" data-copy="{{ $invitation->bank_account_number_2 }}">
                                        <i class="fas fa-copy"></i> Salin Nomor
                                    </button>
                                @endif
                            </article>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        <section class="section rsvp-section" id="rsvp">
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
                        <div class="alert">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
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
                                <article class="wish">
                                    <p class="wish-author">{{ $wish->guest_name }}</p>
                                    <p class="wish-text">{{ $wish->message }}</p>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <footer class="closing" id="thanks">
            <div class="container" data-reveal>
                <p class="kicker">Thank You</p>
                <h2 class="closing-names">{{ $invitation->couple_title }}</h2>
                <p class="closing-note">Suatu kebahagiaan dan kehormatan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu kepada kami.</p>
                <p class="closing-salam">Wassalamu’alaikum Warahmatullahi Wabarakatuh</p>
                <p class="credit">Weddintation · Undangan Pernikahan Digital</p>
            </div>
        </footer>
    </main>

    @if($musicUrl)
        <audio id="bgMusic" loop preload="none">
            <source src="{{ $musicUrl }}" type="{{ $musicType }}">
        </audio>
        <button type="button" class="music-btn" id="musicToggle" onclick="toggleAudio()" aria-label="Putar atau hentikan musik">
            <i class="fas fa-music" id="musicIcon"></i>
        </button>
    @endif

    <noscript>
        <style>
            .cover { display: none !important; }
            body.locked { overflow: auto !important; }
            [data-reveal] { opacity: 1 !important; transform: none !important; }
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
                }).catch(function () {
                    // Browser may block audio until the next user gesture.
                });
            }

            window.setTimeout(function () {
                cover.style.display = 'none';
            }, 1400);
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

                const pad = function (value) {
                    return String(value).padStart(2, '0');
                };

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
                    window.setTimeout(function () {
                        button.innerHTML = original;
                    }, 1800);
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

                if (index < words.length - 1) {
                    element.appendChild(document.createTextNode(' '));
                }
            });
        });

        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const portraitImage = document.querySelector('.portrait img');

        if (portraitImage && !reduceMotion) {
            let ticking = false;

            const updatePortraitParallax = function () {
                const portrait = portraitImage.closest('.portrait');
                if (!portrait) return;

                const rect = portrait.getBoundingClientRect();
                const viewport = window.innerHeight;

                if (rect.bottom < -60 || rect.top > viewport + 60) return;

                const progress = (rect.top + rect.height / 2 - viewport / 2) / viewport;
                const offset = Math.max(-10, Math.min(10, progress * 18));

                portraitImage.style.transform = 'translate3d(0, ' + offset + 'px, 0) scale(1.04)';
            };

            const requestPortraitUpdate = function () {
                if (ticking) return;
                ticking = true;
                window.requestAnimationFrame(function () {
                    updatePortraitParallax();
                    ticking = false;
                });
            };

            window.addEventListener('scroll', requestPortraitUpdate, { passive: true });
            window.addEventListener('resize', updatePortraitParallax);
            updatePortraitParallax();
        }

        const revealItems = document.querySelectorAll('[data-reveal]');
        let revealStarted = false;

        function initReveal() {
            if (revealStarted) return;
            revealStarted = true;

            if ('IntersectionObserver' in window && revealItems.length) {
                const revealObserver = new IntersectionObserver(function (entries, observer) {
                    entries.forEach(function (entry) {
                        if (!entry.isIntersecting) return;
                        entry.target.classList.add('is-revealed');
                        observer.unobserve(entry.target);
                    });
                }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });

                revealItems.forEach(function (item) {
                    revealObserver.observe(item);
                });
            } else {
                revealItems.forEach(function (item) {
                    item.classList.add('is-revealed');
                });
            }
        }

        const topNav = document.querySelector('.top-nav');
        if (topNav) {
            window.addEventListener('scroll', function () {
                topNav.classList.toggle('scrolled', window.scrollY > 24);
            }, { passive: true });
        }
    </script>

    @include('invitation-templates.partials.quick-nav')
</body>
</html>
