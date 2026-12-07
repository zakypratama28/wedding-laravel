(function () {
    'use strict';

    var audio = document.getElementById('song');
    var muteIcon = document.getElementById('mute-sound');
    var unmuteIcon = document.getElementById('unmute-sound');

    function setAudioState(playing) {
        if (!muteIcon || !unmuteIcon) return;
        muteIcon.style.display = playing ? 'block' : 'none';
        unmuteIcon.style.display = playing ? 'none' : 'block';
    }

    window.openInvitation = function (event) {
        if (event) event.preventDefault();

        document.body.classList.remove('locked');

        if (audio && location.hash !== '#open') {
            audio.play().then(function () {
                setAudioState(true);
            }).catch(function () {
                setAudioState(false);
            });
        }

        var target = document.getElementById('open');
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    };

    if (location.hash === '#open') {
        document.body.classList.remove('locked');
    }

    if (audio) {
        audio.addEventListener('play', function () { setAudioState(true); });
        audio.addEventListener('pause', function () { setAudioState(false); });
        setAudioState(false);

        var audioBox = document.getElementById('audio-container');
        if (audioBox) {
            audioBox.addEventListener('click', function () {
                if (audio.paused) {
                    audio.play().catch(function () {});
                } else {
                    audio.pause();
                }
            });
        }
    }

    var countdown = document.querySelector('.elementor-countdown-wrapper');
    if (countdown) {
        var targetTime = parseInt(countdown.dataset.date, 10) * 1000;
        var days = countdown.querySelector('.elementor-countdown-days');
        var hours = countdown.querySelector('.elementor-countdown-hours');
        var minutes = countdown.querySelector('.elementor-countdown-minutes');
        var seconds = countdown.querySelector('.elementor-countdown-seconds');

        var pad = function (value) { return String(value).padStart(2, '0'); };

        var tick = function () {
            var diff = Math.max(0, targetTime - Date.now());
            var total = Math.floor(diff / 1000);

            if (days) days.textContent = pad(Math.floor(total / 86400));
            if (hours) hours.textContent = pad(Math.floor((total % 86400) / 3600));
            if (minutes) minutes.textContent = pad(Math.floor((total % 3600) / 60));
            if (seconds) seconds.textContent = pad(total % 60);

            if (diff === 0) clearInterval(timer);
        };

        tick();
        var timer = setInterval(tick, 1000);
    }

    window.copyText = function (element) {
        var content = element.parentElement ? element.parentElement.querySelector('.copy-content') : null;
        var value = content ? content.textContent.trim() : '';
        if (!value) return;

        var label = element.querySelector('.elementor-button-text');
        var original = label ? label.textContent : '';
        var done = function () {
            if (!label) return;
            label.textContent = 'Berhasil disalin';
            setTimeout(function () { label.textContent = original; }, 2000);
        };

        var fallback = function () {
            var area = document.createElement('textarea');
            area.value = value;
            area.style.position = 'fixed';
            area.style.left = '-999999px';
            document.body.appendChild(area);
            area.focus();
            area.select();
            try {
                document.execCommand('copy');
                done();
            } catch (error) {
                /* clipboard blocked */
            }
            document.body.removeChild(area);
        };

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(value).then(done).catch(fallback);
        } else {
            fallback();
        }
    };

    var lightbox = document.getElementById('gallery-lightbox');
    var lightboxImage = lightbox ? lightbox.querySelector('img') : null;

    document.querySelectorAll('.gallery-tile').forEach(function (tile) {
        tile.addEventListener('click', function () {
            var full = tile.getAttribute('data-full');
            if (!full) return;

            if (lightbox && typeof lightbox.showModal === 'function') {
                lightboxImage.src = full;
                lightbox.showModal();
            } else {
                window.open(full, '_blank', 'noopener');
            }
        });
    });

    if (lightbox) {
        lightbox.addEventListener('click', function (event) {
            if (event.target === lightbox) lightbox.close();
        });
    }

    if (window.AOS) {
        AOS.init({ once: true, duration: 700, easing: 'ease' });
    }
})();
