import $ from '../core/jq.js';

export function init() {
    $('.raw-addons-particals-js').each(function () {
        const id = $(this).attr('id');
        const settings = $(this).data('particals-setting');
        if (id) particlesJS(id, settings);
    });
}
