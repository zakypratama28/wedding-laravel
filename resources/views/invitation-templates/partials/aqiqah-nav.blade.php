@php
    $aqiqahNavItems = [
        ['home,hero', 'Depan', 'fa-house'],
        ['baby,anak', 'Si Kecil', 'fa-baby'],
        ['events,acara', 'Acara', 'fa-calendar-days'],
        ['gallery', 'Galeri', 'fa-images'],
        ['rsvp,ucapan', 'Ucapan', 'fa-envelope-open-text'],
        ['gift,hadiah', 'Kado', 'fa-gift'],
    ];
@endphp

<style>
    .aqiqah-quick-nav {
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
        background: rgba(18, 28, 26, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.16);
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.38);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
    }
    .aqiqah-quick-nav a {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 3px;
        padding: 7px 2px 6px;
        border-radius: 12px;
        color: rgba(255, 255, 255, 0.68);
        font-family: 'Poppins', system-ui, sans-serif;
        font-size: 0.55rem;
        font-weight: 600;
        line-height: 1.1;
        text-align: center;
        text-decoration: none;
        white-space: nowrap;
        transition: color .2s ease, background .2s ease;
    }
    .aqiqah-quick-nav a i { font-size: 0.92rem; }
    .aqiqah-quick-nav a span { max-width: 100%; overflow: hidden; text-overflow: ellipsis; }
    .aqiqah-quick-nav a.active { color: #f0d27a; background: rgba(240, 210, 122, .14); }
    body.locked .aqiqah-quick-nav { display: none !important; }

    @media (max-width: 768px) {
        .aqiqah-quick-nav { display: flex; }
        body { padding-bottom: calc(78px + env(safe-area-inset-bottom)); }
        section[id] { scroll-margin-top: 24px; }
        .aq-music-btn { bottom: calc(84px + env(safe-area-inset-bottom)) !important; }
    }
</style>

<nav class="aqiqah-quick-nav" aria-label="Navigasi undangan aqiqah">
    @foreach($aqiqahNavItems as [$targets, $label, $icon])
        <a href="#" data-targets="{{ $targets }}" aria-label="{{ $label }}">
            <i class="fas {{ $icon }}"></i><span>{{ $label }}</span>
        </a>
    @endforeach
</nav>

<script>
(function () {
    const nav = document.querySelector('.aqiqah-quick-nav');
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
