import $ from '../core/jq.js';

function ajaxFunc(data, articleWrapper, mode = '') {
    data.action = 'raw_addons_ajax_filter';
    data.nonce = RawObj.listpressNonce;

    $.ajax({
        url: RawObj.ajaxURL,
        type: 'post',
        data,
        beforeSend() {
            articleWrapper.parent().addClass('has-loader');
        },
        success(res) {
            if (mode === 'append') {
                articleWrapper.append(res);
            } else {
                articleWrapper.html(res);
            }

            articleWrapper.parent().removeClass('has-loader');
            articleWrapper.find('.blog-post-card').not('.animate-up').addClass('animate-up');
        },
        error() {
            articleWrapper.parent().removeClass('has-loader');
        },
    });
}

export function init() {
    $('.raw-addons-post-ajax-filter').each(function () {
        const container = $(this);
        const ajaxFilterItemWrap = container.find('.raw-addons-ajax-filter-tab');
        const ajaxFilterItem = container.find('.raw-addons-ajax-filter-tab a');
        const previous = container.find('.filter-previous');
        const next = container.find('.filter-next');
        const articleWrapper = container.find('.raw-addons-article-wrap');
        const query = container.data('query');
        const settings = container.data('settings');
        const postPerPage = query.posts_per_page;

        let page = 1;

        const data = { query, settings };

        previous.on('click', function (e) {
            e.preventDefault();
            const currentItem = $(this);
            const mode = currentItem.data('mode');

            if (page > 1) {
                page -= 1;
                currentItem.toggleClass('finish', page < 2);
            } else {
                return false;
            }

            data.catId = ajaxFilterItemWrap.find('a.active').data('term');
            query.paged = page;
            currentItem.next().removeClass('finish');
            ajaxFunc(data, articleWrapper, mode);
        });

        next.on('click', function (e) {
            e.preventDefault();
            const currentItem = $(this);
            const mode = currentItem.data('mode');
            data.catId = ajaxFilterItemWrap.find('a.active').data('term');
            const total = ajaxFilterItemWrap.find('a.active').data('total');
            const totalPostFraction = total / postPerPage;
            currentItem.prev().removeClass('finish');

            if (page < totalPostFraction) {
                page += 1;
                currentItem.toggleClass('finish', page >= totalPostFraction);
            } else {
                return false;
            }

            query.paged = page;
            ajaxFunc(data, articleWrapper, mode);
        });

        ajaxFilterItem.on('click', function (e) {
            e.preventDefault();
            const currentItem = $(this);
            page = 1;
            query.paged = page;
            previous.addClass('finish');
            next.removeClass('finish');
            data.catId = currentItem.data('term') || 'all';
            ajaxFilterItem.removeClass('active');
            currentItem.addClass('active');
            ajaxFunc(data, articleWrapper);
        });
    });
}
