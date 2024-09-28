;(function ($) {

    'use strict';

    $('a[href=\\#]').on('click', function (e) {
        e.preventDefault();
    })

    var RawAddons = {

        _init: function () {

            var offCanvas = {
                menuBar: $('.trigger-off-canvas'),
                drawer: $('.neuzin-offcanvas-drawer'),
                drawerClass: '.neuzin-offcanvas-drawer',
                menuDropdown: $('.dropdown-menu.depth_0'),
            };

            RawAddons.ajaxFilter();
            RawAddons.newsTicker();
            RawAddons.readyFunctionality();
            RawAddons.slickSlider();
            RawAddons.magnificPopup();
            RawAddons.headerSticky();
            RawAddons.menuDrawerOpen(offCanvas);
            RawAddons.offcanvasMenuToggle(offCanvas);
            RawAddons.headerSearchOpen();
            RawAddons.backToTop();
            RawAddons.counterUp();
            RawAddons.pricingTab();
            RawAddons.parallaxMouse();
            RawAddons.preLoader();
            RawAddons.ProgressBar();
            RawAddons.menuOffset();
            RawAddons.AjaxSearch();
            RawAddons.wow();
            RawAddons.magnificPopup();
            RawAddons.hasAnimation();
            RawAddons.masonary();
            RawAddons.Isotope();
            RawAddons.documentReady();
        },

        newsTicker: function () {
            $('.dowp-newsticker').each(function (e) {
                var element = $(this);
                var data = element.data('newsticker');
                if ($.fn.breakingNews) {
                    element.breakingNews(data);
                }
            });
        },

        ajaxFilter: function () {
            $('.dowp-post-ajax-filter').each(function () {
                var container = $(this),
                    ajaxFilterItemWrap = container.find('.dowp-ajax-filter-tab'),
                    ajaxFilterItem = container.find('.dowp-ajax-filter-tab a'),
                    previous = container.find('.filter-previous'),
                    next = container.find('.filter-next'),
                    articleWrapper = container.find('.dowp-article-wrap'),
                    query = container.data('query'),
                    settings = container.data('settings'),
                    postPerPage = query.posts_per_page;

                var page = 1;

                var data = {
                    query: query,
                    settings: settings,
                }

                previous.on('click', function (e) {
                    e.preventDefault();
                    var currentItem = $(this);
                    var mode = currentItem.data('mode');

                    /*if (page < 2) {
                        return false;
                    } else {
                        page = page - 1;
                    }

                    if (page < 2) {
                        currentItem.addClass('finish');
                    }*/

                    if (page > 1) {
                        page -= 1;
                        currentItem.toggleClass('finish', page < 2);
                    } else {
                        return false;
                    }


                    data.catId = ajaxFilterItemWrap.find('a.active').data('term');
                    query.paged = page;
                    var total = ajaxFilterItemWrap.find('a.active').data('total');

                    currentItem.next().removeClass('finish')

                    RawAddons.ajaxFunc(data, articleWrapper, mode)
                })

                next.on('click', function (e) {
                    e.preventDefault();
                    var currentItem = $(this);
                    var mode = currentItem.data('mode');
                    data.catId = ajaxFilterItemWrap.find('a.active').data('term');
                    var total = ajaxFilterItemWrap.find('a.active').data('total');
                    var totalPostFraction = total / postPerPage;
                    currentItem.prev().removeClass('finish')

                    if (page < totalPostFraction) {
                        page += 1;
                        currentItem.toggleClass('finish', page >= totalPostFraction);
                    } else {
                        return false;
                    }

                    query.paged = page;
                    RawAddons.ajaxFunc(data, articleWrapper, mode)
                })


                //Category Filter Ajax
                ajaxFilterItem.on('click', function (e) {
                    e.preventDefault();
                    var currentItem = $(this);
                    page = 1;
                    query.paged = page;
                    previous.addClass('finish')
                    next.removeClass('finish')
                    // var total = currentItem.data('total')
                    data.catId = currentItem.data('term') || 'all';
                    ajaxFilterItem.removeClass('active');
                    currentItem.addClass('active');
                    RawAddons.ajaxFunc(data, articleWrapper)
                })
            })
        },

        ajaxFunc: function (data, articleWrapper, mode = '') {

            data.action = 'dowp_ajax_filter';
            data.nonce = RawObj.neuzinNonce,

                $.ajax({
                    url: RawObj.ajaxURL,
                    type: 'post',
                    data: data,
                    beforeSend: function () {
                        articleWrapper.parent().addClass('has-loader');
                    },
                    success: function (data) {
                        if ('append' === mode) {
                            articleWrapper.append(data);
                        } else {
                            articleWrapper.html(data);
                        }

                        articleWrapper.parent().removeClass('has-loader');
                        articleWrapper.find('.dowp-post-card').not('.animate-up').each(function () {
                            var articleItem = $(this);
                            articleItem.addClass('animate-up');
                        });
                    },
                    error: function (e) {
                        console.log(error)
                        articleWrapper.parent().removeClass('has-loader');
                    }
                });
        },

        documentReady: function () {
            // $('.menu-icon-wrapper .neuzin-button').prev().addClass('nav-button-prev');

            $('.neuzin-navigation ul li.mega-menu > ul.dropdown-menu').each(function () {
                var liCount = $(this).children('li').length;
                $(this).addClass('columns-' + liCount);
            });
        },
        headerSticky: function () {

            if ($('body').hasClass('has-sticky-header')) {

                var stickyPlaceHolder = $("#dowp-sticky-placeholder");
                var mainMenu = $(".main-header-section");
                var menuParent = mainMenu.closest('.site-header');
                var menuHeight = mainMenu.outerHeight() || 0;
                var headerTopbar = $('.dowp-topbar').outerHeight() || 0;
                var targrtScroll = headerTopbar + menuHeight;

                if ($('body').hasClass('dowp-header-2')) {
                    targrtScroll = $(window).height() - menuHeight;
                }

                // Main Menu
                if ($(window).scrollTop() > targrtScroll) {
                    menuParent.addClass('dowp-sticky');
                    stickyPlaceHolder.height(menuHeight);
                } else {
                    menuParent.removeClass('dowp-sticky');
                    stickyPlaceHolder.height(0);

                }

                //Mobile Menu
                var mobileMenu = $("#meanmenu");
                var mobileTopHeight = $('#mobile-menu-sticky-placeholder');

                if ($(window).scrollTop() > mobileMenu.outerHeight() + headerTopbar) {
                    mobileMenu.addClass('dowp-sticky');
                    mobileTopHeight.height(mobileMenu.outerHeight());
                } else {
                    mobileMenu.removeClass('dowp-sticky');
                    mobileTopHeight.height(0);
                }
            }
        },

        slickSlider: function () {

            $('.dowp-news-ticker-wrapper').each(function () {
                var labelWidth = $(this).find('.label').outerWidth();
                if (DOWPobj.isRtl) {
                    $(this).css({'paddingRight': (labelWidth + 15) + 'px'})
                } else {
                    $(this).css({'paddingLeft': (labelWidth + 15) + 'px'})
                }
            })


            $('.raw-slick').each(function () {
                var slickElement = $(this);
                var left = slickElement.next().find('.slick-prev');
                var right = slickElement.next().find('.slick-next');
                var slickData = slickElement.data('slick');
                var slickSlider;
                slickElement.css({'opacity': 1, 'transition': 'opacity 0.4s 0.2s'})

                if (typeof $.fn.slick == 'function') {

                    if (slickData.adaptiveHeight) {
                        slickSlider = slickElement.on('init', function (slick) {
                            RawAddons.multiSlideAdaptiveHeight(this);
                        }).on('beforeChange', function (slick, currentSlide, nextSlide) {
                            RawAddons.multiSlideAdaptiveHeight(this);
                        }).not('.slick-initialized').slick();
                    } else {
                        slickSlider = slickElement.not('.slick-initialized').slick()
                    }

                    left.click(function () {
                        slickSlider.slick('slickPrev');
                    })

                    right.click(function () {
                        slickSlider.slick('slickNext');
                    })
                }
            })

        },


        multiSlideAdaptiveHeight: function (slider) {

            // set our vars
            let activeSlides = [];
            let tallestSlide = 0;

            // very short delay in order for us get the correct active slides
            setTimeout(function () {

                // loop through each active slide for our current slider
                $('.slick-track .slick-active', slider).each(function (i) {

                    // add current active slide height to our active slides array
                    activeSlides[i] = $(this).outerHeight();

                });

                // for each of the active slides heights
                activeSlides.forEach(function (item) {

                    // if current active slide height is greater than tallest slide height
                    if (item > tallestSlide) {

                        // override tallest slide height to current active slide height
                        tallestSlide = item;

                    }

                });

                // set the current slider slick list height to current active tallest slide height
                $('.slick-list', slider).height(tallestSlide);

            }, 10);

        },

        magnificPopup: function () {
            var yPopup = $(".dowp-popup-video");

            if (yPopup.length) {
                yPopup.magnificPopup({
                    disableOn: 700,
                    type: 'iframe',
                    mainClass: 'mfp-fade',
                    removalDelay: 160,
                    preloader: false,
                    fixedContentPos: false
                });
            }
        },


        wow: function () {
            var wow = new WOW({
                boxClass: 'wow',
                animateClass: 'animated',
                offset: 0,
                mobile: false,
                live: true,
                scrollContainer: null,
            });
            wow.init();
        },

        // Ajax search 1
        AjaxSearch: function () {
            if ($(".dowp-hero-section-search").length) {
                $(".dowp-hero-section-search").focusin(function () {
                    $('body').addClass('dowp-search-active');
                    $(this).css('z-index', '100')
                });
                $(".dowp-hero-section-search").focusout(function () {
                    $('body').removeClass('dowp-search-active');
                    $(this).attr('style', '')
                });
            }
            //nice-select
            if ($(".dowp-search-box-form").length) {
                $('select').niceSelect();
            }
            // Search ajax
            if ($("#dowp_datafetch").length) {
                $('#searchInput').on('keyup', function () {
                    fetchResults();
                });
                $(document).on('neuzin_search_input_change', function () {
                    fetchResults();
                    $('#searchInput').focus();
                });

                function fetchResults() {
                    var keyword = $('#searchInput').val();
                    var meta = $('#categories').val();
                    var searchkey = $('.dowp-addon-search .keyword a').val();
                    var searchTerm = $('#searchInput').val();
                    $('#cleanText').on('click', function () {
                        $('#searchInput').val('');
                        $('.dowp-search-box-container').removeClass('dowp-search-container');
                    });
                    if (searchTerm.length > 0) {
                        $('.dowp-search-box-container').addClass('dowp-search-container');

                    } else {
                        $('.dowp-search-box-container').removeClass('dowp-search-container');
                    }

                    if (keyword.length < 3) {
                        $('#dowp_datafetch').html("<span class='letters'>Minimum 3 Latters</span>");
                        return;
                    }
                    $.ajax({
                        url: RawObj.ajaxURL,
                        type: 'post',
                        data: {
                            action: 'dowp_data_fetch',
                            security: RawObj.neuzinNonce,
                            keyword: keyword,
                            meta: meta,
                            searchkey: searchkey,
                        },
                        success: function (data) {
                            $('#dowp_datafetch').html(data);
                        }
                    });
                }

                //Search Keyword
                $(".dowp-addon-search .keyword").on("click", function () {
                    var keyword = $(this).text();
                    $('.dowp-input-wrap #searchInput').val(keyword);
                    $(document).trigger('neuzin_search_input_change');
                });

            }

            $('form.dowp-search-box-form').on('submit', function (e) {
                e.preventDefault();
                var $form = $(this);
                var catLink = $form.find('select[name=categories]').val();
                var searchValue = $form.find('input.search-box-input').val();
                if (catLink) {
                    var newUrl = new URL(catLink);
                    if (searchValue) {
                        newUrl.searchParams.set('s', searchValue);
                    }
                    window.location = newUrl.toString();
                } else {
                    if (searchValue) {
                        $form[0].submit();
                    }
                }
            })
        },

        menuOffset: function () {
            $(".dropdown-menu > li").each(function () {
                var $this = $(this),
                    $win = $(window);

                if ($this.offset().left + ($this.width() + 30) > $win.width() + $win.scrollLeft() - $this.width()) {
                    $this.addClass("dropdown-inverse");
                } else if ($this.offset().left < ($this.width() + 30)) {
                    $this.addClass("dropdown-inverse-left");
                } else {
                    $this.removeClass("dropdown-inverse");
                }
            });
        },

        masonary: function () {
            var gridIsoContainer = $(".dowp-masonry-grid");
            if (gridIsoContainer.length) {
                var imageGallerIso = gridIsoContainer.imagesLoaded(function () {
                    imageGallerIso.masonry({
                        "columnWidth": ".dowp-post-card"
                    });
                });
            }
        },


        Isotope: function () {
            if (typeof $.fn.isotope == 'function') {
                var $parent = $('.dowp-isotope-wrapper'),
                    $isotope;
                var blogGallerIso = $(".dowp-isotope-content", $parent).imagesLoaded(function () {
                    $isotope = $(".dowp-isotope-content", $parent).isotope({
                        filter: "*",
                        transitionDuration: "1s",
                        hiddenStyle: {
                            opacity: 0,
                            transform: "scale(0.001)"
                        },
                        visibleStyle: {
                            transform: "scale(1)",
                            opacity: 1
                        }
                    });
                    $('.dowp-isotope-tab a').on('click', function () {
                        var $parent = $(this).closest('.dowp-isotope-wrapper'),
                            selector = $(this).attr('data-filter');
                        $parent.find('.dowp-isotope-tab .current').removeClass('current');
                        $(this).addClass('current');
                        $isotope.isotope({
                            filter: selector
                        });

                        return false;
                    });

                    $(".hide-all .dowp-isotope-tab a").first().trigger('click');
                });
            }
        },

        readyFunctionality: function () {
            const siteHeader = $('.site-header');
            const adminBar = $('#wpadminbar');
            const paddingTop = siteHeader.height() + 30 + adminBar.height();

            const headerHeight = $('.site-header').outerHeight();
            const topbarHeight = $('.dowp-topbar').outerHeight() || 0;

            // Set CSS variables on the body
            $('body').css({
                '--header-height': `${headerHeight}px`,
                '--topbar-height': `${topbarHeight}px`
            });
            $('.has-trheader .neuzin-breadcrumb-wrapper').css({'paddingTop': paddingTop + 'px', 'opacity': 1})
            $('.has-trheader.no-banner .content-area').css({'paddingTop': (paddingTop + 20) + 'px', 'opacity': 1})
        },

        menuDrawerOpen: function (offCanvas) {
            offCanvas.menuBar.on('click', e => {
                e.preventDefault();
                offCanvas.menuBar.toggleClass('is-open')
                offCanvas.drawer.toggleClass('is-open');
                e.stopPropagation()
            });

            $(document).on('click', e => {
                if (!$(e.target).closest(offCanvas.drawerClass).length) {
                    offCanvas.drawer.removeClass('is-open');
                    offCanvas.menuBar.removeClass('is-open')
                }
            });
        },

        offcanvasMenuToggle: function (offCanvas) {
            offCanvas.drawer.each(function () {
                const caret = $(this).find('.caret');
                caret.on('click', function (e) {
                    e.preventDefault();
                    $(this).closest('li').toggleClass('is-open');
                    $(this).parent().next().slideToggle(300);
                })
            })
        },

        headerSearchOpen: function () {
            $('a[href="#header-search"]').on("click", function (event) {
                event.preventDefault();
                $("#header-search").addClass("open");
                $('#header-search > form > input[type="search"]').focus();
            });

            $("#header-search, #header-search button.close").on("click keyup", function (event) {
                if (
                    event.target === this ||
                    event.target.className === "close" ||
                    event.keyCode === 27
                ) {
                    $(this).removeClass("open");
                }
            });
        },

        backToTop: function () {
            /* Scroll to top */
            $('.scrollToTop').on('click', function () {
                $('html, body').animate({scrollTop: 0}, 800);
                return false;
            });
        },

        /* windrow back to top scroll */
        backTopTopScroll: function () {
            if ($(window).scrollTop() > 100) {
                $('.scrollToTop').addClass('show');
            } else {
                $('.scrollToTop').removeClass('show');
            }
        },

        /* Counter */
        counterUp: function () {
            const counterContainer = $('.counter');
            if (counterContainer.length) {
                counterContainer.counterUp({
                    delay: counterContainer.data('dowpsteps'),
                    time: counterContainer.data('dowpspeed')
                });
            }
        },

        /* Pricing Switch */
        pricingTab: function () {
            $(".pricing-switch-container").on("click", function () {
                let $this = $(this);
                let $wrapper = $this.closest('.dowp-pricing-tab');
                $wrapper.find(".pricing-switch")
                    .parents(".price-switch-box")
                    .toggleClass("price-switch-box--active");
                $wrapper.find(".pricing-switch").toggleClass("pricing-switch-active");
                $wrapper.find(".price-box").toggleClass("price-box-show price-box-hide");
            });
        },

        //mouse-parallax
        parallaxMouse: function () {
            const parallaxWrapper = $(".dowp-image-parallax");
            if (parallaxWrapper.length) {
                const parallaxInstances = [];
                $('.dowp-mouse-parallax').each(function (index) {
                    var $this = $(this);
                    $this.attr('id', "dowp-parallax-instance-" + index);
                    if ($(window).width() > 1199) {
                        parallaxInstances[index] = new Parallax($("#dowp-parallax-instance-" + index).get(0), {});
                    }
                });
            }
        },

        /* preloader */
        preLoader: function () {
            $('#preloader').fadeOut('slow', function () {
                $(this).remove();
            });
        },

        // with skill bar
        ProgressBar: function () {
            let counter = true;
            $(".counter-appear").appear();
            $(".counter-appear").on("appear", function () {
                if (counter) {
                    // with skill bar
                    $(".skill-per").each(function () {
                        let $this = $(this);
                        let per = $this.attr("data-per");
                        $this.css("width", per + "%");
                        $({animatedValue: 0}).animate(
                            {animatedValue: per},
                            {
                                duration: 500,
                                step: function () {
                                    $this.attr("data-per", Math.floor(this.animatedValue) + "%");
                                },
                                complete: function () {
                                    $this.attr("data-per", Math.floor(this.animatedValue) + "%");
                                },
                            }
                        );
                    });
                    counter = false;
                }
            });
        },

        /* windrow scroll animation */
        hasAnimation: function () {
            if (!!window.IntersectionObserver) {
                let observer = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add("active-animation");
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    rootMargin: "0px 0px -100px 0px"
                });
                document.querySelectorAll('.has-animation').forEach(block => {
                    observer.observe(block)
                });
            } else {
                document.querySelectorAll('.has-animation').forEach(block => {
                    block.classList.remove('has-animation')
                });
            }
        },

    };

    $(document).ready(function (e) {
        RawAddons._init();
    });

    $(document).on('load', () => {
        RawAddons.menuOffset();
    })

    $(window).on('scroll', (event) => {
        RawAddons.headerSticky(event);
        RawAddons.backTopTopScroll(event);
    });

    $(window).on('resize', () => {
        RawAddons.menuOffset();
    });

    $(window).on('elementor/frontend/init', () => {

        if (elementorFrontend.isEditMode()) {
            //For all widgets
            elementorFrontend.hooks.addAction('frontend/element_ready/widget', () => {
                    RawAddons._init();
            });


        }

    });

    window.RawAddons = RawAddons;

})(jQuery);
