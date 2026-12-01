<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Wedding Invitation - {{ $invitation->couple_title }}">
    <title>{{ $invitation->couple_title }} - Wedding Invitation</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;0,700;0,900;1,400&family=Parisienne&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --dark: #111111;
            --dark-2: #1a1a1a;
            --dark-3: #222222;
            --maroon: #c0392b;
            --maroon-dark: #96281b;
            --white: #ffffff;
            --gray: #aaaaaa;
            --gray-light: #dddddd;
            --font-body: 'Montserrat', sans-serif;
            --font-script: 'Parisienne', cursive;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { font-family: var(--font-body); font-size: 16px; line-height: 1.8; color: var(--white); background: var(--dark); overflow-x: hidden; }

        /* ─── Guest Banner ─── */
        .guest-banner {
            background: var(--maroon);
            color: var(--white);
            text-align: center;
            padding: 0.65rem 1rem;
            font-size: 0.85rem;
            letter-spacing: 1.5px;
            position: relative;
            z-index: 1001;
        }
        .guest-banner span { opacity: 0.85; }
        .guest-banner strong { font-weight: 700; }

        /* ─── Navbar ─── */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 1.5rem 0;
            transition: all 0.4s ease;
            margin-top: 38px;
        }
        .navbar.scrolled {
            background: rgba(17, 17, 17, 0.95);
            backdrop-filter: blur(10px);
            padding: 0.75rem 0;
            margin-top: 0;
            border-bottom: 1px solid rgba(192, 57, 43, 0.3);
        }
        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .nav-logo {
            font-family: var(--font-script);
            font-size: 1.8rem;
            color: var(--white);
            text-decoration: none;
        }
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 2rem;
        }
        .nav-menu a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            transition: color 0.3s;
        }
        .nav-menu a:hover { color: var(--maroon); }
        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--white);
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* ─── Hero ─── */
        .hero {
            height: 100vh;
            min-height: 700px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            overflow: hidden;
        }
        .hero-bg {
            position: absolute;
            inset: 0;
            background: url('{{ $invitation->cover_photo_url }}') center/cover no-repeat;
            transform: scale(1.05);
            transition: transform 8s ease;
        }
        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(17,17,17,0.5) 0%, rgba(17,17,17,0.7) 60%, rgba(17,17,17,0.95) 100%);
        }
        .hero-content {
            position: relative;
            z-index: 2;
            padding: 2rem;
        }
        .hero-eyebrow {
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 6px;
            text-transform: uppercase;
            color: var(--maroon);
            margin-bottom: 1.5rem;
        }
        .hero-name {
            font-family: var(--font-script);
            font-size: 6rem;
            line-height: 1;
            color: var(--white);
            text-shadow: 0 2px 20px rgba(0,0,0,0.5);
        }
        .hero-name .ampersand {
            display: block;
            font-size: 3rem;
            color: var(--maroon);
            margin: 0.3rem 0;
        }
        .hero-date {
            font-size: 0.9rem;
            font-weight: 300;
            letter-spacing: 5px;
            color: var(--gray-light);
            margin: 1.5rem 0 2rem;
        }
        .hero-btn {
            display: inline-block;
            padding: 0.9rem 3rem;
            background: var(--maroon);
            color: var(--white);
            text-decoration: none;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;
            transition: background 0.3s;
        }
        .hero-btn:hover { background: var(--maroon-dark); }
        .scroll-indicator {
            position: absolute;
            bottom: 2.5rem;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
            color: rgba(255,255,255,0.5);
            font-size: 0.7rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            animation: fadeUpDown 2s ease infinite;
        }
        .scroll-indicator i { font-size: 1.2rem; }
        @keyframes fadeUpDown {
            0%, 100% { transform: translateX(-50%) translateY(0); opacity: 0.5; }
            50% { transform: translateX(-50%) translateY(-8px); opacity: 1; }
        }

        /* ─── Countdown ─── */
        .countdown-section {
            background: var(--dark-2);
            padding: 4rem 2rem;
            text-align: center;
            border-top: 1px solid rgba(192,57,43,0.3);
            border-bottom: 1px solid rgba(192,57,43,0.3);
        }
        .countdown-label {
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 5px;
            text-transform: uppercase;
            color: var(--maroon);
            margin-bottom: 2rem;
        }
        .countdown-grid {
            display: flex;
            justify-content: center;
            gap: 2rem;
            flex-wrap: wrap;
        }
        .countdown-item {
            text-align: center;
            min-width: 80px;
        }
        .countdown-number {
            font-size: 3.5rem;
            font-weight: 900;
            line-height: 1;
            color: var(--white);
        }
        .countdown-unit {
            font-size: 0.65rem;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--gray);
            margin-top: 0.5rem;
        }
        .countdown-sep {
            font-size: 2.5rem;
            font-weight: 300;
            color: var(--maroon);
            align-self: flex-start;
            margin-top: 0.3rem;
        }

        /* ─── Section Base ─── */
        .section { padding: 6rem 2rem; }
        .container { max-width: 1100px; margin: 0 auto; }
        .section-header { text-align: center; margin-bottom: 4rem; }
        .section-tag {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 5px;
            text-transform: uppercase;
            color: var(--maroon);
            margin-bottom: 0.75rem;
        }
        .section-title {
            font-family: var(--font-script);
            font-size: 3.5rem;
            color: var(--white);
            line-height: 1.1;
        }
        .section-line {
            width: 60px;
            height: 2px;
            background: var(--maroon);
            margin: 1rem auto 0;
        }

        /* ─── Couple Section ─── */
        .couple-section {
            background: var(--dark-3);
            padding: 6rem 2rem;
        }
        .couple-grid {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            gap: 3rem;
            align-items: center;
            max-width: 1000px;
            margin: 0 auto;
        }
        .couple-card { text-align: center; }
        .couple-photo {
            width: 260px;
            height: 340px;
            object-fit: cover;
            display: block;
            margin: 0 auto 1.5rem;
            filter: grayscale(20%);
            border: 4px solid var(--maroon);
        }
        .couple-role {
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--maroon);
            margin-bottom: 0.5rem;
        }
        .couple-name {
            font-family: var(--font-script);
            font-size: 2.5rem;
            color: var(--white);
            line-height: 1.1;
        }
        .couple-parents {
            font-size: 0.8rem;
            color: var(--gray);
            margin-top: 0.5rem;
            line-height: 1.6;
        }
        .couple-divider {
            text-align: center;
        }
        .couple-and {
            font-family: var(--font-script);
            font-size: 5rem;
            color: var(--maroon);
            line-height: 1;
            display: block;
        }

        /* ─── Events ─── */
        .events-section { background: var(--dark); }
        .events-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2px;
            max-width: 900px;
            margin: 0 auto;
        }
        .event-card {
            background: var(--dark-2);
            padding: 3rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .event-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--maroon);
        }
        .event-icon {
            font-size: 2rem;
            color: var(--maroon);
            margin-bottom: 1.5rem;
        }
        .event-type {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--gray);
            margin-bottom: 0.75rem;
        }
        .event-name {
            font-family: var(--font-script);
            font-size: 2.2rem;
            color: var(--white);
            margin-bottom: 1rem;
        }
        .event-datetime {
            font-size: 0.9rem;
            color: var(--gray-light);
            margin-bottom: 0.5rem;
        }
        .event-venue {
            font-size: 0.85rem;
            color: var(--gray);
            font-style: italic;
            margin-bottom: 1.5rem;
        }
        .event-map-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.65rem 1.5rem;
            background: transparent;
            border: 1px solid var(--maroon);
            color: var(--maroon);
            text-decoration: none;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            transition: all 0.3s;
        }
        .event-map-btn:hover { background: var(--maroon); color: var(--white); }

        /* ─── Story Zigzag ─── */
        .story-section { background: var(--dark-2); padding: 6rem 2rem; }
        .story-item {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            margin-bottom: 5rem;
            max-width: 1000px;
            margin-left: auto;
            margin-right: auto;
        }
        .story-item:last-child { margin-bottom: 0; }
        .story-item.reverse .story-img { order: 2; }
        .story-item.reverse .story-text { order: 1; }
        .story-img img {
            width: 100%;
            aspect-ratio: 4/5;
            object-fit: cover;
            border: 4px solid var(--dark-3);
            filter: grayscale(10%);
        }
        .story-milestone-tag {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--maroon);
            margin-bottom: 0.5rem;
        }
        .story-milestone-title {
            font-family: var(--font-script);
            font-size: 2.5rem;
            color: var(--white);
            margin-bottom: 1rem;
            line-height: 1.1;
        }
        .story-milestone-desc {
            font-size: 0.9rem;
            color: var(--gray);
            line-height: 1.9;
        }
        .story-text-only {
            max-width: 700px;
            margin: 0 auto;
            font-size: 1rem;
            color: var(--gray);
            line-height: 2;
            text-align: center;
        }

        /* ─── Gallery (Masonry) ─── */
        .gallery-section { background: var(--dark); padding: 6rem 2rem; }
        .gallery-masonry {
            column-count: 3;
            column-gap: 1rem;
            max-width: 1100px;
            margin: 0 auto;
        }
        .gallery-item {
            break-inside: avoid;
            margin-bottom: 1rem;
            overflow: hidden;
            position: relative;
        }
        .gallery-item img {
            width: 100%;
            display: block;
            transition: transform 0.5s ease;
        }
        .gallery-item:hover img { transform: scale(1.05); }
        .gallery-empty {
            text-align: center;
            color: var(--gray);
            font-size: 0.9rem;
            font-style: italic;
        }

        /* ─── Amplop Digital ─── */
        .amplop-section { background: var(--dark-2); padding: 5rem 2rem; }
        .amplop-card {
            max-width: 500px;
            margin: 0 auto;
            background: var(--dark-3);
            border: 1px solid rgba(192,57,43,0.4);
            padding: 3rem;
            text-align: center;
        }
        .amplop-icon { font-size: 2.5rem; color: var(--maroon); margin-bottom: 1.5rem; }
        .amplop-label { font-size: 0.7rem; font-weight: 700; letter-spacing: 3px; text-transform: uppercase; color: var(--gray); margin-bottom: 0.5rem; }
        .amplop-bank { font-size: 1.2rem; font-weight: 700; color: var(--white); margin-bottom: 0.25rem; }
        .amplop-acct { font-size: 1.6rem; font-weight: 900; color: var(--maroon); letter-spacing: 2px; margin-bottom: 0.5rem; }
        .amplop-name { font-size: 0.9rem; color: var(--gray); margin-bottom: 2rem; }
        .amplop-copy-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.9rem 2.5rem;
            background: var(--maroon);
            color: var(--white);
            border: none;
            font-family: var(--font-body);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.3s;
        }
        .amplop-copy-btn:hover { background: var(--maroon-dark); }

        /* ─── RSVP + Wishes ─── */
        .rsvp-section { background: var(--dark); padding: 6rem 2rem; }
        .rsvp-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            max-width: 1000px;
            margin: 0 auto;
        }
        .rsvp-form-wrap h3 {
            font-family: var(--font-script);
            font-size: 2.5rem;
            color: var(--white);
            margin-bottom: 1.5rem;
        }
        .flash-msg {
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .flash-success { background: rgba(39,174,96,0.15); border: 1px solid #27ae60; color: #27ae60; }
        .form-group { margin-bottom: 1.25rem; }
        .form-group label { display: block; font-size: 0.7rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: var(--gray); margin-bottom: 0.5rem; }
        .form-control {
            width: 100%;
            padding: 0.9rem 1.2rem;
            background: var(--dark-2);
            border: 1px solid rgba(255,255,255,0.1);
            color: var(--white);
            font-family: var(--font-body);
            font-size: 0.9rem;
            transition: border-color 0.3s;
            outline: none;
        }
        .form-control:focus { border-color: var(--maroon); }
        select.form-control option { background: var(--dark-2); }
        .form-submit {
            width: 100%;
            padding: 1rem;
            background: var(--maroon);
            color: var(--white);
            border: none;
            font-family: var(--font-body);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.3s;
        }
        .form-submit:hover { background: var(--maroon-dark); }

        /* Wishes */
        .wishes-wrap h3 { font-family: var(--font-script); font-size: 2.5rem; color: var(--white); margin-bottom: 1.5rem; }
        .wishes-list { display: flex; flex-direction: column; gap: 1rem; max-height: 500px; overflow-y: auto; padding-right: 0.5rem; }
        .wishes-list::-webkit-scrollbar { width: 4px; }
        .wishes-list::-webkit-scrollbar-track { background: var(--dark-2); }
        .wishes-list::-webkit-scrollbar-thumb { background: var(--maroon); }
        .wish-card { background: var(--dark-2); padding: 1.25rem; border-left: 3px solid var(--maroon); }
        .wish-guest { font-size: 0.75rem; font-weight: 700; color: var(--maroon); letter-spacing: 1px; margin-bottom: 0.4rem; }
        .wish-msg { font-size: 0.85rem; color: var(--gray); line-height: 1.6; }
        .wishes-empty { font-size: 0.85rem; color: var(--gray); font-style: italic; }

        /* ─── Footer ─── */
        .footer {
            background: var(--dark-2);
            padding: 4rem 2rem;
            text-align: center;
            border-top: 1px solid rgba(192,57,43,0.3);
        }
        .footer-name {
            font-family: var(--font-script);
            font-size: 3rem;
            color: var(--white);
            margin-bottom: 0.5rem;
        }
        .footer-tagline { font-size: 0.75rem; letter-spacing: 3px; text-transform: uppercase; color: var(--gray); }
        .footer-line { width: 40px; height: 2px; background: var(--maroon); margin: 1.5rem auto; }
        .footer-copy { font-size: 0.75rem; color: rgba(255,255,255,0.3); }

        /* ─── Music Player ─── */
        .music-player {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            z-index: 999;
        }
        .music-btn {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: var(--maroon);
            border: none;
            color: var(--white);
            font-size: 1.3rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 20px rgba(192,57,43,0.4);
            transition: transform 0.3s, background 0.3s;
            animation: pulse-music 2s ease infinite;
        }
        .music-btn:hover { transform: scale(1.1); background: var(--maroon-dark); }
        @keyframes pulse-music {
            0%, 100% { box-shadow: 0 4px 20px rgba(192,57,43,0.4); }
            50% { box-shadow: 0 4px 30px rgba(192,57,43,0.7); }
        }
        .music-btn.paused { animation: none; }

        /* ─── Responsive Media Queries ─── */
        @media (max-width: 992px) {
            .hero-name { font-size: 4.5rem; }
            .couple-grid { gap: 2rem; }
            .couple-photo { width: 220px; height: 300px; }
            .story-item { gap: 2.5rem; }
        }

        @media (max-width: 768px) {
            body { font-size: 15px; }
            
            /* Navbar & Guest Banner */
            .guest-banner {
                padding: 0.5rem 1rem;
                font-size: 0.78rem;
                letter-spacing: 0.8px;
                line-height: 1.4;
            }
            .navbar {
                position: sticky;
                top: 0;
                margin-top: 0 !important;
                padding: 0.75rem 0;
                background: rgba(17, 17, 17, 0.95);
                backdrop-filter: blur(10px);
                border-bottom: 1px solid rgba(192, 57, 43, 0.3);
            }
            .nav-container {
                padding: 0 1.25rem;
            }
            .nav-logo {
                font-size: 1.35rem;
                max-width: calc(100% - 48px);
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .mobile-toggle {
                display: block;
                font-size: 1.3rem;
                padding: 0.25rem;
            }
            .nav-menu {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: rgba(20, 20, 20, 0.98);
                backdrop-filter: blur(15px);
                border-bottom: 2px solid var(--maroon);
                padding: 1.25rem 1.5rem;
                gap: 1rem;
                box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            }
            .nav-menu.open {
                display: flex;
            }
            .nav-menu a {
                font-size: 0.85rem;
                letter-spacing: 2px;
                padding: 0.4rem 0;
            }

            /* Sections */
            .section {
                padding: 4rem 1.25rem;
            }
            .section-header {
                margin-bottom: 2.5rem;
            }
            .section-tag {
                font-size: 0.65rem;
                letter-spacing: 3px;
            }
            .section-title {
                font-size: 2.6rem;
            }

            /* Hero */
            .hero {
                min-height: 100svh;
                min-height: 100dvh;
                padding: 4rem 1.25rem 3rem;
            }
            .hero-content {
                padding: 1rem 0;
            }
            .hero-eyebrow {
                font-size: 0.7rem;
                letter-spacing: 3.5px;
                margin-bottom: 1rem;
            }
            .hero-name {
                font-size: 3.2rem;
                line-height: 1.15;
            }
            .hero-name .ampersand {
                font-size: 1.8rem;
                margin: 0.15rem 0;
            }
            .hero-date {
                font-size: 0.85rem;
                letter-spacing: 2.5px;
                margin: 1.25rem 0 1.75rem;
            }
            .hero-btn {
                padding: 0.85rem 2.25rem;
                font-size: 0.7rem;
                letter-spacing: 2px;
                width: 100%;
                max-width: 280px;
                box-sizing: border-box;
            }
            .scroll-indicator {
                bottom: 1.5rem;
                font-size: 0.65rem;
            }

            /* Countdown */
            .countdown-section {
                padding: 2.5rem 1rem;
            }
            .countdown-label {
                font-size: 0.7rem;
                letter-spacing: 3px;
                margin-bottom: 1.25rem;
            }
            .countdown-grid {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 0.5rem;
                max-width: 380px;
                margin: 0 auto;
            }
            .countdown-sep {
                display: none;
            }
            .countdown-item {
                min-width: 0;
                background: rgba(255, 255, 255, 0.04);
                border: 1px solid rgba(192, 57, 43, 0.3);
                border-radius: 8px;
                padding: 0.75rem 0.25rem;
            }
            .countdown-number {
                font-size: 1.85rem;
            }
            .countdown-unit {
                font-size: 0.6rem;
                letter-spacing: 1px;
                margin-top: 0.25rem;
            }

            /* Couple */
            .couple-section {
                padding: 4rem 1.25rem;
            }
            .couple-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            .couple-card:nth-child(1) { order: 1; }
            .couple-divider          { order: 2; margin: -0.5rem 0; }
            .couple-card:nth-child(3) { order: 3; }
            .couple-photo {
                width: 180px;
                height: 240px;
                border-radius: 8px;
                border-width: 3px;
                margin-bottom: 1rem;
            }
            .couple-name {
                font-size: 2.2rem;
            }
            .couple-and {
                font-size: 2.8rem;
            }
            .couple-parents {
                font-size: 0.8rem;
                max-width: 280px;
                margin-left: auto;
                margin-right: auto;
            }

            /* Events */
            .events-section {
                padding: 4rem 1.25rem;
            }
            .events-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            .event-card {
                padding: 2.25rem 1.25rem;
                border-radius: 12px;
                border: 1px solid rgba(255, 255, 255, 0.05);
            }
            .event-name {
                font-size: 1.9rem;
            }
            .event-map-btn {
                width: 100%;
                justify-content: center;
                padding: 0.75rem 1rem;
            }

            /* Story */
            .story-section {
                padding: 4rem 1.25rem;
            }
            .story-item {
                grid-template-columns: 1fr;
                gap: 1.25rem;
                margin-bottom: 2rem;
                background: var(--dark-3);
                padding: 1.25rem;
                border-radius: 12px;
                border: 1px solid rgba(255, 255, 255, 0.06);
            }
            .story-item .story-img {
                order: 1 !important;
            }
            .story-item .story-text {
                order: 2 !important;
                text-align: center;
            }
            .story-img img {
                width: 100%;
                max-height: 280px;
                object-fit: cover;
                border-radius: 8px;
                border: none;
            }
            .story-milestone-title {
                font-size: 1.9rem;
                margin-bottom: 0.5rem;
            }
            .story-milestone-desc {
                font-size: 0.875rem;
                line-height: 1.7;
            }

            /* Gallery */
            .gallery-section {
                padding: 4rem 1.25rem;
            }
            .gallery-masonry {
                column-count: 2;
                column-gap: 0.625rem;
            }
            .gallery-item {
                margin-bottom: 0.625rem;
                border-radius: 8px;
            }

            /* Amplop Digital */
            .amplop-section {
                padding: 4rem 1.25rem;
            }
            .amplop-card {
                padding: 2.25rem 1.25rem;
                border-radius: 12px;
            }
            .amplop-bank {
                font-size: 1.1rem;
            }
            .amplop-acct {
                font-size: 1.45rem;
                letter-spacing: 1.5px;
                word-break: break-all;
            }
            .amplop-copy-btn {
                width: 100%;
                justify-content: center;
                padding: 0.85rem 1.5rem;
            }

            /* RSVP & Wishes */
            .rsvp-section {
                padding: 4rem 1.25rem;
            }
            .rsvp-grid {
                grid-template-columns: 1fr;
                gap: 2.5rem;
            }
            .rsvp-form-wrap h3,
            .wishes-wrap h3 {
                font-size: 2.1rem;
                text-align: center;
                margin-bottom: 1.25rem;
            }
            .form-submit {
                padding: 0.9rem;
            }
            .wishes-list {
                max-height: 400px;
            }

            /* Floating Music */
            .music-player {
                bottom: 1.25rem;
                right: 1.25rem;
            }
            .music-btn {
                width: 48px;
                height: 48px;
                font-size: 1.15rem;
            }

            /* Footer */
            .footer {
                padding: 3rem 1.25rem;
            }
            .footer-name {
                font-size: 2.4rem;
            }
        }

        @media (max-width: 480px) {
            .hero-name {
                font-size: 2.75rem;
            }
            .countdown-number {
                font-size: 1.6rem;
            }
            .countdown-grid {
                max-width: 100%;
            }
            .section-title {
                font-size: 2.3rem;
            }
        }
    </style>
</head>
<body>

    <!-- Guest Banner -->
    <div class="guest-banner" style="position:relative;z-index:1002;">
        <span>Kepada Yth.</span> <strong>{{ $guestName ?? 'Tamu Undangan' }}</strong> <span>— Anda diundang untuk merayakan hari bahagia kami</span>
    </div>

    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <a href="#hero" class="nav-logo">{{ $invitation->bride_name }} & {{ $invitation->groom_name }}</a>
            <button class="mobile-toggle" id="mobileToggle"><i class="fas fa-bars"></i></button>
            <ul class="nav-menu" id="navMenu">
                <li><a href="#couple">Pasangan</a></li>
                <li><a href="#events">Acara</a></li>
                <li><a href="#story">Cerita</a></li>
                <li><a href="#gallery">Galeri</a></li>
                <li><a href="#rsvp">RSVP</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero" id="hero">
        <div class="hero-bg" id="heroBg"></div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <p class="hero-eyebrow">The Wedding of</p>
            <h1 class="hero-name">
                {{ $invitation->bride_name }}
                <span class="ampersand">&</span>
                {{ $invitation->groom_name }}
            </h1>
            <p class="hero-date">{{ $invitation->wedding_date_formatted ?? '' }}</p>
            <a href="#events" class="hero-btn">Lihat Detail Acara</a>
        </div>
        <a href="#countdown" class="scroll-indicator">
            <span>Scroll</span><i class="fas fa-chevron-down"></i>
        </a>
    </section>

    <!-- Countdown -->
    <section class="countdown-section" id="countdown">
        <p class="countdown-label">Menghitung Hari Menuju Hari Bahagia</p>
        <div class="countdown-grid">
            <div class="countdown-item">
                <div class="countdown-number" id="cdDays">00</div>
                <div class="countdown-unit">Hari</div>
            </div>
            <div class="countdown-sep">:</div>
            <div class="countdown-item">
                <div class="countdown-number" id="cdHours">00</div>
                <div class="countdown-unit">Jam</div>
            </div>
            <div class="countdown-sep">:</div>
            <div class="countdown-item">
                <div class="countdown-number" id="cdMinutes">00</div>
                <div class="countdown-unit">Menit</div>
            </div>
            <div class="countdown-sep">:</div>
            <div class="countdown-item">
                <div class="countdown-number" id="cdSeconds">00</div>
                <div class="countdown-unit">Detik</div>
            </div>
        </div>
    </section>

    <!-- Couple -->
    <section class="couple-section section" id="couple">
        <div class="container">
            <div class="section-header">
                <p class="section-tag">Mempelai</p>
                <h2 class="section-title">{{ $invitation->couple_title }}</h2>
                <div class="section-line"></div>
            </div>
            <div class="couple-grid">
                <div class="couple-card">
                    @if($invitation->bride_photo_url)
                    <img src="{{ $invitation->bride_photo_url }}" alt="{{ $invitation->bride_name }}" class="couple-photo">
                    @else
                    <div style="width:260px;height:340px;background:#222;display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;border:4px solid var(--maroon);">
                        <i class="fas fa-user" style="font-size:4rem;color:#555;"></i>
                    </div>
                    @endif
                    <p class="couple-role">Mempelai Wanita</p>
                    <h3 class="couple-name">{{ $invitation->bride_name }}</h3>
                    @if($invitation->bride_father || $invitation->bride_mother)
                    <p class="couple-parents">
                        Putri dari Bpk. {{ $invitation->bride_father ?? '—' }}<br>
                        dan Ibu {{ $invitation->bride_mother ?? '—' }}
                    </p>
                    @endif
                </div>
                <div class="couple-divider">
                    <span class="couple-and">&</span>
                </div>
                <div class="couple-card">
                    @if($invitation->groom_photo_url)
                    <img src="{{ $invitation->groom_photo_url }}" alt="{{ $invitation->groom_name }}" class="couple-photo">
                    @else
                    <div style="width:260px;height:340px;background:#222;display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;border:4px solid var(--maroon);">
                        <i class="fas fa-user" style="font-size:4rem;color:#555;"></i>
                    </div>
                    @endif
                    <p class="couple-role">Mempelai Pria</p>
                    <h3 class="couple-name">{{ $invitation->groom_name }}</h3>
                    @if($invitation->groom_father || $invitation->groom_mother)
                    <p class="couple-parents">
                        Putra dari Bpk. {{ $invitation->groom_father ?? '—' }}<br>
                        dan Ibu {{ $invitation->groom_mother ?? '—' }}
                    </p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Events -->
    <section class="events-section section" id="events">
        <div class="container">
            <div class="section-header">
                <p class="section-tag">Jadwal Acara</p>
                <h2 class="section-title">Rangkaian Acara</h2>
                <div class="section-line"></div>
            </div>
            <div class="events-grid">
                <!-- Akad -->
                <div class="event-card">
                    <div class="event-icon"><i class="fas fa-mosque"></i></div>
                    <p class="event-type">Akad Nikah</p>
                    <h3 class="event-name">Akad Nikah</h3>
                    @if($invitation->akad_date)
                    <p class="event-datetime"><i class="fas fa-calendar-alt" style="color:var(--maroon);margin-right:0.5rem;"></i>{{ $invitation->akad_date }}</p>
                    @endif
                    @if($invitation->akad_time)
                    <p class="event-datetime"><i class="fas fa-clock" style="color:var(--maroon);margin-right:0.5rem;"></i>{{ $invitation->akad_time }} WIB</p>
                    @endif
                    @if($invitation->venue_name)
                    <p class="event-venue">{{ $invitation->venue_name }}</p>
                    @endif
                    @if($invitation->venue_address)
                    <p class="event-venue">{{ $invitation->venue_address }}</p>
                    @endif
                    @if($invitation->venue_map_link)
                    <a href="{{ $invitation->venue_map_link }}" target="_blank" class="event-map-btn">
                        <i class="fas fa-map-marker-alt"></i> Google Maps
                    </a>
                    @endif
                </div>
                <!-- Resepsi -->
                <div class="event-card">
                    <div class="event-icon"><i class="fas fa-glass-cheers"></i></div>
                    <p class="event-type">Resepsi Pernikahan</p>
                    <h3 class="event-name">Resepsi</h3>
                    @if($invitation->wedding_date_formatted)
                    <p class="event-datetime"><i class="fas fa-calendar-alt" style="color:var(--maroon);margin-right:0.5rem;"></i>{{ $invitation->wedding_date_formatted }}</p>
                    @endif
                    @if($invitation->wedding_time)
                    <p class="event-datetime"><i class="fas fa-clock" style="color:var(--maroon);margin-right:0.5rem;"></i>{{ $invitation->wedding_time }} WIB</p>
                    @endif
                    @if($invitation->reception_venue)
                    <p class="event-venue">{{ $invitation->reception_venue }}</p>
                    @endif
                    @if($invitation->reception_address)
                    <p class="event-venue">{{ $invitation->reception_address }}</p>
                    @endif
                    @if($invitation->venue_map_link)
                    <a href="{{ $invitation->venue_map_link }}" target="_blank" class="event-map-btn">
                        <i class="fas fa-map-marker-alt"></i> Google Maps
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Story -->
    <section class="story-section" id="story">
        <div class="container">
            <div class="section-header">
                <p class="section-tag">Perjalanan Cinta</p>
                <h2 class="section-title">Cerita Kita</h2>
                <div class="section-line"></div>
            </div>
            @if(is_array($invitation->love_story_milestones) && count($invitation->love_story_milestones) > 0)
                @foreach($invitation->love_story_milestones as $index => $milestone)
                <div class="story-item {{ $index % 2 !== 0 ? 'reverse' : '' }}">
                    <div class="story-img">
                        @if(!empty($milestone['photo']))
                        <img src="{{ str_starts_with($milestone['photo'], 'http') ? $milestone['photo'] : asset('storage/' . $milestone['photo']) }}" alt="{{ $milestone['title'] ?? '' }}">
                        @else
                        <div style="width:100%;aspect-ratio:4/5;background:#222;display:flex;align-items:center;justify-content:center;">
                            <i class="fas fa-heart" style="font-size:3rem;color:#333;"></i>
                        </div>
                        @endif
                    </div>
                    <div class="story-text">
                        @if(!empty($milestone['date']))
                        <p class="story-milestone-tag">{{ $milestone['date'] }}</p>
                        @endif
                        <h3 class="story-milestone-title">{{ $milestone['title'] ?? 'Momen Spesial' }}</h3>
                        <p class="story-milestone-desc">{{ $milestone['description'] ?? '' }}</p>
                    </div>
                </div>
                @endforeach
            @elseif($invitation->love_story)
                <p class="story-text-only">{{ $invitation->love_story }}</p>
            @else
                <p class="story-text-only" style="color:#555;font-style:italic;">Belum ada cerita cinta yang ditambahkan.</p>
            @endif
        </div>
    </section>

    <!-- Gallery -->
    <section class="gallery-section section" id="gallery">
        <div class="container">
            <div class="section-header">
                <p class="section-tag">Galeri</p>
                <h2 class="section-title">Momen Berharga</h2>
                <div class="section-line"></div>
            </div>
            @if($invitation->gallery_photo_urls && count($invitation->gallery_photo_urls) > 0)
            <div class="gallery-masonry">
                @foreach($invitation->gallery_photo_urls as $photo)
                <div class="gallery-item">
                    <img src="{{ $photo }}" alt="Gallery Photo" loading="lazy">
                </div>
                @endforeach
            </div>
            @else
            <p class="gallery-empty">Belum ada foto galeri.</p>
            @endif
        </div>
    </section>

    <!-- Amplop Digital -->
    @if($invitation->bank_name)
    <section class="amplop-section" id="amplop">
        <div class="container">
            <div class="section-header">
                <p class="section-tag">Amplop Digital</p>
                <h2 class="section-title">Kirim Doa & Hadiah</h2>
                <div class="section-line"></div>
            </div>
            <div class="amplop-card">
                <div class="amplop-icon"><i class="fas fa-university"></i></div>
                <p class="amplop-label">Transfer via</p>
                <p class="amplop-bank">{{ $invitation->bank_name }}</p>
                <p class="amplop-acct">{{ $invitation->bank_account_number }}</p>
                <p class="amplop-name">a.n. {{ $invitation->bank_account_name }}</p>
                <button class="amplop-copy-btn" onclick="copyRekening('{{ $invitation->bank_account_number }}', this)">
                    <i class="fas fa-copy"></i> Salin Nomor Rekening
                </button>
            </div>
        </div>
    </section>
    @endif

    <!-- RSVP + Wishes -->
    <section class="rsvp-section section" id="rsvp">
        <div class="container">
            <div class="section-header">
                <p class="section-tag">Konfirmasi Kehadiran</p>
                <h2 class="section-title">RSVP & Ucapan</h2>
                <div class="section-line"></div>
            </div>
            <div class="rsvp-grid">
                <!-- RSVP Form -->
                <div class="rsvp-form-wrap">
                    <h3>Konfirmasi Kehadiran</h3>
                    @if(session('rsvp_success'))
                    <div class="flash-msg flash-success"><i class="fas fa-check-circle"></i> {{ session('rsvp_success') }}</div>
                    @endif
                    <form method="POST" action="{{ route('invitation.rsvp', $invitation->invitation_code) }}">
                        @csrf
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="guest_name" class="form-control" value="{{ $guestName ?? '' }}" placeholder="Nama Anda" required>
                        </div>
                        <div class="form-group">
                            <label>Konfirmasi Kehadiran</label>
                            <select name="attendance" class="form-control" required>
                                <option value="">— Pilih —</option>
                                <option value="hadir">Hadir</option>
                                <option value="tidak_hadir">Tidak Dapat Hadir</option>
                                <option value="mungkin">Mungkin Hadir</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Jumlah Tamu</label>
                            <input type="number" name="guest_count" class="form-control" value="1" min="1" max="10">
                        </div>
                        <button type="submit" class="form-submit">Kirim Konfirmasi</button>
                    </form>
                </div>
                <!-- Wishes -->
                <div class="wishes-wrap">
                    <h3>Ucapan & Doa</h3>
                    @if(session('wish_success'))
                    <div class="flash-msg flash-success"><i class="fas fa-check-circle"></i> {{ session('wish_success') }}</div>
                    @endif
                    <form method="POST" action="{{ route('invitation.wish', $invitation->invitation_code) }}" style="margin-bottom:2rem;">
                        @csrf
                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" name="guest_name" class="form-control" value="{{ $guestName ?? '' }}" placeholder="Nama Anda" required>
                        </div>
                        <div class="form-group">
                            <label>Ucapan & Doa</label>
                            <textarea name="message" class="form-control" rows="3" placeholder="Tuliskan ucapan terbaik Anda..." required></textarea>
                        </div>
                        <button type="submit" class="form-submit">Kirim Ucapan</button>
                    </form>
                    <div class="wishes-list">
                        @forelse($invitation->wishes ?? [] as $wish)
                        <div class="wish-card">
                            <p class="wish-guest"><i class="fas fa-user" style="margin-right:0.4rem;"></i>{{ $wish->guest_name }}</p>
                            <p class="wish-msg">{{ $wish->message }}</p>
                        </div>
                        @empty
                        <p class="wishes-empty">Belum ada ucapan. Jadilah yang pertama!</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-name">{{ $invitation->bride_name }} & {{ $invitation->groom_name }}</div>
        <p class="footer-tagline">{{ $invitation->wedding_date_formatted ?? '' }}</p>
        <div class="footer-line"></div>
        <p class="footer-copy">&copy; {{ date('Y') }} Wedding Invitation &mdash; Made with <i class="fas fa-heart" style="color:var(--maroon);"></i></p>
    </footer>

    <!-- Music Player -->
    @if(!empty($invitation->custom_music))
    <div class="music-player">
        <audio id="bgMusic" loop>
            <source src="{{ asset('storage/' . $invitation->custom_music) }}" type="audio/mpeg">
        </audio>
        <button class="music-btn paused" id="musicBtn" onclick="toggleMusic()" title="Musik">
            <i class="fas fa-music" id="musicIcon"></i>
        </button>
    </div>
    @endif

    <script>
        // Navbar
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 80) navbar.classList.add('scrolled');
            else navbar.classList.remove('scrolled');
        });

        // Mobile toggle
        document.getElementById('mobileToggle').addEventListener('click', () => {
            document.getElementById('navMenu').classList.toggle('open');
        });

        // Close mobile menu when link clicked
        document.querySelectorAll('#navMenu a').forEach(link => {
            link.addEventListener('click', () => {
                document.getElementById('navMenu').classList.remove('open');
            });
        });

        // Countdown
        (function() {
            const weddingDate = new Date('{{ $invitation->wedding_date ?? date("Y-m-d") }}T{{ $invitation->wedding_time ?? "08:00" }}:00');
            function update() {
                const now = new Date();
                const diff = weddingDate - now;
                if (diff <= 0) {
                    document.getElementById('cdDays').textContent = '00';
                    document.getElementById('cdHours').textContent = '00';
                    document.getElementById('cdMinutes').textContent = '00';
                    document.getElementById('cdSeconds').textContent = '00';
                    return;
                }
                const d = Math.floor(diff / (1000*60*60*24));
                const h = Math.floor((diff % (1000*60*60*24)) / (1000*60*60));
                const m = Math.floor((diff % (1000*60*60)) / (1000*60));
                const s = Math.floor((diff % (1000*60)) / 1000);
                document.getElementById('cdDays').textContent = String(d).padStart(2, '0');
                document.getElementById('cdHours').textContent = String(h).padStart(2, '0');
                document.getElementById('cdMinutes').textContent = String(m).padStart(2, '0');
                document.getElementById('cdSeconds').textContent = String(s).padStart(2, '0');
            }
            update();
            setInterval(update, 1000);
        })();

        // Hero parallax
        (function() {
            const bg = document.getElementById('heroBg');
            if (!bg) return;
            window.addEventListener('scroll', () => {
                bg.style.transform = 'scale(1.05) translateY(' + (window.scrollY * 0.2) + 'px)';
            });
        })();

        // Copy rekening
        function copyRekening(number, btn) {
            navigator.clipboard.writeText(number).then(() => {
                const orig = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i> Tersalin!';
                setTimeout(() => { btn.innerHTML = orig; }, 2000);
            }).catch(() => {
                const ta = document.createElement('textarea');
                ta.value = number;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                document.body.removeChild(ta);
                const orig = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i> Tersalin!';
                setTimeout(() => { btn.innerHTML = orig; }, 2000);
            });
        }

        // Music
        function toggleMusic() {
            const audio = document.getElementById('bgMusic');
            const btn = document.getElementById('musicBtn');
            const icon = document.getElementById('musicIcon');
            if (!audio) return;
            if (audio.paused) {
                audio.play();
                btn.classList.remove('paused');
                icon.className = 'fas fa-pause';
            } else {
                audio.pause();
                btn.classList.add('paused');
                icon.className = 'fas fa-music';
            }
        }
    </script>
    @include('invitation-templates.partials.quick-nav')
</body>
</html>
