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
			]
		);

		$widgets = $this->filter_disabled_widgets( $widgets );

		ElementorFactory::register_widget( $widgets );
	}

	/**
	 * Filter out disabled widgets based on settings.
	 *
	 * @param array $widgets List of widget class names.
	 *
	 * @return array Filtered widget list.
	 */
	private function filter_disabled_widgets( array $widgets ): array {
		$settings = get_option( 'raw_addons_settings', [] );

		$widget_setting_map = [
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
			// ScrollTrigger Widgets (pro).
			'AnimatedHeading'         => 'rawadd_module_animated_heading',
			'ScrollReveal'            => 'rawadd_module_scroll_reveal',
			'ParallaxImage'           => 'rawadd_module_parallax_image',
			'ImageReveal'             => 'rawadd_module_image_reveal',
			'HorizontalScroll'        => 'rawadd_module_horizontal_scroll',
			'AnimatedCounter'         => 'rawadd_module_animated_counter',
			'BeforeAfter'             => 'rawadd_module_before_after',
			'SvgDrawing'              => 'rawadd_module_svg_drawing',
			// Free widget missing from original map.
			'Video'                   => 'rawadd_module_video',
			// Pro-only widgets.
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
		];

		return array_filter( $widgets, function ( $widget ) use ( $settings, $widget_setting_map ) {
			$lookup = ( strpos( $widget, '\\' ) !== false )
				? substr( $widget, strrpos( $widget, '\\' ) + 1 )
				: $widget;

			if ( ! isset( $widget_setting_map[ $lookup ] ) ) {
				return true;
			}

			$key = $widget_setting_map[ $lookup ];

			if ( ! isset( $settings[ $key ] ) ) {
				return true;
			}

			return ! empty( $settings[ $key ] );
		} );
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
	 * Register a custom widget category for Raw Addons.
	 *
	 * Adds a new category to group custom widgets under a distinct label.
	 *
	 * @param \Elementor\Elements_Manager $elements_manager The Elementor elements manager instance.
	 *
	 * @return void
	 * @since 1.0
	 */
	public function widget_category( $elements_manager ) {
		$id                = RAW_ADDONS_PREFIX . '-widgets';
		$categories[ $id ] = [
			'title' => __( 'Raw Addons', 'raw-addons' ),
			'icon'  => 'fa fa-plug',
		];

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
