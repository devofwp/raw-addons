import $ from '../core/jq.js';

/**
 * Fire one filter / pagination request against `admin-ajax.php`.
 *
 * @param {Object}  data           Payload (signed queryRaw/settingsRaw, paged, catId, catTax).
 * @param {jQuery}  articleWrapper jQuery handle to the `.raw-addons-article-wrap` element.
 * @param {string}  mode           Empty for replace, `'append'` for load-more.
 */
function ajaxFunc(data, articleWrapper, mode = '') {
    data.action = 'raw_addons_ajax_filter';
    data.nonce = RawObj.nonce;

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

/**
 * Build the payload from the currently active filter UI.
 *
 * Three shapes are possible:
 *   - tabs / single-dropdown → { termId, taxonomy, total }
 *   - multi-dropdown          → { taxFilters: [...], relation, total }
 *
 * @returns {Object} payload chunk merged into `data` before each AJAX call.
 */
function getActiveTerm(container) {
    const $multi = container.find('.raw-addons-ajax-filter-multi-wrap');
    if ($multi.length) {
        const taxFilters = [];
        let total = 0;

        $multi.find('.raw-addons-ajax-filter-multi-select').each(function () {
            const $sel = $(this);
            const term = $sel.val();
            const taxonomy = $sel.data('taxonomy');
            if (term && taxonomy) {
                taxFilters.push({ taxonomy, term });
            }
            const tot = parseInt($sel.find('option:selected').data('total'), 10);
            if (!Number.isNaN(tot) && tot > total) total = tot;
        });

        if (total === 0) {
            total = parseInt($multi.data('filter-total'), 10) || 0;
        }

        return {
            multi: true,
            taxFilters,
            relation: ($multi.data('filter-relation') || 'AND').toString().toUpperCase(),
            total,
        };
    }

    const $dropdown = container.find('.raw-addons-ajax-filter-dropdown');
    if ($dropdown.length) {
        const $opt = $dropdown.find('option:selected').first();
        return {
            multi: false,
            termId: $opt.val() || 'all',
            taxonomy: $opt.data('taxonomy') || 'all',
            total: parseInt($opt.data('total'), 10) || 0,
        };
    }

    const $active = container.find('.raw-addons-ajax-filter-tab a.active').first();
    return {
        multi: false,
        termId: $active.data('term') || 'all',
        taxonomy: $active.data('taxonomy') || 'all',
        total: parseInt($active.data('total'), 10) || 0,
    };
}

/**
 * Copy whichever subset of fields the current UI populates onto `data`.
 * Clearing the others keeps stale values from a previous click out of
 * the next request.
 */
function applyActiveToData(data, active) {
    if (active.multi) {
        data.taxFilters = active.taxFilters;
        data.relation = active.relation;
        delete data.catId;
        delete data.catTax;
    } else {
        data.catId = active.termId;
        data.catTax = active.taxonomy;
        delete data.taxFilters;
        delete data.relation;
    }
}

export function init() {
    $('.raw-addons-post-ajax-filter').each(function () {
        const container = $(this);
        if (container.data('rawAjaxFilterBound')) return;
        container.data('rawAjaxFilterBound', true);

        const $tabContainer = container.find('.raw-addons-ajax-filter-tab');
        const $tabItems = $tabContainer.find('a');
        const $dropdown = container.find('.raw-addons-ajax-filter-dropdown').not('.raw-addons-ajax-filter-multi-select');
        const $multiSelects = container.find('.raw-addons-ajax-filter-multi-select');
        const $multiReset = container.find('[data-filter-reset]');
        const previous = container.find('.filter-previous');
        const next = container.find('.filter-next');
        const articleWrapper = container.find('.raw-addons-article-wrap');
        const query = container.data('query');
        const postPerPage = (query && query.posts_per_page) || 10;

        let page = 1;

        // Send the exact signed strings the widget printed; the server refuses edited ones.
        const data = {
            queryRaw: container.attr('data-query'),
            settingsRaw: container.attr('data-settings'),
            signature: container.attr('data-signature'),
        };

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

            applyActiveToData(data, getActiveTerm(container));
            data.paged = page;
            currentItem.next().removeClass('finish');
            ajaxFunc(data, articleWrapper, mode);
        });

        next.on('click', function (e) {
            e.preventDefault();
            const currentItem = $(this);
            const mode = currentItem.data('mode');
            const active = getActiveTerm(container);
            applyActiveToData(data, active);
            const totalPostFraction = (active.total || 0) / postPerPage;
            currentItem.prev().removeClass('finish');

            if (page < totalPostFraction) {
                page += 1;
                currentItem.toggleClass('finish', page >= totalPostFraction);
            } else {
                return false;
            }

            data.paged = page;
            ajaxFunc(data, articleWrapper, mode);
        });

        // Tabs UI ---------------------------------------------------------
        $tabItems.on('click', function (e) {
            e.preventDefault();
            const currentItem = $(this);
            page = 1;
            data.paged = page;
            previous.addClass('finish');
            next.removeClass('finish');
            $tabItems.removeClass('active');
            currentItem.addClass('active');
            applyActiveToData(data, getActiveTerm(container));
            ajaxFunc(data, articleWrapper);
        });

        // Single-dropdown UI ---------------------------------------------
        $dropdown.on('change', function () {
            page = 1;
            data.paged = page;
            previous.addClass('finish');
            next.removeClass('finish');
            applyActiveToData(data, getActiveTerm(container));
            ajaxFunc(data, articleWrapper);
        });

        // Multi-dropdown UI ----------------------------------------------
        // Each taxonomy has its own <select>. Any change rebuilds the
        // full payload from every visible select so the user can layer
        // multiple taxonomies together.
        $multiSelects.on('change', function () {
            page = 1;
            data.paged = page;
            previous.addClass('finish');
            next.removeClass('finish');
            applyActiveToData(data, getActiveTerm(container));
            ajaxFunc(data, articleWrapper);
        });

        $multiReset.on('click', function (e) {
            e.preventDefault();
            $multiSelects.each(function () {
                this.selectedIndex = 0;
            });
            page = 1;
            data.paged = page;
            previous.addClass('finish');
            next.removeClass('finish');
            applyActiveToData(data, getActiveTerm(container));
            ajaxFunc(data, articleWrapper);
        });
    });
}
