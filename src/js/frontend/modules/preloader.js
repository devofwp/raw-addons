import $ from '../core/jq.js';

export function init() {
    $('#preloader').fadeOut('slow', function () {
        $(this).remove();
    });
}
