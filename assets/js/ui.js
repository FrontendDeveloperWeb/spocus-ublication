/* ==========================================================================
   Journal Publishing Service - UI behaviour layer
   ==========================================================================
   Loaded after main.js. Adds only new behaviour; the testimonial slider and
   the original validation hook in main.js are left untouched.

   1. Sticky header
   2. Mobile side-drawer
   3. Scroll-reveal
   4. AJAX contact form
   ========================================================================== */

(function ($) {
    'use strict';

    var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ----------------------------------------------------------------------
       1. STICKY HEADER
       Adds .is-stuck past a threshold, and hides the bar while scrolling
       down / reveals it on the way back up.
       ---------------------------------------------------------------------- */
    function initStickyHeader() {
        var $header = $('#siteHeader');
        if (!$header.length) { return; }

        var STUCK_AFTER = 60;   // px scrolled before the solid background kicks in
        var HIDE_AFTER = 400;   // don't hide until well past the hero
        var lastY = window.pageYOffset;
        var ticking = false;

        function update() {
            var y = window.pageYOffset;

            $header.toggleClass('is-stuck', y > STUCK_AFTER);

            // Never hide the header while the drawer or a modal is open
            var locked = $('body').hasClass('drawer-open') ||
                         $('body').hasClass('modal-open');

            if (!locked && y > HIDE_AFTER) {
                $header.toggleClass('is-hidden', y > lastY);
            } else {
                $header.removeClass('is-hidden');
            }

            lastY = y;
            ticking = false;
        }

        // rAF-throttled: one style write per frame at most
        $(window).on('scroll', function () {
            if (!ticking) {
                window.requestAnimationFrame(update);
                ticking = true;
            }
        });

        update();
    }

    /* ----------------------------------------------------------------------
       2. MOBILE SIDE-DRAWER
       A custom off-canvas panel rather than Bootstrap's collapse, with
       backdrop, body scroll lock, Escape handling and focus return.
       ---------------------------------------------------------------------- */
    function initSideDrawer() {
        var $drawer = $('#navDrawer');
        var $backdrop = $('#navDrawerBackdrop');
        var $toggle = $('#drawerToggle');
        var $close = $('#drawerClose');

        if (!$drawer.length || !$toggle.length) { return; }

        var isOpen = false;

        function openDrawer() {
            if (isOpen) { return; }
            isOpen = true;

            // Un-hide first so the browser can animate the transform
            $drawer.prop('hidden', false);
            $backdrop.prop('hidden', false);

            // Force a synchronous reflow so the un-hidden state is committed
            // before the transform changes - otherwise the panel jumps into
            // place with no transition. requestAnimationFrame is not used
            // here because it is throttled (or never fires) in a background
            // tab, which would leave the drawer stuck off-screen.
            void $drawer[0].offsetWidth;

            $drawer.addClass('is-open');
            $backdrop.addClass('is-open');

            $('body').addClass('drawer-open');
            $toggle.attr('aria-expanded', 'true');
            $drawer.attr('aria-hidden', 'false');

            // Move focus into the panel for keyboard and screen-reader users
            $close.trigger('focus');
        }

        function closeDrawer(returnFocus) {
            if (!isOpen) { return; }
            isOpen = false;

            $drawer.removeClass('is-open');
            $backdrop.removeClass('is-open');
            $('body').removeClass('drawer-open');
            $toggle.attr('aria-expanded', 'false');
            $drawer.attr('aria-hidden', 'true');

            // Wait for the slide-out before hiding, so the animation is seen
            window.setTimeout(function () {
                if (!isOpen) {
                    $drawer.prop('hidden', true);
                    $backdrop.prop('hidden', true);
                }
            }, prefersReducedMotion ? 0 : 380);

            if (returnFocus) {
                $toggle.trigger('focus');
            }
        }

        $toggle.on('click', function (event) {
            event.preventDefault();
            isOpen ? closeDrawer(true) : openDrawer();
        });

        $close.on('click', function () { closeDrawer(true); });
        $backdrop.on('click', function () { closeDrawer(false); });

        // Close after tapping a link, and before the contact modal opens
        $drawer.on('click', 'a, [data-bs-toggle="modal"]', function () {
            closeDrawer(false);
        });

        $(document).on('keydown', function (event) {
            if (event.key === 'Escape' && isOpen) {
                closeDrawer(true);
            }
        });

        // Keep Tab inside the drawer while it is open
        $drawer.on('keydown', function (event) {
            if (event.key !== 'Tab') { return; }

            var $focusable = $drawer
                .find('a[href], button:not([disabled])')
                .filter(':visible');

            if (!$focusable.length) { return; }

            var first = $focusable.first()[0];
            var last = $focusable.last()[0];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        });

        // Returning to desktop width must not leave a stuck drawer behind
        $(window).on('resize', function () {
            if (window.innerWidth >= 992 && isOpen) {
                closeDrawer(false);
            }
        });
    }

    /* ----------------------------------------------------------------------
       3. SCROLL-REVEAL
       The .reveal-ready class is only added when the API is available, so
       content is never hidden on browsers that cannot animate it.
       ---------------------------------------------------------------------- */
    function initScrollReveal() {
        if (prefersReducedMotion || !('IntersectionObserver' in window)) { return; }

        // Tag the sections that should animate, without touching the markup
        var targets = [
            ['.section-head', 'up'],
            ['.about-image-frame', 'left'],
            ['.about-section .col-lg-6:last-child', 'right'],
            ['.hero-content', 'up'],
            ['.editors-banner', 'up'],
            ['.highlight-card', 'up'],
            ['.story-visual', 'left'],
            ['.faq-accordion', 'right'],
            ['.promo-panel', 'up'],
            ['.cta-banner', 'zoom'],
            ['.connect-panel', 'up'],
            ['.intro-image', 'left'],
            ['.testimonials-head', 'up']
        ];

        targets.forEach(function (pair) {
            $(pair[0]).attr('data-reveal', pair[1]);
        });

        // Grids stagger their children
        $('.services-grid, .features-grid, .all-services-grid, .info-grid, .editors-list, .pillars-section .row')
            .attr('data-reveal-stagger', '');

        $('html').addClass('reveal-ready');

        var items = document.querySelectorAll('[data-reveal], [data-reveal-stagger]');

        function reveal(el) {
            el.classList.add('is-revealed');
        }

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    reveal(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -60px 0px' });

        items.forEach(function (el) { observer.observe(el); });

        // --- Failsafe -------------------------------------------------------
        // If the observer never reports (blocked, unsupported quirk, JS error
        // elsewhere), content must not stay invisible. Reveal anything still
        // hidden after a short grace period, and again on load.
        function revealStragglers() {
            document.querySelectorAll(
                '[data-reveal]:not(.is-revealed), [data-reveal-stagger]:not(.is-revealed)'
            ).forEach(function (el) {
                var rect = el.getBoundingClientRect();
                var inView = rect.top < window.innerHeight && rect.bottom > 0;
                if (inView) {
                    reveal(el);
                    observer.unobserve(el);
                }
            });
        }

        $(window).on('load', revealStragglers);
        window.setTimeout(revealStragglers, 1200);

        // Absolute last resort: after 5s nothing may remain hidden.
        window.setTimeout(function () {
            items.forEach(reveal);
        }, 5000);
    }

    /* ----------------------------------------------------------------------
       4. AJAX CONTACT FORM
       Works for every instance of the component (page section and modal).
       Falls back to a normal POST if fetch is unavailable.
       ---------------------------------------------------------------------- */
    function initContactForms() {
        if (typeof window.fetch !== 'function') { return; }

        $('.connect-form').on('submit', function (event) {
            var form = this;
            var $form = $(form);

            // Let the browser show its own messages when fields are invalid
            if (!form.checkValidity()) {
                return; // main.js already adds .was-validated
            }

            event.preventDefault();

            var $feedback = $form.find('.connect-feedback');
            $form.addClass('is-sending');
            $feedback.removeClass('is-success is-error').text('Sending your message...');

            fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(function (response) {
                    return response.json().then(function (data) {
                        return { ok: response.ok, data: data };
                    });
                })
                .then(function (result) {
                    if (result.ok && result.data.ok) {
                        $feedback.addClass('is-success').text(result.data.message);
                        form.reset();
                        $form.removeClass('was-validated');
                    } else {
                        $feedback.addClass('is-error').text(
                            (result.data && result.data.message) ||
                            'Something went wrong. Please try again.'
                        );
                    }
                })
                .catch(function () {
                    $feedback.addClass('is-error')
                        .text('Network error. Please check your connection and try again.');
                })
                .then(function () {
                    // Runs on both success and failure - clear the busy state
                    $form.removeClass('is-sending');
                });
        });
    }

    /* ----------------------------------------------------------------------
       Boot
       ---------------------------------------------------------------------- */
    $(function () {
        initStickyHeader();
        initSideDrawer();
        initScrollReveal();
        initContactForms();
    });

})(jQuery);
