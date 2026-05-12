import $ from '../core/jq.js';

export function init() {
    if (typeof $.fn.masonry !== 'function') return;

    const masonryGrid = $('.raw-addons-masonry-grid').masonry({
        itemSelector: '.masonry-item',
        columnWidth: '.masonry-item',
        percentPosition: true,
    });

    masonryGrid.imagesLoaded().progress(() => {
        masonryGrid.masonry('layout');
    });
}
