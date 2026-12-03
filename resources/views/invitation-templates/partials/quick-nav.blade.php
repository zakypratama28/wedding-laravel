@php
    $quickNavItems = [
        ['home,hero,quote', 'Home', 'fa-house'],
        ['couple,groom,bride', 'Mempelai', 'fa-heart'],
        ['events,date,countdown', 'Acara', 'fa-calendar-days'],
    ];

    if (($invitation->love_story_milestones && count($invitation->love_story_milestones) > 0) || $invitation->love_story) {
        $quickNavItems[] = ['story', 'Cerita', 'fa-book-open'];
    }

    $quickNavItems[] = ['gallery', 'Galeri', 'fa-images'];

    if ($invitation->bank_name) {
        $quickNavItems[] = ['gift,amplop', 'Amplop', 'fa-gift'];
    }

    $quickNavItems[] = ['rsvp', 'RSVP', 'fa-envelope-open-text'];
@endphp

<style>
    .invitation-quick-nav {
        position: fixed;
        left: 50%;
        bottom: calc(10px + env(safe-area-inset-bottom));
        transform: translateX(-50%);
        z-index: 9000;
        display: none;
        align-items: stretch;
        gap: 2px;
        width: calc(100% - 16px);
        max-width: 560px;
        padding: 6px;
        border-radius: 18px;
        background: rgba(24, 18, 20, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.16);
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.38);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
    }

    .invitation-quick-nav a {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 3px;
        padding: 7px 2px 6px;
        border-radius: 12px;
        color: rgba(255, 255, 255, 0.66);
        font-family: 'Poppins', system-ui, sans-serif;
        font-size: 0.55rem;
        font-weight: 600;
        letter-spacing: 0.01em;
        line-height: 1.1;
        text-align: center;
        text-decoration: none;
        white-space: nowrap;
        transition: color 0.2s ease, background 0.2s ease;
    }

    .invitation-quick-nav a i { font-size: 0.92rem; }
    .invitation-quick-nav a span { max-width: 100%; overflow: hidden; text-overflow: ellipsis; }
    .invitation-quick-nav a.active { color: #e9c58d; background: rgba(233, 197, 141, 0.14); }
    .invitation-quick-nav a:hover { color: #fff; }
    body.locked .invitation-quick-nav { display: none !important; }

    @media (min-width: 769px) {
        .invitation-quick-nav { display: none !important; }
    }

    @media (max-width: 768px) {
        .invitation-quick-nav { display: flex; }

        .nav-toggle,
        .menu-toggle,
        .mobile-toggle,
        .nav-menu,
        .nav-links,
        .menu-overlay {
            display: none !important;
        }

        body > nav:not([class]) { display: none !important; }

        body { padding-bottom: calc(78px + env(safe-area-inset-bottom)); }
        section[id] { scroll-margin-top: 68px; }

        .music-btn,
        .music-toggle,
        .music-floater,
        .music-player {
            bottom: calc(84px + env(safe-area-inset-bottom)) !important;
        }
    }
</style>

<nav class="invitation-quick-nav" aria-label="Navigasi undangan">
    @foreach($quickNavItems as [$targets, $label, $icon])
        <a href="#" data-targets="{{ $targets }}" aria-label="{{ $label }}">
            <i class="fas {{ $icon }}"></i><span>{{ $label }}</span>
        </a>
    @endforeach
</nav>

<script>
(function () {
    const nav = document.querySelector('.invitation-quick-nav');
    if (!nav) return;

    const links = Array.from(nav.querySelectorAll('a[data-targets]'));

    links.forEach(link => {
        const target = link.dataset.targets
            .split(',')
            .map(id => document.getElementById(id.trim()))
            .find(Boolean);

        if (!target) {
            link.remove();
            return;
        }

        link.href = '#' + target.id;
        link.addEventListener('click', event => {
            event.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    const activeLinks = Array.from(nav.querySelectorAll('a[href^="#"]'));
    const sections = activeLinks
        .map(link => document.querySelector(link.getAttribute('href')))
        .filter(Boolean);

    const updateActive = () => {
        const marker = window.scrollY + window.innerHeight * 0.35;
        let current = sections[0];

        sections.forEach(section => {
            const top = section.getBoundingClientRect().top + window.scrollY;
            if (top <= marker) current = section;
        });

        activeLinks.forEach(link => {
            link.classList.toggle('active', current && link.getAttribute('href') === '#' + current.id);
        });
    };

    window.addEventListener('scroll', updateActive, { passive: true });
    window.addEventListener('resize', updateActive);
    updateActive();
})();
</script>

@include('invitation-templates.partials.motion')
