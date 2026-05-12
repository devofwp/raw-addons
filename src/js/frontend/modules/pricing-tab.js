import $ from '../core/jq.js';

export function init() {
    $('.pricing-switch-container').on('click', function () {
        const $wrapper = $(this).closest('.raw-addons-pricing-tab');
        $wrapper.find('.pricing-switch').parents('.price-switch-box').toggleClass('price-switch-box--active');
        $wrapper.find('.pricing-switch').toggleClass('pricing-switch-active');
        $wrapper.find('.price-box').toggleClass('price-box-show price-box-hide');
    });
}
