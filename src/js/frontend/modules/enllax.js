import $ from '../core/jq.js';

export function init() {
    if ($.fn.enllax) {
        $('.raw-addons-parallax-bg-yes').enllax();
    }
}
