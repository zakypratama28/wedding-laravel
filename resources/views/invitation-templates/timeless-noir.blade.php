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

    $formatDate = function ($date) {
        if (! $date) return null;
        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        return $days[$date->dayOfWeek].', '.$date->format('d').' '.$months[(int) $date->format('m')].' '.$date->format('Y');
    };
    $formatTime = function ($time) {
        return $time ? substr((string) $time, 0, 5) : '10:00';
    };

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
    $weddingDateFormatted = $invitation->wedding_date_formatted ?: $formatDate($weddingDate) ?? '-';
    $akadDateFormatted = $formatDate($akadDate) ?? $weddingDateFormatted;
    $weddingTime = $formatTime($invitation->wedding_time);
    $akadTime = $formatTime($invitation->akad_time ?: $weddingTime);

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
    $ceremonyGoogleCalendar = $calendarUrl($akadDate, $akadTime, 'Akad Nikah - '.$invitation->couple_title, $venueName, $venueAddress);
    $ceremonyIcsUrl = $icsUrl($akadDate, $akadTime, 'Akad Nikah - '.$invitation->couple_title, $venueName, $venueAddress);
    $receptionGoogleCalendar = $calendarUrl($weddingDate, $weddingTime, 'Resepsi - '.$invitation->couple_title, $receptionVenue, $receptionAddress);
    $receptionIcsUrl = $icsUrl($weddingDate, $weddingTime, 'Resepsi - '.$invitation->couple_title, $receptionVenue, $receptionAddress);

    $countdownTarget = null;
    if ($weddingDate) {
        try { $countdownTarget = $weddingDate->copy()->setTimeFromTimeString($weddingTime); }
        catch (\Throwable $e) { $countdownTarget = $weddingDate->copy()->setTime(10, 0); }
    }

    $quoteArabic = 'وَمِنْ اٰيٰتِهٖٓ اَنْ خَلَقَ لَكُمْ مِّنْ اَنْفُسِكُمْ اَزْوَاجًا لِّتَسْكُنُوْٓا اِلَيْهَا وَجَعَلَ بَيْنَكُمْ مَّوَدَّةً وَّرَحْمَةً ۗاِنَّ فِيْ ذٰلِكَ لَاٰيٰتٍ لِّقَوْمٍ يَّتَفَكَّرُوْنَ';
    $quoteText = $invitation->opening_quote ?: 'Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu isteri-isteri dari jenismu sendiri, supaya kamu merasa tenang dan tentram kepadanya, dan dijadikan-Nya diantaramu rasa kasih dan sayang. Sesungguhnya pada yang demikian itu benar-benar terdapat tanda-tanda bagi kaum yang berfikir.';
    $quoteSource = $invitation->opening_quote ? null : 'Ar Rum: 21';

    $storyItems = $invitation->love_story_milestones ?? [];
    if (! is_array($storyItems)) $storyItems = [];
    if (count($storyItems) === 0 && $invitation->love_story) {
        $storyItems[] = ['date' => '', 'title' => 'Our Story', 'description' => $invitation->love_story, 'photo' => $invitation->cover_photo_url];
    }
    $gallery = array_slice($invitation->gallery_photo_urls ?? [], 0, 8);
    if (count($gallery) === 0) $gallery = [$invitation->cover_photo_url];

    $bankLogo = function (?string $name): ?string {
        $name = strtolower($name ?? '');
        if (str_contains($name, 'bca')) return asset('assets/themes/timeless-noir/img/bca.svg');
        if (str_contains($name, 'nab')) return asset('assets/themes/timeless-noir/img/nab.svg');
        if (str_contains($name, 'saweria')) return asset('assets/themes/timeless-noir/img/saweria.png');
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

    $dresscodeImage = asset('assets/themes/timeless-noir/img/dresscode-parking.png');
    $wishes = $invitation->wishes ?? collect();
    $isDemo = ! $invitation->exists;
    $demoWishes = $isDemo && count($wishes) === 0 ? [
        ['name' => 'Melissa', 'message' => 'Selamat ya', 'date' => 'Minggu, 27 Oktober 2024'],
        ['name' => 'Citra Kusuma', 'message' => 'Selamat ya. Semoga bahagia selalu sampai kakek nenek ❤️', 'date' => 'Senin, 11 Agustus 2025'],
        ['name' => 'Cecilia Cecile & Suami', 'message' => 'Selamat, semoga menjadi keluarga yang penuh keberkahan dan kebahagiaan.', 'date' => 'Sabtu, 25 Juli 2026'],
    ] : [];

    $events = [
        [
            'title' => 'Akad Nikah',
            'date' => $akadDateFormatted,
            'time' => $akadTime.' WIB',
            'venue' => $venueName,
            'address' => $venueAddress,
            'map' => $ceremonyMapUrl,
            'calendar' => $ceremonyGoogleCalendar,
            'ics' => $ceremonyIcsUrl,
        ],
        [
            'title' => 'Resepsi',
            'date' => $weddingDateFormatted,
            'time' => $weddingTime.' WIB',
            'venue' => $receptionVenue,
            'address' => $receptionAddress,
            'map' => $receptionMapUrl,
            'calendar' => $receptionGoogleCalendar,
            'ics' => $receptionIcsUrl,
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $invitation->couple_title }} — Timeless Noir</title>
    <meta name="description" content="{{ $invitation->couple_title }} — Wedding Invitation">
    <link rel="preload" as="image" href="{{ $invitation->cover_photo_url }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Philosopher:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/themes/timeless-noir/css/stylesheet.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/timeless-noir/css/plugins.bundle.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/timeless-noir/css/style.bundle.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/timeless-noir/css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/timeless-noir/css/variable.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/timeless-noir/css/theme.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/timeless-noir/css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/timeless-noir/css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/timeless-noir/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/timeless-noir/css/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/timeless-noir/css/splide.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/timeless-noir/css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/timeless-noir/css/bg-animation.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/timeless-noir/css/animation-keyframes.css') }}">
    <style>
        body { font-family: 'Philosopher', sans-serif; }
        :root { --font1: 32px; --font2: 28px; --font3: 14px; --font4: 12px; }
        html body { font-size: var(--font3) !important; }
        #cover .title, #modalInvitation .title { font-size: var(--font1) !important; }
        .text-size-title { font-size: var(--font1) !important; }
        .text-size-subtitle { font-size: var(--font2) !important; }
        .text-size-content { font-size: var(--font3) !important; }
        .text-size-caption { font-size: var(--font4) !important; }
        .schedule-date, .schedule-time, .schedule-address { font-size: var(--font4) !important; }
        .badge.badge-circle { width: auto; height: auto; min-width: 2.5rem; min-height: 2.5rem; }
        .hide { display: none !important; }
        .font-title, #cover .title, #modalInvitation .title { font-family: 'laisharegular', cursive !important; }
        .background-1, .background-2, .bg-backdrop { background-image: linear-gradient(rgba(0,0,0,.15), rgba(0,0,0,.62)), url('{{ $invitation->cover_photo_url }}') !important; background-size: cover !important; background-position: center !important; background-repeat: no-repeat !important; }
        .background-2 { background-attachment: fixed !important; }
        .bg-content::before { background-image: linear-gradient(rgba(0,0,0,.28), rgba(0,0,0,.72)), url('{{ $invitation->cover_photo_url }}'); }
        #cover-section { min-height: calc(100dvh - 60px); }
        #container-content { padding-bottom: 80px; }
        .w-80 { width: 80% !important; }
        .min-w-200px { min-width: 200px !important; }
        .p-15 { padding: 3.75rem !important; }
        .py-20 { padding-top: 5rem !important; padding-bottom: 5rem !important; }
        .h-200px { height: 200px !important; }
        .h-150px { height: 150px !important; }
        .h-2px { height: 2px !important; }
        .z-index-1 { z-index: 1 !important; }
        .z-index-2 { z-index: 2 !important; }
        .bg-welcome { padding-top: min(18%, 40px); padding-bottom: min(18%, 40px); }
        .bg-black-transparent { background-color: rgba(10,10,10,.3); }
        .bg-content { position: relative; background: none !important; }
        .bg-content::before { content: ''; position: sticky; top: 0; left: 0; display: block; width: 100%; height: 100vh; background-repeat: no-repeat; background-size: cover; background-position: center; z-index: -1; margin-bottom: -100vh; }
        .timeline .timeline-badge { display: inline-flex; align-items: center; justify-content: center; }
        .timeline .timeline-badge .bi { color: var(--text-primary); font-size: 1.5rem; }
        .timeline-content { overflow: hidden; }
        .timeline-content img { width: 100%; height: 200px; object-fit: cover; }
        .gallery-lightbox { position: fixed; inset: 0; margin: auto; width: min(94vw, 760px); max-height: 92vh; padding: 0; border: 0; border-radius: 12px; background: transparent; }
        .gallery-lightbox::backdrop { background: rgba(0,0,0,.92); }
        .gallery-lightbox img { display: block; width: 100%; max-height: 86vh; object-fit: contain; border-radius: 12px; }
        .gallery-lightbox .gallery-close { position: fixed; top: 14px; right: 14px; width: 42px; height: 42px; border: 1px solid rgba(255,255,255,.5); border-radius: 50%; background: rgba(0,0,0,.45); color: #fff; font-size: 26px; line-height: 1; cursor: pointer; }
        .toast-message { position: fixed; left: 50%; bottom: 92px; z-index: 20000; transform: translate(-50%, 12px); opacity: 0; pointer-events: none; max-width: calc(100vw - 32px); border: 1px solid rgba(248,244,232,.35); border-radius: 999px; background: rgba(0,0,0,.94); color: var(--text-primary); padding: 10px 18px; font-size: 13px; text-align: center; box-shadow: 0 14px 40px rgba(0,0,0,.4); transition: .2s ease; }
        .toast-message.is-visible { opacity: 1; transform: translate(-50%, 0); }
        .music-toggle { position: fixed; right: 16px; bottom: 86px; z-index: 1200; display: inline-flex; width: 40px; height: 40px; align-items: center; justify-content: center; border: 1px solid rgba(248,244,232,.35); border-radius: 50%; background: rgba(0,0,0,.72); color: var(--text-primary); cursor: pointer; }
        .music-toggle.is-playing { background: var(--text-primary); color: #000; }
        #modalRSVP .modal-content, #modalGift .modal-content { background: #f8f4e8; color: #000; border-radius: 20px; }
        #modalRSVP .modal-header, #modalGift .modal-header { border-bottom-color: rgba(0,0,0,.12); }
        #modalRSVP .modal-footer, #modalGift .modal-footer { border-top-color: rgba(0,0,0,.12); }
        #modalRSVP .form-control, #modalGift .form-control { background: #fff; border-color: #d8d0c4; color: #000; }
        #modalRSVP .form-control:focus, #modalGift .form-control:focus { border-color: #7c151d; box-shadow: 0 0 0 3px rgba(124,21,29,.12); }
        #modalRSVP .form-label { font-weight: 600; }
        .btn-wedding { background: #000; border-color: #000; color: #f8f4e8; }
        .btn-wedding:hover { background: #7c151d; border-color: #7c151d; color: #fff; }
        .story-photo { width: 100%; height: 200px; border-radius: 4px; background-size: cover; background-position: center; }
        .gift-logo { max-height: 28px; max-width: 110px; object-fit: contain; }
        .closing-photo { width: 100%; border-radius: 4px; }
        .health-icon { display: inline-flex; width: 50px; height: 50px; align-items: center; justify-content: center; border-radius: 50%; background: #000; color: #f8f4e8; font-size: 1.4rem; }
        .splide__slide img { width: 100%; height: 100%; object-fit: cover; }
        #navbar { position: fixed !important; bottom: 0 !important; left: 0; right: 0; width: 100%; z-index: 1300 !important; display: flex; justify-content: center; padding: 0 8px env(safe-area-inset-bottom); }
        #navbar .bg-navigation { width: auto; max-width: 100%; margin-bottom: 0 !important; border-radius: 14px 14px 0 0 !important; }
        @media (min-width: 768px) { #navbar { left: auto; width: 50vw; } }
        @media (min-width: 992px) { #navbar { width: 33.333vw; } }
        body.modal-open #navbar, body.modal-open .music-toggle { display: none !important; }
        .preview-notice { bottom: 72px !important; }
        @media (max-width: 768px) { .preview-notice { bottom: 80px !important; } }
        #main-slider .splide__slide { border-radius: 10px; overflow: hidden; cursor: zoom-in; }
        #thumbnail-slider .splide__slide { border-radius: 6px; overflow: hidden; opacity: .6; }
        #thumbnail-slider .splide__slide.is-active { opacity: 1; }
        @media (max-width: 768px) {
            #cover-section { min-height: calc(100dvh - 58px); }
            .music-toggle { bottom: 78px; }
            .gallery-lightbox { width: 96vw; }
        }
    </style>
</head>
<body id="kt_body" class="bg-primary">
<div class="d-flex flex-column flex-root">
    <div class="page d-flex flex-row flex-column-fluid">
        <div class="wrapper d-flex flex-column flex-row-fluid px-0" id="kt_wrapper">
            <div class="content d-flex flex-column flex-column-fluid p-0" id="kt_content">
                <div id="kt_content_container" class="container-fluid p-0 bg-primary">
                    <div class="row justify-content-end m-0 p-0">
                        <div class="col-md-6 col-lg-8 d-none d-md-block">
                            <div class="row justify-content-start w-100">
                                <div class="col-lg-8 col-md-6 h-100 bg-primary position-fixed px-0">
                                    <div class="d-flex flex-column justify-content-center align-items-center h-100 w-100 bg-backdrop">
                                        <div class="h-100 w-100 d-flex flex-column justify-content-center bg-welcome bg-black-transparent position-relative overflow-hidden backdrop-wrapper">
                                            <div class="d-flex flex-column justify-content-center align-items-center">
                                                <div class="text-size-content-backdrop text-center text-primary text-shadow">The Wedding of</div>
                                                <div class="text-size-title-backdrop text-center text-primary font-title text-shadow">{{ $brideName }} &amp; {{ $groomName }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-4 p-0 text-white position-relative" style="overflow-x: clip">
                            <div class="modal fade" id="modalInvitation" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                                <div class="modal-dialog modal-fullscreen">
                                    <div class="modal-content shadow-none bg-primary">
                                        <div class="modal-body p-0 background-welcome">
                                            <div class="row justify-content-end g-0 h-100 bg-primary" style="overflow:hidden">
                                                <div class="col-md-6 col-lg-8 d-none d-md-block">
                                                    <div class="d-flex flex-column justify-content-center align-items-center h-100 w-100 bg-backdrop">
                                                        <div class="h-100 w-100 d-flex flex-column justify-content-center bg-welcome bg-black-transparent position-relative overflow-hidden backdrop-wrapper">
                                                            <div class="text-size-content-backdrop text-center text-primary text-shadow">The Wedding of</div>
                                                            <div class="text-size-title-backdrop text-center text-primary font-title text-shadow">{{ $brideName }} &amp; {{ $groomName }}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-lg-4 position-relative">
                                                    <div class="w-100 h-100">
                                                        <div class="h-100 overflow-hidden bg-black background-cover background-1">
                                                            <div class="d-flex flex-column align-content-stretch align-items-center w-100 h-100">
                                                                <div class="flex-grow-1 my-10 px-md-5 px-3 h-100 w-100">
                                                                    <div class="d-flex w-100 justify-content-center text-white fw-bolder">The Wedding of</div>
                                                                    <div class="bg-welcome d-flex flex-column h-100 justify-content-end mb-2 overflow-hidden position-relative text-center w-100">
                                                                        <div class="py-2 text-white">
                                                                            <div class="title font-title text-center">{{ $brideName }}</div>
                                                                            <div class="font-title text-center fs-4x" style="margin:-20px 0">&amp;</div>
                                                                            <div class="title font-title text-center fs-4x">{{ $groomName }}</div>
                                                                        </div>
                                                                        <div class="d-flex mb-2 justify-content-center">
                                                                            <div class="text-size-caption fw-bolder text-white">{{ $weddingDateFormatted }}</div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="mt-auto w-100 flex-shrink-0">
                                                                    <div class="text-center pb-3">
                                                                        <button id="btn-open-invitation" type="button" data-bs-dismiss="modal" class="animate-zoom-in-out btn btn-primary btn-sm rounded">
                                                                            <i class="bi bi-envelope-heart fs-2x"></i> Buka Undangan
                                                                        </button>
                                                                    </div>
                                                                    <div class="py-3 pl-10 text-start text-white">
                                                                        <div>Kepada:</div>
                                                                        <div class="fw-boldest text-line">{{ $guestName }}</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="container-content">
                                <div class="bg-content z-index-1">
                                    <div class="text-white" id="cover" data-aos="fade-up">
                                        <div class="card h-100 overflow-hidden pb-0 border-radius-0">
                                            <div class="card-body p-0">
                                                <div class="d-flex flex-column text-center align-items-stretch justify-content-between background-cover background-2" id="cover-section">
                                                    <div class="d-flex my-10 w-100 justify-content-center text-white fw-bolder">The Wedding of</div>
                                                    <div class="d-flex flex-column justify-content-center w-100">
                                                        <div class="pt-2 text-white">
                                                            <div class="title font-title text-center">{{ $brideName }}</div>
                                                            <div class="font-title text-center fs-4x" style="margin:-20px 0">&amp;</div>
                                                            <div class="title font-title text-center fs-4x">{{ $groomName }}</div>
                                                        </div>
                                                        <div class="d-flex mb-2 justify-content-center">
                                                            <div class="text-size-caption fw-bolder text-white mx-2">{{ $weddingDateFormatted }}</div>
                                                        </div>
                                                        <div class="flex-grow-1 d-flex flex-column justify-content-center text-white">
                                                            <div class="py-5">
                                                                <div id="countdown" class="text-center d-flex justify-content-center" data-countdown-target="{{ $countdownTarget?->toIso8601String() }}">
                                                                    <div><span class="badge badge-circle badge-primary label-countdown text-size-content p-3" data-countdown-value="days">00</span><br><small class="text-size-caption">Hari</small></div>
                                                                    <div><span class="badge badge-circle badge-primary label-countdown text-size-content p-3" data-countdown-value="hours">00</span><br><small class="text-size-caption">Jam</small></div>
                                                                    <div><span class="badge badge-circle badge-primary label-countdown text-size-content p-3" data-countdown-value="minutes">00</span><br><small class="text-size-caption">Menit</small></div>
                                                                    <div><span class="badge badge-circle badge-primary label-countdown text-size-content p-3" data-countdown-value="seconds">00</span><br><small class="text-size-caption">Detik</small></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="py-5 pl-10 text-start text-white">
                                                            <div>Kepada:</div>
                                                            <div class="fw-boldest text-line">{{ $guestName }}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="detail">
                                        <div id="bride">
                                            <div class="card rounded-0">
                                                <div class="card-body p-0">
                                                    <div id="quote" class="p-15 text-black bg-secondary">
                                                        <div class="p-2 bg-quote">
                                                            <div class="pt-md-10 text-start" id="message-quote" data-aos="fade-up">
                                                                <em class="fw-normal">
                                                                    @if(! $invitation->opening_quote)
                                                                    {{ $quoteArabic }}<br><br>
                                                                    @endif
                                                                    {!! nl2br(e($quoteText)) !!}
                                                                </em>
                                                            </div>
                                                            @if($quoteSource)
                                                            <div class="fw-bold pt-5 text-start" data-aos="fade-up">{{ $quoteSource }}</div>
                                                            @endif
                                                        </div>
                                                    </div>

                                                    <div class="d-flex flex-column text-center position-relative overflow-hidden pt-10" id="detail-section">
                                                        <div class="position-relative d-flex flex-column justify-content-center align-items-center">
                                                            <div id="message-opening" class="justify-content-center d-flex align-items-center text-white" data-aos="fade-up">
                                                                بسم الله الرحمن الرحيم<br>Kami mohon do'a &amp; restunya atas pernikahan kami
                                                            </div>

                                                            <div class="d-flex flex-column justify-content-center align-items-center" id="couple">
                                                                <div class="d-flex w-80 pb-5">
                                                                    <div class="py-5 text-start">
                                                                        <div class="fw-bold bride-name font-title text-size-subtitle text-white" data-aos="fade-up">{{ $brideName }}</div>
                                                                        <div class="d-flex justify-content-center" data-aos="fade-up">
                                                                            <div class="min-w-200px w-100 py-3">
                                                                                <div class="bride-sub text-size-caption text-white">Putri dari Bapak {{ $brideFather }} &amp; Ibu {{ $brideMother }}</div>
                                                                            </div>
                                                                        </div>
                                                                        @if($brideInstagram)
                                                                        <div class="d-flex-justify-content-center mt-1" id="sosmed-1" data-aos="fade-up">
                                                                            <a href="https://instagram.com/{{ $brideInstagram }}" target="_blank" class="btn btn-icon btn-primary rounded-circle btn-sm mx-1"><span class="bi bi-instagram"></span></a>
                                                                        </div>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                                <div class="d-flex justify-content-center" data-aos="fade-up">
                                                                    <img src="{{ $invitation->bride_photo_url }}" class="w-80 rounded rounded-2" alt="{{ $brideName }}" style="object-fit:cover;object-position:top center;aspect-ratio:1/1;">
                                                                </div>
                                                                <div class="d-flex justify-content-end w-100 pt-10" data-aos="fade-up"><div class="hr-line text-white w-90" style="margin-bottom:-2px;"></div></div>
                                                            </div>

                                                            <div class="d-flex flex-column justify-content-center align-items-center pt-10">
                                                                <div class="d-flex justify-content-center" data-aos="fade-up">
                                                                    <img src="{{ $invitation->groom_photo_url }}" class="w-80 rounded rounded-2" alt="{{ $groomName }}" style="object-fit:cover;object-position:top center;aspect-ratio:1/1;">
                                                                </div>
                                                                <div class="d-flex w-80 pb-5">
                                                                    <div class="py-5 text-start">
                                                                        <div class="fw-bold bride-name font-title text-size-subtitle text-white" data-aos="fade-up">{{ $groomName }}</div>
                                                                        <div class="d-flex justify-content-center" data-aos="fade-up">
                                                                            <div class="min-w-200px w-100 py-3">
                                                                                <div class="bride-sub text-size-caption text-white">Putra dari Bapak {{ $groomFather }} &amp; Ibu {{ $groomMother }}</div>
                                                                            </div>
                                                                        </div>
                                                                        @if($groomInstagram)
                                                                        <div class="d-flex-justify-content-center mt-1" id="sosmed-2" data-aos="fade-up">
                                                                            <a href="https://instagram.com/{{ $groomInstagram }}" target="_blank" class="btn btn-icon btn-primary rounded-circle btn-sm mx-1"><span class="bi bi-instagram"></span></a>
                                                                        </div>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="d-flex justify-content-end w-100 pt-10"><div class="hr-line text-white w-90" style="margin-bottom:-2px;"></div></div>
                                                        </div>

                                                        <div id="events" class="w-100">
                                                            <div class="px-10 pt-10" data-aos="fade-up">
                                                                <div class="cover-blur-effect text-primary rounded rounded-2">
                                                                    <div class="font-title text-size-title text-start px-10 pt-10">Acara</div>
                                                                    <div class="text-start pb-5 px-10" id="message-schedule">Kami bermaksud untuk mengundang saudara/(i) dalam acara pernikahan kami pada:</div>
                                                                    <div class="container-limited-event d-flex justify-content-center mt-3 w-100" data-aos="fade-up">
                                                                        <div id="limited-event" class="d-flex gap-1 border border-dashed border-primary p-3" style="max-width:400px;border-radius:20px;">
                                                                            <div class="align-self-center icon-limited-event"><i class="bi bi-shield-lock" style="font-size:35px;"></i></div>
                                                                            <div class="py-2"><div class="text-size-caption text-limited-event">Acara ini diselenggarakan secara terbatas dan hanya diperuntukan bagi keluarga serta tamu undangan tertentu.</div></div>
                                                                        </div>
                                                                    </div>
                                                                    @foreach($events as $event)
                                                                    <div data-aos="fade-up">
                                                                        <div class="p-5 px-10 text-center">
                                                                            <div class="fw-bolder schedule-name text-size-subtitle font-content">{{ $event['title'] }}</div>
                                                                            <div class="d-flex fw-bolder justify-content-center text-size-caption align-items-center">
                                                                                <div class="schedule-date">{{ $event['date'] }}</div>&nbsp;|&nbsp;<div class="schedule-time">{{ $event['time'] }}</div>
                                                                            </div>
                                                                            <div class="schedule-location text-size-content fw-bolder mt-2">{{ $event['venue'] }}</div>
                                                                            <div class="schedule-address text-size-caption fw-light">{{ $event['address'] }}</div>
                                                                            <a class="btn btn-sm btn-primary rounded mt-2" href="{{ $event['map'] }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-geo-alt"></i> Navigasi Map</a>
                                                                            <a class="btn btn-sm btn-primary rounded mt-1" href="{{ $event['calendar'] }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-calendar-plus"></i> Simpan Tanggal</a>
                                                                        </div>
                                                                        @if(! $loop->last)<div class="d-flex justify-content-center align-items-center text-primary m-5 sparator-line"></div>@endif
                                                                    </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="card rounded-0">
                                            <div class="card-body px-0">
                                                <div class="text-center" id="story" data-aos="fade-up">
                                                    <div class="row">
                                                        <div class="col p-md-10 p-sm-5 p-0 background-lovestory">
                                                            <div class="lovestory-container">
                                                                <div class="timeline-label">
                                                                    <div class="d-flex" data-aos="fade-up">
                                                                        <div class="timeline-item flex-shrink-1 bd-highlight"><div class="timeline-badge"><i class="bi bi-heart-fill"></i></div></div>
                                                                        <div class="w-100 bd-highlight text-white font-title text-size-title">Kisah Cinta</div>
                                                                    </div>
                                                                    @forelse($storyItems as $milestone)
                                                                    <div class="d-flex align-items-center gap-5">
                                                                        <div class="timeline-badge"><i class="bi bi-heart-fill"></i></div>
                                                                        <div class="timeline-item pt-5 flex-grow-1 bd-highlight">
                                                                            <div class="timeline-content rounded rounded-2">
                                                                                <div class="p-3 text-white bg-timeline">
                                                                                    @if(! empty($milestone['photo']))
                                                                                    <div class="w-100 h-200px rounded rounded-1" style="background-image:url('{{ $milestone['photo'] }}');background-size:cover;background-position:center;"></div>
                                                                                    @endif
                                                                                    <div class="p-3"><div class="text-size-content fw-bold">{{ $milestone['title'] ?? 'Momen' }}</div></div>
                                                                                    <div class="overflow-auto pe-3 ps-3 pb-3 text-size-caption">{{ $milestone['description'] ?? '' }}</div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    @empty
                                                                    <div class="text-white text-size-content py-5">{{ $invitation->love_story ?: 'Kisah kami masih terus ditulis.' }}</div>
                                                                    @endforelse
                                                                    <div class="timeline-item"><div class="timeline-badge"><i class="bi bi-heart-fill"></i></div></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="card rounded-0 text-primary">
                                            <div class="card-body">
                                                <div class="cover-blur-effect rounded rounded-2" id="gallery-section">
                                                    <div class="px-10 text-white d-flex flex-column justify-content-end" data-aos="fade-up">
                                                        <div class="text-center text-primary" id="gallery">
                                                            <div class="text-center font-title py-5 text-size-title shadow-title">Galeri</div>
                                                            <div class="splide mt-5" id="main-slider">
                                                                <div class="splide__track"><ul class="splide__list">
                                                                    @foreach($gallery as $photo)
                                                                    <li class="splide__slide"><img src="{{ $photo }}" alt="{{ $invitation->couple_title }}" loading="lazy"></li>
                                                                    @endforeach
                                                                </ul></div>
                                                            </div>
                                                            <div class="splide mt-3" id="thumbnail-slider">
                                                                <div class="splide__track"><ul class="splide__list">
                                                                    @foreach($gallery as $photo)
                                                                    <li class="splide__slide"><img src="{{ $photo }}" alt="" loading="lazy"></li>
                                                                    @endforeach
                                                                </ul></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="pt-10"><div class="d-flex justify-content-center gap-20"><div class="bg-black rounded-circle" style="width:10px;height:10px;"></div><div class="bg-white rounded-circle" style="width:10px;height:10px;"></div><div class="bg-secondary rounded-circle" style="width:10px;height:10px;"></div></div></div>
                                            </div>
                                        </div>

                                        <div id="gift">
                                            <div class="py-10">
                                                <div class="cover-blur-effect text-white pb-15 rounded rounded-2 mx-10">
                                                    <div class="d-flex flex-column justify-content-end align-items-center rounded rounded-2">
                                                        <div class="w-80">
                                                            <div class="font-title text-size-title text-center text-white">RSVP</div>
                                                            @if(session('rsvp_success'))<div class="alert alert-success text-size-caption mt-3">{{ session('rsvp_success') }}</div>@endif
                                                            <div class="p-10 px-10">
                                                                <div class="text-center row justify-content-center" data-aos="fade-up">
                                                                    <button class="btn bg-white text-black py-5" data-bs-toggle="modal" data-bs-target="#modalRSVP"><span>Konfirmasi Kehadiran</span></button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-center gap-20" data-aos="fade-up"><div class="bg-black rounded-circle" style="width:10px;height:10px;"></div><div class="bg-white rounded-circle" style="width:10px;height:10px;"></div><div class="bg-secondary rounded-circle" style="width:10px;height:10px;"></div></div>
                                            <div id="gift-section">
                                                <div class="d-flex flex-column justify-content-end pt-0 text-primary">
                                                    <div class="cover-blur-effect text-white pb-15 rounded rounded-2 d-flex flex-column justify-content-end p-5 m-10" data-aos="fade-up">
                                                        <div class="py-5">
                                                            <div class="font-title text-size-title text-center text-white">Kado</div>
                                                            <div class="text-center row justify-content-center mt-10 px-10">
                                                                <button class="btn btn-flex bg-white rounded-1 flex-column fs-7 mb-5 w-7 text-black" data-bs-toggle="modal" data-bs-target="#modalGift">
                                                                    <span class="bi bi-gift-fill fs-3x text-secondary"></span><span>Kirim Kado</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="px-10 py-5" id="gift_registry">
                                                <div class="cover-blur-effect text-white rounded rounded-2 d-flex flex-column justify-content-end" data-aos="fade-up">
                                                    <div class="px-10">
                                                        <div class="font-title text-size-title text-center text-white text-shadow">Daftar Kado</div>
                                                        <div class="p-10">
                                                            <button type="button" class="btn btn-primary btn-flex flex-column w-100 mb-5 fs-7 rounded rounded-1" data-static-registry><span class="bi bi-gifts fs-3x my-2"></span><span>Lihat Daftar Kado</span></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="py-10"><div class="d-flex justify-content-center gap-20"><div class="bg-black rounded-circle" style="width:10px;height:10px;"></div><div class="bg-white rounded-circle" style="width:10px;height:10px;"></div><div class="bg-secondary rounded-circle" style="width:10px;height:10px;"></div></div></div>
                                        </div>

                                        <div id="wish" class="position-relative text-center">
                                            <div class="p-10">
                                                <div class="cover-blur-effect rounded rounded-2">
                                                    <div class="px-10 py-20" id="wish-section">
                                                        <div class="text-white font-title text-size-title">Ucapan &amp; Doa</div>
                                                        @if(session('wish_success'))<div class="alert alert-success text-size-caption mt-3">{{ session('wish_success') }}</div>@endif
                                                        <form action="{{ route('invitation.wish', $invitation->invitation_code) }}" method="POST">
                                                            @csrf
                                                            <div class="mt-5 text-start">
                                                                <input type="text" name="guest_name" value="{{ old('guest_name', $guestName !== 'Tamu Undangan' ? $guestName : '') }}" placeholder="Nama Anda" class="form-control mb-2 rounded rounded-sm text-primary border border-wish bg-transparent text-size-content" required maxlength="100">
                                                                <textarea name="message" class="form-control h-150px rounded rounded-sm text-primary border border-wish bg-transparent text-size-content" placeholder="Tulis ucapan &amp; doa" required maxlength="500">{{ old('message') }}</textarea>
                                                            </div>
                                                            <button type="submit" class="btn bg-white rounded w-100 mt-2 text-black rounded-1 text-size-content"><i class="bi bi-chat-heart"></i> Kirim Ucapan</button>
                                                        </form>
                                                        <div class="py-3 mt-2"><div class="scroll mh-500px">
                                                            @forelse($wishes as $wish)
                                                            <div class="rounded rounded-sm p-3 mb-2 bg-secondary text-black">
                                                                <div class="fw-bold text-start text-size-content">{{ $wish->guest_name }}</div>
                                                                <div class="fw-light mb-1 text-start text-size-caption"><i class="bi bi-clock-history me-1"></i>{{ $wish->created_at?->format('l, d F Y H:i:s') }}</div>
                                                                <div class="text-start text-size-content">{{ $wish->message }}</div>
                                                            </div>
                                                            @empty
                                                            @foreach($demoWishes as $wish)
                                                            <div class="rounded rounded-sm p-3 mb-2 bg-secondary text-black">
                                                                <div class="fw-bold text-start text-size-content">{{ $wish['name'] }}</div>
                                                                <div class="fw-light mb-1 text-start text-size-caption"><i class="bi bi-clock-history me-1"></i>{{ $wish['date'] }}</div>
                                                                <div class="text-start text-size-content">{{ $wish['message'] }}</div>
                                                            </div>
                                                            @endforeach
                                                            @if(count($demoWishes) === 0)<div class="text-white text-size-caption py-3">Belum ada ucapan. Jadilah yang pertama.</div>@endif
                                                            @endforelse
                                                        </div></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div id="closing" class="d-flex flex-column text-center pb-0 position-relative">
                                            <div class="h-100 w-100 position-relative">
                                                <div class="card rounded-0">
                                                    <div class="card-body p-0 text-white">
                                                        <div class="d-flex flex-column justify-content-center pt-10">
                                                            <div class="px-10">
                                                                <div class="cover-blur-effect text-white rounded rounded-2">
                                                                    <div class="px-10">
                                                                        <div class="text-center"><img src="{{ $dresscodeImage }}" alt="Dresscode dan area parkir" class="closing-photo"></div>
                                                                    </div>
                                                                </div>
                                                                <div class="cover-blur-effect rounded rounded-2 my-10">
                                                                    <div class="px-10">
                                                                        <div class="text-center" id="prokes">
                                                                            <div class="text-size-title text-center font-title mb-5 text-white">Protokol Kesehatan</div>
                                                                            <div class="text-white">Acara ini diselenggarakan dengan mematuhi protokol kesehatan.</div>
                                                                            <div class="row g-10 justify-content-center mt-4">
                                                                                <div class="col-6 p-5"><div class="health-icon"><i class="bi bi-heart-pulse"></i></div><div class="fs-7 mt-2">Datang dengan Badan Sehat</div></div>
                                                                                <div class="col-6 p-5"><div class="health-icon"><i class="bi bi-droplet"></i></div><div class="fs-7 mt-2">Menjaga Kebersihan Area</div></div>
                                                                                <div class="col-6 p-5"><div class="health-icon"><i class="bi bi-wind"></i></div><div class="fs-7 mt-2">Terapkan Etika Batuk/Bersin</div></div>
                                                                                <div class="col-6 p-5"><div class="health-icon"><i class="bi bi-people"></i></div><div class="fs-7 mt-2">Saling Menghormati &amp; Peduli</div></div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div id="message-closing">Atas kehadiran saudara/(i) &amp; Do'a restunya, kami ucapkan terimakasih</div>
                                                            </div>
                                                            <div class="d-flex justify-content-end w-100 pt-10"><div class="hr-line text-white w-90"></div></div>
                                                            <div class="px-10">
                                                                <div id="closing-thanks" class="pt-10">Hormat Kami</div>
                                                                <div id="closing-title" class="fw-bolder">{{ $brideName }} &amp; {{ $groomName }}</div>
                                                                <div id="closing-also_invited_by" class="mt-5">Turut Mengundang:</div>
                                                                <div id="closing-invited_by" class="fw-bolder">Keluarga Bapak {{ $groomFather }} &amp; Ibu {{ $groomMother }}<br>Keluarga Bapak {{ $brideFather }} &amp; Ibu {{ $brideMother }}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="text-center py-10" id="footer">
                                            <div class="pb-10 text-primary">
                                                <span class="fw-bolder" id="footer-title">{{ $invitation->couple_title }} E-Invitation</span><br>
                                                Made with <span class="heart">❤</span> somewhere in the world<br>
                                                <span class="fw-light">Powered by</span><br>
                                                <a href="{{ route('home') }}" class="text-primary fw-light">Weddintation</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<nav id="navbar" class="navbar navbar-light invitation-quick-nav">
    <div class="bg-navigation p-2 d-flex shadow justify-content-center text-center">
        <ul class="nav nav-pills">
            <li class="nav-item"><a class="nav-link" href="#cover-section" aria-label="Cover"><span class="bi bi-file-earmark-text fs-3"></span></a></li>
            <li class="nav-item"><a class="nav-link" href="#couple" aria-label="Mempelai"><span class="bi bi-heart fs-3"></span></a></li>
            <li class="nav-item"><a class="nav-link" href="#gallery" aria-label="Galeri"><span class="bi bi-images fs-3"></span></a></li>
            <li class="nav-item"><a class="nav-link" href="#gift" aria-label="Kado"><span class="bi bi-gift fs-3"></span></a></li>
            <li class="nav-item"><a class="nav-link" href="#wish-section" aria-label="Ucapan"><span class="bi bi-chat-quote fs-3"></span></a></li>
        </ul>
    </div>
</nav>

<div class="modal fade" id="modalRSVP" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('invitation.rsvp', $invitation->invitation_code) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title font-title text-size-subtitle">Konfirmasi Kehadiran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    @if($errors->any())<div class="alert alert-danger text-size-caption">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
                    <div class="mb-3"><label class="form-label">Nama</label><input type="text" name="name" class="form-control" value="{{ old('name', $guestName !== 'Tamu Undangan' ? $guestName : '') }}" required maxlength="100"></div>
                    <div class="mb-3"><label class="form-label">Phone / WhatsApp</label><input type="tel" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="Opsional" maxlength="20"></div>
                    <div class="mb-3"><label class="form-label">Kehadiran</label><select name="rsvp_status" class="form-control" required><option value="" disabled {{ old('rsvp_status') ? '' : 'selected' }}>Pilih kehadiran</option><option value="attending" {{ old('rsvp_status') === 'attending' ? 'selected' : '' }}>Hadir</option><option value="not_attending" {{ old('rsvp_status') === 'not_attending' ? 'selected' : '' }}>Tidak Hadir</option><option value="maybe" {{ old('rsvp_status') === 'maybe' ? 'selected' : '' }}>Belum Pasti</option></select></div>
                    <div class="mb-3"><label class="form-label">Jumlah Orang</label><input type="number" name="attending_count" class="form-control" value="{{ old('attending_count', 1) }}" min="1" max="10"></div>
                    <div class="mb-3"><label class="form-label">Ucapan &amp; Doa</label><textarea name="message" class="form-control" rows="3" maxlength="500">{{ old('message') }}</textarea></div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-wedding">Kirim Konfirmasi</button>
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalGift" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-title text-size-subtitle">Kado</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="fw-bolder fs-3">Kado Cashless</div>
                <div class="fs-8 mb-3">Anda dapat mengirimkan kado cashless. Pilih metode pembayaran di bawah.</div>
                @if(count($banks) > 0)
                <div class="accordion" id="giftAccordion">
                    @foreach($banks as $bank)
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="giftHeading{{ $loop->iteration }}">
                            <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#giftBody{{ $loop->iteration }}" aria-expanded="{{ $loop->first ? 'true' : 'false' }}">
                                @if($bank['logo'])<img src="{{ $bank['logo'] }}" class="gift-logo me-2" alt="{{ $bank['name'] }}">@endif
                                <span class="fw-bold">{{ $bank['name'] }}</span>
                            </button>
                        </h2>
                        <div id="giftBody{{ $loop->iteration }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" data-bs-parent="#giftAccordion">
                            <div class="accordion-body text-center">
                                <div class="fw-boldest fs-4 mt-3">{{ $bank['name'] }}</div>
                                <div class="fs-8 fw-light">Nama Rekening</div>
                                <div class="fs-5">{{ $bank['owner'] }}</div>
                                <div class="fs-8 fw-light mt-3">Nomor Rekening</div>
                                <div class="d-flex justify-content-center align-items-center gap-2">
                                    <div class="fs-5 fw-bold">{{ $bank['number'] }}</div>
                                    <button type="button" class="btn btn-clean py-0 px-2" data-copy-bank="{{ $bank['number'] }}" aria-label="Salin rekening"><i class="bi bi-copy"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-center">Informasi rekening belum tersedia.</p>
                @endif
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button></div>
        </div>
    </div>
</div>

<dialog id="galleryLightbox" class="gallery-lightbox">
    <button type="button" class="gallery-close" data-lightbox-close aria-label="Tutup">&times;</button>
    <img alt="" data-lightbox-img>
</dialog>

<button type="button" id="musicToggle" class="music-toggle" aria-label="Putar musik"><i class="bi bi-music-note-beamed"></i></button>
<audio id="bgMusic" src="{{ $musicUrl }}" preload="auto" loop></audio>
<div id="toastMessage" class="toast-message" role="status" aria-live="polite"></div>
<div class="motion-reveal" hidden aria-hidden="true"></div>

<script src="{{ asset('assets/themes/timeless-noir/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/themes/timeless-noir/js/aos.js') }}"></script>
<script src="{{ asset('assets/themes/timeless-noir/js/splide.min.js') }}"></script>
<script src="{{ asset('assets/themes/timeless-noir/js/theme.js') }}"></script>
</body>
</html>
