import $ from '../core/jq.js';
import 'slick-carousel';

function multiSlideAdaptiveHeight(slider) {
    setTimeout(() => {
        const activeSlides = [];
        let tallestSlide = 0;

        $('.slick-track .slick-active', slider).each(function (i) {
            activeSlides[i] = $(this).outerHeight();
        });

        activeSlides.forEach((item) => {
            if (item > tallestSlide) tallestSlide = item;
        });

        $('.slick-list', slider).height(tallestSlide);
    }, 10);
}

export function init() {
    $('.raw-addons-news-ticker-wrapper').each(function () {
        const labelWidth = $(this).find('.label').outerWidth();
        if (window.RawObj?.isRtl) {
            $(this).css({ paddingRight: `${labelWidth + 15}px` });
        } else {
            $(this).css({ paddingLeft: `${labelWidth + 15}px` });
        }
    });

    $('.raw-slick').each(function () {
        const slickElement = $(this);
        const left = slickElement.next().find('.slick-prev');
        const right = slickElement.next().find('.slick-next');
        const slickData = slickElement.data('slick');
        let slickSlider;

        slickElement.css({ opacity: 1, transition: 'opacity 0.4s 0.2s' });

        if (typeof $.fn.slick !== 'function') return;

        if (slickData.adaptiveHeight) {
            slickSlider = slickElement
                .on('init', function () { multiSlideAdaptiveHeight(this); })
                .on('beforeChange', function () { multiSlideAdaptiveHeight(this); })
                .not('.slick-initialized')
                .slick();
        } else {
            slickSlider = slickElement.not('.slick-initialized').slick();
        }

        left.on('click', () => slickSlider.slick('slickPrev'));
        right.on('click', () => slickSlider.slick('slickNext'));
    });
}
