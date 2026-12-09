@php
    $guestName = $guestName ?? request('to', request('guest', 'Tamu Undangan'));
    $brideName = $invitation->bride_name ?? 'Mempelai Wanita';
    $groomName = $invitation->groom_name ?? 'Mempelai Pria';
    $brideInitial = mb_strtoupper(mb_substr(trim($brideName), 0, 1));
    $groomInitial = mb_strtoupper(mb_substr(trim($groomName), 0, 1));

    $instagram = function (?string $value): ?string {
        if (! $value) return null;
        $value = preg_replace('~^https?://(www\.)?instagram\.com/~i', '', trim($value));
        $value = trim($value, "@/ \t\n\r\0\x0B");
        return $value !== '' ? $value : null;
    };
    $brideInstagram = $instagram($invitation->bride_instagram);
    $groomInstagram = $instagram($invitation->groom_instagram);

    $weddingDate = $invitation->wedding_date;
    $akadDate = $invitation->akad_date ?? $weddingDate;
    $weddingDateEnglish = $weddingDate ? $weddingDate->format('l, j F Y') : '-';
    $akadDateEnglish = $akadDate ? $akadDate->format('l, j F Y') : $weddingDateEnglish;
    $weddingTime = $invitation->wedding_time ? substr((string) $invitation->wedding_time, 0, 5) : '10:00';
    $akadTime = $invitation->akad_time ? substr((string) $invitation->akad_time, 0, 5) : $weddingTime;

    $venueName = $invitation->venue_name ?: 'Lokasi Acara';
    $venueAddress = $invitation->venue_address ?: '-';
    $receptionVenue = $invitation->reception_venue ?: $venueName;
    $receptionAddress = $invitation->reception_address ?: $venueAddress;

    $mapUrl = function ($name, $address, $fallback = null) {
        if ($fallback) return $fallback;
        $query = trim(($name ?? '').' '.($address ?? ''));
        return $query !== '' ? 'https://www.google.com/maps?q='.rawurlencode($query) : '#';
    };
    $ceremonyMapUrl = $mapUrl($venueName, $venueAddress, $invitation->venue_map_link);
    $receptionMapUrl = $mapUrl($receptionVenue, $receptionAddress, $invitation->venue_map_link);

    $calendarUrl = function ($date, $time, $title, $place, $address) {
        if (! $date) return '#';
        try { $start = $date->copy()->setTimeFromTimeString($time ?: '10:00'); } catch (\Throwable $e) { $start = $date->copy()->setTime(10, 0); }
        $end = $start->copy()->addHours(3);
        return 'https://www.google.com/calendar/render?action=TEMPLATE&text='.rawurlencode($title)
            .'&dates='.$start->format('Ymd\THis').'/'.$end->format('Ymd\THis').'&ctz=Asia/Jakarta'
            .'&location='.rawurlencode(trim($place.' '.$address))
            .'&details='.rawurlencode($title);
    };
    $icsUrl = function ($date, $time, $title, $place, $address) {
        if (! $date) return '#';
        try { $start = $date->copy()->setTimeFromTimeString($time ?: '10:00'); } catch (\Throwable $e) { $start = $date->copy()->setTime(10, 0); }
        $end = $start->copy()->addHours(3);
        $ics = "BEGIN:VCALENDAR\r\nVERSION:2.0\r\nPRODID:-//Weddintation//ID\r\nBEGIN:VEVENT\r\n".
            'UID:'.md5($title.$start->timestamp)."@weddintation\r\n".
            'DTSTAMP:'.now()->format('Ymd\THis')."\r\n".
            'DTSTART:'.$start->format('Ymd\THis')."\r\n".
            'DTEND:'.$end->format('Ymd\THis')."\r\n".
            'SUMMARY:'.addcslashes($title, "\r\n,;\\")."\r\n".
            'LOCATION:'.addcslashes(trim($place.' '.$address), "\r\n,;\\")."\r\n".
            "END:VEVENT\r\nEND:VCALENDAR";
        return 'data:text/calendar;charset=utf-8,'.rawurlencode($ics);
    };
    $ceremonyGoogleCalendar = $calendarUrl($akadDate, $akadTime, 'Marriage Ceremony - '.$invitation->couple_title, $venueName, $venueAddress);
    $ceremonyIcsUrl = $icsUrl($akadDate, $akadTime, 'Marriage Ceremony - '.$invitation->couple_title, $venueName, $venueAddress);
    $receptionGoogleCalendar = $calendarUrl($weddingDate, $weddingTime, 'Reception - '.$invitation->couple_title, $receptionVenue, $receptionAddress);
    $receptionIcsUrl = $icsUrl($weddingDate, $weddingTime, 'Reception - '.$invitation->couple_title, $receptionVenue, $receptionAddress);

    $countdownTarget = null;
    if ($weddingDate) {
        try { $countdownTarget = $weddingDate->copy()->setTimeFromTimeString($weddingTime); }
        catch (\Throwable $e) { $countdownTarget = $weddingDate->copy()->setTime(10, 0); }
    }

    $quoteText = $invitation->opening_quote ?: 'And of all things We created pairs, so that you may remember (the greatness of Allah).';
    $quoteSource = $invitation->opening_quote ? null : 'QS. Adz-Dzariyat: 49';

    $storyItems = $invitation->love_story_milestones ?? [];
    if (! is_array($storyItems)) $storyItems = [];
    if (count($storyItems) === 0 && $invitation->love_story) {
        $storyItems[] = ['date' => '', 'title' => 'Our Story', 'description' => $invitation->love_story, 'photo' => $invitation->cover_photo_url];
    }
    $gallery = array_slice($invitation->gallery_photo_urls ?? [], 0, 6);
    if (count($gallery) === 0) $gallery = [$invitation->cover_photo_url];

    $bankLogo = function (?string $name): ?string {
        $name = strtolower($name ?? '');
        if (str_contains($name, 'bca')) return asset('assets/themes/elegant-minimalist/img/bca.png');
        if (str_contains($name, 'bri')) return asset('assets/themes/elegant-minimalist/img/bri.webp');
        return null;
    };
    $banks = [];
    foreach ([
        ['name' => $invitation->bank_name, 'number' => $invitation->bank_account_number, 'owner' => $invitation->bank_account_name],
        ['name' => $invitation->bank_name_2, 'number' => $invitation->bank_account_number_2, 'owner' => $invitation->bank_account_name_2],
    ] as $bank) {
        if ($bank['name'] || $bank['number']) {
            $bank['logo'] = $bankLogo($bank['name']);
            $banks[] = $bank;
        }
    }

    $musicSource = $invitation->custom_music;
    if (! $musicSource) {
        foreach ([
            'music/Christina-Perri-A-Thousand-Years-The-Piano-Guys.m4a',
            'music/Christina-Perri-A-Thousand-Years-The-Piano-Guys.mp3',
        ] as $musicFile) {
            if (file_exists(public_path($musicFile))) { $musicSource = $musicFile; break; }
        }
    }
    $musicUrl = null;
    $musicType = 'audio/mpeg';
    if ($musicSource) {
        $musicUrl = str_starts_with($musicSource, 'http') ? $musicSource : (str_starts_with($musicSource, 'music/') ? asset($musicSource) : asset('storage/'.$musicSource));
        $musicExtension = strtolower(pathinfo(parse_url($musicSource, PHP_URL_PATH) ?: $musicSource, PATHINFO_EXTENSION));
        $musicType = in_array($musicExtension, ['m4a', 'mp4'], true) ? 'audio/mp4' : 'audio/mpeg';
    }

    $callaCorner = asset('assets/themes/elegant-minimalist/ornaments/calla-corner-top-left-v1.webp');
    $callaSprig = asset('assets/themes/elegant-minimalist/ornaments/calla-sprig-v1.webp');
    $shopee = asset('assets/themes/elegant-minimalist/img/shopee.png');

    $wishes = $invitation->wishes ?? collect();
    $isDemo = ! $invitation->exists;
    $demoWishes = $isDemo && count($wishes) === 0 ? [
        ['name' => 'Samsul', 'message' => 'Selamat menempuh hidup baru, semoga sakinah mawaddah warahmah.'],
        ['name' => 'Uiiiii', 'message' => 'Bahagia selalu ya kalian berdua!'],
    ] : [];

    $events = [
        [
            'slot' => 'ceremony',
            'title' => 'Marriage Ceremony',
            'date' => $akadDateEnglish,
            'time' => $akadTime.' - until-end',
            'venue' => $venueName,
            'address' => $venueAddress,
            'map' => $ceremonyMapUrl,
            'calendar' => $ceremonyGoogleCalendar,
            'ics' => $ceremonyIcsUrl,
        ],
        [
            'slot' => 'reception',
            'title' => 'Reception',
            'date' => $weddingDateEnglish,
            'time' => $weddingTime.' - until-end',
            'venue' => $receptionVenue,
            'address' => $receptionAddress,
            'map' => $receptionMapUrl,
            'calendar' => $receptionGoogleCalendar,
            'ics' => $receptionIcsUrl,
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $invitation->couple_title }} — Elegant Minimalist</title>
    <meta name="description" content="{{ $invitation->couple_title }} — Wedding Invitation">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Infant:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Great+Vibes&family=Italiana&family=Manrope:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/themes/elegant-minimalist/css/invitation-Cl2OTLl5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/elegant-minimalist/css/InvitationLocaleContext-CpSbzfkl.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/elegant-minimalist/css/WeddingHashtag-sRKpH_59.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/elegant-minimalist/css/seamlessBackground-DGyS66Kf.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/elegant-minimalist/css/VoiceOfUsProvider-DxCK8ans.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/elegant-minimalist/css/PendapaAgenda-dVzGhRip.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/elegant-minimalist/css/GalleryPhoto-Cd1FAbB5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/elegant-minimalist/css/styles-Dli5xzwu.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/elegant-minimalist/css/counter-rOdrPpVU.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/elegant-minimalist/css/GiftRegistryList-mcyNVjZb.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/elegant-minimalist/css/VoiceNotePlayer-CKQqEMkV.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/elegant-minimalist/css/InteractiveStoryLayouts-TSP3VPZv.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/elegant-minimalist/css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/elegant-minimalist/css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/elegant-minimalist/css/theme.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/elegant-minimalist/css/idle.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/elegant-minimalist/css/music.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/elegant-minimalist/css/rsvp.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/elegant-minimalist/css/qr.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/elegant-minimalist/css/wish-placeholder.css') }}">
    <style>
        html { scroll-behavior: smooth; }
        body { margin: 0; padding: 0; }
        body.locked { overflow: hidden; }
        .section-element-wrapper { opacity: 1 !important; transform: none !important; }
        .theme-section-cover .ac-cover { transition: opacity .25s ease; }
        .theme-section-cover.is-done { display: none !important; }
        .right-panel:not(.cover-active) > .theme-section-cover { height: 100dvh; overflow: hidden; pointer-events: none; }
        .em-sway { animation: emSway 8s ease-in-out infinite alternate; transform-origin: 12% 70%; }
        @keyframes emSway { from { transform: rotate(-1.6deg); } to { transform: rotate(2deg); } }
        .em-ig { display: inline-flex; height: 2.35rem; width: 2.35rem; align-items: center; justify-content: center; border-radius: 999px; border: 1px solid rgba(176,122,79,.42); background: rgba(176,122,79,.1); color: var(--ph-accent); transition: .2s ease; }
        .em-ig:hover { background: rgba(176,122,79,.18); color: var(--ph-accent-dark); transform: translateY(-2px); }
        .em-clock-unit { box-shadow: 0 16px 34px -24px rgba(58,42,34,.7); }
        [data-countdown-unit] [data-countdown-value] { display: block; font-family: var(--ph-subheading-font), serif; font-weight: 400; font-size: clamp(1.7rem, 7cqw, 2.6rem); line-height: 1; color: var(--ph-primary-light); }
        .mp-fab { display: inline-flex; height: 44px; width: 44px; align-items: center; justify-content: center; border-radius: 999px; border: 0; cursor: pointer; background: rgba(58,42,34,.9); color: var(--ph-text-light); box-shadow: inset 0 0 0 1px rgba(199,154,91,.38), 0 6px 16px -6px rgba(0,0,0,.35); transition: transform .16s ease, background-color .16s ease; }
        .mp-fab:hover { transform: scale(1.05); background: var(--ph-background-alt); }
        .mp-fab:active { transform: scale(.92); }
        .mp-fab span { font: 700 9px/1 Manrope, sans-serif; letter-spacing: .08em; }
        .mp-toast { position: fixed; left: 50%; bottom: 22px; z-index: 12000; transform: translate(-50%, 12px); opacity: 0; pointer-events: none; max-width: calc(100vw - 32px); border: 1px solid rgba(199,154,91,.4); border-radius: 999px; background: rgba(58,42,34,.97); color: var(--ph-text-light); padding: 10px 18px; font: 500 13px/1.4 Manrope, sans-serif; text-align: center; box-shadow: 0 14px 40px rgba(0,0,0,.35); transition: opacity .2s ease, transform .2s ease; }
        .mp-toast.is-visible { opacity: 1; transform: translate(-50%, 0); }
        .mp-wish-item { padding: 1rem 1.15rem; border: 1px solid rgba(176,122,79,.24); border-radius: 8px; background: rgba(243,233,220,.78); color: var(--ph-text-dark); }
        .mp-wish-name { margin: 0 0 .35rem; font-family: var(--ph-heading-font), serif; font-size: 1.05rem; color: var(--ph-primary); }
        .mp-wish-text { margin: 0; line-height: 1.7; color: var(--ph-text-dark); overflow-wrap: anywhere; }
        .mp-wish-time, .mp-wish-empty { margin: .35rem 0 0; color: var(--ph-accent-dark); font-size: .8rem; opacity: .78; }
        .rsvp-field-success { padding: .8rem 1rem; border-radius: 8px; background: #e8f5e9; color: #1b5e20; }
        .rsvp-field-error { padding: .8rem 1rem; border-radius: 8px; background: #fdecea; color: #b71c1c; }
        .rsvp-field-error p { margin: .2rem 0; }
        .mp-sticker-wrap { position: relative; }
        .mp-sticker-panel { position: absolute; left: 0; bottom: calc(100% + 8px); z-index: 20; display: flex; gap: 6px; padding: 8px; border: 1px solid rgba(176,122,79,.35); border-radius: 14px; background: var(--ph-background); box-shadow: 0 16px 40px rgba(58,42,34,.28); }
        .mp-sticker-panel[hidden] { display: none; }
        .mp-sticker-panel button { display: inline-flex; height: 38px; width: 38px; align-items: center; justify-content: center; border: 0; border-radius: 999px; background: transparent; font-size: 20px; cursor: pointer; }
        .mp-sticker-panel button:hover, .mp-sticker-panel button.is-selected { background: rgba(176,122,79,.18); }
        .gallery-lightbox { position: fixed; inset: 0; margin: auto; width: min(94vw, 760px); max-height: 92vh; padding: 0; border: 0; border-radius: 12px; background: transparent; }
        .gallery-lightbox::backdrop { background: rgba(0,0,0,.9); }
        .gallery-lightbox img { display: block; width: 100%; max-height: 86vh; object-fit: contain; border-radius: 12px; }
        .gallery-lightbox .gallery-close { position: fixed; top: 14px; right: 14px; width: 42px; height: 42px; border: 1px solid rgba(255,255,255,.5); border-radius: 50%; background: rgba(0,0,0,.45); color: #fff; font-size: 26px; line-height: 1; cursor: pointer; }
        .mp-modal { position: fixed; inset: 0; z-index: 10001; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(23,18,15,.82); }
        .mp-modal[hidden] { display: none; }
        .mp-modal-sheet { position: relative; width: 100%; max-width: 430px; max-height: 92dvh; overflow: auto; border: 1px solid rgba(176,122,79,.32); border-radius: 18px; background: var(--ph-background); color: var(--ph-text-dark); padding: 22px; text-align: center; box-shadow: 0 30px 90px rgba(0,0,0,.35); }
        .mp-modal-close { position: absolute; top: 10px; right: 10px; display: inline-flex; height: 38px; width: 38px; align-items: center; justify-content: center; border: 1px solid rgba(176,122,79,.3); border-radius: 50%; background: transparent; color: var(--ph-text-dark); font-size: 22px; cursor: pointer; }
        .mp-registry-actions { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 12px; }
        .mp-registry-btn { display: inline-flex; min-height: 40px; align-items: center; justify-content: center; border: 1px solid rgba(176,122,79,.44); border-radius: 999px; background: transparent; color: var(--ph-accent-dark); padding: 8px 16px; font: 600 12px/1.3 Manrope, sans-serif; cursor: pointer; }
        .mp-registry-btn:hover { background: rgba(176,122,79,.12); }
        .mp-registry-btn[disabled] { opacity: .48; cursor: default; }
        .iqr-overlay[hidden] { display: none; }
        @media (max-width: 768px) {
            .mp-fab { height: 40px; width: 40px; }
            .ac-cover-kicker { top: calc(4.2rem + env(safe-area-inset-top)) !important; }
            [role="group"][aria-label="Invitation controls"] { top: calc(12px + env(safe-area-inset-top)); bottom: auto !important; right: 12px !important; flex-direction: row; }
        }
    </style>
</head>
<body class="font-sans antialiased locked">
<noscript><style>body.locked { overflow: auto; }.theme-section-cover { display: none !important; }</style></noscript>
<div class="invitation-motion-scope" style="display: contents;"><div class="contents" data-visual-treatment-active="false" data-visual-treatment-preset="none" style="--visual-treatment-filter: none; --visual-treatment-overlay: transparent;">
<div class="ambre-calla-theme theme-wrapper"><div class="main-wrapper ">
    <aside class="left-panel" data-left-panel-background="custom" data-left-panel-text-color="theme">
        <div aria-hidden="true" class="left-panel-media" data-left-panel-media="" style="background-image: url(&quot;{{ $invitation->cover_photo_url }}&quot;);"></div>
        <div aria-hidden="true" class="left-panel-overlay absolute inset-0 z-0 pointer-events-none" style="background-color: rgba(46, 33, 27, 0.3);"></div>
        <div class="left-panel-content" style="--left-reading-surface: transparent; --left-reading-border: transparent; --left-reading-blur: none; opacity: 1;">
            <p class="font-script left-subtitle" style="font-size: clamp(1rem, 2cqw, 1.3rem); color: rgb(251, 245, 236); opacity: 1; transform: none;">Wedding</p>
            <h2 class="font-heading left-title" style="font-size: clamp(1.3rem, 3.25cqw, 1.95rem); font-weight: 700; text-transform: uppercase; color: rgb(251, 245, 236); opacity: 1; transform: none;">{{ $groomName }} &amp; {{ $brideName }}</h2>
            <p class="font-body left-date" style="font-size: clamp(0.7rem, 1cqw, 0.85rem); font-weight: 500; color: rgb(251, 245, 236); margin-top: 1rem; opacity: 1; transform: none;">{{ $weddingDateEnglish }}</p>
        </div>
    </aside>

    <div class="right-panel bg-[var(--ph-background)] cover-active">
        <div data-design-layer-active="true" data-section-background-origin="none" class="absolute inset-0 z-10 min-h-screen theme-section-shell theme-section-cover luxury-layout-vellum-band">
            <section class="ac-cover cover-section" data-section="cover" data-cover-layout="ambre-vellum" data-cover-entrance-sequence="layered-cover-v1" data-ready="true" data-state="sealed" data-photo="true">
                <div class="ac-cover-photo" aria-hidden="true">
                    <img class="ac-photo ac-photo-warm" alt="" decoding="async" src="{{ $invitation->cover_photo_url }}">
                    <img class="ac-photo ac-photo-sepia" alt="" decoding="async" src="{{ $invitation->cover_photo_url }}">
                    <span class="ac-cover-scrim"></span>
                </div>
                <img data-cover-entrance-part="callas" class="ac-cover-callas" alt="" aria-hidden="true" decoding="async" src="{{ $callaCorner }}">
                <p data-cover-entrance-part="identity" class="ac-cover-kicker" data-i18n="weddingInvitation">Wedding Invitation</p>
                <div class="ac-cover-stage">
                    <div data-cover-entrance-part="band" class="ac-band-slot">
                        <div class="ac-band">
                            <h1 data-cover-entrance-part="names" class="ac-cover-names">
                                <span>{{ $groomName }}</span>
                                <span class="ac-cover-amp">&amp;</span>
                                <span>{{ $brideName }}</span>
                            </h1>
                            <p data-cover-entrance-part="date" class="ac-cover-date">{{ $weddingDateEnglish }}</p>
                        </div>
                        <button data-cover-entrance-part="seal" type="button" class="ac-seal" aria-label="Buka Undangan" data-open-invitation></button>
                    </div>
                </div>
                <div class="ac-cover-foot">
                    <div data-cover-entrance-part="footer" class="ac-guest">
                        <div data-guest-card-style="elegant" data-vip-position="above" class="relative flex w-full max-w-[330px] flex-col items-center">
                            <div class="relative w-full">
                                <div class="rounded-[12px] border px-6 pb-4 text-center pt-5 border-white/20 shadow-[0_10px_30px_rgba(0,0,0,0.35)] text-white" style="background-color: rgb(24, 20, 15);">
                                    <p class="text-[9px] font-semibold uppercase tracking-[0.28em] opacity-70" data-i18n="dear">Dear</p>
                                    <h3 data-guest-name class="mt-2 w-full break-words font-body text-xl font-semibold leading-tight [text-wrap:balance]">{{ $guestName }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div data-cover-entrance-part="button" class="ac-open">
                        <button type="button" class="ac-open-button" data-theme-button data-open-invitation data-i18n="openInvitation">Open Invitation</button>
                        <p class="ac-open-hint" data-i18n="orTapSeal">or tap the seal</p>
                    </div>
                </div>
            </section>
        </div>

        <div class="sections-wrapper" data-design-layer-active="true">
            {{-- Opening --}}
            <div id="home" class="relative w-full overflow-clip section-element-wrapper theme-section-shell theme-section-opening luxury-layout-night-majesty" data-section-background="color">
                <div class="section-ornament-wrapper section-ornament-top-center" style="position:absolute;left:33%;width:34%;top:6px;pointer-events:none;z-index:1;">
                    <img class="em-sway" alt="" loading="lazy" decoding="async" src="{{ $callaSprig }}" style="display:block;width:100%;height:auto;object-fit:contain;transform-origin:12% 70%;">
                </div>
                <section class="opening-section relative min-h-[var(--opening-min-height,100dvh)] overflow-hidden" style="background: center center / cover no-repeat scroll rgb(243, 233, 220); --scene-ink: var(--ph-text-dark); --scene-muted-ink: var(--ph-text-dark); --scene-type-shadow: none; --scene-reading-surface: rgba(var(--ph-background-rgb), 0.88); --scene-reading-shadow: 0 0 32px 22px rgba(var(--ph-background-rgb), 0.88); padding: clamp(64px, 9vh, 96px) 20px;">
                    <div class="relative z-10 mx-auto flex min-h-[calc(var(--opening-min-height,100dvh)_-_128px)] w-full flex-col justify-center max-w-[500px]">
                        <div class="mx-auto max-w-[450px] text-center text-[var(--scene-ink,#fff)]">
                            <div aria-hidden="true" class="flex justify-center gap-1.5 mb-6 text-[var(--ph-accent)]">
                                <span class="h-1.5 w-1.5 rounded-full bg-[var(--ph-accent)] animate-pulse"></span>
                                <span class="h-1.5 w-1.5 rounded-full bg-[rgba(var(--ph-accent-rgb),0.6)]"></span>
                                <span class="h-1.5 w-1.5 rounded-full bg-[rgba(var(--ph-accent-rgb),0.3)]"></span>
                            </div>
                            <p class="font-body text-[10px] font-bold uppercase tracking-[0.4em] text-[var(--scene-muted-ink,var(--ph-accent))]" data-i18n="theWeddingOf">The Wedding of</p>
                            <div class="mt-7 font-script text-[clamp(2.04rem,8.4cqw,3.72rem)] leading-[0.9] text-[var(--scene-ink,#fff)] drop-shadow-[0_10px_28px_rgba(0,0,0,0.38)]">
                                <span>{{ $groomName }}</span>
                                <div class="mx-auto my-4 flex w-3/4 max-w-[280px] items-center justify-center gap-3">
                                    <span aria-hidden="true" class="h-px flex-1 bg-[rgba(var(--ph-accent-rgb),0.65)]"></span>
                                    <span class="font-subheading text-[0.34em] italic leading-none text-[var(--ph-accent)]">&amp;</span>
                                    <span aria-hidden="true" class="h-px flex-1 bg-[rgba(var(--ph-accent-rgb),0.65)]"></span>
                                </div>
                                <span>{{ $brideName }}</span>
                            </div>
                            <div>
                                <div class="mx-auto my-6 flex items-center justify-center gap-2">
                                    <div class="h-px w-8 bg-gradient-to-r from-transparent to-[rgba(var(--ph-accent-rgb),0.6)]"></div>
                                    <span class="h-1.5 w-1.5 rotate-45 border border-[rgba(var(--ph-accent-rgb),0.8)]"></span>
                                    <div class="h-px w-8 bg-gradient-to-l from-transparent to-[rgba(var(--ph-accent-rgb),0.6)]"></div>
                                </div>
                                <p class="font-body text-[11px] font-bold uppercase tracking-[0.25em] text-[var(--scene-muted-ink,rgba(255,255,255,0.80))]">{{ $weddingDateEnglish }}</p>
                            </div>
                            <p class="mx-auto mt-6 max-w-[310px] font-body text-xs leading-6 text-[var(--scene-muted-ink,rgba(255,255,255,0.60))]" data-i18n="openingIntro">We kindly ask for your prayers and blessings as we begin our new life together.</p>
                        </div>
                    </div>
                    <div class="absolute bottom-7 left-0 right-0 z-40 flex justify-center">
                        <svg class="h-5 w-5 text-[var(--ph-primary)] opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 4v16m0 0l-6-6m6 6l6-6"></path></svg>
                    </div>
                </section>
            </div>

            {{-- Quote --}}
            <div id="quote" class="relative w-full overflow-clip section-element-wrapper theme-section-shell theme-section-quote luxury-layout-split">
                <section class="quote-section quote-section--romantic quote-section--split relative isolate overflow-hidden has-custom-bg" style="padding: 54px 22px 66px;">
                    <div class="section-divider absolute left-0 w-full overflow-hidden leading-none z-[15] pointer-events-none bottom-0" aria-hidden="true"></div>
                    <div class="section-bg-layer isolate absolute inset-0 z-0 overflow-clip"><div class="absolute inset-0" style="background-color: rgb(58, 42, 34);"></div></div>
                    <div class="pointer-events-none absolute inset-0 bg-[rgba(var(--ph-background-rgb),0.42)]" aria-hidden="true"></div>
                    <div class="relative z-10 mx-auto grid gap-5 max-w-[380px]">
                        <div>
                            <div class="relative h-full overflow-hidden rounded-[12px] bg-[rgba(var(--ph-background-rgb),0.98)] px-7 py-9 shadow-[0_16px_44px_-30px_rgba(var(--ph-primary-rgb),0.38)]" data-scene-surface="true">
                                <div class="flex items-center justify-between gap-4">
                                    <div class="inline-flex items-center justify-center gap-3 text-[var(--ph-text-dark)]">
                                        <span class="font-accent text-[22px] leading-none text-[var(--ph-accent)]">{{ $groomInitial }}</span>
                                        <span class="font-heading text-[0.82em] leading-none opacity-60">&amp;</span>
                                        <span class="font-accent text-[22px] leading-none text-[var(--ph-accent)]">{{ $brideInitial }}</span>
                                    </div>
                                </div>
                                <div class="mt-8 space-y-7 text-left">
                                    <blockquote class="my-0 font-normal [text-wrap:pretty] [hyphens:auto] mr-auto max-w-[38ch] text-left font-heading text-[16px] leading-[1.85] tracking-normal">{!! nl2br(e($quoteText)) !!}</blockquote>
                                    @if($quoteSource)
                                    <div class="flex justify-start border-t border-[rgba(var(--ph-primary-rgb),0.16)] pt-4">
                                        <span class="font-body text-[11px] font-medium tracking-[0.06em]">{{ $quoteSource }}</span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            {{-- Couple --}}
            <div id="couple" class="relative w-full overflow-clip section-element-wrapper theme-section-shell theme-section-couple luxury-layout-overlay">
                <section class="couple-section couple-photo-style-modern-card relative overflow-hidden">
                    <div class="section-bg-layer isolate absolute inset-0 z-0 overflow-clip"><div class="absolute inset-0" style="background-color: rgb(243, 233, 220);"></div></div>
                    <div class="container relative z-[2] mx-auto px-6 py-20">
                        <div class="relative mx-auto max-w-4xl">
                            <div class="pointer-events-none absolute inset-0">
                                <div class="bg-[rgba(var(--ph-accent-rgb),0.05)] absolute left-1/4 top-20 h-32 w-32 rounded-full blur-3xl"></div>
                                <div class="bg-[rgba(var(--ph-primary-rgb),0.05)] absolute bottom-20 right-1/4 h-40 w-40 rounded-full blur-3xl"></div>
                            </div>
                            <div class="grid grid-cols-1 items-center gap-8">
                                <div class="relative text-center z-10">
                                    <div class="relative mx-auto mb-6">
                                        <div class="relative isolate mx-auto w-fit overflow-visible">
                                            <div class="relative z-[2] h-full w-full">
                                                <div class="relative transition-[border-radius,box-shadow,transform] duration-300 overflow-hidden couple-frame w-48 cursor-zoom-in">
                                                    <div class="relative h-full w-full overflow-hidden">
                                                        <button type="button" class="block h-full w-full" data-lightbox-src="{{ $invitation->groom_photo_url }}" aria-label="Perbesar foto {{ $groomName }}">
                                                            <img alt="{{ $groomName }}" class="h-full w-full object-cover transition-transform duration-500 hover:scale-105" loading="lazy" decoding="async" src="{{ $invitation->groom_photo_url }}">
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <h3 class="font-heading text-3xl">{{ $groomName }}</h3>
                                    <div class="mx-auto mb-4 mt-4 text-sm text-[var(--ph-text-dark)]">
                                        <p class="mb-0.5 tracking-wider opacity-70" data-i18n="sonOf">Son of</p>
                                        <p class="font-medium">{{ $invitation->groom_father ?: '-' }} <span>&amp;</span> {{ $invitation->groom_mother ?: '-' }}</p>
                                    </div>
                                    @if($groomInstagram)
                                    <div><a href="https://www.instagram.com/{{ $groomInstagram }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram {{ $groomInstagram }}" class="em-ig mx-auto mt-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line></svg></a></div>
                                    @endif
                                </div>
                                <div class="relative text-center z-20">
                                    <div class="relative mx-auto mb-6">
                                        <div class="relative isolate mx-auto w-fit overflow-visible">
                                            <div class="relative z-[2] h-full w-full">
                                                <div class="relative transition-[border-radius,box-shadow,transform] duration-300 overflow-hidden couple-frame w-48 cursor-zoom-in">
                                                    <div class="relative h-full w-full overflow-hidden">
                                                        <button type="button" class="block h-full w-full" data-lightbox-src="{{ $invitation->bride_photo_url }}" aria-label="Perbesar foto {{ $brideName }}">
                                                            <img alt="{{ $brideName }}" class="h-full w-full object-cover transition-transform duration-500 hover:scale-105" loading="lazy" decoding="async" src="{{ $invitation->bride_photo_url }}">
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <h3 class="font-heading text-3xl">{{ $brideName }}</h3>
                                    <div class="mx-auto mb-4 mt-4 text-sm text-[var(--ph-text-dark)]">
                                        <p class="mb-0.5 tracking-wider opacity-70" data-i18n="daughterOf">Daughter of</p>
                                        <p class="font-medium">{{ $invitation->bride_father ?: '-' }} <span>&amp;</span> {{ $invitation->bride_mother ?: '-' }}</p>
                                    </div>
                                    @if($brideInstagram)
                                    <div><a href="https://www.instagram.com/{{ $brideInstagram }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram {{ $brideInstagram }}" class="em-ig mx-auto mt-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line></svg></a></div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            {{-- Event --}}
            <div id="events" class="relative w-full overflow-clip section-element-wrapper theme-section-shell theme-section-event luxury-layout-arch-minimal">
                <section class="event-section relative overflow-hidden bg-[var(--ph-background)]" id="event">
                    <div class="section-divider absolute left-0 w-full overflow-hidden leading-none z-[15] pointer-events-none bottom-0" aria-hidden="true"></div>
                    <div class="section-bg-layer isolate absolute inset-0 z-0 overflow-clip"><div class="absolute inset-0" style="background-color: rgb(58, 42, 34);"></div></div>
                    <div class="event-container relative z-10 mx-auto max-w-lg">
                        <div class="mb-16 text-center">
                            <h2 class="font-heading section-title mb-6 text-4xl leading-tight drop-shadow-md md:text-5xl" data-i18n="saveTheDate">Save the Date</h2>
                            <p class="event-intro mx-auto max-w-md px-4 font-body text-sm font-normal italic leading-relaxed" data-i18n="eventIntro">Seeking the grace and blessing of Allah SWT, we invite you to attend our wedding:</p>
                        </div>
                        <div class="flex w-full flex-col gap-12">
                            @foreach($events as $event)
                            <div data-card-surface="event" data-card-key="{{ $event['slot'] }}" data-event-slot="{{ $event['slot'] }}" class="relative flex flex-col items-center overflow-hidden border border-[#D4AF37]/20 bg-white px-6 pb-12 pt-16 text-center shadow-none sm:px-10">
                                <div class="pointer-events-none absolute bottom-2 left-2 right-2 top-2 border border-[#D4AF37]/20" aria-hidden="true"></div>
                                <h3 class="font-accent relative z-10 mb-6 text-5xl text-[var(--ph-event-card-ink)] md:text-6xl">{{ $event['title'] }}</h3>
                                <p class="font-heading mb-2 text-xl font-medium uppercase tracking-[0.15em] text-[var(--ph-event-card-ink)]">{{ $event['date'] }}</p>
                                <p class="mb-6 font-body text-sm tracking-[0.2em] text-[rgba(var(--ph-primary-rgb),0.65)]">{{ $event['time'] }}</p>
                                <div class="mb-6 flex max-w-sm flex-col items-center">
                                    <p class="font-heading mb-3 text-lg font-medium uppercase tracking-widest text-[var(--ph-event-card-ink)]">{{ $event['venue'] }}</p>
                                    <p class="font-body text-sm leading-relaxed text-[color-mix(in_srgb,var(--ph-event-card-ink)_72%,transparent)]">{{ $event['address'] }}</p>
                                </div>
                                <a href="{{ $event['map'] }}" target="_blank" rel="noopener noreferrer" data-theme-button class="font-heading flex w-full max-w-[200px] items-center justify-center gap-2 rounded-full border border-[var(--ph-event-card-ink)] bg-transparent px-6 py-3 text-xs uppercase tracking-[0.2em] text-[var(--ph-event-card-ink)] transition-all hover:bg-[var(--ph-event-card-ink)] hover:text-white">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-5.6 7-12a7 7 0 1 0-14 0c0 6.4 7 12 7 12Z"></path><circle cx="12" cy="9" r="2.5"></circle></svg>
                                    <span>View Location</span>
                                </a>
                                <div class="mt-3 grid w-full max-w-sm grid-cols-2 gap-2">
                                    <a href="{{ $event['calendar'] }}" target="_blank" rel="noopener noreferrer" data-theme-button aria-label="Google Calendar {{ $event['title'] }}" class="inline-flex min-h-11 min-w-0 flex-1 items-center justify-center gap-2 rounded-full border border-[rgba(var(--ph-primary-rgb),0.18)] bg-[rgba(var(--ph-background-rgb),0.82)] px-3 py-2.5 font-body text-[0.68rem] font-semibold tracking-[0.03em] text-[var(--ph-primary)] shadow-sm backdrop-blur-sm transition duration-200 hover:-translate-y-0.5 hover:border-[rgba(var(--ph-accent-rgb),0.5)] hover:bg-[rgba(var(--ph-accent-rgb),0.1)]">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M16 3v4M8 3v4M3 11h18"></path></svg>
                                        <span class="hidden sm:inline">Google Calendar</span><span class="sm:hidden">Google</span>
                                    </a>
                                    <a href="{{ $event['ics'] }}" download="{{ $event['slot'] }}.ics" data-theme-button aria-label="Apple Calendar {{ $event['title'] }}" class="inline-flex min-h-11 min-w-0 flex-1 items-center justify-center gap-2 rounded-full border border-[rgba(var(--ph-primary-rgb),0.18)] bg-[rgba(var(--ph-background-rgb),0.82)] px-3 py-2.5 font-body text-[0.68rem] font-semibold tracking-[0.03em] text-[var(--ph-primary)] shadow-sm backdrop-blur-sm transition duration-200 hover:-translate-y-0.5 hover:border-[rgba(var(--ph-accent-rgb),0.5)] hover:bg-[rgba(var(--ph-accent-rgb),0.1)]">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.4 12.7c0-2.3 1.9-3.4 2-3.5-1.1-1.6-2.8-1.8-3.4-1.8-1.4-.1-2.7.8-3.4.8-.7 0-1.8-.8-3-.8-1.5 0-2.9.9-3.7 2.2-1.6 2.8-.4 6.9 1.2 9.1.8 1.1 1.7 2.3 2.9 2.3 1.2 0 1.6-.7 3-.7 1.4 0 1.8.7 3 .7 1.2 0 2-1.1 2.8-2.2.9-1.3 1.3-2.6 1.3-2.7-.1 0-2.7-1-2.7-3.4ZM14.3 5.7c.6-.7 1-1.7.9-2.7-.9 0-2 .6-2.6 1.3-.6.6-1.1 1.7-.9 2.7 1 0 2-.6 2.6-1.3Z"></path></svg>
                                        <span class="hidden sm:inline">Apple Calendar</span><span class="sm:hidden">Apple</span>
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </section>
            </div>

            {{-- Countdown --}}
            <div class="relative w-full overflow-clip section-element-wrapper theme-section-shell theme-section-countdown luxury-layout-editorial-clock">
                <div class="section-ornament-wrapper section-ornament-top-center" style="position:absolute;left:33%;width:34%;top:6px;pointer-events:none;z-index:1;">
                    <img class="em-sway" alt="" loading="lazy" decoding="async" src="{{ $callaSprig }}" style="display:block;width:100%;height:auto;object-fit:contain;transform-origin:12% 70%;">
                </div>
                <section class="relative min-h-[70vh] overflow-hidden py-20" id="countdown">
                    <div class="section-bg-layer isolate absolute inset-0 z-0 overflow-clip"><div class="absolute inset-0" style="background-color: rgb(243, 233, 220);"></div></div>
                    <div class="relative z-[2] mx-auto flex min-h-[52vh] w-full max-w-4xl items-center px-6">
                        <div class="relative mx-auto w-full text-center p-4 sm:p-8" data-countdown-layout="editorial-clock" data-countdown-target="{{ $countdownTarget?->toIso8601String() }}" style="color: var(--ph-text-dark); --countdown-surface: rgba(58, 42, 34, 0.92); --countdown-glass: rgba(58, 42, 34, 0.78); --countdown-subtle: rgba(176, 122, 79, 0.1); --countdown-border: rgba(176, 122, 79, 0.34);">
                            <div class="space-y-9">
                                <div class="mx-auto max-w-lg space-y-4">
                                    <p class="font-body text-[10px] font-semibold uppercase tracking-[0.28em] text-[var(--ph-accent)]" data-i18n="untilHappyDay">Until Our Happy Day</p>
                                    <h2 class="font-heading text-balance text-4xl leading-[1.06] sm:text-5xl">Hari Bahagia Telah Tiba</h2>
                                    <p class="text-pretty font-body text-sm leading-relaxed opacity-80" data-i18n="untilIDo">until we say I do</p>
                                </div>
                                <div data-countdown-timer class="mx-auto grid max-w-xl grid-cols-4 gap-2 sm:gap-3" aria-live="polite" @if(! $countdownTarget) hidden @endif>
                                    @foreach(['days' => 'Days', 'hours' => 'Hours', 'minutes' => 'Minutes', 'seconds' => 'Seconds'] as $unit => $label)
                                    <div data-countdown-unit class="em-clock-unit flex min-h-[84px] flex-col items-center justify-center rounded-[16px] border border-[var(--countdown-border)] bg-[var(--countdown-surface)] px-1 py-3 sm:min-h-[108px] sm:py-5">
                                        <span data-countdown-value="{{ $unit }}" class="font-heading block text-[clamp(1.55rem,6vw,2.65rem)] leading-none text-[var(--ph-primary-light)]">00</span>
                                        <span class="mt-2 block font-body text-[8px] font-semibold uppercase tracking-[0.2em] text-[rgba(251,245,236,0.72)] sm:text-[9px]" data-i18n="cd{{ ucfirst($unit) }}">{{ $label }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            {{-- Gallery --}}
            <div id="gallery" class="relative w-full overflow-clip section-element-wrapper theme-section-shell theme-section-gallery luxury-layout-single-featured">
                <section class="gallery-section relative overflow-hidden" data-gallery-layout="single-featured">
                    <div class="section-divider absolute left-0 w-full overflow-hidden leading-none z-[15] pointer-events-none bottom-0" aria-hidden="true"></div>
                    <div class="section-bg-layer isolate absolute inset-0 z-0 overflow-clip"><div class="absolute inset-0" style="background-color: rgb(58, 42, 34);"></div></div>
                    <div class="gallery-container text-center mb-12 relative z-[2]">
                        <h2 class="font-heading section-title" data-i18n="ourMoments">Our Moments</h2>
                        <p class="font-body section-desc gallery-description opacity-80" data-i18n="galleryDesc">Happy moments captured through the lens</p>
                    </div>
                    <div class="max-w-5xl mx-auto px-4 relative z-10 w-full flex flex-col md:flex-row gap-4 pb-8">
                        <div class="w-full md:w-2/3 aspect-[4/5] md:aspect-square rounded-2xl overflow-hidden relative shadow-none cursor-zoom-in group border-4 border-white/10" role="button" tabindex="0" aria-label="Perbesar foto unggulan" data-gallery-main>
                            <img alt="{{ $invitation->couple_title }}" loading="lazy" decoding="async" class="gallery-photo w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="{{ $gallery[0] }}">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-6 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <p class="text-white text-sm uppercase tracking-widest flex items-center gap-2 font-body">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m16.5 16.5 4 4M8 11h6M11 8v6"></path></svg>
                                    <span data-i18n="zoomIn">Zoom in</span>
                                </p>
                            </div>
                        </div>
                        @if(count($gallery) > 1)
                        <div class="w-full md:w-1/3 flex flex-row md:flex-col gap-3 overflow-x-auto md:overflow-y-auto no-scrollbar pb-4 md:pb-0 md:pr-2 md:max-h-[80vh] items-center md:items-start" data-gallery-thumbs>
                            @foreach($gallery as $index => $photo)
                            <button type="button" data-gallery-index="{{ $index }}" aria-label="Foto {{ $index + 1 }}" class="flex-shrink-0 w-24 h-24 md:w-full md:h-36 rounded-xl overflow-hidden transition-all duration-300 shadow-none {{ $index === 0 ? 'ring-2 ring-white scale-[1.02] opacity-100' : 'opacity-60 hover:opacity-100' }}">
                                <img alt="" loading="lazy" decoding="async" class="gallery-photo w-full h-full object-cover" src="{{ $photo }}">
                            </button>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </section>
            </div>

            {{-- Story --}}
            <div id="story" class="relative w-full overflow-clip section-element-wrapper theme-section-shell theme-section-story luxury-layout-visual-split">
                <section class="story-section story-section--clean relative overflow-hidden p-0">
                    <div class="relative z-[2] story-visual-container">
                        <div class="px-6 py-16 text-center">
                            <span class="section-eyebrow" data-i18n="ourJourney">Our Journey</span>
                            <h2 class="font-heading section-title" data-i18n="loveStory">Love Story</h2>
                            <p class="section-lede">{{ $invitation->love_story ?: 'Every meeting holds a story that brought us to this day.' }}</p>
                        </div>
                        <div class="timeline visual-split">
                            @forelse($storyItems as $milestone)
                            <div class="timeline-item">
                                <div class="timeline-image-col">
                                    <img loading="lazy" decoding="async" alt="Momen {{ $milestone['date'] ?? '' }}" class="timeline-image" src="{{ $milestone['photo'] ?? $invitation->cover_photo_url }}">
                                </div>
                                <div class="timeline-content-col">
                                    @if(! empty($milestone['date']))
                                    <div class="timeline-year font-heading">{{ $milestone['date'] }}</div>
                                    @endif
                                    @if(! empty($milestone['title']))
                                    <p class="mb-3 font-body text-[10px] font-semibold uppercase tracking-[0.2em] text-[rgba(var(--ph-primary-rgb),0.65)]">{{ $milestone['title'] }}</p>
                                    @endif
                                    <p class="timeline-desc font-body">{{ $milestone['description'] ?? '' }}</p>
                                </div>
                            </div>
                            @empty
                            <div class="timeline-item">
                                <div class="timeline-content-col"><p class="timeline-desc font-body">Our story is still being written.</p></div>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </section>
            </div>

            {{-- Gift --}}
            <div id="gift" class="relative w-full overflow-clip section-element-wrapper theme-section-shell theme-section-gift luxury-layout-minimal-list">
                <section class="gift-section gift-section--theme-surface relative overflow-hidden">
                    <div class="section-bg-layer isolate absolute inset-0 z-0 overflow-clip"><div class="absolute inset-0" style="background-color: rgb(243, 233, 220);"></div></div>
                    <div class="gift-container relative z-[2]">
                        <h2 class="font-heading gift-title" data-i18n="gift">Gift</h2>
                        <p class="font-body gift-desc" data-i18n="giftDesc">Should you wish to send us a token of love, you may do so through:</p>
                        @if(count($banks) > 0)
                        <div class="mx-auto flex w-full max-w-2xl flex-col gap-8">
                            <div class="contents">
                                @foreach($banks as $bank)
                                <div class="w-full min-w-0 flex flex-col items-center border-b border-[rgba(var(--ph-primary-rgb),0.2)] pb-8 text-center last:border-0" data-gift-card>
                                    <div class="mb-3 flex flex-col items-center justify-center gap-3">
                                        @if($bank['logo'])
                                        <span aria-hidden="true" class="inline-flex shrink-0 items-center justify-center bg-white/95 shadow-[0_0_0_1px_rgba(0,0,0,0.08),0_4px_14px_rgba(0,0,0,0.08)] h-16 w-28 overflow-hidden rounded-2xl px-4"><img alt="{{ $bank['name'] }}" loading="lazy" decoding="async" class="block h-auto w-auto object-contain max-h-11 max-w-24" src="{{ $bank['logo'] }}"></span>
                                        @endif
                                        <span class="font-heading text-balance text-2xl text-[var(--ph-accent)]">{{ $bank['name'] }}</span>
                                    </div>
                                    <div class="bank-details font-body space-y-1">
                                        <p class="text-sm tracking-wider uppercase opacity-80" data-i18n="accountNumber">Account Number</p>
                                        <p class="text-xl font-semibold tracking-wide">{{ $bank['number'] }}</p>
                                        <p class="bank-account-name mt-2"><span data-i18n="accountName">Account name</span> <strong>{{ $bank['owner'] }}</strong></p>
                                    </div>
                                    <div class="mt-4 flex flex-wrap items-center justify-center gap-2">
                                        <button type="button" data-copy-bank="{{ $bank['number'] }}" class="inline-flex min-h-11 cursor-pointer items-center justify-center gap-2 rounded-full border-2 border-[var(--ph-button-primary)] px-4 py-2 text-[var(--ph-button-primary)] transition hover:bg-[var(--ph-button-primary)] hover:text-[var(--ph-button-text)]"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="12" height="12" rx="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg><span data-i18n="copy">Copy</span></button>
                                        <a href="#rsvp" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-full border-2 border-[var(--ph-button-primary)] px-4 py-2 text-[var(--ph-button-primary)] transition hover:bg-[var(--ph-button-primary)] hover:text-[var(--ph-button-text)]"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.4 8.4 0 0 1-9 8.5 8.9 8.9 0 0 1-4-.9L3 21l1.7-4.1A8.4 8.4 0 0 1 12 3a8.4 8.4 0 0 1 9 8.5Z"></path></svg><span data-i18n="confirm">Konfirmasi</span></a>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <div class="gift-registry">
                            <div class="gift-registry-heading">
                                <h3 class="gift-registry-title" data-i18n="giftRegistry">Gift Registry</h3>
                                <p class="gift-registry-intro" data-i18n="giftRegistryIntro">If you would like to give a gift, pick one from this list so it does not match another guest's.</p>
                            </div>
                            <ul class="gift-registry-list">
                                <li class="gift-registry-item">
                                    <div class="gift-registry-summary">
                                        <div class="gift-registry-media"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="8" width="18" height="13" rx="2"></rect><path d="M12 8v13M3 12h18M7.5 8a2.5 2.5 0 1 1 0-5C10 3 12 8 12 8s2-5 4.5-5a2.5 2.5 0 1 1 0 5"></path></svg></div>
                                        <div class="gift-registry-body">
                                            <p class="gift-registry-name">Air fryer</p>
                                            <div class="gift-registry-meta"><p class="gift-registry-store"><img alt="" width="16" height="16" loading="lazy" decoding="async" src="{{ $shopee }}"><span>Shopee</span></p><p class="gift-registry-stock">1 left</p></div>
                                        </div>
                                    </div>
                                    <div class="mp-registry-actions"><button type="button" class="mp-registry-btn" data-static-registry data-i18n="pickGift">Pick this gift</button><a class="mp-registry-btn" href="https://shopee.co.id/" target="_blank" rel="noopener noreferrer nofollow" data-i18n="viewStore">View in store</a></div>
                                </li>
                                <li class="gift-registry-item">
                                    <div class="gift-registry-summary">
                                        <div class="gift-registry-media"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="8"></circle><circle cx="12" cy="12" r="3"></circle></svg></div>
                                        <div class="gift-registry-body">
                                            <p class="gift-registry-name">Set piring makan</p>
                                            <p class="gift-registry-price">Rp&nbsp;200.000</p>
                                            <div class="gift-registry-meta"><p class="gift-registry-store"><img alt="" width="16" height="16" loading="lazy" decoding="async" src="{{ $shopee }}"><span>Shopee</span></p></div>
                                            <p class="gift-registry-taken"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"></path></svg><span data-i18n="alreadyPicked">Already picked by another guest</span></p>
                                        </div>
                                    </div>
                                    <div class="mp-registry-actions"><a class="mp-registry-btn" href="https://shopee.co.id/" target="_blank" rel="noopener noreferrer nofollow" data-i18n="viewStore">View in store</a></div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </section>
            </div>

            {{-- Wishes & RSVP --}}
            <div class="relative w-full overflow-clip section-element-wrapper theme-section-shell theme-section-wishes luxury-layout-editorial-stack">
                <section class="wishes-section relative overflow-hidden" id="rsvp">
                    <div class="section-divider absolute left-0 w-full overflow-hidden leading-none z-[15] pointer-events-none bottom-0" aria-hidden="true"></div>
                    <div class="section-bg-layer isolate absolute inset-0 z-0 overflow-clip"><div class="absolute inset-0" style="background-color: rgb(58, 42, 34);"></div></div>
                    <div class="wishes-container wishes-layout-editorial-stack relative z-[2]">
                        <div class="wishes-header">
                            <div class="palembang-icon"><span class="atelier-ornament" aria-hidden="true"><span class="atelier-ornament__rule"></span><span class="atelier-ornament__mark"></span><span class="atelier-ornament__rule"></span></span></div>
                            <h2 class="font-heading section-title wishes-title" data-i18n="wishesRsvp">Wishes &amp; RSVP</h2>
                            <p class="font-body wishes-subtitle" data-i18n="wishesSubtitle">Leave a wish and let us know if you can join us.</p>
                        </div>
                        <div class="unified-rsvp rsvp-presentation-default grid min-w-0 gap-6">
                            @if(session('rsvp_success'))
                            <p class="rsvp-field-success">{{ session('rsvp_success') }}</p>
                            @endif
                            @if($errors->any())
                            <div class="rsvp-field-error">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
                            @endif
                            <form action="{{ route('invitation.rsvp', $invitation->invitation_code) }}" method="POST" class="wishes-form mw-form grid gap-4">
                                @csrf
                                <fieldset class="grid min-w-0 gap-4 border-0 p-0">
                                    <label class="grid gap-2"><span data-i18n="name">Name</span>
                                        <input type="text" name="name" required maxlength="100" class="wishes-input w-full min-h-11 rounded-md border border-current/25 bg-transparent px-3 py-2 text-base" value="{{ old('name', $guestName !== 'Tamu Undangan' ? $guestName : '') }}">
                                    </label>
                                    <label class="grid gap-2"><span data-i18n="phone">Phone</span>
                                        <input type="tel" name="phone" maxlength="20" class="wishes-input w-full min-h-11 rounded-md border border-current/25 bg-transparent px-3 py-2 text-base" value="{{ old('phone') }}" placeholder="WhatsApp number (optional)" data-i18n-placeholder="phonePlaceholder">
                                    </label>
                                    <label class="grid gap-2"><span>RSVP</span>
                                        <select name="rsvp_status" required class="wishes-input w-full min-h-11 rounded-md border border-current/25 bg-transparent px-3 py-2 text-base">
                                            <option value="" disabled {{ old('rsvp_status') ? '' : 'selected' }} data-i18n="selectAttendance">Select attendance</option>
                                            <option value="attending" {{ old('rsvp_status') === 'attending' ? 'selected' : '' }} data-i18n="attending">Attending</option>
                                            <option value="not_attending" {{ old('rsvp_status') === 'not_attending' ? 'selected' : '' }} data-i18n="notAttending">Not attending</option>
                                            <option value="maybe" {{ old('rsvp_status') === 'maybe' ? 'selected' : '' }} data-i18n="maybe">Not sure yet</option>
                                        </select>
                                    </label>
                                    <label class="grid gap-2"><span data-i18n="wishes">Wishes</span>
                                        <textarea name="message" maxlength="500" class="wishes-input w-full min-h-11 rounded-md border border-current/25 bg-transparent px-3 py-2 text-base min-h-28" placeholder="Tulis ucapan dan doa..." data-i18n-placeholder="wishPlaceholder">{{ old('message') }}</textarea>
                                    </label>
                                    <section class="voice-note voice-recorder" aria-label="Pesan suara RSVP">
                                        <div class="voice-recorder__header">
                                            <div class="voice-recorder__heading">
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="2" width="6" height="12" rx="3"></rect><path d="M5 10a7 7 0 0 0 14 0M12 17v5M8 22h8"></path></svg>
                                                <div><strong class="voice-note__title" data-i18n="voiceMessage">Voice message</strong><p class="voice-note__hint" data-i18n="voiceHint">Add a voice message, up to 1 minute.</p></div>
                                            </div>
                                            <button type="button" class="voice-note__button voice-note__button--outlined" data-static-voice data-i18n="record">Record</button>
                                        </div>
                                    </section>
                                    <div class="mp-sticker-wrap">
                                        <button type="button" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-full border border-[rgba(var(--ph-primary-rgb),0.3)] bg-[rgba(var(--ph-primary-rgb),0.06)] px-4 text-current shadow-sm backdrop-blur-sm transition hover:bg-[rgba(var(--ph-primary-rgb),0.12)]" data-sticker-toggle aria-expanded="false"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m14 4 6 6M4 14l6 6M21 3l-7 7M3 21l7-7"></path></svg><span data-i18n="chooseSticker">Choose a sticker</span></button>
                                        <div class="mp-sticker-panel" data-sticker-panel hidden>
                                            @foreach(['❤️','🥰','🎉','🙏','😍','✨'] as $sticker)
                                            <button type="button" data-sticker="{{ $sticker }}" aria-label="Sticker {{ $loop->iteration }}">{{ $sticker }}</button>
                                            @endforeach
                                        </div>
                                    </div>
                                    <input type="hidden" name="sticker" value="" data-sticker-input>
                                    <button type="submit" class="wishes-submit mw-primary-button min-h-11 rounded-md border border-current/30 px-5 py-3 disabled:opacity-60" data-i18n="sendRsvp">Send RSVP</button>
                                </fieldset>
                            </form>
                            <div class="wishes-list mw-wish-list grid gap-4" aria-live="polite">
                                @forelse($wishes as $wish)
                                <article class="wish-item mw-wish-card mp-wish-item">
                                    <div class="wish-content min-w-0 flex-1 text-left">
                                        <strong class="wish-name block break-words mp-wish-name">{{ $wish->guest_name }}</strong>
                                        <p class="mt-2 whitespace-pre-wrap break-words mp-wish-text">{{ $wish->message }}</p>
                                        <p class="mp-wish-time">{{ $wish->created_at?->format('d M Y') }}</p>
                                    </div>
                                </article>
                                @empty
                                @foreach($demoWishes as $wish)
                                <article class="wish-item mw-wish-card mp-wish-item">
                                    <div class="wish-content min-w-0 flex-1 text-left">
                                        <strong class="wish-name block break-words mp-wish-name">{{ $wish['name'] }}</strong>
                                        <p class="mt-2 whitespace-pre-wrap break-words mp-wish-text">{{ $wish['message'] }}</p>
                                    </div>
                                </article>
                                @endforeach
                                @if(count($demoWishes) === 0)
                                <p class="mp-wish-empty" data-i18n="wishEmpty">No wishes yet. Be the first to leave one.</p>
                                @endif
                                @endforelse
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            {{-- Turut mengundang --}}
            <div class="relative w-full overflow-clip section-element-wrapper theme-section-shell theme-section-turut-mengundang luxury-layout-elegant-list">
                <section class="turut-mengundang-section relative overflow-hidden py-16 px-6">
                    <div class="section-bg-layer isolate absolute inset-0 z-0 overflow-clip"><div class="absolute inset-0" style="background-color: rgb(243, 233, 220);"></div></div>
                    <div class="relative z-[2] mx-auto flex max-w-3xl flex-col items-center gap-10">
                        <div class="turut-mengundang-illustration text-[var(--ph-accent)]"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8.25" r="3.25"></circle><path d="M3.25 19.75v-.5a5.75 5.75 0 0 1 11.5 0v.5"></path><circle cx="16.75" cy="9.25" r="2.5"></circle><path d="M16.25 14a4.5 4.5 0 0 1 4.5 4.5v1.25"></path></svg></div>
                        <h2 class="section-title turut-mengundang-title font-heading text-center text-3xl font-bold text-[var(--ph-primary)]" data-i18n="togetherWith">Together With</h2>
                        <div class="flex w-full flex-col gap-8">
                            <div class="turut-mengundang-column flex flex-col gap-3">
                                <h3 class="section-subtitle turut-mengundang-side-title font-heading text-lg font-semibold uppercase tracking-wide text-[var(--ph-primary)]" data-i18n="groomsFamily">Groom's Family</h3>
                                <div class="flex flex-col gap-2"><div class="turut-mengundang-entry text-left"><p class="turut-mengundang-entry-name font-body text-base leading-snug text-[var(--ph-text-dark)]">{{ $invitation->groom_father ?: '-' }} <span class="turut-mengundang-relation text-[rgba(var(--ph-text-dark-rgb),0.60)]">&amp; {{ $invitation->groom_mother ?: '-' }}</span></p></div></div>
                            </div>
                            <span class="h-px w-full bg-[rgba(var(--ph-primary-rgb),0.15)]"></span>
                            <div class="turut-mengundang-column flex flex-col gap-3">
                                <h3 class="section-subtitle turut-mengundang-side-title font-heading text-lg font-semibold uppercase tracking-wide text-[var(--ph-primary)]" data-i18n="bridesFamily">Bride's Family</h3>
                                <div class="flex flex-col gap-2"><div class="turut-mengundang-entry text-left"><p class="turut-mengundang-entry-name font-body text-base leading-snug text-[var(--ph-text-dark)]">{{ $invitation->bride_father ?: '-' }} <span class="turut-mengundang-relation text-[rgba(var(--ph-text-dark-rgb),0.60)]">&amp; {{ $invitation->bride_mother ?: '-' }}</span></p></div></div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            {{-- Closing --}}
            <div class="relative w-full overflow-clip section-element-wrapper theme-section-shell theme-section-closing luxury-layout-photo-finale">
                <div class="section-ornament-wrapper section-ornament-top-left" style="position:absolute;left:0;width:62%;top:0;pointer-events:none;z-index:1;"><img class="em-sway" alt="" loading="lazy" decoding="async" src="{{ $callaCorner }}" style="display:block;width:100%;height:auto;transform-origin:0 0;"></div>
                <section class="closing-section relative w-full min-h-screen flex flex-col items-center justify-center overflow-hidden py-24">
                    <div class="section-bg-layer isolate absolute inset-0 z-0 overflow-clip">
                        <div class="absolute inset-0 h-full w-full"><div class="absolute inset-0" style="background-image:url('{{ $invitation->cover_photo_url }}');background-size:cover;background-position:center top;background-repeat:no-repeat;background-color:rgb(58,42,34);"></div></div>
                        <div aria-hidden="true" class="absolute inset-0 pointer-events-none" style="background:linear-gradient(180deg, rgba(23,18,15,.12) 0%, rgba(23,18,15,.45) 45%, rgba(23,18,15,.92) 100%);"></div>
                    </div>
                    <div class="relative z-20 w-full max-w-lg mx-auto px-8 flex-1 flex flex-col items-start text-left justify-end pb-16">
                        <p class="font-heading uppercase font-medium text-[var(--ph-accent)] drop-shadow-[0_2px_14px_rgba(0,0,0,0.5)] text-[10px] tracking-[0.3em]" data-i18n="closingThanks">Thank you so much for your kindness, prayers and blessings.</p>
                        <div class="my-4"><div class="flex items-center gap-3 justify-start"><span class="font-script font-light text-5xl md:text-6xl text-white drop-shadow-[0_2px_14px_rgba(0,0,0,0.5)]">{{ $groomInitial }}</span><span class="font-script text-3xl md:text-4xl text-[var(--ph-accent)] font-light">&amp;</span><span class="font-script font-light text-5xl md:text-6xl text-white drop-shadow-[0_2px_14px_rgba(0,0,0,0.5)]">{{ $brideInitial }}</span></div></div>
                        <div class="mb-7"><p class="font-body font-light leading-relaxed text-white/75 drop-shadow-[0_2px_14px_rgba(0,0,0,0.5)] max-w-xs text-[13px] tracking-wide" data-i18n="closingBody">It would be an honor and a joy for us if you could attend and give your blessing to the couple.</p></div>
                        <div class="flex flex-col gap-2.5 items-start">
                            <p class="font-heading text-[8px] tracking-[0.35em] uppercase text-white/65" data-i18n="crafted">Crafted with ❤️ by</p>
                            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="font-heading text-lg tracking-[0.18em] text-white opacity-80 transition-opacity hover:opacity-100">WEDDINTATION</a>
                        </div>
                    </div>
                </section>
            </div>
        </div>

        {{-- Floating controls --}}
        <div role="group" aria-label="Invitation controls" class="fixed z-[999] flex flex-col items-center gap-2 antialiased" style="--control-surface:#3A2A22; --control-ink:#FBF5EC; --control-accent:#C79A5B; bottom:max(1rem, env(safe-area-inset-bottom)); right:max(1rem, env(safe-area-inset-right));">
            <button type="button" id="emQr" class="mp-fab" aria-label="QR undangan" title="QR undangan"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect><path d="M14 14h3v3h-3zM20 14v.01M14 20v.01M20 20v.01M17 20h.01"></path></svg></button>
            <button type="button" id="emLang" class="mp-fab" aria-label="Switch language" title="Switch language"><span>ID</span></button>
            <span class="inveet-music">
                <button type="button" id="emMusic" class="inveet-music-btn" aria-label="Play music" aria-pressed="false">
                    <span class="inveet-music__glyph inveet-music__glyph--play" aria-hidden="true"><svg class="inveet-music__play" viewBox="0 0 24 24"><path d="M8 5.6v12.8c0 .8.9 1.3 1.6.9l10-6.4c.6-.4.6-1.3 0-1.7l-10-6.4c-.7-.5-1.6 0-1.6.8Z"></path></svg></span>
                    <span class="inveet-music__glyph inveet-music__glyph--bars" aria-hidden="true"><span class="inveet-music__bars"><span class="inveet-music__bar"></span><span class="inveet-music__bar"></span><span class="inveet-music__bar"></span><span class="inveet-music__bar"></span></span></span>
                </button>
            </span>
        </div>
    </div>
</div></div>

<dialog id="emLightbox" class="gallery-lightbox">
    <button type="button" class="gallery-close" data-lightbox-close aria-label="Tutup">&times;</button>
    <img alt="" data-lightbox-img>
</dialog>

{{-- QR static modal --}}
<div class="iqr-overlay" id="emQrModal" hidden style="--iqr-bg:#F3E9DC; --iqr-text:#3A2A22; --iqr-primary:#4A3428; --iqr-primary-rgb:74,52,40; --iqr-accent:#B07A4F; --iqr-accent-rgb:176,122,79; --iqr-text-rgb:58,42,34;">
    <div class="iqr-sheet" role="dialog" aria-modal="true" aria-labelledby="emQrTitle">
        <div class="iqr-handle"></div>
        <button type="button" class="iqr-close" data-qr-close aria-label="Tutup">&times;</button>
        <div class="iqr-body">
            <div class="iqr-header">
                <span class="iqr-eyebrow">Weddintation</span>
                <h2 class="iqr-title" id="emQrTitle">QR Undangan</h2>
                <p class="iqr-subtitle">Scan untuk membuka undangan di perangkat lain.</p>
            </div>
            <div class="iqr-qr-zone">
                <div class="iqr-qr-frame">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=240x240&margin=8&color=3A2A22&bgcolor=FFFFFF&data={{ rawurlencode(url()->current()) }}" alt="QR undangan {{ $invitation->couple_title }}" width="240" height="240" loading="lazy" decoding="async" onerror="this.style.display='none';this.nextElementSibling.hidden=false;">
                    <p hidden class="p-4 text-sm">QR tidak dapat dimuat. Buka tautan undangan langsung.</p>
                </div>
            </div>
            <div class="iqr-guest"><span class="iqr-guest-label">Kepada</span><span class="iqr-guest-name">{{ $guestName }}</span></div>
            <div class="iqr-meta">
                <div class="iqr-meta-row"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M16 3v4M8 3v4M3 11h18"></path></svg><div class="iqr-meta-event"><span class="iqr-meta-event-name">{{ $invitation->couple_title }}</span><span class="iqr-meta-event-detail">{{ $weddingDateEnglish }}</span></div></div>
                <div class="iqr-meta-row"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M12 21s7-5.6 7-12a7 7 0 1 0-14 0c0 6.4 7 12 7 12Z"></path><circle cx="12" cy="9" r="2.5"></circle></svg><div class="iqr-meta-event"><span class="iqr-meta-event-name">{{ $venueName }}</span><span class="iqr-meta-event-detail">{{ $venueAddress }}</span></div></div>
            </div>
        </div>
        <div class="iqr-footer"><span class="font-heading text-xs tracking-[0.25em] text-[var(--ph-accent-dark)]">WEDDINTATION</span></div>
    </div>
</div>

<div id="emToast" class="mp-toast" role="status" aria-live="polite"></div>
<audio id="emSong" src="{{ $musicUrl }}" preload="auto" loop></audio>
<script src="{{ asset('assets/themes/elegant-minimalist/js/theme.js') }}"></script>
@include('invitation-templates.partials.quick-nav')
</body>
</html>
