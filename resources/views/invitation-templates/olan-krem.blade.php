@php
    $guestName = $guestName ?? request('to', request('guest', 'Tamu Undangan'));
    $brideName = $invitation->bride_name ?: 'Mempelai Wanita';
    $groomName = $invitation->groom_name ?: 'Mempelai Pria';
    $isDemo = ! $invitation->exists;

    $instagram = function (?string $value): ?string {
        if (! $value) return null;
        $value = preg_replace('~^https?://(www\.)?instagram\.com/~i', '', trim($value));
        $value = trim($value, "@/ \t\n\r\0\x0B");
        return $value !== '' ? $value : null;
    };
    $brideInstagram = $instagram($invitation->bride_instagram);
    $groomInstagram = $instagram($invitation->groom_instagram);

    $formatIndo = function ($date): string {
        if (! $date) return '-';
        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        return $days[$date->dayOfWeek].', '.$date->format('d').' '.$months[$date->month].' '.$date->format('Y');
    };
    $formatDateOnly = function ($date): string {
        if (! $date) return '-';
        $months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        return $date->format('d').' '.$months[$date->month].' '.$date->format('Y');
    };

    $weddingDate = $invitation->wedding_date;
    $akadDate = $invitation->akad_date ?: $weddingDate;
    $weddingTime = $invitation->wedding_time ? substr((string) $invitation->wedding_time, 0, 5) : '10:00';
    $akadTime = $invitation->akad_time ? substr((string) $invitation->akad_time, 0, 5) : $weddingTime;
    $countdownTarget = $weddingDate
        ? $weddingDate->copy()->setTimeFromTimeString($weddingTime)->toIso8601String()
        : null;

    $venueName = $invitation->venue_name ?: 'Lokasi Acara';
    $venueAddress = $invitation->venue_address ?: '-';
    $receptionVenue = $invitation->reception_venue ?: $venueName;
    $receptionAddress = $invitation->reception_address ?: $venueAddress;

    $mapUrl = function ($name, $address, $fallback = null) {
        if ($fallback) return $fallback;
        $query = trim(($name ?? '').' '.($address ?? ''));
        return $query !== '' ? 'https://www.google.com/maps?q='.rawurlencode($query) : '#';
    };
    $akadMapUrl = $mapUrl($venueName, $venueAddress, $invitation->venue_map_link);
    $receptionMapUrl = $mapUrl($receptionVenue, $receptionAddress, $invitation->venue_map_link);

    $calendarUrl = '#';
    if ($weddingDate) {
        try {
            $calendarStart = $weddingDate->copy()->setTimeFromTimeString($weddingTime);
        } catch (\Throwable $e) {
            $calendarStart = $weddingDate->copy()->setTime(10, 0);
        }
        $calendarEnd = $calendarStart->copy()->addHours(3);
        $calendarUrl = 'https://www.google.com/calendar/render?action=TEMPLATE&text='.rawurlencode($invitation->couple_title.' Wedding')
            .'&dates='.$calendarStart->format('Ymd\THis').'/'.$calendarEnd->format('Ymd\THis')
            .'&ctz=Asia/Jakarta&location='.rawurlencode(trim($venueName.' '.$venueAddress))
            .'&details='.rawurlencode($invitation->couple_title.' Wedding');
    }

    $quoteText = $invitation->opening_quote ?: 'Dan di antara tanda-tanda kekuasaan-Nya diciptakan-Nya untukmu pasangan hidup dari jenismu sendiri supaya kamu dapat ketenangan hati dan dijadikannya kasih sayang di antara kamu.';
    $quoteSource = $invitation->opening_quote ? null : 'Q.S. Ar-Rum: 21';

    $brideParents = 'Putri dari Bapak '.($invitation->bride_father ?: '-').' & Ibu '.($invitation->bride_mother ?: '-');
    $groomParents = 'Putra dari Bapak '.($invitation->groom_father ?: '-').' & Ibu '.($invitation->groom_mother ?: '-');

    $storyItems = [];
    foreach ($invitation->love_story_milestones ?? [] as $milestone) {
        $photo = $milestone['photo'] ?? null;
        $storyItems[] = [
            'title' => $milestone['title'] ?? 'Momen',
            'date' => $milestone['date'] ?? '',
            'description' => $milestone['description'] ?? '',
            'photo' => $photo
                ? (str_starts_with($photo, 'http') ? $photo : asset('storage/'.$photo))
                : $invitation->cover_photo_url,
        ];
    }
    if (! $storyItems && $invitation->love_story) {
        $storyItems[] = [
            'title' => 'Kisah Kami',
            'date' => '',
            'description' => $invitation->love_story,
            'photo' => $invitation->cover_photo_url,
        ];
    }
    if (! $storyItems && $isDemo) {
        $storyItems[] = [
            'title' => 'Pertama Bertemu',
            'date' => '2019',
            'description' => 'Bertemu di bangku kuliah dan tumbuh bersama.',
            'photo' => $invitation->cover_photo_url,
        ];
    }

    $gallery = array_slice($invitation->gallery_photo_urls ?? [], 0, 6);
    if (count($gallery) === 0) {
        $gallery = [$invitation->cover_photo_url];
    }

    $wishes = $invitation->wishes ?? collect();
    $demoWishes = $isDemo && count($wishes) === 0 ? [
        ['name' => 'Samsul', 'message' => 'Selamat menempuh hidup baru, semoga sakinah mawaddah warahmah.'],
        ['name' => 'Uiiiii', 'message' => 'Bahagia selalu ya kalian berdua!'],
    ] : [];

    $banks = [];
    if ($invitation->bank_name) {
        $banks[] = [
            'name' => $invitation->bank_name,
            'number' => $invitation->bank_account_number,
            'holder' => $invitation->bank_account_name,
        ];
    }
    if ($invitation->bank_name_2) {
        $banks[] = [
            'name' => $invitation->bank_name_2,
            'number' => $invitation->bank_account_number_2,
            'holder' => $invitation->bank_account_name_2,
        ];
    }

    $musicUrl = $invitation->background_music_url;
    $musicType = $invitation->background_music_type;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="{{ $invitation->couple_title }} - Undangan Pernikahan">
    <title>Olan Krem - {{ $invitation->couple_title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Infant:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Cormorant:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/themes/olan-krem/css/universal.css') }}?v=2">
    <link rel="stylesheet" href="{{ asset('assets/themes/olan-krem/css/global.css') }}?v=2">
    <link rel="stylesheet" href="{{ asset('assets/themes/olan-krem/css/theme.css') }}?v=2">
    <style>
        body.olan {
            --background-primary: #EEE8E5; --background-primary-rgb: 238, 232, 229;
            --background-secondary: #E4D5C0; --background-secondary-rgb: 228, 213, 192;
            --background-tertiary: #7E3942; --background-tertiary-rgb: 126, 57, 66;
            --text-primary: #7E3942; --text-primary-rgb: 126, 57, 66;
            --text-secondary: #1E3F43; --text-secondary-rgb: 30, 63, 67;
            --text-tertiary: #EEE8E5; --text-tertiary-rgb: 238, 232, 229;
            --light-clr: #EEE8E5; --light-rgb: 238, 232, 229; --dark-rgb: 0, 0, 0;
            --button-background-primary: #700F06; --button-background-primary-rgb: 112, 15, 6;
            --button-text-primary: #EEE8E5; --button-text-primary-rgb: 238, 232, 229;
            --button-background-secondary: #EEE8E5; --button-background-secondary-rgb: 238, 232, 229;
            --button-text-secondary: #700F06; --button-text-secondary-rgb: 112, 15, 6;
            --heading-family: 'Cormorant Infant', serif; --heading-size: 40px;
            --body-text-family: 'Cormorant', serif; --body-text-size: 16px;
        }
        @media (min-width: 700px) {
            body.olan { --heading-size: 48px; --body-text-size: 18px; }
        }
        .primary-pane .bg-tc:after { background: rgba(0, 0, 0, .28); }
        .cover .bg-cover { background-image: linear-gradient(155deg, #faf4ed 0%, #f0e4d5 55%, #e5d2bc 100%); }
        section.cover .inner .head h1,
        section.cover .inner .head p { color: var(--text-primary); text-shadow: 0 1px 10px rgba(238, 232, 229, .85); }
        section.cover .inner .head .torsvp__btn { position: relative; z-index: 4; }
        .cover .head .guest-greeting {
            display: inline-block; font-size: 15px; letter-spacing: 1px;
            margin: 2px auto 6px; padding: 3px 14px; border-radius: 20px;
            background: rgba(255, 255, 255, .5);
        }
        .cover .head .guest-greeting strong { font-weight: 600; }
        @media (min-width: 961px) {
            .orn-cover-top-1 { width: 54%; right: -2%; }
            section.cover .inner .head { padding-top: 78px; }
        }
        @media (min-width: 1400px) {
            section.cover .inner .head { padding-top: 96px; }
        }
        .music-outer { left: auto; right: 20px; bottom: 20px; z-index: 9500; }
        .music-box {
            display: grid; place-items: center; border: 1px solid rgba(238, 232, 229, .7);
            border-radius: 50%; background: var(--button-background-primary); color: var(--button-text-primary);
            box-shadow: 0 8px 22px rgba(0, 0, 0, .22); font-size: 18px;
        }
        .music-box i { pointer-events: none; }
        @media (max-width: 768px) {
            .music-outer { right: 12px; bottom: calc(88px + env(safe-area-inset-bottom)); }
        }
        @media (max-width: 600px) {
            .cover .inner .head { padding-top: 86px; }
            section.cover .inner .head h1 { font-size: clamp(26px, 7.5vw, 34px); line-height: 1.05; }
            .cover .inner .body { height: 400px; max-width: 290px; }
        }
        .olan-form { display: grid; gap: 12px; }
        .olan-form .form-control { width: 100%; }
        .olan-form select.form-control { appearance: auto; }
        .olan-form .olan-submit {
            border: 0; border-radius: 24px; padding: 11px 22px; cursor: pointer;
            background: var(--button-background-primary); color: var(--button-text-primary);
            font-family: var(--body-text-family); font-size: var(--body-text-size); letter-spacing: 1px;
        }
        .olan-form .olan-submit:hover { background: var(--button-background-secondary); color: var(--button-text-secondary); }
        .olan-form .form-row { display: grid; gap: 12px; grid-template-columns: 1fr 1fr; }
        @media (max-width: 480px) { .olan-form .form-row { grid-template-columns: 1fr; } }
        .wedding-gift-wrap { min-height: 0 !important; }
        .wedding-gift-inner { position: relative; min-height: 0 !important; padding-bottom: 40px; }
        .orn-gift-kanan { position: absolute; right: -8%; bottom: 0; width: 38%; max-width: 340px; z-index: 0; pointer-events: none; }
        .orn-gift-kanan img { width: 100%; height: auto; }
        .wedding-gift-head, .wedding-gift-body { position: relative; z-index: 1; }
        .activity-head .activity-icon.fas { width: auto; height: auto; font-size: 48px; color: var(--text-primary); }
        .activity-link { color: var(--text-primary); border-bottom-color: var(--text-primary); }
        .bank-item { cursor: pointer; }
        .bank-account-number { cursor: pointer; }
        .bank-account-number i { font-size: .75em; margin-left: 6px; opacity: .65; }
        .couple-picture-wrap {
            -webkit-mask-image: none !important; mask-image: none !important;
            inset: 9% 8% 8%; width: 84%; height: 83%; left: 8%; top: 9%;
            transform: none !important; border-radius: 50%; overflow: hidden;
        }
        .couple-info.bride .couple-picture-wrap { transform: none !important; }
        .couple-picture { border-radius: 50%; overflow: hidden; }
        .story-stack .story-chitra__slider-for__item { min-height: 480px; margin-bottom: 14px; }
        .story-stack .story-chitra__content { height: auto; min-height: 45%; padding-top: 28px; }
        .story-stack .story-chitra__caption { white-space: pre-line; }
        .gallery-lightbox {
            position: fixed; inset: 0; z-index: 10000; display: none; place-items: center;
            padding: 24px; background: rgba(15, 20, 18, .88);
        }
        .gallery-lightbox.is-open { display: grid; }
        .gallery-lightbox img { max-width: 100%; max-height: 88vh; border-radius: 12px; box-shadow: 0 20px 60px rgba(0, 0, 0, .4); }
        .gallery-lightbox button {
            position: absolute; top: 18px; right: 18px; width: 42px; height: 42px; border-radius: 50%;
            border: 1px solid rgba(255,255,255,.4); background: rgba(0,0,0,.35); color: #fff; font-size: 18px; cursor: pointer;
        }
        .rsvp-success { margin-bottom: 16px; padding: 12px 16px; border-radius: 8px; background: var(--button-background-primary); color: var(--button-text-primary); text-align: center; }
        .comment-date { display: block; margin-top: 2px; }
        .comment-item { border-bottom: 1px solid rgba(var(--text-primary-rgb), .15); padding: 14px 0; }
        .comment-item:last-child { border-bottom: 0; }
        .comment-name { display: inline-block; margin: 0; }
        .comment-caption { margin: 4px 0 0; }
        .wish-empty { text-align: center; opacity: .75; }
        .footnote-wrap { background: var(--background-primary); }
        .footnote-inner .footnote-body .preview-container:after {
            content: ""; position: absolute; inset: 0; background: rgba(30, 20, 15, .55); z-index: 0;
        }
        .footnote-head .top-text,
        .footnote-head .bottom-text,
        .footnote-head .date,
        .footnote-head .footnote-title { text-shadow: 0 1px 12px rgba(0, 0, 0, .45); }
        [data-aos] {
            opacity: 0;
            transform: translateY(26px);
            transition: opacity .85s cubic-bezier(.22, .61, .36, 1), transform .85s cubic-bezier(.22, .61, .36, 1);
            will-change: opacity, transform;
        }
        [data-aos="zoom-in"],
        [data-aos="zoom-out"],
        [data-aos="zoom-in-soft"] { transform: scale(.92); }
        [data-aos="fade-down"],
        [data-aos="fade-down-right"],
        [data-aos="fade-down-left"] { transform: translateY(-24px); }
        [data-aos="fade-right"],
        [data-aos="fade-up-right"] { transform: translateX(-24px); }
        [data-aos="fade-left"],
        [data-aos="fade-up-left"] { transform: translateX(24px); }
        [data-aos].olan-in { opacity: 1 !important; transform: none !important; }
        @media (prefers-reduced-motion: reduce) {
            [data-aos] { opacity: 1 !important; transform: none !important; transition: none !important; }
        }
        @media (max-width: 960px) {
            .primary-pane { display: none !important; }
        }
        body.locked .invitation-quick-nav { display: none !important; }
    </style>
    <noscript>
        <style>[data-aos] { opacity: 1 !important; transform: none !important; }</style>
    </noscript>
</head>
<body class="olan original" data-countdown="{{ $countdownTarget }}" style="--bg-cover: url('{{ $invitation->cover_photo_url }}');">
<section class="kat-page__side-to-side">
    <section class="primary-pane">
        <div class="inner">
            <div class="bg-tc" data-aos="zoom-out" data-aos-duration="2500"></div>
            <div class="details">
                <h1 data-aos="zoom-out" data-aos-duration="1200">{{ $invitation->couple_title }}</h1>
                <p data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">Hai<br>{{ $guestName }}</p>
            </div>
        </div>
    </section>

    <section class="secondary-pane">
        {{-- COVER --}}
        <section class="cover-outer" id="hero" data-section-order="cover">
            <section class="cover">
                <div class="bg-cover" data-aos="zoom-out" data-aos-duration="500"></div>
                <div class="inner">
                    <div class="head" data-aos="fade-down" data-aos-duration="1000">
                        <p data-aos="fade-down" data-aos-duration="3000" data-aos-delay="1000">Wedding Invitation</p>
                        <h1 data-aos="zoom-in" data-aos-duration="3200" data-aos-delay="1200">{{ $invitation->couple_title }}</h1>
                        <p class="date" data-aos="fade-up" data-aos-duration="3000" data-aos-delay="1000">{{ $formatIndo($weddingDate) }}</p>
                        <p class="guest-greeting">Kepada Yth. <strong>{{ $guestName }}</strong></p>
                        <div class="torsvp__btn-wrap" data-aos="zoom-in" data-aos-duration="3000" data-aos-delay="1000">
                            <button type="button" class="torsvp__btn" id="olanOpen">Buka Undangan</button>
                        </div>
                    </div>

                    <div class="ornaments-wrapper">
                        <div class="orn-cover-top-wrap">
                            <div class="orn-cover-top-1">
                                <div class="image-wrap" data-aos="fade-down-right" data-aos-duration="3000" data-aos-delay="1900">
                                    <img src="{{ asset('assets/themes/olan-krem/img/ranting-pohon.png') }}" alt="">
                                </div>
                            </div>
                            <div class="orn-cover-top-2">
                                <div class="image-wrap" data-aos="zoom-in" data-aos-duration="3000" data-aos-delay="2000">
                                    <img src="{{ asset('assets/themes/olan-krem/img/awan-1-min.png') }}" alt="">
                                </div>
                            </div>
                            <div class="orn-cover-top-3">
                                <div class="image-wrap" data-aos="zoom-in" data-aos-duration="3000" data-aos-delay="2000">
                                    <img src="{{ asset('assets/themes/olan-krem/img/awan-2.png') }}" alt="">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="body highlight" data-aos="zoom-out" data-aos-duration="3500" data-aos-delay="700">
                        <div class="cover-frame" id="coverFrame">
                            <div class="preview-container cover-show" id="cover-main">
                                <div class="picture mobile">
                                    <img src="{{ $invitation->cover_photo_url }}" alt="{{ $invitation->couple_title }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="ornaments-wrapper">
                        <div class="orn-cover-bottom-wrap">
                            <div class="orn-cover-bottom-event-1"><div class="image-wrap" data-aos="fade-up" data-aos-duration="3500"><img src="{{ asset('assets/themes/olan-krem/img/bunga-cover-1.png') }}" alt=""></div></div>
                            <div class="orn-cover-bottom-event-3"><div class="image-wrap" data-aos="fade-up" data-aos-duration="3500"><img src="{{ asset('assets/themes/olan-krem/img/bunga-cover-2.png') }}" alt=""></div></div>
                            <div class="orn-cover-bottom-event-2"><div class="image-wrap" data-aos="fade-up" data-aos-duration="3000"><img src="{{ asset('assets/themes/olan-krem/img/bunga-cover-kiri.png') }}" alt=""></div></div>
                            <div class="orn-cover-bottom-event-6"><div class="image-wrap" data-aos="fade-up" data-aos-duration="3000"><img src="{{ asset('assets/themes/olan-krem/img/bunga-cover-kanan.png') }}" alt=""></div></div>
                            <div class="orn-cover-bottom-event-5"><div class="image-wrap" data-aos="fade-up" data-aos-duration="3500"><img src="{{ asset('assets/themes/olan-krem/img/bunga-cover-3.png') }}" alt=""></div></div>
                            <div class="orn-cover-bottom-event-4"><div class="image-wrap" data-aos="fade-up" data-aos-duration="3000"><img src="{{ asset('assets/themes/olan-krem/img/bunga-cover-tengah.png') }}" alt=""></div></div>
                            <div class="orn-cover-bottom-event-7"><div class="image-wrap" data-aos="fade-up" data-aos-duration="3500"><img src="{{ asset('assets/themes/olan-krem/img/bunga-cover-4.png') }}" alt=""></div></div>
                        </div>
                    </div>
                </div>
            </section>
        </section>

        {{-- OPENING / QUOTE --}}
        <section class="couple-wrap" id="quote" data-section-order="quote">
            <div class="couple">
                <div class="couple-head">
                    <h1 class="couple-title" data-aos="zoom-in" data-aos-duration="1000">The Wedding Of</h1>
                    <p class="couple-description" data-aos="fade-up" data-aos-duration="1000">
                        Assalamualaikum Warahmatullahi Wabarakatuh<br>
                        Dengan memohon rahmat dan ridho Allah SWT,<br>
                        kami mengundang Anda untuk menghadiri pernikahan
                    </p>
                </div>
                <div style="max-width:700px;margin:0 auto;padding:0 24px 30px;text-align:center">
                    <p style="font-style:italic">{!! nl2br(e($quoteText)) !!}</p>
                    @if($quoteSource)
                        <p style="font-size:.85em;opacity:.8">{{ $quoteSource }}</p>
                    @endif
                </div>
            </div>
        </section>

        {{-- COUPLE --}}
        <section class="couple-wrap" id="couple" data-section-order="couple">
            <div class="couple">
                <div class="couple-body show-picture">
                    <div class="couple-info bride previewed">
                        <div class="couple-preview">
                            <div class="couple-frame">
                                <div class="couple-picture-wrap">
                                    <div class="couple-picture" data-aos="zoom-out" data-aos-duration="1500" data-aos-delay="500">
                                        <a class="img-wrap" href="{{ $invitation->bride_photo_url }}" target="_blank">
                                            <img class="img" src="{{ $invitation->bride_photo_url }}" alt="{{ $brideName }}">
                                        </a>
                                    </div>
                                </div>
                                <div class="decor-frame"><div class="image-wrap" data-aos="zoom-out" data-aos-duration="1000"><img src="{{ asset('assets/themes/olan-krem/img/frame-couple.png') }}" alt="Frame"></div></div>
                                <div class="orn-couple-1"><div class="image-wrap" data-aos="fade-right" data-aos-duration="1000"><img src="{{ asset('assets/themes/olan-krem/img/frame-mempelai-01-min.png') }}" alt=""></div></div>
                                <div class="orn-couple-4"><div class="image-wrap" data-aos="fade-right" data-aos-duration="1000" data-aos-delay="600"><img src="{{ asset('assets/themes/olan-krem/img/frame-mempelai-04-min.png') }}" alt=""></div></div>
                                <div class="orn-couple-2"><div class="image-wrap" data-aos="fade-right" data-aos-duration="1000" data-aos-delay="300"><img src="{{ asset('assets/themes/olan-krem/img/frame-mempelai-02-min.png') }}" alt=""></div></div>
                                <div class="orn-couple-3"><div class="image-wrap" data-aos="fade-right" data-aos-duration="1000" data-aos-delay="450"><img src="{{ asset('assets/themes/olan-krem/img/frame-mempelai-03-min.png') }}" alt=""></div></div>
                            </div>
                        </div>
                        <div class="couple-details">
                            <h2 class="couple-name" data-aos="fade-up" data-aos-duration="1000">{{ $brideName }}</h2>
                            <p class="couple-parents" data-aos="fade-up" data-aos-duration="1000">{{ $brideParents }}</p>
                            @if($brideInstagram)
                                <div class="couple-link-wrap" data-aos="fade-up" data-aos-duration="1000">
                                    <a href="https://www.instagram.com/{{ $brideInstagram }}" target="_blank" rel="noopener" class="couple-link">
                                        <i class="fab fa-instagram"></i> {{ '@'.$brideInstagram }}
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="separator-wrap previewed">
                        <div class="separator" data-aos="zoom-in" data-aos-duration="1500">
                            <h2 class="couple-separator">&amp;</h2>
                        </div>
                    </div>

                    <div class="couple-info groom previewed">
                        <div class="couple-preview">
                            <div class="couple-frame">
                                <div class="couple-picture-wrap">
                                    <div class="couple-picture" data-aos="zoom-out" data-aos-duration="1500" data-aos-delay="500">
                                        <a class="img-wrap" href="{{ $invitation->groom_photo_url }}" target="_blank">
                                            <img class="img" src="{{ $invitation->groom_photo_url }}" alt="{{ $groomName }}">
                                        </a>
                                    </div>
                                </div>
                                <div class="decor-frame"><div class="image-wrap" data-aos="zoom-out" data-aos-duration="1000"><img src="{{ asset('assets/themes/olan-krem/img/frame-couple.png') }}" alt="Frame"></div></div>
                                <div class="orn-couple-1"><div class="image-wrap" data-aos="fade-right" data-aos-duration="1000"><img src="{{ asset('assets/themes/olan-krem/img/frame-mempelai-01-min.png') }}" alt=""></div></div>
                                <div class="orn-couple-4"><div class="image-wrap" data-aos="fade-right" data-aos-duration="1000" data-aos-delay="600"><img src="{{ asset('assets/themes/olan-krem/img/frame-mempelai-04-min.png') }}" alt=""></div></div>
                                <div class="orn-couple-2"><div class="image-wrap" data-aos="fade-right" data-aos-duration="1000" data-aos-delay="300"><img src="{{ asset('assets/themes/olan-krem/img/frame-mempelai-02-min.png') }}" alt=""></div></div>
                                <div class="orn-couple-3"><div class="image-wrap" data-aos="fade-right" data-aos-duration="1000" data-aos-delay="450"><img src="{{ asset('assets/themes/olan-krem/img/frame-mempelai-03-min.png') }}" alt=""></div></div>
                            </div>
                        </div>
                        <div class="couple-details">
                            <h2 class="couple-name" data-aos="fade-up" data-aos-duration="1000">{{ $groomName }}</h2>
                            <p class="couple-parents" data-aos="fade-up" data-aos-duration="1000">{{ $groomParents }}</p>
                            @if($groomInstagram)
                                <div class="couple-link-wrap" data-aos="fade-up" data-aos-duration="1000">
                                    <a href="https://www.instagram.com/{{ $groomInstagram }}" target="_blank" rel="noopener" class="couple-link">
                                        <i class="fab fa-instagram"></i> {{ '@'.$groomInstagram }}
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- GALLERY --}}
        <section class="photo-wrap" id="gallery" data-section-order="gallery_photo">
            <div class="photo-inner">
                <div class="photo-head">
                    <h1 class="photo-title" data-aos="fade-up" data-aos-duration="1000">Potraits of Us</h1>
                </div>
                <div class="photo-body">
                    <div class="photo-box">
                        @foreach($gallery as $index => $photo)
                            <a href="{{ $photo }}" data-aos="zoom-in" data-aos-duration="1000" data-lightbox="{{ $photo }}" class="olan-gallery-item">
                                <img src="{{ $photo }}" alt="Galeri {{ $index + 1 }}" loading="lazy">
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- COUNTDOWN / SAVE THE DATE --}}
        <section class="save-date-wrap" id="countdown" data-section-order="save_the_date">
            <div class="save-date">
                <div class="ornaments-wrapper">
                    <div class="bg-preview-wrap">
                        <div class="bg-preview"><div class="image-wrap"><img src="{{ asset('assets/themes/olan-krem/img/bg-savedate.jpg') }}" alt=""></div></div>
                        <div class="tile"><div class="tile-bottom"><div class="image-wrap"><img src="{{ asset('assets/themes/olan-krem/img/lantai.png') }}" alt=""></div></div></div>
                    </div>
                    <div class="bottom-wrap">
                        <div class="bridge"><div class="bridge-bottom"><div class="image-wrap"><img src="{{ asset('assets/themes/olan-krem/img/jembatan.png') }}" alt=""></div></div></div>
                        <div class="stairs"><div class="stairs-bottom"><div class="image-wrap"><img src="{{ asset('assets/themes/olan-krem/img/tangga-savedate.png') }}" alt=""></div></div></div>
                    </div>
                    <div class="orn-pilar">
                        <div class="roof-top"><div class="image-wrap"><img src="{{ asset('assets/themes/olan-krem/img/ubin.png') }}" alt=""></div></div>
                        <div class="pillar-wrap">
                            <div class="pillar left"><div class="image-wrap"><img src="{{ asset('assets/themes/olan-krem/img/pilar.png') }}" alt=""></div></div>
                            <div class="pillar right"><div class="image-wrap"><img src="{{ asset('assets/themes/olan-krem/img/pilar.png') }}" alt=""></div></div>
                        </div>
                    </div>
                    <div class="bunga-upper left"><div class="image-wrap" data-aos="fade-right" data-aos-duration="1200"><img src="{{ asset('assets/themes/olan-krem/img/bunga-ubin.png') }}" alt=""></div></div>
                    <div class="bunga-upper right"><div class="image-wrap" data-aos="fade-right" data-aos-duration="1200"><img src="{{ asset('assets/themes/olan-krem/img/bunga-ubin.png') }}" alt=""></div></div>
                    <div class="orn-bunga-kiri"><div class="image-wrap"><img src="{{ asset('assets/themes/olan-krem/img/vas.png') }}" alt=""></div></div>
                    <div class="orn-bunga-kanan"><div class="image-wrap"><img src="{{ asset('assets/themes/olan-krem/img/vas.png') }}" alt=""></div></div>
                </div>

                <div class="save-date-head">
                    <h1 class="save-date-title" data-aos="zoom-in" data-aos-duration="1000">Countdown</h1>
                </div>
                <div class="save-date-body">
                    <div class="countdown">
                        <div class="count-item" data-aos="fade-down-right" data-aos-duration="1000"><h2 class="count-num count-day">0</h2><small class="count-text">Hari</small></div>
                        <div class="count-item" data-aos="fade-down-left" data-aos-duration="1000"><h2 class="count-num count-hour">0</h2><small class="count-text">Jam</small></div>
                    </div>
                </div>
                <div class="save-date-body">
                    <div class="countdown">
                        <div class="count-item" data-aos="fade-up-right" data-aos-duration="1000"><h2 class="count-num count-minute">0</h2><small class="count-text">Menit</small></div>
                        <div class="count-item" data-aos="fade-up-left" data-aos-duration="1000"><h2 class="count-num count-second">0</h2><small class="count-text">Detik</small></div>
                    </div>
                </div>
                @if($weddingDate)
                    <div class="add-to-calendar-wrap" data-aos="fade-up" data-aos-duration="1000">
                        <a class="add-to-calendar" href="{{ $calendarUrl }}" target="_blank" rel="noopener">Add to Calendar</a>
                    </div>
                @endif
            </div>
        </section>

        {{-- EVENT --}}
        <section class="agenda-wrap" id="events" data-section-order="event">
            <div class="agenda-inner">
                <div class="agenda-head">
                    <h2 class="agenda-title" data-aos="zoom-in" data-aos-duration="1500">Wedding Day</h2>
                    <p class="agenda-description" data-aos="fade-up" data-aos-duration="1200">
                        Untuk melaksanakan syariat agama-Mu, mengikuti sunnah rasul-Mu dalam membentuk keluarga yang Sakinah, Mawaddah, Warahmah yang Insya Allah akan diselenggarakan pada hari:
                    </p>
                </div>

                <div class="agenda-body">
                    <div class="event-item">
                        <div class="event-head">
                            <h3 class="event-day" data-aos="fade-up" data-aos-duration="1000">{{ $akadDate ? $akadDate->locale('id')->translatedFormat('l') : '-' }}</h3>
                            <h2 class="event-date" data-aos="fade-up" data-aos-duration="1000">{{ $formatDateOnly($akadDate) }}</h2>
                        </div>
                        <div class="activity-wrap">
                            <div class="activity-item">
                                <div class="activity-frame">
                                    <div class="frame-wrap" data-aos="zoom-in" data-aos-duration="1000"><img src="{{ asset('assets/themes/olan-krem/img/frame-agenda.png') }}" alt=""></div>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-content-inner">
                                        <div class="activity-head">
                                            <i class="fas fa-ring activity-icon" aria-hidden="true"></i>
                                            <h3 class="activity-title" data-aos="zoom-in" data-aos-duration="1000">Akad Nikah</h3>
                                            <p class="activity-time" data-aos="fade-up" data-aos-duration="1000">{{ $akadTime }} WIB</p>
                                        </div>
                                        <div class="activity-details">
                                            <p class="activity-hall" data-aos="zoom-in" data-aos-duration="1000">{{ $venueName }}</p>
                                            <p class="activity-address" data-aos="zoom-in" data-aos-duration="1000">{{ $venueAddress }}</p>
                                            <div class="activity-link-wrap" data-aos="zoom-in" data-aos-duration="1000">
                                                <a href="{{ $akadMapUrl }}" class="activity-link" target="_blank" rel="noopener">View Maps</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="ornaments-wrapper">
                                    <div class="orn-event-frame-1"><div class="image-wrap" data-aos="fade-right" data-aos-duration="1000"><img src="{{ asset('assets/themes/olan-krem/img/orn-acara-01.png') }}" alt=""></div></div>
                                    <div class="orn-event-frame-3"><div class="image-wrap" data-aos="fade-right" data-aos-duration="1000"><img src="{{ asset('assets/themes/olan-krem/img/orn-acara-03.png') }}" alt=""></div></div>
                                    <div class="orn-event-frame-2"><div class="image-wrap" data-aos="fade-up-right" data-aos-duration="1000"><img src="{{ asset('assets/themes/olan-krem/img/orn-acara-02.png') }}" alt=""></div></div>
                                    <div class="orn-event-frame-5"><div class="image-wrap" data-aos="fade-left" data-aos-duration="1000"><img src="{{ asset('assets/themes/olan-krem/img/orn-acara-04.png') }}" alt=""></div></div>
                                    <div class="orn-event-frame-4"><div class="image-wrap" data-aos="fade-up-left" data-aos-duration="1000"><img src="{{ asset('assets/themes/olan-krem/img/bunga-orange-agenda.png') }}" alt=""></div></div>
                                    <div class="orn-event-frame-6"><div class="image-wrap" data-aos="zoom-in-left" data-aos-duration="1000"><img src="{{ asset('assets/themes/olan-krem/img/merak.png') }}" alt=""></div></div>
                                </div>
                            </div>

                            <div class="activity-item">
                                <div class="activity-frame">
                                    <div class="frame-wrap" data-aos="zoom-in" data-aos-duration="1000"><img src="{{ asset('assets/themes/olan-krem/img/frame-agenda.png') }}" alt=""></div>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-content-inner">
                                        <div class="activity-head">
                                            <i class="fas fa-wine-glass activity-icon" aria-hidden="true"></i>
                                            <h3 class="activity-title" data-aos="zoom-in" data-aos-duration="1000">Resepsi</h3>
                                            <p class="activity-time" data-aos="fade-up" data-aos-duration="1000">{{ $weddingTime }} WIB</p>
                                        </div>
                                        <div class="activity-details">
                                            <p class="activity-hall" data-aos="zoom-in" data-aos-duration="1000">{{ $receptionVenue }}</p>
                                            <p class="activity-address" data-aos="zoom-in" data-aos-duration="1000">{{ $receptionAddress }}</p>
                                            <div class="activity-link-wrap" data-aos="zoom-in" data-aos-duration="1000">
                                                <a href="{{ $receptionMapUrl }}" class="activity-link" target="_blank" rel="noopener">View Maps</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="ornaments-wrapper">
                                    <div class="orn-event-frame-1"><div class="image-wrap" data-aos="fade-right" data-aos-duration="1000"><img src="{{ asset('assets/themes/olan-krem/img/orn-acara-01.png') }}" alt=""></div></div>
                                    <div class="orn-event-frame-3"><div class="image-wrap" data-aos="fade-right" data-aos-duration="1000"><img src="{{ asset('assets/themes/olan-krem/img/orn-acara-03.png') }}" alt=""></div></div>
                                    <div class="orn-event-frame-2"><div class="image-wrap" data-aos="fade-up-right" data-aos-duration="1000"><img src="{{ asset('assets/themes/olan-krem/img/orn-acara-02.png') }}" alt=""></div></div>
                                    <div class="orn-event-frame-5"><div class="image-wrap" data-aos="fade-left" data-aos-duration="1000"><img src="{{ asset('assets/themes/olan-krem/img/orn-acara-04.png') }}" alt=""></div></div>
                                    <div class="orn-event-frame-4"><div class="image-wrap" data-aos="fade-up-left" data-aos-duration="1000"><img src="{{ asset('assets/themes/olan-krem/img/bunga-orange-agenda.png') }}" alt=""></div></div>
                                    <div class="orn-event-frame-6"><div class="image-wrap" data-aos="zoom-in-left" data-aos-duration="1000"><img src="{{ asset('assets/themes/olan-krem/img/merak.png') }}" alt=""></div></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="ornaments-wrapper">
                        <div class="orn-bottom-wrap">
                            <div class="orn-bottom-event-1"><div class="image-wrap"><img src="{{ asset('assets/themes/olan-krem/img/bunga-cover-1.png') }}" alt=""></div></div>
                            <div class="orn-bottom-event-3"><div class="image-wrap"><img src="{{ asset('assets/themes/olan-krem/img/bunga-cover-2.png') }}" alt=""></div></div>
                            <div class="orn-bottom-event-2"><div class="image-wrap"><img src="{{ asset('assets/themes/olan-krem/img/bunga-cover-kiri.png') }}" alt=""></div></div>
                            <div class="orn-bottom-event-6"><div class="image-wrap"><img src="{{ asset('assets/themes/olan-krem/img/bunga-cover-kanan.png') }}" alt=""></div></div>
                            <div class="orn-bottom-event-5"><div class="image-wrap"><img src="{{ asset('assets/themes/olan-krem/img/bunga-cover-3.png') }}" alt=""></div></div>
                            <div class="orn-bottom-event-4"><div class="image-wrap"><img src="{{ asset('assets/themes/olan-krem/img/bunga-cover-tengah.png') }}" alt=""></div></div>
                            <div class="orn-bottom-event-7"><div class="image-wrap"><img src="{{ asset('assets/themes/olan-krem/img/bunga-cover-4.png') }}" alt=""></div></div>
                        </div>
                    </div>
                </div>
            </section>

        {{-- STORY --}}
        <section class="love-story-wrap" id="story" data-section-order="love_story">
            <div class="love-story-inner">
                <div class="ornaments-wrapper">
                    <div class="orn-story-top-left"><div class="image-wrap" data-aos="fade-up" data-aos-duration="1200"><img src="{{ asset('assets/themes/olan-krem/img/orn-story-kiri.png') }}" alt=""></div></div>
                    <div class="orn-story-top-right"><div class="image-wrap" data-aos="fade-down" data-aos-duration="1200"><img src="{{ asset('assets/themes/olan-krem/img/orn-story-kanan.png') }}" alt=""></div></div>
                </div>
                <div class="love-story-head">
                    <h1 class="love-story-title">Our Story</h1>
                </div>
                <div class="love-story-body">
                    <div class="story-chitra__slider-wrap story-stack">
                        @foreach($storyItems as $item)
                            <div class="story-chitra__slider-for__item" style="--story-background: url('{{ $item['photo'] }}')">
                                <div class="story-chitra__content">
                                    <h2 class="story-chitra__title" data-aos="fade-up" data-aos-duration="1000">{{ $item['title'] }}</h2>
                                    @if($item['date'])
                                        <p class="story-chitra__caption" data-aos="fade-up" data-aos-duration="1000" style="opacity:.8">{{ $item['date'] }}</p>
                                    @endif
                                    <p class="story-chitra__caption" data-aos="fade-up" data-aos-duration="1000">{{ $item['description'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- GIFT --}}
        @if(count($banks) > 0)
            <section class="wedding-gift-wrap" id="gift">
                <div class="wedding-gift-inner">
                    <div class="wedding-gift-head">
                        <h1 class="wedding-gift-title" data-aos="zoom-in" data-aos-duration="1500">Wedding Gift</h1>
                        <p class="wedding-gift-description" data-aos="fade-up" data-aos-duration="1000">
                            Doa dan kehadiran Anda adalah hadiah terindah bagi kami. Namun jika Anda ingin memberikan tanda kasih, kami menyediakan amplop digital berikut.
                        </p>
                    </div>
                    <div class="wedding-gift-body">
                        <div class="wedding-gift-form">
                            @foreach($banks as $bank)
                                <div class="bank-item show">
                                    <div class="bank-detail">
                                        <h3 class="bank-name">{{ $bank['name'] }}</h3>
                                        <div>
                                            <small class="bank-account-number-label">Nomor Rekening</small>
                                            <h4 class="bank-account-number" data-copy="{{ $bank['number'] }}">{{ $bank['number'] }} <i class="far fa-copy"></i></h4>
                                        </div>
                                        <div>
                                            <small class="bank-account-name-label">Atas Nama</small>
                                            <h4 class="bank-account-name">{{ $bank['holder'] }}</h4>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="ornaments-wrapper">
                        <div class="orn-gift-kanan"><div class="image-wrap"><img src="{{ asset('assets/themes/olan-krem/img/orn-gift-kanan.png') }}" alt=""></div></div>
                    </div>
                </div>
            </section>
        @endif

        {{-- RSVP --}}
        <section class="rsvp-wrap" id="rsvp" data-section-order="rsvp">
            <div class="rsvp-inner">
                <div class="rsvp-head">
                    <h1 class="rsvp-title" data-aos="zoom-in" data-aos-duration="1500">RSVP</h1>
                </div>
                <div class="rsvp-body">
                    @if(session('rsvp_success'))
                        <div class="rsvp-success">{{ session('rsvp_success') }}</div>
                    @endif
                    @if(session('wish_success'))
                        <div class="rsvp-success">{{ session('wish_success') }}</div>
                    @endif
                    <form method="POST" action="{{ route('invitation.rsvp', $invitation->invitation_code) }}" class="olan-form">
                        @csrf
                        <div class="form-row">
                            <input type="text" name="name" class="form-control" value="{{ old('name', $guestName !== 'Tamu Undangan' ? $guestName : '') }}" required maxlength="100" placeholder="Nama Lengkap">
                            <input type="tel" name="phone" class="form-control" value="{{ old('phone') }}" maxlength="20" placeholder="Nomor WhatsApp">
                        </div>
                        <select name="rsvp_status" class="form-control" required>
                            <option value="attending">Ya, Saya Akan Hadir</option>
                            <option value="not_attending">Maaf, Tidak Bisa Hadir</option>
                            <option value="maybe">Masih Ragu</option>
                        </select>
                        <input type="number" name="attending_count" class="form-control" value="1" min="1" max="20" placeholder="Jumlah Orang Hadir">
                        <textarea name="message" class="form-control" rows="3" maxlength="500" placeholder="Tuliskan ucapan dan doa restu..."></textarea>
                        <button type="submit" class="olan-submit"><i class="fas fa-paper-plane"></i> Kirim RSVP</button>
                    </form>
                </div>
            </div>
        </section>

        {{-- WISHES --}}
        <section class="wedding-wish-wrap" data-section-order="wedding_wish">
            <div class="wedding-wish-inner">
                <div class="wedding-wish-head">
                    <h1 class="wedding-wish-title" data-aos="fade-up" data-aos-duration="1200">Wedding Wish</h1>
                </div>
                <div class="wedding-wish-body">
                    <div class="wedding-wish-form">
                        <form method="POST" action="{{ route('invitation.wish', $invitation->invitation_code) }}">
                            @csrf
                            <div class="form-group">
                                <input type="text" name="guest_name" class="form-control guest-name" value="{{ old('guest_name', $guestName !== 'Tamu Undangan' ? $guestName : '') }}" required maxlength="100" placeholder="Nama">
                            </div>
                            <div class="form-group guest-comment-wrap">
                                <textarea class="form-control guest-comment" name="message" rows="2" required maxlength="500" placeholder="Berikan ucapan terbaik Anda..."></textarea>
                            </div>
                            <div class="submit-comment-wrap">
                                <button type="submit" class="submit submit-comment">Send</button>
                            </div>
                        </form>
                    </div>
                    <div class="comment-wrap show">
                        @forelse($wishes as $wish)
                            <div class="comment-item">
                                <div class="comment-head">
                                    <div class="ch-name-wrap">
                                        <h3 class="comment-name">{{ $wish->guest_name }}</h3>
                                        <small class="comment-date">{{ $wish->created_at?->format('d M Y, H:i') }}</small>
                                    </div>
                                </div>
                                <div class="comment-body">
                                    <p class="comment-caption">{{ $wish->message }}</p>
                                </div>
                            </div>
                        @empty
                            @foreach($demoWishes as $wish)
                                <div class="comment-item">
                                    <div class="comment-head"><div class="ch-name-wrap"><h3 class="comment-name">{{ $wish['name'] }}</h3></div></div>
                                    <div class="comment-body"><p class="comment-caption">{{ $wish['message'] }}</p></div>
                                </div>
                            @endforeach
                            @if(count($demoWishes) === 0)
                                <p class="wish-empty">Belum ada ucapan. Jadilah yang pertama memberikan doa restu.</p>
                            @endif
                        @endforelse
                    </div>
                </div>
            </div>
        </section>

        {{-- CLOSING --}}
        <section class="footnote-wrap" id="closing" data-section-order="footnote">
            <div class="footnote-inner">
                <div class="footnote-head">
                    <p class="top-text" data-aos="fade-up" data-aos-duration="1200">Wedding Invitation</p>
                    <h2 class="footnote-title" data-aos="fade-up" data-aos-duration="1200">{{ $invitation->couple_title }}</h2>
                    <p class="date" data-aos="fade-up" data-aos-duration="1200">{{ $formatIndo($weddingDate) }}</p>
                    <p class="bottom-text" data-aos="fade-up" data-aos-duration="1200">Terima kasih atas doa dan restu Anda.</p>
                </div>
                <div class="footnote-body">
                    <div class="preview-container"></div>
                </div>
                <div class="ornaments-wrapper">
                    <div class="orn-cover-top-wrap">
                        <div class="orn-cover-top-2"><div class="image-wrap"><img src="{{ asset('assets/themes/olan-krem/img/awan-1-min.png') }}" alt=""></div></div>
                        <div class="orn-cover-top-3"><div class="image-wrap"><img src="{{ asset('assets/themes/olan-krem/img/awan-2.png') }}" alt=""></div></div>
                    </div>
                </div>
                <div class="ornaments-wrapper">
                    <div class="orn-cover-bottom-wrap">
                        <div class="orn-cover-bottom-event-1"><div class="image-wrap"><img src="{{ asset('assets/themes/olan-krem/img/bunga-cover-1.png') }}" alt=""></div></div>
                        <div class="orn-cover-bottom-event-3"><div class="image-wrap"><img src="{{ asset('assets/themes/olan-krem/img/bunga-cover-2.png') }}" alt=""></div></div>
                        <div class="orn-cover-bottom-event-2"><div class="image-wrap"><img src="{{ asset('assets/themes/olan-krem/img/bunga-cover-kiri.png') }}" alt=""></div></div>
                        <div class="orn-cover-bottom-event-6"><div class="image-wrap"><img src="{{ asset('assets/themes/olan-krem/img/bunga-cover-kanan.png') }}" alt=""></div></div>
                        <div class="orn-cover-bottom-event-5"><div class="image-wrap"><img src="{{ asset('assets/themes/olan-krem/img/bunga-cover-3.png') }}" alt=""></div></div>
                        <div class="orn-cover-bottom-event-4"><div class="image-wrap"><img src="{{ asset('assets/themes/olan-krem/img/bunga-cover-tengah.png') }}" alt=""></div></div>
                        <div class="orn-cover-bottom-event-7"><div class="image-wrap"><img src="{{ asset('assets/themes/olan-krem/img/bunga-cover-4.png') }}" alt=""></div></div>
                    </div>
                </div>
            </div>
        </section>

        <footer class="footer" data-section-footer>
            <div class="footer-inner flex-column">
                <p>Undangan digital oleh</p>
                <a href="{{ route('home') }}" target="_blank" rel="noopener" style="font-family:var(--heading-family);font-size:1.3rem;color:var(--text-primary)">Weddintation</a>
            </div>
        </footer>
    </section>
</section>

@if($musicUrl)
    <div class="music-outer">
        <audio id="bgMusic" loop preload="auto"><source src="{{ $musicUrl }}" type="{{ $musicType }}"></audio>
        <button type="button" class="music-box" id="musicToggle" aria-label="Putar atau hentikan musik">
            <i class="fas fa-music" id="musicIcon"></i>
        </button>
    </div>
@endif

<div class="gallery-lightbox" id="galleryLightbox" aria-hidden="true">
    <button type="button" id="galleryClose" aria-label="Tutup galeri">&times;</button>
    <img alt="Galeri">
</div>

<script src="{{ asset('assets/themes/olan-krem/js/theme.js') }}?v=3"></script>
@include('invitation-templates.partials.quick-nav')
</body>
</html>
