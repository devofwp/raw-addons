import $ from '../core/jq.js';

export function init() {
    if (typeof $.fn.magnificPopup === 'function') {
        $('.mew-ig[data-popup="yes"]').each(function () {
            $(this).magnificPopup({
                delegate: '.mew-ig-popup',
                type: 'image',
                gallery: { enabled: true, navigateByImgClick: true, preload: [ 0, 1 ] },
                mainClass: 'mfp-fade',
                removalDelay: 250,
                image: {
                    titleSrc: function (item) {
                        return $(item.el).find('.mew-ig-title').text();
                    },
                },
            });
        });
    }

    $('.mew-ig-filter-btn').on('click', function () {
        const $btn = $(this);
        const filter = $btn.data('filter');
        const $root = $btn.closest('.mew-ig');

        $root.find('.mew-ig-filter-btn').removeClass('is-active');
        $btn.addClass('is-active');

        $root.find('.mew-ig-item').each(function () {
            const $item = $(this);
            if (filter === '*' || $item.data('category') === filter) {
                $item.removeClass('is-filtered-out');
            } else {
                $item.addClass('is-filtered-out');
            }
        });
    });
}
