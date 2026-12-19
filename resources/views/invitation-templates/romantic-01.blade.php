<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Wedding Invitation - {{ $invitation->couple_title }}">
    <title>{{ $invitation->couple_title }} - Wedding Invitation</title>
    <style>body{margin:0;overflow-x:hidden;}</style>
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/gf-lora.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/gf-poppins.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/gf-cormorant.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/gf-playfair-display.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/gf-libre-baskerville.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/gf-bodoni-moda.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/gf-cabin.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/gf-roboto.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/gf-roboto-slab.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/bdt-uikit.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/ep-helper.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/exad-styles.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/cui_style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/style.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/theme.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/header-footer.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/frontend-lite.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/post-5.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/elementor-icons.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/swiper.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/wdp.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/guest-book.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/all.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/v4-shims.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/global.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/post-6543.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/fontawesome.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/brands.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/solid.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/regular.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/animations.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/e-gallery.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/themes/romantic-01/css/widget-icon-box.min.css') }}">
    <style>
        /* Romantic 01 runtime helpers */
        .clicktoshow2, .clicktoshow3 { cursor: pointer; }
        .showclick2, .showclick3 { display: none; }
        .elementor-invisible { visibility: hidden; }
        .elementor-animation-grow { transition: transform .3s ease; }
        .elementor-animation-grow:hover { transform: scale(1.03); }
        .guestbook-list { max-height: 270px; overflow: auto; }
        .wdp-confirm { display:inline-flex; align-items:center; gap:.3rem; margin-left:.4rem; font-size:.8rem; color:#413330; }
        .audio-box, #audio-container { cursor: pointer; }
    </style>
</head>
<body class="elementor-default elementor-template-canvas elementor-kit-5 elementor-page elementor-page-6543">
@php
    $guestName = isset($guestName) ? $guestName : request('to', request('guest', 'Tamu Undangan'));
    $musicUrl = $invitation->background_music_url;
    $musicType = $invitation->background_music_type;
@endphp
<div data-elementor-type="wp-post" data-elementor-id="6543" class="elementor elementor-6543">
						<section class="elementor-section elementor-top-section elementor-element elementor-element-ad816e7 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="ad816e7" data-element_type="section">
						<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-12be046" data-id="12be046" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-e5f411e elementor-widget elementor-widget-menu-anchor" data-id="e5f411e" data-element_type="widget" data-widget_type="menu-anchor.default">
				<div class="elementor-widget-container">
					<div class="elementor-menu-anchor" id="top"></div>
				</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-78853057 elementor-section-height-min-height elementor-section-items-bottom elementor-section-boxed elementor-section-height-default" data-id="78853057" data-element_type="section" id="home" data-settings="{&quot;background_background&quot;:&quot;slideshow&quot;,&quot;sticky&quot;:&quot;top&quot;,&quot;background_slideshow_gallery&quot;:[{&quot;id&quot;:6386,&quot;url&quot;:&quot;\/assets\/themes\/romantic-01\/img\/pexels-fadhil-wy-7163868-2.jpg&quot;},{&quot;id&quot;:6392,&quot;url&quot;:&quot;\/assets\/themes\/romantic-01\/img\/pexels-fadhil-wy-7163867-2.jpg&quot;}],&quot;background_slideshow_ken_burns&quot;:&quot;yes&quot;,&quot;background_slideshow_transition_duration&quot;:1500,&quot;background_slideshow_loop&quot;:&quot;yes&quot;,&quot;background_slideshow_slide_duration&quot;:5000,&quot;background_slideshow_slide_transition&quot;:&quot;fade&quot;,&quot;background_slideshow_ken_burns_zoom_direction&quot;:&quot;in&quot;,&quot;sticky_on&quot;:[&quot;desktop&quot;,&quot;tablet&quot;,&quot;mobile&quot;],&quot;sticky_offset&quot;:0,&quot;sticky_effects_offset&quot;:0}">
							<div class="elementor-background-overlay"></div>
							<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-7151759a" data-id="7151759a" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<section class="elementor-section elementor-inner-section elementor-element elementor-element-1998fa6 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="1998fa6" data-element_type="section">
						<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-100 elementor-inner-column elementor-element elementor-element-54fcebdb" data-id="54fcebdb" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-2f499576 elementor-widget elementor-widget-heading" data-id="2f499576" data-element_type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Pernikahan</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-59e4a480 elementor-widget elementor-widget-heading" data-id="59e4a480" data-element_type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">{{ $invitation->couple_title }}</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-d8b907e elementor-widget-divider--view-line elementor-widget elementor-widget-divider" data-id="d8b907e" data-element_type="widget" data-widget_type="divider.default">
				<div class="elementor-widget-container">
					<div class="elementor-divider">
			<span class="elementor-divider-separator">
						</span>
		</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-75050d47 elementor-widget elementor-widget-heading" data-id="75050d47" data-element_type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">{{ $invitation->wedding_date_formatted ?? "" }}</h2>		</div>
				</div>
					</div>
		</div>
					</div>
		</section>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-8e4fd5e elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="8e4fd5e" data-element_type="section" data-settings="{&quot;shape_divider_bottom&quot;:&quot;mountains&quot;}">
					<div class="elementor-shape elementor-shape-bottom" data-negative="false">
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
	<path class="elementor-shape-fill" opacity="0.33" d="M473,67.3c-203.9,88.3-263.1-34-320.3,0C66,119.1,0,59.7,0,59.7V0h1000v59.7 c0,0-62.1,26.1-94.9,29.3c-32.8,3.3-62.8-12.3-75.8-22.1C806,49.6,745.3,8.7,694.9,4.7S492.4,59,473,67.3z"/>
	<path class="elementor-shape-fill" opacity="0.66" d="M734,67.3c-45.5,0-77.2-23.2-129.1-39.1c-28.6-8.7-150.3-10.1-254,39.1 s-91.7-34.4-149.2,0C115.7,118.3,0,39.8,0,39.8V0h1000v36.5c0,0-28.2-18.5-92.1-18.5C810.2,18.1,775.7,67.3,734,67.3z"/>
	<path class="elementor-shape-fill" d="M766.1,28.9c-200-57.5-266,65.5-395.1,19.5C242,1.8,242,5.4,184.8,20.6C128,35.8,132.3,44.9,89.9,52.5C28.6,63.7,0,0,0,0 h1000c0,0-9.9,40.9-83.6,48.1S829.6,47,766.1,28.9z"/>
</svg>		</div>
					<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-2b284864" data-id="2b284864" data-element_type="column">
			<div class="elementor-widget-wrap">
							</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-174f6b45 elementor-section-height-min-height elementor-section-content-middle elementor-section-boxed elementor-section-height-default elementor-section-items-middle" data-id="174f6b45" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
							<div class="elementor-background-overlay"></div>
							<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-7131328e" data-id="7131328e" data-element_type="column" id="mempelai">
			<div class="elementor-widget-wrap elementor-element-populated">
						<section class="elementor-section elementor-inner-section elementor-element elementor-element-45aedca5 elementor-section-content-middle elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="45aedca5" data-element_type="section">
						<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-100 elementor-inner-column elementor-element elementor-element-3b362f6e" data-id="3b362f6e" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-b1f2feb animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="b1f2feb" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:100}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Pasangan</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-5406ce9f animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="5406ce9f" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Mempelai</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-799e5088 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="799e5088" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:100}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Maha Suci Allah Subhanahu wa Ta'ala yang telah menciptakan makhluk-Nya berpasang-pasangan. Ya Allah, perkenankanlah dan Ridhoilah Pernikahan Kami.</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-302ccca4 elementor-widget elementor-widget-spacer" data-id="302ccca4" data-element_type="widget" data-widget_type="spacer.default">
				<div class="elementor-widget-container">
					<div class="elementor-spacer">
			<div class="elementor-spacer-inner"></div>
		</div>
				</div>
				</div>
				<section class="elementor-section elementor-inner-section elementor-element elementor-element-50bf37c8 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="50bf37c8" data-element_type="section">
						<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-172feae3" data-id="172feae3" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<section class="elementor-section elementor-inner-section elementor-element elementor-element-799297f5 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="799297f5" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
						<div class="elementor-container elementor-column-gap-no">
					<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-2e65e5e0" data-id="2e65e5e0" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-10ae1bbe animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="10ae1bbe" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInDown&quot;,&quot;_animation_delay&quot;:500}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">{{ $invitation->groom_name }}</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-62a25a2a animated-slow elementor-widget-divider--view-line elementor-invisible elementor-widget elementor-widget-divider" data-id="62a25a2a" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:550}" data-widget_type="divider.default">
				<div class="elementor-widget-container">
					<div class="elementor-divider">
			<span class="elementor-divider-separator">
						</span>
		</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-6c6cd879 elementor-widget elementor-widget-heading" data-id="6c6cd879" data-element_type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Putra Ketiga</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-c3de0b7 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="c3de0b7" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:600}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Bapak {{ $invitation->groom_father ?? "-" }} &amp; Ibu {{ $invitation->groom_mother ?? "-" }}</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-76247251 animated-slow elementor-view-default elementor-invisible elementor-widget elementor-widget-icon" data-id="76247251" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:650}" data-widget_type="icon.default">
				<div class="elementor-widget-container">
					<div class="elementor-icon-wrapper">
			<a class="elementor-icon" href="{{ $invitation->groom_instagram ? 'https://www.instagram.com/'.ltrim($invitation->groom_instagram, '@') : '#' }}" target="_blank" rel="noopener">
			<i aria-hidden="true" class="fab fa-instagram"></i>			</a>
		</div>
				</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-6c4a7f81" data-id="6c4a7f81" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-23c7c2bd animated-slow elementor-invisible elementor-widget elementor-widget-image" data-id="23c7c2bd" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;}" data-widget_type="image.default">
				<div class="elementor-widget-container">
													<img decoding="async" src="{{ $invitation->bride_photo_url }}" alt="{{ $invitation->bride_name }}" class="attachment-large size-large">													</div>
				</div>
					</div>
		</div>
					</div>
		</section>
					</div>
		</div>
				<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-5b3329c8" data-id="5b3329c8" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-7dd0fddd animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="7dd0fddd" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:500}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">&</h2>		</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-29c1dd3a" data-id="29c1dd3a" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<section class="elementor-section elementor-inner-section elementor-element elementor-element-1ba7f696 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="1ba7f696" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
						<div class="elementor-container elementor-column-gap-no">
					<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-3aa6ed6a" data-id="3aa6ed6a" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-7ac866ea animated-slow elementor-invisible elementor-widget elementor-widget-image" data-id="7ac866ea" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;}" data-widget_type="image.default">
				<div class="elementor-widget-container">
													<img decoding="async" src="{{ $invitation->groom_photo_url }}" alt="{{ $invitation->groom_name }}" class="attachment-large size-large">													</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-5e4baca8" data-id="5e4baca8" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-7f7aa01d animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="7f7aa01d" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInDown&quot;,&quot;_animation_delay&quot;:500}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">{{ $invitation->bride_name }}</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-171f00a9 animated-slow elementor-widget-divider--view-line elementor-invisible elementor-widget elementor-widget-divider" data-id="171f00a9" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:550}" data-widget_type="divider.default">
				<div class="elementor-widget-container">
					<div class="elementor-divider">
			<span class="elementor-divider-separator">
						</span>
		</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-6d5e69e6 elementor-widget elementor-widget-heading" data-id="6d5e69e6" data-element_type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Putri Ketiga</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-307879d8 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="307879d8" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:600}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Bapak {{ $invitation->bride_father ?? "-" }} &amp; Ibu {{ $invitation->bride_mother ?? "-" }}</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-4472e968 animated-slow elementor-view-default elementor-invisible elementor-widget elementor-widget-icon" data-id="4472e968" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:650}" data-widget_type="icon.default">
				<div class="elementor-widget-container">
					<div class="elementor-icon-wrapper">
			<a class="elementor-icon" href="{{ $invitation->bride_instagram ? 'https://www.instagram.com/'.ltrim($invitation->bride_instagram, '@') : '#' }}" target="_blank" rel="noopener">
			<i aria-hidden="true" class="fab fa-instagram"></i>			</a>
		</div>
				</div>
				</div>
					</div>
		</div>
					</div>
		</section>
					</div>
		</div>
					</div>
		</section>
					</div>
		</div>
					</div>
		</section>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-29f6aacb elementor-section-content-bottom parallax elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="29f6aacb" data-element_type="section" id="2" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
							<div class="elementor-background-overlay"></div>
							<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-2c369cf" data-id="2c369cf" data-element_type="column" id="acara" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-5abee889 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="5abee889" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:100}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Hitung Mundur</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-b661231 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="b661231" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Hari Bahagia Kami</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-7b2061ac animated-slow elementor-countdown--label-block elementor-invisible elementor-widget elementor-widget-countdown" data-id="7b2061ac" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;}" data-widget_type="countdown.default">
				<div class="elementor-widget-container">
					<div class="elementor-countdown-wrapper" data-date="{{ $invitation->wedding_date ? $invitation->wedding_date->copy()->setTimeFromTimeString($invitation->wedding_time ?? "09:00")->timestamp : 0 }}">
			<div class="elementor-countdown-item"><span class="elementor-countdown-digits elementor-countdown-days"></span> <span class="elementor-countdown-label">Hari</span></div><div class="elementor-countdown-item"><span class="elementor-countdown-digits elementor-countdown-hours"></span> <span class="elementor-countdown-label">Jam</span></div><div class="elementor-countdown-item"><span class="elementor-countdown-digits elementor-countdown-minutes"></span> <span class="elementor-countdown-label">Menit</span></div><div class="elementor-countdown-item"><span class="elementor-countdown-digits elementor-countdown-seconds"></span> <span class="elementor-countdown-label">Detik</span></div>		</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-f5bd394 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="f5bd394" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:100}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">"Dan di antara tanda-tanda kekuasaan-Nya diciptakan-Nya untukmu pasangan hidup dari jenismu sendiri supaya kamu dapat ketenangan hati dan dijadikannya kasih sayang di antara kamu. Sesungguhnya yang demikian menjadi tanda-tanda kebesaran-Nya bagi orang-orang yang berpikir."</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-4d52ad1 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="4d52ad1" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">- Q.S. Ar-Rum : 21 -</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-39317ffc elementor-widget elementor-widget-spacer" data-id="39317ffc" data-element_type="widget" data-widget_type="spacer.default">
				<div class="elementor-widget-container">
					<div class="elementor-spacer">
			<div class="elementor-spacer-inner"></div>
		</div>
				</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-7569fd8 elementor-section-height-min-height elementor-section-content-middle elementor-section-boxed elementor-section-height-default elementor-section-items-middle" data-id="7569fd8" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
							<div class="elementor-background-overlay"></div>
							<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-24d6f024" data-id="24d6f024" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
			<div class="elementor-widget-wrap elementor-element-populated">
						<section class="elementor-section elementor-inner-section elementor-element elementor-element-6cc0fb19 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="6cc0fb19" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
						<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-100 elementor-inner-column elementor-element elementor-element-31e37cf7" data-id="31e37cf7" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
			<div class="elementor-widget-wrap elementor-element-populated">
					<div class="elementor-background-overlay"></div>
						<section class="elementor-section elementor-inner-section elementor-element elementor-element-2d26b082 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="2d26b082" data-element_type="section">
						<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-100 elementor-inner-column elementor-element elementor-element-192a7163" data-id="192a7163" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<section class="elementor-section elementor-inner-section elementor-element elementor-element-4a87ea27 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="4a87ea27" data-element_type="section">
						<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-100 elementor-inner-column elementor-element elementor-element-267494ad" data-id="267494ad" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-4c746e0d animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="4c746e0d" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:100}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Akad & Resepsi</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-23af2be0 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="23af2be0" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Pernikahan</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-6f47a5d8 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="6f47a5d8" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:100}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">"Cintaku kepadamu telah mewaktu
<br>
Syair ini juga akan mewaktu
<br>
Yang jelas usianya akan lebih panjang

dari usiaku dan usiamu."</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-50246ea animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="50246ea" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:100}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">W.S. Rendra</h2>		</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-inner-section elementor-element elementor-element-1aee062 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="1aee062" data-element_type="section">
						<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-7b8fbf37" data-id="7b8fbf37" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-157408f elementor-invisible elementor-widget elementor-widget-image" data-id="157408f" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:550}" data-widget_type="image.default">
				<div class="elementor-widget-container">
													<img decoding="async" src="{{ $invitation->cover_photo_url }}" alt="Cover" class="attachment-large size-large">													</div>
				</div>
				<div class="elementor-element elementor-element-8ccd16c animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="8ccd16c" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Akad</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-36856543 animated-slow elementor-widget-divider--view-line elementor-invisible elementor-widget elementor-widget-divider" data-id="36856543" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;}" data-widget_type="divider.default">
				<div class="elementor-widget-container">
					<div class="elementor-divider">
			<span class="elementor-divider-separator">
						</span>
		</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-7d18fe1a animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="7d18fe1a" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">{{ $invitation->akad_date?->translatedFormat("F") ?? $invitation->wedding_date?->translatedFormat("F") ?? "-" }}</h2>		</div>
				</div>
				<section class="elementor-section elementor-inner-section elementor-element elementor-element-5e2fec44 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="5e2fec44" data-element_type="section">
						<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-7a1093c8" data-id="7a1093c8" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-fbd37cf elementor-invisible elementor-widget elementor-widget-heading" data-id="fbd37cf" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInLeft&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">{{ $invitation->akad_date?->translatedFormat("l") ?? $invitation->wedding_date?->translatedFormat("l") ?? "-" }}</h2>		</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-710aae88" data-id="710aae88" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-2f3c5417 elementor-widget elementor-widget-counter" data-id="2f3c5417" data-element_type="widget" data-widget_type="counter.default">
				<div class="elementor-widget-container">
					<div class="elementor-counter">
						<div class="elementor-counter-number-wrapper">
				<span class="elementor-counter-number-prefix"></span>
				<span class="elementor-counter-number" data-duration="2500" data-to-value="{{ (int) ($invitation->akad_date?->format("d") ?? $invitation->wedding_date?->format("d") ?? 0) }}" data-from-value="0">{{ (int) ($invitation->akad_date?->format("d") ?? $invitation->wedding_date?->format("d") ?? 0) }}</span>
				<span class="elementor-counter-number-suffix"></span>
			</div>
		</div>
				</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-30b0d202" data-id="30b0d202" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-6037a2b1 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="6037a2b1" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInRight&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">{{ $invitation->akad_date?->format("Y") ?? $invitation->wedding_date?->format("Y") ?? "-" }}</h2>		</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				<div class="elementor-element elementor-element-638b774 elementor-widget elementor-widget-heading" data-id="638b774" data-element_type="widget" data-settings="{&quot;_animation_mobile&quot;:&quot;fadeIn&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Pukul : {{ $invitation->akad_time ?? "09:00" }} WIB</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-643b2f13 animated-slow elementor-widget-divider--view-line elementor-invisible elementor-widget elementor-widget-divider" data-id="643b2f13" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:250}" data-widget_type="divider.default">
				<div class="elementor-widget-container">
					<div class="elementor-divider">
			<span class="elementor-divider-separator">
						</span>
		</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-2c6668e2 elementor-widget elementor-widget-spacer" data-id="2c6668e2" data-element_type="widget" data-widget_type="spacer.default">
				<div class="elementor-widget-container">
					<div class="elementor-spacer">
			<div class="elementor-spacer-inner"></div>
		</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-2bbd9c7d elementor-view-default elementor-widget elementor-widget-icon" data-id="2bbd9c7d" data-element_type="widget" data-widget_type="icon.default">
				<div class="elementor-widget-container">
					<div class="elementor-icon-wrapper">
			<div class="elementor-icon">
			<i aria-hidden="true" class="fas fa-map-marker-alt"></i>			</div>
		</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-2de9c32e elementor-widget elementor-widget-heading" data-id="2de9c32e" data-element_type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">{{ $invitation->venue_name ?? "-" }}</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-775771de animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="775771de" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:100}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">{{ $invitation->venue_address ?? "-" }}</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-78dc9168 elementor-align-center animated-slow elementor-invisible elementor-widget elementor-widget-button" data-id="78dc9168" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInDown&quot;,&quot;_animation_delay&quot;:250}" data-widget_type="button.default">
				<div class="elementor-widget-container">
					<div class="elementor-button-wrapper">
			<a class="elementor-button elementor-button-link elementor-size-sm elementor-animation-grow" href="{{ $invitation->venue_map_link ?? "#" }}" target="_blank" rel="noopener">
						<span class="elementor-button-content-wrapper">
						<span class="elementor-button-icon">
				<i aria-hidden="true" class="fab fa-telegram-plane"></i>			</span>
									<span class="elementor-button-text">Lihat Lokasi</span>
					</span>
					</a>
		</div>
				</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-4255cff3" data-id="4255cff3" data-element_type="column">
			<div class="elementor-widget-wrap">
							</div>
		</div>
				<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-13e7ec6b" data-id="13e7ec6b" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-67c6190 elementor-invisible elementor-widget elementor-widget-image" data-id="67c6190" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:550}" data-widget_type="image.default">
				<div class="elementor-widget-container">
													<img decoding="async" src="{{ $invitation->gallery_photo_urls[1] ?? $invitation->cover_photo_url }}" alt="Resepsi" class="attachment-large size-large">													</div>
				</div>
				<div class="elementor-element elementor-element-516cd7c1 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="516cd7c1" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Resepsi</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-10a6c8d9 animated-slow elementor-widget-divider--view-line elementor-invisible elementor-widget elementor-widget-divider" data-id="10a6c8d9" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;}" data-widget_type="divider.default">
				<div class="elementor-widget-container">
					<div class="elementor-divider">
			<span class="elementor-divider-separator">
						</span>
		</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-6a878f77 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="6a878f77" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">{{ $invitation->wedding_date?->translatedFormat("F") ?? "-" }}</h2>		</div>
				</div>
				<section class="elementor-section elementor-inner-section elementor-element elementor-element-2fe7cd17 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="2fe7cd17" data-element_type="section">
						<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-4a3ba16c" data-id="4a3ba16c" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-433e9fb2 elementor-invisible elementor-widget elementor-widget-heading" data-id="433e9fb2" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInLeft&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">{{ $invitation->wedding_date?->translatedFormat("l") ?? "-" }}</h2>		</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-5c2a1b4e" data-id="5c2a1b4e" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-5b38ff50 elementor-widget elementor-widget-counter" data-id="5b38ff50" data-element_type="widget" data-widget_type="counter.default">
				<div class="elementor-widget-container">
					<div class="elementor-counter">
						<div class="elementor-counter-number-wrapper">
				<span class="elementor-counter-number-prefix"></span>
				<span class="elementor-counter-number" data-duration="2500" data-to-value="{{ (int) ($invitation->wedding_date?->format("d") ?? 0) }}"d") ?? 0) }}{2} data-from-value="0">{{ (int) ($invitation->wedding_date?->format("d") ?? 0) }}</span>
				<span class="elementor-counter-number-suffix"></span>
			</div>
		</div>
				</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-23f7ecbe" data-id="23f7ecbe" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-9249d08 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="9249d08" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInRight&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">{{ $invitation->wedding_date?->format("Y") ?? "-" }}</h2>		</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				<div class="elementor-element elementor-element-4b5d33fd elementor-widget elementor-widget-heading" data-id="4b5d33fd" data-element_type="widget" data-settings="{&quot;_animation_mobile&quot;:&quot;fadeIn&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Pukul : {{ $invitation->wedding_time ?? "11:00" }} WIB</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-4027f718 animated-slow elementor-widget-divider--view-line elementor-invisible elementor-widget elementor-widget-divider" data-id="4027f718" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:250}" data-widget_type="divider.default">
				<div class="elementor-widget-container">
					<div class="elementor-divider">
			<span class="elementor-divider-separator">
						</span>
		</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-712d4ce9 elementor-widget elementor-widget-spacer" data-id="712d4ce9" data-element_type="widget" data-widget_type="spacer.default">
				<div class="elementor-widget-container">
					<div class="elementor-spacer">
			<div class="elementor-spacer-inner"></div>
		</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-5c3d8314 elementor-view-default elementor-widget elementor-widget-icon" data-id="5c3d8314" data-element_type="widget" data-widget_type="icon.default">
				<div class="elementor-widget-container">
					<div class="elementor-icon-wrapper">
			<div class="elementor-icon">
			<i aria-hidden="true" class="fas fa-map-marker-alt"></i>			</div>
		</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-8a7b711 elementor-widget elementor-widget-heading" data-id="8a7b711" data-element_type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">{{ $invitation->reception_venue ?? $invitation->venue_name ?? "-" }}</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-53295cd5 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="53295cd5" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:100}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">{{ $invitation->reception_address ?? $invitation->venue_address ?? "-" }}</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-1d6a5ac1 elementor-align-center animated-slow elementor-invisible elementor-widget elementor-widget-button" data-id="1d6a5ac1" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInDown&quot;,&quot;_animation_delay&quot;:250}" data-widget_type="button.default">
				<div class="elementor-widget-container">
					<div class="elementor-button-wrapper">
			<a class="elementor-button elementor-button-link elementor-size-sm elementor-animation-grow" href="{{ $invitation->venue_map_link ?? "#" }}">
						<span class="elementor-button-content-wrapper">
						<span class="elementor-button-icon">
				<i aria-hidden="true" class="fab fa-telegram-plane"></i>			</span>
									<span class="elementor-button-text">Lihat Lokasi</span>
					</span>
					</a>
		</div>
				</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-inner-section elementor-element elementor-element-5915ad0f elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="5915ad0f" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;slideshow&quot;,&quot;background_slideshow_gallery&quot;:[{&quot;id&quot;:6388,&quot;url&quot;:&quot;\/assets\/themes\/romantic-01\/img\/pexels-fadhil-wy-7163869.jpg&quot;},{&quot;id&quot;:6389,&quot;url&quot;:&quot;\/assets\/themes\/romantic-01\/img\/pexels-fadhil-wy-7163870.jpg&quot;},{&quot;id&quot;:6390,&quot;url&quot;:&quot;\/assets\/themes\/romantic-01\/img\/pexels-fadhil-wy-7163871.jpg&quot;}],&quot;background_slideshow_transition_duration&quot;:2500,&quot;background_slideshow_loop&quot;:&quot;yes&quot;,&quot;background_slideshow_slide_duration&quot;:5000,&quot;background_slideshow_slide_transition&quot;:&quot;fade&quot;}">
						<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-100 elementor-inner-column elementor-element elementor-element-c763eeb" data-id="c763eeb" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-92d2e47 elementor-widget elementor-widget-spacer" data-id="92d2e47" data-element_type="widget" data-widget_type="spacer.default">
				<div class="elementor-widget-container">
					<div class="elementor-spacer">
			<div class="elementor-spacer-inner"></div>
		</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-31b15b0 animated-slow elementor-view-default elementor-invisible elementor-widget elementor-widget-icon" data-id="31b15b0" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="icon.default">
				<div class="elementor-widget-container">
					<div class="elementor-icon-wrapper">
			<div class="elementor-icon">
			<svg xmlns="http://www.w3.org/2000/svg" width="128" height="128" viewBox="0 0 128 128"><title>WEDDING ARCH</title><g><path d="M81.581,33.512a24.761,24.761,0,0,1,2.958,3.68,1.75,1.75,0,1,0,2.926-1.921,28.291,28.291,0,0,0-3.378-4.2,1.75,1.75,0,0,0-2.506,2.443Z"></path><path d="M121.5,119.75H107.06V115.5a1.745,1.745,0,0,0-1.5-1.725V98.332a4.055,4.055,0,0,0,3.472-1.021c1.291-1.291,1.4-3.4.438-5.515,2.179-.817,3.59-2.382,3.59-4.208s-1.406-3.385-3.578-4.2c.983-2.124.866-4.2-.45-5.519-1.18-1.181-3.042-1.362-4.972-.65V50.64A40.128,40.128,0,0,0,78.526,13.312,8.616,8.616,0,0,0,64,7.1a8.611,8.611,0,0,0-14.522,6.215A40.128,40.128,0,0,0,23.94,50.64V77.216c-1.931-.712-3.793-.531-4.973.649-1.291,1.291-1.4,3.4-.437,5.515-2.18.817-3.59,2.383-3.59,4.208s1.411,3.391,3.59,4.208c-.963,2.12-.854,4.224.437,5.515a4.056,4.056,0,0,0,3.473,1.021v15.443a1.745,1.745,0,0,0-1.5,1.725v4.25H6.5a1.75,1.75,0,0,0,0,3.5h115a1.75,1.75,0,0,0,0-3.5ZM96.56,100.091a3.657,3.657,0,0,0,5.5,0V113.75h-5.5Zm10-19.751c.154.155.135,1.471-1.24,3.069a1.75,1.75,0,0,0,1.2,2.886c2.1.158,3.045,1.075,3.045,1.293s-.945,1.136-3.045,1.293a1.75,1.75,0,0,0-1.2,2.887c1.374,1.6,1.393,2.913,1.238,3.068s-1.471.135-3.067-1.239a1.75,1.75,0,0,0-2.886,1.2c-.158,2.1-1.076,3.046-1.294,3.046s-1.136-.944-1.293-3.046a1.75,1.75,0,0,0-2.887-1.2c-1.595,1.373-2.909,1.4-3.068,1.239s-.135-1.471,1.239-3.068a1.75,1.75,0,0,0-1.2-2.887c-2.1-.157-3.045-1.075-3.045-1.293S90,86.453,92.105,86.3a1.75,1.75,0,0,0,1.2-2.886c-1.375-1.6-1.394-2.914-1.24-3.069s1.467-.138,3.068,1.24a1.751,1.751,0,0,0,2.887-1.2c.157-2.1,1.074-3.046,1.293-3.046s1.136.944,1.294,3.046a1.75,1.75,0,0,0,2.886,1.2C105.087,80.205,106.4,80.184,106.558,80.34ZM54.242,21.709l5.118,5.118C54.844,38.7,46.185,51.16,39.43,58.407a1.75,1.75,0,1,0,2.56,2.386A112.874,112.874,0,0,0,61.6,30.619c-1.81,20.157-7.36,34.5-17.4,44.951-.653.672-1.324,1.334-2.005,1.976-.883.832-1.81,1.637-2.765,2.421a3.684,3.684,0,0,0-1.012-2.1c-1.182-1.181-3.043-1.362-4.973-.649V50.64A30.758,30.758,0,0,1,54.242,21.709Zm19.516,0A30.757,30.757,0,0,1,94.56,50.64V77.215c-1.931-.713-3.792-.531-4.972.65a3.73,3.73,0,0,0-1.03,2.087c-.947-.781-1.87-1.58-2.747-2.406-.682-.642-1.354-1.3-2-1.968C73.76,65.115,68.21,50.776,66.4,30.617A112.871,112.871,0,0,0,86.01,60.793a1.75,1.75,0,0,0,2.56-2.386c-6.755-7.247-15.414-19.7-19.93-31.58ZM40.027,83.95a58.405,58.405,0,0,0,4.564-3.857Q45.668,79.077,46.712,78C55.784,68.56,61.38,56.248,64,39.8c2.62,16.447,8.217,28.759,17.294,38.207.688.709,1.4,1.407,2.116,2.085a58.575,58.575,0,0,0,4.561,3.857,4.332,4.332,0,0,0-2.411,3.637A4.14,4.14,0,0,0,87.5,90.921c-.185.3-.359.593-.521.888-3.647,6.448-5.977,17.028-6.2,27.941H47.228C47,108.837,44.67,98.257,41.033,91.825q-.252-.454-.531-.9a4.14,4.14,0,0,0,1.938-3.333A4.332,4.332,0,0,0,40.027,83.95ZM100.56,50.64V74.074a3.428,3.428,0,0,0-2.5,0V50.64A34.293,34.293,0,0,0,76.449,18.972a8.808,8.808,0,0,0,.687-.909c.015-.022.027-.046.041-.068a8.527,8.527,0,0,0,.638-1.2A36.622,36.622,0,0,1,100.56,50.64ZM54.47,9.75a5.123,5.123,0,0,1,7.239,0L62.763,10.8a1.75,1.75,0,0,0,2.474,0l1.054-1.054a5.118,5.118,0,0,1,7.238,7.239L64,26.518l-9.529-9.53A5.124,5.124,0,0,1,54.47,9.75ZM50.19,16.8a8.533,8.533,0,0,0,1.351,2.163A34.305,34.305,0,0,0,29.94,50.64V74.066a3.624,3.624,0,0,0-1.25-.228,3.508,3.508,0,0,0-1.25.236V50.64A36.624,36.624,0,0,1,50.19,16.8ZM21.442,94.836c-.154-.154-.135-1.471,1.239-3.068a1.75,1.75,0,0,0-1.2-2.887c-2.1-.157-3.046-1.075-3.046-1.293s.944-1.135,3.046-1.293a1.75,1.75,0,0,0,1.2-2.887c-1.374-1.6-1.393-2.914-1.239-3.068s1.472-.134,3.068,1.24a1.75,1.75,0,0,0,2.887-1.2c.158-2.1,1.075-3.046,1.293-3.046s1.136.944,1.293,3.046a1.751,1.751,0,0,0,2.887,1.2c1.6-1.375,2.913-1.394,3.068-1.24s.135,1.471-1.239,3.068A1.75,1.75,0,0,0,35.9,86.3c2.1.158,3.045,1.075,3.045,1.293S38,88.724,35.9,88.881a1.751,1.751,0,0,0-1.2,2.887c1.374,1.6,1.393,2.913,1.239,3.068s-1.472.135-3.068-1.239a1.751,1.751,0,0,0-2.887,1.2c-.157,2.1-1.075,3.046-1.293,3.046s-1.135-.944-1.293-3.046a1.75,1.75,0,0,0-2.887-1.2C22.913,94.972,21.6,94.99,21.442,94.836Zm7.248,6.5a3.87,3.87,0,0,0,2.75-1.214V113.75h-5.5V100.091A3.859,3.859,0,0,0,28.69,101.338ZM24.44,119.75v-2.5h8.5v2.5Zm12,0V115.5a1.745,1.745,0,0,0-1.5-1.725V98.333a4.056,4.056,0,0,0,3.473-1.022,3.542,3.542,0,0,0,.805-1.281c2.654,6.031,4.321,14.718,4.513,23.72ZM88.783,96.031a3.523,3.523,0,0,0,.8,1.279,4.058,4.058,0,0,0,3.473,1.023v15.442a1.744,1.744,0,0,0-1.5,1.725v4.25H84.269C84.462,110.754,86.126,102.072,88.783,96.031ZM95.06,119.75v-2.5h8.5v2.5Z"></path><path d="M99.31,82.238a5.35,5.35,0,1,0,5.35,5.35A5.355,5.355,0,0,0,99.31,82.238Zm0,7.2a1.85,1.85,0,1,1,1.85-1.85A1.852,1.852,0,0,1,99.31,89.438Z"></path><path d="M28.69,92.938a5.35,5.35,0,1,0-5.35-5.35A5.356,5.356,0,0,0,28.69,92.938Zm0-7.2a1.85,1.85,0,1,1-1.85,1.85A1.852,1.852,0,0,1,28.69,85.738Z"></path></g></svg>			</div>
		</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-2dbe0f2 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="2dbe0f2" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Live Streaming</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-567cd03 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="567cd03" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:100}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Momen kebahagiaan prosesi  Pernikahan akan kami tayangkan secara virtual melalui Youtube Live.</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-3ca80cb elementor-align-center animated-slow elementor-invisible elementor-widget elementor-widget-button" data-id="3ca80cb" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInDown&quot;,&quot;_animation_delay&quot;:250}" data-widget_type="button.default">
				<div class="elementor-widget-container">
					<div class="elementor-button-wrapper">
			<a class="elementor-button elementor-button-link elementor-size-sm elementor-animation-grow" href="#">
						<span class="elementor-button-content-wrapper">
						<span class="elementor-button-icon">
				<i aria-hidden="true" class="fab fa-youtube"></i>			</span>
									<span class="elementor-button-text">Join Streaming</span>
					</span>
					</a>
		</div>
				</div>
				</div>
					</div>
		</div>
					</div>
		</section>
					</div>
		</div>
					</div>
		</section>
					</div>
		</div>
					</div>
		</section>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-bea94b6 elementor-section-height-min-height elementor-section-content-middle elementor-section-boxed elementor-section-height-default elementor-section-items-middle" data-id="bea94b6" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;shape_divider_top&quot;:&quot;mountains&quot;}">
							<div class="elementor-background-overlay"></div>
						<div class="elementor-shape elementor-shape-top" data-negative="false">
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
	<path class="elementor-shape-fill" opacity="0.33" d="M473,67.3c-203.9,88.3-263.1-34-320.3,0C66,119.1,0,59.7,0,59.7V0h1000v59.7 c0,0-62.1,26.1-94.9,29.3c-32.8,3.3-62.8-12.3-75.8-22.1C806,49.6,745.3,8.7,694.9,4.7S492.4,59,473,67.3z"/>
	<path class="elementor-shape-fill" opacity="0.66" d="M734,67.3c-45.5,0-77.2-23.2-129.1-39.1c-28.6-8.7-150.3-10.1-254,39.1 s-91.7-34.4-149.2,0C115.7,118.3,0,39.8,0,39.8V0h1000v36.5c0,0-28.2-18.5-92.1-18.5C810.2,18.1,775.7,67.3,734,67.3z"/>
	<path class="elementor-shape-fill" d="M766.1,28.9c-200-57.5-266,65.5-395.1,19.5C242,1.8,242,5.4,184.8,20.6C128,35.8,132.3,44.9,89.9,52.5C28.6,63.7,0,0,0,0 h1000c0,0-9.9,40.9-83.6,48.1S829.6,47,766.1,28.9z"/>
</svg>		</div>
					<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-e602071" data-id="e602071" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-f058568 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="f058568" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:100}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Sebuah Kisah</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-6c67f00 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="6c67f00" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Perjalanan Kami</h2>		</div>
				</div>
				@php
    $storyItems = $invitation->love_story_milestones ?: [];
    $storyPhotoFallbacks = ['pexels-fadhil-wy-6971227.jpg','pexels-fadhil-wy-6971226.jpg','CMW-05.jpg'];
    $galleryPhotos = $invitation->gallery_photo_urls;
    if (count($galleryPhotos) === 0) { $galleryPhotos = ['pexels-fadhil-wy-7163868-2.jpg','pexels-fadhil-wy-7163867-2.jpg','pexels-fadhil-wy-7163871.jpg','CMW-05.jpg','CMP-05.jpg','cover-05.jpg']; $galleryPhotos = array_map(fn($f) => asset('assets/themes/romantic-01/img/'.$f), $galleryPhotos); }
    if (empty($storyItems)) {
        $storyItems = [
            ['title' => 'Awal Bertemu', 'date' => '11 Januari 2021', 'description' => 'Awal bertemu dan berkenalan saat sama-sama zoom meeting kantor. Kemudian saling berkenalan dan bertukar nomor whatsapp.'],
            ['title' => 'Tunangan', 'date' => '11 Januari 2022', 'description' => 'Setahun menjalani pacaran, kami memutuskan untuk bertunangan.'],
            ['title' => 'Menikah', 'date' => '31 Desember 2022', 'description' => 'Akhirnya di akhir tahun kami memutuskan menikah.'],
        ];
    }
@endphp
@foreach($storyItems as $i => $story)
@php
    $story['title'] = $story['title'] ?? ($story['date'] ?? 'Momen');
    $story['photo_url'] = !empty($story['photo']) ? (str_starts_with($story['photo'], 'http') ? $story['photo'] : asset('storage/'.$story['photo'])) : asset('assets/themes/romantic-01/img/'.$storyPhotoFallbacks[$i % count($storyPhotoFallbacks)]);
@endphp
<section class="elementor-section elementor-inner-section elementor-element elementor-element-9d9c770 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="9d9c770-{{ $i }}" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
						<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-2aaf38e elementor-invisible" data-id="2aaf38e" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;animation&quot;:&quot;fadeInUp&quot;,&quot;animation_delay&quot;:150}">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-0e76e00 e-transform elementor-widget elementor-widget-heading" data-id="0e76e00" data-element_type="widget" data-settings="{&quot;_transform_rotateZ_effect&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:-90,&quot;sizes&quot;:[]},&quot;_transform_rotateZ_effect_tablet&quot;:{&quot;unit&quot;:&quot;deg&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;_transform_rotateZ_effect_mobile&quot;:{&quot;unit&quot;:&quot;deg&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]}}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">{{ $story['title'] ?? '' }}</h2>		</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-bfc2365 elementor-invisible" data-id="bfc2365" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}" style="background-image:url('{{ $story['photo_url'] ?? asset('assets/themes/romantic-01/img/pexels-fadhil-wy-6971227.jpg') }}');background-size:cover;background-position:center;">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-bac7e56 elementor-widget elementor-widget-spacer" data-id="bac7e56" data-element_type="widget" data-widget_type="spacer.default">
				<div class="elementor-widget-container">
					<div class="elementor-spacer">
			<div class="elementor-spacer-inner"></div>
		</div>
				</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-c862727" data-id="c862727" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-beae723 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="beae723" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">{{ $story['date'] ?? '' }}</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-b8b9a2d elementor-invisible elementor-widget elementor-widget-text-editor" data-id="b8b9a2d" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:750}" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
							<p>{{ $story['description'] ?? "" }}</p></div>
				</div>
					</div>
		</div>
					</div>
		</section>
@endforeach

					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-305484a5 elementor-section-height-min-height elementor-section-content-bottom elementor-section-items-bottom elementor-section-boxed elementor-section-height-default" data-id="305484a5" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}" style="background-image:url('{{ asset('assets/themes/romantic-01/img/pexels-fadhil-wy-7163871.jpg') }}');background-size:cover;background-position:center;">
								<div class="elementor-background-overlay"></div>
						<div class="elementor-shape elementor-shape-top" data-negative="false">
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
	<path class="elementor-shape-fill" opacity="0.33" d="M473,67.3c-203.9,88.3-263.1-34-320.3,0C66,119.1,0,59.7,0,59.7V0h1000v59.7 c0,0-62.1,26.1-94.9,29.3c-32.8,3.3-62.8-12.3-75.8-22.1C806,49.6,745.3,8.7,694.9,4.7S492.4,59,473,67.3z"/>
	<path class="elementor-shape-fill" opacity="0.66" d="M734,67.3c-45.5,0-77.2-23.2-129.1-39.1c-28.6-8.7-150.3-10.1-254,39.1 s-91.7-34.4-149.2,0C115.7,118.3,0,39.8,0,39.8V0h1000v36.5c0,0-28.2-18.5-92.1-18.5C810.2,18.1,775.7,67.3,734,67.3z"/>
	<path class="elementor-shape-fill" d="M766.1,28.9c-200-57.5-266,65.5-395.1,19.5C242,1.8,242,5.4,184.8,20.6C128,35.8,132.3,44.9,89.9,52.5C28.6,63.7,0,0,0,0 h1000c0,0-9.9,40.9-83.6,48.1S829.6,47,766.1,28.9z"/>
</svg>		</div>
					<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-50df32d" data-id="50df32d" data-element_type="column" id="galeri">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-0594553 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="0594553" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:100}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Momen</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-25a1fa73 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="25a1fa73" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Bahagia Kami</h2>		</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-4bbdc9f elementor-section-height-min-height elementor-section-content-middle elementor-section-boxed elementor-section-height-default elementor-section-items-middle" data-id="4bbdc9f" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
							<div class="elementor-background-overlay"></div>
							<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-59dd453" data-id="59dd453" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-1df56db elementor-widget elementor-widget-image-carousel" data-id="1df56db" data-element_type="widget" data-settings="{&quot;slides_to_show&quot;:&quot;1&quot;,&quot;navigation&quot;:&quot;none&quot;,&quot;effect&quot;:&quot;fade&quot;,&quot;slides_to_show_mobile&quot;:&quot;1&quot;,&quot;autoplay&quot;:&quot;yes&quot;,&quot;pause_on_hover&quot;:&quot;yes&quot;,&quot;pause_on_interaction&quot;:&quot;yes&quot;,&quot;autoplay_speed&quot;:5000,&quot;infinite&quot;:&quot;yes&quot;,&quot;speed&quot;:500}" data-widget_type="image-carousel.default">
				<div class="elementor-widget-container">
					<div class="elementor-image-carousel-wrapper swiper" dir="ltr">
			<div class="elementor-image-carousel swiper-wrapper" aria-live="off">
@foreach(collect($galleryPhotos)->take(6) as $gi => $photoUrl)
<div class="swiper-slide" role="group" aria-roledescription="slide"><figure class="swiper-slide-inner"><img decoding="async" class="swiper-slide-image" src="{{ $photoUrl }}" alt="Galeri {{ $gi + 1 }}" /></figure></div>
@endforeach
</div>
							
									</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-be4affc elementor-widget elementor-widget-gallery" data-id="be4affc" data-element_type="widget" data-settings="{&quot;columns_mobile&quot;:2,&quot;lazyload&quot;:&quot;yes&quot;,&quot;gallery_layout&quot;:&quot;grid&quot;,&quot;columns&quot;:4,&quot;columns_tablet&quot;:2,&quot;gap&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:10,&quot;sizes&quot;:[]},&quot;gap_tablet&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:10,&quot;sizes&quot;:[]},&quot;gap_mobile&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:10,&quot;sizes&quot;:[]},&quot;aspect_ratio&quot;:&quot;3:2&quot;,&quot;overlay_background&quot;:&quot;yes&quot;,&quot;content_hover_animation&quot;:&quot;fade-in&quot;}" data-widget_type="gallery.default">
				<div class="elementor-widget-container">
					<div class="elementor-gallery__container">
@foreach(collect($galleryPhotos)->take(12) as $gi => $photoUrl)
<div class="e-gallery-item elementor-gallery-item"><div class="e-gallery-image elementor-gallery-item__image" style="background-image:url('{{ $photoUrl }}');background-size:cover;background-position:center;aspect-ratio:3/2" alt="Galeri {{ $gi + 1 }}"></div><div class="elementor-gallery-item__overlay"></div></div>
@endforeach
</div>
			</div>
				</div>
				<div class="elementor-element elementor-element-41d4d4c animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="41d4d4c" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:100}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">photo by</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-1870e7f elementor-widget elementor-widget-image" data-id="1870e7f" data-element_type="widget" data-widget_type="image.default">
				<div class="elementor-widget-container">
														<a href="https://www.pexels.com/@fadhil-wy_-31298376/" target="_blank" rel="noopener">
							<img loading="lazy" decoding="async" alt="" class="attachment-large size-large wp-image-6264" height="287" sizes="(max-width: 800px) 100vw, 800px" src="/assets/themes/romantic-01/img/Pexels-logo.png" srcset="/assets/themes/romantic-01/img/Pexels-logo.png 950w, /assets/themes/romantic-01/img/Pexels-logo-300x108.png 300w, /assets/themes/romantic-01/img/Pexels-logo-768x276.png 768w" width="800">								</a>
													</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-19d5cb6 elementor-section-content-middle elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="19d5cb6" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;shape_divider_top&quot;:&quot;mountains&quot;}">
							<div class="elementor-background-overlay"></div>
						<div class="elementor-shape elementor-shape-top" data-negative="false">
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
	<path class="elementor-shape-fill" opacity="0.33" d="M473,67.3c-203.9,88.3-263.1-34-320.3,0C66,119.1,0,59.7,0,59.7V0h1000v59.7 c0,0-62.1,26.1-94.9,29.3c-32.8,3.3-62.8-12.3-75.8-22.1C806,49.6,745.3,8.7,694.9,4.7S492.4,59,473,67.3z"/>
	<path class="elementor-shape-fill" opacity="0.66" d="M734,67.3c-45.5,0-77.2-23.2-129.1-39.1c-28.6-8.7-150.3-10.1-254,39.1 s-91.7-34.4-149.2,0C115.7,118.3,0,39.8,0,39.8V0h1000v36.5c0,0-28.2-18.5-92.1-18.5C810.2,18.1,775.7,67.3,734,67.3z"/>
	<path class="elementor-shape-fill" d="M766.1,28.9c-200-57.5-266,65.5-395.1,19.5C242,1.8,242,5.4,184.8,20.6C128,35.8,132.3,44.9,89.9,52.5C28.6,63.7,0,0,0,0 h1000c0,0-9.9,40.9-83.6,48.1S829.6,47,766.1,28.9z"/>
</svg>		</div>
					<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-330bb1b9" data-id="330bb1b9" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-5e2a1edd animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="5e2a1edd" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:100}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">PROTOKOL KESEHATAN</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-524dbb8 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="524dbb8" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:100}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Tanpa mengurangi rasa hormat, <br>
acara ini menerapkan Protokol Kesehatan, sesuai dengan peraturan & rekomendasi pemerintah.</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-1eb8afe9 elementor-widget elementor-widget-spacer" data-id="1eb8afe9" data-element_type="widget" data-widget_type="spacer.default">
				<div class="elementor-widget-container">
					<div class="elementor-spacer">
			<div class="elementor-spacer-inner"></div>
		</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-63d8d98 elementor-arrows-position-inside elementor-pagination-position-outside elementor-widget elementor-widget-image-carousel" data-id="63d8d98" data-element_type="widget" data-settings="{&quot;slides_to_show&quot;:&quot;4&quot;,&quot;slides_to_scroll&quot;:&quot;1&quot;,&quot;_animation_mobile&quot;:&quot;fadeInRight&quot;,&quot;navigation&quot;:&quot;both&quot;,&quot;autoplay&quot;:&quot;yes&quot;,&quot;pause_on_hover&quot;:&quot;yes&quot;,&quot;pause_on_interaction&quot;:&quot;yes&quot;,&quot;autoplay_speed&quot;:5000,&quot;infinite&quot;:&quot;yes&quot;,&quot;speed&quot;:500}" data-widget_type="image-carousel.default">
				<div class="elementor-widget-container">
					<div class="elementor-image-carousel-wrapper swiper" dir="ltr">
			<div class="elementor-image-carousel swiper-wrapper" aria-live="off">
								<div class="swiper-slide" role="group" aria-roledescription="slide" aria-label="1 of 4"><figure class="swiper-slide-inner"><img decoding="async" class="swiper-slide-image" src="/assets/themes/romantic-01/img/Gunakan-Masker1300x-150x150.png" alt="Gunakan Masker" /><figcaption class="elementor-image-carousel-caption">Gunakan Masker</figcaption></figure></div><div class="swiper-slide" role="group" aria-roledescription="slide" aria-label="2 of 4"><figure class="swiper-slide-inner"><img decoding="async" class="swiper-slide-image" src="/assets/themes/romantic-01/img/Tidak-Berjabat-Tangan300x-150x150.png" alt="Tidak Berjabat Tangan" /><figcaption class="elementor-image-carousel-caption">Tidak Berjabat Tangan</figcaption></figure></div><div class="swiper-slide" role="group" aria-roledescription="slide" aria-label="3 of 4"><figure class="swiper-slide-inner"><img decoding="async" class="swiper-slide-image" src="/assets/themes/romantic-01/img/Gunakan-Handsanitizer300x-150x150.png" alt="Gunakan Handsanitizer" /><figcaption class="elementor-image-carousel-caption">Gunakan Handsanitizer</figcaption></figure></div><div class="swiper-slide" role="group" aria-roledescription="slide" aria-label="4 of 4"><figure class="swiper-slide-inner"><img decoding="async" class="swiper-slide-image" src="/assets/themes/romantic-01/img/Cuci-Tangan300x-150x150.png" alt="Cuci Tangan" /><figcaption class="elementor-image-carousel-caption">Cuci Tangan</figcaption></figure></div>			</div>
												<div class="elementor-swiper-button elementor-swiper-button-prev" role="button" tabindex="0">
						<i aria-hidden="true" class="eicon-chevron-left"></i>					</div>
					<div class="elementor-swiper-button elementor-swiper-button-next" role="button" tabindex="0">
						<i aria-hidden="true" class="eicon-chevron-right"></i>					</div>
				
									<div class="swiper-pagination"></div>
									</div>
				</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-48c22a8f elementor-section-height-min-height elementor-section-content-middle elementor-section-boxed elementor-section-height-default elementor-section-items-middle" data-id="48c22a8f" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;slideshow&quot;,&quot;background_slideshow_gallery&quot;:[{&quot;id&quot;:6384,&quot;url&quot;:&quot;\/assets\/themes\/romantic-01\/img\/cover-05.jpg&quot;},{&quot;id&quot;:6386,&quot;url&quot;:&quot;\/assets\/themes\/romantic-01\/img\/pexels-fadhil-wy-7163868-2.jpg&quot;},{&quot;id&quot;:6392,&quot;url&quot;:&quot;\/assets\/themes\/romantic-01\/img\/pexels-fadhil-wy-7163867-2.jpg&quot;}],&quot;background_slideshow_transition_duration&quot;:1500,&quot;background_slideshow_loop&quot;:&quot;yes&quot;,&quot;background_slideshow_slide_duration&quot;:5000,&quot;background_slideshow_slide_transition&quot;:&quot;fade&quot;}">
							<div class="elementor-background-overlay"></div>
							<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-55dd4f0b" data-id="55dd4f0b" data-element_type="column" id="ucapan" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-41c8aada elementor-widget elementor-widget-spacer" data-id="41c8aada" data-element_type="widget" data-widget_type="spacer.default">
				<div class="elementor-widget-container">
					<div class="elementor-spacer">
			<div class="elementor-spacer-inner"></div>
		</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-70b04829 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="70b04829" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:100}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Doa & Ucapan untuk</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-1d296b3a animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="1d296b3a" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Pasangan Mempelai</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-267bc856 elementor-widget-divider--view-line elementor-widget elementor-widget-divider" data-id="267bc856" data-element_type="widget" data-widget_type="divider.default">
				<div class="elementor-widget-container">
					<div class="elementor-divider">
			<span class="elementor-divider-separator">
						</span>
		</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-65ad7d1f elementor-widget elementor-widget-heading" data-id="65ad7d1f" data-element_type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Merupakan suatu kehormatan dan kebahagiaan bagi kami,
apabila Bapak/ Ibu/ Saudara/ i berkenan hadir, untuk 
memberikan do'a restu kepada kedua mempelai.</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-1e576efb elementor-widget elementor-widget-spacer" data-id="1e576efb" data-element_type="widget" data-widget_type="spacer.default">
				<div class="elementor-widget-container">
					<div class="elementor-spacer">
			<div class="elementor-spacer-inner"></div>
		</div>
				</div>
				</div>
				<section class="elementor-section elementor-inner-section elementor-element elementor-element-1ecdb659 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="1ecdb659" data-element_type="section">
						<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-100 elementor-inner-column elementor-element elementor-element-638f9c26 animated-slow elementor-invisible" data-id="638f9c26" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;animation&quot;:&quot;fadeIn&quot;}">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-5cc8d03 elementor-align-left animated-slow elementor-invisible elementor-widget elementor-widget-weddingpress-guestbook" data-id="5cc8d03" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeIn&quot;,&quot;_animation_delay&quot;:2000}" data-widget_type="weddingpress-guestbook.default">
  <div class="elementor-widget-container">
    <div class="guestbook-box-content elementor-comment-box-wrapper" data-id="Kirim">
      <div class="comment-form-container">
        @if(session('rsvp_success'))
          <div class="wdp-confirm" style="display:block;padding:.7rem 1rem;margin-bottom:.8rem;background:#efe3d0;color:#413330;border-radius:8px">{{ session('rsvp_success') }}</div>
        @endif
        @if(session('wish_success'))
          <div class="wdp-confirm" style="display:block;padding:.7rem 1rem;margin-bottom:.8rem;background:#efe3d0;color:#413330;border-radius:8px">{{ session('wish_success') }}</div>
        @endif
        @if($errors->any())
          <div class="wdp-confirm" style="display:block;padding:.7rem 1rem;margin-bottom:.8rem;background:#fdecea;color:#a61b1b;border-radius:8px">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('invitation.rsvp', $invitation->invitation_code) }}">
          @csrf
          <div class="guestbook-label"><label class="elementor-screen-only">Nama</label></div>
          <input class="form-control" type="text" name="name" placeholder="Nama Anda" value="{{ old('name', $guestName !== 'Tamu Undangan' ? $guestName : '') }}" required>
          <div class="guestbook-label"><label class="elementor-screen-only">Pesan</label></div>
          <textarea class="form-control" rows="3" name="message" placeholder="Berikan Ucapan Dan Doa Restu" required>{{ old('message') }}</textarea>
          <div class="guestbook-label"><label class="elementor-screen-only">Konfirmasi Kehadiran</label></div>
          <select class="form-control" name="rsvp_status" required>
            <option value="" disabled {{ old('rsvp_status') ? '' : 'selected' }}>Konfirmasi Kehadiran</option>
            <option value="attending" {{ old('rsvp_status') === 'attending' ? 'selected' : '' }}>Hadir</option>
            <option value="maybe" {{ old('rsvp_status') === 'maybe' ? 'selected' : '' }}>Masih Ragu</option>
            <option value="not_attending" {{ old('rsvp_status') === 'not_attending' ? 'selected' : '' }}>Tidak Hadir</option>
          </select>
          <div class="elementor-button-wrapper">
            <button type="submit" class="elementor-button-link elementor-button elementor-size-sm">Kirim</button>
          </div>
        </form>
      </div>
      <div id="hidden-avatar" style="display:none;"><img decoding="async" src="{{ asset('assets/themes/romantic-01/img/logo-sm@300x.png') }}" title="logo" alt="logo" loading="lazy"></div>
      <div class="guestbook-list">
        @forelse($invitation->wishes as $wish)
        <div class="user-guestbook">
          <div><img decoding="async" src="{{ asset('assets/themes/romantic-01/img/logo-sm@300x.png') }}" title="logo" alt="logo" loading="lazy"></div>
          <div class="guestbook">
            <a class="guestbook-name">{{ $wish->guest_name }}</a>
            <span class="wdp-confirm"><i class="fas fa-check-circle"></i> Ucapan</span>
            <div class="guestbook-message">{{ $wish->message }}</div>
          </div>
        </div>
        @empty
        <div class="user-guestbook"><div class="guestbook"><div class="guestbook-message">Belum ada ucapan. Jadilah yang pertama memberikan doa restu.</div></div></div>
        @endforelse
      </div>
    </div>
  </div>
</div>
					</div>
		</div>
					</div>
		</section>
				<div class="elementor-element elementor-element-6d33a85f elementor-widget elementor-widget-spacer" data-id="6d33a85f" data-element_type="widget" data-widget_type="spacer.default">
				<div class="elementor-widget-container">
					<div class="elementor-spacer">
			<div class="elementor-spacer-inner"></div>
		</div>
				</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-aada583 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="aada583" data-element_type="section" id="wish" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;shape_divider_top&quot;:&quot;mountains&quot;,&quot;shape_divider_bottom&quot;:&quot;mountains&quot;}">
					<div class="elementor-shape elementor-shape-top" data-negative="false">
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
	<path class="elementor-shape-fill" opacity="0.33" d="M473,67.3c-203.9,88.3-263.1-34-320.3,0C66,119.1,0,59.7,0,59.7V0h1000v59.7 c0,0-62.1,26.1-94.9,29.3c-32.8,3.3-62.8-12.3-75.8-22.1C806,49.6,745.3,8.7,694.9,4.7S492.4,59,473,67.3z"/>
	<path class="elementor-shape-fill" opacity="0.66" d="M734,67.3c-45.5,0-77.2-23.2-129.1-39.1c-28.6-8.7-150.3-10.1-254,39.1 s-91.7-34.4-149.2,0C115.7,118.3,0,39.8,0,39.8V0h1000v36.5c0,0-28.2-18.5-92.1-18.5C810.2,18.1,775.7,67.3,734,67.3z"/>
	<path class="elementor-shape-fill" d="M766.1,28.9c-200-57.5-266,65.5-395.1,19.5C242,1.8,242,5.4,184.8,20.6C128,35.8,132.3,44.9,89.9,52.5C28.6,63.7,0,0,0,0 h1000c0,0-9.9,40.9-83.6,48.1S829.6,47,766.1,28.9z"/>
</svg>		</div>
				<div class="elementor-shape elementor-shape-bottom" data-negative="false">
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
	<path class="elementor-shape-fill" opacity="0.33" d="M473,67.3c-203.9,88.3-263.1-34-320.3,0C66,119.1,0,59.7,0,59.7V0h1000v59.7 c0,0-62.1,26.1-94.9,29.3c-32.8,3.3-62.8-12.3-75.8-22.1C806,49.6,745.3,8.7,694.9,4.7S492.4,59,473,67.3z"/>
	<path class="elementor-shape-fill" opacity="0.66" d="M734,67.3c-45.5,0-77.2-23.2-129.1-39.1c-28.6-8.7-150.3-10.1-254,39.1 s-91.7-34.4-149.2,0C115.7,118.3,0,39.8,0,39.8V0h1000v36.5c0,0-28.2-18.5-92.1-18.5C810.2,18.1,775.7,67.3,734,67.3z"/>
	<path class="elementor-shape-fill" d="M766.1,28.9c-200-57.5-266,65.5-395.1,19.5C242,1.8,242,5.4,184.8,20.6C128,35.8,132.3,44.9,89.9,52.5C28.6,63.7,0,0,0,0 h1000c0,0-9.9,40.9-83.6,48.1S829.6,47,766.1,28.9z"/>
</svg>		</div>
					<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-1c8ced7b" data-id="1c8ced7b" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-4cc8ae1a animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="4cc8ae1a" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:100}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">"Semoga Allah memberkahimu dan memberkahi apa yang menjadi tanggung jawabmu, serta menyatukan kalian berdua dalam kebaikan."
</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-48168ea7 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="48168ea7" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:100}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">(HR. Ahmad, at-Tirmidzi, an-Nasa'i, Abu Dawud, dan Ibnu Majah)</h2>		</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-2cd3466d elementor-section-height-min-height elementor-section-content-middle elementor-section-boxed elementor-section-height-default elementor-section-items-middle" data-id="2cd3466d" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
							<div class="elementor-background-overlay"></div>
							<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-740fbae4" data-id="740fbae4" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-28f3c876 elementor-view-default elementor-invisible elementor-widget elementor-widget-icon" data-id="28f3c876" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;}" data-widget_type="icon.default">
				<div class="elementor-widget-container">
					<div class="elementor-icon-wrapper">
			<div class="elementor-icon">
			<svg xmlns="http://www.w3.org/2000/svg" width="128" height="128" viewBox="0 0 128 128"><title>GIFT BOX</title><g><path d="M121.5,16.442H95.879a10.373,10.373,0,0,0-1.557-7.521,9.362,9.362,0,0,0-7.9-4.171c-5.258,0-9.218,3.317-11.38,5.69H64.32C62.158,8.067,58.2,4.75,52.94,4.75a9.364,9.364,0,0,0-7.9,4.165,10.383,10.383,0,0,0-1.564,7.527H17.859a1.751,1.751,0,0,0-1.75,1.75v12a1.75,1.75,0,0,0,1.75,1.75H19.11V50.52H6.5a1.75,1.75,0,0,0-1.75,1.75v12A1.75,1.75,0,0,0,6.5,66.02H7.75V118.5a4.756,4.756,0,0,0,4.75,4.75H80.115a4.756,4.756,0,0,0,4.75-4.75V105.56H115.5a4.756,4.756,0,0,0,4.75-4.75V31.942h1.25a1.749,1.749,0,0,0,1.75-1.75v-12A1.75,1.75,0,0,0,121.5,16.442Zm-1.75,12h-1.226l-.024,0-.024,0H80.43v-8.5h39.32ZM84.37,62.52H65.389a4.708,4.708,0,0,0,3.72-4.462c.049-1.483.046-2.815-.008-4.038H84.37Zm-57.3-9.376a43.992,43.992,0,0,1,.7-5.069,1.208,1.208,0,0,1,.667-.887,1.228,1.228,0,0,1,1.115,0l2.5,1.256a8.559,8.559,0,0,0,2.261,8.18l.3.3-5.944,2.13A1.244,1.244,0,0,1,27,57.942,47.152,47.152,0,0,1,27.066,53.144Zm2.784,9.213,4.5-1.614c-.481.6-.939,1.192-1.372,1.777H29.24A4.781,4.781,0,0,0,29.85,62.357ZM35.3,65.27c.007-.011.016-.021.023-.032a48.809,48.809,0,0,1,3.381-4.2L40.471,62.8c-.068.076-.132.154-.2.231-.012.012-.022.026-.034.039a51.907,51.907,0,0,0-5.231,7.172l-.188-.3a1.748,1.748,0,0,0-1.478-.814h-.591C33.405,68.049,34.269,66.706,35.3,65.27Zm1.474-11.116a5.118,5.118,0,0,1,7.239-7.238l1.053,1.053a1.749,1.749,0,0,0,2.475,0L48.6,46.916a5.119,5.119,0,0,1,7.239,7.239l-9.53,9.529Zm23.79-5.7,2.5-1.259a1.247,1.247,0,0,1,1.793.887,45.888,45.888,0,0,1,.686,5.071,44.342,44.342,0,0,1,.066,4.788,1.229,1.229,0,0,1-.542.986,1.243,1.243,0,0,1-1.13.138l-5.933-2.127.306-.307A8.613,8.613,0,0,0,60.568,48.452ZM52.529,63.241a1.754,1.754,0,0,0-.2-.235c-.061-.069-.119-.14-.181-.208l1.762-1.763a54.382,54.382,0,0,1,5.964,8.1h-.6a1.751,1.751,0,0,0-1.482.818l-.182.289A52.81,52.81,0,0,0,52.529,63.241Zm5.74-2.493,4.489,1.609a4.794,4.794,0,0,0,.614.163H59.637C59.205,61.937,58.749,61.344,58.269,60.748ZM73.93,50.52H68.789q-.189-1.461-.489-3.083a4.718,4.718,0,0,0-2.562-3.387c-.1-.05-.2-.089-.308-.131V31.942h8.5ZM62.43,28.442v-8.5h14.5v8.5Zm13.2-14.5c.019,0,.038,0,.057,0A1.252,1.252,0,0,1,76.93,15.19v1.252H62.43V15.19a1.251,1.251,0,0,1,1.247-1.25c.014,0,.027,0,.04,0Zm15.787-3.068a6.95,6.95,0,0,1,.889,5.57H80.43V15.19a4.72,4.72,0,0,0-1.64-3.561A11.559,11.559,0,0,1,86.42,8.25,5.835,5.835,0,0,1,91.416,10.872Zm-43.475,0a5.844,5.844,0,0,1,5-2.618,11.563,11.563,0,0,1,7.63,3.378,4.721,4.721,0,0,0-1.64,3.562v1.252H47.047A6.965,6.965,0,0,1,47.941,10.868ZM19.609,19.942H58.93v8.5H20.885l-.025,0-.024,0H19.609Zm3,12H61.93V43.878c-.147.057-.294.117-.437.189L59.052,45.3a8.74,8.74,0,0,0-.74-.856,8.619,8.619,0,0,0-12-.179,8.619,8.619,0,0,0-12,.179,8.421,8.421,0,0,0-.74.856l-2.445-1.229a4.74,4.74,0,0,0-6.8,3.362c-.158.822-.345,1.9-.5,3.09H22.61ZM8.25,54.02H23.513c-.054,1.27-.059,2.623-.012,4.041a4.689,4.689,0,0,0,2.082,3.762,4.743,4.743,0,0,0,1.64.7H8.25Zm3,64.48V66.02H30.573c-1.459,2.279-2.318,3.931-2.389,4.071a1.746,1.746,0,0,0,.064,1.713,1.855,1.855,0,0,0,1.5.836l2.633-.007L33.6,74.566a1.767,1.767,0,0,0,1.472.853c.041,0,.082,0,.123,0a1.683,1.683,0,0,0,1.451-1.009c.014-.028.719-1.373,1.912-3.241V119.75H12.5A1.252,1.252,0,0,1,11.25,118.5Zm30.81,1.25V66.323c.083-.1.165-.2.25-.3h1.384L45.07,67.4a1.749,1.749,0,0,0,2.475,0l1.376-1.376h1.39c.084.1.166.2.249.3V119.75Zm38.055,0H54.06V71.167c1.018,1.6,1.708,2.857,1.961,3.333a1.752,1.752,0,0,0,1.483.879h.036a1.75,1.75,0,0,0,1.481-.818l1.213-1.929,2.641.007h.005a1.75,1.75,0,0,0,1.557-2.549c-.072-.14-.93-1.791-2.391-4.071H81.365V118.5A1.251,1.251,0,0,1,80.115,119.75Zm36.635-18.94a1.251,1.251,0,0,1-1.25,1.25H84.865V66.02H86.12a1.75,1.75,0,0,0,1.75-1.75v-12a1.75,1.75,0,0,0-1.75-1.75H77.43V31.942h39.32Z"></path><path d="M77.115,88.631a1.75,1.75,0,0,0-1.75,1.75v6a1.75,1.75,0,0,0,3.5,0v-6A1.75,1.75,0,0,0,77.115,88.631Z"></path></g></svg>			</div>
		</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-7e89b6a9 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="7e89b6a9" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:100}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Hadiah</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-7e8282a9 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="7e8282a9" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Pernikahan</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-6b867b8f animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="6b867b8f" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:200}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Do'a restu keluarga, sahabat, serta rekan-rekan semua di pernikahan kami sudah sangat cukup sebagai hadiah, tetapi jika memberi merupakan tanda kasih, kami dengan senang hati menerimanya dan tentunya semakin melengkapi kebahagiaan kami.
</h2>		</div>
				</div>
				<section class="elementor-section elementor-inner-section elementor-element elementor-element-3a958d63 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="3a958d63" data-element_type="section">
						<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-100 elementor-inner-column elementor-element elementor-element-3b7b5f4 wish" data-id="3b7b5f4" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-17b3cbee elementor-widget elementor-widget-html" data-id="17b3cbee" data-element_type="widget" data-widget_type="html.default">
				<div class="elementor-widget-container">
			




		</div>
				</div>
				<section class="elementor-section elementor-inner-section elementor-element elementor-element-5392e224 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="5392e224" data-element_type="section">
						<div class="elementor-container elementor-column-gap-no">
					<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-324be39" data-id="324be39" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-69e79964 elementor-align-right animated-slow clicktoshow2 elementor-invisible elementor-widget elementor-widget-button" data-id="69e79964" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInDown&quot;,&quot;_animation_delay&quot;:250}" data-widget_type="button.default">
				<div class="elementor-widget-container">
					<div class="elementor-button-wrapper">
			<a class="elementor-button elementor-size-sm elementor-animation-grow" role="button">
						<span class="elementor-button-content-wrapper">
						<span class="elementor-button-icon">
				<i aria-hidden="true" class="fas fa-money-bill-wave-alt"></i>			</span>
									<span class="elementor-button-text">Cashless</span>
					</span>
					</a>
		</div>
				</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-1d1bd2b3" data-id="1d1bd2b3" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-7e1d67ce elementor-align-left animated-slow clicktoshow3 elementor-invisible elementor-widget elementor-widget-button" data-id="7e1d67ce" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInDown&quot;,&quot;_animation_delay&quot;:250}" data-widget_type="button.default">
				<div class="elementor-widget-container">
					<div class="elementor-button-wrapper">
			<a class="elementor-button elementor-size-sm elementor-animation-grow" role="button">
						<span class="elementor-button-content-wrapper">
						<span class="elementor-button-icon">
				<i aria-hidden="true" class="fas fa-gifts"></i>			</span>
									<span class="elementor-button-text">Gift & Flower</span>
					</span>
					</a>
		</div>
				</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				@php
    $bankLogo = function ($name) {
        $n = strtoupper((string) $name);
        return str_contains($n, 'BCA') ? asset('assets/themes/romantic-01/img/logo_bca-png.png') : null;
    };
    $bankCards = [];
    if ($invitation->bank_name && $invitation->bank_account_number) {
        $bankCards[] = ['name' => $invitation->bank_name, 'holder' => $invitation->bank_account_name, 'number' => $invitation->bank_account_number];
    }
    if ($invitation->bank_name_2 && $invitation->bank_account_number_2) {
        $bankCards[] = ['name' => $invitation->bank_name_2, 'holder' => $invitation->bank_account_name_2, 'number' => $invitation->bank_account_number_2];
    }
@endphp
@forelse($bankCards as $bank)
<section class="elementor-section elementor-inner-section elementor-element elementor-element-44715bc6 elementor-section-boxed elementor-section-height-default elementor-section-height-default showclick2" data-id="44715bc6-{{ $loop->index ?? '' }}" data-element_type="section">
  <div class="elementor-container elementor-column-gap-default">
    <div class="elementor-column elementor-col-100 elementor-inner-column elementor-element elementor-element-3f8b448d elementor-invisible" data-id="3f8b448d" data-element_type="column">
      <div class="elementor-widget-wrap elementor-element-populated">
        <div class="elementor-element elementor-element-1167359 elementor-invisible elementor-widget elementor-widget-image" data-element_type="widget" data-widget_type="image.default">
          <div class="elementor-widget-container">
            @if($bankLogo($bank['name']))
              <img loading="lazy" decoding="async" alt="{{ $bank['name'] }}" class="attachment-large size-large" src="{{ $bankLogo($bank['name']) }}">
            @else
              <h2 class="elementor-heading-title elementor-size-default" style="text-align:center">{{ $bank['name'] }}</h2>
            @endif
          </div>
        </div>
        <div class="elementor-element elementor-element-34518a6 elementor-invisible elementor-widget elementor-widget-heading" data-element_type="widget" data-widget_type="heading.default">
          <div class="elementor-widget-container"><h2 class="elementor-heading-title elementor-size-default">{{ $bank['holder'] }}</h2></div>
        </div>
        <div class="elementor-element elementor-element-2b9b833a elementor-align-right elementor-invisible elementor-widget elementor-widget-weddingpress-copy-text" data-element_type="widget" data-widget_type="weddingpress-copy-text.default">
          <div class="elementor-widget-container">
            <div class="elementor-image img"></div>
            <div class="head-title"></div>
            <div class="elementor-button-wrapper">
              <div class="copy-content spancontent" style="display:none;">{{ $bank['number'] }}</div>
              <a style="cursor:pointer;" onclick="copyText(this)" data-message="berhasil disalin" class="elementor-button" role="button">
                <div class="elementor-button-content-wrapper">
                  <span class="elementor-button-icon elementor-align-icon-right"><i aria-hidden="true" class="far fa-copy"></i></span>
                  <span class="elementor-button-text">{{ $bank['number'] }}</span>
                </div>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@empty
<section class="elementor-section elementor-inner-section elementor-element elementor-element-44715bc6 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="44715bc6" data-element_type="section">
  <div class="elementor-container elementor-column-gap-default"><div class="elementor-column elementor-col-100 elementor-inner-column"><div class="elementor-widget-wrap elementor-element-populated">
    <p style="text-align:center;color:#fff">Informasi rekening belum tersedia.</p>
  </div></div></div>
</section>
@endforelse
					</div>
		</div>
					</div>
		</section>
				<div class="elementor-element elementor-element-2d4c08b6 elementor-widget elementor-widget-spacer" data-id="2d4c08b6" data-element_type="widget" data-widget_type="spacer.default">
				<div class="elementor-widget-container">
					<div class="elementor-spacer">
			<div class="elementor-spacer-inner"></div>
		</div>
				</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-5522d53e elementor-section-content-middle elementor-section-height-min-height elementor-section-items-bottom elementor-section-boxed elementor-section-height-default" data-id="5522d53e" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;shape_divider_top&quot;:&quot;mountains&quot;}">
							<div class="elementor-background-overlay"></div>
						<div class="elementor-shape elementor-shape-top" data-negative="false">
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
	<path class="elementor-shape-fill" opacity="0.33" d="M473,67.3c-203.9,88.3-263.1-34-320.3,0C66,119.1,0,59.7,0,59.7V0h1000v59.7 c0,0-62.1,26.1-94.9,29.3c-32.8,3.3-62.8-12.3-75.8-22.1C806,49.6,745.3,8.7,694.9,4.7S492.4,59,473,67.3z"/>
	<path class="elementor-shape-fill" opacity="0.66" d="M734,67.3c-45.5,0-77.2-23.2-129.1-39.1c-28.6-8.7-150.3-10.1-254,39.1 s-91.7-34.4-149.2,0C115.7,118.3,0,39.8,0,39.8V0h1000v36.5c0,0-28.2-18.5-92.1-18.5C810.2,18.1,775.7,67.3,734,67.3z"/>
	<path class="elementor-shape-fill" d="M766.1,28.9c-200-57.5-266,65.5-395.1,19.5C242,1.8,242,5.4,184.8,20.6C128,35.8,132.3,44.9,89.9,52.5C28.6,63.7,0,0,0,0 h1000c0,0-9.9,40.9-83.6,48.1S829.6,47,766.1,28.9z"/>
</svg>		</div>
					<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-4863fdda" data-id="4863fdda" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-2bc65847 elementor-widget elementor-widget-weddingpress-wellcome" data-id="2bc65847" data-element_type="widget" data-widget_type="weddingpress-wellcome.default">
  <div class="elementor-widget-container">
    <div class="modalx" data-sampul="{{ $invitation->gallery_photo_urls[2] ?? $invitation->cover_photo_url }}" style="background-image:url('{{ $invitation->gallery_photo_urls[2] ?? $invitation->cover_photo_url }}');">
      <div class="overlayy"></div>
      <div class="content-modalx">
        <div class="info_modalx">
          <div class="elementor-image img"><img decoding="async" src="{{ asset('assets/themes/romantic-01/img/cover-05.jpg') }}" title="cover" alt="cover" loading="lazy"></div>
          <div class="wdp-txt-the-wedding" style="width:auto !important">Pernikahan</div>
          <div class="wdp-mempelai" style="width: auto !important;">{{ $invitation->couple_title }}</div>
          <div class="wdp-dear" style="width: auto !important;">Yth. Bapak/Ibu/Saudara/i</div>
          <div class="wdp-name namatamu" style="width: auto !important;">{{ $guestName }}</div>
          <div class="wdp-text" style="width: auto !important;">Tanpa Mengurangi Rasa Hormat, Kami Mengundang Anda Untuk Berhadir Di Acara Pernikahan Kami.</div>
          <div class="wdp-button-wrapper" id="wdp-button-wrapper">
            <button class="elementor-button" type="button">Buka Undangan</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
				<div class="elementor-element elementor-element-1bfbdafd animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="1bfbdafd" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Terima Kasih</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-7aa77e35 elementor-widget elementor-widget-heading" data-id="7aa77e35" data-element_type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">{{ $invitation->couple_title }}</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-441b4f03 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="441b4f03" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Keluarga Besar</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-c231dd animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="c231dd" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Keluarga Besar {{ $invitation->couple_title }}</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-166f29f1 elementor-widget elementor-widget-spacer" data-id="166f29f1" data-element_type="widget" data-widget_type="spacer.default">
				<div class="elementor-widget-container">
					<div class="elementor-spacer">
			<div class="elementor-spacer-inner"></div>
		</div>
				</div>
				</div>
				<section class="elementor-section elementor-inner-section elementor-element elementor-element-43e1ccfc elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="43e1ccfc" data-element_type="section">
						<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-100 elementor-inner-column elementor-element elementor-element-d5a123e" data-id="d5a123e" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-527bd35 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="527bd35" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<h2 class="elementor-heading-title elementor-size-default">Undangan digital by</h2>		</div>
				</div>
				<div class="elementor-element elementor-element-3d252146 animated-slow elementor-position-top elementor-invisible elementor-widget elementor-widget-image-box" data-id="3d252146" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInLeft&quot;}" data-widget_type="image-box.default">
				<div class="elementor-widget-container">
			<div class="elementor-image-box-wrapper"><figure class="elementor-image-box-img"><img loading="lazy" decoding="async" alt="" class="attachment-full size-full wp-image-926" height="1083" src="/assets/themes/romantic-01/img/logo-sm@300x.png" width="1084" srcset="/assets/themes/romantic-01/img/logo-sm@300x.png 1084w, /assets/themes/romantic-01/img/logo-sm@300x-300x300.png 300w, /assets/themes/romantic-01/img/logo-sm@300x-1024x1024.png 1024w, /assets/themes/romantic-01/img/logo-sm@300x-150x150.png 150w, /assets/themes/romantic-01/img/logo-sm@300x-768x767.png 768w" sizes="(max-width: 1084px) 100vw, 1084px" /></figure><div class="elementor-image-box-content"><h3 class="elementor-image-box-title">Weddintation</h3></div></div>		</div>
				</div>
				<div class="elementor-element elementor-element-57a37ab4 elementor-widget__width-auto elementor-fixed elementor-view-default elementor-widget elementor-widget-weddingpress-audio" data-id="57a37ab4" data-element_type="widget" data-settings="{&quot;_position&quot;:&quot;fixed&quot;}" data-widget_type="weddingpress-audio.default">
  <div class="elementor-widget-container">
    @if($musicUrl)
    <div id="audio-container" class="audio-box">
      <audio id="song" loop preload="auto">
        <source src="{{ $musicUrl }}" type="{{ $musicType }}">
      </audio>
      <div class="elementor-icon-wrapper" id="unmute-sound" style="display: none;">
        <div class="elementor-icon"><i aria-hidden="true" class="fas fa-pause-circle"></i></div>
      </div>
      <div class="elementor-icon-wrapper" id="mute-sound" style="display: none;">
        <div class="elementor-icon"><i aria-hidden="true" class="fas fa-compact-disc"></i></div>
      </div>
    </div>
    @endif
  </div>
</div>
				<div class="elementor-element elementor-element-2fee447 elementor-widget__width-auto elementor-fixed elementor-view-default elementor-position-top elementor-mobile-position-top elementor-widget elementor-widget-icon-box" data-id="2fee447" data-element_type="widget" data-settings="{&quot;_position&quot;:&quot;fixed&quot;}" data-widget_type="icon-box.default">
				<div class="elementor-widget-container">
					<div class="elementor-icon-box-wrapper">

						<div class="elementor-icon-box-icon">
				<a href="#wish" class="elementor-icon elementor-animation-" tabindex="-1">
				<i aria-hidden="true" class="fas fa-comment-dots"></i>				</a>
			</div>
			
			
		</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-90313da elementor-widget__width-auto elementor-fixed elementor-view-default elementor-widget elementor-widget-icon" data-id="90313da" data-element_type="widget" data-settings="{&quot;_position&quot;:&quot;fixed&quot;}" data-widget_type="icon.default">
				<div class="elementor-widget-container">
					<div class="elementor-icon-wrapper">
			<a class="elementor-icon" href="#top">
			<i aria-hidden="true" class="fas fa-chevron-circle-up"></i>			</a>
		</div>
				</div>
				</div>
					</div>
		</div>
					</div>
		</section>
					</div>
		</div>
					</div>
		</section>
				</div>
<script src="{{ asset('assets/themes/romantic-01/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/themes/romantic-01/js/swiper.min.js') }}"></script>
<script src="{{ asset('assets/themes/romantic-01/js/romantic-01.js') }}"></script>
</body>
</html>
