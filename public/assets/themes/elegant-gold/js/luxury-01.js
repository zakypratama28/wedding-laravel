(function () {
    'use strict';

    // ---------- Cover ----------
    var cover = document.querySelector('.modalx');
    var openBtn = document.getElementById('wdk-button-wrapper');
    var body = document.body;
    if (cover) {
        body.style.overflow = 'hidden';
        function openInvitation() {
            cover.classList.add('removeModals');
            body.style.overflow = 'auto';
            var song = document.getElementById('song');
            if (song) {
                var p = song.play();
                if (p && p.catch) { p.catch(function () {}); }
                setAudioState(true);
            }
        }
        if (openBtn) {
            openBtn.addEventListener('click', openInvitation);
            openBtn.addEventListener('keydown', function (e) { if (e.key === 'Enter') openInvitation(); });
        }
    }

    // ---------- Audio toggle ----------
    var audioBox = document.getElementById('audio-container');
    var song = document.getElementById('song');
    var muteIcon = document.getElementById('mute-sound');
    var unmuteIcon = document.getElementById('unmute-sound');
    function setAudioState(playing) {
        if (muteIcon) muteIcon.style.display = playing ? 'block' : 'none';
        if (unmuteIcon) unmuteIcon.style.display = playing ? 'none' : 'block';
    }
    if (audioBox && song) {
        audioBox.addEventListener('click', function () {
            if (song.paused) { song.play().catch(function () {}); setAudioState(true); }
            else { song.pause(); setAudioState(false); }
        });
        setAudioState(!song.paused);
        audioBox.style.cursor = 'pointer';
    }

    // ---------- Countdown ----------
    var countdownEl = document.getElementById('wdk-elements-countdown-42dc0cb');
    if (countdownEl) {
        var dateStr = countdownEl.getAttribute('data-date');
        var target = new Date(dateStr).getTime();
        if (isNaN(target)) target = 0;
        var pad = function (n) { return String(n).padStart(2, '0'); };
        function tick() {
            var diff = Math.max(0, target - Date.now());
            var days = Math.floor(diff / 86400000);
            var hours = Math.floor((diff % 86400000) / 3600000);
            var mins = Math.floor((diff % 3600000) / 60000);
            var secs = Math.floor((diff % 60000) / 1000);
            var d = countdownEl.querySelector('[data-days]');
            var h = countdownEl.querySelector('[data-hours]');
            var m = countdownEl.querySelector('[data-minutes]');
            var s = countdownEl.querySelector('[data-seconds]');
            if (d) d.textContent = pad(days);
            if (h) h.textContent = pad(hours);
            if (m) m.textContent = pad(mins);
            if (s) s.textContent = pad(secs);
        }
        tick();
        setInterval(tick, 1000);
    }

    // ---------- Copy bank ----------
    window.copyText = function (el) {
        var contentEl = el.parentElement.querySelector('.copy-content');
        var content = contentEl ? contentEl.textContent.trim() : '';
        var done = function () {
            var old = el.innerHTML;
            el.innerHTML = '<div class="elementor-button-content-wrapper"><span class="elementor-button-text">' + (el.getAttribute('data-message') || 'berhasil disalin') + '</span></div>';
            setTimeout(function () { el.innerHTML = old; }, 1800);
        };
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(content).then(done).catch(function () { fallbackCopy(content); done(); });
        } else {
            fallbackCopy(content);
            done();
        }
    };
    function fallbackCopy(text) {
        var ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try { document.execCommand('copy'); } catch (e) {}
        document.body.removeChild(ta);
    }

    // ---------- Amplop toggle (Kirim Gift) ----------
    var btnAmplop = document.getElementById('btnAmplop');
    var amplop = document.getElementById('amplop');
    if (btnAmplop && amplop) {
        btnAmplop.addEventListener('click', function (e) {
            e.preventDefault();
            var isHidden = window.getComputedStyle(amplop).display === 'none';
            amplop.style.display = isHidden ? 'block' : 'none';
            if (isHidden) {
                amplop.classList.remove('elementor-invisible');
                amplop.style.visibility = 'visible';
                amplop.style.animationName = 'zoomIn';
                amplop.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    }

    // ---------- Scroll reveal ----------
    // keyframes name per data-settings and class combos
    function resolveFx(el) {
        var cls = el.className || '';
        var m = cls.match(/\b(fadeInUp|fadeInDown|fadeInLeft|fadeIn|zoomIn)\b/);
        if (m) return m[1];
        var settings = el.getAttribute('data-settings') || '';
        try {
            var json = JSON.parse(settings.replace(/&quot;/g, '"'));
            var fx = json._animation || '';
            if (!fx && json.animation) fx = json.animation;
            if (fx) return fx;
            if (json._animation_mobile) return json._animation_mobile;
        } catch (e) {}
        return '';
    }
    var revealEls = Array.prototype.slice.call(document.querySelectorAll('.elementor-invisible, .animated-slow'));
    // Only those marked invisible need reveal; animated-slow without invisible should run on view too for parallax-like visibility
    var pending = revealEls.filter(function (el) { return el.classList.contains('elementor-invisible') || /animated/.test(el.className); });
    pending.forEach(function (el) {
        el.classList.add('elementor-invisible');
        var fx = resolveFx(el);
        var settings = el.getAttribute('data-settings') || '';
        var delay = 0;
        try { var j = JSON.parse(settings.replace(/&quot;/g, '"')); if (j._animation_delay) delay = parseInt(j._animation_delay, 10) || 0; } catch (e) {}
        el.dataset.luxFx = fx || 'fadeInUp';
        el.dataset.luxDelay = delay;
    });
    function reveal(el) {
        if (el.dataset.luxDone) return;
        el.dataset.luxDone = '1';
        el.classList.remove('elementor-invisible');
        el.classList.add('js-animate-ready');
        el.style.animationName = el.dataset.luxFx || 'fadeInUp';
        el.style.animationDelay = (el.dataset.luxDelay || 0) + 'ms';
        el.style.visibility = 'visible';
    }
    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) { reveal(entry.target); io.unobserve(entry.target); }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        pending.forEach(function (el) { io.observe(el); });
    } else {
        pending.forEach(reveal);
    }
    // Hero/cover widgets start hidden until Buka Undangan: make initial viewport elements reveal immediately after opening
    setTimeout(function () {
        pending.forEach(function (el) {
            var r = el.getBoundingClientRect();
            if (r.top < window.innerHeight && r.bottom > 0) reveal(el);
        });
    }, 300);

    // ---------- Background slideshows ----------
    var slideshowSections = Array.prototype.slice.call(document.querySelectorAll('section[data-settings*="background_slideshow_gallery"]'));
    slideshowSections.forEach(function (section) {
        try {
            var settings = JSON.parse((section.getAttribute('data-settings') || '').replace(/&quot;/g, '"'));
            var gallery = settings.background_slideshow_gallery || [];
            var urls = gallery.map(function (g) { return g.url; }).filter(Boolean);
            if (urls.length < 2) {
                if (urls.length === 1) section.style.backgroundImage = 'url("' + urls[0] + '")';
                return;
            }
            var idx = 0;
            section.style.backgroundImage = 'url("' + urls[0] + '")';
            section.style.backgroundSize = 'cover';
            section.style.backgroundPosition = 'center center';
            setInterval(function () {
                idx = (idx + 1) % urls.length;
                section.style.transition = 'background-image .8s ease';
                section.style.backgroundImage = 'url("' + urls[idx] + '")';
            }, 5000);
        } catch (e) {}
    });
    // Static classic background sections (40242531, 1609b0f, 569dc287 are handled by CSS post-8033) already local.

    // ---------- Swiper carousel ----------
    if (window.Swiper) {
        var carouselEl = document.querySelector('.elementor-element-6b699526 .elementor-image-carousel');
        if (carouselEl) {
            new Swiper(carouselEl, {
                slidesPerView: 3,
                spaceBetween: 20,
                loop: true,
                autoplay: { delay: 500, disableOnInteraction: false },
                speed: 5000,
                grabCursor: true,
                breakpoints: {
                    0: { slidesPerView: 3, spaceBetween: 7 },
                    768: { slidesPerView: 3, spaceBetween: 20 }
                }
            });
        }
    }
})();