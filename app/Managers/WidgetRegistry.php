<?php
/**
 * Single source of truth for the widget → setting / CSS slug / JS slug maps.
 *
 * Before this class the same setting map was copy-pasted into
 * ElementorController, CssManager and JsManager, and only two of the three
 * ran it through the `raw_addons_widget_setting_map` filter. A pro plugin
 * adding a widget therefore got its widget registered but never got its CSS
 * merged (or the other way round). Everything now reads from here.
 *
 * Filters:
 *   raw_addons_widget_setting_map  – WidgetName => 'option_key'
 *   raw_addons_widget_css_map      – WidgetName => 'css-slug'
 *   raw_addons_widget_js_map       – WidgetName => 'js-slug'
 *   raw_addons_widget_categories   – 'group-slug' => [ 'title', 'icon' ]
 *   raw_addons_widget_category_map – WidgetName => 'group-slug'
 *
 * @package RawAddons
 */

namespace RawAddons\Managers;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WidgetRegistry {

	/** Option key holding the plugin settings array. */
	const SETTINGS_OPTION = 'raw_addons_settings';

	/** Group used for widgets that are not in the category map. */
	const DEFAULT_CATEGORY = 'general';

	/** Runtime caches so the filters only run once per request. */
	private static $setting_map  = null;
	private static $css_map      = null;
	private static $js_map       = null;
	private static $settings     = null;
	private static $categories   = null;
	private static $category_map = null;

	/**
	 * Widget class name → settings option key.
	 *
	 * Includes pro widgets so that a free-only install still resolves the
	 * right key the moment the pro plugin registers the widget.
	 */
	public static function setting_map(): array {
		if ( null !== self::$setting_map ) {
			return self::$setting_map;
		}

		self::$setting_map = (array) apply_filters( 'raw_addons_widget_setting_map', [
			// Free widgets.
			'SectionTitle'            => 'rawadd_module_section_title',
			'Button'                  => 'rawadd_module_button',
			'Slider'                  => 'rawadd_module_slider',
			'Marquee'                 => 'rawadd_module_marquee',
			'InfoBox'                 => 'rawadd_module_info_box',
			'PricingTable'            => 'rawadd_module_pricing_table',
			'Testimonial'             => 'rawadd_module_testimonial',
			'PostGrid'                => 'rawadd_module_post_grid',
			'ModernPostGrid'          => 'rawadd_module_modern_post_grid',
			'CategoryBlock'           => 'rawadd_module_category_block',
			'VideoIcon'               => 'rawadd_module_video_icon',
			'Video'                   => 'rawadd_module_video',
			'AjaxSearch'              => 'rawadd_module_ajax_search',
			'Download'                => 'rawadd_module_download',
			'ListsItem'               => 'rawadd_module_list_item',
			'NewsTicker'              => 'rawadd_module_news_ticker',
			'Team'                    => 'rawadd_module_team',
			'Particals'               => 'rawadd_module_particles',
			'SkillBars'               => 'rawadd_module_skill_bars',
			'AdvancedHeading'         => 'rawadd_module_advanced_heading',
			'ImageAccordion'          => 'rawadd_module_image_accordion',
			'ImageGrid'               => 'rawadd_module_image_grid',
			'Card'                    => 'rawadd_module_card',
			'FlipBox'                 => 'rawadd_module_flip_box',
			'HotSpot'                 => 'rawadd_module_hot_spot',
			'GradientHeading'         => 'rawadd_module_gradient_heading',
			'HoverBox'                => 'rawadd_module_hover_box',
			'OffCanvas'               => 'rawadd_module_off_canvas',
			'OnePageNav'              => 'rawadd_module_one_page_nav',
			'Countdown'               => 'rawadd_module_countdown',
			'AdvancedAccordion'       => 'rawadd_module_advanced_accordion',
			'AdvancedTab'             => 'rawadd_module_advanced_tab',
			'LightBox'                => 'rawadd_module_light_box',
			'DualButton'              => 'rawadd_module_dual_button',
			'FeatureList'             => 'rawadd_module_feature_list',
			'ListGroup'               => 'rawadd_module_list_group',
			'Timeline'                => 'rawadd_module_timeline',
			'Breadcrumbs'             => 'rawadd_module_breadcrumbs',
			'Review'                  => 'rawadd_module_review',
			'StepFlow'                => 'rawadd_module_step_flow',
			'LogoGrid'                => 'rawadd_module_logo_grid',
			'TableOfContent'          => 'rawadd_module_table_of_content',
			'DataTable'               => 'rawadd_module_data_table',
			'SourceCode'              => 'rawadd_module_source_code',
			'PDFViewer'               => 'rawadd_module_pdf_viewer',
			'AgeGate'                 => 'rawadd_module_age_gate',
			'Calendly'                => 'rawadd_module_calendly',
			'AdvancedGoogleMap'       => 'rawadd_module_advanced_google_map',
			'AnimatedLink'            => 'rawadd_module_animated_link',
			'CreativeButton'          => 'rawadd_module_creative_button',
			'SuperButton'             => 'rawadd_module_super_button',
			'TitleTips'               => 'rawadd_module_title_tips',
			'FunFactor'               => 'rawadd_module_fun_factor',
			'TextScroll'              => 'rawadd_module_text_scroll',
			'ScrollingImage'          => 'rawadd_module_scrolling_image',
			'ImageHoverEffect'        => 'rawadd_module_image_hover_effect',
			'ImageSwap'               => 'rawadd_module_image_swap',
			'PhotoStack'              => 'rawadd_module_photo_stack',
			'SingleImageScroll'       => 'rawadd_module_single_image_scroll',
			'ImageStackGroup'         => 'rawadd_module_image_stack_group',
			'JustifiedGrid'           => 'rawadd_module_justified_grid',
			'MetroGrid'               => 'rawadd_module_metro_grid',
			'LoopTab'                 => 'rawadd_module_loop_tab',
			'MultiScroll'             => 'rawadd_module_multi_scroll',
			'ScrollTabs'              => 'rawadd_module_scroll_tabs',
			'ScrollSequence'          => 'rawadd_module_scroll_sequence',
			'LordIcon'                => 'rawadd_module_lord_icon',
			'ImageCarousel'           => 'rawadd_module_image_carousel',
			'TeamCarousel'            => 'rawadd_module_team_carousel',
			'TestimonialCarousel'     => 'rawadd_module_testimonial_carousel',
			'AdvancedSlider'          => 'rawadd_module_advanced_slider',
			'CreativeSlider'          => 'rawadd_module_creative_slider',
			'RemoteCarousel'          => 'rawadd_module_remote_carousel',
			'PromoBox'                => 'rawadd_module_promo_box',
			'ComparisonTable'         => 'rawadd_module_comparison_table',
			'PriceMenu'               => 'rawadd_module_price_menu',
			'AdvancedPricingTable'    => 'rawadd_module_advanced_pricing_table',
			'PricingTablePro'         => 'rawadd_module_pricing_table_pro',
			'AdvancedComparisonTable' => 'rawadd_module_advanced_comparison_table',
			'BarChart'                => 'rawadd_module_bar_chart',
			'LineChart'               => 'rawadd_module_line_chart',
			'PieDoughnutChart'        => 'rawadd_module_pie_doughnut_chart',
			'PolarAreaChart'          => 'rawadd_module_polar_area_chart',
			'RadarChart'              => 'rawadd_module_radar_chart',
			'SocialIcon'              => 'rawadd_module_social_icon',
			'SocialShare'             => 'rawadd_module_social_share',
			'InstagramFeed'           => 'rawadd_module_instagram_feed',
			'TwitterXFeed'            => 'rawadd_module_twitter_x_feed',
			'FacebookFeed'            => 'rawadd_module_facebook_feed',
			'TwitterCarousel'         => 'rawadd_module_twitter_carousel',
			'ProductGrid'             => 'rawadd_module_product_grid',
			'ProductCarousel'         => 'rawadd_module_product_carousel',
			'ProductCategoryGrid'     => 'rawadd_module_product_category_grid',
			'ProductAddToCart'        => 'rawadd_module_product_add_to_cart',
			'MiniCart'                => 'rawadd_module_mini_cart',
			'SideCart'                => 'rawadd_module_side_cart',
			'ProductFilters'          => 'rawadd_module_product_filters',
			'ProductQuickView'        => 'rawadd_module_product_quick_view',
			'Wishlist'                => 'rawadd_module_wishlist',
			'ProductCompare'          => 'rawadd_module_product_compare',
			'CartPage'                => 'rawadd_module_cart_page',
			'Checkout'                => 'rawadd_module_checkout',
			'MyAccount'               => 'rawadd_module_my_account',
			'ProductData'             => 'rawadd_module_product_data',
			'ProductImages'           => 'rawadd_module_product_images',
			'ProductReviews'          => 'rawadd_module_product_reviews',
			'ProductTabs'             => 'rawadd_module_product_tabs',
			'ProductRelated'          => 'rawadd_module_product_related',

			// Forms.
			'LoginForm'               => 'rawadd_module_login_form',
			'RegistrationForm'        => 'rawadd_module_registration_form',
			'PasswordReset'           => 'rawadd_module_password_reset',
			'SearchForm'              => 'rawadd_module_search_form',

			// Theme builder.
			'NavMenu'                 => 'rawadd_module_nav_menu',
			'MobileMenu'              => 'rawadd_module_mobile_menu',
			'SiteLogo'                => 'rawadd_module_site_logo',
			'PostTitle'               => 'rawadd_module_post_title',
			'PostContent'             => 'rawadd_module_post_content',
			'PostExcerpt'             => 'rawadd_module_post_excerpt',
			'FeaturedImage'           => 'rawadd_module_featured_image',
			'PostMeta'                => 'rawadd_module_post_meta',
			'AuthorBox'               => 'rawadd_module_author_box',
			'PostComments'            => 'rawadd_module_post_comments',

			// Pro widgets — keys live here so the free plugin can honour the
			// same toggles when the pro plugin is active.
			'AnimatedHeading'         => 'rawadd_module_animated_heading',
			'ScrollReveal'            => 'rawadd_module_scroll_reveal',
			'ParallaxImage'           => 'rawadd_module_parallax_image',
			'ImageReveal'             => 'rawadd_module_image_reveal',
			'HorizontalScroll'        => 'rawadd_module_horizontal_scroll',
			'AnimatedCounter'         => 'rawadd_module_animated_counter',
			'BeforeAfter'             => 'rawadd_module_before_after',
			'SvgDrawing'              => 'rawadd_module_svg_drawing',
			'PostSlider'              => 'rawadd_module_post_slider',
			'PostFlex'                => 'rawadd_module_post_flex',
			'AdvancedSearch'          => 'rawadd_module_advanced_search',
			'AnimatedText'            => 'rawadd_module_animated_text',
			'ModalPopup'              => 'rawadd_module_modal_popup',
			'AdvancedToggle'          => 'rawadd_module_advanced_toggle',
			'ContentSwitcher'         => 'rawadd_module_content_switcher',
			'HorizontalTimeline'      => 'rawadd_module_horizontal_timeline',
			'BusinessHour'            => 'rawadd_module_business_hour',
			'AdvancedDataTable'       => 'rawadd_module_advanced_data_table',
			'StickyVideo'             => 'rawadd_module_sticky_video',
			'Unfold'                  => 'rawadd_module_unfold',
			'Rotation360'             => 'rawadd_module_rotation_360',
			'EventCalendar'           => 'rawadd_module_event_calendar',
			'MegaMenu'                => 'rawadd_module_mega_menu',
			'LoopGrid'                => 'rawadd_module_loop_grid',
		] );

		return self::$setting_map;
	}

	/**
	 * Widget class name → CSS slug (filename without extension).
	 * Slugs map to assets/css/widgets/{slug}.css, built by
	 * `npm run build:widgets`.
	 */
	public static function css_map(): array {
		if ( null !== self::$css_map ) {
			return self::$css_map;
		}

		self::$css_map = (array) apply_filters( 'raw_addons_widget_css_map', [
			'SectionTitle'            => 'section-title',
			'Button'                  => 'button',
			'Slider'                  => 'slider',
			'Marquee'                 => 'marquee',
			'InfoBox'                 => 'info-box',
			'PricingTable'            => 'pricing-table',
			'Testimonial'             => 'testimonial',
			'PostGrid'                => 'post-grid',
			'ModernPostGrid'          => 'modern-post-grid',
			'CategoryBlock'           => 'category-block',
			'VideoIcon'               => 'video-icon',
			'Video'                   => 'video',
			'AjaxSearch'              => 'ajax-search',
			'Download'                => 'download',
			'NewsTicker'              => 'newsticker',
			'Team'                    => 'team',
			'SkillBars'               => 'skill-bars',
			'AdvancedHeading'         => 'advanced-heading',
			'ImageAccordion'          => 'image-accordion',
			'ImageGrid'               => 'image-grid',
			'Card'                    => 'card',
			'FlipBox'                 => 'flip-box',
			'HotSpot'                 => 'hot-spot',
			'GradientHeading'         => 'gradient-heading',
			'HoverBox'                => 'hover-box',
			'OffCanvas'               => 'off-canvas',
			'OnePageNav'              => 'one-page-nav',
			'Countdown'               => 'countdown',
			'AdvancedAccordion'       => 'advanced-accordion',
			'AdvancedTab'             => 'advanced-tab',
			'LightBox'                => 'light-box',
			'DualButton'              => 'dual-button',
			'FeatureList'             => 'feature-list',
			'ListGroup'               => 'list-group',
			'Timeline'                => 'timeline',
			'Breadcrumbs'             => 'breadcrumbs',
			'Review'                  => 'review',
			'StepFlow'                => 'step-flow',
			'LogoGrid'                => 'logo-grid',
			'TableOfContent'          => 'table-of-content',
			'DataTable'               => 'data-table',
			'SourceCode'              => 'source-code',
			'PDFViewer'               => 'pdf-viewer',
			'AgeGate'                 => 'age-gate',
			'Calendly'                => 'calendly',
			'AdvancedGoogleMap'       => 'advanced-google-map',
			'AnimatedLink'            => 'animated-link',
			'CreativeButton'          => 'creative-button',
			'SuperButton'             => 'super-button',
			'TitleTips'               => 'title-tips',
			'FunFactor'               => 'fun-factor',
			'TextScroll'              => 'text-scroll',
			'ScrollingImage'          => 'scrolling-image',
			'ImageHoverEffect'        => 'image-hover-effect',
			'ImageSwap'               => 'image-swap',
			'PhotoStack'              => 'photo-stack',
			'SingleImageScroll'       => 'single-image-scroll',
			'ImageStackGroup'         => 'image-stack-group',
			'JustifiedGrid'           => 'justified-grid',
			'MetroGrid'               => 'metro-grid',
			'LoopTab'                 => 'loop-tab',
			'MultiScroll'             => 'multi-scroll',
			'ScrollTabs'              => 'scroll-tabs',
			'ScrollSequence'          => 'scroll-sequence',
			'LordIcon'                => 'lord-icon',
			'ImageCarousel'           => 'image-carousel',
			'TeamCarousel'            => 'team-carousel',
			'TestimonialCarousel'     => 'testimonial-carousel',
			'AdvancedSlider'          => 'advanced-slider',
			'CreativeSlider'          => 'creative-slider',
			'RemoteCarousel'          => 'remote-carousel',
			'PromoBox'                => 'promo-box',
			'ComparisonTable'         => 'comparison-table',
			'PriceMenu'               => 'price-menu',
			'AdvancedPricingTable'    => 'advanced-pricing-table',
			'PricingTablePro'         => 'pricing-table-pro',
			'AdvancedComparisonTable' => 'advanced-comparison-table',
			'BarChart'                => 'bar-chart',
			'LineChart'               => 'line-chart',
			'PieDoughnutChart'        => 'pie-doughnut-chart',
			'PolarAreaChart'          => 'polar-area-chart',
			'RadarChart'              => 'radar-chart',
			'SocialIcon'              => 'social-icon',
			'SocialShare'             => 'social-share',
			'InstagramFeed'           => 'instagram-feed',
			'TwitterXFeed'            => 'twitter-x-feed',
			'FacebookFeed'            => 'facebook-feed',
			'TwitterCarousel'         => 'twitter-carousel',
			'ProductGrid'             => 'product-grid',
			'ProductCarousel'         => 'product-carousel',
			'ProductCategoryGrid'     => 'product-category-grid',
			'ProductAddToCart'        => 'product-add-to-cart',
			'MiniCart'                => 'mini-cart',
			'SideCart'                => 'side-cart',
			'ProductFilters'          => 'product-filters',
			'ProductQuickView'        => 'product-quick-view',
			'Wishlist'                => 'wishlist',
			'ProductCompare'          => 'product-compare',
			'CartPage'                => 'cart-page',
			'Checkout'                => 'checkout',
			'MyAccount'               => 'my-account',
			'ProductData'             => 'product-data',
			'ProductImages'           => 'product-images',
			'ProductReviews'          => 'product-reviews',
			'ProductTabs'             => 'product-tabs',
			'ProductRelated'          => 'product-related',
			'LoginForm'               => 'login-form',
			'RegistrationForm'        => 'registration-form',
			'PasswordReset'           => 'password-reset',
			'SearchForm'              => 'search-form',
			'NavMenu'                 => 'nav-menu',
			'MobileMenu'              => 'mobile-menu',
			'SiteLogo'                => 'site-logo',
			'PostTitle'               => 'post-title',
			'PostContent'             => 'post-content',
			'PostExcerpt'             => 'post-excerpt',
			'FeaturedImage'           => 'featured-image',
			'PostMeta'                => 'post-meta',
			'AuthorBox'               => 'author-box',
			'PostComments'            => 'post-comments',
		] );

		return self::$css_map;
	}

	/**
	 * Widget class name → JS slug. Several widgets may share one slug
	 * (all chart widgets share `chart-widgets`).
	 */
	public static function js_map(): array {
		if ( null !== self::$js_map ) {
			return self::$js_map;
		}

		self::$js_map = (array) apply_filters( 'raw_addons_widget_js_map', [
			'AdvancedAccordion' => 'advanced-accordion',
			'AdvancedGoogleMap' => 'advanced-google-map',
			'AdvancedTab'       => 'advanced-tab',
			'AgeGate'           => 'age-gate',
			'BarChart'          => 'chart-widgets',
			'LineChart'         => 'chart-widgets',
			'PieDoughnutChart'  => 'chart-widgets',
			'PolarAreaChart'    => 'chart-widgets',
			'RadarChart'        => 'chart-widgets',
			'Countdown'         => 'countdown',
			'CreativeButton'    => 'creative-button',
			'FlipBox'           => 'flip-box',
			'FunFactor'         => 'fun-factor',
			'ImageHoverEffect'  => 'image-hover-effect',
			'ImageSwap'         => 'image-swap',
			'JustifiedGrid'     => 'justified-grid',
			'LightBox'          => 'light-box',
			'LoopTab'           => 'loop-tab',
			'LordIcon'          => 'lord-icon',
			'MultiScroll'       => 'multi-scroll',
			'OffCanvas'         => 'off-canvas',
			'OnePageNav'        => 'one-page-nav',
			'PhotoStack'        => 'photo-stack',
			'PricingTablePro'   => 'pricing-table-pro',
			'ProductAddToCart'  => 'product-add-to-cart',
			'MiniCart'          => 'mini-cart',
			'SideCart'          => 'side-cart',
			'ProductFilters'    => 'product-filters',
			// The card's optional quick-view button lives in the shared card
			// partial, so every widget that renders a card needs the module —
			// not only the standalone Quick View widget. It no-ops on a page
			// with no trigger on it.
			'ProductQuickView'  => 'product-quick-view',
			'ProductGrid'       => 'product-quick-view',
			'ProductCarousel'   => 'product-quick-view',
			// Same story for the card's saved-list toggles — the wishlist heart
			// and the compare button share one module. Grid and Carousel are
			// already spoken for above, so leaving either of these two widgets
			// enabled is what ships the script, exactly as the card controls'
			// descriptions say.
			'Wishlist'          => 'product-list',
			'ProductCompare'    => 'product-list',
			'CartPage'          => 'cart-page',
			'ProductImages'     => 'product-images',
			'ProductTabs'       => 'product-tabs',
			// One module for the whole account-form family; leaving either widget
			// enabled is what ships it, the same many-to-one shape the saved-list
			// and chart widgets use.
			'LoginForm'         => 'auth-form',
			'RegistrationForm'  => 'auth-form',
			'PasswordReset'     => 'auth-form',
			'SearchForm'        => 'search-form',
			// One module for the whole menu family; leaving either widget enabled
			// is what ships it, the same many-to-one shape the account forms and
			// the saved lists use.
			'NavMenu'           => 'menu',
			'MobileMenu'        => 'menu',
			'PromoBox'          => 'promo-box',
			'RemoteCarousel'    => 'remote-carousel',
			'ScrollSequence'    => 'scroll-sequence',
			'ScrollTabs'        => 'scroll-tabs',
			'ScrollingImage'    => 'scrolling-image',
			'SingleImageScroll' => 'single-image-scroll',
			'SocialShare'       => 'social-share',
			'SourceCode'        => 'source-code',
			'TableOfContent'    => 'table-of-content',
			'TextScroll'        => 'text-scroll',
			'TitleTips'         => 'title-tips',
		] );

		return self::$js_map;
	}

	/**
	 * Widget groups, in the order they should appear.
	 *
	 * The same groups drive the Elementor editor panel categories and the
	 * sections of the Widgets tab in the settings screen — keep the labels in
	 * sync with MODULE_GROUPS in src/js/settings/components/sections/WidgetsSettings.jsx.
	 *
	 * @return array 'group-slug' => [ 'title' => string, 'icon' => string ]
	 */
	public static function categories(): array {
		if ( null !== self::$categories ) {
			return self::$categories;
		}

		self::$categories = (array) apply_filters( 'raw_addons_widget_categories', [
			'post-blog'     => [
				'title' => __( 'Raw Addons — Post & Blog', 'raw-addons' ),
				'icon'  => 'eicon-post-list',
			],
			'woocommerce'   => [
				'title' => __( 'Raw Addons — WooCommerce', 'raw-addons' ),
				'icon'  => 'eicon-woocommerce',
			],
			'forms'         => [
				'title' => __( 'Raw Addons — Forms', 'raw-addons' ),
				'icon'  => 'eicon-form-horizontal',
			],
			'theme'         => [
				'title' => __( 'Raw Addons — Theme Builder', 'raw-addons' ),
				'icon'  => 'eicon-site-identity',
			],
			'content'       => [
				'title' => __( 'Raw Addons — Content', 'raw-addons' ),
				'icon'  => 'eicon-t-letter',
			],
			'typography'    => [
				'title' => __( 'Raw Addons — Typography & Headings', 'raw-addons' ),
				'icon'  => 'eicon-heading',
			],
			'cards'         => [
				'title' => __( 'Raw Addons — Cards & Info Boxes', 'raw-addons' ),
				'icon'  => 'eicon-info-box',
			],
			'navigation'    => [
				'title' => __( 'Raw Addons — Navigation & Interactive', 'raw-addons' ),
				'icon'  => 'eicon-tabs',
			],
			'buttons'       => [
				'title' => __( 'Raw Addons — Buttons & CTA', 'raw-addons' ),
				'icon'  => 'eicon-button',
			],
			'image'         => [
				'title' => __( 'Raw Addons — Image & Gallery', 'raw-addons' ),
				'icon'  => 'eicon-gallery-grid',
			],
			'slider'        => [
				'title' => __( 'Raw Addons — Sliders & Carousels', 'raw-addons' ),
				'icon'  => 'eicon-slider-push',
			],
			'scroll'        => [
				'title' => __( 'Raw Addons — Scroll & Animation Effects', 'raw-addons' ),
				'icon'  => 'eicon-animation',
			],
			'social'        => [
				'title' => __( 'Raw Addons — Social Proof & Feeds', 'raw-addons' ),
				'icon'  => 'eicon-social-icons',
			],
			'pricing'       => [
				'title' => __( 'Raw Addons — Pricing & Comparison', 'raw-addons' ),
				'icon'  => 'eicon-price-table',
			],
			'charts'        => [
				'title' => __( 'Raw Addons — Charts', 'raw-addons' ),
				'icon'  => 'eicon-bar-chart',
			],
			'data'          => [
				'title' => __( 'Raw Addons — Data & Utilities', 'raw-addons' ),
				'icon'  => 'eicon-table',
			],
			'scrolltrigger' => [
				'title' => __( 'Raw Addons — ScrollTrigger (GSAP)', 'raw-addons' ),
				'icon'  => 'eicon-scroll',
			],
			// Fallback bucket, also the historical category id.
			self::DEFAULT_CATEGORY => [
				'title' => __( 'Raw Addons', 'raw-addons' ),
				'icon'  => 'fa fa-plug',
			],
		] );

		return self::$categories;
	}

	/**
	 * Widget class name → group slug.
	 *
	 * Pro widgets are listed too so a pro widget lands in the right editor
	 * category as soon as the pro plugin registers it.
	 */
	public static function category_map(): array {
		if ( null !== self::$category_map ) {
			return self::$category_map;
		}

		self::$category_map = (array) apply_filters( 'raw_addons_widget_category_map', [
			// Post & Blog.
			'PostGrid'                => 'post-blog',
			'ModernPostGrid'          => 'post-blog',
			'CategoryBlock'           => 'post-blog',
			'AjaxSearch'              => 'post-blog',
			'PostSlider'              => 'post-blog',
			'PostFlex'                => 'post-blog',
			'AdvancedSearch'          => 'post-blog',
			'LoopGrid'                => 'post-blog',

			// WooCommerce.
			'ProductGrid'             => 'woocommerce',
			'ProductCarousel'         => 'woocommerce',
			'ProductCategoryGrid'     => 'woocommerce',
			'ProductAddToCart'        => 'woocommerce',
			'MiniCart'                => 'woocommerce',
			'SideCart'                => 'woocommerce',
			'ProductFilters'          => 'woocommerce',
			'ProductQuickView'        => 'woocommerce',
			'Wishlist'                => 'woocommerce',
			'ProductCompare'          => 'woocommerce',
			'CartPage'                => 'woocommerce',
			'Checkout'                => 'woocommerce',
			'MyAccount'               => 'woocommerce',
			'ProductData'             => 'woocommerce',
			'ProductImages'           => 'woocommerce',
			'ProductReviews'          => 'woocommerce',
			'ProductTabs'             => 'woocommerce',
			'ProductRelated'          => 'woocommerce',

			// Forms.
			'LoginForm'               => 'forms',
			'RegistrationForm'        => 'forms',
			'PasswordReset'           => 'forms',
			'SearchForm'              => 'forms',

			// Theme builder.
			'NavMenu'                 => 'theme',
			'MobileMenu'              => 'theme',
			'SiteLogo'                => 'theme',
			'PostTitle'               => 'theme',
			'PostContent'             => 'theme',
			'PostExcerpt'             => 'theme',
			'FeaturedImage'           => 'theme',
			'PostMeta'                => 'theme',
			'AuthorBox'               => 'theme',
			'PostComments'            => 'theme',

			// Content.
			'SectionTitle'            => 'content',
			'Button'                  => 'content',
			'InfoBox'                 => 'content',
			'ListsItem'               => 'content',
			'Download'                => 'content',
			'Video'                   => 'content',
			'LightBox'                => 'content',
			'LordIcon'                => 'content',
			'AgeGate'                 => 'content',
			'Calendly'                => 'content',

			// Typography & Headings.
			'AdvancedHeading'         => 'typography',
			'GradientHeading'         => 'typography',
			'TitleTips'               => 'typography',
			'SkillBars'               => 'typography',
			'FunFactor'               => 'typography',
			'Breadcrumbs'             => 'typography',
			'Review'                  => 'typography',
			'AnimatedText'            => 'typography',

			// Cards & Info Boxes.
			'Card'                    => 'cards',
			'FeatureList'             => 'cards',
			'ListGroup'               => 'cards',
			'HoverBox'                => 'cards',
			'StepFlow'                => 'cards',
			'PromoBox'                => 'cards',

			// Navigation & Interactive.
			'OffCanvas'               => 'navigation',
			'OnePageNav'              => 'navigation',
			'Countdown'               => 'navigation',
			'AdvancedAccordion'       => 'navigation',
			'AdvancedTab'             => 'navigation',
			'LoopTab'                 => 'navigation',
			'Timeline'                => 'navigation',
			'HotSpot'                 => 'navigation',
			'AdvancedToggle'          => 'navigation',
			'ContentSwitcher'         => 'navigation',
			'ModalPopup'              => 'navigation',
			'MegaMenu'                => 'navigation',
			'Unfold'                  => 'navigation',
			'EventCalendar'           => 'navigation',

			// Buttons & CTA.
			'DualButton'              => 'buttons',
			'CreativeButton'          => 'buttons',
			'SuperButton'             => 'buttons',
			'AnimatedLink'            => 'buttons',

			// Image & Gallery.
			'ImageAccordion'          => 'image',
			'ImageGrid'               => 'image',
			'FlipBox'                 => 'image',
			'ImageHoverEffect'        => 'image',
			'ImageSwap'               => 'image',
			'PhotoStack'              => 'image',
			'SingleImageScroll'       => 'image',
			'ImageStackGroup'         => 'image',
			'JustifiedGrid'           => 'image',
			'MetroGrid'               => 'image',
			'Rotation360'             => 'image',

			// Sliders & Carousels.
			'Slider'                  => 'slider',
			'AdvancedSlider'          => 'slider',
			'CreativeSlider'          => 'slider',
			'ImageCarousel'           => 'slider',
			'TeamCarousel'            => 'slider',
			'TestimonialCarousel'     => 'slider',
			'RemoteCarousel'          => 'slider',
			'Marquee'                 => 'slider',

			// Scroll & Animation Effects.
			'NewsTicker'              => 'scroll',
			'Particals'               => 'scroll',
			'TextScroll'              => 'scroll',
			'ScrollingImage'          => 'scroll',
			'MultiScroll'             => 'scroll',
			'ScrollTabs'              => 'scroll',
			'ScrollSequence'          => 'scroll',
			'StickyVideo'             => 'scroll',

			// Social Proof & Feeds.
			'Team'                    => 'social',
			'Testimonial'             => 'social',
			'VideoIcon'               => 'social',
			'SocialIcon'              => 'social',
			'SocialShare'             => 'social',
			'InstagramFeed'           => 'social',
			'TwitterXFeed'            => 'social',
			'FacebookFeed'            => 'social',
			'TwitterCarousel'         => 'social',

			// Pricing & Comparison.
			'PricingTable'            => 'pricing',
			'AdvancedPricingTable'    => 'pricing',
			'PricingTablePro'         => 'pricing',
			'PriceMenu'               => 'pricing',
			'ComparisonTable'         => 'pricing',
			'AdvancedComparisonTable' => 'pricing',

			// Charts.
			'BarChart'                => 'charts',
			'LineChart'               => 'charts',
			'PieDoughnutChart'        => 'charts',
			'PolarAreaChart'          => 'charts',
			'RadarChart'              => 'charts',

			// Data & Utilities.
			'DataTable'               => 'data',
			'SourceCode'              => 'data',
			'PDFViewer'               => 'data',
			'TableOfContent'          => 'data',
			'AdvancedGoogleMap'       => 'data',
			'LogoGrid'                => 'data',
			'AdvancedDataTable'       => 'data',
			'BusinessHour'            => 'data',
			'HorizontalTimeline'      => 'data',

			// ScrollTrigger (GSAP) — pro.
			'AnimatedHeading'         => 'scrolltrigger',
			'ScrollReveal'            => 'scrolltrigger',
			'ParallaxImage'           => 'scrolltrigger',
			'ImageReveal'             => 'scrolltrigger',
			'HorizontalScroll'        => 'scrolltrigger',
			'AnimatedCounter'         => 'scrolltrigger',
			'BeforeAfter'             => 'scrolltrigger',
			'SvgDrawing'              => 'scrolltrigger',
		] );

		return self::$category_map;
	}

	/**
	 * Elementor category id for a group slug.
	 *
	 * The default group keeps the historical `{prefix}-widgets` id so layouts
	 * built before the split keep resolving.
	 */
	public static function category_id( string $slug ): string {
		$slug = self::DEFAULT_CATEGORY === $slug ? 'widgets' : $slug;

		return RAW_ADDONS_PREFIX . '-' . $slug;
	}

	/**
	 * Elementor category id a widget belongs to.
	 *
	 * @param string|object $widget Widget class name or instance.
	 */
	public static function category_for( $widget ): string {
		$widget = is_object( $widget ) ? get_class( $widget ) : (string) $widget;

		$map    = self::category_map();
		$lookup = self::short_name( $widget );
		$slug   = $map[ $lookup ] ?? self::DEFAULT_CATEGORY;

		if ( ! isset( self::categories()[ $slug ] ) ) {
			$slug = self::DEFAULT_CATEGORY;
		}

		return self::category_id( $slug );
	}

	/**
	 * The saved settings array.
	 */
	public static function settings(): array {
		if ( null === self::$settings ) {
			self::$settings = (array) get_option( self::SETTINGS_OPTION, [] );
		}
		return self::$settings;
	}

	/**
	 * Whether a widget is enabled. Widgets with no setting key, and widgets
	 * whose key has never been saved, default to enabled.
	 *
	 * Accepts anything the `raw_addons_elemetor_widgets` filter may put in the
	 * list — a plain name, a fully qualified class name, or an instance.
	 *
	 * @param string|object $widget Widget class name or instance.
	 */
	public static function is_enabled( $widget ): bool {
		$widget = is_object( $widget ) ? get_class( $widget ) : (string) $widget;

		$map      = self::setting_map();
		$lookup   = self::short_name( $widget );
		$settings = self::settings();

		if ( ! isset( $map[ $lookup ] ) ) {
			return true;
		}

		$key = $map[ $lookup ];

		if ( ! isset( $settings[ $key ] ) ) {
			return true;
		}

		return ! empty( $settings[ $key ] );
	}

	/**
	 * Strips the namespace from a fully qualified widget class name.
	 */
	public static function short_name( string $widget ): string {
		$pos = strrpos( $widget, '\\' );
		return false === $pos ? $widget : substr( $widget, $pos + 1 );
	}

	/**
	 * Clears the per-request caches. Only needed after settings are written
	 * inside the same request (e.g. the AJAX save handler).
	 */
	public static function flush(): void {
		self::$settings     = null;
		self::$setting_map  = null;
		self::$css_map      = null;
		self::$js_map       = null;
		self::$categories   = null;
		self::$category_map = null;
	}
}