/**
 * Home page pointer effects (front page only, loaded with css/home.css).
 * - Hero product card tilts towards the pointer.
 * - Feature and pricing cards get a spotlight that follows the pointer.
 * Skipped entirely for touch devices and prefers-reduced-motion.
 */
(function () {
    'use strict';

    if (!document.body || !document.body.classList.contains('home') || !window.matchMedia) {
        return;
    }

    if (
        window.matchMedia('(prefers-reduced-motion: reduce)').matches ||
        !window.matchMedia('(hover: hover) and (pointer: fine)').matches
    ) {
        return;
    }

    var hero = document.querySelector('.hero');
    var visual = document.querySelector('.hero-visual');

    if (hero && visual) {
        var frame = 0;
        var clamp = function (n) {
            return Math.max(-1, Math.min(1, n));
        };

        hero.addEventListener('pointermove', function (e) {
            if (frame) {
                return;
            }
            frame = window.requestAnimationFrame(function () {
                frame = 0;
                var r = visual.getBoundingClientRect();
                if (!r.width || !r.height) {
                    return;
                }
                var x = clamp((e.clientX - (r.left + r.width / 2)) / r.width);
                var y = clamp((e.clientY - (r.top + r.height / 2)) / r.height);
                visual.style.setProperty('--mjb-ry', (x * 7).toFixed(2) + 'deg');
                visual.style.setProperty('--mjb-rx', (y * -5).toFixed(2) + 'deg');
            });
        });

        hero.addEventListener('pointerleave', function () {
            visual.style.removeProperty('--mjb-ry');
            visual.style.removeProperty('--mjb-rx');
        });
    }

    var cards = document.querySelectorAll('.feature-card, .pricing-card');
    Array.prototype.forEach.call(cards, function (card) {
        card.addEventListener('pointermove', function (e) {
            var r = card.getBoundingClientRect();
            card.style.setProperty('--mjb-mx', (e.clientX - r.left).toFixed(0) + 'px');
            card.style.setProperty('--mjb-my', (e.clientY - r.top).toFixed(0) + 'px');
        });
    });
})();

/**
 * Product tour: tabs with a screenshot each. A tab changes at once, then the
 * dashboard's spinner shows for 420 ms, then the panel.
 */
(function () {
    'use strict';

    Array.prototype.forEach.call(document.querySelectorAll('[data-mjb-tour]'), function (tour) {
        var tabs = Array.prototype.slice.call(tour.querySelectorAll('[role="tab"]'));
        var panels = tabs.map(function (tab) {
            return document.getElementById(tab.getAttribute('aria-controls'));
        });
        var hold = null;
        var timer = null;

        function open(index) {
            if (tabs[index].getAttribute('aria-selected') === 'true') {
                return;
            }
            // Keep the height, so the page below doesn't jump.
            var shown = hold && !hold.hidden ? hold : panels.filter(function (panel) { return !panel.hidden; })[0];
            var height = shown ? shown.offsetHeight : 0;

            tabs.forEach(function (tab, i) {
                var on = i === index;
                tab.classList.toggle('is-active', on);
                tab.setAttribute('aria-selected', on ? 'true' : 'false');
                tab.tabIndex = on ? 0 : -1;
                panels[i].hidden = true;
            });
            // Fetch the screenshot while the spinner shows.
            Array.prototype.forEach.call(panels[index].querySelectorAll('img'), function (img) {
                img.loading = 'eager';
            });
            if (!hold) {
                hold = document.createElement('div');
                hold.className = 'mjb-fhold';
                hold.setAttribute('role', 'status');
                hold.innerHTML = '<span class="mjb-fhold__spin" aria-hidden="true"></span><span class="screen-reader-text">Loading…</span>';
                tour.insertBefore(hold, panels[0]);
            }
            hold.style.minHeight = height ? height + 'px' : '';
            hold.hidden = false;
            window.clearTimeout(timer);
            timer = window.setTimeout(function () {
                hold.hidden = true;
                panels[index].hidden = false;
            }, 420);
        }

        tabs.forEach(function (tab, index) {
            tab.addEventListener('click', function () {
                open(index);
            });
            tab.addEventListener('keydown', function (event) {
                var to = { ArrowRight: index + 1, ArrowLeft: index - 1, Home: 0, End: tabs.length - 1 }[event.key];
                if (to === undefined) {
                    return;
                }
                event.preventDefault();
                to = (to + tabs.length) % tabs.length;
                tabs[to].focus();
                open(to);
            });
        });
    });
})();

/**
 * Hero film: plays while it is on screen, with a pause button. It waits for a
 * click when the visitor prefers less motion or saves data. The card beside it
 * names the part that is showing.
 */
(function () {
    'use strict';

    var film = document.querySelector('[data-mjb-film]');
    var video = film ? film.querySelector('video') : null;
    var button = film ? film.querySelector('.mjb-film__toggle') : null;
    if (!video || !button) {
        return;
    }
    var parts = Array.prototype.slice.call(film.querySelectorAll('[data-mjb-from]'));
    var calm = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var saves = navigator.connection && navigator.connection.saveData;
    var wanted = !calm && !saves;
    var inView = false;

    function paint() {
        button.classList.toggle('is-playing', !video.paused);
        button.setAttribute('aria-label', video.paused ? 'Play the film' : 'Pause the film');
    }

    function update() {
        if (wanted && inView) {
            var started = video.play();
            if (started && started.catch) {
                // Autoplay refused (battery saver): the button plays it.
                started.catch(paint);
            }
        } else {
            video.pause();
        }
    }

    button.hidden = false;
    video.muted = true;
    video.addEventListener('play', paint);
    video.addEventListener('pause', paint);
    video.addEventListener('timeupdate', function () {
        var now = parts[0];
        parts.forEach(function (part) {
            if (video.currentTime >= parseFloat(part.getAttribute('data-mjb-from')) - 0.1) {
                now = part;
            }
        });
        parts.forEach(function (part) {
            part.classList.toggle('is-on', part === now);
        });
    });
    button.addEventListener('click', function () {
        wanted = video.paused;
        inView = true;
        update();
    });

    if ('IntersectionObserver' in window) {
        new IntersectionObserver(function (entries) {
            inView = entries[0].isIntersecting;
            update();
        }, { threshold: 0.25 }).observe(video);
    } else {
        inView = true;
        update();
    }
    paint();
})();
