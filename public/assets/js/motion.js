/*
 * MediStock motion system.
 * Essential tier: quick feedback, always allowed unless the OS requests reduced motion.
 * Secondary tier: decorative motion, only when the Animations toggle is on and the OS
 * allows motion. Page transitions are part of the secondary tier.
 */
(function () {
    'use strict';

    var root = document.documentElement;
    var anime = window.anime;
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
    var storageKey = 'medistock-motion';
    var userOn = root.dataset.motion !== 'off';

    if (!document.body.dataset.authenticated) {
        var stored = null;
        try { stored = window.localStorage.getItem(storageKey); } catch (error) { stored = null; }
        if (stored !== null) { userOn = stored === 'on'; }
    }

    function apply() {
        root.dataset.motion = userOn ? 'on' : 'off';
        document.dispatchEvent(new CustomEvent('motion:change', {
            detail: { on: userOn, reduced: reduce.matches }
        }));
    }

    function enabled() {
        return !!anime && userOn && !reduce.matches;
    }

    function essential(options) {
        if (!anime || reduce.matches) { return null; }
        var config = Object.assign({ duration: 220, easing: 'easeOutQuad' }, options);
        return anime(config);
    }

    function secondary(options) {
        if (!enabled()) { return null; }
        var config = Object.assign({ duration: 620, easing: 'easeOutQuad' }, options);
        return anime(config);
    }

    function icons() {
        if (window.lucide && typeof window.lucide.createIcons === 'function') {
            window.lucide.createIcons();
        }
    }

    window.Motion = {
        apply: apply,
        enabled: enabled,
        essential: essential,
        secondary: secondary,
        icons: icons,
        get on() { return userOn; },
        set: function (value) {
            userOn = !!value;
            try { window.localStorage.setItem(storageKey, userOn ? 'on' : 'off'); } catch (error) { /* storage disabled */ }
            apply();
        }
    };

    function animateEntrances() {
        var main = document.querySelector('main, .content');
        if (main && main.classList.contains('page-entering')) {
            main.classList.remove('page-entering');
        }
        if (!enabled()) { return; }

        if (main) {
            main.classList.add('page-entering');
            anime({
                targets: main,
                opacity: [0, 1],
                translateY: [10, 0],
                duration: 360,
                easing: 'easeOutQuad',
                complete: function () { main.classList.remove('page-entering'); }
            });
        }

        secondary({
            targets: '[data-motion-entrance]',
            opacity: [0, 1],
            translateY: [18, 0],
            delay: anime.stagger(90, { start: 60 }),
            duration: 520
        });

        secondary({
            targets: '[data-motion-stagger] > *',
            opacity: [0, 1],
            translateY: [12, 0],
            scale: [0.98, 1],
            delay: anime.stagger(50, { start: 120 }),
            duration: 460
        });

        var reveals = document.querySelectorAll('[data-motion-reveal]');
        if (reveals.length) {
            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (!entry.isIntersecting) { return; }
                        observer.unobserve(entry.target);
                        anime({
                            targets: entry.target,
                            opacity: [0, 1],
                            translateY: [16, 0],
                            duration: 520,
                            easing: 'easeOutQuad'
                        });
                    });
                }, { threshold: 0.08 });
                reveals.forEach(function (node) { observer.observe(node); });
            } else {
                secondary({ targets: reveals, opacity: [0, 1], translateY: [16, 0] });
            }
        }

        secondary({
            targets: '.decor-rings span',
            scale: [0.94, 1.04],
            opacity: [0.45, 1],
            direction: 'alternate',
            loop: true,
            delay: anime.stagger(180),
            duration: 3200,
            easing: 'easeInOutSine'
        });

        document.querySelectorAll('[data-count-text]').forEach(function (node) {
            var text = node.dataset.countText || '';
            var match = /^([^\d-]*)(-?[\d,]+\.?\d*)(.*)$/.exec(text);
            if (!match) { return; }
            var target = parseFloat(match[2].replace(/,/g, ''));
            if (!isFinite(target)) { return; }
            var decimals = (match[2].split('.')[1] || '').length;
            anime({
                targets: { value: 0 },
                value: target,
                round: decimals === 0 ? 1 : false,
                duration: 700,
                easing: 'easeOutQuad',
                update: function (item) {
                    var number = decimals === 0
                        ? Math.round(item.value).toLocaleString('en-IN')
                        : item.value.toFixed(decimals);
                    node.textContent = match[1] + number + match[3];
                }
            });
        });
    }

    function handleToggle(event) {
        var button = event.target.closest('[data-motion-submit]');
        if (!button) { return; }
        var form = button.closest('form');
        if (!form || document.body.dataset.authenticated) { return; }
        event.preventDefault();
        var input = form.querySelector('input[name="animations"]');
        window.Motion.set(input && input.value === '1');
        input.value = window.Motion.on ? '0' : '1';
    }

    function handlePageTransition(event) {
        if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }
        var link = event.target.closest('a[href]');
        if (!link || link.target === '_blank' || link.hasAttribute('download')) { return; }
        var href = link.getAttribute('href') || '';
        if (href === '' || href.charAt(0) === '#' || /^(mailto:|tel:|javascript:)/i.test(href)) { return; }
        var destination = new URL(link.href, window.location.href);
        if (destination.origin !== window.location.origin) { return; }
        if (destination.pathname === window.location.pathname && destination.search === window.location.search) { return; }
        if (destination.pathname.indexOf('/reports/export') !== -1) { return; }
        if (!enabled()) { return; }
        var main = document.querySelector('main, .content');
        if (!main) { return; }
        event.preventDefault();
        anime({
            targets: main,
            opacity: [1, 0],
            translateY: [0, -8],
            duration: 150,
            easing: 'easeInQuad',
            complete: function () { window.location.href = destination.href; }
        });
    }

    function init() {
        apply();
        icons();
        animateEntrances();
        document.addEventListener('click', handleToggle);
        document.addEventListener('click', handlePageTransition);
        document.addEventListener('motion:change', function () { icons(); });
        document.addEventListener('lucide:refresh', icons);
        window.addEventListener('pageshow', animateEntrances);
        if (reduce.addEventListener) {
            reduce.addEventListener('change', function () {
                apply();
                animateEntrances();
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
}());
