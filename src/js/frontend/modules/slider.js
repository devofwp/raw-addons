import $ from '../core/jq.js';

function currentItemModify() {
    const swiper = this;

    setTimeout(() => {
        swiper.$el.addClass('raw-swiper-init');

        $(swiper.slides).each(function () {
            const $slide = $(this);
            const $animationTargets = $slide.find('.has-animation');

            $animationTargets.each(function () {
                const $el = $(this);
                const animationName = $el.data('animation');

                if ($slide.hasClass('swiper-slide-active')) {
                    $el.addClass(`animated ${animationName}`);
                } else {
                    $el.removeClass(`animated ${animationName}`);
                }
            });
        });
    }, 200);
}

export function init() {
    const rawaddonsSliderEl = $('.raw-addons-main-slider-wrapper');
    if (!rawaddonsSliderEl.length) return;

    rawaddonsSliderEl.each(function () {
        const swiperElement = $(this).find('.raw-addons-swiper-slider');
        const galleryElement = $(this).find('.raw-addons-swiper-gallery');
        const hasGallery = galleryElement.length;
        const swiperConfig = swiperElement.data('options');
        const galleryConfig = hasGallery ? galleryElement.data('options') : null;

        const $pagination = swiperElement.find('.swiper-pagination')[0];
        const $next = swiperElement.find('.elementor-swiper-button-next')[0];
        const $prev = swiperElement.find('.elementor-swiper-button-prev')[0];

        setTimeout(() => {
            swiperConfig.pagination = { el: $pagination, clickable: true, type: 'bullets' };
            swiperConfig.navigation = { nextEl: $next, prevEl: $prev };
            swiperConfig.on = {
                init: currentItemModify,
                slideChange: currentItemModify,
            };

            let RawAddSwiper = null;
            let RawAddGallery = null;

            if (typeof Swiper === 'undefined') {
                const asyncSwiper = elementorFrontend.utils.swiper;

                if (hasGallery) {
                    Promise.all([
                        new asyncSwiper(galleryElement[0], galleryConfig),
                        new asyncSwiper(swiperElement[0], swiperConfig),
                    ]).then(([galleryInstance, swiperInstance]) => {
                        RawAddGallery = galleryInstance;
                        RawAddSwiper = swiperInstance;
                        RawAddSwiper.controller.control = RawAddGallery;
                        RawAddGallery.controller.control = RawAddSwiper;
                    });
                } else {
                    new asyncSwiper(swiperElement[0], swiperConfig).then((swiperInstance) => {
                        RawAddSwiper = swiperInstance;
                    });
                }
            } else if (hasGallery) {
                RawAddGallery = new Swiper(galleryElement[0], galleryConfig);
                RawAddSwiper = new Swiper(swiperElement[0], swiperConfig);
                RawAddSwiper.controller.control = RawAddGallery;
                RawAddGallery.controller.control = RawAddSwiper;
            } else {
                RawAddSwiper = new Swiper(swiperElement[0], swiperConfig);
            }
        }, 0);
    });
}
