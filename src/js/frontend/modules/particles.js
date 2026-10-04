import $ from '../core/jq.js';

export function init() {
    // the particles.js library is not shipped; a throw here would stop every later module
    if (typeof window.particlesJS !== 'function') return;
    $('.raw-addons-particals-js').each(function () {
        const id = $(this).attr('id');
        const settings = $(this).data('particals-setting');
        if (id) particlesJS(id, settings);
    });
}
