<style>
    @media (prefers-reduced-motion: no-preference) {
        .motion-reveal {
            opacity: 0;
            transform: translate3d(0, 26px, 0);
            transition: opacity .8s ease, transform .8s cubic-bezier(.2, .7, .2, 1);
            transition-delay: var(--motion-delay, 0ms);
            will-change: opacity, transform;
        }
        .motion-reveal.motion-visible {
            opacity: 1;
            transform: none;
            will-change: auto;
        }
        .motion-enter {
            animation: motionEnter .9s cubic-bezier(.2, .7, .2, 1) both;
        }
        @keyframes motionEnter {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: none; }
        }
        .motion-lift {
            transition: transform .3s ease, box-shadow .3s ease;
        }
        .motion-lift:hover {
            transform: translateY(-4px);
        }
        .motion-image {
            overflow: hidden;
        }
        .motion-image img {
            transition: transform .65s cubic-bezier(.2, .7, .2, 1);
        }
        .motion-image:hover img {
            transform: scale(1.04);
        }
        .motion-tick {
            animation: motionTick 1s ease-in-out infinite;
        }
        @keyframes motionTick {
            50% { transform: translateY(-2px); }
        }
    }
    @media (prefers-reduced-motion: reduce) {
        .motion-reveal,
        .motion-enter,
        .motion-lift,
        .motion-image img,
        .motion-tick {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
            animation: none !important;
        }
    }
</style>
<script>
(function () {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    var hasCustomReveal = document.querySelector('[data-reveal], .reveal');

    if (!hasCustomReveal) {
        var selectors = [
            '.hero-content', '.hero-box', '.hero-text', '.hero-title',
            '.section-head', '.section-title',
            '.card', '.event-card', '.gift-card', '.timeline-item',
            '.gallery-item', '.rsvp-card', '.quote', '.countdown',
            '.couple-card', '.couple-grid > article', '.event-item',
            '.story-item', '.wish', '.quick-action-btn'
        ];

        var candidates = [];

        selectors.forEach(function (selector) {
            document.querySelectorAll(selector).forEach(function (element) {
                if (element.closest('.cover')) return;
                if (element.hasAttribute('data-reveal')) return;
                if (element.classList.contains('motion-reveal')) return;
                if (candidates.some(function (parent) { return parent.contains(element); })) return;
                candidates.push(element);
            });
        });

        if (!candidates.length) {
            document.querySelectorAll('main > section, .section').forEach(function (section) {
                if (!section.closest('.cover')) candidates.push(section);
            });
        }

        candidates.forEach(function (element, index) {
            element.classList.add('motion-reveal');
            element.style.setProperty('--motion-delay', Math.min((index % 4) * 70, 210) + 'ms');
        });

        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function (entries, obs) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('motion-visible');
                    obs.unobserve(entry.target);
                });
            }, { threshold: 0.08, rootMargin: '0px 0px -6% 0px' });

            candidates.forEach(function (element) { observer.observe(element); });
        } else {
            candidates.forEach(function (element) { element.classList.add('motion-visible'); });
        }
    }

    document.querySelectorAll('.event-card, .gift-card, .timeline-item, .quick-action-btn, .template-card').forEach(function (element) {
        element.classList.add('motion-lift');
    });

    document.querySelectorAll('.gallery-item, .story-photo, .couple-photo, .hero-image, .template-thumbnail').forEach(function (element) {
        element.classList.add('motion-image');
    });

    document.querySelectorAll('#seconds, .countdown-seconds, .countdown-value:last-child').forEach(function (element) {
        element.classList.add('motion-tick');
    });

    document.querySelectorAll('.hero-content, .hero-box, .hero-text').forEach(function (element) {
        if (!element.closest('.cover')) element.classList.add('motion-enter');
    });
})();
</script>
