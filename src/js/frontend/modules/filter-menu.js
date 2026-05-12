import $ from '../core/jq.js';

export function update(shrink = true) {
    const wrapper = $('.ajax-filter-wrapper');
    const mainTitle = wrapper.find('.main-title');
    const navWrap = wrapper.find('.raw-addons-ajax-filter-tab');
    const dropDown = wrapper.find('#filter-drowdown');

    const wrapperWidth = wrapper.innerWidth();
    const navWrapWidth = navWrap.innerWidth();

    const $itemMoveToDropdown = navWrap.find('a').first();
    const $itemMoveToNav = dropDown.find('a').first();

    navWrap.css({ opacity: 1 });

    const wrapperAvailableWidth = wrapperWidth - mainTitle.innerWidth();

    if (dropDown.children().length > 0) {
        navWrap.addClass('has-dropdown-items');
    } else {
        navWrap.removeClass('has-dropdown-items');
    }

    let extraSpace = 20;
    if (!shrink) {
        extraSpace = dropDown.find('a').first().innerWidth() + 10;
    }

    if (wrapperAvailableWidth <= navWrapWidth + extraSpace) {
        if (shrink) {
            dropDown.append($itemMoveToDropdown);
            navWrap.trigger('change');
            const navUpdatedWidth = wrapper.find('.raw-addons-ajax-filter-tab').innerWidth() + extraSpace;
            if (wrapperAvailableWidth <= navUpdatedWidth) {
                $(window).trigger('resize');
            }
        }
    } else if (!shrink) {
        navWrap.prepend($itemMoveToNav);
    }
}

export function init() {
    update(true);
}
