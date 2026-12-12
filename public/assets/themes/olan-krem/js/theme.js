(function () {
    'use strict';

    var audio = document.getElementById('bgMusic');
    var musicButton = document.getElementById('musicToggle');
    var musicIcon = document.getElementById('musicIcon');
    var openButton = document.getElementById('olanOpen');

    function setMusicState(playing) {
        if (musicButton) {
            musicButton.classList.toggle('playing', playing);
            musicButton.setAttribute('aria-pressed', playing ? 'true' : 'false');
        }
        if (musicIcon) {
            musicIcon.className = playing ? 'fas fa-pause' : 'fas fa-music';
        }
    }

    function playMusic() {
        if (!audio) return;
        audio.play().then(function () {
            setMusicState(true);
        }).catch(function () {
            setMusicState(false);
        });
    }

    if (openButton) {
        openButton.addEventListener('click', function () {
            var target = document.getElementById('quote');
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
            playMusic();
        });
    }

    if (musicButton && audio) {
        musicButton.addEventListener('click', function () {
            if (audio.paused) {
                playMusic();
            } else {
                audio.pause();
                setMusicState(false);
            }
        });
        audio.addEventListener('play', function () { setMusicState(true); });
        audio.addEventListener('pause', function () { setMusicState(false); });
        setMusicState(false);
    }

    var target = document.body.getAttribute('data-countdown');
    if (target) {
        var targetTime = new Date(target).getTime();
        var pad = function (value) { return String(value).padStart(2, '0'); };
        var tick = function () {
            var diff = Math.max(0, targetTime - Date.now());
            var seconds = Math.floor(diff / 1000);
            var parts = {
                '.count-day': Math.floor(seconds / 86400),
                '.count-hour': Math.floor((seconds % 86400) / 3600),
                '.count-minute': Math.floor((seconds % 3600) / 60),
                '.count-second': seconds % 60
            };
            Object.keys(parts).forEach(function (selector) {
                document.querySelectorAll(selector).forEach(function (node) {
                    node.textContent = pad(parts[selector]);
                });
            });
        };
        tick();
        setInterval(tick, 1000);
    }

    var lightbox = document.getElementById('galleryLightbox');
    var lightboxImage = lightbox ? lightbox.querySelector('img') : null;
    var lightboxClose = document.getElementById('galleryClose');

    function closeLightbox() {
        if (!lightbox) return;
        lightbox.classList.remove('is-open');
        lightbox.setAttribute('aria-hidden', 'true');
        if (lightboxImage) lightboxImage.removeAttribute('src');
    }

    document.querySelectorAll('[data-lightbox]').forEach(function (link) {
        link.addEventListener('click', function (event) {
            if (!lightbox || !lightboxImage) return;
            event.preventDefault();
            lightboxImage.src = link.getAttribute('data-lightbox');
            lightbox.classList.add('is-open');
            lightbox.setAttribute('aria-hidden', 'false');
        });
    });

    if (lightboxClose) lightboxClose.addEventListener('click', closeLightbox);
    if (lightbox) {
        lightbox.addEventListener('click', function (event) {
            if (event.target === lightbox) closeLightbox();
        });
    }
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeLightbox();
    });

    document.querySelectorAll('[data-copy]').forEach(function (node) {
        node.addEventListener('click', function () {
            var value = node.getAttribute('data-copy');
            if (!value) return;
            var done = function () {
                var icon = node.querySelector('i');
                if (icon) icon.className = 'fas fa-check';
                setTimeout(function () {
                    if (icon) icon.className = 'far fa-copy';
                }, 1600);
            };
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(value).then(done).catch(done);
            } else {
                var input = document.createElement('textarea');
                input.value = value;
                input.style.position = 'fixed';
                input.style.opacity = '0';
                document.body.appendChild(input);
                input.select();
                try { document.execCommand('copy'); } catch (error) {}
                document.body.removeChild(input);
                done();
            }
        });
    });

    document.querySelectorAll('[data-aos]').forEach(function (node) {
        node.setAttribute('data-aos-duration', '700');
        node.setAttribute('data-aos-delay', '0');
    });

    if (window.AOS) {
        AOS.init({
            once: true,
            duration: 700,
            easing: 'ease-out',
            offset: 40
        });
        window.addEventListener('load', function () { AOS.refreshHard(); });
    } else {
        document.querySelectorAll('[data-aos]').forEach(function (node) {
            node.style.opacity = '1';
            node.style.transform = 'none';
        });
    }

    window.setTimeout(function () {
        document.querySelectorAll('[data-aos]').forEach(function (node) {
            var rect = node.getBoundingClientRect();
            if (rect.top < window.innerHeight && rect.bottom > 0 && getComputedStyle(node).opacity === '0') {
                node.style.opacity = '1';
                node.style.transform = 'none';
            }
        });
    }, 1600);
})();
