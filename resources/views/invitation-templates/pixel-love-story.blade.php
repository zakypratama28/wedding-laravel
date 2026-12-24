@php
    $isDemo = $isDemo ?? false;
    $gameData = app(\App\Services\WeddingGameData::class)->forInvitation(
        $invitation,
        $guestName ?? request('to', request('guest', 'Tamu Undangan')),
        request('token'),
        $isDemo
    );
    $gameData['assets'] = [
        'man' => asset('assets/img/themes/pixel-love-story/guest-man.svg'),
        'woman' => asset('assets/img/themes/pixel-love-story/guest-woman.svg'),
        'dimas' => asset('assets/img/themes/pixel-love-story/dimas.svg'),
        'elsa' => asset('assets/img/themes/pixel-love-story/elsa.svg'),
        'mading' => asset('assets/img/themes/pixel-love-story/mading.svg'),
        'frame' => asset('assets/img/themes/pixel-love-story/frame.svg'),
        'gift' => asset('assets/img/themes/pixel-love-story/gift.svg'),
        'wheel' => asset('assets/img/themes/pixel-love-story/wheel.svg'),
        'pelaminan' => asset('assets/img/themes/pixel-love-story/pelaminan.svg'),
    ];
    $gameData['classic_url'] = '#';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#07070c">
    <meta name="description" content="Undangan pernikahan {{ $gameData['couple']['title'] }} — Pixel Love Story">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Undangan Pernikahan {{ $gameData['couple']['title'] }} — Pixel Love Story</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/logo-weddintation.svg') }}">
    @vite(['resources/js/pixel-game.js'])
    <style>
        :root {
            --px-black: #07070c;
            --px-panel: #11111a;
            --px-panel-2: #191924;
            --px-gold: #d4af37;
            --px-gold-soft: #f0d27a;
            --px-cream: #f7efdc;
            --px-muted: #a8a18f;
            --px-maroon: #5e1020;
            --px-teal: #1b7f77;
            --px-pixel: 'Press Start 2P', monospace;
            --px-body: 'Poppins', system-ui, sans-serif;
            --px-line: rgba(212, 175, 55, .38);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; -webkit-tap-highlight-color: transparent; }
        html, body { width: 100%; min-height: 100%; background: var(--px-black); color: var(--px-cream); font-family: var(--px-body); overflow-x: hidden; }
        body.px-locked { overflow: hidden; height: 100vh; overscroll-behavior: none; }
        button { font-family: inherit; cursor: pointer; }
        img { display: block; max-width: 100%; }
        .px-hidden { display: none !important; }

        /* Shared pixel frame */
        .px-frame {
            border: 2px solid var(--px-gold);
            box-shadow: 0 0 0 4px #171209, 0 0 0 6px var(--px-gold), 0 18px 50px rgba(0, 0, 0, .65);
            background: linear-gradient(180deg, rgba(17, 17, 26, .96), rgba(7, 7, 12, .98));
        }
        .px-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
            padding: .8rem 1.1rem; border: 2px solid var(--px-gold); background: var(--px-gold);
            color: #17110a; font-family: var(--px-pixel); font-size: .58rem; line-height: 1.6; text-align: center;
            box-shadow: 0 4px 0 #7c631c; text-decoration: none; text-transform: uppercase;
        }
        .px-btn:active { transform: translateY(2px); box-shadow: 0 2px 0 #7c631c; }
        .px-btn--ghost { background: transparent; color: var(--px-gold-soft); box-shadow: 0 4px 0 rgba(0, 0, 0, .55); }
        .px-sprite { image-rendering: pixelated; image-rendering: crisp-edges; }

        /* Loading */
        #loadingScreen {
            position: fixed; inset: 0; z-index: 100; display: flex; align-items: center; justify-content: center;
            padding: 18px; overflow: hidden;
            background:
                radial-gradient(circle at 50% 26%, rgba(212, 175, 55, .2), transparent 42%),
                linear-gradient(180deg, #0b0b14 0%, #07070c 55%, #120b10 100%);
        }
        #loadingScreen::before {
            content: ''; position: absolute; inset: 0; pointer-events: none; opacity: .3;
            background-image: linear-gradient(rgba(255,255,255,.03) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.03) 1px, transparent 1px);
            background-size: 26px 26px;
        }
        .px-stars { position: absolute; inset: 0; pointer-events: none; overflow: hidden; }
        .px-stars span { position: absolute; left: var(--x); top: var(--y); width: var(--s); height: var(--s); background: var(--px-gold-soft); opacity: .5; animation: pxTwinkle var(--d) steps(2) infinite; animation-delay: var(--delay); }
        @keyframes pxTwinkle { 50% { opacity: 1; } }
        .px-loading-card { position: relative; z-index: 2; width: min(430px, 100%); padding: 30px 22px 26px; text-align: center; }
        .px-loading-card::before, .px-modal-card::before { content: ''; position: absolute; inset: 6px; border: 1px solid rgba(212, 175, 55, .22); pointer-events: none; }
        .px-kicker { font-family: var(--px-pixel); font-size: .54rem; letter-spacing: .12em; color: var(--px-gold); line-height: 1.8; }
        .px-loading-title { font-family: var(--px-pixel); font-size: clamp(1.35rem, 6.4vw, 2.1rem); line-height: 1.45; color: var(--px-gold-soft); margin: 16px 0 10px; text-shadow: 0 3px 0 #4b370d, 0 0 24px rgba(212, 175, 55, .28); }
        .px-loading-sub { font-size: .8rem; letter-spacing: .2em; text-transform: uppercase; color: var(--px-muted); }
        .px-pixel-hearts { display: flex; justify-content: center; gap: 10px; margin: 16px 0 8px; color: #b33a4b; font-size: .85rem; }
        .px-progress { margin: 22px auto 10px; width: 100%; height: 20px; border: 2px solid var(--px-gold); background: #160f0b; padding: 3px; }
        .px-progress span { display: block; height: 100%; width: 0; background: repeating-linear-gradient(90deg, var(--px-gold) 0 8px, var(--px-gold-soft) 8px 12px); transition: width .18s linear; }
        .px-loading-status { font-family: var(--px-pixel); font-size: .5rem; line-height: 1.8; color: var(--px-muted); }
        .px-loading-guest { margin-top: 12px; font-size: .78rem; color: var(--px-gold-soft); }
        .px-loading-guest strong { color: var(--px-cream); }

        /* Character select */
        #charSelect { position: fixed; inset: 0; z-index: 90; display: flex; align-items: center; justify-content: center; padding: 16px; overflow-y: auto; background: radial-gradient(circle at 50% 20%, rgba(212, 175, 55, .16), transparent 40%), #07070c; }
        .px-select-card { width: min(460px, 100%); padding: 24px 18px; text-align: center; }
        .px-select-card h2 { font-family: var(--px-pixel); font-size: clamp(.95rem, 4vw, 1.25rem); color: var(--px-gold-soft); line-height: 1.7; margin: 10px 0; }
        .px-select-card > p { color: var(--px-muted); font-size: .82rem; line-height: 1.6; margin-bottom: 16px; }
        .px-char-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px; }
        .px-char-btn {
            position: relative; padding: 14px 10px 12px; border: 2px solid var(--px-line); background: linear-gradient(180deg, #1b1b27, #101017);
            color: var(--px-cream); text-align: center; transition: transform .15s ease, border-color .15s ease;
        }
        .px-char-btn:hover, .px-char-btn:focus-visible { border-color: var(--px-gold); transform: translateY(-3px); outline: none; }
        .px-char-btn img { width: 76px; height: auto; margin: 0 auto 10px; }
        .px-char-btn strong { display: block; font-family: var(--px-pixel); font-size: .54rem; color: var(--px-gold-soft); line-height: 1.7; }
        .px-char-btn small { display: block; color: var(--px-muted); font-size: .7rem; margin-top: 4px; }
        .px-select-title { font-family: var(--px-pixel); font-size: .62rem; color: var(--px-gold); margin-bottom: 8px; line-height: 1.7; }
        .px-select-actions { display: flex; gap: 8px; flex-wrap: wrap; justify-content: center; }
        .px-select-actions .px-btn { flex: 1; min-width: 150px; font-size: .48rem; padding: .7rem .5rem; }

        /* Game */
        #gameRoot { position: fixed; inset: 0; z-index: 20; background: #07070c; display: none; touch-action: none; }
        #gameCanvas { width: 100%; height: 100%; }
        #gameCanvas canvas { display: block; width: 100%; height: 100%; image-rendering: pixelated; }
        .px-hud-top { position: absolute; top: 0; left: 0; right: 0; z-index: 30; display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: calc(10px + env(safe-area-inset-top)) 12px 10px; pointer-events: none; background: linear-gradient(180deg, rgba(7, 7, 12, .78), transparent); }
        .px-hud-brand { font-family: var(--px-pixel); font-size: .5rem; color: var(--px-gold-soft); line-height: 1.7; text-shadow: 0 2px 0 #000; }
        .px-hud-brand small { display: block; font-family: var(--px-body); font-size: .65rem; color: var(--px-muted); font-weight: 500; letter-spacing: 0; }
        .px-hud-actions { display: flex; gap: 6px; pointer-events: auto; }
        .px-icon-btn { width: 40px; height: 40px; display: grid; place-items: center; border: 2px solid var(--px-gold); background: rgba(12, 12, 20, .88); color: var(--px-gold-soft); font-size: .95rem; }
        .px-icon-btn span { font-size: .8rem; }
        .px-dpad { position: absolute; left: calc(18px + env(safe-area-inset-left)); bottom: calc(20px + env(safe-area-inset-bottom)); z-index: 32; width: 118px; height: 118px; border-radius: 50%; border: 2px solid rgba(212, 175, 55, .65); background: radial-gradient(circle, rgba(48, 40, 26, .72), rgba(10, 10, 16, .82)); touch-action: none; user-select: none; }
        .px-dpad::before, .px-dpad::after { content: ''; position: absolute; background: rgba(212, 175, 55, .22); pointer-events: none; }
        .px-dpad::before { left: 50%; top: 12px; bottom: 12px; width: 1px; }
        .px-dpad::after { top: 50%; left: 12px; right: 12px; height: 1px; }
        .px-dpad-knob { position: absolute; left: 50%; top: 50%; width: 52px; height: 52px; margin: -26px 0 0 -26px; border-radius: 50%; background: linear-gradient(145deg, var(--px-gold-soft), #b48d25); border: 2px solid #fff0bd; box-shadow: 0 5px 0 rgba(0, 0, 0, .4); pointer-events: none; }
        .px-jump-btn { position: absolute; right: calc(20px + env(safe-area-inset-right)); bottom: calc(28px + env(safe-area-inset-bottom)); z-index: 32; width: 84px; height: 84px; border-radius: 50%; border: 2px solid var(--px-gold); background: radial-gradient(circle at 32% 26%, #f6df8e, #b69024 68%, #6e5513); color: #17110a; font-family: var(--px-pixel); font-size: .48rem; line-height: 1.5; box-shadow: 0 6px 0 rgba(0, 0, 0, .45); touch-action: none; user-select: none; }
        .px-jump-btn:active, .px-jump-btn.is-down { transform: translateY(3px); box-shadow: 0 3px 0 rgba(0, 0, 0, .45); }
        .px-interact-btn { position: absolute; left: 50%; bottom: calc(152px + env(safe-area-inset-bottom)); transform: translateX(-50%); z-index: 35; display: none; min-width: 150px; animation: pxBounce 1.2s steps(2) infinite; }
        .px-interact-btn.is-visible { display: inline-flex; }
        @keyframes pxBounce { 50% { transform: translateX(-50%) translateY(-4px); } }
        .px-hint { position: absolute; left: 50%; top: calc(64px + env(safe-area-inset-top)); transform: translateX(-50%); z-index: 30; padding: 6px 12px; border: 1px solid var(--px-line); background: rgba(7, 7, 12, .82); color: var(--px-gold-soft); font-size: .68rem; white-space: nowrap; pointer-events: none; opacity: 0; transition: opacity .4s ease; }
        .px-hint.is-visible { opacity: 1; }

        /* Modal */
        .px-overlay { position: fixed; inset: 0; z-index: 70; display: flex; align-items: center; justify-content: center; padding: 14px; background: rgba(3, 3, 7, .8); backdrop-filter: blur(3px); overflow-y: auto; }
        .px-modal-card { position: relative; width: min(480px, 100%); max-height: calc(100vh - 28px); overflow-y: auto; padding: 22px 18px 18px; text-align: left; }
        .px-modal-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; margin-bottom: 14px; border-bottom: 1px solid var(--px-line); padding-bottom: 12px; }
        .px-modal-title { font-family: var(--px-pixel); font-size: .72rem; line-height: 1.7; color: var(--px-gold-soft); }
        .px-modal-close { flex-shrink: 0; width: 34px; height: 34px; border: 2px solid var(--px-line); background: #14141d; color: var(--px-gold-soft); font-size: 1rem; }
        .px-modal-body { font-size: .86rem; line-height: 1.7; color: #ded5c1; }
        .px-modal-body h3 { font-family: var(--px-pixel); font-size: .6rem; line-height: 1.8; color: var(--px-gold-soft); margin: 0 0 8px; }
        .px-modal-body p { margin: 0 0 8px; }
        .px-modal-body ul { margin: 0 0 10px; padding-left: 1.1rem; }
        .px-modal-actions { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 14px; }
        .px-modal-actions .px-btn { flex: 1; min-width: 130px; font-size: .48rem; padding: .7rem .5rem; }
        .px-invite-panel { padding: 12px; border: 1px solid var(--px-line); background: rgba(255, 255, 255, .03); margin-bottom: 10px; }
        .px-invite-panel strong { color: var(--px-cream); }
        .px-couple-big { text-align: center; padding: 8px 0 12px; }
        .px-couple-big .names { font-family: var(--px-pixel); font-size: clamp(.85rem, 4vw, 1.1rem); line-height: 1.8; color: var(--px-gold-soft); }
        .px-couple-big .and { color: #b33a4b; font-family: var(--px-pixel); font-size: .8rem; margin: 4px 0; }
        .px-couple-big small { color: var(--px-muted); font-size: .76rem; }
        .px-gallery { display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; }
        .px-gallery button { position: relative; padding: 0; border: 2px solid var(--px-line); background: #0d0d14; overflow: hidden; aspect-ratio: 4 / 5; }
        .px-gallery img { width: 100%; height: 100%; object-fit: cover; transition: transform .25s ease; }
        .px-gallery button:hover img { transform: scale(1.05); }
        .px-bank { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 12px; border: 1px solid var(--px-line); background: rgba(255, 255, 255, .03); margin-bottom: 8px; flex-wrap: wrap; }
        .px-bank strong { display: block; color: var(--px-gold-soft); font-size: .88rem; }
        .px-bank span { font-size: .78rem; color: var(--px-muted); }
        .px-copy-btn { padding: 6px 10px; border: 1px solid var(--px-gold); background: transparent; color: var(--px-gold-soft); font-family: var(--px-pixel); font-size: .42rem; line-height: 1.6; }
        .px-qris { text-align: center; margin-top: 10px; }
        .px-qris img { width: min(200px, 68vw); margin: 8px auto 4px; image-rendering: pixelated; background: #fff; padding: 6px; }
        .px-qris small { display: block; font-size: .72rem; color: var(--px-muted); }

        /* Wheel */
        .px-wheel-wrap { text-align: center; }
        .px-wheel-stage { position: relative; width: min(240px, 68vw); aspect-ratio: 1; margin: 8px auto 14px; }
        .px-wheel-pointer { position: absolute; top: -8px; left: 50%; transform: translateX(-50%); z-index: 3; width: 0; height: 0; border-left: 11px solid transparent; border-right: 11px solid transparent; border-top: 24px solid #f0d27a; filter: drop-shadow(0 2px 0 #2c2007); }
        .px-wheel { width: 100%; height: 100%; border-radius: 50%; border: 5px solid var(--px-gold); box-shadow: 0 0 0 3px #2b1f0b, inset 0 0 0 2px rgba(255, 255, 255, .15); transition: transform 4.2s cubic-bezier(.12, .68, .12, 1); position: relative; overflow: hidden; background: conic-gradient(#5e1020 0 25%, #15151f 0 50%, #5e1020 0 75%, #15151f 0 100%); }
        .px-wheel::after { content: ''; position: absolute; inset: 0; border-radius: 50%; background: repeating-conic-gradient(from 0deg, rgba(240, 210, 122, .12) 0 2deg, transparent 2deg 20deg); pointer-events: none; }
        .px-wheel-hub { position: absolute; left: 50%; top: 50%; width: 48px; height: 48px; margin: -24px 0 0 -24px; z-index: 2; border-radius: 50%; background: var(--px-gold); border: 3px solid #fff0bd; display: grid; place-items: center; color: #17110a; font-family: var(--px-pixel); font-size: .42rem; }
        .px-wheel-sectors { position: absolute; inset: 0; pointer-events: none; }
        .px-wheel-sectors span { position: absolute; left: 50%; top: 50%; width: 86px; transform-origin: 0 0; font-family: var(--px-pixel); font-size: .36rem; line-height: 1.5; color: var(--px-gold-soft); text-align: center; }
        .px-wheel-result { padding: 12px; border: 1px solid var(--px-gold); background: rgba(212, 175, 55, .08); margin: 8px 0 10px; }
        .px-wheel-result strong { display: block; font-family: var(--px-pixel); font-size: .6rem; line-height: 1.8; color: var(--px-gold-soft); }
        .px-claim-code { display: inline-block; margin-top: 6px; padding: 6px 10px; border: 1px dashed var(--px-gold); background: #0b0b12; color: var(--px-cream); font-family: var(--px-pixel); font-size: .58rem; letter-spacing: .08em; }
        .px-wheel-note { color: var(--px-muted); font-size: .72rem; line-height: 1.55; }

        /* Pelaminan welcome */
        .px-welcome { text-align: center; }
        .px-welcome-sprites { display: flex; align-items: flex-end; justify-content: center; gap: 4px; margin-bottom: 8px; }
        .px-welcome-sprites img { height: 104px; width: auto; }
        .px-welcome-speech { padding: 12px; border: 1px solid var(--px-line); background: rgba(255, 255, 255, .03); font-size: .88rem; line-height: 1.7; }

        /* Lightbox */
        #lightbox { z-index: 95; background: rgba(3, 3, 7, .95); }
        #lightbox img { max-width: 94vw; max-height: 78vh; object-fit: contain; border: 3px solid var(--px-gold); background: #000; transition: transform .25s ease; image-rendering: auto; }
        .px-lightbox-bar { display: flex; gap: 8px; justify-content: center; margin-top: 12px; }

        /* Classic fallback */
        #classicInvitation { position: fixed; inset: 0; z-index: 80; overflow-y: auto; background: radial-gradient(circle at 50% 0%, rgba(212, 175, 55, .16), transparent 36%), #08080e; padding: 18px 12px 48px; }
        .px-classic-wrap { width: min(680px, 100%); margin: 0 auto; }
        .px-classic-top { display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 12px; }
        .px-classic-top span { font-family: var(--px-pixel); font-size: .46rem; color: var(--px-gold); line-height: 1.7; }
        .px-classic-hero { padding: 26px 18px; text-align: center; margin-bottom: 14px; }
        .px-classic-hero h1 { font-family: var(--px-pixel); font-size: clamp(1.05rem, 4.8vw, 1.6rem); line-height: 1.8; color: var(--px-gold-soft); margin: 10px 0; }
        .px-classic-hero p { color: var(--px-muted); font-size: .84rem; }
        .px-classic-card { padding: 20px 16px; margin-bottom: 14px; }
        .px-classic-card h2 { font-family: var(--px-pixel); font-size: .68rem; line-height: 1.8; color: var(--px-gold-soft); margin-bottom: 10px; text-align: center; }
        .px-classic-card p { font-size: .86rem; line-height: 1.75; color: #ded5c1; }
        .px-classic-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .px-classic-box { padding: 12px; border: 1px solid var(--px-line); background: rgba(255, 255, 255, .03); }
        .px-classic-box strong { display: block; color: var(--px-gold-soft); font-size: .86rem; margin-bottom: 3px; }
        .px-classic-box span { display: block; color: var(--px-muted); font-size: .78rem; }
        .px-classic-gallery { display: grid; grid-template-columns: repeat(3, 1fr); gap: 7px; }
        .px-classic-gallery button { border: 1px solid var(--px-line); padding: 0; background: #000; aspect-ratio: 1; overflow: hidden; }
        .px-classic-gallery img { width: 100%; height: 100%; object-fit: cover; }
        .px-form-field { display: flex; flex-direction: column; gap: 4px; margin-bottom: 9px; }
        .px-form-field label { font-size: .7rem; color: var(--px-gold-soft); font-weight: 600; }
        .px-form-field input, .px-form-field select, .px-form-field textarea { width: 100%; padding: 10px 11px; background: #0f0f17; border: 1px solid var(--px-line); color: var(--px-cream); font: inherit; font-size: .84rem; border-radius: 0; outline: none; }
        .px-form-field input:focus, .px-form-field select:focus, .px-form-field textarea:focus { border-color: var(--px-gold); }
        .px-form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .px-alert { padding: 9px 11px; border: 1px solid var(--px-line); background: rgba(212, 175, 55, .08); color: var(--px-gold-soft); font-size: .8rem; margin-bottom: 10px; }
        .px-wishes { margin-top: 12px; max-height: 240px; overflow-y: auto; display: grid; gap: 7px; }
        .px-wish { padding: 9px 11px; border-left: 2px solid var(--px-gold); background: rgba(255, 255, 255, .035); }
        .px-wish strong { display: block; color: var(--px-gold-soft); font-size: .78rem; }
        .px-wish span { color: var(--px-muted); font-size: .78rem; }

        #toast { position: fixed; left: 50%; bottom: 110px; transform: translateX(-50%) translateY(10px); z-index: 120; padding: 9px 14px; border: 1px solid var(--px-gold); background: rgba(10, 10, 16, .96); color: var(--px-gold-soft); font-size: .8rem; opacity: 0; pointer-events: none; transition: opacity .25s ease, transform .25s ease; text-align: center; max-width: calc(100% - 32px); }
        #toast.is-visible { opacity: 1; transform: translateX(-50%) translateY(0); }

        @media (min-width: 900px) {
            .px-dpad, .px-jump-btn { opacity: .35; }
            .px-dpad:hover, .px-jump-btn:hover { opacity: 1; }
        }
        @media (max-width: 560px) {
            .px-classic-grid { grid-template-columns: 1fr; }
            .px-form-row { grid-template-columns: 1fr; gap: 0; }
        }
        @media (prefers-reduced-motion: reduce) {
            .px-stars span, .px-interact-btn { animation: none !important; }
        }
    </style>
</head>
<body class="px-locked">

{{-- Loading --}}
<div id="loadingScreen">
    <div class="px-stars" aria-hidden="true">
        @for($i = 0; $i < 26; $i++)
            <span style="--x:{{ 3 + ($i * 17) % 94 }}%; --y:{{ 4 + ($i * 29) % 90 }}%; --s:{{ 2 + ($i % 3) }}px; --d:{{ 2 + ($i % 4) }}s; --delay:-{{ $i % 5 }}s"></span>
        @endfor
    </div>
    <div class="px-loading-card px-frame">
        <p class="px-kicker">UNDANGAN PERNIKAHAN</p>
        <h1 class="px-loading-title" id="loadingTitle">{{ $gameData['couple']['title'] }}</h1>
        <p class="px-loading-sub">Pixel Love Story</p>
        <div class="px-pixel-hearts" aria-hidden="true"><i class="fas fa-heart"></i><i class="fas fa-star" style="color:#d4af37"></i><i class="fas fa-heart"></i></div>
        <div class="px-progress" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><span id="loadingBar"></span></div>
        <p class="px-loading-status"><span id="loadingText">Memuat dunia</span> <span id="loadingPct">0%</span></p>
        @if(! empty($gameData['guest_name']) && $gameData['guest_name'] !== 'Tamu Undangan')
            <p class="px-loading-guest">Halo, <strong>{{ $gameData['guest_name'] }}</strong> — selamat datang di hari bahagia kami.</p>
        @endif
    </div>
</div>

{{-- Character Select --}}
<div id="charSelect" class="px-hidden">
    <div class="px-select-card px-frame">
        <p class="px-select-title" id="selectCoupleTitle">{{ $gameData['couple']['title'] }}</p>
        <h2>Pilih Karaktermu</h2>
        <p>Pilih NPC pria atau wanita untuk menjelajahi jalanan menuju pelaminan. Tidak ada game over — nikmati perjalanannya!</p>
        <div class="px-char-grid">
            <button type="button" class="px-char-btn px-char-pick" data-character="man">
                <img class="px-sprite" src="{{ $gameData['assets']['man'] }}" alt="Karakter pria">
                <strong>Pria</strong>
                <small>Jas hitam &amp; dasi emas</small>
            </button>
            <button type="button" class="px-char-btn px-char-pick" data-character="woman">
                <img class="px-sprite" src="{{ $gameData['assets']['woman'] }}" alt="Karakter wanita">
                <strong>Wanita</strong>
                <small>Gaun emas elegan</small>
            </button>
        </div>
        <div class="px-select-actions">
            <button type="button" class="px-btn px-btn--ghost" id="skipClassic">Lihat Undangan Langsung</button>
        </div>
    </div>
</div>

{{-- Game --}}
<div id="gameRoot" aria-label="Game pixel undangan {{ $gameData['couple']['title'] }}">
    <div id="gameCanvas"></div>
    <div class="px-hud-top">
        <div class="px-hud-brand">
            {{ $gameData['couple']['title'] }}
            <small>Jalan menuju pelaminan</small>
        </div>
        <div class="px-hud-actions">
            @if($gameData['music_url'])
                <button type="button" class="px-icon-btn" id="musicBtn" aria-label="Musik on/off" title="Musik on/off"><span id="musicIcon">♪</span></button>
            @endif
            <button type="button" class="px-icon-btn" id="gameClassicBtn" aria-label="Lihat undangan langsung" title="Lihat undangan langsung"><span>☰</span></button>
        </div>
    </div>
    <div class="px-hint" id="gameHint">Geser joystick untuk berjalan, tekan LONCAT untuk melompat</div>
    <button type="button" class="px-btn px-interact-btn" id="interactBtn"><span id="interactLabel">Lihat</span></button>
    <div class="px-dpad" id="joystick" aria-label="Joystick gerak"><div class="px-dpad-knob" id="joystickKnob"></div></div>
    <button type="button" class="px-jump-btn" id="jumpBtn" aria-label="Lompat">LONCAT</button>
</div>

{{-- Modal --}}
<div id="gameModal" class="px-overlay px-hidden" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="px-modal-card px-frame">
        <div class="px-modal-head">
            <h2 class="px-modal-title" id="modalTitle">Undangan</h2>
            <button type="button" class="px-modal-close" id="modalClose" aria-label="Tutup">×</button>
        </div>
        <div class="px-modal-body" id="modalBody"></div>
    </div>
</div>

{{-- Lightbox --}}
<div id="lightbox" class="px-overlay px-hidden" role="dialog" aria-modal="true" aria-label="Foto">
    <div style="text-align:center">
        <img id="lightboxImg" src="" alt="Foto pasangan">
        <div class="px-lightbox-bar">
            <button type="button" class="px-btn px-btn--ghost" id="zoomOutBtn">−</button>
            <button type="button" class="px-btn px-btn--ghost" id="zoomInBtn">+</button>
            <button type="button" class="px-btn px-btn--ghost" id="lightboxClose">Tutup</button>
        </div>
    </div>
</div>

{{-- Classic fallback invitation --}}
<div id="classicInvitation" class="px-hidden">
    <div class="px-classic-wrap">
        <div class="px-classic-top">
            <span>Undangan {{ $gameData['couple']['title'] }}</span>
            <button type="button" class="px-btn px-btn--ghost" id="classicClose" style="font-size:.44rem;padding:.55rem .7rem">Kembali ke Game</button>
        </div>

        <div class="px-classic-hero px-frame">
            <p class="px-kicker">THE WEDDING OF</p>
            <h1>{{ $gameData['couple']['groom'] }} &amp; {{ $gameData['couple']['bride'] }}</h1>
            <p>Terima kasih telah menjadi bagian dari hari bahagia kami.</p>
        </div>

        <div class="px-classic-card px-frame">
            <h2>Mempelai</h2>
            <div class="px-classic-grid">
                <div class="px-classic-box">
                    <strong>{{ $gameData['couple']['groom'] }}</strong>
                    <span>Putra dari {{ $gameData['couple']['groom_parents']['father'] }} &amp; {{ $gameData['couple']['groom_parents']['mother'] }}</span>
                </div>
                <div class="px-classic-box">
                    <strong>{{ $gameData['couple']['bride'] }}</strong>
                    <span>Putri dari {{ $gameData['couple']['bride_parents']['father'] }} &amp; {{ $gameData['couple']['bride_parents']['mother'] }}</span>
                </div>
            </div>
        </div>

        <div class="px-classic-card px-frame">
            <h2>Waktu &amp; Tempat</h2>
            <div class="px-classic-grid" style="margin-bottom:10px">
                <div class="px-classic-box">
                    <strong>Akad Nikah</strong>
                    <span>{{ $gameData['events']['akad']['date'] }} · {{ $gameData['events']['akad']['time'] }}</span>
                </div>
                <div class="px-classic-box">
                    <strong>Resepsi</strong>
                    <span>{{ $gameData['events']['resepsi']['date'] }} · {{ $gameData['events']['resepsi']['time'] }}</span>
                </div>
            </div>
            <div class="px-classic-box">
                <strong>{{ $gameData['events']['venue_name'] }}</strong>
                <span>{{ $gameData['events']['venue_address'] }}</span>
                @if($gameData['events']['maps_url'])
                    <a class="px-btn" style="margin-top:8px;font-size:.44rem;padding:.55rem .7rem" href="{{ $gameData['events']['maps_url'] }}" target="_blank" rel="noopener">Buka di Google Maps</a>
                @endif
            </div>
        </div>

        @if(count($gameData['gallery']))
            <div class="px-classic-card px-frame">
                <h2>Galeri Foto</h2>
                <div class="px-classic-gallery">
                    @foreach($gameData['gallery'] as $index => $photo)
                        <button type="button" class="px-classic-photo" data-photo="{{ $photo }}"><img src="{{ $photo }}" alt="Foto {{ $gameData['couple']['title'] }} {{ $index + 1 }}" loading="lazy"></button>
                    @endforeach
                </div>
            </div>
        @endif

        @if(count($gameData['banks']) || $gameData['qris_url'])
            <div class="px-classic-card px-frame">
                <h2>Amplop Digital</h2>
                @foreach($gameData['banks'] as $bank)
                    <div class="px-bank">
                        <div>
                            <strong>{{ $bank['bank'] }} · {{ $bank['number'] }}</strong>
                            <span>a.n. {{ $bank['holder'] }}</span>
                        </div>
                        <button type="button" class="px-copy-btn" data-copy="{{ $bank['number'] }}">Salin</button>
                    </div>
                @endforeach
                @if($gameData['qris_url'])
                    <div class="px-qris"><img src="{{ $gameData['qris_url'] }}" alt="QRIS"><small>Scan QRIS untuk mengirim hadiah</small></div>
                @endif
            </div>
        @endif

        <div class="px-classic-card px-frame">
            <h2>Konfirmasi Kehadiran &amp; Ucapan</h2>
            @if(session('rsvp_success'))<div class="px-alert">{{ session('rsvp_success') }}</div>@endif
            @if(session('wish_success'))<div class="px-alert">{{ session('wish_success') }}</div>@endif
            @if($errors->any())<div class="px-alert">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
            <form method="POST" action="{{ route('invitation.rsvp', $invitation->invitation_code) }}">
                @csrf
                <div class="px-form-row">
                    <div class="px-form-field"><label for="pxName">Nama</label><input id="pxName" type="text" name="name" value="{{ old('name', ($guestName ?? '') !== 'Tamu Undangan' ? $guestName : '') }}" required placeholder="Nama Anda"></div>
                    <div class="px-form-field"><label for="pxPhone">Kontak</label><input id="pxPhone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx"></div>
                </div>
                <div class="px-form-row">
                    <div class="px-form-field"><label for="pxStatus">Kehadiran</label><select id="pxStatus" name="rsvp_status" required><option value="attending" {{ old('rsvp_status') === 'attending' ? 'selected' : '' }}>Hadir</option><option value="not_attending" {{ old('rsvp_status') === 'not_attending' ? 'selected' : '' }}>Tidak Hadir</option><option value="maybe" {{ old('rsvp_status') === 'maybe' ? 'selected' : '' }}>Mungkin</option></select></div>
                    <div class="px-form-field"><label for="pxCount">Jumlah Tamu</label><input id="pxCount" type="number" name="attending_count" value="{{ old('attending_count', 1) }}" min="1" max="10"></div>
                </div>
                <div class="px-form-field"><label for="pxMessage">Ucapan &amp; Doa</label><textarea id="pxMessage" name="message" rows="3" placeholder="Tuliskan ucapan dan doa untuk mempelai...">{{ old('message') }}</textarea></div>
                <button type="submit" class="px-btn" style="width:100%;font-size:.5rem">Kirim Konfirmasi &amp; Ucapan</button>
            </form>
            @if($invitation->wishes->isNotEmpty())
                <div class="px-wishes">
                    @foreach($invitation->wishes as $wish)
                        <div class="px-wish"><strong>{{ $wish->guest_name }}</strong><span>{{ $wish->message }}</span></div>
                    @endforeach
                </div>
            @endif
        </div>

        <p style="text-align:center;color:var(--px-muted);font-size:.72rem;line-height:1.8">Pixel Love Story · Weddintation</p>
    </div>
</div>

<div id="toast" role="status" aria-live="polite"></div>

<script>
    window.__PIXEL_GAME__ = @json($gameData);
</script>
</body>
</html>
