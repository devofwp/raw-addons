;(function ($) {

    'use strict';

    $('a[href=\\#]').on('click', function (e) {
        e.preventDefault();
    })

    var RawAddons = {

        _init: function () {
            RawAddons.ajaxFilter();
            RawAddons.newsTicker();
            RawAddons.slickSlider(); //TODO:Ok
            RawAddons.magnificPopup(); //TODO:Ok
            RawAddons.slider();
            RawAddons.counterUp();
            RawAddons.pricingTab();
            RawAddons.parallaxMouse();
            RawAddons.preLoader();
            RawAddons.ProgressBar();
            RawAddons.masonary();
            RawAddons.isotope();
            RawAddons.documentReady();
            RawAddons.button();
            RawAddons.enllax();
            RawAddons.filterMenuUpdate(true, true);

            RawAddons.video();
            RawAddons.particles();
            RawAddons.imageHover();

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


            $('.rawadd-particals-js').each(function () {
                var id = $(this).attr('id');
                var settings = $(this).data('particals-setting');
                if (id) {
                    particlesJS(id, settings);
                }
            });

            // document.querySelectorAll('.rawadd-particals-js').forEach(function(el) {
            //
            //     particlesJS(el.id, { /* config object */ });
            // });


            /* particlesJS('particles-js',
                 {
                     "particles": {
                         "number": {
                             "value": 80,
                             "density": {
                                 "enable": true,
                                 "value_area": 800
                             }
                         },
                         "color": {
                             "value": "#ffffff"
                         },
                         "shape": {
                             "type": "circle",
                             "stroke": {
                                 "width": 0,
                                 "color": "#000000"
                             },
                             "polygon": {
                                 "nb_sides": 5
                             },
                             "image": {
                                 "src": "img/github.svg",
                                 "width": 100,
                                 "height": 100
                             }
                         },
                         "opacity": {
                             "value": 0.5,
                             "random": false,
                             "anim": {
                                 "enable": false,
                                 "speed": 1,
                                 "opacity_min": 0.1,
                                 "sync": false
                             }
                         },
                         "size": {
                             "value": 5,
                             "random": true,
                             "anim": {
                                 "enable": false,
                                 "speed": 40,
                                 "size_min": 0.1,
                                 "sync": false
                             }
                         },
                         "line_linked": {
                             "enable": true,
                             "distance": 150,
                             "color": "#ffffff",
                             "opacity": 0.4,
                             "width": 1
                         },
                         "move": {
                             "enable": true,
                             "speed": 6,
                             "direction": "none",
                             "random": false,
                             "straight": false,
                             "out_mode": "out",
                             "attract": {
                                 "enable": false,
                                 "rotateX": 600,
                                 "rotateY": 1200
                             }
                         }
                     },
                     "interactivity": {
                         "detect_on": "canvas",
                         "events": {
                             "onhover": {
                                 "enable": true,
                                 "mode": "repulse"
                             },
                             "onclick": {
                                 "enable": true,
                                 "mode": "push"
                             },
                             "resize": true
                         },
                         "modes": {
                             "grab": {
                                 "distance": 400,
                                 "line_linked": {
                                     "opacity": 1
                                 }
                             },
                             "bubble": {
                                 "distance": 400,
                                 "size": 40,
                                 "duration": 2,
                                 "opacity": 8,
                                 "speed": 3
                             },
                             "repulse": {
                                 "distance": 200
                             },
                             "push": {
                                 "particles_nb": 4
                             },
                             "remove": {
                                 "particles_nb": 2
                             }
                         }
                     },
                     "retina_detect": true,
                     "config_demo": {
                         "hide_card": false,
                         "background_color": "#b61924",
                         "background_image": "",
                         "background_position": "50% 50%",
                         "background_repeat": "no-repeat",
                         "background_size": "cover"
                     }
                 }
             );*/
        },

        video: function () {


            // Check if videos are loading properly
            // const iframes = document.querySelectorAll('.rawadd-bg-video');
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
            const $rippleBtn = $(".rawadd-btn-ripple .rawadd-btn");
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
            $('.rawadd-newsticker').each(function (e) {
                var element = $(this);
                element.css('opacity', '1')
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

        isotope: function () {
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


        slider: function () {
            var raaddSliderEl = $('.rawadd-main-slider-wrapper');
            if (!raaddSliderEl.length) {
                return;
            }
            raaddSliderEl.each(function () {
                var swiperElement = $(this).find('.rawadd-swiper-slider');
                var galleryElement = $(this).find('.rawadd-swiper-gallery');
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

                        }, 100)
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
                            RawAddSwiper  = new Swiper(swiperElement[0], swiperConfig);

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
        RawAddons._init();
    });

    $(document).on('load', () => {
        RawAddons.filterMenuUpdate(true, true);
    })

    $(window).on('scroll', (event) => {

    });
    var previousWidth = window.innerWidth;
    $(window).on('resize', () => {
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
                console.log('adsfasdfasdf')
            });


        }

    });

    window.RawAddons = RawAddons;

})(jQuery);
