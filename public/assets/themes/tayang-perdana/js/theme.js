(function () {
    'use strict';

    var audio = document.getElementById('song');
    var musicButton = document.querySelector('.inveet-music-btn');
    var rightPanel = document.querySelector('.right-panel');
    var cover = document.querySelector('.theme-section-cover');

    function setMusicState(playing) {
        if (!musicButton) return;
        musicButton.classList.toggle('is-playing', playing);
        musicButton.setAttribute('aria-pressed', playing ? 'true' : 'false');
    }

    function playMusic() {
        if (!audio) return;
        audio.play().then(function () {
            setMusicState(true);
        }).catch(function () {
            setMusicState(false);
        });
    }

    window.openInvitation = function (event) {
        if (event) event.preventDefault();

        document.body.classList.remove('locked');
        if (rightPanel) rightPanel.classList.remove('cover-active');
        if (cover) cover.style.display = 'none';

        playMusic();
        window.scrollTo({ top: 0, behavior: 'auto' });
    };

    if (musicButton && audio) {
        musicButton.addEventListener('click', function () {
            if (audio.paused) {
                audio.play().then(function () { setMusicState(true); }).catch(function () {});
            } else {
                audio.pause();
                setMusicState(false);
            }
        });
        audio.addEventListener('play', function () { setMusicState(true); });
        audio.addEventListener('pause', function () { setMusicState(false); });
    }

    // Countdown
    var leader = document.querySelector('.tp-leader');
    if (leader) {
        var target = parseInt(leader.getAttribute('data-target') || '0', 10) * 1000;
        var number = leader.querySelector('.tp-leader-number');
        var values = leader.querySelectorAll('.tp-leader-rest strong');
        var timer = null;

        var tick = function () {
            var diff = Math.max(0, target - Date.now());
            var total = Math.floor(diff / 1000);
            var days = Math.floor(total / 86400);
            var hours = Math.floor((total % 86400) / 3600);
            var minutes = Math.floor((total % 3600) / 60);
            var seconds = total % 60;
            var pad = function (n) { return String(n).padStart(2, '0'); };

            if (number) number.textContent = days;
            if (values[0]) values[0].textContent = pad(hours);
            if (values[1]) values[1].textContent = pad(minutes);
            if (values[2]) values[2].textContent = pad(seconds);
            if (diff === 0 && timer) clearInterval(timer);
        };

        tick();
        timer = setInterval(tick, 1000);
    }

    // Gallery
    var slides = Array.prototype.slice.call(document.querySelectorAll('[data-gallery-slide]'));
    var dots = Array.prototype.slice.call(document.querySelectorAll('[data-gallery-dot]'));
    var current = 0;
    var galleryTimer = null;

    function showSlide(index) {
        if (!slides.length) return;
        current = (index + slides.length) % slides.length;
        slides.forEach(function (slide, i) {
            slide.style.opacity = i === current ? '0.6' : '0';
        });
        dots.forEach(function (dot, i) {
            dot.classList.toggle('w-8', i === current);
            dot.classList.toggle('w-2', i !== current);
            dot.classList.toggle('bg-white', i === current);
            dot.classList.toggle('bg-white/40', i !== current);
        });
    }

    if (slides.length) {
        showSlide(0);
        dots.forEach(function (dot, i) {
            dot.addEventListener('click', function () {
                showSlide(i);
                if (galleryTimer) { clearInterval(galleryTimer); galleryTimer = null; }
            });
        });
        galleryTimer = setInterval(function () { showSlide(current + 1); }, 5500);
        slides.forEach(function (slide) {
            slide.addEventListener('click', function () { showSlide(slides.indexOf(slide)); });
        });
    }

    window.openGalleryLightbox = function (src) {
        var dialog = document.getElementById('gallery-lightbox');
        if (!dialog) { window.open(src, '_blank', 'noopener'); return; }
        var image = dialog.querySelector('img');
        if (image) image.src = src;
        if (typeof dialog.showModal === 'function') dialog.showModal();
        else window.open(src, '_blank', 'noopener');
    };

    // Copy bank account
    function copyText(value, button) {
        var done = function () {
            if (!button) return;
            var original = button.textContent;
            button.textContent = 'Copied';
            setTimeout(function () { button.textContent = original; }, 1800);
        };
        var fallback = function () {
            var area = document.createElement('textarea');
            area.value = value;
            area.style.position = 'fixed';
            area.style.left = '-999999px';
            document.body.appendChild(area);
            area.select();
            try { document.execCommand('copy'); done(); } catch (e) {}
            document.body.removeChild(area);
        };
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(value).then(done).catch(fallback);
        } else {
            fallback();
        }
    }

    document.querySelectorAll('[data-copy]').forEach(function (button) {
        button.addEventListener('click', function () {
            copyText(button.getAttribute('data-copy') || '', button);
        });
    });

    // Reveal content copied from the theme preview snapshot
    document.querySelectorAll('[data-cascade-text]').forEach(function (el) {
        el.setAttribute('data-cascade-shown', '');
    });
    document.querySelectorAll('.section-element-wrapper').forEach(function (el) {
        el.style.opacity = '1';
        el.style.transform = 'none';
    });

    if (audio) {
        window.setTimeout(function () {
            if (!document.body.classList.contains('locked')) playMusic();
        }, 500);
    }
})();
