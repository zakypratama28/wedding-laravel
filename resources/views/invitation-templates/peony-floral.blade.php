<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Undangan pernikahan {{ $invitation->couple_title }}">
    <title>{{ $invitation->couple_title }} — Peony Floral</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @php
        $guestName = isset($guestName) ? $guestName : request('to', request('guest', 'Tamu Undangan'));
        $gallery = array_slice($invitation->gallery_photo_urls, 0, 6);
    @endphp

@php
    $musicUrl = $invitation->background_music_url;
    $musicType = $invitation->background_music_type;
@endphp

    <style>
        :root {
            --cream: #fffbf7;
            --blush: #f8e9ec;
            --blush-deep: #f2d7dd;
            --rose: #c97b8b;
            --rose-deep: #9e4f62;
            --rose-soft: #e7a8b7;
            --sage: #9eae9b;
            --sage-deep: #71836e;
            --gold: #c9a46a;
            --ink: #3a2a2e;
            --muted: #7d696e;
            --display: 'Cormorant Garamond', serif;
            --body: 'Jost', sans-serif;
            --shadow: 0 26px 60px rgba(158, 79, 98, .14);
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
        ::selection { background: var(--rose-soft); color: #fff; }

        .container { width: min(1120px, calc(100% - 40px)); margin: 0 auto; }
        .section { padding: clamp(64px, 9vw, 118px) 0; position: relative; overflow: hidden; }
        .section-cream { background: var(--cream); }
        .section-blush { background: linear-gradient(180deg, var(--cream) 0%, var(--blush) 100%); }
        .section-rose { background: var(--rose-deep); color: var(--cream); }

        .kicker {
            font-size: .66rem;
            font-weight: 600;
            letter-spacing: .34em;
            text-transform: uppercase;
            color: var(--rose-deep);
            margin-bottom: 14px;
        }
        .section-rose .kicker { color: var(--rose-soft); }
        .h2 {
            font-family: var(--display);
            font-weight: 600;
            font-size: clamp(2.1rem, 5vw, 3.4rem);
            line-height: 1.08;
            letter-spacing: -.01em;
        }
        .lead { max-width: 620px; color: var(--muted); margin-top: 14px; }
        .section-rose .lead { color: rgba(255, 251, 247, .72); }
        .section-head { max-width: 720px; margin: 0 auto 52px; text-align: center; }
        .section-head .lead { margin-left: auto; margin-right: auto; }

        .reveal { opacity: 0; transform: translateY(26px); transition: opacity .8s ease, transform .8s ease; }
        .reveal.visible { opacity: 1; transform: none; }
        @media (prefers-reduced-motion: reduce) {
            .reveal { opacity: 1; transform: none; transition: none; }
            * { animation-duration: .001ms !important; animation-iteration-count: 1 !important; }
        }

        /* ── Peony decorations ─────────────────────────── */
        .peony { position: absolute; width: var(--size, 190px); height: var(--size, 190px); pointer-events: none; z-index: 1; }
        .peony .petal {
            position: absolute;
            left: 50%; top: 50%;
            width: 34%; height: 49%;
            margin: -49% 0 0 -17%;
            border-radius: 70% 30% 60% 40% / 80% 70% 30% 20%;
            transform-origin: 50% 100%;
            transform: rotate(calc(var(--i) * 45deg));
            background: linear-gradient(160deg, #f9dbe2, #d98c9e 62%, #b76579);
            opacity: .92;
            box-shadow: inset -6px -8px 14px rgba(158, 79, 98, .18);
        }
        .peony .petal.inner {
            width: 22%; height: 34%;
            margin: -34% 0 0 -11%;
            transform: rotate(calc(var(--i) * 60deg));
            background: linear-gradient(160deg, #fcecef, #e7a8b7 70%, #d98c9e);
            opacity: .95;
        }
        .peony .core {
            position: absolute;
            left: 50%; top: 50%;
            width: 12%; height: 12%;
            margin: -6% 0 0 -6%;
            border-radius: 50%;
            background: radial-gradient(circle at 35% 30%, #f4dfb2, var(--gold) 60%, #a97f45);
            box-shadow: 0 0 0 5px rgba(201, 164, 106, .16);
        }
        .peony.soft { opacity: .55; filter: blur(.4px); }
        .peony.small { --size: 120px; opacity: .6; }

        .fall {
            position: absolute;
            top: -30px;
            left: var(--x);
            width: var(--size, 14px);
            height: calc(var(--size, 14px) * 1.4);
            border-radius: 70% 30% 60% 40%;
            background: linear-gradient(160deg, #f9dbe2, #d98c9e);
            opacity: .48;
            animation: fall var(--duration, 14s) linear infinite;
            animation-delay: var(--delay, 0s);
            pointer-events: none;
        }
        @keyframes fall {
            0% { transform: translate3d(0, -12vh, 0) rotate(0deg); opacity: 0; }
            10% { opacity: .5; }
            100% { transform: translate3d(48px, 112vh, 0) rotate(260deg); opacity: 0; }
        }
        @keyframes sway { 0%, 100% { transform: rotate(-3deg) } 50% { transform: rotate(4deg) } }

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
                radial-gradient(circle at 12% 8%, rgba(201, 123, 139, .22), transparent 34%),
                radial-gradient(circle at 88% 90%, rgba(158, 174, 155, .24), transparent 36%),
                linear-gradient(145deg, #fffbf7 0%, #f8e9ec 52%, #f2d7dd 100%);
            transition: transform .95s cubic-bezier(.77, 0, .18, 1), opacity .95s ease;
        }
        .cover.is-open { transform: translateY(-101%); opacity: 0; pointer-events: none; }
        .cover .peony { animation: sway 9s ease-in-out infinite; }
        .cover .p-1 { top: -40px; left: -40px; }
        .cover .p-2 { bottom: -50px; right: -40px; animation-delay: -3s; }
        .cover .p-3 { bottom: 6%; left: -55px; --size: 120px; animation-delay: -1.5s; }
        .cover .p-4 { top: 10%; right: -30px; --size: 100px; animation-delay: -4s; }

        .cover-card {
            position: relative;
            z-index: 3;
            width: min(430px, 100%);
            padding: 46px 30px 36px;
            text-align: center;
            background: rgba(255, 251, 247, .84);
            border: 1px solid rgba(201, 123, 139, .3);
            border-radius: 30px;
            backdrop-filter: blur(14px);
            box-shadow: 0 30px 70px rgba(158, 79, 98, .18), inset 0 1px 0 #fff;
        }
        .cover-card::before {
            content: '';
            position: absolute;
            inset: 12px;
            border: 1px solid rgba(201, 123, 139, .18);
            border-radius: 22px;
            pointer-events: none;
        }
        .cover-kicker { font-size: .62rem; letter-spacing: .46em; text-transform: uppercase; color: var(--rose-deep); margin-bottom: 18px; }
        .cover-flower { color: var(--rose); font-size: 1.1rem; margin-bottom: 14px; }
        .cover-names {
            font-family: var(--display);
            font-size: clamp(2.5rem, 9vw, 3.5rem);
            font-weight: 600;
            line-height: 1.05;
            color: var(--ink);
        }
        .cover-names span { display: block; font-size: .5em; font-style: italic; color: var(--rose-deep); margin: 4px 0; }
        .cover-date { margin-top: 14px; font-size: .68rem; letter-spacing: .26em; text-transform: uppercase; color: var(--rose-deep); }
        .guest-box {
            margin: 24px auto 22px;
            padding: 12px 16px;
            border-top: 1px solid rgba(201, 123, 139, .28);
            border-bottom: 1px solid rgba(201, 123, 139, .28);
            display: inline-block;
            max-width: 100%;
        }
        .guest-box span { display: block; font-size: .56rem; letter-spacing: .28em; text-transform: uppercase; color: var(--muted); }
        .guest-box strong { display: block; font-family: var(--display); font-size: 1.3rem; color: var(--ink); margin-top: 2px; overflow-wrap: anywhere; }

        .btn-main {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 26px;
            border: 0;
            border-radius: 999px;
            background: linear-gradient(180deg, var(--rose), var(--rose-deep));
            color: #fff;
            font-family: var(--body);
            font-size: .68rem;
            font-weight: 600;
            letter-spacing: .16em;
            text-transform: uppercase;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 12px 28px rgba(158, 79, 98, .28);
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .btn-main:hover { transform: translateY(-2px); box-shadow: 0 16px 34px rgba(158, 79, 98, .32); }

        .cover-hint { position: absolute; bottom: 22px; z-index: 3; font-size: .56rem; letter-spacing: .24em; text-transform: uppercase; color: rgba(58, 42, 46, .44); }

        /* ── Navigation ────────────────────────────────── */
        .nav {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 900;
            padding: 18px 0;
            transition: background .35s ease, padding .35s ease, box-shadow .35s ease;
        }
        .nav.scrolled {
            padding: 10px 0;
            background: rgba(255, 251, 247, .94);
            backdrop-filter: blur(14px);
            box-shadow: 0 10px 30px rgba(158, 79, 98, .1);
        }
        .nav-inner { display: flex; align-items: center; justify-content: space-between; }
        .nav-logo { font-family: var(--display); font-size: 1.7rem; color: var(--ink); text-decoration: none; letter-spacing: .04em; }
        .nav-logo span { color: var(--rose-deep); font-style: italic; }
        .nav-links { display: flex; align-items: center; gap: 24px; list-style: none; }
        .nav-links a {
            color: var(--ink);
            text-decoration: none;
            font-size: .62rem;
            font-weight: 500;
            letter-spacing: .18em;
            text-transform: uppercase;
            transition: color .2s ease;
        }
        .nav-links a:hover { color: var(--rose-deep); }
        .nav-toggle {
            display: none;
            width: 44px; height: 44px;
            border-radius: 50%;
            border: 1px solid rgba(158, 79, 98, .28);
            background: transparent;
            color: var(--ink);
            font-size: 1.05rem;
            cursor: pointer;
        }

        /* ── Hero ──────────────────────────────────────── */
        .hero { position: relative; padding: 132px 0 86px; background: var(--cream); overflow: hidden; }
        .hero .peony { z-index: 0; }
        .hero .p-1 { top: 60px; right: -70px; --size: 150px; opacity: .5; }
        .hero .p-2 { bottom: -70px; left: -50px; --size: 130px; opacity: .45; }
        .hero-grid { position: relative; z-index: 2; display: grid; grid-template-columns: 1.05fr .95fr; gap: 44px; align-items: center; }
        .hero-kicker { font-size: .64rem; letter-spacing: .4em; text-transform: uppercase; color: var(--rose-deep); margin-bottom: 20px; }
        .hero-title {
            font-family: var(--display);
            font-weight: 600;
            font-size: clamp(3rem, 8vw, 5.4rem);
            line-height: .98;
            letter-spacing: -.02em;
        }
        .hero-title span { display: block; font-size: .44em; font-style: italic; color: var(--rose-deep); margin: 4px 0; }
        .hero-date { margin-top: 24px; font-size: .72rem; letter-spacing: .22em; text-transform: uppercase; color: var(--rose-deep); font-weight: 500; }
        .hero-place { margin-top: 4px; font-size: .86rem; color: var(--muted); }
        .hero-actions { display: flex; align-items: center; gap: 16px; margin-top: 30px; flex-wrap: wrap; }
        .hero-link { font-size: .64rem; font-weight: 600; letter-spacing: .16em; text-transform: uppercase; color: var(--rose-deep); text-decoration: none; border-bottom: 1px solid rgba(158, 79, 98, .3); padding-bottom: 3px; }
        .hero-arch {
            position: relative;
            aspect-ratio: 4 / 5;
            border-radius: 260px 260px 26px 26px;
            overflow: hidden;
            border: 8px solid #fff;
            box-shadow: 0 30px 70px rgba(158, 79, 98, .18);
        }
        .hero-arch img { width: 100%; height: 100%; object-fit: cover; }
        .hero-arch::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
            box-shadow: inset 0 0 0 1px rgba(201, 123, 139, .2);
        }

        /* ── Couple ────────────────────────────────────── */
        .couple-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 26px; max-width: 900px; margin: 0 auto; }
        .couple-card {
            background: #fff;
            border: 1px solid rgba(201, 123, 139, .18);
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
            border: 1px solid rgba(158, 174, 155, .24);
            border-radius: 17px;
            pointer-events: none;
        }
        .couple-photo {
            width: 172px; height: 172px;
            margin: 0 auto 20px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid var(--blush);
            outline: 1px solid rgba(201, 123, 139, .3);
            box-shadow: 0 18px 36px rgba(158, 79, 98, .16);
        }
        .couple-role { font-size: .56rem; letter-spacing: .28em; text-transform: uppercase; color: var(--sage-deep); margin-bottom: 6px; }
        .couple-name { font-family: var(--display); font-size: 2rem; font-weight: 600; line-height: 1.1; }
        .couple-parents { margin-top: 12px; font-size: .82rem; color: var(--muted); line-height: 1.7; }
        .couple-parents strong { color: var(--ink); }

        .countdown { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; max-width: 700px; margin: 42px auto 0; }
        .count-cell {
            padding: 18px 8px 14px;
            text-align: center;
            border-radius: 16px;
            background: #fff;
            border: 1px solid rgba(201, 123, 139, .18);
            box-shadow: 0 12px 26px rgba(158, 79, 98, .08);
        }
        .count-num { display: block; font-family: var(--display); font-size: clamp(1.9rem, 5vw, 2.8rem); font-weight: 600; line-height: 1; color: var(--rose-deep); }
        .count-label { display: block; margin-top: 6px; font-size: .5rem; letter-spacing: .22em; text-transform: uppercase; color: var(--muted); }

        /* ── Events ────────────────────────────────────── */
        .event-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
        .event-card {
            padding: 32px 26px;
            border-radius: 24px;
            background: #fff;
            border: 1px solid rgba(201, 123, 139, .18);
            box-shadow: var(--shadow);
            text-align: center;
            transition: transform .3s ease, box-shadow .3s ease;
        }
        .event-card:hover { transform: translateY(-6px); box-shadow: 0 30px 70px rgba(158, 79, 98, .18); }
        .event-icon {
            width: 62px; height: 62px;
            margin: 0 auto 18px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: linear-gradient(145deg, var(--blush), var(--blush-deep));
            color: var(--rose-deep);
            font-size: 1.25rem;
            box-shadow: 0 10px 20px rgba(158, 79, 98, .12);
        }
        .event-name { font-family: var(--display); font-size: 1.8rem; font-weight: 600; }
        .event-date { margin-top: 8px; font-size: .7rem; letter-spacing: .14em; text-transform: uppercase; color: var(--rose-deep); font-weight: 500; }
        .event-place { margin-top: 14px; font-size: .9rem; color: var(--muted); }
        .event-place strong { display: block; color: var(--ink); }
        .event-map { display: inline-flex; align-items: center; gap: 8px; margin-top: 16px; font-size: .66rem; font-weight: 600; letter-spacing: .12em; text-transform: uppercase; color: var(--rose-deep); text-decoration: none; border-bottom: 1px solid rgba(158, 79, 98, .28); padding-bottom: 3px; }
        .event-map:hover { color: var(--sage-deep); }

        /* ── Story ─────────────────────────────────────── */
        .story-list { max-width: 900px; margin: 0 auto; display: grid; gap: 34px; }
        .story-item { display: grid; grid-template-columns: 1fr 1fr; gap: 32px; align-items: center; }
        .story-item:nth-child(even) .story-photo { order: 2; }
        .story-photo {
            aspect-ratio: 4 / 3;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 26px 60px rgba(158, 79, 98, .16);
            border: 1px solid rgba(201, 123, 139, .22);
            background: #fff;
        }
        .story-photo img { width: 100%; height: 100%; object-fit: cover; }
        .story-empty {
            aspect-ratio: 4 / 3;
            border-radius: 22px;
            display: grid;
            place-items: center;
            background: var(--blush);
            border: 1px dashed rgba(201, 123, 139, .36);
            color: var(--rose-deep);
            font-size: 2rem;
        }
        .story-card {
            padding: 26px;
            border-radius: 20px;
            background: rgba(255, 251, 247, .8);
            border: 1px solid rgba(201, 123, 139, .18);
            box-shadow: 0 16px 34px rgba(158, 79, 98, .08);
        }
        .story-date { font-size: .6rem; letter-spacing: .22em; text-transform: uppercase; color: var(--rose-deep); }
        .story-title { font-family: var(--display); font-size: 1.8rem; margin: 6px 0 8px; color: var(--ink); }
        .story-desc { color: var(--muted); font-size: .92rem; }
        .story-text { max-width: 720px; margin: 0 auto; text-align: center; color: var(--muted); font-size: 1.02rem; }

        /* ── Gallery ───────────────────────────────────── */
        .gallery-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
        .gallery-item {
            aspect-ratio: 1;
            border-radius: 18px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 18px 36px rgba(158, 79, 98, .12);
            border: 5px solid #fff;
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
            background: rgba(158, 79, 98, .38);
            opacity: 0;
            transition: opacity .3s ease;
        }
        .gallery-item:hover img { transform: scale(1.07); }
        .gallery-item:hover::after { opacity: 1; }

        /* ── Gift ──────────────────────────────────────── */
        .gift-card {
            max-width: 520px;
            margin: 0 auto;
            padding: 34px 28px;
            text-align: center;
            border-radius: 24px;
            background: rgba(255, 251, 247, .92);
            border: 1px solid rgba(201, 123, 139, .24);
            box-shadow: 0 30px 70px rgba(158, 79, 98, .18);
        }
        .gift-icon {
            width: 58px; height: 58px;
            margin: 0 auto 18px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: linear-gradient(145deg, var(--rose-soft), var(--rose-deep));
            color: #fff;
            font-size: 1.25rem;
            box-shadow: 0 12px 24px rgba(158, 79, 98, .22);
        }
        .gift-bank { font-family: var(--display); font-size: 1.6rem; color: var(--rose-deep); }
        .gift-number { font-size: clamp(1.5rem, 5vw, 2rem); font-weight: 500; letter-spacing: .06em; margin: 4px 0; overflow-wrap: anywhere; }
        .gift-owner { font-size: .82rem; color: var(--muted); margin-bottom: 22px; }
        .btn-copy {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 11px 20px;
            border: 0;
            border-radius: 999px;
            background: var(--rose-deep);
            color: #fff;
            font-family: var(--body);
            font-size: .64rem;
            font-weight: 600;
            letter-spacing: .14em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background .2s ease;
        }
        .btn-copy:hover { background: var(--rose); }

        /* ── RSVP & Wishes ─────────────────────────────── */
        .rsvp-card {
            max-width: 660px;
            margin: 0 auto;
            padding: clamp(26px, 5vw, 44px);
            border-radius: 26px;
            background: #fff;
            border: 1px solid rgba(201, 123, 139, .18);
            box-shadow: var(--shadow);
        }
        .form-grid { display: grid; gap: 14px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .field label { display: block; font-size: .6rem; font-weight: 600; letter-spacing: .16em; text-transform: uppercase; color: var(--muted); margin-bottom: 7px; }
        .field input, .field select, .field textarea {
            width: 100%;
            padding: 13px 14px;
            border-radius: 12px;
            border: 1px solid rgba(201, 123, 139, .24);
            background: var(--blush);
            color: var(--ink);
            font-family: var(--body);
            font-size: .92rem;
            transition: border-color .2s ease, box-shadow .2s ease;
        }
        .field textarea { resize: vertical; min-height: 110px; }
        .field input:focus, .field select:focus, .field textarea:focus {
            outline: none;
            border-color: var(--rose-deep);
            box-shadow: 0 0 0 3px rgba(201, 123, 139, .14);
        }
        .form-submit {
            width: 100%;
            margin-top: 6px;
            padding: 15px 20px;
            border: 0;
            border-radius: 999px;
            background: linear-gradient(180deg, var(--rose), var(--rose-deep));
            color: #fff;
            font-family: var(--body);
            font-size: .68rem;
            font-weight: 600;
            letter-spacing: .16em;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow: 0 12px 28px rgba(158, 79, 98, .24);
            transition: transform .18s ease, box-shadow .18s ease;
        }
        .form-submit:hover { transform: translateY(-2px); box-shadow: 0 16px 34px rgba(158, 79, 98, .28); }

        .alert { max-width: 660px; margin: 0 auto 18px; padding: 13px 16px; border-radius: 12px; font-size: .86rem; text-align: center; }
        .alert-error { background: #fef3f2; border: 1px solid #fecdca; color: #b42318; }
        .alert-success { background: #ecfdf3; border: 1px solid #abefc6; color: #067647; }

        .wishes { max-width: 760px; margin: 42px auto 0; display: grid; gap: 12px; }
        .wish {
            padding: 18px 20px;
            border-radius: 16px;
            background: rgba(255, 251, 247, .86);
            border: 1px solid rgba(201, 123, 139, .18);
            box-shadow: 0 10px 24px rgba(158, 79, 98, .06);
        }
        .wish-author { font-weight: 600; font-size: .86rem; color: var(--rose-deep); display: flex; align-items: center; gap: 8px; }
        .wish-author i { color: var(--rose); }
        .wish-text { margin-top: 5px; font-size: .9rem; color: var(--muted); }

        /* ── Footer & Music ────────────────────────────── */
        .footer { background: var(--rose-deep); color: rgba(255, 251, 247, .7); text-align: center; padding: 54px 20px 40px; }
        .footer-names { font-family: var(--display); font-size: clamp(2rem, 6vw, 3rem); color: #fff; }
        .footer-names span { color: var(--blush); font-style: italic; }
        .footer-note { margin-top: 10px; font-size: .7rem; letter-spacing: .14em; text-transform: uppercase; }

        .music-btn {
            position: fixed;
            right: 18px; bottom: 18px;
            z-index: 950;
            width: 48px; height: 48px;
            border-radius: 50%;
            border: 1px solid rgba(255, 251, 247, .6);
            background: rgba(158, 79, 98, .9);
            color: #fff;
            font-size: 1rem;
            cursor: pointer;
            backdrop-filter: blur(8px);
            box-shadow: 0 12px 26px rgba(158, 79, 98, .26);
        }
        .music-btn.playing i { animation: spin 4s linear infinite; }

        @keyframes spin { to { transform: rotate(360deg) } }

        @media (max-width: 900px) {
            .nav-links {
                position: absolute;
                top: calc(100% + 8px);
                right: 20px;
                left: 20px;
                display: none;
                flex-direction: column;
                align-items: flex-start;
                gap: 0;
                padding: 10px 18px;
                border-radius: 16px;
                background: rgba(255, 251, 247, .98);
                border: 1px solid rgba(201, 123, 139, .2);
                box-shadow: 0 18px 40px rgba(158, 79, 98, .12);
            }
            .nav-links.open { display: flex; }
            .nav-links li { width: 100%; }
            .nav-links a { display: block; padding: 11px 0; }
            .nav-toggle { display: grid; place-items: center; }
            .hero-grid, .couple-grid, .event-grid, .story-item { grid-template-columns: 1fr; }
            .story-item:nth-child(even) .story-photo { order: 0; }
            .hero-arch { max-width: 420px; margin: 0 auto; }
            .gallery-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 576px) {
            .section { padding: 62px 0; }
            .container { width: min(100% - 32px, 1120px); }
            .hero { padding-top: 112px; }
            .hero-title { font-size: clamp(2.6rem, 14vw, 3.6rem); }
            .countdown { gap: 7px; }
            .count-cell { padding: 14px 4px 12px; }
            .count-num { font-size: 1.7rem; }
            .count-label { font-size: .44rem; letter-spacing: .12em; }
            .form-row { grid-template-columns: 1fr; }
            .gallery-grid { gap: 9px; }
            .gallery-item { border-width: 3px; border-radius: 13px; }
            .couple-photo { width: 148px; height: 148px; }
            .cover-card { padding: 38px 22px 30px; }
            .cover .p-1 { --size: 130px; }
            .cover .p-2 { --size: 140px; }
        }
    </style>
</head>
<body class="locked">

    <div class="cover" id="cover">
        <div class="peony p-1" aria-hidden="true">
            @for($i = 0; $i < 8; $i++)<span class="petal" style="--i:{{ $i }}"></span>@endfor
            @for($i = 0; $i < 6; $i++)<span class="petal inner" style="--i:{{ $i }}"></span>@endfor
            <span class="core"></span>
        </div>
        <div class="peony p-2" aria-hidden="true">
            @for($i = 0; $i < 8; $i++)<span class="petal" style="--i:{{ $i }}"></span>@endfor
            @for($i = 0; $i < 6; $i++)<span class="petal inner" style="--i:{{ $i }}"></span>@endfor
            <span class="core"></span>
        </div>
        <div class="peony p-3 soft" aria-hidden="true">
            @for($i = 0; $i < 8; $i++)<span class="petal" style="--i:{{ $i }}"></span>@endfor
            @for($i = 0; $i < 6; $i++)<span class="petal inner" style="--i:{{ $i }}"></span>@endfor
            <span class="core"></span>
        </div>
        <div class="peony p-4 soft" aria-hidden="true">
            @for($i = 0; $i < 8; $i++)<span class="petal" style="--i:{{ $i }}"></span>@endfor
            @for($i = 0; $i < 6; $i++)<span class="petal inner" style="--i:{{ $i }}"></span>@endfor
            <span class="core"></span>
        </div>

        <span class="fall" style="--x:8%;--size:12px;--duration:16s;--delay:-2s"></span>
        <span class="fall" style="--x:24%;--size:9px;--duration:19s;--delay:-7s"></span>
        <span class="fall" style="--x:42%;--size:14px;--duration:14s;--delay:-4s"></span>
        <span class="fall" style="--x:58%;--size:10px;--duration:18s;--delay:-11s"></span>
        <span class="fall" style="--x:74%;--size:13px;--duration:15s;--delay:-6s"></span>
        <span class="fall" style="--x:90%;--size:9px;--duration:20s;--delay:-13s"></span>

        <div class="cover-card">
            <p class="cover-kicker">The Wedding Of</p>
            <p class="cover-flower"><i class="fas fa-seedling"></i></p>
            <h1 class="cover-names">
                {{ $invitation->bride_name }}
                <span>&</span>
                {{ $invitation->groom_name }}
            </h1>
            <p class="cover-date">{{ $invitation->wedding_date_formatted ?? 'Tanggal Bahagia' }}</p>

            <div class="guest-box">
                <span>Kepada Yth.</span>
                <strong>{{ $guestName }}</strong>
            </div>

            <button type="button" class="btn-main" onclick="openInvitation()">
                Buka Undangan <i class="fas fa-arrow-down"></i>
            </button>
        </div>

        <p class="cover-hint">Dengan penuh cinta</p>
    </div>

    <div class="site" id="site">
        <nav class="nav" id="nav">
            <div class="container nav-inner">
                <a href="#home" class="nav-logo">{{ $invitation->bride_name }} <span>&</span> {{ $invitation->groom_name }}</a>
                <ul class="nav-links" id="navLinks">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#couple">Mempelai</a></li>
                    <li><a href="#events">Acara</a></li>
                    <li><a href="#story">Cerita</a></li>
                    <li><a href="#gallery">Galeri</a></li>
                    @if($invitation->bank_name)<li><a href="#gift">Amplop</a></li>@endif
                    <li><a href="#rsvp">RSVP</a></li>
                </ul>
                <button type="button" class="nav-toggle" onclick="toggleNav()" aria-label="Buka menu">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </nav>

        <header class="hero" id="home">
            <div class="peony p-1 soft" aria-hidden="true">
                @for($i = 0; $i < 8; $i++)<span class="petal" style="--i:{{ $i }}"></span>@endfor
                @for($i = 0; $i < 6; $i++)<span class="petal inner" style="--i:{{ $i }}"></span>@endfor
                <span class="core"></span>
            </div>
            <div class="peony p-2 soft" aria-hidden="true">
                @for($i = 0; $i < 8; $i++)<span class="petal" style="--i:{{ $i }}"></span>@endfor
                @for($i = 0; $i < 6; $i++)<span class="petal inner" style="--i:{{ $i }}"></span>@endfor
                <span class="core"></span>
            </div>

            <div class="container hero-grid">
                <div>
                    <p class="hero-kicker">We Are Getting Married</p>
                    <h1 class="hero-title">
                        {{ $invitation->bride_name }}
                        <span>&</span>
                        {{ $invitation->groom_name }}
                    </h1>
                    <p class="hero-date">{{ $invitation->wedding_date_formatted ?? 'Tanggal Bahagia' }}</p>
                    @if($invitation->venue_name)<p class="hero-place">{{ $invitation->venue_name }}</p>@endif
                    <div class="hero-actions">
                        <a href="#rsvp" class="btn-main">Konfirmasi Kehadiran</a>
                        <a href="#story" class="hero-link">Baca Cerita Kami</a>
                    </div>
                </div>
                <div class="hero-arch">
                    <img src="{{ $invitation->cover_photo_url }}" alt="{{ $invitation->couple_title }}">
                </div>
            </div>
        </header>

        <section class="section section-cream" id="couple">
            <div class="container">
                <div class="section-head reveal">
                    <p class="kicker">Bride & Groom</p>
                    <h2 class="h2">Dua Hati yang Bertemu</h2>
                    <p class="lead">Dengan penuh rasa syukur, kami mengundang Anda untuk merayakan hari istimewa kami.</p>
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
            </div>
        </section>

        <section class="section section-blush" id="events">
            <div class="container">
                <div class="section-head reveal">
                    <p class="kicker">Save The Date</p>
                    <h2 class="h2">Waktu &amp; Tempat</h2>
                    <p class="lead">Kami akan sangat bahagia apabila Anda berkenan hadir dan memberikan doa restu.</p>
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

                @if($invitation->venue_map_link)
                    <div style="text-align:center;margin-top:32px" class="reveal">
                        <a href="{{ $invitation->venue_map_link }}" target="_blank" rel="noopener" class="event-map">
                            <i class="fas fa-location-dot"></i> Buka Petunjuk Lokasi
                        </a>
                    </div>
                @endif
            </div>
        </section>

        @if(($invitation->love_story_milestones && count($invitation->love_story_milestones) > 0) || $invitation->love_story)
        <section class="section section-cream" id="story">
            <div class="container">
                <div class="section-head reveal">
                    <p class="kicker">Our Love Story</p>
                    <h2 class="h2">Cerita yang Mekar Perlahan</h2>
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

        <section class="section section-blush" id="gallery">
            <div class="container">
                <div class="section-head reveal">
                    <p class="kicker">Our Moments</p>
                    <h2 class="h2">Galeri Kebersamaan</h2>
                    <p class="lead">Potongan momen yang kami simpan sebagai bagian dari perjalanan kami.</p>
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
        <section class="section section-rose" id="gift">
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

        <section class="section section-cream" id="rsvp">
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

        @if($musicUrl)
            <audio id="bgMusic" loop preload="auto"><source src="{{ $musicUrl }}" type="{{ $musicType }}"></audio>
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

            @if($musicUrl)
            const audio = document.getElementById('bgMusic');
            if (audio) {
                audio.play().then(function () {
                    document.getElementById('musicToggle').classList.add('playing');
                    document.getElementById('musicIcon').className = 'fas fa-pause';
                }).catch(function () {});
            }
            @endif

            setTimeout(() => { cover.style.display = 'none'; }, 1000);
        }

        function toggleNav() {
            document.getElementById('navLinks').classList.toggle('open');
        }

        document.querySelectorAll('#navLinks a').forEach(function (link) {
            link.addEventListener('click', function () {
                document.getElementById('navLinks').classList.remove('open');
            });
        });

        window.addEventListener('scroll', function () {
            document.getElementById('nav').classList.toggle('scrolled', window.scrollY > 60);
        }, { passive: true });

        function updateCountdown() {
            @if($invitation->wedding_date)
                const target = new Date('{{ $invitation->wedding_date->format('Y-m-d') }}T{{ $invitation->wedding_time ?? '10:00' }}:00').getTime();
            @else
                const target = Date.now() + 30 * 24 * 60 * 60 * 1000;
            @endif

            const distance = target - Date.now();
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
    @include('invitation-templates.partials.quick-nav')
</body>
</html>
