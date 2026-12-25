jQuery(function ($) {

    const $section = $('.ci-reviews');
    const $slider = $section.find('.ci-reviews__grid');
    const $controls = $section.find('.ci-reviews__controls');
    const $dots = $section.find('.ci-reviews__dots');
    const $play = $section.find('.ci-reviews__play');

    const mobile = window.matchMedia('(max-width: 600px)');
    const reducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    );

    let paused = reducedMotion.matches;

    if (!$slider.length) return;

    if (typeof $.fn.slick !== 'function') {
        console.error('Slick Slider library is not loaded.');
        return;
    }

    function initSlider() {

        if (mobile.matches) {

            if (!$slider.hasClass('slick-initialized')) {

                $controls.removeAttr('hidden');

                // Remove old static pagination dots.
                $dots.empty();

                $slider.slick({

                    rows: 0,

                    slidesToShow: 1,
                    slidesToScroll: 1,

                    infinite: true,

                    autoplay: !paused,
                    autoplaySpeed: 4000,

                    speed: 500,
                    cssEase: 'ease-in-out',

                    dots: true,
                    appendDots: $dots,

                    arrows: true,

                    prevArrow: $section.find('.ci-reviews__prev'),
                    nextArrow: $section.find('.ci-reviews__next'),

                    adaptiveHeight: true,

                    swipe: true,
                    swipeToSlide: true,
                    touchMove: true,
                    draggable: true,

                    pauseOnHover: true,
                    pauseOnFocus: true,

                    accessibility: true

                });

                $controls.find('button').prop('disabled', false);

                $play.attr('data-paused', String(paused));
                $play.attr(
                    'aria-label',
                    paused ? 'Play automatic slides' : 'Pause automatic slides'
                );

            }

        } else {

            if ($slider.hasClass('slick-initialized')) {
                $slider.slick('unslick');
            }

            $controls.attr('hidden', true);

        }

    }

    // Pause / Play button
    $play.off('click.ciReviews').on('click.ciReviews', function () {

        if (!$slider.hasClass('slick-initialized')) return;

        paused = !paused;

        $slider.slick(paused ? 'slickPause' : 'slickPlay');

        $play.attr('data-paused', String(paused));

        $play.attr(
            'aria-label',
            paused ? 'Play automatic slides' : 'Pause automatic slides'
        );

    });

    // Initialize on page load.
    initSlider();

    // Initialize or destroy when breakpoint changes.
    if (mobile.addEventListener) {
        mobile.addEventListener('change', initSlider);
    } else {
        mobile.addListener(initSlider);
    }

});