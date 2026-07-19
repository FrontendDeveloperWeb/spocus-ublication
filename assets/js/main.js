/* ==========================================================================
   Journal Publishing Service — Home Page Scripts
   Dependencies: jQuery 3.x, Bootstrap 5 bundle (both loaded via CDN)
   ========================================================================== */

(function ($) {
    'use strict';

    /* ----------------------------------------------------------------------
       Testimonials slider
       A lightweight multi-item slider: 3 cards on desktop, 2 on tablet,
       1 on mobile. The track is translated by whole slides.
       ---------------------------------------------------------------------- */
    function initTestimonialSlider() {
        var $slider = $('#testimonialSlider');
        if (!$slider.length) { return; }

        var $track  = $slider.find('.testimonial-track');
        var $slides = $track.find('.testimonial-slide');
        var $prev   = $('.slider-btn-prev');
        var $next   = $('.slider-btn-next');
        var index   = 0;

        // Number of cards visible at the current viewport width.
        function getSlidesPerView() {
            var width = $(window).width();
            if (width < 576) { return 1; }
            if (width < 992) { return 2; }
            return 3;
        }

        // Re-measure, clamp the index and move the track.
        function render() {
            var perView  = getSlidesPerView();
            var maxIndex = Math.max(0, $slides.length - perView);
            var slideWidth = 100 / perView;

            index = Math.min(index, maxIndex);

            $slides.css('flex', '0 0 ' + slideWidth + '%');
            $track.css('transform', 'translateX(-' + (index * slideWidth) + '%)');

            $prev.prop('disabled', index === 0);
            $next.prop('disabled', index >= maxIndex);
        }

        $prev.on('click', function () {
            if (index > 0) { index--; render(); }
        });

        $next.on('click', function () {
            var maxIndex = Math.max(0, $slides.length - getSlidesPerView());
            if (index < maxIndex) { index++; render(); }
        });

        // Keep the layout correct when the viewport is resized.
        var resizeTimer;
        $(window).on('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(render, 150);
        });

        render();
    }

    /* ----------------------------------------------------------------------
       Close the mobile menu after tapping an anchor link
       ---------------------------------------------------------------------- */
    function initMobileMenuAutoClose() {
        $('.main-menu .nav-link').on('click', function () {
            var $collapse = $('#mainNav');
            if ($collapse.hasClass('show')) {
                bootstrap.Collapse.getOrCreateInstance($collapse[0]).hide();
            }
        });
    }

    /* ----------------------------------------------------------------------
       Contact form — client-side validation only
       Blocks submission while fields are invalid and shows Bootstrap's
       validation styling. The form still needs a server-side handler:
       set the <form action="..."> in index.html.
       ---------------------------------------------------------------------- */
    function initConnectFormValidation() {
        $('.connect-form').on('submit', function (event) {
            if (!this.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            $(this).addClass('was-validated');
        });
    }

    /* ----------------------------------------------------------------------
       Bootstrap everything on DOM ready
       ---------------------------------------------------------------------- */
    $(function () {
        initTestimonialSlider();
        initMobileMenuAutoClose();
        initConnectFormValidation();
    });

})(jQuery);
