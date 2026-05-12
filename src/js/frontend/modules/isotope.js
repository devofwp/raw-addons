import $ from '../core/jq.js';

export function init() {
    if (typeof $.fn.isotope !== 'function') return;

    const $parent = $('.raw-addons-isotope-wrapper');
    let $isotope;

    $('.raw-addons-isotope-content', $parent).imagesLoaded(function () {
        $isotope = $('.raw-addons-isotope-content', $parent).isotope({
            filter: '*',
            transitionDuration: '1s',
            hiddenStyle: { opacity: 0, transform: 'scale(0.001)' },
            visibleStyle: { transform: 'scale(1)', opacity: 1 },
        });

        $('.raw-addons-isotope-tab a').on('click', function () {
            const $wrap = $(this).closest('.raw-addons-isotope-wrapper');
            const selector = $(this).attr('data-filter');
            $wrap.find('.raw-addons-isotope-tab .current').removeClass('current');
            $(this).addClass('current');
            $isotope.isotope({ filter: selector });
            return false;
        });

        $('.hide-all .raw-addons-isotope-tab a').first().trigger('click');
    });
}
