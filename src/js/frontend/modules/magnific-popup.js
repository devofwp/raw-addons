import $ from '../core/jq.js';
import 'magnific-popup';

export function init() {
    const rawaddonsPopup = $('.raw-addons-popup-video');
    if (!rawaddonsPopup.length) return;

    rawaddonsPopup.magnificPopup({
        disableOn: 700,
        type: 'iframe',
        mainClass: 'mfp-fade',
        removalDelay: 160,
        preloader: false,
        fixedContentPos: false,
    });
}
