(() => {
    'use strict';

    const $ = (selector, root = document) => root.querySelector(selector);
    const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));
    const toastEl = $('#mpToast');
    let toastTimer;

    const toast = (message) => {
        if (!toastEl) return;
        toastEl.textContent = message;
        toastEl.classList.add('is-visible');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toastEl.classList.remove('is-visible'), 2600);
    };

    /* ---------------------------------------------------------------------
       Cover
    --------------------------------------------------------------------- */
    const body = document.body;
    const rightPanel = $('.right-panel');
    const cover = $('.theme-section-cover');
    const openButton = $('#mpOpen');
    const song = $('#mpSong');
    const musicButton = $('#mpMusic');

    const setMusicState = (playing) => {
        if (!musicButton) return;
        musicButton.classList.toggle('is-playing', playing);
        musicButton.setAttribute('aria-pressed', playing ? 'true' : 'false');
        musicButton.setAttribute('aria-label', playing ? 'Pause music' : 'Play music');
    };

    const playMusic = () => {
        if (!song) return;
        song.volume = 0.55;
        const promise = song.play();
        if (promise && typeof promise.then === 'function') {
            promise.then(() => setMusicState(true)).catch(() => setMusicState(false));
        }
    };

    if (musicButton) {
        if (!song || !song.getAttribute('src')) {
            musicButton.hidden = true;
        } else {
            musicButton.addEventListener('click', () => {
                if (song.paused) playMusic();
                else {
                    song.pause();
                    setMusicState(false);
                }
            });
            song.addEventListener('play', () => setMusicState(true));
            song.addEventListener('pause', () => setMusicState(false));
        }
    }

    if (openButton && cover && rightPanel) {
        openButton.addEventListener('click', () => {
            playMusic();
            cover.classList.add('cover-exiting');
            setTimeout(() => rightPanel.classList.remove('cover-active'), 260);
            body.classList.remove('locked');
            setTimeout(() => cover.classList.add('is-done'), 1600);
        });
    }

    /* ---------------------------------------------------------------------
       Countdown
    --------------------------------------------------------------------- */
    const timer = $('[data-countdown-timer]');
    if (timer) {
        const target = timer.dataset.countdownTarget ? new Date(timer.dataset.countdownTarget) : null;
        const done = $('[data-countdown-done]');
        const values = {
            days: $('[data-countdown-value="days"]', timer),
            hours: $('[data-countdown-value="hours"]', timer),
            minutes: $('[data-countdown-value="minutes"]', timer),
            seconds: $('[data-countdown-value="seconds"]', timer),
        };
        const set = (el, value) => { if (el) el.textContent = String(value).padStart(2, '0'); };

        const tick = () => {
            if (!target || Number.isNaN(target.getTime())) {
                timer.hidden = true;
                return;
            }
            const diff = target.getTime() - Date.now();
            if (diff <= 0) {
                timer.hidden = true;
                if (done) done.hidden = false;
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
       Gallery + lightbox
    --------------------------------------------------------------------- */
    const galleryMain = $('[data-gallery-main]');
    const galleryMainImage = galleryMain ? $('img', galleryMain) : null;
    const galleryThumbs = $$('[data-gallery-index]');

    const selectThumb = (button) => {
        if (!galleryMainImage || !button) return;
        const image = $('img', button);
        if (image) {
            galleryMainImage.src = image.src;
            galleryMainImage.alt = button.getAttribute('aria-label') || '';
        }
        galleryThumbs.forEach((thumb) => {
            thumb.classList.remove('ring-2', 'ring-white', 'scale-[1.02]', 'opacity-100');
            thumb.classList.add('opacity-60', 'hover:opacity-100');
        });
        button.classList.add('ring-2', 'ring-white', 'scale-[1.02]', 'opacity-100');
        button.classList.remove('opacity-60', 'hover:opacity-100');
    };

    galleryThumbs.forEach((button) => {
        button.addEventListener('click', () => selectThumb(button));
    });

    const lightbox = $('#mpLightbox');
    const lightboxImage = lightbox ? $('[data-lightbox-img]', lightbox) : null;

    const openLightbox = (src) => {
        if (!lightbox || !lightboxImage || !src) return;
        lightboxImage.src = src;
        if (typeof lightbox.showModal === 'function') lightbox.showModal();
        else lightbox.setAttribute('open', '');
    };

    if (galleryMain) {
        galleryMain.addEventListener('click', () => openLightbox(galleryMainImage?.src));
        galleryMain.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                openLightbox(galleryMainImage?.src);
            }
        });
    }
    $$('[data-lightbox-src]').forEach((button) => {
        button.addEventListener('click', () => openLightbox(button.dataset.lightboxSrc));
    });
    if (lightbox) {
        $('[data-lightbox-close]', lightbox)?.addEventListener('click', () => lightbox.close());
        lightbox.addEventListener('click', (event) => {
            if (event.target === lightbox) lightbox.close();
        });
    }

    /* ---------------------------------------------------------------------
       Copy bank account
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

    /* ---------------------------------------------------------------------
       Static feature placeholders
    --------------------------------------------------------------------- */
    $$('[data-static-voice]').forEach((button) => {
        button.addEventListener('click', () => toast('Voice note adalah tampilan statis pada template ini.'));
    });
    $$('[data-static-registry]').forEach((button) => {
        button.addEventListener('click', () => toast('Gift registry adalah tampilan statis pada template ini.'));
    });

    const stickerPanel = $('[data-sticker-panel]');
    const stickerToggle = $('[data-sticker-toggle]');
    const stickerInput = $('[data-sticker-input]');
    if (stickerToggle && stickerPanel) {
        stickerToggle.addEventListener('click', () => {
            const open = stickerPanel.hidden;
            stickerPanel.hidden = !open;
            stickerToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        $$('[data-sticker]', stickerPanel).forEach((button) => {
            button.addEventListener('click', () => {
                $$('[data-sticker]', stickerPanel).forEach((item) => item.classList.remove('is-selected'));
                button.classList.add('is-selected');
                if (stickerInput) stickerInput.value = button.dataset.sticker || '';
                stickerPanel.hidden = true;
                stickerToggle.setAttribute('aria-expanded', 'false');
                toast('Stiker dipilih.');
            });
        });
        const form = stickerToggle.closest('form');
        if (form) {
            form.addEventListener('submit', () => {
                const message = form.querySelector('textarea[name="message"]');
                if (message && stickerInput?.value && !message.value.startsWith(stickerInput.value)) {
                    message.value = `${stickerInput.value} ${message.value}`.trim();
                }
            });
        }
    }

    /* ---------------------------------------------------------------------
       Modals
    --------------------------------------------------------------------- */
    const setPageLock = (locked) => {
        if (locked) {
            body.dataset.modalLock = body.style.overflow;
            body.style.overflow = 'hidden';
        } else {
            body.style.overflow = body.dataset.modalLock || '';
            delete body.dataset.modalLock;
        }
    };

    const bindModal = (modal, openSelector, closeSelector) => {
        if (!modal) return;
        const close = () => {
            modal.hidden = true;
            setPageLock(false);
        };
        $$(openSelector).forEach((button) => {
            button.addEventListener('click', () => {
                modal.hidden = false;
                setPageLock(true);
                $(closeSelector, modal)?.focus();
            });
        });
        $$(closeSelector, modal).forEach((button) => button.addEventListener('click', close));
        modal.addEventListener('click', (event) => {
            if (event.target === modal) close();
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !modal.hidden) close();
        });
    };

    bindModal($('#mpPhotoboothModal'), '[data-photobooth-open]', '[data-photobooth-close]');
    bindModal($('#mpQrModal'), '#mpQr', '[data-qr-close]');

    /* ---------------------------------------------------------------------
       Language toggle (static UI translations)
    --------------------------------------------------------------------- */
    const translations = {
        openInvitation: 'Buka Undangan',
        openingIntro: 'Dengan penuh rasa syukur, kami memohon doa dan restu untuk memulai hidup baru bersama.',
        brideGroom: 'Mempelai',
        coupleIntro: 'Maha Suci Allah yang telah menciptakan makhluk-Nya berpasang-pasangan. Ya Allah, berkahilah pernikahan kami:',
        sonOf: 'Putra dari',
        daughterOf: 'Putri dari',
        saveTheDate: 'Simpan Tanggal',
        eventIntro: 'Dengan memohon rahmat dan ridha Allah SWT, kami mengundang Anda untuk menghadiri pernikahan kami:',
        viewLocation: 'Lihat Lokasi',
        untilHappyDay: 'Menuju Hari Bahagia',
        untilIDo: 'sampai kita mengucap janji',
        cdDays: 'Hari',
        cdHours: 'Jam',
        cdMinutes: 'Menit',
        cdSeconds: 'Detik',
        ourMoments: 'Momen Kami',
        galleryDesc: 'Momen bahagia yang kami abadikan',
        zoomIn: 'Perbesar',
        ourJourney: 'Perjalanan Kami',
        loveStory: 'Kisah Cinta',
        storyEmpty: 'Kisah kami masih terus ditulis.',
        virtualPhotobooth: 'Photobooth Virtual',
        photoboothDesc: 'Abadikan momen Anda bersama kami di hari bahagia ini',
        openPhotobooth: 'Buka Photobooth',
        gift: 'Hadiah',
        giftDesc: 'Jika Anda ingin mengirimkan tanda kasih, Anda dapat melakukannya melalui:',
        accountNumber: 'Nomor Rekening',
        accountName: 'Nama rekening',
        copy: 'Salin',
        confirm: 'Konfirmasi',
        giftRegistry: 'Daftar Hadiah',
        giftRegistryIntro: 'Jika Anda ingin memberikan hadiah, pilih dari daftar ini agar tidak sama dengan tamu lain.',
        pickGift: 'Pilih hadiah ini',
        viewStore: 'Lihat di toko',
        alreadyPicked: 'Sudah dipilih tamu lain',
        wishesRsvp: 'Ucapan & RSVP',
        wishesSubtitle: 'Tinggalkan ucapan dan beri tahu kami jika Anda dapat hadir.',
        name: 'Nama',
        selectAttendance: 'Pilih kehadiran',
        attending: 'Hadir',
        notAttending: 'Tidak Hadir',
        maybe: 'Belum Pasti',
        wishes: 'Ucapan',
        wishPlaceholder: 'Tulis ucapan dan doa...',
        voiceMessage: 'Pesan suara',
        voiceHint: 'Tambahkan pesan suara, maksimal 1 menit.',
        record: 'Rekam',
        chooseSticker: 'Pilih stiker',
        sendRsvp: 'Kirim RSVP',
        wishEmpty: 'Belum ada ucapan. Jadilah yang pertama.',
        togetherWith: 'Turut Mengundang',
        groomsFamily: 'Keluarga Mempelai Pria',
        bridesFamily: 'Keluarga Mempelai Wanita',
        closingThanks: 'Terima kasih atas kebaikan, doa, dan restu Anda.',
        closingBody: 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Anda berkenan hadir dan memberikan doa restu.',
        crafted: 'Dibuat dengan ❤️ oleh',
    };

    const languageButton = $('#mpLang');
    if (languageButton) {
        const originals = new Map();
        const originalPlaceholders = new Map();
        $$('[data-i18n]').forEach((element) => originals.set(element, element.textContent));
        $$('[data-i18n-placeholder]').forEach((element) => originalPlaceholders.set(element, element.getAttribute('placeholder') || ''));
        let language = 'en';

        languageButton.addEventListener('click', () => {
            language = language === 'en' ? 'id' : 'en';
            originals.forEach((text, element) => {
                const key = element.dataset.i18n;
                element.textContent = language === 'id' && translations[key] ? translations[key] : text;
            });
            originalPlaceholders.forEach((text, element) => {
                const key = element.dataset.i18nPlaceholder;
                element.setAttribute('placeholder', language === 'id' && translations[key] ? translations[key] : text);
            });
            languageButton.querySelector('span').textContent = language === 'en' ? 'ID' : 'EN';
            document.documentElement.lang = language;
        });
    }
})();
