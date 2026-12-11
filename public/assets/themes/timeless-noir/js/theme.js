(() => {
    'use strict';

    const $ = (selector, root = document) => root.querySelector(selector);
    const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));
    const toastEl = $('#toastMessage');
    let toastTimer;

    const toast = (message) => {
        if (!toastEl) return;
        toastEl.textContent = message;
        toastEl.classList.add('is-visible');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toastEl.classList.remove('is-visible'), 2600);
    };

    /* ---------------------------------------------------------------------
       Music
    --------------------------------------------------------------------- */
    const audio = $('#bgMusic');
    const musicToggle = $('#musicToggle');

    const setMusicState = (playing) => {
        if (!musicToggle) return;
        musicToggle.classList.toggle('is-playing', playing);
        musicToggle.setAttribute('aria-label', playing ? 'Jeda musik' : 'Putar musik');
        musicToggle.innerHTML = playing
            ? '<i class="bi bi-pause-fill"></i>'
            : '<i class="bi bi-music-note-beamed"></i>';
    };

    const playMusic = () => {
        if (!audio) return;
        audio.volume = 0.55;
        const promise = audio.play();
        if (promise && typeof promise.then === 'function') {
            promise.then(() => setMusicState(true)).catch(() => setMusicState(false));
        }
    };

    if (audio && musicToggle) {
        if (!audio.getAttribute('src')) {
            musicToggle.hidden = true;
        } else {
            musicToggle.addEventListener('click', () => {
                if (audio.paused) playMusic();
                else {
                    audio.pause();
                    setMusicState(false);
                }
            });
            audio.addEventListener('play', () => setMusicState(true));
            audio.addEventListener('pause', () => setMusicState(false));
        }
    }

    /* ---------------------------------------------------------------------
       Cover modal + AOS
    --------------------------------------------------------------------- */
    document.addEventListener('DOMContentLoaded', () => {
        if (window.AOS) {
            AOS.init({ once: true, duration: 900, offset: 80, easing: 'ease-out-cubic' });
        }

        const coverModalEl = $('#modalInvitation');
        if (coverModalEl && window.bootstrap) {
            const coverModal = new bootstrap.Modal(coverModalEl, { backdrop: 'static', keyboard: false });
            coverModal.show();
        }

        const openButton = $('#btn-open-invitation');
        if (openButton) {
            openButton.addEventListener('click', () => {
                playMusic();
                setTimeout(() => window.AOS && AOS.refreshHard(), 300);
            });
        }
    });

    /* ---------------------------------------------------------------------
       Countdown
    --------------------------------------------------------------------- */
    const countdown = $('#countdown');
    if (countdown) {
        const target = countdown.dataset.countdownTarget ? new Date(countdown.dataset.countdownTarget) : null;
        const values = {
            days: $('[data-countdown-value="days"]', countdown),
            hours: $('[data-countdown-value="hours"]', countdown),
            minutes: $('[data-countdown-value="minutes"]', countdown),
            seconds: $('[data-countdown-value="seconds"]', countdown),
        };
        const set = (el, value) => { if (el) el.textContent = String(value).padStart(2, '0'); };

        const tick = () => {
            if (!target || Number.isNaN(target.getTime())) {
                countdown.hidden = true;
                return;
            }
            const diff = target.getTime() - Date.now();
            if (diff <= 0) {
                set(values.days, 0);
                set(values.hours, 0);
                set(values.minutes, 0);
                set(values.seconds, 0);
                return;
            }
            const total = Math.floor(diff / 1000);
            set(values.days, Math.floor(total / 86400));
            set(values.hours, Math.floor((total % 86400) / 3600));
            set(values.minutes, Math.floor((total % 3600) / 60));
            set(values.seconds, total % 60);
        };

        tick();
        setInterval(tick, 1000);
    }

    /* ---------------------------------------------------------------------
       Gallery
    --------------------------------------------------------------------- */
    const lightbox = $('#galleryLightbox');
    const lightboxImage = lightbox ? $('[data-lightbox-img]', lightbox) : null;

    const openLightbox = (src) => {
        if (!lightbox || !lightboxImage || !src) return;
        lightboxImage.src = src;
        if (typeof lightbox.showModal === 'function') lightbox.showModal();
        else lightbox.setAttribute('open', '');
    };

    if (lightbox) {
        $('[data-lightbox-close]', lightbox)?.addEventListener('click', () => lightbox.close());
        lightbox.addEventListener('click', (event) => {
            if (event.target === lightbox) lightbox.close();
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const mainEl = $('#main-slider');
        const thumbsEl = $('#thumbnail-slider');
        if (!mainEl || !window.Splide) return;

        const main = new Splide(mainEl, {
            type: 'fade',
            heightRatio: 0.82,
            cover: true,
            pagination: false,
            arrows: true,
            breakpoints: { 768: { heightRatio: 1 } },
        }).mount();

        if (thumbsEl) {
            new Splide(thumbsEl, {
                fixedWidth: 76,
                fixedHeight: 76,
                gap: 8,
                isNavigation: true,
                pagination: false,
                arrows: false,
                cover: true,
                drag: false,
                breakpoints: { 768: { fixedWidth: 64, fixedHeight: 64 } },
            }).sync(main).mount();
        }

        mainEl.addEventListener('click', (event) => {
            const slide = event.target.closest('.splide__slide');
            const image = slide ? $('img', slide) : null;
            if (image) openLightbox(image.currentSrc || image.src);
        });
    });

    /* ---------------------------------------------------------------------
       Copy bank + static registry
    --------------------------------------------------------------------- */
    $$('[data-copy-bank]').forEach((button) => {
        button.addEventListener('click', async () => {
            const value = button.dataset.copyBank || '';
            try {
                await navigator.clipboard.writeText(value);
                toast('Nomor rekening disalin.');
            } catch (error) {
                const input = document.createElement('textarea');
                input.value = value;
                input.setAttribute('readonly', '');
                input.style.position = 'fixed';
                input.style.opacity = '0';
                document.body.appendChild(input);
                input.select();
                document.execCommand('copy');
                input.remove();
                toast('Nomor rekening disalin.');
            }
        });
    });

    $$('[data-static-registry]').forEach((button) => {
        button.addEventListener('click', () => toast('Daftar kado adalah tampilan statis pada template ini.'));
    });

    /* ---------------------------------------------------------------------
       Bottom navigation
    --------------------------------------------------------------------- */
    document.addEventListener('DOMContentLoaded', () => {
        const nav = $('#navbar');
        if (!nav) return;
        const links = $$('a[href^="#"]', nav);
        const sections = links.map((link) => $(link.getAttribute('href'))).filter(Boolean);

        links.forEach((link) => {
            link.addEventListener('click', (event) => {
                event.preventDefault();
                const target = $(link.getAttribute('href'));
                if (!target) return;
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });

        const updateActive = () => {
            const marker = window.scrollY + window.innerHeight * 0.4;
            let current = sections[0];
            sections.forEach((section) => {
                const top = section.getBoundingClientRect().top + window.scrollY;
                if (top <= marker) current = section;
            });
            links.forEach((link) => {
                link.classList.toggle('active', current && link.getAttribute('href') === '#' + current.id);
            });
        };

        window.addEventListener('scroll', updateActive, { passive: true });
        updateActive();
    });
})();
