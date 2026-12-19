(function () {
  'use strict';

  // ---------- Cover ----------
  var cover = document.querySelector('.modalx');
  var body = document.body;
  var audio = document.getElementById('song');
  var muteIcon = document.getElementById('mute-sound');
  var unmuteIcon = document.getElementById('unmute-sound');
  var audioBox = document.getElementById('audio-container');
  function setAudioState(playing) {
    if (muteIcon) muteIcon.style.display = playing ? 'block' : 'none';
    if (unmuteIcon) unmuteIcon.style.display = playing ? 'none' : 'block';
  }
  function playAudio() {
    if (!audio) return;
    var p = audio.play();
    if (p && p.catch) p.catch(function () {});
    setAudioState(true);
  }
  if (cover) {
    body.style.overflow = 'hidden';
    cover.style.backgroundImage = 'url(' + (cover.getAttribute('data-sampul') || '') + ')';
    var openBtn = document.getElementById('wdp-button-wrapper');
    if (openBtn) {
      openBtn.addEventListener('click', function () {
        cover.classList.add('removeModals');
        body.style.overflow = 'auto';
        playAudio();
      });
    }
  }
  if (audioBox && audio) {
    audioBox.style.cursor = 'pointer';
    audioBox.addEventListener('click', function () {
      if (audio.paused) { playAudio(); }
      else { audio.pause(); setAudioState(false); }
    });
    setAudioState(!audio.paused);
  }

  // ---------- Countdown ----------
  var cd = document.querySelector('.elementor-countdown-wrapper');
  if (cd) {
    var target = parseInt(cd.getAttribute('data-date') || '0', 10) * 1000;
    var pad = function (n) { return String(Math.max(0, n)).padStart(2, '0'); };
    function tick() {
      var diff = Math.max(0, target - Date.now());
      var d = Math.floor(diff / 86400000), h = Math.floor(diff % 86400000 / 3600000), m = Math.floor(diff % 3600000 / 60000), s = Math.floor(diff % 60000 / 1000);
      var set = function (cls, v) { var el = cd.querySelector(cls); if (el) el.textContent = pad(v); };
      set('.elementor-countdown-days', d); set('.elementor-countdown-hours', h); set('.elementor-countdown-minutes', m); set('.elementor-countdown-seconds', s);
    }
    tick(); setInterval(tick, 1000);
  }

  // ---------- Counters (akad/resepsi day) ----------
  function animateCounter(el) {
    if (el.dataset.done) return;
    el.dataset.done = '1';
    var to = parseInt(el.getAttribute('data-to-value') || '0', 10) || 0;
    var dur = parseInt(el.getAttribute('data-duration') || '1200', 10) || 1200;
    var start = performance.now();
    function step(now) {
      var p = Math.min(1, (now - start) / dur);
      el.textContent = String(Math.round(to * p));
      if (p < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }

  // ---------- Reveal animations ----------
  function resolveFx(el) {
    var cls = el.className || '';
    var m = cls.match(/\b(fadeInUp|fadeInDown|fadeInLeft|fadeInRight|fadeIn|zoomIn)\b/);
    if (m) return m[1];
    var settings = el.getAttribute('data-settings') || '';
    try {
      var j = JSON.parse(settings.replace(/&quot;/g, '"'));
      if (j._animation) return j._animation;
      if (j.animation) return j.animation;
      if (window.innerWidth < 768 && j._animation_mobile) return j._animation_mobile;
    } catch (e) {}
    return '';
  }
  var revealEls = Array.prototype.slice.call(document.querySelectorAll('.elementor-invisible, .animated-slow'));
  var pending = [];
  var seen = [];
  revealEls.forEach(function (el) {
    if (seen.indexOf(el) !== -1) return;
    seen.push(el);
    var isInv = el.classList.contains('elementor-invisible');
    if (!isInv && !/\banimated\b/.test(el.className)) return;
    var settings = el.getAttribute('data-settings') || '';
    var delay = 0;
    try { var j = JSON.parse(settings.replace(/&quot;/g, '"')); delay = parseInt(j._animation_delay || j.animation_delay || 0, 10) || 0; } catch (e) {}
    el.dataset.luxFx = resolveFx(el) || 'fadeInUp';
    el.dataset.luxDelay = delay;
    el.style.visibility = 'hidden';
    if (isInv) el.classList.add('elementor-invisible');
    pending.push(el);
  });
  function reveal(el) {
    if (el.dataset.luxDone) return;
    el.dataset.luxDone = '1';
    el.classList.remove('elementor-invisible');
    el.style.visibility = 'visible';
    var fx = el.dataset.luxFx;
    if (fx && el.style) {
      el.style.animationName = fx;
      el.style.animationDuration = (el.classList.contains('animated-slow') ? '2s' : '1.25s');
      el.style.animationDelay = (el.dataset.luxDelay || 0) + 'ms';
      var fill = el;
      fill.style.animationFillMode = 'both';
    }
    if (el.classList.contains('elementor-counter-number')) animateCounter(el);
  }
  // counters are inside animated wrappers or not; observe counters themselves too
  Array.prototype.slice.call(document.querySelectorAll('.elementor-counter-number')).forEach(function (el) { if (!el.dataset.toValue) return; });
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) { reveal(e.target); io.unobserve(e.target); } });
    }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });
    pending.forEach(function (el) { io.observe(el); });
  } else { pending.forEach(reveal); }
  // reveal anything already in viewport shortly after load
  setTimeout(function () {
    pending.forEach(function (el) {
      var r = el.getBoundingClientRect();
      if (r.top < window.innerHeight && r.bottom > 0) reveal(el);
    });
  }, 400);

  // counters observer
  var counters = Array.prototype.slice.call(document.querySelectorAll('.elementor-counter-number'));
  if (counters.length && 'IntersectionObserver' in window) {
    var cio = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) { animateCounter(e.target); cio.unobserve(e.target); } });
    }, { threshold: 0.4 });
    counters.forEach(function (c) { cio.observe(c); });
  } else counters.forEach(animateCounter);

  // ---------- Background slideshows (fade) ----------
  Array.prototype.slice.call(document.querySelectorAll('[data-settings*="background_slideshow_gallery"]')).forEach(function (section) {
    try {
      var s = JSON.parse((section.getAttribute('data-settings') || '').replace(/&quot;/g, '"'));
      var urls = (s.background_slideshow_gallery || []).map(function (g) { return g.url; }).filter(Boolean);
      if (!urls.length) return;
      var idx = 0;
      section.style.backgroundImage = 'url("' + urls[0] + '")';
      section.style.backgroundSize = 'cover';
      section.style.backgroundPosition = 'center center';
      section.style.transition = 'background-image 1.5s ease-in-out';
      if (urls.length > 1) {
        setInterval(function () {
          idx = (idx + 1) % urls.length;
          section.style.backgroundImage = 'url("' + urls[idx] + '")';
        }, 5000);
      }
    } catch (e) {}
  });

  // ---------- Swiper carousels ----------
  function initSwipers() {
    try {
    if (!window.Swiper) return;
    // gallery hero carousel: fade 1 slide
    var gallerySwiperEl = document.querySelector('.elementor-element-1df56db .elementor-image-carousel-wrapper');
    if (gallerySwiperEl && !gallerySwiperEl.swiper) {
      new Swiper(gallerySwiperEl, { slidesPerView: 1, effect: 'fade', fadeEffect: { crossFade: true }, rewind: true, autoplay: { delay: 5000, disableOnInteraction: false }, speed: 500 });
    }
    // protokol carousel: 4 slides with navigation & pagination
    var proto = document.querySelector('.elementor-element-63d8d98');
    if (proto) {
      var protoWrapper = proto.querySelector('.elementor-image-carousel-wrapper');
      var prev = proto.querySelector('.elementor-swiper-button-prev');
      var next = proto.querySelector('.elementor-swiper-button-next');
      var pag = proto.querySelector('.swiper-pagination');
      if (protoWrapper && !protoWrapper.swiper) {
        new Swiper(protoWrapper, {
          slidesPerView: 4, slidesPerScroll: 1, loop: false, spaceBetween: 20,
          autoplay: { delay: 5000, disableOnInteraction: false },
          speed: 500,
          navigation: (prev && next) ? { prevEl: prev, nextEl: next } : false,
          pagination: pag ? { el: pag, clickable: true } : false,
          breakpoints: { 0: { slidesPerView: 2, spaceBetween: 10 }, 768: { slidesPerView: 4, spaceBetween: 20 } }
        });
      }
    }
    } catch (e) {}
  }
  initSwipers();

  // ---------- Copy bank ----------
  window.copyText = function (el) {
    var row = el.parentElement;
    var contentEl = row ? row.querySelector('.copy-content') : null;
    var text = contentEl ? contentEl.textContent.trim() : '';
    var old = el.innerHTML;
    function done() {
      var msg = '<div class="elementor-button-content-wrapper"><span class="elementor-button-text">berhasil disalin</span></div>';
      el.innerHTML = msg;
      setTimeout(function () { el.innerHTML = old; }, 1500);
    }
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(done).catch(function () { fallbackCopy(text); done(); });
    } else { fallbackCopy(text); done(); }
  };
  function fallbackCopy(text) {
    var ta = document.createElement('textarea');
    ta.value = text; ta.style.position = 'fixed'; ta.style.opacity = '0';
    document.body.appendChild(ta); ta.select();
    try { document.execCommand('copy'); } catch (e) {}
    document.body.removeChild(ta);
  }

  // ---------- Gift tabs ----------
  document.querySelectorAll('.clicktoshow2').forEach(function (el) {
    el.addEventListener('click', function () {
      var sec = el.closest('section');
      var target = document.querySelector('.showclick2');
      if (target) target.style.display = (target.style.display === 'none' || !target.style.display) ? 'block' : 'none';
      document.querySelectorAll('.showclick3').forEach(function (s) { s.style.display = 'none'; });
    });
  });
  document.querySelectorAll('.clicktoshow3').forEach(function (el) {
    el.addEventListener('click', function () {
      var target = document.querySelector('.showclick3');
      if (target) target.style.display = (target.style.display === 'none' || !target.style.display) ? 'block' : 'none';
      document.querySelectorAll('.showclick2').forEach(function (s) { s.style.display = 'none'; });
    });
  });

  // ---------- Guestbook list height ----------
})();