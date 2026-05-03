<?php
/**
 * @author  radiustheme
 * @since   1.0
 * @version 1.0
 */

namespace TLPFoodMenu\Controllers;

use TLPFoodMenu\Helper\Fns;
use TLPFoodMenu\Traits\SingletonTraits;
use TLPFoodMenu\Elementor\Core\ElementorCore;
use TLPFoodMenu\Modules\IconList;

use TLPFoodMenu\Factory\ElementorFactory;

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
		$this->version = ( defined( 'WP_DEBUG' ) && WP_DEBUG ) ? time() : TLP_FOOD_MENU_VERSION;

		ElementorCore::instance();
		ElementorFactory::elementor_ajax();

		add_action( 'elementor/widgets/register', [ $this, 'register_widget' ] );
		add_action( 'elementor/elements/categories_registered', [ $this, 'widget_category' ] );
		add_action( 'elementor/editor/before_enqueue_scripts', [ $this, 'editor_scripts' ] );
		add_action( 'elementor/editor/after_enqueue_styles', [ $this, 'editor_style' ] );
		add_action( 'elementor/controls/register', [ $this, 'register_new_control' ] );
		add_action( 'elementor/icons_manager/additional_tabs', [ $this, 'icon_support' ] );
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
			'food_menu_elemetor_widgets',
			[
				'SectionTitle',
				'Button',
				'Slider',
				'Marquee',
				'InfoBox',
				'PricingTable',
				'Testimonial',
				'PostGrid',
				'CategoryBlock',
				'VideoIcon',
				'AjaxSearch',
				'Download',
				'ListsItem',
				'NewsTicker',
				'Team',
				'Particals',
				// 'Test',
			]
		);

		ElementorFactory::register_widget( $widgets );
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
		wp_enqueue_style( 'foodmenu-el-editor', Fns::get_assets_url( 'css/admin/el-editor.css' ), null, $this->version );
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
			'foodmenu-editor-script',
			Fns::get_assets_url( 'js/admin/el-editor.js' ),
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
	 * Register a custom widget category for Food Menu.
	 *
	 * Adds a new category to group custom widgets under a distinct label.
	 *
	 * @param \Elementor\Elements_Manager $elements_manager The Elementor elements manager instance.
	 *
	 * @return void
	 * @since 1.0
	 */
	public function widget_category( $elements_manager ) {
		$id                = TLP_FOOD_MENU_PREFIX . '-widgets';
		$categories[ $id ] = [
			'title' => __( 'Food Menu', 'tlp-food-menu' ),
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
		$tabs['foodmenu-icons'] = [
			'name'          => 'raw-icons',
			'label'         => esc_html__( 'Raw Icons', 'tlp-food-menu' ),
			'labelIcon'     => 'fab fa-elementor',
			'prefix'        => 'raw-icon-',
			'displayPrefix' => 'raw-icon',
			'url'           => TLP_FOOD_MENU_BASE_URL . '/assets/css/raw-icons.css',
			'fetchJson'     => TLP_FOOD_MENU_BASE_URL . '/assets/fonts/raw-icons.js?v=' . TLP_FOOD_MENU_BASE_URL,
			'native'        => false,
			'ver'           => '1.0',
		];

		$tabs['lucide-icons'] = [
			'name'          => 'lucide-icons',
			'label'         => esc_html__( 'Lucide Icons', 'tlp-food-menu' ),
			'labelIcon'     => 'icon-sparkles',
			'prefix'        => 'icon-',
			'displayPrefix' => 'icon',
			'url'           => TLP_FOOD_MENU_BASE_URL . 'assets/fonts/lucid/lucide.css',
			'fetchJson'     => TLP_FOOD_MENU_BASE_URL . 'assets/fonts/lucid/lucide-icons.js?v=' . TLP_FOOD_MENU_VERSION,
			'native'        => false,
			'ver'           => TLP_FOOD_MENU_VERSION,
		];

		return $tabs;
	}
}
