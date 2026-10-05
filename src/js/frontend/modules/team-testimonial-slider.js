function initMewSwipers(root) {

    if (typeof Swiper === 'undefined') return;

    const nodes = root.querySelectorAll('.rawadd-swiper');



    nodes.forEach((el) => {
        if (el.mewSwiperInstance) {
            try {
                el.mewSwiperInstance.destroy(true, true);
            } catch (e) {}
            el.mewSwiperInstance = null;
        }

        let opts = {};
        try {
            opts = JSON.parse(el.getAttribute('data-rawadd-swiper') || '{}');
        } catch (e) {
            opts = {};
        }

        const hasPagination  = !!opts.__pagination;
        const hasNavigation  = !!opts.__navigation;
        const paginationType = opts.__paginationType || 'bullets'; // bullets | fraction | progressbar
        delete opts.__pagination;
        delete opts.__navigation;
        delete opts.__paginationType;

        if (hasPagination) {
            opts.pagination = {
                el: el.querySelector('.swiper-pagination'),
                clickable: true,
                type: paginationType,
            };
        }
        if (hasNavigation) {
            opts.navigation = {
                nextEl: el.querySelector('.swiper-button-next'),
                prevEl: el.querySelector('.swiper-button-prev'),
            };
        }

        el.mewSwiperInstance = new Swiper(el, opts);
    });
}

export function init() {
    initMewSwipers(document);
}
