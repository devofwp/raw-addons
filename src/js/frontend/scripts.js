;(function ($) {

    'use strict';

    $('a[href=\\#]').on('click', function (e) {
        e.preventDefault();
    })

    var RawAddons = {

        _init: function () {

            RawAddons.ajaxFilter();
            RawAddons.newsTicker();
            // RawAddons.readyFunctionality();
            RawAddons.slickSlider(); //TODO:Ok
            RawAddons.magnificPopup(); //TODO:Ok
            // RawAddons.headerSticky();
            // RawAddons.menuDrawerOpen(offCanvas);
            // RawAddons.offcanvasMenuToggle(offCanvas);
            // RawAddons.headerSearchOpen();
            // RawAddons.backToTop();
            RawAddons.counterUp();
            RawAddons.pricingTab();
            RawAddons.parallaxMouse();
            RawAddons.preLoader();
            RawAddons.ProgressBar();
            // RawAddons.menuOffset();
            // RawAddons.AjaxSearch();
            // RawAddons.wow();
            // RawAddons.hasAnimation();
            RawAddons.masonary();
            RawAddons.Isotope();
            RawAddons.documentReady();
            RawAddons.button();
            RawAddons.enllax();
            RawAddons.filterMenuUpdate(true, true);
        },

        filterMenuUpdate: function (shrink = true, checkResize = false) {

            var wrapper = $(".ajax-filter-wrapper");
            var mainTitle = wrapper.find(".main-title");
            var navWrap = wrapper.find(".rawadd-ajax-filter-tab");
            var dropDown = wrapper.find("#filter-drowdown");

            var wrapperWidth = wrapper.innerWidth();
            var navWrapWidth = navWrap.innerWidth();

            var $itemMoveToDropdown = navWrap.find("a").first();
            var $itemMoveToNav = dropDown.find("a").first();


            navWrap.css({'opacity': 1});

            var wrapperAvalableWidth = wrapperWidth - mainTitle.innerWidth();

            if (dropDown.children().length > 0) {
                navWrap.addClass("has-dropdown-items");
            } else {
                navWrap.removeClass("has-dropdown-items");
            }

            var extraSpace = 20;
            if (!shrink) {
                extraSpace = dropDown.find("a").first().innerWidth() + 10;
            }

            var shouldResize = true;

            if (wrapperAvalableWidth <= navWrapWidth + extraSpace) {
                if (shrink) {
                    dropDown.append($itemMoveToDropdown);
                    navWrap.trigger('change')
                    var navUpdatedWidth = wrapper.find(".rawadd-ajax-filter-tab").innerWidth() + extraSpace;
                    if (wrapperAvalableWidth <= navUpdatedWidth) {
                        $(window).trigger('resize');
                    }
                }
            } else {
                console.log('else condition')
                shouldResize = false;
                if (!shrink) {
                    navWrap.prepend($itemMoveToNav);
                }
            }

        },

        enllax: function () {
            $('.rawadd-parallax-bg-yes').enllax();
        },

        button: function () {
            const $rippleBtn = $("#ripple");
            let $ripples = $("<span></span>");
            let clearTimeoutId;

// If you want this effect on a click event instead of mouseover, replace "mouseover" with "click"
            $rippleBtn.on("mouseover", function (e) {
                let x = e.clientX - $(this).offset().left;
                let y = e.clientY - $(this).offset().top;

                $ripples.css({
                    position: "absolute",
                    left: x + "px",
                    top: y + "px",
                });

                $(this).append($ripples);

                clearTimeoutId = setTimeout(() => {
                    $ripples.remove();
                }, 1000);
            });

            $rippleBtn.on("mouseout", function () {
                clearTimeout(clearTimeoutId);
                $ripples.remove();
            });

        },

        newsTicker: function () {
            $('.rawadd-newsticker').each(function (e) {
                var element = $(this);
                element.css('opacity','1')
                var data = element.data('newsticker');
                if ($.fn.breakingNews) {
                    element.breakingNews(data);
                }
            });
        },

        ajaxFilter: function () {
            $('.rawadd-post-ajax-filter').each(function () {
                var container = $(this),
                    ajaxFilterItemWrap = container.find('.rawadd-ajax-filter-tab'),
                    ajaxFilterItem = container.find('.rawadd-ajax-filter-tab a'),
                    previous = container.find('.filter-previous'),
                    next = container.find('.filter-next'),
                    articleWrapper = container.find('.rawadd-article-wrap'),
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

            data.action = 'rawadd_ajax_filter';
            data.nonce = RawObj.neuzinNonce;

            console.log(RawObj.ajaxURL)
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
                    articleWrapper.find('.blog-post-card').not('.animate-up').each(function () {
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

        },
        headerSticky: function () {

            if ($('body').hasClass('has-sticky-header')) {

                var stickyPlaceHolder = $("#rawadd-sticky-placeholder");
                var mainMenu = $(".main-header-section");
                var menuParent = mainMenu.closest('.site-header');
                var menuHeight = mainMenu.outerHeight() || 0;
                var headerTopbar = $('.rawadd-topbar').outerHeight() || 0;
                var targrtScroll = headerTopbar + menuHeight;

                if ($('body').hasClass('rawadd-header-2')) {
                    targrtScroll = $(window).height() - menuHeight;
                }

                // Main Menu
                if ($(window).scrollTop() > targrtScroll) {
                    menuParent.addClass('rawadd-sticky');
                    stickyPlaceHolder.height(menuHeight);
                } else {
                    menuParent.removeClass('rawadd-sticky');
                    stickyPlaceHolder.height(0);

                }

                //Mobile Menu
                var mobileMenu = $("#meanmenu");
                var mobileTopHeight = $('#mobile-menu-sticky-placeholder');

                if ($(window).scrollTop() > mobileMenu.outerHeight() + headerTopbar) {
                    mobileMenu.addClass('rawadd-sticky');
                    mobileTopHeight.height(mobileMenu.outerHeight());
                } else {
                    mobileMenu.removeClass('rawadd-sticky');
                    mobileTopHeight.height(0);
                }
            }
        },

        slickSlider: function () {

            $('.rawadd-news-ticker-wrapper').each(function () {
                var labelWidth = $(this).find('.label').outerWidth();
                if (RawAddObj.isRtl) {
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
                console.log(slickData)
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
            var activeSlides = [];
            var tallestSlide = 0;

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
            var rawaddPopup = $(".rawadd-popup-video");

            if (rawaddPopup.length) {
                rawaddPopup.magnificPopup({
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

        //Old Style
        // masonary: function () {
        //     if (typeof $.fn.masonry === 'function') {
        //         var gridIsoContainer = $(".rawadd-masonry-grid");
        //         if (gridIsoContainer.length) {
        //             var imageGallerIso = gridIsoContainer.imagesLoaded(function () {
        //                 imageGallerIso.masonry({
        //                     "columnWidth": ".blog-post-card"
        //                 });
        //             });
        //         }
        //     }
        // },

        masonary: function () {
            if (typeof $.fn.masonry === 'function') {
                var masonryGrid = $('.rawadd-masonry-grid').masonry({
                    itemSelector: '.blog-post-card',
                    columnWidth: '.blog-post-card',
                    percentPosition: true
                });

                // Trigger layout after images load
                masonryGrid.imagesLoaded().progress(function () {
                    masonryGrid.masonry('layout');
                });
            }
        },

        Isotope: function () {
            if (typeof $.fn.isotope == 'function') {
                var $parent = $('.rawadd-isotope-wrapper'),
                    $isotope;
                var blogGallerIso = $(".rawadd-isotope-content", $parent).imagesLoaded(function () {
                    $isotope = $(".rawadd-isotope-content", $parent).isotope({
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
                    $('.rawadd-isotope-tab a').on('click', function () {
                        var $parent = $(this).closest('.rawadd-isotope-wrapper'),
                            selector = $(this).attr('data-filter');
                        $parent.find('.rawadd-isotope-tab .current').removeClass('current');
                        $(this).addClass('current');
                        $isotope.isotope({
                            filter: selector
                        });

                        return false;
                    });

                    $(".hide-all .rawadd-isotope-tab a").first().trigger('click');
                });
            }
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
            var counterContainer = $('.rawadd-counter-trigger');
            if (counterContainer.length) {
                counterContainer.counterUp({
                    delay: counterContainer.data('rawaddsteps'),
                    time: counterContainer.data('rawaddspeed')
                });
            }
        },

        /* Pricing Switch */
        pricingTab: function () {
            $(".pricing-switch-container").on("click", function () {
                var $this = $(this);
                var $wrapper = $this.closest('.rawadd-pricing-tab');
                $wrapper.find(".pricing-switch")
                    .parents(".price-switch-box")
                    .toggleClass("price-switch-box--active");
                $wrapper.find(".pricing-switch").toggleClass("pricing-switch-active");
                $wrapper.find(".price-box").toggleClass("price-box-show price-box-hide");
            });
        },

        //mouse-parallax
        parallaxMouse: function () {
            var parallaxWrapper = $(".rawadd-image-parallax");
            if (parallaxWrapper.length) {
                var parallaxInstances = [];
                $('.rawadd-mouse-parallax').each(function (index) {
                    var $this = $(this);
                    $this.attr('id', "rawadd-parallax-instance-" + index);
                    if ($(window).width() > 1199) {
                        parallaxInstances[index] = new Parallax($("#rawadd-parallax-instance-" + index).get(0), {});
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
            var counter = true;
            $(".counter-appear").appear();
            $(".counter-appear").on("appear", function () {
                if (counter) {
                    // with skill bar
                    $(".skill-per").each(function () {
                        var $this = $(this);
                        var per = $this.attr("data-per");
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


    };

    $(document).ready(function (e) {
        RawAddons._init();
    });

    $(document).on('load', () => {
        RawAddons.menuOffset();
        RawAddons.filterMenuUpdate(true, true);
    })

    $(window).on('scroll', (event) => {
        RawAddons.headerSticky(event);
        RawAddons.backTopTopScroll(event);
    });
    var previousWidth = window.innerWidth;
    $(window).on('resize', () => {
        RawAddons.menuOffset();


        const currentWidth = window.innerWidth;

        if (currentWidth < previousWidth) {
            RawAddons.filterMenuUpdate();
        } else if (currentWidth > previousWidth) {
            RawAddons.filterMenuUpdate(false);

        }

        // Update the previous width
        previousWidth = currentWidth;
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
