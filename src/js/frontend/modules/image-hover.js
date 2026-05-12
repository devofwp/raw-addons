import $ from '../core/jq.js';

export function init() {
    const hoverImgWrap = $('.img-hover-blur-move');
    if (!hoverImgWrap.length) return;

    hoverImgWrap.find('article').each(function () {
        const $img = $(this).find('.post-thumbnail img').first();
        if (!$img.length) return;

        const $clonedImg = $img.clone().addClass('clone-animated-img');
        $img.after($clonedImg);
        $img.addClass('main-animated-img');
    });
}
