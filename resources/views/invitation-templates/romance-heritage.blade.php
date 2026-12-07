@php
    $guestName = $guestName ?? request('to', request('guest', 'Tamu Undangan'));

    $brideInitial = mb_strtoupper(mb_substr($invitation->bride_name ?? 'B', 0, 1));
    $groomInitial = mb_strtoupper(mb_substr($invitation->groom_name ?? 'B', 0, 1));

    $weddingTime = $invitation->wedding_time ? substr((string) $invitation->wedding_time, 0, 5) : '10:00';
    $akadTime = $invitation->akad_time ? substr((string) $invitation->akad_time, 0, 5) : $weddingTime;

    $formatDate = function ($date) {
        if (! $date) {
            return null;
        }
        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        return $days[$date->dayOfWeek].', '.$date->format('d').' '.$months[(int) $date->format('m')].' '.$date->format('Y');
    };

    $akadDate = $invitation->akad_date ?? $invitation->wedding_date;
    $akadDateFormatted = $formatDate($akadDate) ?? '-';

    $countdownTarget = null;
    if ($invitation->wedding_date) {
        try {
            $countdownTarget = $invitation->wedding_date->copy()->setTimeFromTimeString($weddingTime);
        } catch (\Throwable $e) {
            $countdownTarget = $invitation->wedding_date->copy()->setTime(10, 0);
        }
    }

    $mapQuery = trim(implode(' ', array_filter([$invitation->venue_name, $invitation->venue_address])));
    $mapUrl = $invitation->venue_map_link ?: ($mapQuery !== '' ? 'https://www.google.com/maps?q='.rawurlencode($mapQuery) : null);

    $gallery = array_slice($invitation->gallery_photo_urls ?? [], 0, 9);

    $bankLogo = function (?string $name): ?string {
        $name = strtolower($name ?? '');
        if (str_contains($name, 'bca')) {
            return asset('assets/themes/romance-heritage/img/bca.webp');
        }
        if (str_contains($name, 'bri')) {
            return asset('assets/themes/romance-heritage/img/bri.webp');
        }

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
            if (file_exists(public_path($musicFile))) {
                $musicSource = $musicFile;
                break;
            }
        }
    }

    $musicUrl = null;
    $musicType = 'audio/mpeg';
    if ($musicSource) {
        $musicUrl = str_starts_with($musicSource, 'http')
            ? $musicSource
            : (str_starts_with($musicSource, 'music/') ? asset($musicSource) : asset('storage/'.$musicSource));
        $musicExtension = strtolower(pathinfo(parse_url($musicSource, PHP_URL_PATH) ?: $musicSource, PATHINFO_EXTENSION));
        $musicType = in_array($musicExtension, ['m4a', 'mp4'], true) ? 'audio/mp4' : 'audio/mpeg';
    }

    $quoteText = $invitation->opening_quote ?: '“Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang.”';
    $quoteSource = $invitation->opening_quote ? null : 'Q.S. Ar-Rum: 21';

    $weddingDateShort = $invitation->wedding_date ? $invitation->wedding_date->format('d-m-Y') : '-';
    $akadTimeDisplay = str_replace(':', '.', $akadTime);
    $wishCount = $invitation->wishes?->count() ?? 0;

    $longNames = mb_strlen(($invitation->bride_name ?? '').($invitation->groom_name ?? '')) > 14;
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="{{ $invitation->couple_title }} — Undangan Pernikahan">
    <title>{{ $invitation->couple_title }} — Romance Heritage</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Infant:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Pinyon+Script&family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&family=Roboto+Slab:wght@300;400;500;700&family=Urbanist:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/themes/romance-heritage/css/frontend.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/romance-heritage/css/post-14.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/romance-heritage/css/widget-heading.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/romance-heritage/css/widget-spacer.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/romance-heritage/css/widget-image.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/romance-heritage/css/widget-countdown.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/romance-heritage/css/widget-icon-box.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/romance-heritage/css/widget-image-box.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/romance-heritage/css/widget-social-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/romance-heritage/css/e-animation-grow.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/romance-heritage/css/fadeInUp.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/romance-heritage/css/zoomIn.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/romance-heritage/css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/romance-heritage/css/saic_style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/romance-heritage/css/post-3735.css') }}">
    <style>
        html, body { margin: 0; padding: 0; }
        *, *::before, *::after { box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #FFFCF3; color: #3a2a26; }
        body.locked { overflow: hidden; }
        img { max-width: 100%; height: auto; }
        .elementor-heading-title { overflow-wrap: anywhere; }

        .elementor-3735 .elementor-element.elementor-element-16a06e56 { background-image: url('{{ $invitation->cover_photo_url }}') !important; }
        .elementor-3735 .elementor-element.elementor-element-2d43f08 { background-image: url('{{ $invitation->cover_photo_url }}') !important; }
        .elementor-3735 .elementor-element.elementor-element-203d650f { background-image: url('{{ $invitation->cover_photo_url }}') !important; }
        .elementor-3735 .elementor-element.elementor-element-24f88295 { background-image: url('{{ $invitation->bride_photo_url }}') !important; }
        .elementor-3735 .elementor-element.elementor-element-b361394 { background-image: url('{{ $invitation->groom_photo_url }}') !important; }
        .elementor-3735 .elementor-element.elementor-element-61a73c04::before { background-image: url('{{ $invitation->cover_photo_url }}') !important; }

        .gallery-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; width: 100%; }
        .gallery-tile { display: block; padding: 0; border: 0; border-radius: 10px; overflow: hidden; background: #000; cursor: pointer; aspect-ratio: 3 / 4; }
        .gallery-tile img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .45s ease; }
        .gallery-tile:hover img { transform: scale(1.05); }
        .gallery-lightbox { width: min(92vw, 560px); max-height: 92vh; padding: 0; border: 0; border-radius: 12px; background: transparent; }
        .gallery-lightbox::backdrop { background: rgba(0, 0, 0, .86); }
        .gallery-lightbox img { display: block; width: 100%; max-height: 86vh; object-fit: contain; border-radius: 12px; }
        .gallery-lightbox .gallery-close { position: fixed; top: 14px; right: 14px; width: 40px; height: 40px; border: 1px solid rgba(255, 255, 255, .5); border-radius: 50%; background: rgba(0, 0, 0, .45); color: #fff; font-size: 26px; line-height: 1; cursor: pointer; }

        .wish-avatar { float: left; width: 28px; height: 28px; margin-top: 5px; border-radius: 50%; background: #98121C; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 600; }
        .wish-alert { margin: 0 0 14px; padding: 10px 14px; border-radius: 6px; background: #E8F5E9; color: #1B5E20; font-size: .85rem; }
        .wish-alert.error { background: #FDECEA; color: #B71C1C; }
        .wish-empty { padding: 16px 20px; margin: 0; color: #9DA8B7; font-style: italic; }
        .gift-logo { max-height: 38px; width: auto; object-fit: contain; }
        .gift-bank-name { padding-top: 4px; font-family: 'Poppins', sans-serif; font-size: 15px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: #98121C; text-align: end; }
        .gift-separator { height: 1px; margin: 10px 0; background: rgba(152, 18, 28, .16); }

        #audio-container { display: flex; align-items: center; justify-content: center; line-height: 0; }
        #audio-container svg { width: 20px; height: 20px; fill: #fff; display: block; }
        #mute-sound { animation: batak-spin 4s linear infinite; }
        @keyframes batak-spin { to { transform: rotate(360deg); } }

        body.long-names .elementor-element-7e624958 .elementor-heading-title,
        body.long-names .elementor-element-52fff868 .elementor-heading-title,
        body.long-names .elementor-element-2221828a .elementor-heading-title,
        body.long-names .elementor-element-2118a33f .elementor-heading-title,
        body.long-names .elementor-element-75612e4f .elementor-heading-title,
        body.long-names .elementor-element-706c26f7 .elementor-heading-title { font-size: 22px !important; line-height: 1.25 !important; }
        body.long-names .elementor-element-7b815a5f,
        body.long-names .elementor-element-bbc36cf,
        body.long-names .elementor-element-716e0412 { flex-direction: column; gap: 2px !important; }
        body.long-names .elementor-element-5eaf049a .elementor-heading-title,
        body.long-names .elementor-element-feb4983 .elementor-heading-title { font-size: 34px !important; line-height: 1.2 !important; }
        body.long-names .elementor-element-2af76450 .elementor-heading-title,
        body.long-names .elementor-element-71c37974 .elementor-heading-title,
        body.long-names .elementor-element-5d0d113 .elementor-heading-title { font-size: 24px !important; line-height: 1.2 !important; }

        @media (max-width: 768px) {
            .elementor-3735 .elementor-element.elementor-element-2570f3b8 { bottom: calc(84px + env(safe-area-inset-bottom)) !important; }
        }
    </style>
</head>
<body class="locked elementor-default elementor-template-full-width elementor-kit-14 elementor-page-3735{{ $longNames ? ' long-names' : '' }}">
<div data-elementor-type="single-post" data-elementor-id="3735" class="elementor elementor-3735 elementor-location-single post-47040 post type-post status-publish format-standard has-post-thumbnail hentry category-pernikahan-murah pernikahan-murah-heritage-batak" data-elementor-post-type="elementor_library">
			<main class="elementor-element elementor-element-53ef9f30 e-con-full e-flex e-con e-parent e-lazyloaded" data-id="53ef9f30" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
		<div class="elementor-element elementor-element-6f5dba64 e-con-full e-flex e-con e-child" data-id="6f5dba64" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
		<section class="elementor-element elementor-element-127b36cb e-con-full elementor-hidden-mobile elementor-hidden-tablet e-flex e-con e-child" data-id="127b36cb" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
		<article class="elementor-element elementor-element-16a06e56 e-con-full e-flex e-con e-child" data-id="16a06e56" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;position&quot;:&quot;fixed&quot;,&quot;jet_parallax_layout_list&quot;:[]}">
		<div class="elementor-element elementor-element-650c6129 e-con-full e-flex e-con e-child" data-id="650c6129" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
		<div class="elementor-element elementor-element-635ab7d2 e-con-full e-flex e-con e-child" data-id="635ab7d2" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
				<div class="elementor-element elementor-element-78d494e elementor-widget elementor-widget-heading" data-id="78d494e" data-element_type="widget" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">The Wedding of</h2>				</div>
		<div class="elementor-element elementor-element-7b815a5f e-con-full e-flex e-con e-child aos-init aos-animate" data-id="7b815a5f" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000">
				<div class="elementor-element elementor-element-7e624958 elementor-widget elementor-widget-heading" data-id="7e624958" data-element_type="widget" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">{{ $invitation->bride_name }}</h2>				</div>
				<div class="elementor-element elementor-element-4bbca47 elementor-widget elementor-widget-heading" data-id="4bbca47" data-element_type="widget" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">&amp;</h2>				</div>
				<div class="elementor-element elementor-element-52fff868 elementor-widget elementor-widget-heading" data-id="52fff868" data-element_type="widget" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">{{ $invitation->groom_name }}</h2>				</div>
				</div>
				<div class="elementor-element elementor-element-4c711fd3 elementor-widget elementor-widget-heading" data-id="4c711fd3" data-element_type="widget" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">{{ $weddingDateShort }}</h2>				</div>
				</div>
				</div>
				</article>
				</section>
		<section class="elementor-element elementor-element-56e90197 e-con-full e-flex e-con e-child" data-id="56e90197" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
		<div class="elementor-element elementor-element-7f91b3e e-con-full e-flex e-con e-child" data-id="7f91b3e" data-element_type="container" data-settings="{&quot;position&quot;:&quot;fixed&quot;,&quot;jet_parallax_layout_list&quot;:[]}">
		

		<div class="elementor-element elementor-element-63323645 e-con-full e-flex e-con e-child" data-id="63323645" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;jet_parallax_layout_list&quot;:[]}">
				</div>
				</div>
				
		@if($musicUrl)
		<div class="elementor-element elementor-element-2570f3b8 elementor-fixed elementor-view-default elementor-widget elementor-widget-weddingpress-audio music-player" data-id="2570f3b8" data-element_type="widget" data-widget_type="weddingpress-audio.default">
			<div class="elementor-widget-container">
				<div id="audio-container" class="audio-box">
					<audio id="song" loop preload="none">
						<source src="{{ $musicUrl }}" type="{{ $musicType }}">
					</audio>
					<div class="elementor-icon-wrapper" id="unmute-sound">
						<div class="elementor-icon elementor-animation-grow">
							<svg aria-hidden="true" class="e-font-icon-svg" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8zm115.7 272l-176 101c-15.8 8.8-35.7-2.5-35.7-21V152c0-18.4 19.8-29.8 35.7-21l176 107c16.4 9.2 16.4 32.9 0 42z"></path></svg>
						</div>
					</div>
					<div class="elementor-icon-wrapper" id="mute-sound" style="display:none">
						<div class="elementor-icon elementor-animation-grow">
							<svg aria-hidden="true" class="e-font-icon-svg" viewBox="0 0 496 512" xmlns="http://www.w3.org/2000/svg"><path d="M248 8C111 8 0 119 0 256s111 248 248 248 248-111 248-248S385 8 248 8zM88 256H56c0-105.9 86.1-192 192-192v32c-88.2 0-160 71.8-160 160zm160 96c-53 0-96-43-96-96s43-96 96-96 96 43 96 96-43 96-96 96zm0-128c-17.7 0-32 14.3-32 32s14.3 32 32 32 32-14.3 32-32-14.3-32-32-32z"></path></svg>
						</div>
					</div>
				</div>
			</div>
		</div>
		@endif

		<article class="elementor-element elementor-element-2d43f08 e-con-full e-flex e-con e-child" id="hero" data-id="2d43f08" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;jet_parallax_layout_list&quot;:[]}">
		<div class="elementor-element elementor-element-7759a800 e-con-full e-flex e-con e-child" data-id="7759a800" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
				<div class="elementor-element elementor-element-6d2a7bf4 elementor-widget elementor-widget-heading" data-id="6d2a7bf4" data-element_type="widget" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">The Wedding of</h2>				</div>
		<div class="elementor-element elementor-element-bbc36cf e-con-full e-flex e-con e-child aos-init aos-animate" data-id="bbc36cf" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000">
				<div class="elementor-element elementor-element-2221828a elementor-widget elementor-widget-heading" data-id="2221828a" data-element_type="widget" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">{{ $invitation->bride_name }}</h2>				</div>
				<div class="elementor-element elementor-element-2b7fdf42 elementor-widget elementor-widget-heading" data-id="2b7fdf42" data-element_type="widget" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">&amp;</h2>				</div>
				<div class="elementor-element elementor-element-2118a33f elementor-widget elementor-widget-heading" data-id="2118a33f" data-element_type="widget" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">{{ $invitation->groom_name }}</h2>				</div>
				</div>
				<div class="elementor-element elementor-element-585486e elementor-widget elementor-widget-spacer" data-id="585486e" data-element_type="widget" data-widget_type="spacer.default">
							<div class="elementor-spacer">
			<div class="elementor-spacer-inner"></div>
		</div>
						</div>
		<div class="elementor-element elementor-element-36a58803 e-con-full e-flex e-con e-child" data-id="36a58803" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
				<div class="elementor-element elementor-element-5e8ba3fe elementor-widget elementor-widget-heading" data-id="5e8ba3fe" data-element_type="widget" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">Kepada Yth.</h2>				</div>
				<div class="elementor-element elementor-element-7041903c elementor-widget elementor-widget-heading" data-id="7041903c" data-element_type="widget" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">{{ $guestName }}</h2>				</div>
				<div class="elementor-element elementor-element-2e5cd21f elementor-widget elementor-widget-html" data-id="2e5cd21f" data-element_type="widget" data-widget_type="html.default">
					
				</div>
				</div>
				<div class="elementor-element elementor-element-f6f6588 elementor-align-center elementor-widget elementor-widget-button" data-id="f6f6588" data-element_type="widget" id="openBtn" data-widget_type="button.default">
										<a class="elementor-button elementor-button-link elementor-size-sm" href="#open" onclick="openInvitation(event)">
						<span class="elementor-button-content-wrapper">
						<span class="elementor-button-icon">
				<svg aria-hidden="true" class="e-font-icon-svg e-far-envelope" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M464 64H48C21.49 64 0 85.49 0 112v288c0 26.51 21.49 48 48 48h416c26.51 0 48-21.49 48-48V112c0-26.51-21.49-48-48-48zm0 48v40.805c-22.422 18.259-58.168 46.651-134.587 106.49-16.841 13.247-50.201 45.072-73.413 44.701-23.208.375-56.579-31.459-73.413-44.701C106.18 199.465 70.425 171.067 48 152.805V112h416zM48 400V214.398c22.914 18.251 55.409 43.862 104.938 82.646 21.857 17.205 60.134 55.186 103.062 54.955 42.717.231 80.509-37.199 103.053-54.947 49.528-38.783 82.032-64.401 104.947-82.653V400H48z"></path></svg>			</span>
									<span class="elementor-button-text">Buka Undangan</span>
					</span>
					</a>
								</div>
				</div>
				</article>
		<div class="elementor-element elementor-element-75a97a7c e-con-full e-flex e-con e-child" data-id="75a97a7c" data-element_type="container" id="open" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
		<div class="elementor-element elementor-element-1bea83f9 e-con-full e-flex e-con e-child" data-id="1bea83f9" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
				<div class="elementor-element elementor-element-22dafba8 animated-slow elementor-widget elementor-widget-heading animated zoomIn" data-id="22dafba8" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:14000}" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">The Wedding of</h2>				</div>
				<div class="elementor-element elementor-element-75612e4f animated-slow elementor-widget elementor-widget-heading animated zoomIn" data-id="75612e4f" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:14000}" data-widget_type="heading.default">
					<h3 class="elementor-heading-title elementor-size-default">{{ $invitation->bride_name }}</h3>				</div>
				<div class="elementor-element elementor-element-7e7ecb4e animated-slow elementor-widget elementor-widget-heading animated zoomIn" data-id="7e7ecb4e" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:14000}" data-widget_type="heading.default">
					<h3 class="elementor-heading-title elementor-size-default">&amp;</h3>				</div>
				<div class="elementor-element elementor-element-706c26f7 animated-slow elementor-widget elementor-widget-heading animated zoomIn" data-id="706c26f7" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:14000}" data-widget_type="heading.default">
					<h3 class="elementor-heading-title elementor-size-default">{{ $invitation->groom_name }}</h3>				</div>
				<div class="elementor-element elementor-element-a6343d1 animated-slow elementor-widget elementor-widget-heading animated zoomIn" data-id="a6343d1" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:14000}" data-widget_type="heading.default">
					<h3 class="elementor-heading-title elementor-size-default">{{ $weddingDateShort }}</h3>				</div>
				<div class="elementor-element elementor-element-79d1686d animated-slow elementor-align-center elementor-widget elementor-widget-lottie animated zoomIn" data-id="79d1686d" data-element_type="widget" data-settings="{&quot;source&quot;:&quot;external_url&quot;,&quot;source_external_url&quot;:{&quot;url&quot;:&quot;https:\/\/lottie.host\/24e139ef-ceee-4da1-aaa3-b0b33b954b5d\/aaRD0yIk4z.json&quot;,&quot;is_external&quot;:&quot;&quot;,&quot;nofollow&quot;:&quot;&quot;,&quot;custom_attributes&quot;:&quot;&quot;},&quot;loop&quot;:&quot;yes&quot;,&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:14000,&quot;link_to&quot;:&quot;none&quot;,&quot;trigger&quot;:&quot;arriving_to_viewport&quot;,&quot;viewport&quot;:{&quot;unit&quot;:&quot;%&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:{&quot;start&quot;:0,&quot;end&quot;:100}},&quot;play_speed&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:1,&quot;sizes&quot;:[]},&quot;start_point&quot;:{&quot;unit&quot;:&quot;%&quot;,&quot;size&quot;:0,&quot;sizes&quot;:[]},&quot;end_point&quot;:{&quot;unit&quot;:&quot;%&quot;,&quot;size&quot;:100,&quot;sizes&quot;:[]},&quot;renderer&quot;:&quot;svg&quot;}" data-widget_type="lottie.default">
					<div style="text-align:center"><img src="{{ asset('assets/themes/romance-heritage/img/BATAK-ICON.webp') }}" alt="" style="width:120px;height:auto;opacity:.92"></div>
				</div>
				</div>
				</div>
		<article class="elementor-element elementor-element-5ab7b61b e-con-full e-flex e-con e-child" id="quote" data-id="5ab7b61b" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;jet_parallax_layout_list&quot;:[]}">
		<div class="elementor-element elementor-element-4eaaeec1 e-con-full e-flex e-con e-child" data-id="4eaaeec1" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[],&quot;background_background&quot;:&quot;classic&quot;}">
		<div class="elementor-element elementor-element-500ccd00 e-con-full e-flex e-con e-child aos-init" data-id="500ccd00" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000">
		<div class="elementor-element elementor-element-203d650f e-con-full e-flex e-con e-child" data-id="203d650f" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;jet_parallax_layout_list&quot;:[]}">
				<div class="elementor-element elementor-element-31af9c42 elementor-widget elementor-widget-spacer" data-id="31af9c42" data-element_type="widget" data-widget_type="spacer.default">
							<div class="elementor-spacer">
			<div class="elementor-spacer-inner"></div>
		</div>
						</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-6ce5173d e-con-full e-flex e-con e-child aos-init" data-id="6ce5173d" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;jet_parallax_layout_list&quot;:[]}" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000">
		<div class="elementor-element elementor-element-56b0a7ec e-con-full e-flex e-con e-child aos-init" data-id="56b0a7ec" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000">
				<div class="elementor-element elementor-element-e373329 elementor-widget elementor-widget-heading" data-id="e373329" data-element_type="widget" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">{{ $brideInitial }}</h2>				</div>
				<div class="elementor-element elementor-element-5489d5c8 elementor-widget elementor-widget-heading" data-id="5489d5c8" data-element_type="widget" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">&amp;</h2>				</div>
				<div class="elementor-element elementor-element-26488d1f elementor-widget elementor-widget-heading" data-id="26488d1f" data-element_type="widget" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">{{ $groomInitial }}</h2>				</div>
				</div>
				<div class="elementor-element elementor-element-3254f9bc elementor-widget elementor-widget-text-editor" data-id="3254f9bc" data-element_type="widget" data-widget_type="text-editor.default">
									{!! nl2br(e($quoteText)) !!}@if($quoteSource)<br><br>{{ $quoteSource }}@endif
								</div>
				</div>
				</div>
				</article>
		<article class="elementor-element elementor-element-a4b2aeb e-con-full e-flex e-con e-child" id="couple" data-id="a4b2aeb" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
		<div class="elementor-element elementor-element-77c6e4db e-con-full e-flex e-con e-child" data-id="77c6e4db" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
		<div class="elementor-element elementor-element-6f07e189 e-con-full e-flex e-con e-child aos-init" data-id="6f07e189" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;jet_parallax_layout_list&quot;:[]}" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000">
		<div class="elementor-element elementor-element-80424d8 e-con-full e-flex e-con e-child" data-id="80424d8" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
				<div class="elementor-element elementor-element-63f69f60 elementor-widget elementor-widget-image" data-id="63f69f60" data-element_type="widget" data-widget_type="image.default">
															<img fetchpriority="high" width="684" height="827" src="{{ asset('assets/themes/romance-heritage/img/BATAK-ICON.webp') }}" class="attachment-large size-large wp-image-2021" alt="">															</div>
				<div class="elementor-element elementor-element-2b8166eb elementor-widget elementor-widget-heading aos-init" data-id="2b8166eb" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">We are<br>Getting Married!</h2>				</div>
				<div class="elementor-element elementor-element-3388ea29 elementor-widget elementor-widget-heading aos-init" data-id="3388ea29" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">Maha Suci Allah yang telah menciptakan makhluk-Nya berpasang-pasangan. Ya Allah semoga ridho-Mu tercurah mengiringi pernikahan kami.</h2>				</div>
				</div>
		<div class="elementor-element elementor-element-464bf896 e-con-full e-flex e-con e-child" data-id="464bf896" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
		<div class="elementor-element elementor-element-66e9f0db e-con-full e-flex e-con e-child aos-init" data-id="66e9f0db" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;jet_parallax_layout_list&quot;:[]}" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000">
		<div class="elementor-element elementor-element-24f88295 e-con-full e-flex e-con e-child aos-init" data-id="24f88295" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;jet_parallax_layout_list&quot;:[]}" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000">
				<div class="elementor-element elementor-element-ac6571b elementor-widget elementor-widget-spacer" data-id="ac6571b" data-element_type="widget" data-widget_type="spacer.default">
							<div class="elementor-spacer">
			<div class="elementor-spacer-inner"></div>
		</div>
						</div>
				</div>
				<div class="elementor-element elementor-element-fb6b8d elementor-widget elementor-widget-image aos-init" data-id="fb6b8d" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="image.default">
															<img width="1129" height="1606" src="{{ asset('assets/themes/romance-heritage/img/BATAK-COUPLE-4.webp') }}" class="attachment-full size-full wp-image-2022" alt="">															</div>
		<div class="elementor-element elementor-element-1dd1280a e-con-full e-flex e-con e-child" data-id="1dd1280a" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
				<div class="elementor-element elementor-element-5eaf049a elementor-widget elementor-widget-heading aos-init" data-id="5eaf049a" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="heading.default">
					<h3 class="elementor-heading-title elementor-size-default">{{ $invitation->bride_name }}</h3>				</div>
				
				<div class="elementor-element elementor-element-35b9a406 elementor-widget elementor-widget-heading aos-init" data-id="35b9a406" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="heading.default">
					<p class="elementor-heading-title elementor-size-default">Putri dari</p>				</div>
				<div class="elementor-element elementor-element-4f8fda0e elementor-widget elementor-widget-heading aos-init" data-id="4f8fda0e" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="heading.default">
					<p class="elementor-heading-title elementor-size-default">Bapak {{ $invitation->bride_father ?: '-' }} &amp; Ibu {{ $invitation->bride_mother ?: '-' }}</p>				</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-425885b2 elementor-widget elementor-widget-heading aos-init" data-id="425885b2" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">&amp;</h2>				</div>
		<div class="elementor-element elementor-element-58a22ef2 e-con-full e-flex e-con e-child aos-init" data-id="58a22ef2" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;jet_parallax_layout_list&quot;:[]}" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000">
		<div class="elementor-element elementor-element-b361394 e-con-full e-flex e-con e-child aos-init" data-id="b361394" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;jet_parallax_layout_list&quot;:[]}" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000">
				<div class="elementor-element elementor-element-74d0830e elementor-widget elementor-widget-spacer" data-id="74d0830e" data-element_type="widget" data-widget_type="spacer.default">
							<div class="elementor-spacer">
			<div class="elementor-spacer-inner"></div>
		</div>
						</div>
				</div>
				<div class="elementor-element elementor-element-4adfe8b4 elementor-widget elementor-widget-image aos-init" data-id="4adfe8b4" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="image.default">
															<img width="1129" height="1606" src="{{ asset('assets/themes/romance-heritage/img/BATAK-COUPLE-2.webp') }}" class="attachment-full size-full wp-image-2024" alt="">															</div>
		<div class="elementor-element elementor-element-42d87fcd e-con-full e-flex e-con e-child" data-id="42d87fcd" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
				<div class="elementor-element elementor-element-feb4983 elementor-widget elementor-widget-heading aos-init" data-id="feb4983" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="heading.default">
					<h3 class="elementor-heading-title elementor-size-default">{{ $invitation->groom_name }}</h3>				</div>
				
				<div class="elementor-element elementor-element-726964a elementor-widget elementor-widget-heading aos-init" data-id="726964a" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="heading.default">
					<p class="elementor-heading-title elementor-size-default">Putra dari</p>				</div>
				<div class="elementor-element elementor-element-768ab4c5 elementor-widget elementor-widget-heading aos-init" data-id="768ab4c5" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="heading.default">
					<p class="elementor-heading-title elementor-size-default">Bapak {{ $invitation->groom_father ?: '-' }} &amp; Ibu {{ $invitation->groom_mother ?: '-' }}</p>				</div>
				</div>
				</div>
				</div>
				</div>
				</div>
				</article>
		<article class="elementor-element elementor-element-ff35ef2 e-con-full e-flex e-con e-child" id="date" data-id="ff35ef2" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;jet_parallax_layout_list&quot;:[]}">
		<div class="elementor-element elementor-element-8e0aff8 e-con-full e-flex e-con e-child" data-id="8e0aff8" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[],&quot;background_background&quot;:&quot;classic&quot;}">
		<div class="elementor-element elementor-element-1197d2a1 e-con-full e-flex e-con e-child" data-id="1197d2a1" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
				<div class="elementor-element elementor-element-426d6b35 elementor-widget elementor-widget-image aos-init" data-id="426d6b35" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="image.default">
															<img loading="lazy" width="684" height="827" src="{{ asset('assets/themes/romance-heritage/img/BATAK-ICON.webp') }}" class="attachment-full size-full wp-image-2021" alt="">															</div>
				<div class="elementor-element elementor-element-4feb3ea5 elementor-widget elementor-widget-heading aos-init" data-id="4feb3ea5" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">Save the Date</h2>				</div>
				@if($countdownTarget)
<div class="elementor-element elementor-element-102ba394 elementor-countdown--label-block elementor-widget elementor-widget-countdown aos-init" data-id="102ba394" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="countdown.default">
							<div class="elementor-countdown-wrapper" data-date="{{ $countdownTarget?->timestamp ?? 0 }}">
			<div class="elementor-countdown-item"><span class="elementor-countdown-digits elementor-countdown-days">04</span> <span class="elementor-countdown-label">Hari</span></div><div class="elementor-countdown-item"><span class="elementor-countdown-digits elementor-countdown-hours">18</span> <span class="elementor-countdown-label">Jam</span></div><div class="elementor-countdown-item"><span class="elementor-countdown-digits elementor-countdown-minutes">04</span> <span class="elementor-countdown-label">Menit</span></div><div class="elementor-countdown-item"><span class="elementor-countdown-digits elementor-countdown-seconds">12</span> <span class="elementor-countdown-label">Detik</span></div>		</div>
						</div>
@endif
				<div class="elementor-element elementor-element-124a1467 elementor-widget elementor-widget-heading aos-init" data-id="124a1467" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">Maha Suci Allah yang telah menciptakan makhluk-Nya berpasang-pasangan. Ya Allah semoga ridho-Mu tercurah mengiringi pernikahan kami.</h2>				</div>
				</div>
		<div class="elementor-element elementor-element-5633a1c2 e-con-full e-flex e-con e-child" data-id="5633a1c2" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
		<div class="elementor-element elementor-element-66969e9a e-con-full e-flex e-con e-child aos-init" data-id="66969e9a" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;jet_parallax_layout_list&quot;:[]}" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000">
		<div class="elementor-element elementor-element-5c0c11f3 e-con-full e-flex e-con e-child" data-id="5c0c11f3" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;jet_parallax_layout_list&quot;:[]}">
				<div class="elementor-element elementor-element-78a2623f elementor-widget elementor-widget-heading aos-init" data-id="78a2623f" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">Akad Nikah</h2>				</div>
		<div class="elementor-element elementor-element-8922a1a e-con-full e-flex e-con e-child" data-id="8922a1a" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
				<div class="elementor-element elementor-element-bae92b elementor-widget elementor-widget-heading aos-init" data-id="bae92b" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="heading.default">
					<p class="elementor-heading-title elementor-size-default">{{ $akadDateFormatted }}</p>				</div>
				<div class="elementor-element elementor-element-79da86c8 elementor-widget elementor-widget-heading aos-init" data-id="79da86c8" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="heading.default">
					<p class="elementor-heading-title elementor-size-default">{{ $akadTimeDisplay }}</p>				</div>
				</div>
				<div class="elementor-element elementor-element-3b99b020 elementor-view-default elementor-position-block-start elementor-mobile-position-block-start elementor-widget elementor-widget-icon-box aos-init" data-id="3b99b020" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="icon-box.default">
							<div class="elementor-icon-box-wrapper">

						<div class="elementor-icon-box-icon">
				<span class="elementor-icon">
				<svg aria-hidden="true" class="e-font-icon-svg e-fas-map-marker-alt" viewBox="0 0 384 512" xmlns="http://www.w3.org/2000/svg"><path d="M172.268 501.67C26.97 291.031 0 269.413 0 192 0 85.961 85.961 0 192 0s192 85.961 192 192c0 77.413-26.97 99.031-172.268 309.67-9.535 13.774-29.93 13.773-39.464 0zM192 272c44.183 0 80-35.817 80-80s-35.817-80-80-80-80 35.817-80 80 35.817 80 80 80z"></path></svg>				</span>
			</div>
			
						<div class="elementor-icon-box-content">

									<h3 class="elementor-icon-box-title">
						<span>
							{{ $invitation->venue_name ?: 'Lokasi Acara' }}						</span>
					</h3>
				
									<p class="elementor-icon-box-description">
						{{ $invitation->venue_address ?: '-' }}					</p>
				
			</div>
			
		</div>
						</div>
				@if($mapUrl)
				<div class="elementor-element elementor-element-30444167 elementor-align-center wdsdv-enabled--yes elementor-widget elementor-widget-button aos-init" data-id="30444167" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="button.default">
										<a class="elementor-button elementor-button-link elementor-size-sm" href="{{ $mapUrl }}">
						<span class="elementor-button-content-wrapper">
						<span class="elementor-button-icon">
				<svg aria-hidden="true" class="e-font-icon-svg e-fas-paper-plane" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M476 3.2L12.5 270.6c-18.1 10.4-15.8 35.6 2.2 43.2L121 358.4l287.3-253.2c5.5-4.9 13.3 2.6 8.6 8.3L176 407v80.5c0 23.6 28.5 32.9 42.5 15.8L282 426l124.6 52.2c14.2 6 30.4-2.9 33-18.2l72-432C515 7.8 493.3-6.8 476 3.2z"></path></svg>			</span>
									<span class="elementor-button-text">Google Maps</span>
					</span>
					</a>
								</div>
				@endif
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-5770e16e e-con-full e-flex e-con e-child" data-id="5770e16e" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
				</div>
				</div>
				</article>
		<article class="elementor-element elementor-element-af578f6 e-con-full e-flex e-con e-child" data-id="af578f6" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
		<div class="elementor-element elementor-element-43dada80 e-con-full e-flex e-con e-child" data-id="43dada80" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
				<div class="elementor-element elementor-element-61c8b8c7 elementor-widget elementor-widget-spacer" data-id="61c8b8c7" data-element_type="widget" data-widget_type="spacer.default">
							<div class="elementor-spacer">
			<div class="elementor-spacer-inner"></div>
		</div>
						</div>
				</div>
				</article>
		<article class="elementor-element elementor-element-72ff52a8 e-con-full e-flex e-con e-child" id="gallery" data-id="72ff52a8" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
		<div class="elementor-element elementor-element-5bdbe285 e-con-full e-flex e-con e-child" data-id="5bdbe285" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
				<div class="elementor-element elementor-element-7ebebc70 elementor-widget elementor-widget-heading aos-init" data-id="7ebebc70" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">Our Gallery</h2>				</div>
				<div class="elementor-element elementor-element-7b4bcc29 elementor-widget elementor-widget-gallery animated fadeInUp" data-id="7b4bcc29" data-element_type="widget" data-settings="{&quot;gallery_layout&quot;:&quot;justified&quot;,&quot;ideal_row_height_mobile&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:180,&quot;sizes&quot;:[]},&quot;_animation_mobile&quot;:&quot;fadeInUp&quot;,&quot;ideal_row_height&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:250,&quot;sizes&quot;:[]},&quot;lazyload&quot;:&quot;yes&quot;,&quot;ideal_row_height_tablet&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:150,&quot;sizes&quot;:[]},&quot;gap&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:10,&quot;sizes&quot;:[]},&quot;gap_tablet&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:10,&quot;sizes&quot;:[]},&quot;gap_mobile&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:10,&quot;sizes&quot;:[]},&quot;link_to&quot;:&quot;file&quot;,&quot;overlay_background&quot;:&quot;yes&quot;,&quot;content_hover_animation&quot;:&quot;fade-in&quot;}" data-widget_type="gallery.default">
							
					<div class="gallery-grid">
						@foreach($gallery as $photo)
						<button type="button" class="gallery-tile" data-full="{{ $photo }}" aria-label="Foto {{ $loop->iteration }}">
							<img src="{{ $photo }}" alt="{{ $invitation->couple_title }} {{ $loop->iteration }}" loading="lazy">
						</button>
						@endforeach
					</div>
					</div>
				</div>
				</article>
		<article class="elementor-element elementor-element-3cbbb4d7 e-con-full e-flex e-con e-child" data-id="3cbbb4d7" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
				</article>
		@if(count($banks))
<article class="elementor-element elementor-element-2b7b717e e-con-full wdsdv-enabled--yes e-flex e-con e-child" id="gift" data-id="2b7b717e" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;jet_parallax_layout_list&quot;:[]}">
		<div class="elementor-element elementor-element-227855e7 e-con-full e-flex e-con e-child" data-id="227855e7" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
				<div class="elementor-element elementor-element-592d0616 elementor-view-default elementor-position-block-start elementor-mobile-position-block-start elementor-widget elementor-widget-icon-box aos-init" data-id="592d0616" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="icon-box.default">
							<div class="elementor-icon-box-wrapper">

						<div class="elementor-icon-box-icon">
				<span class="elementor-icon">
				<svg aria-hidden="true" class="e-font-icon-svg e-fas-gifts" viewBox="0 0 640 512" xmlns="http://www.w3.org/2000/svg"><path d="M240.6 194.1c1.9-30.8 17.3-61.2 44-79.8C279.4 103.5 268.7 96 256 96h-29.4l30.7-22c7.2-5.1 8.9-15.1 3.7-22.3l-9.3-13c-5.1-7.2-15.1-8.9-22.3-3.7l-32 22.9 11.5-30.6c3.1-8.3-1.1-17.5-9.4-20.6l-15-5.6c-8.3-3.1-17.5 1.1-20.6 9.4l-19.9 53-19.9-53.1C121 2.1 111.8-2.1 103.5 1l-15 5.6C80.2 9.7 76 19 79.2 27.2l11.5 30.6L58.6 35c-7.2-5.1-17.2-3.5-22.3 3.7l-9.3 13c-5.1 7.2-3.5 17.2 3.7 22.3l30.7 22H32c-17.7 0-32 14.3-32 32v352c0 17.7 14.3 32 32 32h168.9c-5.5-9.5-8.9-20.3-8.9-32V256c0-29.9 20.8-55 48.6-61.9zM224 480c0 17.7 14.3 32 32 32h160V384H224v96zm224 32h160c17.7 0 32-14.3 32-32v-96H448v128zm160-288h-20.4c2.6-7.6 4.4-15.5 4.4-23.8 0-35.5-27-72.2-72.1-72.2-48.1 0-75.9 47.7-87.9 75.3-12.1-27.6-39.9-75.3-87.9-75.3-45.1 0-72.1 36.7-72.1 72.2 0 8.3 1.7 16.2 4.4 23.8H256c-17.7 0-32 14.3-32 32v96h192V224h15.3l.7-.2.7.2H448v128h192v-96c0-17.7-14.3-32-32-32zm-272 0c-2.7-1.4-5.1-3-7.2-4.8-7.3-6.4-8.8-13.8-8.8-19 0-9.7 6.4-24.2 24.1-24.2 18.7 0 35.6 27.4 44.5 48H336zm199.2-4.8c-2.1 1.8-4.5 3.4-7.2 4.8h-52.6c8.8-20.3 25.8-48 44.5-48 17.7 0 24.1 14.5 24.1 24.2 0 5.2-1.5 12.6-8.8 19z"></path></svg>				</span>
			</div>
			
						<div class="elementor-icon-box-content">

									<h3 class="elementor-icon-box-title">
						<span>
							Love Gift						</span>
					</h3>
				
									<p class="elementor-icon-box-description">
						Tanpa mengurangi rasa hormat, bagi Bapak/Ibu/Saudara/i yang ingin memberikan tanda kasih kepada kami dapat melalui:					</p>
				
			</div>
			
		</div>
						</div>
		<div class="elementor-element elementor-element-7591e08c e-con-full e-flex e-con e-child aos-init" data-id="7591e08c" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;gradient&quot;,&quot;jet_parallax_layout_list&quot;:[]}" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000">
				@foreach($banks as $bank)
				@if($bank['logo'])
				<div class="elementor-element elementor-element-6161ac72 elementor-widget elementor-widget-image" data-id="6161ac72" data-element_type="widget" data-widget_type="image.default">
					<div class="elementor-widget-container"><img class="gift-logo" src="{{ $bank['logo'] }}" alt="{{ $bank['name'] }}"></div>
				</div>
				@else
				<div class="gift-bank-name">{{ $bank['name'] }}</div>
				@endif
				<div class="elementor-element elementor-element-469ef49 elementor-widget elementor-widget-heading" data-id="469ef49" data-element_type="widget" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">No. Rekening</h2>
				</div>
				<div class="elementor-element elementor-element-489fbdeb elementor-widget elementor-widget-heading" data-id="489fbdeb" data-element_type="widget" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">{{ $bank['number'] ?: '-' }}</h2>
				</div>
				<div class="elementor-element elementor-element-5eac66fd elementor-widget elementor-widget-heading" data-id="5eac66fd" data-element_type="widget" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">Atas Nama</h2>
				</div>
				<div class="elementor-element elementor-element-64779586 elementor-widget elementor-widget-heading" data-id="64779586" data-element_type="widget" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">{{ $bank['owner'] ?: $invitation->couple_title }}</h2>
				</div>
				@if($bank['number'])
				<div class="elementor-element elementor-element-45c6bdf6 elementor-align-justify elementor-mobile-align-justify elementor-widget elementor-widget-weddingpress-copy-text" data-id="45c6bdf6" data-element_type="widget" data-widget_type="weddingpress-copy-text.default">
					<div class="elementor-widget-container">
						<div class="elementor-button-wrapper">
							<div class="copy-content spancontent" style="display:none">{{ $bank['number'] }}</div>
							<a style="cursor:pointer" onclick="copyText(this)" data-message="berhasil disalin" class="elementor-button" role="button">
								<div class="elementor-button-content-wrapper">
									<span><svg aria-hidden="true" class="e-font-icon-svg" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M320 448v40c0 13.255-10.745 24-24 24H24c-13.255 0-24-10.745-24-24V120c0-13.255 10.745-24 24-24h72v296c0 30.879 25.121 56 56 56h168zm0-344V0H152c-13.255 0-24 10.745-24 24v368c0 13.255 10.745 24 24 24h272c13.255 0 24-10.745 24-24V128H344c-13.2 0-24-10.8-24-24zm120.971-31.029L375.029 7.029A24 24 0 0 0 358.059 0H352v96h96v-6.059a24 24 0 0 0-7.029-16.97z"></path></svg></span>
									<span class="elementor-button-text">Copy Nomor Rekening</span>
								</div>
							</a>
						</div>
					</div>
				</div>
				@endif
				@if(!$loop->last)<div class="gift-separator"></div>@endif
				@endforeach</div>
				</div>
				</article>
@endif
		<article class="elementor-element elementor-element-46699124 e-con-full e-flex e-con e-child" id="rsvp" data-id="46699124" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
		<div class="elementor-element elementor-element-72c1b7ae e-con-full e-flex e-con e-child" data-id="72c1b7ae" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
				<div class="elementor-element elementor-element-4061f40a elementor-widget elementor-widget-heading aos-init" data-id="4061f40a" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">Wishes</h2>				</div>
				<div class="elementor-element elementor-element-1796086a elementor-widget elementor-widget-heading aos-init" data-id="1796086a" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="heading.default">
					<p class="elementor-heading-title elementor-size-default">Ucapan Selamat &amp; Do'a</p>				</div>
				<div class="elementor-element elementor-element-29776e9a elementor-widget elementor-widget-wds_rsvp" data-id="29776e9a" data-element_type="widget" data-settings="{&quot;show_avatar&quot;:&quot;no&quot;}" data-widget_type="wds_rsvp.default">
				<div class="elementor-widget-container">
					<div class="saic-wrapper saic-full">
						<div class="saic-wrapper saic-default saic-border saic-full">
							<div class="saic-wrap-link">
								<a href="#wishes-form" class="saic-link saic-icon-link-true" aria-label="Ucapan">
									<i class="saico-comment"></i>
									<span>{{ $wishCount }}</span> Ucapan
								</a>
							</div>
							<div class="saic-wrap-comments" style="display:block">
								<div class="saic-wrap-form">
									<div class="saic-container-form">
										<div class="respond">
											@if(session('rsvp_success'))
											<div class="wish-alert">{{ session('rsvp_success') }}</div>
											@endif
											@if($errors->any())
											<div class="wish-alert error">
												@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
											</div>
											@endif
											<form action="{{ route('invitation.rsvp', $invitation->invitation_code) }}" method="POST" id="wishes-form">
												@csrf
												<p class="comment-form-author saic-field-1">
													<input type="text" name="name" id="wish-name" class="saic-input" aria-required="true" placeholder="Nama Anda" value="{{ old('name', $guestName !== 'Tamu Undangan' ? $guestName : '') }}" required>
												</p>
												<div class="saic-wrap-attendance">
													<select name="rsvp_status" class="saic-select" required>
														<option value="" disabled {{ old('rsvp_status') ? '' : 'selected' }}>Konfirmasi Kehadiran</option>
														<option value="attending" {{ old('rsvp_status') === 'attending' ? 'selected' : '' }}>Hadir</option>
														<option value="not_attending" {{ old('rsvp_status') === 'not_attending' ? 'selected' : '' }}>Tidak Hadir</option>
														<option value="maybe" {{ old('rsvp_status') === 'maybe' ? 'selected' : '' }}>Masih Ragu</option>
													</select>
												</div>
												<div class="saic-wrap-guest">
													<select name="attending_count" class="saic-select">
														@for($n = 1; $n <= 10; $n++)
														<option value="{{ $n }}" {{ (string) old('attending_count', 1) === (string) $n ? 'selected' : '' }}>{{ $n }} orang</option>
														@endfor
													</select>
												</div>
												<div class="saic-wrap-textarea">
													<textarea name="message" class="waci_comment saic-textarea" rows="3" placeholder="Tulis ucapan">{{ old('message') }}</textarea>
												</div>
												<div class="saic-wrap-submit">
													<p class="form-submit"><input type="submit" value="Kirim"></p>
												</div>
											</form>
										</div>
									</div>
								</div>
								<ul class="saic-container-comments" style="display:block">
									@forelse($invitation->wishes as $wish)
									<li class="saic-item-comment">
										<div class="saic-comment">
											<div class="wish-avatar">{{ mb_strtoupper(mb_substr($wish->guest_name, 0, 1)) }}</div>
											<div class="saic-comment-content">
												<div class="saic-comment-info"><span class="saic-commenter-name">{{ $wish->guest_name }}</span></div>
												<div class="saic-comment-text"><p>{!! nl2br(e($wish->message)) !!}</p></div>
												<div class="saic-comment-time">{{ $wish->created_at?->diffForHumans() }}</div>
											</div>
										</div>
									</li>
									@empty
									<li class="wish-empty">Belum ada ucapan. Jadilah yang pertama.</li>
									@endforelse
								</ul>
							</div>
						</div>
					</div>
				</div></div>
				</div>
				</article>
		<article class="elementor-element elementor-element-61a73c04 e-con-full e-flex e-con e-child" data-id="61a73c04" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;jet_parallax_layout_list&quot;:[]}">
		<div class="elementor-element elementor-element-1192d67c e-con-full e-flex e-con e-child" data-id="1192d67c" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
				<div class="elementor-element elementor-element-61b91017 elementor-widget elementor-widget-heading aos-init" data-id="61b91017" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">Terima Kasih</h2>				</div>
		<div class="elementor-element elementor-element-38ae23fe e-con-full e-flex e-con e-child" data-id="38ae23fe" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}">
				<div class="elementor-element elementor-element-2a938713 elementor-widget elementor-widget-heading aos-init" data-id="2a938713" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="heading.default">
					<p class="elementor-heading-title elementor-size-default">Kami Yang Berbahagia</p>				</div>
				</div>
		<div class="elementor-element elementor-element-716e0412 e-con-full e-flex e-con e-child aos-init" data-id="716e0412" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[]}" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000">
				<div class="elementor-element elementor-element-2af76450 elementor-widget elementor-widget-heading aos-init" data-id="2af76450" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">{{ $invitation->bride_name }}</h2>				</div>
				<div class="elementor-element elementor-element-5d0d113 elementor-widget elementor-widget-heading aos-init" data-id="5d0d113" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">&amp;</h2>				</div>
				<div class="elementor-element elementor-element-71c37974 elementor-widget elementor-widget-heading aos-init" data-id="71c37974" data-element_type="widget" data-aos="zoom-in-up" data-aos-anchor-placement="center" data-aos-duration="1000" data-widget_type="heading.default">
					<h2 class="elementor-heading-title elementor-size-default">{{ $invitation->groom_name }}</h2>				</div>
				</div>
				</div>
				</article>
		<div class="elementor-element elementor-element-335a5923 e-con-full e-flex e-con e-child" data-id="335a5923" data-element_type="container" data-settings="{&quot;jet_parallax_layout_list&quot;:[],&quot;background_background&quot;:&quot;classic&quot;}">
		<div class="elementor-element elementor-element-102a31f0 e-con-full e-flex e-con e-child" data-id="102a31f0" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;jet_parallax_layout_list&quot;:[]}">
				<div class="elementor-element elementor-element-486c1d28 elementor-widget elementor-widget-heading" data-id="486c1d28" data-element_type="widget" data-widget_type="heading.default">
					<span class="elementor-heading-title elementor-size-default">Undangan Digital oleh</span>				</div>
				<div class="elementor-element elementor-element-5527f114 elementor-position-top elementor-widget elementor-widget-image-box" data-id="5527f114" data-element_type="widget" data-widget_type="image-box.default">
					<div class="elementor-image-box-wrapper"><figure class="elementor-image-box-img"><img loading="lazy" width="500" height="500" src="{{ asset('assets/themes/romance-heritage/img/BATAK-ICON.webp') }}" class="attachment-full size-full wp-image-3511" alt="" style="width:90px;height:90px;object-fit:contain"></figure><div class="elementor-image-box-content"><h3 class="elementor-image-box-title">WEDDINTATION</h3></div></div>				</div>
				<div class="elementor-element elementor-element-2390c47d elementor-shape-circle wdsdv-enabled--yes elementor-grid-0 e-grid-align-center elementor-widget elementor-widget-social-icons" data-id="2390c47d" data-element_type="widget" data-widget_type="social-icons.default">
							<div class="elementor-social-icons-wrapper elementor-grid" role="list">
							<span class="elementor-grid-item" role="listitem">
					<a class="elementor-icon elementor-social-icon elementor-social-icon-instagram elementor-repeater-item-f92b48f" href="https://instagram.com/zkyypratama" target="_blank" rel="noopener">
						<span class="elementor-screen-only">Instagram</span>
						<svg aria-hidden="true" class="e-font-icon-svg e-fab-instagram" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"></path></svg>					</a>
				</span>
							<span class="elementor-grid-item" role="listitem">
					<a class="elementor-icon elementor-social-icon elementor-social-icon-whatsapp elementor-repeater-item-abc990c" href="https://wa.me/6289513754549" target="_blank" rel="noopener">
						<span class="elementor-screen-only">Whatsapp</span>
						<svg aria-hidden="true" class="e-font-icon-svg e-fab-whatsapp" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"></path></svg>					</a>
				</span>
							
							
					</div>
						</div>
				</div>
				</div>
		
				</section>
				</div>
				</main>
				</div>
    <dialog id="gallery-lightbox" class="gallery-lightbox" aria-label="Lihat foto">
        <button type="button" class="gallery-close" onclick="this.closest('dialog').close()" aria-label="Tutup">&times;</button>
        <img alt="Foto undangan">
    </dialog>

    @include('invitation-templates.partials.quick-nav')

    <script src="{{ asset('assets/themes/romance-heritage/js/aos.js') }}"></script>
    <script src="{{ asset('assets/themes/romance-heritage/js/theme.js') }}"></script>
</body>
</html>
