<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Controllers;

use RawAddons\Helper\Fns;
use RawAddons\Traits\SingletonTraits;
use RawAddons\Elementor\Core\ElementorCore;
use RawAddons\Elementor\Extensions\ExtensionLoader;
use RawAddons\Managers\JsManager;
use RawAddons\Managers\WidgetRegistry;
use RawAddons\Modules\IconList;

use RawAddons\Factory\ElementorFactory;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ElementorController Class
 */
class ElementorController {

	use SingletonTraits;

	/**
	 * Plugin version.
	 *
	 * @var string
	 */
	private $version;

	/**
	 * ElementorController constructor.
	 *
	 * Initializes plugin version, core components, and hooks for Elementor integration.
	 *
	 * @since 1.0
	 */
	public function __construct() {
		$this->version = ( defined( 'WP_DEBUG' ) && WP_DEBUG ) ? time() : RAW_ADDONS_VERSION;

		ElementorCore::instance();
		ElementorFactory::elementor_ajax();
		ExtensionLoader::instance();

		add_action( 'elementor/widgets/register', [ $this, 'register_widget' ] );
		add_action( 'elementor/elements/categories_registered', [ $this, 'widget_category' ] );
		add_action( 'elementor/editor/before_enqueue_scripts', [ $this, 'editor_scripts' ] );
		add_action( 'elementor/editor/after_enqueue_styles', [ $this, 'editor_style' ] );
		add_action( 'elementor/controls/register', [ $this, 'register_new_control' ] );
		add_action( 'elementor/icons_manager/additional_tabs', [ $this, 'icon_support' ] );

		// Feature bundle: frontend + editor preview iframe.
		add_action( 'elementor/frontend/after_enqueue_scripts', [ $this, 'enqueue_feature_assets' ] );
		add_action( 'elementor/preview/enqueue_scripts', [ $this, 'enqueue_feature_assets' ] );
	}

	/**
	 * Enqueue the Elementor feature bundle (handlers + styles).
	 *
	 * Loaded both on the live page and inside Elementor's editor preview
	 * iframe so the controls light up immediately when toggled.
	 *
	 * JsManager loads the merged per-widget JS (built by npm run build:widgets-js).
	 * The particles widget is webpack-built and enqueued separately.
	 * The legacy elementor-features.js bundle is used as a fallback when
	 * per-widget JS files have not been built yet.
	 *
	 * @return void
	 */
	public function enqueue_feature_assets() {
		wp_enqueue_style(
			'raw-addons-elementor-features',
			RAW_ADDONS_BASE_URL . 'assets/css/elementor-features.css',
			[],
			$this->version
		);

		$js_manager = JsManager::instance();

		// Particles uses dynamic import() so it is built by webpack as a
		// separate entry and always loaded alongside the merged widget JS.
		$js_manager->enqueue_particles();

		// Load merged per-widget JS (or individual files as fallback).
		// Falls back to the legacy bundle if the assets/js/widgets/ dir is empty.
		$has_widget_js = $js_manager->enqueue();

		if ( ! $has_widget_js ) {
			wp_enqueue_script(
				'raw-addons-elementor-features',
				RAW_ADDONS_BASE_URL . 'assets/js/elementor-features.js',
				[],
				$this->version,
				true
			);
		}
	}

	/**
	 * Register custom Elementor widgets.
	 *
	 * Uses a filter to allow third-party modification of the widget list.
	 *
	 * @return void
	 * @since 1.0
	 */
	public function register_widget() {


		$widgets = apply_filters(
			'raw_addons_elemetor_widgets',
			value: [
				'SectionTitle',
				'Button',
				'Slider',
				'Marquee',
				'InfoBox',
				'PricingTable',
				'Testimonial',
				'PostGrid',
				'ModernPostGrid',
				'CategoryBlock',
				'VideoIcon',
				'Video',
				'AjaxSearch',
				'Download',
				'ListsItem',
				'NewsTicker',
				'Team',
				'Particals',
				'SkillBars',
				'AdvancedHeading',
				'ImageAccordion',
				'ImageGrid',
				'Card',
				'FlipBox',
				'HotSpot',
				'GradientHeading',
				'HoverBox',
				'OffCanvas',
				'OnePageNav',
				'Countdown',
				'AdvancedAccordion',
				'AdvancedTab',
				'LightBox',
				'DualButton',
				'FeatureList',
				'ListGroup',
				'Timeline',
				'Breadcrumbs',
				'Review',
				'StepFlow',
				'LogoGrid',
				'TableOfContent',
				'DataTable',
				'SourceCode',
				'PDFViewer',
				'AgeGate',
				'Calendly',
				'AdvancedGoogleMap',
				'AnimatedLink',
				'CreativeButton',
				'SuperButton',
				'TitleTips',
				'FunFactor',
				'TextScroll',
				'ScrollingImage',
				'ImageHoverEffect',
				'ImageSwap',
				'PhotoStack',
				'SingleImageScroll',
				'ImageStackGroup',
				'JustifiedGrid',
				'MetroGrid',
				'LoopTab',
				'MultiScroll',
				'ScrollTabs',
				'ScrollSequence',
				'LordIcon',
				'ImageCarousel',
				'TeamCarousel',
				'TestimonialCarousel',
				'AdvancedSlider',
				'CreativeSlider',
				'RemoteCarousel',
				'PromoBox',
				'ComparisonTable',
				'PriceMenu',
				'AdvancedPricingTable',
				'PricingTablePro',
				'AdvancedComparisonTable',
				'BarChart',
				'LineChart',
				'PieDoughnutChart',
				'PolarAreaChart',
				'RadarChart',
				'SocialIcon',
				'SocialShare',
				'InstagramFeed',
				'TwitterXFeed',
				'FacebookFeed',
				'TwitterCarousel',
				'ProductGrid',
				'ProductCarousel',
				'ProductCategoryGrid',
				'ProductAddToCart',
				'MiniCart',
				'SideCart',
				'ProductFilters',
				'ProductQuickView',
				'Wishlist',
				'ProductCompare',
				'CartPage',
				'Checkout',
				'MyAccount',
				'ProductData',
				'ProductImages',
				'ProductReviews',
				'ProductTabs',
				'ProductRelated',
				'LoginForm',
				'RegistrationForm',
				'PasswordReset',
				'SearchForm',
				'NavMenu',
				'MobileMenu',
				'SiteLogo',
				'PostTitle',
				'PostContent',
				'PostExcerpt',
				'FeaturedImage',
				'PostMeta',
				'AuthorBox',
				'PostComments',
			]
		);

		$widgets = $this->filter_disabled_widgets( $widgets );

		ElementorFactory::register_widget( $widgets );
	}

	/**
	 * Filter out disabled widgets based on settings.
	 *
	 * The widget → setting map lives in WidgetRegistry so that widget
	 * registration, CSS merging and JS merging all read the same list —
	 * including entries a pro plugin adds through the
	 * `raw_addons_widget_setting_map` filter, which this method used to miss
	 * because it kept a private copy of the map.
	 *
	 * @param array $widgets List of widget class names.
	 *
	 * @return array Filtered widget list.
	 */
	private function filter_disabled_widgets( array $widgets ): array {
		return array_filter( $widgets, [ WidgetRegistry::class, 'is_enabled' ] );
	}

	/**
	 * Enqueue custom styles for Elementor editor.
	 *
	 * Loads the plugin's editor-specific CSS file.
	 *
	 * @return void
	 * @since 1.0
	 */
	public function editor_style() {
		wp_enqueue_style( 'raw-addons-el-editor', RAW_ADDONS_BASE_URL . 'assets/css/el-editor.css', null, $this->version );
		wp_enqueue_style( 'lucide-icons', RAW_ADDONS_BASE_URL . 'assets/fonts/lucid/lucide.css', [], $this->version );
	}

	/**
	 * Enqueue custom scripts for Elementor editor.
	 *
	 * Loads necessary JavaScript files for extended editor functionality.
	 *
	 * @return void
	 * @since 1.0
	 */
	public function editor_scripts() {
		wp_enqueue_script(
			'raw-addons-editor-script',
			RAW_ADDONS_BASE_URL . 'assets/js/el-editor.js',
			[
				'jquery',
				'elementor-editor',
				'jquery-elementor-select2',
			],
			$this->version,
			true
		);
	}

	/**
	 * Register new custom Elementor controls.
	 *
	 * Adds additional control types via the ElementorFactory.
	 *
	 * @param \Elementor\Controls_Manager $controls_manager The Elementor controls manager instance.
	 *
	 * @return void
	 * @since 1.0
	 */
	public function register_new_control( $controls_manager ) {
		ElementorFactory::register_new_control( $controls_manager );
	}

	/**
	 * Register the Raw Addons widget categories.
	 *
	 * One category per widget group (see WidgetRegistry::categories), so the
	 * editor panel mirrors the grouping used on the settings screen instead of
	 * dropping all 89 widgets into a single "Raw Addons" section.
	 *
	 * @param \Elementor\Elements_Manager $elements_manager The Elementor elements manager instance.
	 *
	 * @return void
	 * @since 1.0
	 */
	public function widget_category( $elements_manager ) {
		$categories = [];

		foreach ( WidgetRegistry::categories() as $slug => $category ) {
			$categories[ WidgetRegistry::category_id( $slug ) ] = [
				'title' => $category['title'],
				'icon'  => $category['icon'] ?? 'fa fa-plug',
			];
		}

		$get_all_categories = $elements_manager->get_categories();
		$categories         = array_merge( $categories, $get_all_categories );
		$set_categories     = function ( $categories ) {
			$this->categories = $categories;
		};

		$set_categories->call( $elements_manager, $categories );
	}

	/**
	 * Add support for custom Fontello icon set in Elementor icon manager.
	 *
	 * Registers a new icon tab with Raw Icons.
	 *
	 * @param array $tabs Existing icon manager tabs.
	 *
	 * @return array Modified icon manager tabs including Raw Icons.
	 * @since 1.0
	 */
	public function icon_support( $tabs = [] ): array {
		/*$tabs['raw-addons-icons'] = [
			'name'          => 'raw-icons',
			'label'         => esc_html__( 'Raw Icons', 'raw-addons' ),
			'labelIcon'     => 'fab fa-elementor',
			'prefix'        => 'icon-',
			'displayPrefix' => 'raw-icon',
			'url'           => RAW_ADDONS_BASE_URL . '/assets/css/raw-icons.css',
			'fetchJson'     => RAW_ADDONS_BASE_URL . '/assets/fonts/raw-icons.js?v=' . RAW_ADDONS_BASE_URL,
			'native'        => false,
			'ver'           => '1.0',
		];*/

		$tabs['lucide-icons'] = [
			'name'          => 'lucide-icons',
			'label'         => esc_html__( 'Lucide Icons', 'raw-addons' ),
			'labelIcon'     => 'icon-sparkles',
			'prefix'        => 'lucide-',
			'displayPrefix' => 'lucide',
			'url'           => RAW_ADDONS_BASE_URL . 'assets/fonts/lucid/lucide.css',
			'fetchJson'     => RAW_ADDONS_BASE_URL . 'assets/fonts/lucid/lucide-icons.js?v=' . RAW_ADDONS_VERSION,
			'native'        => false,
			'ver'           => RAW_ADDONS_VERSION,
		];

		return $tabs;
	}
}
