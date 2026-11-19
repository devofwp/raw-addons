<?php
/**
 * Words for the demo: category meta and a one-line description per widget.
 * Keys are widget names without the `raw-addons-` prefix.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Category slug => [ label, lucide icon, accent, blurb ]. Order is the order on the site. */
function rd_categories() {
	return [
		'content'       => [ 'Content', 'type', '#FF6B3D', 'Headings, lists, buttons and the everyday blocks every page needs.' ],
		'typography'    => [ 'Typography', 'heading', '#7C5CFF', 'Headlines with gradients, animation, counters and progress.' ],
		'cards'         => [ 'Cards & Boxes', 'box', '#19A99A', 'Info boxes, hover cards, feature lists and promo blocks.' ],
		'buttons'       => [ 'Buttons & CTA', 'mouse-pointer-click', '#E2A100', 'Buttons with hover effects, dual buttons and animated links.' ],
		'image'         => [ 'Image & Gallery', 'images', '#E2498A', 'Grids, accordions, hover effects, before/after and photo stacks.' ],
		'slider'        => [ 'Sliders & Carousels', 'gallery-horizontal-end', '#2F7DF6', 'Hero sliders, logo marquees, team and testimonial carousels.' ],
		'navigation'    => [ 'Interactive', 'layout-template', '#FF6B3D', 'Tabs, accordions, toggles, timelines, popups and off-canvas.' ],
		'scroll'        => [ 'Scroll Effects', 'scroll', '#7C5CFF', 'Tickers, scrolling images, multi-scroll and scroll tabs.' ],
		'scrolltrigger' => [ 'ScrollTrigger (GSAP)', 'sparkles', '#19A99A', 'Scroll-driven motion: reveals, parallax, SVG drawing, counters.' ],
		'social'        => [ 'Social Proof', 'message-square-quote', '#E2498A', 'Testimonials, team, social icons, sharing and feeds.' ],
		'pricing'       => [ 'Pricing', 'badge-dollar-sign', '#E2A100', 'Pricing tables, comparison tables and price menus.' ],
		'data'          => [ 'Data & Utility', 'table', '#2F7DF6', 'Tables, code, PDFs, maps, business hours and a table of contents.' ],
		'charts'        => [ 'Charts', 'chart-line', '#19A99A', 'Line, bar, pie, polar and radar charts from a simple repeater.' ],
		'post-blog'     => [ 'Posts & Blog', 'layout-dashboard', '#7C5CFF', 'Post grids, sliders, category blocks and live search.' ],
		'woocommerce'   => [ 'WooCommerce', 'shopping-bag', '#FF6B3D', 'Product grids, carts, checkout, quick view, wishlist and compare.' ],
		'forms'         => [ 'Forms', 'log-in', '#E2498A', 'Login, registration, password reset and search forms.' ],
		'theme'         => [ 'Theme Builder', 'panel-top', '#2F7DF6', 'Site logo, menus, post title, content, meta and author box.' ],
	];
}

/** Widgets whose editor category is the generic bucket, placed for the demo. */
function rd_category_override() {
	return [
		'advanced-data-table' => 'data',
		'sticky-video'        => 'content',
		'unfold'              => 'content',
		'rotation-360'        => 'image',
		'event-calendar'      => 'data',
		'mega-menu'           => 'navigation',
		'loop-grid'           => 'post-blog',
	];
}

function rd_descriptions() {
	return [
		// Content.
		'title'                     => 'Section titles with a kicker, highlight and divider in a dozen ready layouts.',
		'button'                    => 'Buttons with icons, sizes and hover effects that match the rest of your kit.',
		'info-box'                  => 'Icon, title, text and link in one tidy box, ready for feature rows.',
		'video'                     => 'YouTube, Vimeo or self-hosted video with a custom cover and play button.',
		'download'                  => 'A download card with file name, size and a clear button.',
		'list-item'                 => 'Icon lists for features, specs and checklists.',
		'light-box'                 => 'Open images, video or content in a clean lightbox popup.',
		'calendly'                  => 'Embed a Calendly booking page inline, without leaving the site.',
		'age-gate'                  => 'Ask visitors to confirm their age before the page opens.',
		'lord-icon'                 => 'Animated Lordicon icons that play on hover, click or loop.',
		'sticky-video'              => 'A video that follows the reader into a corner while they scroll.',
		'unfold'                    => 'Long content folded behind a “Read more” that opens smoothly.',
		// Typography.
		'skill-bars'                => 'Animated progress bars for skills, goals and survey results.',
		'advanced-heading'          => 'Headings with a background word, stroke, highlight and two-tone text.',
		'gradient-heading'          => 'Headlines filled with a gradient that can shift on hover.',
		'breadcrumbs'               => 'Breadcrumb trails that follow your page hierarchy.',
		'review'                    => 'Star ratings with a score, verdict and pros and cons.',
		'fun-factor'                => 'Big numbers that count up when they come into view.',
		'animated-text'             => 'Rotating words in a headline: typing, flip, slide and more.',
		'title-tips'                => 'Titles with tooltips that explain a term on hover.',
		// Cards.
		'card'                      => 'Image cards with badges, meta and buttons for any kind of listing.',
		'hover-box'                 => 'Cards that reveal text and a link when the pointer arrives.',
		'feature-list'              => 'A vertical list of features with icons and a connecting line.',
		'list-group'                => 'Grouped rows with icons, badges and links, like a settings list.',
		'step-flow'                 => 'Numbered steps that explain a process from start to finish.',
		'promo-box'                 => 'A promotional banner with an image, offer and call to action.',
		// Buttons.
		'dual-button'               => 'Two buttons side by side with an optional “or” connector.',
		'creative-button'           => 'Buttons with playful hover effects: shine, swipe, fill and more.',
		'animated-link'             => 'Text links with underline, highlight and arrow animations.',
		'super-button'              => 'Buttons with gradients, glow, magnetism and icon motion.',
		// Image.
		'image-accordion'           => 'Images that expand on hover to show a title and link.',
		'image-grid'                => 'Image grids with captions, lightbox and masonry layouts.',
		'flip-box'                  => 'Cards that flip in 3D to show a second side.',
		'image-hover-effect'        => 'Images with caption effects that play on hover.',
		'image-stack-group'         => 'Overlapping avatars or images, great for social proof.',
		'image-swap'                => 'Swap one image for another on hover or click.',
		'justified-grid'            => 'Rows of images that keep their ratios and fill the width.',
		'metro-grid'                => 'Magazine-style tiles of mixed sizes.',
		'photo-stack'               => 'Scattered polaroid-style photos that straighten on hover.',
		'single-image-scroll'       => 'A tall screenshot that scrolls inside its frame.',
		'rotation-360'              => 'Spin a product through 360 degrees by dragging.',
		// Sliders.
		'slider'                    => 'Full-width hero slides with titles, text and buttons.',
		'marquee'                   => 'Endless scrolling rows of logos, words or images.',
		'image-carousel'            => 'A carousel of images with arrows, dots and autoplay.',
		'team-carousel'             => 'Team members in a swipeable carousel.',
		'testimonial-carousel'      => 'Customer quotes that slide by on their own.',
		'advanced-slider'           => 'Layered slides with animated text, buttons and backgrounds.',
		'creative-slider'           => 'Slides with bold transitions for portfolios and launches.',
		'remote-carousel'           => 'Control a carousel from buttons anywhere on the page.',
		// Interactive / navigation.
		'hot-spot'                  => 'Pins on an image that open tooltips with details.',
		'countdown'                 => 'Countdown timers for launches, sales and events.',
		'advanced-accordion'        => 'FAQ accordions with icons, numbering and rich content.',
		'advanced-tab'              => 'Tabs in horizontal, vertical and pill styles.',
		'timeline'                  => 'Vertical timelines for history, roadmaps and processes.',
		'modal-popup'               => 'Popups that open on click, delay, scroll or exit intent.',
		'advanced-toggle'           => 'Toggles that reveal content, one or many at a time.',
		'content-switcher'          => 'Switch between two blocks of content, like monthly and yearly.',
		'off-canvas'                => 'A side panel that slides in with any content inside.',
		'one-page-nav'              => 'Dot navigation that follows the sections of a long page.',
		'loop-tab'                  => 'Tabs that cycle through on their own with a progress bar.',
		'mega-menu'                 => 'Wide dropdown menus with columns, images and widgets.',
		// Scroll.
		'news-ticker'               => 'Scrolling headlines from your latest posts.',
		'text-scroll'               => 'Large text that moves sideways as you scroll.',
		'scrolling-image'           => 'Images that scroll on hover to show a whole page design.',
		'multi-scroll'              => 'Two columns that scroll in opposite directions.',
		'scroll-sequence'           => 'An image sequence that plays frame by frame with the scroll.',
		'scroll-tabs'               => 'Tabs that switch as each section scrolls into view.',
		'partical'                  => 'Particle backgrounds that move with the pointer.',
		// ScrollTrigger.
		'animated-counter'          => 'Counters driven by GSAP that tick up with the scroll.',
		'animated-heading'          => 'Headings that split and animate letter by letter.',
		'before-after'              => 'Compare two images with a draggable divider.',
		'horizontal-scroll'         => 'Turn vertical scrolling into a sideways gallery.',
		'image-reveal'              => 'Images that are unveiled as they enter the screen.',
		'parallax-img'              => 'Images that drift at their own speed for depth.',
		'scroll-reveal'             => 'Text that lights up word by word as you read.',
		'svg-drawing'               => 'SVG lines that draw themselves on scroll.',
		// Social.
		'testimonial'               => 'Customer quotes with photo, name, role and rating.',
		'video-icon'                => 'A pulsing play button that opens a video popup.',
		'team'                      => 'Team member cards with photo, role and social links.',
		'social-icon'               => 'Social profile icons in shapes, colours and sizes.',
		'social-share'              => 'Share buttons for the networks your readers use.',
		'instagram-feed'            => 'Your latest Instagram posts in a grid or carousel.',
		'facebook-feed'             => 'Posts from a Facebook page, styled to match the site.',
		'twitter-carousel'          => 'Posts from X in a sliding carousel.',
		'twitter-x-feed'            => 'A styled timeline of posts from X.',
		// Pricing.
		'pricing-table'             => 'Pricing plans with features, badges and a highlighted tier.',
		'comparison-table'          => 'Compare plans or products feature by feature.',
		'price-menu'                => 'Menus and price lists with dotted leaders and tags.',
		'advanced-pricing-table'    => 'Pricing with monthly and yearly switches and ribbons.',
		'pricing-table-pro'         => 'Pricing cards with tooltips, icons and feature groups.',
		'advanced-comparison-table' => 'Sticky-header comparison tables with grouped rows.',
		// Data.
		'logo-grid'                 => 'Client and partner logos in grids with hover effects.',
		'data-table'                => 'Tables with headers, icons, images and zebra rows.',
		'source-code'               => 'Highlighted code with a copy button and line numbers.',
		'pdf-viewer'                => 'Show a PDF on the page with a download button.',
		'horizontal-timeline'       => 'A sideways timeline for milestones and history.',
		'business-hour'             => 'Opening hours with today highlighted and closed days marked.',
		'advanced-data-table'       => 'Sortable, searchable tables with pagination.',
		'event-calendar'            => 'A month calendar of events with details on click.',
		'toc'                       => 'A table of contents built from the headings on the page.',
		'advanced-google-map'       => 'Google Maps with custom markers, styles and info windows.',
		// Charts.
		'line-chart'                => 'Line and area charts for trends over time.',
		'bar-chart'                 => 'Vertical and horizontal bar charts, stacked or grouped.',
		'pie-doughnut-chart'        => 'Pie and doughnut charts with legends and labels.',
		'polar-area-chart'          => 'Polar area charts for comparing categories.',
		'radar-chart'               => 'Radar charts for skills, scores and features.',
		// Posts.
		'post-grid'                 => 'Blog posts in grids and lists with dozens of card styles.',
		'post-modern'               => 'Magazine layouts with a big lead story and side posts.',
		'category-block'            => 'Category tiles with images, colours and post counts.',
		'ajax-search'               => 'Search that shows results as you type.',
		'post-flex'                 => 'Flexible post rows and cards for news layouts.',
		'post-slider'               => 'Featured posts in a full-width slider.',
		'advanced-search'           => 'Search with category filters and live suggestions.',
		'loop-grid'                 => 'Grids built from your own loop item template.',
		// WooCommerce.
		'product-grid'              => 'Products in grids and lists with sale badges and quick actions.',
		'product-carousel'          => 'A carousel of products with add to cart on every card.',
		'product-category-grid'     => 'Shop categories as image tiles with product counts.',
		'product-add-to-cart'       => 'A standalone add to cart button or form for any product.',
		'mini-cart'                 => 'A cart icon with count, total and a dropdown cart.',
		'product-quick-view'        => 'Open a product in a popup without leaving the page.',
		'wishlist'                  => 'Let shoppers save products to a wishlist.',
		'product-compare'           => 'Compare products side by side.',
		'side-cart'                 => 'A slide-out cart that opens after add to cart.',
		'product-filters'           => 'Filter products by category, price and attributes.',
		'cart-page'                 => 'A fully styled cart page you lay out yourself.',
		'checkout'                  => 'A styled checkout with your own layout.',
		'my-account'                => 'The WooCommerce account area, styled to match.',
		'product-data'              => 'Show any product field: price, SKU, stock, rating.',
		'product-images'            => 'Product gallery with thumbnails, zoom and lightbox.',
		'product-reviews'           => 'Product reviews and the review form.',
		'product-tabs'              => 'Description, details and reviews in tabs.',
		'product-related'           => 'Related products to keep shoppers browsing.',
		// Forms.
		'login-form'                => 'A login form with remember me and lost password links.',
		'search-form'               => 'Search boxes in inline, icon and full-screen styles.',
		'registration-form'         => 'Sign-up forms with custom fields and validation.',
		'password-reset'            => 'Let users reset their password from any page.',
		// Theme.
		'nav-menu'                  => 'Header menus with dropdowns, hover effects and a mobile toggle.',
		'site-logo'                 => 'Your logo, linked home, sized for every screen.',
		'mobile-menu'               => 'A slide-in mobile menu with submenus.',
		'post-title'                => 'The current post title for single templates.',
		'post-content'              => 'The current post content for single templates.',
		'post-excerpt'              => 'The post excerpt with a read more link.',
		'featured-image'            => 'The featured image with captions and ratios.',
		'post-meta'                 => 'Author, date, categories, comments and reading time.',
		'author-box'                => 'An author bio with photo, links and post count.',
		'post-comments'             => 'The comments list and comment form, restyled.',
	];
}
