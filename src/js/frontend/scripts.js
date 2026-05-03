;(function ($) {

    'use strict';

    $('a[href=\\#]').on('click', function (e) {
        e.preventDefault();
    })

    var TLPFoodMenu = {

        _init: function () {
            TLPFoodMenu.ajaxFilter();
            TLPFoodMenu.newsTicker();
            TLPFoodMenu.slickSlider(); //TODO:Ok
            TLPFoodMenu.magnificPopup(); //TODO:Ok
            TLPFoodMenu.slider();
            TLPFoodMenu.counterUp();
            TLPFoodMenu.pricingTab();
            TLPFoodMenu.parallaxMouse();
            TLPFoodMenu.preLoader();
            TLPFoodMenu.ProgressBar();
            TLPFoodMenu.masonary();
            TLPFoodMenu.isotope();
            TLPFoodMenu.documentReady();
            TLPFoodMenu.button();
            TLPFoodMenu.enllax();
            TLPFoodMenu.filterMenuUpdate(true, true);

            TLPFoodMenu.video();
            TLPFoodMenu.particles();
            TLPFoodMenu.imageHover();
        },

        imageHover: function () {

            var hoverImgWrap = $('.img-hover-blur-move');

            if (hoverImgWrap.length) {
                var articalWrap = hoverImgWrap.find('article');
                articalWrap.each(function () {
                    var $img = $(this).find('.post-thumbnail img').first();
                    if ($img.length) {
                        var $clonedImg = $img.clone().addClass('clone-animated-img');
                        $img.after($clonedImg); // insert after original image
                        $img.addClass('main-animated-img')
                    }
                });
            }

        },


        particles: function () {
            $('.foodmenu-particals-js').each(function () {
                var id = $(this).attr('id');
                var settings = $(this).data('particals-setting');
                if (id) {
                    particlesJS(id, settings);
                }
            });
        },

        video: function () {


            // Check if videos are loading properly
            // const iframes = document.querySelectorAll('.foodmenu-bg-video');
            // iframes.forEach(iframe => {
            //     console.log(iframe)
            //     // Add a load event listener to check if iframe loaded
            //     iframe.addEventListener('load', function() {
            //         console.log('Video iframe loaded successfully');
            //         // If loaded, we can hide the fallback
            //         const fallback = this.closest('.video-container').querySelector('.fallback-background');
            //         if (fallback) {
            //             fallback.style.opacity = '0';
            //         }
            //     });
            //
            //     // Add an error event listener
            //     iframe.addEventListener('error', function() {
            //         console.log('Video iframe failed to load');
            //         // Keep the fallback visible if there's an error
            //     });
            // });


        },

        filterMenuUpdate: function (shrink = true, checkResize = false) {

            console.log('asdfasdf')
            var wrapper = $(".ajax-filter-wrapper");
            var mainTitle = wrapper.find(".main-title");
            var navWrap = wrapper.find(".foodmenu-ajax-filter-tab");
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
                    var navUpdatedWidth = wrapper.find(".foodmenu-ajax-filter-tab").innerWidth() + extraSpace;
                    if (wrapperAvalableWidth <= navUpdatedWidth) {
                        $(window).trigger('resize');
                    }
                }
            } else {
                shouldResize = false;
                if (!shrink) {
                    navWrap.prepend($itemMoveToNav);
                }
            }

        },

        enllax: function () {
            console.log($.fn)
            if ($.fn.enllax) {
                $('.foodmenu-parallax-bg-yes').enllax();
            }
        },

        button: function () {
            const $rippleBtn = $(".foodmenu-btn-ripple .foodmenu-btn");
            let $ripples = $("<span class='ripple'></span>");
            let clearTimeoutId;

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
            $('.foodmenu-newsticker').each(function (e) {
                var element = $(this);
                element.css('opacity', '1')
                var data = element.data('newsticker');
                if ($.fn.breakingNews) {
                    element.breakingNews(data);
                }
            });
        },

        ajaxFilter: function () {
            $('.foodmenu-post-ajax-filter').each(function () {
                var container = $(this),
                    ajaxFilterItemWrap = container.find('.foodmenu-ajax-filter-tab'),
                    ajaxFilterItem = container.find('.foodmenu-ajax-filter-tab a'),
                    previous = container.find('.filter-previous'),
                    next = container.find('.filter-next'),
                    articleWrapper = container.find('.foodmenu-article-wrap'),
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
                    TLPFoodMenu.ajaxFunc(data, articleWrapper, mode)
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
                    TLPFoodMenu.ajaxFunc(data, articleWrapper, mode)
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
                    TLPFoodMenu.ajaxFunc(data, articleWrapper)
                })
            })
        },

        ajaxFunc: function (data, articleWrapper, mode = '') {

            data.action = 'foodmenu_ajax_filter';
            data.nonce = RawObj.listpressNonce;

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

        slickSlider: function () {

            $('.foodmenu-news-ticker-wrapper').each(function () {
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

                if (typeof $.fn.slick == 'function') {
                    if (slickData.adaptiveHeight) {
                        slickSlider = slickElement.on('init', function (slick) {
                            TLPFoodMenu.multiSlideAdaptiveHeight(this);
                        }).on('beforeChange', function (slick, currentSlide, nextSlide) {
                            TLPFoodMenu.multiSlideAdaptiveHeight(this);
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
            var foodmenuPopup = $(".foodmenu-popup-video");

            if (foodmenuPopup.length) {
                foodmenuPopup.magnificPopup({
                    disableOn: 700,
                    type: 'iframe',
                    mainClass: 'mfp-fade',
                    removalDelay: 160,
                    preloader: false,
                    fixedContentPos: false
                });
            }
        },

        masonary: function () {
            if (typeof $.fn.masonry === 'function') {
                var masonryGrid = $('.foodmenu-masonry-grid').masonry({
                    itemSelector: '.masonry-item',
                    columnWidth: '.masonry-item',
                    percentPosition: true
                });

                // Trigger layout after images load
                masonryGrid.imagesLoaded().progress(function () {
                    masonryGrid.masonry('layout');
                });
            }
        },

        isotope: function () {
            if (typeof $.fn.isotope == 'function') {
                var $parent = $('.foodmenu-isotope-wrapper'),
                    $isotope;
                var blogGallerIso = $(".foodmenu-isotope-content", $parent).imagesLoaded(function () {
                    $isotope = $(".foodmenu-isotope-content", $parent).isotope({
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
                    $('.foodmenu-isotope-tab a').on('click', function () {
                        var $parent = $(this).closest('.foodmenu-isotope-wrapper'),
                            selector = $(this).attr('data-filter');
                        $parent.find('.foodmenu-isotope-tab .current').removeClass('current');
                        $(this).addClass('current');
                        $isotope.isotope({
                            filter: selector
                        });

                        return false;
                    });

                    $(".hide-all .foodmenu-isotope-tab a").first().trigger('click');
                });
            }
        },


        slider: function () {
            var foodmenuSliderEl = $('.foodmenu-main-slider-wrapper');
            if (!foodmenuSliderEl.length) {
                return;
            }
            foodmenuSliderEl.each(function () {
                var swiperElement = $(this).find('.foodmenu-swiper-slider');
                var galleryElement = $(this).find('.foodmenu-swiper-gallery');
                var hasGallery = galleryElement.length;
                var swiperConfig = swiperElement.data('options');
                var galleryConfig = hasGallery ? galleryElement.data('options') : null;

                var $pagination = swiperElement.find('.swiper-pagination')[0];
                var $next = swiperElement.find('.elementor-swiper-button-next')[0];
                var $prev = swiperElement.find('.elementor-swiper-button-prev')[0];

                setTimeout(() => {

                    //Current item modify for animations
                    function currentItemModify() {
                        var swiper = this;

                        setTimeout(function () {
                            swiper.$el.addClass('raw-swiper-init')
                            // Ensure we remove the 'animated' class from all slides first
                            $(swiper.slides).each(function () {
                                var $slide = $(this);
                                var $animationTargets = $slide.find('.has-animation');

                                $animationTargets.each(function () {
                                    var $el = $(this);
                                    var animationName = $el.data('animation');

                                    if ($slide.hasClass('swiper-slide-active')) {
                                        $el.addClass('animated ' + animationName);
                                    } else {
                                        $el.removeClass('animated ' + animationName);
                                    }
                                });
                            });

                        }, 200)
                    }

                    swiperConfig.pagination = {
                        el: $pagination,
                        clickable: true,
                        type: 'bullets',
                    }
                    swiperConfig.navigation = {
                        nextEl: $next,
                        prevEl: $prev,
                    }
                    swiperConfig.on = {
                        init: currentItemModify,          // Do on init
                        slideChange: currentItemModify    // Do on slide change
                    }

                    var RawAddSwiper = null;
                    var RawAddGallery = null;

                    /*if ('undefined' === typeof Swiper) {
                        var asyncSwiper = elementorFrontend.utils.swiper;
                        new asyncSwiper(swiperElement[0], swiperConfig).then((newSwiperInstance) => {
                            RawAddSwiper = newSwiperInstance;
                            RawAddGallery = newSwiperInstance;
                        })
                    } else {
                        RawAddGallery = new Swiper(galleryElement[0], galleryConfig);
                        RawAddSwiper = new Swiper(swiperElement[0], swiperConfig);
                    }
*/

                    console.log(hasGallery)

                    if (typeof Swiper === 'undefined') {
                        const asyncSwiper = elementorFrontend.utils.swiper;

                        if (hasGallery) {
                            console.log('111111')
                            Promise.all([
                                new asyncSwiper(galleryElement[0], galleryConfig),
                                new asyncSwiper(swiperElement[0], swiperConfig)
                            ]).then(([galleryInstance, swiperInstance]) => {
                                RawAddGallery = galleryInstance;
                                RawAddSwiper = swiperInstance;

                                // Synchronize both sliders
                                RawAddSwiper.controller.control = RawAddGallery;
                                RawAddGallery.controller.control = RawAddSwiper;
                            });
                        } else {
                            new asyncSwiper(swiperElement[0], swiperConfig).then((swiperInstance) => {
                                RawAddSwiper = swiperInstance;
                            })
                        }
                    } else {
                        if (hasGallery) {
                            RawAddGallery = new Swiper(galleryElement[0], galleryConfig);
                            RawAddSwiper = new Swiper(swiperElement[0], swiperConfig);

                            RawAddSwiper.controller.control = RawAddGallery;
                            RawAddGallery.controller.control = RawAddSwiper;
                        } else {
                            RawAddSwiper = new Swiper(swiperElement[0], swiperConfig);
                        }
                    }


                }, 0);
            });
        },


        /* Counter */
        counterUp: function () {
            var counterContainer = $('.foodmenu-counter-trigger');
            if (counterContainer.length) {
                counterContainer.counterUp({
                    delay: counterContainer.data('foodmenusteps'),
                    time: counterContainer.data('foodmenuspeed')
                });
            }
        },

        /* Pricing Switch */
        pricingTab: function () {
            $(".pricing-switch-container").on("click", function () {
                var $this = $(this);
                var $wrapper = $this.closest('.foodmenu-pricing-tab');
                $wrapper.find(".pricing-switch")
                    .parents(".price-switch-box")
                    .toggleClass("price-switch-box--active");
                $wrapper.find(".pricing-switch").toggleClass("pricing-switch-active");
                $wrapper.find(".price-box").toggleClass("price-box-show price-box-hide");
            });
        },

        //mouse-parallax
        parallaxMouse: function () {
            var parallaxWrapper = $(".foodmenu-image-parallax");
            if (parallaxWrapper.length) {
                var parallaxInstances = [];
                $('.foodmenu-mouse-parallax').each(function (index) {
                    var $this = $(this);
                    $this.attr('id', "foodmenu-parallax-instance-" + index);
                    if ($(window).width() > 1199) {
                        parallaxInstances[index] = new Parallax($("#foodmenu-parallax-instance-" + index).get(0), {});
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
            // $(".counter-appear").appear();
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
        TLPFoodMenu._init();
    });

    $(document).on('load', () => {
        TLPFoodMenu.filterMenuUpdate(true, true);
    })

    $(window).on('scroll', (event) => {

    });
    var previousWidth = window.innerWidth;
    $(window).on('resize', () => {
        const currentWidth = window.innerWidth;

        if (currentWidth < previousWidth) {
            TLPFoodMenu.filterMenuUpdate();
        } else if (currentWidth > previousWidth) {
            TLPFoodMenu.filterMenuUpdate(false);

        }
        // Update the previous width
        previousWidth = currentWidth;
    });


    $(window).on('elementor/frontend/init', () => {

        if (elementorFrontend.isEditMode()) {
            //For all widgets
            elementorFrontend.hooks.addAction('frontend/element_ready/widget', () => {
                TLPFoodMenu._init();
            });

        }

    });

    window.TLPFoodMenu = TLPFoodMenu;

})(jQuery);
