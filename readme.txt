=== Raw Addons ===
Contributors: devofwp
Tags: elementor, elementor addons, elementor widgets, page builder, woocommerce
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 8.0
Stable tag: 4.1.1
License: GPLv3
License URI: https://www.gnu.org/licenses/gpl-3.0.html

60+ free Elementor widgets: post grids, sliders, pricing tables, WooCommerce product grids, login form, menus and more.

== Description ==

Raw Addons adds a large set of styled, flexible widgets to the Elementor page builder. Every widget has several layouts and full style controls, and you can turn off the ones you do not use from the settings page so they do not load at all.

= Widgets =

* **Content:** Section Title, Advanced Heading, Gradient Heading, Button, Dual Button, Creative Button, Info Box, Card, Flip Box, Hover Box, Promo Box, Feature List, List Item, List Group, Step Flow, Timeline, Review, Text Scroll.
* **Media:** Slider, Image Accordion, Image Grid, Image Carousel, Image Hover Effect, Scrolling Image, Hot Spot, Light Box, Video, Video Icon, Logo Grid, Marquee.
* **Posts:** Post Grid, Modern Post Grid with AJAX category filter and pagination, Category Block, News Ticker, AJAX Search.
* **People:** Team, Team Carousel, Testimonial, Testimonial Carousel.
* **Business:** Pricing Table, Price Menu, Comparison Table, Data Table, Countdown, Fun Factor, Skill Bars, Download, PDF Viewer, Source Code.
* **Interactive:** Advanced Accordion, Advanced Tab.
* **Social:** Social Icon, Social Share.
* **Site:** Navigation Menu, Site Logo, Search Form, Breadcrumbs, Login Form.
* **WooCommerce:** Product Grid, Product Carousel, Product Category Grid, Add to Cart, Mini Cart.

= Header & Footer Builder =

Design your site header and footer with Elementor and choose where each one appears: the entire site, all posts or pages, archives, the front page, search, 404, specific post types or taxonomies, or hand-picked pages. When several templates match, the most specific one is used. Works with any theme; themes can also add `add_theme_support( 'raw-addons-header-footer' )` and call `\RawAddons\Builder\Builder::render( 'header' )` to keep their own page wrappers.

= Extensions =

* Custom CSS per element.
* Gutenberg Post Grid block.

== Installation ==

1. Install and activate [Elementor](https://wordpress.org/plugins/elementor/).
2. Upload the `raw-addons` folder to `/wp-content/plugins/`, or install the plugin from **Plugins → Add New**.
3. Activate **Raw Addons** from the **Plugins** screen.
4. Open **Raw Addons** in the admin menu to turn widgets on or off.
5. Edit a page with Elementor and find the widgets in the Raw Addons categories.

== Frequently Asked Questions ==

= Does it need Elementor? =

Yes. Raw Addons extends Elementor, so Elementor (free) must be installed and active.

= Do the WooCommerce widgets need WooCommerce? =

Yes. Without WooCommerce the product widgets render nothing on the site and show a notice in the editor.

= Can I disable widgets I do not use? =

Yes. Open **Raw Addons** in the admin menu and switch off any widget. Disabled widgets do not load their CSS or JavaScript.

== External services ==

Some widgets embed content from third-party services. Nothing is sent to these services until you add that content to a page, and then only what the embed needs.

* **YouTube** — the Video, Video Icon and Light Box widgets embed YouTube videos you link to, and the Video widget can show the YouTube thumbnail. The visitor's browser loads the player and thumbnail from youtube.com and i.ytimg.com. [Terms of Service](https://www.youtube.com/t/terms), [Privacy Policy](https://policies.google.com/privacy).
* **Vimeo** — the Video and Light Box widgets embed Vimeo videos you link to. The visitor's browser loads the player from player.vimeo.com. [Terms of Service](https://vimeo.com/terms), [Privacy Policy](https://vimeo.com/privacy).
* **Google Docs Viewer** — the PDF Viewer widget, when its viewer is set to Google Docs Viewer, sends the document URL you enter to docs.google.com so it can be displayed. [Terms of Service](https://policies.google.com/terms), [Privacy Policy](https://policies.google.com/privacy).
* **Microsoft Office Online Viewer** — the PDF Viewer widget, when its viewer is set to Microsoft Office Online, sends the document URL you enter to view.officeapps.live.com so it can be displayed. [Services Agreement](https://www.microsoft.com/servicesagreement), [Privacy Statement](https://privacy.microsoft.com/privacystatement).
* **Social networks** — the Social Share widget shows share links for Facebook, X (Twitter), LinkedIn, Pinterest, Reddit, Telegram and WhatsApp. Nothing is sent until a visitor clicks a link; the network then receives the page URL and title. Each network's own terms and privacy policy apply.

== Source code ==

The compiled JavaScript and CSS in `assets/` are built from the uncompressed sources shipped with the plugin in `src/` and `scripts/`. To rebuild them, run `npm install && npm run build` in the plugin folder.

== Changelog ==

= 4.1.1.1 ( UNRELEASE ) =
* Fixed: Social Icon "Default Icon Color" had no effect on the Icon Only Minimal layout.
* New: Post widgets have Video / Audio Settings when Raw Addons Pro is active.
* Fixed: Posts using the WordPress video, audio or gallery format now show that format.
* Tweak: News Ticker colours follow the theme, so it works in dark mode.
* Fixed: Post Format Settings dropdowns overflowed the post editor sidebar.
* New: Post widgets "Sticky posts" option: show first, only sticky, or leave them out.
* New: Post widgets "Avoid duplicates" option skips posts shown by earlier widgets on the page.

= 4.1.1 =
* First release on WordPress.org.
