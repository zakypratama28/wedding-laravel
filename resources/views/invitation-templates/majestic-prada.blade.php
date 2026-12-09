@php
    $guestName = $guestName ?? request('to', request('guest', 'Tamu Undangan'));
    $brideName = $invitation->bride_name ?? 'Mempelai Wanita';
    $groomName = $invitation->groom_name ?? 'Mempelai Pria';
    $brideInitial = mb_strtoupper(mb_substr(trim($brideName), 0, 1));
    $groomInitial = mb_strtoupper(mb_substr(trim($groomName), 0, 1));
    $brideFather = $invitation->bride_father ?: '-';
    $brideMother = $invitation->bride_mother ?: '-';
    $groomFather = $invitation->groom_father ?: '-';
    $groomMother = $invitation->groom_mother ?: '-';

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

    $quoteText = $invitation->opening_quote ?: 'Dan di antara tanda-tanda kekuasaan-Nya diciptakan-Nya untukmu pasangan hidup dari jenismu sendiri supaya kamu dapat ketenangan hati dan dijadikannya kasih sayang di antara kamu. Sesungguhnya yang demikian menjadi tanda-tanda kebesaran-Nya bagi orang-orang yang berpikir.';
    $quoteSource = $invitation->opening_quote ? null : 'QS. Ar-Rum: 21';

    $storyItems = $invitation->love_story_milestones ?? [];
    if (! is_array($storyItems)) $storyItems = [];
    if (count($storyItems) === 0 && $invitation->love_story) {
        $storyItems[] = ['date' => '', 'title' => 'Our Story', 'description' => $invitation->love_story, 'photo' => $invitation->cover_photo_url];
    }
    $gallery = array_slice($invitation->gallery_photo_urls ?? [], 0, 6);
    if (count($gallery) === 0) $gallery = [$invitation->cover_photo_url];

    $bankLogo = function (?string $name): ?string {
        $name = strtolower($name ?? '');
        if (str_contains($name, 'bca')) return asset('assets/themes/majestic-prada/img/bca.png');
        if (str_contains($name, 'bri')) return asset('assets/themes/majestic-prada/img/bri.webp');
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

    $scene = asset('assets/themes/majestic-prada/scenes/scene-lacquer-v1.webp');
    $pendopo = asset('assets/themes/majestic-prada/scenes/scene-pendopo-v1.webp');
    $leftPanel = asset('assets/themes/majestic-prada/majestic-prada-left-panel-v2.webp');
    $frameArch = asset('assets/themes/majestic-prada/frames/frame-arch-v1.webp');
    $door = asset('assets/themes/majestic-prada/frames/door-top-v1.webp');
    $ronce = asset('assets/themes/majestic-prada/ornaments/ronce-melati-v1.webp');
    $kala = asset('assets/themes/majestic-prada/ornaments/kala-crest-v1.webp');
    $kantil = asset('assets/themes/majestic-prada/ornaments/kantil-cluster-v1.webp');
    $payung = asset('assets/themes/majestic-prada/ornaments/payung-agung-v1.webp');
    $gunungan = asset('assets/themes/majestic-prada/ornaments/gunungan-v1.webp');
    $shopee = asset('assets/themes/majestic-prada/img/shopee.png');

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
    <title>{{ $invitation->couple_title }} — Majestic Prada</title>
    <meta name="description" content="{{ $invitation->couple_title }} — Wedding Invitation">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Gilda+Display&family=Italianno&family=Jost:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/themes/majestic-prada/css/invitation-Cl2OTLl5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/majestic-prada/css/InvitationLocaleContext-CpSbzfkl.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/majestic-prada/css/WeddingHashtag-sRKpH_59.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/majestic-prada/css/seamlessBackground-DGyS66Kf.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/majestic-prada/css/VoiceOfUsProvider-DxCK8ans.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/majestic-prada/css/PendapaAgenda-dVzGhRip.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/majestic-prada/css/GalleryPhoto-Cd1FAbB5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/majestic-prada/css/styles-Dli5xzwu.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/majestic-prada/css/counter-rOdrPpVU.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/majestic-prada/css/GiftRegistryList-mcyNVjZb.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/majestic-prada/css/VoiceNotePlayer-CKQqEMkV.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/majestic-prada/css/InteractiveStoryLayouts-TSP3VPZv.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/majestic-prada/css/PhotoboothScene-BxP63BS9.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/majestic-prada/css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/majestic-prada/css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/majestic-prada/css/theme.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/majestic-prada/css/idle.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/majestic-prada/css/music.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/majestic-prada/css/rsvp.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/majestic-prada/css/qr.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/majestic-prada/css/wish-placeholder.css') }}">
    <style>
        html { scroll-behavior: smooth; }
        body { margin: 0; padding: 0; }
        body.locked { overflow: hidden; }
        .section-element-wrapper { opacity: 1 !important; transform: none !important; }
        .theme-section-cover .cover-copy { transition: opacity .35s ease; }
        .theme-section-cover [data-cover-door] { will-change: transform; }
        .theme-section-cover.cover-exiting [data-cover-door='left'] { transform: translateX(-108%) !important; transition: transform 1.15s cubic-bezier(.72,0,.28,1); }
        .theme-section-cover.cover-exiting [data-cover-door='right'] { transform: translateX(108%) !important; transition: transform 1.15s cubic-bezier(.72,0,.28,1); }
        .theme-section-cover.cover-exiting .cover-copy { opacity: 0; }
        .theme-section-cover.cover-exiting [data-cover-fade] { opacity: 0; transition: opacity .45s ease; }
        .theme-section-cover.is-done { display: none !important; }
        .right-panel:not(.cover-active) > .theme-section-cover { height: 100dvh; overflow: hidden; pointer-events: none; }
        .mp-ig { display: inline-flex; height: 2.35rem; width: 2.35rem; align-items: center; justify-content: center; border-radius: 999px; border: 1px solid rgba(201,164,76,.42); background: rgba(201,164,76,.08); color: var(--ph-accent); transition: .2s ease; }
        .mp-ig:hover { background: rgba(201,164,76,.18); color: var(--ph-button-primary-hover); transform: translateY(-2px); }
        .mp-fab { display: inline-flex; height: 44px; width: 44px; align-items: center; justify-content: center; border-radius: 999px; border: 0; cursor: pointer; background: color-mix(in srgb, var(--ph-text-dark) 74%, transparent); color: #0F1D1A; box-shadow: inset 0 0 0 1px rgba(15,29,26,.22), 0 6px 16px -6px rgba(0,0,0,.35); transition: transform .16s ease, background-color .16s ease; }
        .mp-fab:hover { transform: scale(1.05); }
        .mp-fab:active { transform: scale(.92); }
        .mp-fab span { font: 700 9px/1 Jost, sans-serif; letter-spacing: .08em; }
        .mp-toast { position: fixed; left: 50%; bottom: 22px; z-index: 12000; transform: translate(-50%, 12px); opacity: 0; pointer-events: none; max-width: calc(100vw - 32px); border: 1px solid rgba(201,164,76,.35); border-radius: 999px; background: rgba(15,29,26,.96); color: var(--ph-text-dark); padding: 10px 18px; font: 500 13px/1.4 Jost, sans-serif; text-align: center; box-shadow: 0 14px 40px rgba(0,0,0,.35); transition: opacity .2s ease, transform .2s ease; }
        .mp-toast.is-visible { opacity: 1; transform: translate(-50%, 0); }
        .mp-wish-item { padding: 1rem 1.15rem; border: 1px solid rgba(201,164,76,.22); border-radius: 10px; background: rgba(12,15,14,.42); }
        .mp-wish-name { margin: 0 0 .35rem; font-family: var(--ph-heading-font), serif; font-size: 1.05rem; color: var(--ph-primary); }
        .mp-wish-text { margin: 0; line-height: 1.7; color: var(--ph-text-dark); overflow-wrap: anywhere; }
        .mp-wish-time, .mp-wish-empty { margin: .35rem 0 0; color: var(--ph-secondary); font-size: .8rem; opacity: .72; }
        .rsvp-field-success { padding: .8rem 1rem; border-radius: 8px; background: #e8f5e9; color: #1b5e20; }
        .rsvp-field-error { padding: .8rem 1rem; border-radius: 8px; background: #fdecea; color: #b71c1c; }
        .rsvp-field-error p { margin: .2rem 0; }
        .mp-sticker-wrap { position: relative; }
        .mp-sticker-panel { position: absolute; left: 0; bottom: calc(100% + 8px); z-index: 20; display: flex; gap: 6px; padding: 8px; border: 1px solid rgba(201,164,76,.3); border-radius: 14px; background: var(--ph-background-alt); box-shadow: 0 16px 40px rgba(0,0,0,.4); }
        .mp-sticker-panel[hidden] { display: none; }
        .mp-sticker-panel button { display: inline-flex; height: 38px; width: 38px; align-items: center; justify-content: center; border: 0; border-radius: 999px; background: transparent; font-size: 20px; cursor: pointer; }
        .mp-sticker-panel button:hover, .mp-sticker-panel button.is-selected { background: rgba(201,164,76,.2); }
        .gallery-lightbox { position: fixed; inset: 0; margin: auto; width: min(94vw, 760px); max-height: 92vh; padding: 0; border: 0; border-radius: 12px; background: transparent; }
        .gallery-lightbox::backdrop { background: rgba(0,0,0,.9); }
        .gallery-lightbox img { display: block; width: 100%; max-height: 86vh; object-fit: contain; border-radius: 12px; }
        .gallery-lightbox .gallery-close { position: fixed; top: 14px; right: 14px; width: 42px; height: 42px; border: 1px solid rgba(255,255,255,.5); border-radius: 50%; background: rgba(0,0,0,.45); color: #fff; font-size: 26px; line-height: 1; cursor: pointer; }
        .mp-modal { position: fixed; inset: 0; z-index: 10001; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(6,10,9,.86); }
        .mp-modal[hidden] { display: none; }
        .mp-modal-sheet { position: relative; width: 100%; max-width: 430px; max-height: 92dvh; overflow: auto; border: 1px solid rgba(201,164,76,.3); border-radius: 18px; background: var(--ph-background-alt); color: var(--ph-text-dark); padding: 22px; text-align: center; box-shadow: 0 30px 90px rgba(0,0,0,.5); }
        .mp-modal-close { position: absolute; top: 10px; right: 10px; display: inline-flex; height: 38px; width: 38px; align-items: center; justify-content: center; border: 1px solid rgba(201,164,76,.3); border-radius: 50%; background: transparent; color: var(--ph-text-dark); font-size: 22px; cursor: pointer; }
        .mp-photo-strip { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; padding: 12px; border: 6px solid #0C0F0E; background: #0C0F0E; box-shadow: 0 0 0 1px rgba(201,164,76,.35); }
        .mp-photo-strip img { aspect-ratio: 1; width: 100%; object-fit: cover; }
        .mp-photo-note { margin: 12px 0 0; color: var(--ph-secondary); font-size: 12px; opacity: .75; }
        .mp-registry-actions { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 12px; }
        .mp-registry-btn { display: inline-flex; min-height: 40px; align-items: center; justify-content: center; border: 1px solid rgba(201,164,76,.4); border-radius: 999px; background: transparent; color: var(--ph-accent); padding: 8px 16px; font: 600 12px/1.3 Jost, sans-serif; cursor: pointer; }
        .mp-registry-btn:hover { background: rgba(201,164,76,.12); }
        .mp-registry-btn[disabled] { opacity: .48; cursor: default; }
        .iqr-overlay[hidden] { display: none; }
        @keyframes mpSway { from { transform: rotate(-1.2deg); } to { transform: rotate(1.2deg); } }
        @media (max-width: 768px) {
            .mp-fab { height: 40px; width: 40px; }
            [role="group"][aria-label="Invitation controls"] { top: calc(12px + env(safe-area-inset-top)); bottom: auto !important; right: 12px !important; flex-direction: row; }
        }
    </style>
</head>
<body class="font-sans antialiased locked">
<noscript><style>body.locked { overflow: auto; }.theme-section-cover { display: none !important; }</style></noscript>
<div class="invitation-motion-scope" style="display: contents;"><div class="contents" data-visual-treatment-active="false" data-visual-treatment-preset="none" style="--visual-treatment-filter: none; --visual-treatment-overlay: transparent;">
<div class="majestic-prada-theme theme-wrapper"><div class="main-wrapper ">
    <aside class="left-panel" data-left-panel-background="theme" data-left-panel-text-color="theme">
        <div aria-hidden="true" class="left-panel-media" data-left-panel-media="" style="background-image: url(&quot;{{ $leftPanel }}&quot;);"></div>
        <div aria-hidden="true" class="left-panel-overlay absolute inset-0 z-0 pointer-events-none" style="background-color: rgba(12, 15, 14, 0.3);"></div>
        <div class="left-panel-content" style="--left-reading-surface: transparent; --left-reading-border: transparent; --left-reading-blur: none; opacity: 1;">
            <p class="font-script left-subtitle" style="font-size: clamp(1rem, 2cqw, 1.3rem); color: rgb(246, 239, 223); opacity: 1; transform: none;">Wedding</p>
            <h2 class="font-heading left-title" style="font-size: clamp(1.3rem, 3.25cqw, 1.95rem); font-weight: 700; text-transform: uppercase; color: rgb(246, 239, 223); opacity: 1; transform: none;">{{ $groomName }} &amp; {{ $brideName }}</h2>
            <p class="font-body left-date" style="font-size: clamp(0.7rem, 1cqw, 0.85rem); font-weight: 500; color: rgb(246, 239, 223); margin-top: 1rem; opacity: 1; transform: none;">{{ $weddingDateEnglish }}</p>
        </div>
    </aside>

    <div class="right-panel bg-[var(--ph-background)] cover-active" data-cover-transition="garden-gate">
        <div data-design-layer-active="true" data-section-background-origin="none" class="absolute inset-0 z-10 min-h-screen theme-section-shell theme-section-cover luxury-layout-arch-portrait">
            <section data-cover-entrance-sequence="layered-cover-v1" class="cover-section relative min-h-[100dvh] w-full overflow-x-hidden overflow-y-auto bg-[var(--ph-background)]">
                <div class="absolute inset-0 z-0" data-cover-background-type="color" style="background: center center / cover no-repeat scroll rgb(15, 29, 26);"></div>
                <div data-cover-layout="arch-portrait" class="cover-copy relative z-20 mx-auto flex min-h-[100dvh] w-full max-w-[520px] flex-col items-center justify-center px-6 py-14 text-center">
                    <p data-opening-part="subtitle" data-cover-fade class="font-body text-[11px] font-semibold uppercase tracking-[0.38em] text-[rgba(var(--ph-primary-rgb),0.75)]">Wedding</p>
                    <div class="mt-9 w-full" data-opening-part="names">
                        <h1 class="w-full max-w-full whitespace-normal font-script text-[clamp(1.7rem,6.8cqw,3rem)] leading-tight text-[var(--ph-primary)] [word-break:normal]">
                            <span data-unbroken-text-boundary="true">{{ $groomName }}</span>
                            <span class="mx-2 font-subheading italic text-[var(--ph-accent)]">&amp;</span>
                            <span data-unbroken-text-boundary="true">{{ $brideName }}</span>
                        </h1>
                    </div>
                    <div class="mt-7" data-opening-part="date">
                        <div class="flex items-center justify-center gap-4">
                            <span data-cover-date-rule="true" aria-hidden="true" class="h-px w-10 bg-[rgba(var(--ph-primary-rgb),0.3)]"></span>
                            <p class="font-body text-[11px] font-bold uppercase tracking-[0.26em] text-[rgba(var(--ph-primary-rgb),0.8)]">{{ $weddingDateEnglish }}</p>
                            <span data-cover-date-rule="true" aria-hidden="true" class="h-px w-10 bg-[rgba(var(--ph-primary-rgb),0.3)]"></span>
                        </div>
                    </div>
                    <div class="mt-6 w-full" data-opening-part="guest" data-cover-fade>
                        <p class="font-body text-[9px] font-semibold uppercase tracking-[0.32em] text-[rgba(var(--ph-primary-rgb),0.7)]">Kepada</p>
                        <h3 data-guest-name class="mt-1 font-script text-[clamp(1.35rem,5.4cqw,1.9rem)] leading-tight text-[var(--ph-accent)]">{{ $guestName }}</h3>
                    </div>
                    <div class="mt-9 flex w-full flex-col items-center gap-6" data-cover-fade>
                        <button data-theme-button="true" data-invitation-open="true" id="mpOpen" type="button" class="group relative z-30 inline-flex min-h-[48px] cursor-pointer items-center justify-center gap-3 overflow-hidden rounded-full px-7 py-3 text-[11px] font-bold uppercase tracking-[0.22em] transition-[color,background-color,border-color,box-shadow,opacity,transform] duration-300 bg-[var(--ph-button-primary)] text-[var(--ph-button-text)] shadow-none ring-1 ring-white/20 hover:shadow-none">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 shrink-0 transition-transform duration-300 group-hover:-translate-y-0.5" aria-hidden="true"><rect x="2.75" y="5" width="18.5" height="14" rx="2.25"></rect><path d="M3.4 6.4 7.7 9.7M20.6 6.4l-4.3 3.3"></path></svg>
                            <span class="whitespace-nowrap" data-i18n="openInvitation">Open Invitation</span>
                        </button>
                    </div>
                </div>

                <div class="section-ornament-wrapper section-ornament-center" data-cover-door="left" data-layer-id="ornament:center:cover-door-left" style="position: absolute; left: 0%; width: 50%; height: auto; top: 0; bottom: 0; pointer-events: none; transform: var(--orn-transform-base); z-index: 1; display: block;">
                    <div style="position: relative; width: 100%; height: 100%;"><img alt="" loading="eager" fetchpriority="high" decoding="async" src="{{ $door }}" style="display: block; width: 100%; height: 100%; object-fit: cover;"></div>
                </div>
                <div class="section-ornament-wrapper section-ornament-center" data-cover-door="right" data-layer-id="ornament:center:cover-door-right" style="position: absolute; left: 50%; width: 50%; height: auto; top: 0; bottom: 0; pointer-events: none; transform: var(--orn-transform-base); z-index: 1; display: block;">
                    <div style="position: relative; width: 100%; height: 100%;"><img alt="" loading="eager" fetchpriority="high" decoding="async" src="{{ $door }}" style="display: block; width: 100%; height: 100%; object-fit: cover;"></div>
                </div>
                <div class="section-ornament-wrapper section-ornament-top-center" data-cover-fade data-layer-id="ornament:top-center:cover-gunungan" style="position: absolute; left: 35%; width: 30%; height: auto; top: 96px; pointer-events: none; z-index: 1; display: block;">
                    <img alt="" loading="lazy" decoding="async" src="{{ $gunungan }}" style="display: block; width: 100%; height: auto;">
                </div>
                <div class="section-ornament-wrapper section-ornament-bottom-left" data-cover-fade data-layer-id="ornament:bottom-left:cover-payung-left" style="position: absolute; left: -12%; width: 32%; height: auto; bottom: -4px; pointer-events: none; z-index: 1; display: block;">
                    <img alt="" loading="lazy" decoding="async" src="{{ $payung }}" style="display: block; width: 100%; height: auto;">
                </div>
                <div class="section-ornament-wrapper section-ornament-bottom-right" data-cover-fade data-layer-id="ornament:bottom-right:cover-payung-right" style="position: absolute; left: 80%; width: 32%; height: auto; bottom: -4px; pointer-events: none; z-index: 1; display: block;">
                    <img alt="" loading="lazy" decoding="async" src="{{ $payung }}" style="display: block; width: 100%; height: auto;">
                </div>
            </section>
        </div>

        <div class="sections-wrapper" data-design-layer-active="true">
            {{-- Opening --}}
            <div id="home" class="relative w-full overflow-clip section-element-wrapper theme-section-shell theme-section-opening luxury-layout-arch-portrait">
                <div class="section-ornament-wrapper section-ornament-top-left" style="position:absolute;left:2%;width:13%;top:-10px;pointer-events:none;z-index:1;"><img alt="" loading="lazy" decoding="async" src="{{ $ronce }}" style="display:block;width:100%;height:auto;animation:mpSway 7s ease-in-out infinite alternate;transform-origin:50% 0;"></div>
                <div class="section-ornament-wrapper section-ornament-top-right" style="position:absolute;left:85%;width:13%;top:-10px;pointer-events:none;z-index:1;"><img alt="" loading="lazy" decoding="async" src="{{ $ronce }}" style="display:block;width:100%;height:auto;animation:mpSway 7s ease-in-out infinite alternate-reverse;transform-origin:50% 0;"></div>
                <section class="opening-section relative min-h-[var(--opening-min-height,100dvh)] overflow-hidden" style="background-color: var(--ph-background); padding: clamp(64px, 9vh, 96px) 20px;">
                    <div class="absolute inset-0 h-full w-full"><div class="absolute inset-0" style="background-image:url('{{ $scene }}'); background-size:cover; background-position:center; background-repeat:no-repeat;"></div></div>
                    <div class="relative z-10 mx-auto flex min-h-[calc(var(--opening-min-height,100dvh)_-_128px)] w-full flex-col justify-center max-w-[520px]">
                        <div class="mx-auto flex max-w-[460px] flex-col items-center text-center">
                            <p class="max-w-[340px] font-body text-sm leading-7 text-[rgba(var(--ph-text-dark-rgb),0.7)]" data-i18n="openingIntro">We kindly ask for your prayers and blessings as we begin our new life together.</p>
                            <div data-opening-slot="true" data-opening-photo="true">
                                <div class="relative isolate mx-auto w-fit overflow-visible mt-8" data-framed-photo-shell="opening">
                                    <div class="relative z-0">
                                        <div class="mx-auto h-[clamp(240px,58cqw,330px)] w-[clamp(180px,44cqw,250px)] overflow-hidden rounded-t-[999px] rounded-b-xl border border-[rgba(var(--ph-primary-rgb),0.35)] bg-[var(--ph-background)] shadow-none">
                                            <div class="h-full w-full"><img alt="{{ $invitation->couple_title }}" class="h-full w-full object-cover" src="{{ $invitation->cover_photo_url }}"></div>
                                        </div>
                                    </div>
                                    <div class="section-ornament-wrapper section-ornament-photo-frame" style="position:absolute;left:-29.83%;width:159.66%;top:calc(50% + 0px);transform:translateY(-50%);pointer-events:none;z-index:1;display:block;">
                                        <img alt="" loading="lazy" decoding="async" src="{{ $frameArch }}" style="display:block;width:100%;height:auto;">
                                    </div>
                                </div>
                            </div>
                            <h2 class="mt-9 font-script text-[clamp(1.7rem,6.8cqw,3rem)] leading-tight text-[var(--ph-primary)]">
                                <span>{{ $groomName }}</span>
                                <span class="mx-2 font-subheading italic text-[var(--ph-accent)]">&amp;</span>
                                <span>{{ $brideName }}</span>
                            </h2>
                            <div class="mt-7">
                                <p class="font-body text-[11px] font-bold uppercase tracking-[0.25em] text-[rgba(var(--ph-primary-rgb),0.75)]">{{ $weddingDateEnglish }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="absolute bottom-7 left-0 right-0 z-40 flex justify-center">
                        <svg class="h-5 w-5 text-[var(--ph-primary)] opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 4v16m0 0l-6-6m6 6l6-6"></path></svg>
                    </div>
                </section>
            </div>

            {{-- Quote --}}
            <div id="quote" class="relative w-full overflow-clip section-element-wrapper theme-section-shell theme-section-quote luxury-layout-minimal">
                <div class="section-ornament-wrapper section-ornament-top-center" style="position:absolute;left:22%;width:56%;top:34px;pointer-events:none;z-index:1;"><img alt="" loading="lazy" decoding="async" src="{{ $kala }}" style="display:block;width:100%;height:auto;opacity:.9;"></div>
                <section class="quote-section quote-section--romantic quote-section--minimal relative isolate overflow-hidden has-custom-bg" style="padding:70px 24px 82px;">
                    <div class="section-bg-layer isolate absolute inset-0 z-0 overflow-clip"><div class="absolute inset-0" style="background-image:url('{{ $scene }}');background-size:cover;background-position:center;"></div></div>
                    <div class="relative z-10 mx-auto max-w-[350px]">
                        <div class="relative overflow-hidden rounded-[36px] border border-[rgba(var(--ph-accent-rgb),0.22)] bg-[rgba(var(--ph-background-rgb),0.95)] px-7 py-9 text-center shadow-none" data-scene-surface="true">
                            <div class="mx-auto mb-7 h-px w-20 bg-gradient-to-r from-transparent via-[rgba(var(--ph-accent-rgb),0.65)] to-transparent"></div>
                            <div class="mt-7 space-y-6">
                                <blockquote class="my-0 font-normal [text-wrap:pretty] mx-auto max-w-[34ch] font-body text-[15px] leading-[1.9] tracking-[0.01em] text-center">{!! nl2br(e($quoteText)) !!}</blockquote>
                                @if($quoteSource)
                                <div class="flex justify-center">
                                    <div class="inline-flex max-w-full items-center gap-3 text-[var(--ph-text-dark)]">
                                        <span class="h-px w-7 shrink-0 bg-current opacity-35"></span>
                                        <span class="font-body text-[10px] font-medium uppercase tracking-[0.2em]">{{ $quoteSource }}</span>
                                        <span class="h-px w-7 shrink-0 bg-current opacity-35"></span>
                                    </div>
                                </div>
                                @endif
                            </div>
                            <div class="mx-auto mt-7 h-px w-20 bg-gradient-to-r from-transparent via-[rgba(var(--ph-accent-rgb),0.65)] to-transparent"></div>
                        </div>
                    </div>
                </section>
            </div>

            {{-- Couple --}}
            <div id="couple" class="relative w-full overflow-clip section-element-wrapper theme-section-shell theme-section-couple luxury-layout-arch-elegant">
                <section class="couple-section couple-photo-style-simple-circle relative overflow-hidden">
                    <div class="section-bg-layer isolate absolute inset-0 z-0 overflow-clip"><div class="absolute inset-0" style="background-image:url('{{ $scene }}');background-size:cover;background-position:center;"></div></div>
                    <div class="relative z-[3] mx-auto px-5 py-16 sm:px-8 sm:py-20">
                        <div data-scene-surface="true" class="mx-auto max-w-3xl border border-[rgba(var(--ph-accent-rgb),0.25)] px-5 py-9 shadow-none sm:px-8 rounded-b-[2rem] rounded-t-[11rem] pt-14">
                            <div class="mx-auto max-w-xl text-center">
                                <span class="font-heading text-[10px] font-semibold uppercase tracking-[0.3em] text-[var(--ph-accent-dark)]" data-i18n="brideGroom">Bride &amp; Groom</span>
                                <p class="mx-auto mt-5 max-w-[46ch] font-body text-[13px] leading-7 text-[rgba(var(--ph-text-dark-rgb),0.80)]" data-i18n="coupleIntro">Glory be to Allah, who created His creatures in pairs. O Allah, may Your blessing be upon our marriage:</p>
                                <div class="mx-auto mt-6 h-px w-16 bg-gradient-to-r from-transparent via-[var(--ph-accent)] to-transparent"></div>
                            </div>
                            <div class="mt-10 grid gap-9" data-couple-profiles="true">
                                <div class="min-w-0">
                                    <article class="vou-scene-card relative grid min-w-0 items-center grid-cols-[minmax(6.75rem,0.86fr)_minmax(0,1.14fr)] gap-5">
                                        <div class="vou-scene-photo relative flex min-w-0 justify-center">
                                            <div class="relative isolate mx-auto overflow-visible w-full">
                                                <div class="section-ornament-wrapper section-ornament-photo-frame" style="position:absolute;left:-29.83%;width:159.66%;top:calc(50% + 0px);transform:translateY(-50%);pointer-events:none;z-index:1;display:block;">
                                                    <img alt="" loading="lazy" decoding="async" src="{{ $frameArch }}" style="display:block;width:100%;height:auto;">
                                                </div>
                                                <div class="relative z-[2] h-full w-full">
                                                    <div data-couple-photo-frame class="relative transition-[border-radius,box-shadow,transform] duration-300 overflow-hidden mx-auto w-full bg-white/55 max-w-[8.5rem]">
                                                        <div class="relative h-full w-full overflow-hidden">
                                                            <button type="button" class="block h-full w-full transition-transform duration-200 active:scale-[0.96] cursor-zoom-in" data-lightbox-src="{{ $invitation->groom_photo_url }}" aria-label="Perbesar foto {{ $groomName }}">
                                                                <img alt="{{ $groomName }}" class="h-full w-full object-cover" loading="lazy" decoding="async" src="{{ $invitation->groom_photo_url }}">
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="vou-scene-text min-w-0 py-3 text-left">
                                            <h3 class="text-[clamp(1.4rem,6.5cqw,2.2rem)] min-w-0 max-w-full break-words font-heading leading-[1.02] text-[var(--ph-primary)]">{{ $groomName }}</h3>
                                            <div class="mt-3">
                                                <p class="font-heading text-[9px] font-semibold uppercase tracking-[0.22em] text-[var(--ph-accent-dark)]" data-i18n="sonOf">Son of</p>
                                                <p class="mt-1 font-body text-[10px] leading-5 text-[rgba(var(--ph-text-dark-rgb),0.72)] sm:text-xs">{{ $groomFather }} <span class="text-[var(--ph-accent-dark)]">&amp;</span> {{ $groomMother }}</p>
                                            </div>
                                            @if($groomInstagram)
                                            <div><a href="https://www.instagram.com/{{ $groomInstagram }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram {{ $groomInstagram }}" class="mp-ig mx-auto mt-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line></svg></a></div>
                                            @endif
                                        </div>
                                    </article>
                                </div>
                                <div class="min-w-0">
                                    <article class="vou-scene-card relative grid min-w-0 items-center grid-cols-[minmax(0,1.14fr)_minmax(6.75rem,0.86fr)] gap-5">
                                        <div class="vou-scene-photo relative flex min-w-0 justify-center order-2">
                                            <div class="relative isolate mx-auto overflow-visible w-full">
                                                <div class="section-ornament-wrapper section-ornament-photo-frame" style="position:absolute;left:-29.83%;width:159.66%;top:calc(50% + 0px);transform:translateY(-50%);pointer-events:none;z-index:1;display:block;">
                                                    <img alt="" loading="lazy" decoding="async" src="{{ $frameArch }}" style="display:block;width:100%;height:auto;">
                                                </div>
                                                <div class="relative z-[2] h-full w-full">
                                                    <div data-couple-photo-frame class="relative transition-[border-radius,box-shadow,transform] duration-300 overflow-hidden mx-auto w-full bg-white/55 max-w-[8.5rem]">
                                                        <div class="relative h-full w-full overflow-hidden">
                                                            <button type="button" class="block h-full w-full transition-transform duration-200 active:scale-[0.96] cursor-zoom-in" data-lightbox-src="{{ $invitation->bride_photo_url }}" aria-label="Perbesar foto {{ $brideName }}">
                                                                <img alt="{{ $brideName }}" class="h-full w-full object-cover" loading="lazy" decoding="async" src="{{ $invitation->bride_photo_url }}">
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="vou-scene-text min-w-0 py-3 text-right">
                                            <h3 class="text-[clamp(1.4rem,6.5cqw,2.2rem)] min-w-0 max-w-full break-words font-heading leading-[1.02] text-[var(--ph-primary)]">{{ $brideName }}</h3>
                                            <div class="mt-3">
                                                <p class="font-heading text-[9px] font-semibold uppercase tracking-[0.22em] text-[var(--ph-accent-dark)]" data-i18n="daughterOf">Daughter of</p>
                                                <p class="mt-1 font-body text-[10px] leading-5 text-[rgba(var(--ph-text-dark-rgb),0.72)] sm:text-xs">{{ $brideFather }} <span class="text-[var(--ph-accent-dark)]">&amp;</span> {{ $brideMother }}</p>
                                            </div>
                                            @if($brideInstagram)
                                            <div><a href="https://www.instagram.com/{{ $brideInstagram }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram {{ $brideInstagram }}" class="mp-ig mx-auto mt-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line></svg></a></div>
                                            @endif
                                        </div>
                                    </article>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            {{-- Event --}}
            <div id="events" class="relative w-full overflow-clip section-element-wrapper theme-section-shell theme-section-event luxury-layout-arch-minimal">
                <div class="section-ornament-wrapper section-ornament-bottom-left" style="position:absolute;left:-8%;width:46%;bottom:-6px;pointer-events:none;z-index:1;"><img alt="" loading="lazy" decoding="async" src="{{ $kantil }}" style="display:block;width:100%;height:auto;"></div>
                <div class="section-ornament-wrapper section-ornament-bottom-right" style="position:absolute;left:62%;width:46%;bottom:-6px;pointer-events:none;z-index:1;"><img alt="" loading="lazy" decoding="async" src="{{ $kantil }}" style="display:block;width:100%;height:auto;transform:scaleX(-1);"></div>
                <section class="event-section relative overflow-hidden bg-[var(--ph-background)]" id="event">
                    <div class="section-bg-layer isolate absolute inset-0 z-0 overflow-clip"><div class="absolute inset-0" style="background-image:url('{{ $scene }}');background-size:cover;background-position:center top;"></div></div>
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
                                    <span data-i18n="viewLocation">View Location</span>
                                </a>
                                <div class="mt-3 grid w-full max-w-sm grid-cols-2 gap-2">
                                    <a href="{{ $event['calendar'] }}" target="_blank" rel="noopener noreferrer" data-theme-button aria-label="Google Calendar {{ $event['title'] }}" class="inline-flex min-h-11 min-w-0 flex-1 items-center justify-center gap-2 rounded-full border border-[rgba(var(--ph-primary-rgb),0.18)] bg-[rgba(var(--ph-background-rgb),0.82)] px-3 py-2.5 font-body text-[0.68rem] font-semibold tracking-[0.03em] text-[var(--ph-primary)] shadow-sm backdrop-blur-sm transition duration-200 hover:-translate-y-0.5 hover:border-[rgba(var(--ph-accent-rgb),0.5)] hover:bg-[rgba(var(--ph-accent-rgb),0.1)]">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M16 3v4M8 3v4M3 11h18"></path></svg>
                                        <span class="hidden sm:inline" data-i18n="googleCalendar">Google Calendar</span><span class="sm:hidden">Google</span>
                                    </a>
                                    <a href="{{ $event['ics'] }}" download="{{ $event['slot'] }}.ics" data-theme-button aria-label="Apple Calendar {{ $event['title'] }}" class="inline-flex min-h-11 min-w-0 flex-1 items-center justify-center gap-2 rounded-full border border-[rgba(var(--ph-primary-rgb),0.18)] bg-[rgba(var(--ph-background-rgb),0.82)] px-3 py-2.5 font-body text-[0.68rem] font-semibold tracking-[0.03em] text-[var(--ph-primary)] shadow-sm backdrop-blur-sm transition duration-200 hover:-translate-y-0.5 hover:border-[rgba(var(--ph-accent-rgb),0.5)] hover:bg-[rgba(var(--ph-accent-rgb),0.1)]">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.4 12.7c0-2.3 1.9-3.4 2-3.5-1.1-1.6-2.8-1.8-3.4-1.8-1.4-.1-2.7.8-3.4.8-.7 0-1.8-.8-3-.8-1.5 0-2.9.9-3.7 2.2-1.6 2.8-.4 6.9 1.2 9.1.8 1.1 1.7 2.3 2.9 2.3 1.2 0 1.6-.7 3-.7 1.4 0 1.8.7 3 .7 1.2 0 2-1.1 2.8-2.2.9-1.3 1.3-2.6 1.3-2.7-.1 0-2.7-1-2.7-3.4ZM14.3 5.7c.6-.7 1-1.7.9-2.7-.9 0-2 .6-2.6 1.3-.6.6-1.1 1.7-.9 2.7 1 0 2-.6 2.6-1.3Z"></path></svg>
                                        <span class="hidden sm:inline" data-i18n="appleCalendar">Apple Calendar</span><span class="sm:hidden">Apple</span>
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </section>
            </div>

            {{-- Countdown --}}
            <div class="relative w-full overflow-clip section-element-wrapper theme-section-shell theme-section-countdown luxury-layout-floating-capsules">
                <div class="section-ornament-wrapper section-ornament-top-left" style="position:absolute;left:6%;width:13%;top:-10px;pointer-events:none;z-index:1;"><img alt="" loading="lazy" decoding="async" src="{{ $ronce }}" style="display:block;width:100%;height:auto;animation:mpSway 7s ease-in-out infinite alternate;transform-origin:50% 0;"></div>
                <div class="section-ornament-wrapper section-ornament-top-right" style="position:absolute;left:79%;width:13%;top:-10px;pointer-events:none;z-index:1;"><img alt="" loading="lazy" decoding="async" src="{{ $ronce }}" style="display:block;width:100%;height:auto;animation:mpSway 7s ease-in-out infinite alternate-reverse;transform-origin:50% 0;"></div>
                <section class="relative min-h-[70vh] overflow-hidden py-20" id="countdown">
                    <div class="section-bg-layer isolate absolute inset-0 z-0 overflow-clip"><div class="absolute inset-0" style="background-image:url('{{ $pendopo }}');background-size:cover;background-position:center bottom;background-color:var(--ph-background);"></div></div>
                    <div class="relative z-[2] mx-auto flex min-h-[52vh] w-full max-w-4xl items-center px-6">
                        <div class="relative mx-auto w-full text-center p-4 sm:p-8">
                            <div class="space-y-10">
                                <div class="mx-auto max-w-lg space-y-4">
                                    <p class="font-body text-[10px] font-semibold uppercase tracking-[0.28em]" data-i18n="untilHappyDay">Until Our Happy Day</p>
                                    <h2 class="font-heading text-balance text-4xl leading-[1.06] sm:text-5xl">Hari Bahagia Telah Tiba</h2>
                                    <p class="text-pretty font-body text-sm leading-relaxed opacity-80" data-i18n="untilIDo">until we say I do</p>
                                </div>
                                <div data-countdown-timer data-countdown-target="{{ $countdownTarget?->toIso8601String() }}" class="mx-auto grid max-w-md grid-cols-4 gap-2" aria-live="polite" @if(! $countdownTarget) hidden @endif>
                                    @foreach(['days' => 'Days', 'hours' => 'Hours', 'minutes' => 'Minutes', 'seconds' => 'Seconds'] as $unit => $label)
                                    <div data-countdown-surface class="flex aspect-square min-h-20 flex-col items-center justify-center rounded-2xl border border-[rgba(var(--ph-accent-rgb),0.25)] bg-[rgba(var(--ph-background-rgb),0.55)]">
                                        <span data-countdown-value="{{ $unit }}">00</span>
                                        <span data-i18n="cd{{ ucfirst($unit) }}">{{ $label }}</span>
                                    </div>
                                    @endforeach
                                </div>
                                <p data-countdown-done class="font-body text-sm opacity-75" hidden>The happy day has arrived.</p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            {{-- Gallery --}}
            <div id="gallery" class="relative w-full overflow-clip section-element-wrapper theme-section-shell theme-section-gallery luxury-layout-single-featured">
                <section class="gallery-section relative overflow-hidden" data-gallery-layout="single-featured">
                    <div class="section-bg-layer isolate absolute inset-0 z-0 overflow-clip"><div class="absolute inset-0" style="background-image:url('{{ $scene }}');background-size:cover;background-position:center;"></div></div>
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
            <div id="story" class="relative w-full overflow-clip section-element-wrapper theme-section-shell theme-section-story luxury-layout-royal-cards">
                <div class="section-ornament-wrapper section-ornament-top-center" style="position:absolute;left:26%;width:48%;top:26px;pointer-events:none;z-index:1;"><img alt="" loading="lazy" decoding="async" src="{{ $kala }}" style="display:block;width:100%;height:auto;opacity:.9;"></div>
                <section class="story-section story-section--clean relative overflow-hidden" data-story-layout="royal-cards">
                    <div class="section-bg-layer isolate absolute inset-0 z-0 overflow-clip"><div class="absolute inset-0" style="background-image:url('{{ $scene }}');background-size:cover;background-position:center;"></div></div>
                    <div class="relative z-[2] story-container max-w-3xl px-5">
                        <div class="mb-12 text-center">
                            <span class="section-eyebrow" data-i18n="ourJourney">Our Journey</span>
                            <h2 class="font-heading section-title" data-i18n="loveStory">Love Story</h2>
                            <p class="section-lede">{{ $invitation->love_story ?: 'Every meeting holds a story that brought us to this day.' }}</p>
                        </div>
                        <div class="timeline royal-cards">
                            @forelse($storyItems as $milestone)
                            <div class="timeline-item">
                                <div class="timeline-image-wrapper">
                                    <img loading="lazy" decoding="async" alt="Momen {{ $milestone['date'] ?? '' }}" class="timeline-image" src="{{ $milestone['photo'] ?? $invitation->cover_photo_url }}">
                                </div>
                                <div class="timeline-content">
                                    @if(! empty($milestone['date']))
                                    <div class="timeline-year">{{ $milestone['date'] }}</div>
                                    @endif
                                    @if(! empty($milestone['title']))
                                    <p class="mb-2 font-body text-[10px] font-semibold uppercase tracking-[0.2em] text-[var(--ph-primary)]">{{ $milestone['title'] }}</p>
                                    @endif
                                    <p class="timeline-desc font-body">{{ $milestone['description'] ?? '' }}</p>
                                </div>
                            </div>
                            @empty
                            <div class="timeline-item">
                                <div class="timeline-content"><p class="timeline-desc font-body" data-i18n="storyEmpty">Our story is still being written.</p></div>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </section>
            </div>

            {{-- Photobooth (static preview) --}}
            <div class="relative w-full overflow-clip section-element-wrapper theme-section-shell theme-section-photobooth luxury-layout-minimal">
                <section class="photobooth-section relative overflow-hidden bg-[var(--ph-background)]" id="virtual-photobooth" style="--pb-button:#C9A44C;--pb-button-hover:#E2C178;--pb-button-text:#0C0F0E;--pb-button-text-hover:#0C0F0E;--pb-surface:#0F1D1A;--pb-ink:#F2E7C9;--pb-heading:#C9A44C;--pb-primary:#C9A44C;--pb-accent:#C9A44C;--pb-light:#17120F;">
                    <div class="section-bg-layer isolate absolute inset-0 z-0 overflow-clip"><div class="absolute inset-0" style="background-color:rgb(15,29,26);"></div></div>
                    <div class="photobooth-container relative z-10 mx-auto max-w-4xl px-4 py-16 text-center sm:px-6 md:py-24">
                        <div class="pb-scene-host"><div class="pb-scene" data-photobooth-layout="minimal">
                            <div class="pb-scene-copy">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="pb-scene-icon" aria-hidden="true"><path d="M3.5 9.5A1.5 1.5 0 0 1 5 8h2.5l1.55-2.25c.28-.41.74-.65 1.24-.65h3.42c.5 0 .96.24 1.24.65L16.5 8H19a1.5 1.5 0 0 1 1.5 1.5v8.5A1.5 1.5 0 0 1 19 19.5H5A1.5 1.5 0 0 1 3.5 18Z"></path><circle cx="12" cy="13.5" r="3.5"></circle></svg>
                                <h2 class="pb-scene-title font-heading" data-i18n="virtualPhotobooth">Virtual Photobooth</h2>
                                <p class="pb-scene-description font-body" data-i18n="photoboothDesc">Capture your moments with us on our happy day</p>
                                <div class="pb-scene-action"><button type="button" data-photobooth-open class="inline-flex min-h-12 max-w-full items-center justify-center gap-2 rounded-full border bg-[var(--pb-button)] px-6 py-3 font-heading text-xs font-semibold leading-normal tracking-[0.08em] text-[var(--pb-button-text)] transition-colors duration-200 hover:bg-[var(--pb-button-hover)]"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 9.5A1.5 1.5 0 0 1 5 8h2.5l1.55-2.25c.28-.41.74-.65 1.24-.65h3.42c.5 0 .96.24 1.24.65L16.5 8H19a1.5 1.5 0 0 1 1.5 1.5v8.5A1.5 1.5 0 0 1 19 19.5H5A1.5 1.5 0 0 1 3.5 18Z"></path><circle cx="12" cy="13.5" r="3.5"></circle></svg><span data-i18n="openPhotobooth">Open Photobooth</span></button></div>
                            </div>
                        </div></div>
                    </div>
                </section>
            </div>

            {{-- Gift --}}
            <div id="gift" class="relative w-full overflow-clip section-element-wrapper theme-section-shell theme-section-gift luxury-layout-minimal-list">
                <div class="section-ornament-wrapper section-ornament-bottom-left" style="position:absolute;left:-12%;width:32%;bottom:-4px;pointer-events:none;z-index:1;"><img alt="" loading="lazy" decoding="async" src="{{ $payung }}" style="display:block;width:100%;height:auto;"></div>
                <div class="section-ornament-wrapper section-ornament-bottom-right" style="position:absolute;left:80%;width:32%;bottom:-4px;pointer-events:none;z-index:1;"><img alt="" loading="lazy" decoding="async" src="{{ $payung }}" style="display:block;width:100%;height:auto;"></div>
                <section class="gift-section gift-section--theme-surface relative overflow-hidden">
                    <div class="section-bg-layer isolate absolute inset-0 z-0 overflow-clip"><div class="absolute inset-0" style="background-image:url('{{ $scene }}');background-size:cover;background-position:center;"></div></div>
                    <div class="gift-container relative z-[2]">
                        <h2 class="font-heading gift-title" data-i18n="gift">Gift</h2>
                        <p class="font-body gift-desc" data-i18n="giftDesc">Should you wish to send us a token of love, you may do so through:</p>
                        @if(count($banks) > 0)
                        <div class="mx-auto flex w-full max-w-2xl flex-col gap-8">
                            @foreach($banks as $bank)
                            <div data-gift-card class="w-full min-w-0 flex flex-col items-center border-b border-[rgba(var(--ph-primary-rgb),0.2)] pb-8 text-center last:border-0">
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
            <div class="relative w-full overflow-clip section-element-wrapper theme-section-shell theme-section-wishes luxury-layout-minimal-feed">
                <section class="wishes-section relative overflow-hidden" id="rsvp">
                    <div class="section-bg-layer isolate absolute inset-0 z-0 overflow-clip"><div class="absolute inset-0" style="background-image:url('{{ $scene }}');background-size:cover;background-position:center;"></div></div>
                    <div class="wishes-container wishes-layout-minimal-feed relative z-[2]">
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
                    <div class="section-bg-layer isolate absolute inset-0 z-0 overflow-clip"><div class="absolute inset-0" style="background-color:rgb(15,29,26);"></div></div>
                    <div class="relative z-[2] mx-auto flex max-w-3xl flex-col items-center gap-10">
                        <div class="turut-mengundang-illustration text-[var(--ph-accent)]"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8.25" r="3.25"></circle><path d="M3.25 19.75v-.5a5.75 5.75 0 0 1 11.5 0v.5"></path><circle cx="16.75" cy="9.25" r="2.5"></circle><path d="M16.25 14a4.5 4.5 0 0 1 4.5 4.5v1.25"></path></svg></div>
                        <h2 class="section-title turut-mengundang-title font-heading text-center text-3xl font-bold text-[var(--ph-primary)]" data-i18n="togetherWith">Together With</h2>
                        <div class="flex w-full flex-col gap-8">
                            <div class="turut-mengundang-column flex flex-col gap-3">
                                <h3 class="section-subtitle turut-mengundang-side-title font-heading text-lg font-semibold uppercase tracking-wide text-[var(--ph-primary)]" data-i18n="groomsFamily">Groom's Family</h3>
                                <div class="flex flex-col gap-2">
                                    <div class="turut-mengundang-entry text-left"><p class="turut-mengundang-entry-name font-body text-base leading-snug text-[var(--ph-text-dark)]">{{ $groomFather }} <span class="turut-mengundang-relation text-[rgba(var(--ph-text-dark-rgb),0.60)]">&amp; {{ $groomMother }}</span></p></div>
                                </div>
                            </div>
                            <span class="h-px w-full bg-[rgba(var(--ph-primary-rgb),0.15)]"></span>
                            <div class="turut-mengundang-column flex flex-col gap-3">
                                <h3 class="section-subtitle turut-mengundang-side-title font-heading text-lg font-semibold uppercase tracking-wide text-[var(--ph-primary)]" data-i18n="bridesFamily">Bride's Family</h3>
                                <div class="flex flex-col gap-2">
                                    <div class="turut-mengundang-entry text-left"><p class="turut-mengundang-entry-name font-body text-base leading-snug text-[var(--ph-text-dark)]">{{ $brideFather }} <span class="turut-mengundang-relation text-[rgba(var(--ph-text-dark-rgb),0.60)]">&amp; {{ $brideMother }}</span></p></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            {{-- Closing --}}
            <div class="relative w-full overflow-clip section-element-wrapper theme-section-shell theme-section-closing luxury-layout-quiet-thanks">
                <div class="section-ornament-wrapper section-ornament-top-center" style="position:absolute;left:35%;width:30%;top:40px;pointer-events:none;z-index:1;"><img alt="" loading="lazy" decoding="async" src="{{ $gunungan }}" style="display:block;width:100%;height:auto;opacity:.95;"></div>
                <section class="closing-section relative w-full min-h-screen flex flex-col items-center justify-center overflow-hidden py-24">
                    <div class="section-bg-layer isolate absolute inset-0 z-0 overflow-clip"><div class="absolute inset-0" style="background:radial-gradient(circle at 50% 34%, #162a24 0%, #0b1311 72%);"></div></div>
                    <div data-closing-content="true" class="relative z-20 w-full max-w-lg mx-auto px-8 flex-1 flex flex-col items-center text-center justify-center">
                        <p class="font-heading uppercase font-medium text-[10px] tracking-[0.4em] text-[var(--ph-accent-dark)]" data-i18n="closingThanks">Thank you so much for your kindness, prayers and blessings.</p>
                        <p class="font-body font-light leading-relaxed text-[var(--ph-text-dark)] mx-auto max-w-sm text-[15px] leading-loose tracking-wide mt-7 mb-9" data-i18n="closingBody">It would be an honor and a joy for us if you could attend and give your blessing to the couple.</p>
                        <div class="mb-9"><div class="flex items-center gap-3 justify-center"><span class="h-px w-10 bg-gradient-to-r from-transparent to-[rgba(var(--ph-accent-rgb),0.70)]"></span><span class="h-[5px] w-[5px] rotate-45 border-[0.5px] border-[var(--ph-accent)]"></span><span class="h-px w-10 bg-gradient-to-l from-transparent to-[rgba(var(--ph-accent-rgb),0.70)]"></span></div></div>
                        <div class="mb-12"><div class="flex items-center gap-3 justify-center"><span class="font-script font-light text-5xl text-[var(--ph-text-dark)]">{{ $groomInitial }}</span><span class="font-script text-3xl md:text-4xl text-[var(--ph-accent)] font-light">&amp;</span><span class="font-script font-light text-5xl text-[var(--ph-text-dark)]">{{ $brideInitial }}</span></div></div>
                        <div class="flex flex-col gap-2.5 items-center">
                            <p class="font-heading text-[8px] tracking-[0.35em] uppercase text-[rgba(var(--ph-text-dark-rgb),0.55)]"><span data-i18n="crafted">Crafted with ❤️ by</span></p>
                            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="opacity-80 hover:opacity-100 transition-opacity duration-300 font-heading text-xl tracking-[0.18em] text-[var(--ph-accent)]">WEDDINTATION</a>
                        </div>
                    </div>
                </section>
            </div>
        </div>

        {{-- Floating controls --}}
        <div role="group" aria-label="Invitation controls" class="fixed z-[999] flex flex-col items-center gap-2 antialiased" style="--control-surface:#0F1D1A; --control-ink:#F2E7C9; --control-accent:#C9A44C; bottom:max(1rem, env(safe-area-inset-bottom)); right:max(1rem, env(safe-area-inset-right));">
            <button type="button" id="mpQr" class="mp-fab" aria-label="QR undangan" title="QR undangan"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect><path d="M14 14h3v3h-3zM20 14v.01M14 20v.01M20 20v.01M17 20h.01"></path></svg></button>
            <button type="button" id="mpLang" class="mp-fab" aria-label="Switch language" title="Switch language"><span>ID</span></button>
            <span class="inveet-music">
                <button type="button" id="mpMusic" class="inveet-music-btn" aria-label="Play music" aria-pressed="false">
                    <span class="inveet-music__glyph inveet-music__glyph--play" aria-hidden="true"><svg class="inveet-music__play" viewBox="0 0 24 24"><path d="M8 5.6v12.8c0 .8.9 1.3 1.6.9l10-6.4c.6-.4.6-1.3 0-1.7l-10-6.4c-.7-.5-1.6 0-1.6.8Z"></path></svg></span>
                    <span class="inveet-music__glyph inveet-music__glyph--bars" aria-hidden="true"><span class="inveet-music__bars"><span class="inveet-music__bar"></span><span class="inveet-music__bar"></span><span class="inveet-music__bar"></span><span class="inveet-music__bar"></span></span></span>
                </button>
            </span>
        </div>
    </div>
</div></div>

{{-- Lightbox --}}
<dialog id="mpLightbox" class="gallery-lightbox">
    <button type="button" class="gallery-close" data-lightbox-close aria-label="Tutup">&times;</button>
    <img alt="" data-lightbox-img>
</dialog>

{{-- Photobooth static modal --}}
<div class="mp-modal" id="mpPhotoboothModal" hidden>
    <div class="mp-modal-sheet" role="dialog" aria-modal="true" aria-labelledby="mpPhotoboothTitle">
        <button type="button" class="mp-modal-close" data-photobooth-close aria-label="Tutup">&times;</button>
        <h2 id="mpPhotoboothTitle" class="font-heading text-3xl text-[var(--ph-accent)]">Virtual Photobooth</h2>
        <p class="mt-2 font-body text-sm opacity-70">Static preview — a photo strip made from your gallery.</p>
        <div class="mp-photo-strip mt-5">
            @foreach(array_slice($gallery, 0, 4) as $photo)
            <img src="{{ $photo }}" alt="" loading="lazy" decoding="async">
            @endforeach
        </div>
        <p class="mp-photo-note">Fitur kamera photobooth tidak tersedia pada template ini.</p>
    </div>
</div>

{{-- QR static modal --}}
<div class="iqr-overlay" id="mpQrModal" hidden style="--iqr-bg:#0F1D1A; --iqr-text:#F2E7C9; --iqr-primary:#E2C178; --iqr-primary-rgb:226,193,120; --iqr-accent:#C9A44C; --iqr-accent-rgb:201,164,76; --iqr-text-rgb:242,231,201;">
    <div class="iqr-sheet" role="dialog" aria-modal="true" aria-labelledby="mpQrTitle">
        <div class="iqr-handle"></div>
        <button type="button" class="iqr-close" data-qr-close aria-label="Tutup">&times;</button>
        <div class="iqr-body">
            <div class="iqr-header">
                <span class="iqr-eyebrow">Weddintation</span>
                <h2 class="iqr-title" id="mpQrTitle">QR Undangan</h2>
                <p class="iqr-subtitle">Scan untuk membuka undangan di perangkat lain.</p>
            </div>
            <div class="iqr-qr-zone">
                <div class="iqr-qr-frame">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=240x240&margin=8&color=0C0F0E&bgcolor=FFFFFF&data={{ rawurlencode(url()->current()) }}" alt="QR undangan {{ $invitation->couple_title }}" width="240" height="240" loading="lazy" decoding="async" onerror="this.style.display='none';this.nextElementSibling.hidden=false;">
                    <p hidden class="p-4 text-sm">QR tidak dapat dimuat. Buka tautan undangan langsung.</p>
                </div>
            </div>
            <div class="iqr-guest"><span class="iqr-guest-label">Kepada</span><span class="iqr-guest-name">{{ $guestName }}</span></div>
            <div class="iqr-meta">
                <div class="iqr-meta-row"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M16 3v4M8 3v4M3 11h18"></path></svg><div class="iqr-meta-event"><span class="iqr-meta-event-name">{{ $invitation->couple_title }}</span><span class="iqr-meta-event-detail">{{ $weddingDateEnglish }}</span></div></div>
                <div class="iqr-meta-row"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M12 21s7-5.6 7-12a7 7 0 1 0-14 0c0 6.4 7 12 7 12Z"></path><circle cx="12" cy="9" r="2.5"></circle></svg><div class="iqr-meta-event"><span class="iqr-meta-event-name">{{ $venueName }}</span><span class="iqr-meta-event-detail">{{ $venueAddress }}</span></div></div>
            </div>
        </div>
        <div class="iqr-footer"><span class="font-heading text-xs tracking-[0.25em] text-[var(--ph-accent)]">WEDDINTATION</span></div>
    </div>
</div>

<div id="mpToast" class="mp-toast" role="status" aria-live="polite"></div>
<audio id="mpSong" src="{{ $musicUrl }}" preload="auto" loop></audio>
<script src="{{ asset('assets/themes/majestic-prada/js/theme.js') }}"></script>
@include('invitation-templates.partials.quick-nav')
</body>
</html>
