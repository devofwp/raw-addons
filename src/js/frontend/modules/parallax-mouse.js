import $ from '../core/jq.js';

export function init() {
    const parallaxWrapper = $('.raw-addons-image-parallax');
    if (!parallaxWrapper.length) return;

    const parallaxInstances = [];
    $('.raw-addons-mouse-parallax').each(function (index) {
        const $this = $(this);
        $this.attr('id', `raw-addons-parallax-instance-${index}`);
        if ($(window).width() > 1199) {
            parallaxInstances[index] = new Parallax(
                $(`#raw-addons-parallax-instance-${index}`).get(0),
                {}
            );
        }
    });
}
