import $ from '../core/jq.js';

export function init() {
    $('.raw-addons-newsticker').each(function () {
        const element = $(this);
        element.css('opacity', '1');
        const data = element.data('newsticker');
        if ($.fn.breakingNews) {
            element.breakingNews(data);
        }
    });
}
