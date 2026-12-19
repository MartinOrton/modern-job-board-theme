/**
 * Feature cards: the category filter above the full grid (home page and the
 * Features page). Cards carry data-mjb-cats; the buttons data-mjb-filter.
 */
(function () {
    'use strict';

    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function cardsFor(bar) {
        var grid = bar.nextElementSibling;
        while (grid && !grid.matches('.features-grid, .mjb-feature-grid')) {
            grid = grid.nextElementSibling;
        }
        return grid ? Array.prototype.slice.call(grid.querySelectorAll('[data-mjb-cats]')) : [];
    }

    function apply(bar, filter) {
        var shown = 0;
        cardsFor(bar).forEach(function (card) {
            var match = filter === 'all' || (' ' + card.getAttribute('data-mjb-cats') + ' ').indexOf(' ' + filter + ' ') !== -1;
            if (match) {
                shown++;
                if (card.hidden) {
                    card.hidden = false;
                    if (!reduce) {
                        card.classList.remove('is-filtered-in');
                        // Restart the entrance animation.
                        void card.offsetWidth;
                        card.classList.add('is-filtered-in');
                    }
                }
                // Cards revealed on scroll may not have been reached yet.
                card.classList.add('visible');
            } else {
                card.hidden = true;
            }
        });

        Array.prototype.forEach.call(bar.querySelectorAll('[data-mjb-filter]'), function (button) {
            var active = button.getAttribute('data-mjb-filter') === filter;
            button.classList.toggle('is-active', active);
            button.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        var status = bar.parentNode.querySelector('[data-mjb-filter-status]');
        if (status) {
            status.textContent = shown === 1 ? '1 feature shown' : shown + ' features shown';
        }
    }

    document.addEventListener('click', function (event) {
        var button = event.target && event.target.closest ? event.target.closest('[data-mjb-filter]') : null;
        var bar = button ? button.closest('.mjb-ffilter') : null;
        if (bar) {
            apply(bar, button.getAttribute('data-mjb-filter'));
        }
    });

    // Arrow keys move along the buttons, as in a toolbar.
    document.addEventListener('keydown', function (event) {
        if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') {
            return;
        }
        var button = event.target && event.target.closest ? event.target.closest('[data-mjb-filter]') : null;
        var bar = button ? button.closest('.mjb-ffilter') : null;
        if (!bar) {
            return;
        }
        var buttons = Array.prototype.slice.call(bar.querySelectorAll('[data-mjb-filter]'));
        var next = buttons[(buttons.indexOf(button) + (event.key === 'ArrowRight' ? 1 : -1) + buttons.length) % buttons.length];
        event.preventDefault();
        next.focus();
    });
}());
