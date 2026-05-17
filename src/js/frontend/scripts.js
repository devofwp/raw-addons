import $ from './core/jq.js';
import * as ajaxFilter from './modules/ajax-filter.js';
import * as newsTicker from './modules/news-ticker.js';
import * as slickSlider from './modules/slick-slider.js';
import * as magnificPopup from './modules/magnific-popup.js';
import * as slider from './modules/slider.js';
import * as counterUp from './modules/counter-up.js';
import * as pricingTab from './modules/pricing-tab.js';
import * as parallaxMouse from './modules/parallax-mouse.js';
import * as preLoader from './modules/preloader.js';
import * as progressBar from './modules/progress-bar.js';
import * as masonry from './modules/masonry.js';
import * as isotope from './modules/isotope.js';
import * as button from './modules/button.js';
import * as enllax from './modules/enllax.js';
import * as filterMenu from './modules/filter-menu.js';
import * as video from './modules/video.js';
import * as particles from './modules/particles.js';
import * as imageHover from './modules/image-hover.js';
import * as teamTestimonialSlider from './modules/team-testimonial-slider.js';
import * as skillBars from './modules/skill-bars.js';
import * as imageAccordion from './modules/image-accordion.js';
import * as imageGrid from './modules/image-grid.js';
import * as modernPostGrid from './modules/modern-post-grid.js';

const modules = [
    ajaxFilter,
    newsTicker,
    slickSlider,
    magnificPopup,
    slider,
    counterUp,
    pricingTab,
    parallaxMouse,
    preLoader,
    progressBar,
    masonry,
    isotope,
    button,
    enllax,
    filterMenu,
    video,
    particles,
    imageHover,
    teamTestimonialSlider,
    skillBars,
    imageAccordion,
    imageGrid,
    modernPostGrid,
];

const RawAddons = {
    _init() {
        modules.forEach((m) => m.init?.());
    },
    filterMenuUpdate: filterMenu.update,
};

$('a[href=\\#]').on('click', (e) => e.preventDefault());

$(document).ready(() => RawAddons._init());

$(document).on('load', () => filterMenu.update(true));

let previousWidth = window.innerWidth;
$(window).on('resize', () => {
    const currentWidth = window.innerWidth;
    if (currentWidth < previousWidth) {
        filterMenu.update(true);
    } else if (currentWidth > previousWidth) {
        filterMenu.update(false);
    }
    previousWidth = currentWidth;
});

$(window).on('elementor/frontend/init', () => {
    if (elementorFrontend.isEditMode()) {
        elementorFrontend.hooks.addAction('frontend/element_ready/widget', () => {
            RawAddons._init();
        });
    }
});

window.RawAddons = RawAddons;