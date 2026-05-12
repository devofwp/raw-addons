import $ from '../core/jq.js';

export function init() {
    const counterContainer = $('.raw-addons-counter-trigger');
    if (!counterContainer.length) return;

    counterContainer.counterUp({
        delay: counterContainer.data('steps'),
        time: counterContainer.data('speed'),
    });
}
