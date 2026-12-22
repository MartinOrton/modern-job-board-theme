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

    function gridFor(bar) {
        var grid = bar.nextElementSibling;
        while (grid && !grid.matches('.features-grid, .mjb-feature-grid')) {
            grid = grid.nextElementSibling;
        }
        return grid;
    }

    /*
     * Same as a dashboard tab whose content is already loaded: the button
     * changes at once, a spinner shows for 420 ms, then the cards.
     */
    function applyHeld(bar, filter) {
        var grid = gridFor(bar);
        if (!grid) {
            apply(bar, filter);
            return;
        }
        Array.prototype.forEach.call(bar.querySelectorAll('[data-mjb-filter]'), function (button) {
            var active = button.getAttribute('data-mjb-filter') === filter;
            button.classList.toggle('is-active', active);
            button.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
        var hold = grid.previousElementSibling && grid.previousElementSibling.classList.contains('mjb-fhold') ? grid.previousElementSibling : null;
        if (!hold) {
            hold = document.createElement('div');
            hold.className = 'mjb-fhold';
            hold.setAttribute('role', 'status');
            hold.innerHTML = '<span class="mjb-fhold__spin" aria-hidden="true"></span><span class="screen-reader-text">Loading…</span>';
            grid.parentNode.insertBefore(hold, grid);
        }
        if (bar._mjbHoldTimer) {
            window.clearTimeout(bar._mjbHoldTimer);
        }
        hold.hidden = false;
        grid.hidden = true;
        bar._mjbHoldTimer = window.setTimeout(function () {
            bar._mjbHoldTimer = null;
            hold.hidden = true;
            grid.hidden = false;
            apply(bar, filter);
        }, 420);
    }

    document.addEventListener('click', function (event) {
        var button = event.target && event.target.closest ? event.target.closest('[data-mjb-filter]') : null;
        var bar = button ? button.closest('.mjb-ffilter') : null;
        var short = bar ? gridFor(bar) : null;
        short = short && short.classList.contains('is-short') ? short : null;
        if (bar && (short || button.getAttribute('aria-pressed') !== 'true')) {
            // A category, or All Features, means every card it holds.
            if (short) {
                setMore(short, true);
            }
            applyHeld(bar, button.getAttribute('data-mjb-filter'));
        }
    });

    /* Home page: the essentials, then "Show All Features". */
    function setMore(grid, open) {
        var wrap = grid.nextElementSibling;
        var button = wrap && wrap.classList.contains('mjb-fmore') ? wrap.querySelector('button') : null;
        grid.classList.toggle('is-short', !open);
        if (button) {
            button.setAttribute('aria-expanded', open ? 'true' : 'false');
            button.querySelector('span').textContent = button.getAttribute(open ? 'data-mjb-less' : 'data-mjb-more');
        }
    }

    document.addEventListener('click', function (event) {
        var button = event.target && event.target.closest ? event.target.closest('.mjb-fmore button') : null;
        var grid = button ? button.closest('.mjb-fmore').previousElementSibling : null;
        if (!grid || grid.hidden) {
            return;
        }
        var open = grid.classList.contains('is-short');
        var bar = grid.parentNode.querySelector('.mjb-ffilter');
        setMore(grid, open);
        if (bar) {
            // Fewer: back to the start of the list, with no category chosen.
            apply(bar, 'all');
        }
        if (open && !reduce) {
            Array.prototype.forEach.call(grid.querySelectorAll('.mjb-fcard--extra'), function (card) {
                card.classList.add('is-filtered-in');
            });
        } else if (!open && bar) {
            bar.scrollIntoView({ block: 'center', behavior: 'auto' });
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
