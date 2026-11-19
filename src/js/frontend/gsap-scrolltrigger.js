;(function ($) {
    'use strict';

    var RawAddonsGSAP = {

        _init: function () {
            if (typeof gsap === 'undefined') {
                return;
            }

            gsap.registerPlugin(ScrollTrigger);

            RawAddonsGSAP.scrollReveal();
            RawAddonsGSAP.animatedHeading();
            RawAddonsGSAP.parallaxImage();
            RawAddonsGSAP.imageReveal();
            RawAddonsGSAP.horizontalScroll();
            RawAddonsGSAP.animatedCounter();
            RawAddonsGSAP.beforeAfter();
            RawAddonsGSAP.svgDrawing();
        },

        /**
         * Get animation from/to props based on animation type
         */
        getAnimationProps: function (type) {
            var animations = {
                'fade-up':     { from: { opacity: 0, y: 60 },     to: { opacity: 1, y: 0 } },
                'fade-down':   { from: { opacity: 0, y: -60 },    to: { opacity: 1, y: 0 } },
                'fade-left':   { from: { opacity: 0, x: -60 },    to: { opacity: 1, x: 0 } },
                'fade-right':  { from: { opacity: 0, x: 60 },     to: { opacity: 1, x: 0 } },
                'fade-in':     { from: { opacity: 0 },            to: { opacity: 1 } },
                'zoom-in':     { from: { opacity: 0, scale: 0.6 }, to: { opacity: 1, scale: 1 } },
                'zoom-out':    { from: { opacity: 0, scale: 1.4 }, to: { opacity: 1, scale: 1 } },
                'slide-up':    { from: { y: 100 },                to: { y: 0 } },
                'slide-down':  { from: { y: -100 },               to: { y: 0 } },
                'slide-left':  { from: { x: -100 },               to: { x: 0 } },
                'slide-right': { from: { x: 100 },                to: { x: 0 } },
                'rotate-in':   { from: { opacity: 0, rotation: -15, y: 40 }, to: { opacity: 1, rotation: 0, y: 0 } },
                'flip-x':      { from: { opacity: 0, rotationX: 90 }, to: { opacity: 1, rotationX: 0 } },
                'flip-y':      { from: { opacity: 0, rotationY: 90 }, to: { opacity: 1, rotationY: 0 } },
                'blur-in':     { from: { opacity: 0, filter: 'blur(15px)' }, to: { opacity: 1, filter: 'blur(0px)' } },
            };

            return animations[type] || animations['fade-up'];
        },

        /**
         * Create ScrollTrigger config from data attributes
         */
        createScrollTrigger: function (element, stData) {
            var config = {
                trigger: element,
                start: stData.triggerStart || 'top 85%',
                end: stData.triggerEnd || 'bottom 20%',
                toggleActions: 'play none none none',
            };

            if (stData.scrub) {
                config.scrub = 1;
            }

            if (stData.markers) {
                config.markers = true;
            }

            return config;
        },

        /**
         * Generic scroll reveal for elements with data-raw-addons-st
         */
        scrollReveal: function () {
            var elements = document.querySelectorAll('[data-raw-addons-st]');
            if (!elements.length) return;

            elements.forEach(function (el) {
                // Skip elements handled by specific widget JS
                if (el.closest('.raw-addons-animated-heading') ||
                    el.closest('.raw-addons-parallax-image') ||
                    el.closest('.raw-addons-image-reveal') ||
                    el.closest('.raw-addons-horizontal-scroll') ||
                    el.closest('.raw-addons-animated-counter') ||
                    el.closest('.raw-addons-before-after') ||
                    el.closest('.raw-addons-svg-drawing')) {
                    return;
                }

                var stData = {};
                try {
                    stData = JSON.parse(el.getAttribute('data-raw-addons-st'));
                } catch (e) {
                    return;
                }

                var animProps = RawAddonsGSAP.getAnimationProps(stData.animation);

                gsap.fromTo(el, animProps.from, $.extend({}, animProps.to, {
                    duration: stData.duration || 1,
                    delay: stData.delay || 0,
                    ease: stData.easing || 'power2.out',
                    scrollTrigger: RawAddonsGSAP.createScrollTrigger(el, stData),
                }));
            });
        },

        /**
         * Animated Heading with split text
         */
        animatedHeading: function () {
            var headings = document.querySelectorAll('.raw-addons-animated-heading');
            if (!headings.length) return;

            headings.forEach(function (wrapper) {
                var stData = {};
                try {
                    stData = JSON.parse(wrapper.getAttribute('data-raw-addons-st') || '{}');
                } catch (e) { return; }

                var splitType = wrapper.getAttribute('data-split-type') || 'none';
                var stagger = parseFloat(wrapper.getAttribute('data-stagger') || '0.05');
                var animProps = RawAddonsGSAP.getAnimationProps(stData.animation || 'fade-up');

                if (splitType === 'none') {
                    // Animate whole heading
                    gsap.fromTo(wrapper, animProps.from, $.extend({}, animProps.to, {
                        duration: stData.duration || 1,
                        delay: stData.delay || 0,
                        ease: stData.easing || 'power2.out',
                        scrollTrigger: RawAddonsGSAP.createScrollTrigger(wrapper, stData),
                    }));
                } else {
                    // Animate split elements (chars or words)
                    var splitElements = wrapper.querySelectorAll('.raw-addons-split-item');
                    if (!splitElements.length) return;

                    gsap.fromTo(splitElements, animProps.from, $.extend({}, animProps.to, {
                        duration: stData.duration || 1,
                        delay: stData.delay || 0,
                        ease: stData.easing || 'power2.out',
                        stagger: stagger,
                        scrollTrigger: RawAddonsGSAP.createScrollTrigger(wrapper, stData),
                    }));
                }
            });
        },

        /**
         * Parallax Image
         */
        parallaxImage: function () {
            var elements = document.querySelectorAll('.raw-addons-parallax-image');
            if (!elements.length) return;

            elements.forEach(function (wrapper) {
                var speed = parseFloat(wrapper.getAttribute('data-parallax-speed') || '0.3');
                var direction = wrapper.getAttribute('data-parallax-direction') || 'vertical';
                var img = wrapper.querySelector('.raw-addons-parallax-img');
                if (!img) return;

                var yPercent = direction === 'vertical' ? speed * 100 : 0;
                var xPercent = direction === 'horizontal' ? speed * 100 : 0;

                gsap.fromTo(img, {
                    yPercent: direction === 'vertical' ? -speed * 50 : 0,
                    xPercent: direction === 'horizontal' ? -speed * 50 : 0,
                }, {
                    yPercent: yPercent / 2,
                    xPercent: xPercent / 2,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: wrapper,
                        start: 'top bottom',
                        end: 'bottom top',
                        scrub: 1,
                    },
                });

                // Optional overlay animation
                var overlay = wrapper.querySelector('.raw-addons-parallax-overlay');
                if (overlay && wrapper.getAttribute('data-overlay-animate') === 'yes') {
                    gsap.fromTo(overlay, { opacity: 0.2 }, {
                        opacity: 0.6,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: wrapper,
                            start: 'top bottom',
                            end: 'bottom top',
                            scrub: 1,
                        },
                    });
                }
            });
        },

        /**
         * Image Reveal
         */
        imageReveal: function () {
            var elements = document.querySelectorAll('.raw-addons-image-reveal');
            if (!elements.length) return;

            elements.forEach(function (wrapper) {
                var stData = {};
                try {
                    stData = JSON.parse(wrapper.getAttribute('data-raw-addons-st') || '{}');
                } catch (e) { return; }

                var revealDirection = wrapper.getAttribute('data-reveal-direction') || 'left';
                var mask = wrapper.querySelector('.raw-addons-reveal-mask');
                var img = wrapper.querySelector('.raw-addons-reveal-img');
                if (!mask || !img) return;

                var maskFrom = {}, maskTo = {};
                var imgFrom = {}, imgTo = {};

                switch (revealDirection) {
                    case 'left':
                        maskFrom = { xPercent: -100 }; maskTo = { xPercent: 0 };
                        imgFrom = { xPercent: 100, scale: 1.3 }; imgTo = { xPercent: 0, scale: 1 };
                        break;
                    case 'right':
                        maskFrom = { xPercent: 100 }; maskTo = { xPercent: 0 };
                        imgFrom = { xPercent: -100, scale: 1.3 }; imgTo = { xPercent: 0, scale: 1 };
                        break;
                    case 'top':
                        maskFrom = { yPercent: -100 }; maskTo = { yPercent: 0 };
                        imgFrom = { yPercent: 100, scale: 1.3 }; imgTo = { yPercent: 0, scale: 1 };
                        break;
                    case 'bottom':
                        maskFrom = { yPercent: 100 }; maskTo = { yPercent: 0 };
                        imgFrom = { yPercent: -100, scale: 1.3 }; imgTo = { yPercent: 0, scale: 1 };
                        break;
                }

                var tl = gsap.timeline({
                    scrollTrigger: RawAddonsGSAP.createScrollTrigger(wrapper, stData),
                });

                tl.fromTo(mask, maskFrom, $.extend({}, maskTo, {
                    duration: stData.duration || 1,
                    ease: stData.easing || 'power2.out',
                }));

                tl.fromTo(img, imgFrom, $.extend({}, imgTo, {
                    duration: stData.duration || 1,
                    ease: stData.easing || 'power2.out',
                }), 0);
            });
        },

        /**
         * Horizontal Scroll
         */
        horizontalScroll: function () {
            var elements = document.querySelectorAll('.raw-addons-horizontal-scroll');
            if (!elements.length) return;

            elements.forEach(function (wrapper) {
                var track = wrapper.querySelector('.raw-addons-hs-track');
                if (!track) return;

                var panels = track.querySelectorAll('.raw-addons-hs-panel');
                if (!panels.length) return;

                var speed = parseFloat(wrapper.getAttribute('data-hs-speed') || '1');
                var totalWidth = 0;
                panels.forEach(function(panel) {
                    totalWidth += panel.offsetWidth;
                });

                var scrollDistance = totalWidth - wrapper.offsetWidth;

                gsap.to(track, {
                    x: function() { return -scrollDistance; },
                    ease: 'none',
                    scrollTrigger: {
                        trigger: wrapper,
                        start: 'top top',
                        end: function() { return '+=' + (scrollDistance * speed); },
                        scrub: 1,
                        pin: true,
                        anticipatePin: 1,
                        invalidateOnRefresh: true,
                    },
                });
            });
        },

        /**
         * Animated Counter
         */
        animatedCounter: function () {
            var elements = document.querySelectorAll('.raw-addons-animated-counter');
            if (!elements.length) return;

            elements.forEach(function (wrapper) {
                var stData = {};
                try {
                    stData = JSON.parse(wrapper.getAttribute('data-raw-addons-st') || '{}');
                } catch (e) { return; }

                var counters = wrapper.querySelectorAll('.raw-addons-counter-number');

                counters.forEach(function (counter) {
                    var endValue = parseFloat(counter.getAttribute('data-count') || '0');
                    var decimals = parseInt(counter.getAttribute('data-decimals') || '0', 10);
                    // An empty attribute is the "None" option; only a missing one means ','.
                    var separator = counter.getAttribute('data-separator');
                    if (separator === null) separator = ',';

                    var obj = { val: 0 };

                    gsap.to(obj, {
                        val: endValue,
                        duration: stData.duration || 2,
                        delay: stData.delay || 0,
                        ease: stData.easing || 'power2.out',
                        scrollTrigger: RawAddonsGSAP.createScrollTrigger(wrapper, stData),
                        onUpdate: function () {
                            var formattedVal = obj.val.toFixed(decimals);
                            if (separator) {
                                var parts = formattedVal.split('.');
                                parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, separator);
                                formattedVal = parts.join('.');
                            }
                            counter.textContent = formattedVal;
                        },
                    });
                });
            });
        },

        /**
         * Before After Image Comparison
         */
        beforeAfter: function () {
            var elements = document.querySelectorAll('.raw-addons-before-after');
            if (!elements.length) return;

            elements.forEach(function (wrapper) {
                var slider = wrapper.querySelector('.raw-addons-ba-slider');
                var beforeImg = wrapper.querySelector('.raw-addons-ba-before');
                var handle = wrapper.querySelector('.raw-addons-ba-handle');
                var orientation = wrapper.getAttribute('data-orientation') || 'horizontal';

                if (!slider || !beforeImg || !handle) return;

                var isDragging = false;

                function updatePosition(pos) {
                    if (orientation === 'horizontal') {
                        var width = wrapper.offsetWidth;
                        var pct = Math.max(0, Math.min(pos / width * 100, 100));
                        beforeImg.style.clipPath = 'inset(0 ' + (100 - pct) + '% 0 0)';
                        handle.style.left = pct + '%';
                    } else {
                        var height = wrapper.offsetHeight;
                        var pct = Math.max(0, Math.min(pos / height * 100, 100));
                        beforeImg.style.clipPath = 'inset(0 0 ' + (100 - pct) + '% 0)';
                        handle.style.top = pct + '%';
                    }
                }

                // Initial position
                var initialPos = parseFloat(wrapper.getAttribute('data-initial-position') || '50');
                if (orientation === 'horizontal') {
                    updatePosition(wrapper.offsetWidth * initialPos / 100);
                } else {
                    updatePosition(wrapper.offsetHeight * initialPos / 100);
                }

                // Mouse/touch events
                handle.addEventListener('mousedown', function () { isDragging = true; });
                handle.addEventListener('touchstart', function () { isDragging = true; }, { passive: true });
                document.addEventListener('mouseup', function () { isDragging = false; });
                document.addEventListener('touchend', function () { isDragging = false; });

                wrapper.addEventListener('mousemove', function (e) {
                    if (!isDragging) return;
                    var rect = wrapper.getBoundingClientRect();
                    var pos = orientation === 'horizontal' ? e.clientX - rect.left : e.clientY - rect.top;
                    updatePosition(pos);
                });

                wrapper.addEventListener('touchmove', function (e) {
                    if (!isDragging) return;
                    var rect = wrapper.getBoundingClientRect();
                    var touch = e.touches[0];
                    var pos = orientation === 'horizontal' ? touch.clientX - rect.left : touch.clientY - rect.top;
                    updatePosition(pos);
                }, { passive: true });

                // Optional scroll-driven reveal
                if (wrapper.getAttribute('data-scroll-reveal') === 'yes') {
                    gsap.fromTo(wrapper, { opacity: 0, y: 40 }, {
                        opacity: 1,
                        y: 0,
                        duration: 1,
                        ease: 'power2.out',
                        scrollTrigger: {
                            trigger: wrapper,
                            start: 'top 85%',
                        },
                    });
                }
            });
        },

        /**
         * SVG Path Drawing
         */
        svgDrawing: function () {
            var elements = document.querySelectorAll('.raw-addons-svg-drawing');
            if (!elements.length) return;

            elements.forEach(function (wrapper) {
                var stData = {};
                try {
                    stData = JSON.parse(wrapper.getAttribute('data-raw-addons-st') || '{}');
                } catch (e) { return; }

                var paths = wrapper.querySelectorAll('path, line, polyline, polygon, circle, ellipse, rect');
                if (!paths.length) return;

                paths.forEach(function (path) {
                    var length = path.getTotalLength ? path.getTotalLength() : 0;
                    if (!length) return;

                    gsap.set(path, {
                        strokeDasharray: length,
                        strokeDashoffset: length,
                    });

                    var stConfig = RawAddonsGSAP.createScrollTrigger(wrapper, stData);

                    if (stData.scrub) {
                        gsap.to(path, {
                            strokeDashoffset: 0,
                            ease: 'none',
                            scrollTrigger: stConfig,
                        });
                    } else {
                        gsap.to(path, {
                            strokeDashoffset: 0,
                            duration: stData.duration || 2,
                            delay: stData.delay || 0,
                            ease: stData.easing || 'power2.out',
                            scrollTrigger: stConfig,
                        });
                    }
                });
            });
        },

    };

    // Initialize
    $(document).ready(function () {
        RawAddonsGSAP._init();
    });

    // Elementor editor support
    $(window).on('elementor/frontend/init', function () {
        if (typeof elementorFrontend !== 'undefined' && elementorFrontend.isEditMode()) {
            elementorFrontend.hooks.addAction('frontend/element_ready/widget', function () {
                // Kill existing ScrollTriggers to prevent duplicates
                if (typeof ScrollTrigger !== 'undefined') {
                    ScrollTrigger.getAll().forEach(function (st) { st.kill(); });
                }
                RawAddonsGSAP._init();
            });
        }
    });

    window.RawAddonsGSAP = RawAddonsGSAP;

})(jQuery);
