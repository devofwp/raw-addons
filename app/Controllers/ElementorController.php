<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Controllers;

use RawAddons\Helper\Fns;
use RawAddons\Traits\SingletonTraits;
use RawAddons\Elementor\Core\ElementorCore;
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

	private $version = null;

	public function __construct() {
		$this->version = ( defined( 'WP_DEBUG' ) && WP_DEBUG ) ? time() : RAW_ADDONS;

		ElementorCore::instance();
		ElementorFactory::elementor_ajax();

		add_action( 'elementor/widgets/register', [ $this, 'register_widget' ] );
		add_action( 'elementor/elements/categories_registered', [ $this, 'widget_category' ] );
		add_action( 'elementor/editor/before_enqueue_scripts', [ $this, 'editor_scripts' ] );
		add_action( 'elementor/editor/after_enqueue_styles', [ $this, 'editor_style' ] );
		add_action( 'elementor/controls/register', [ $this, 'register_new_control' ] );
		add_action( 'elementor/icons_manager/additional_tabs', [ $this, 'fontello_support' ] );
	}

	public function register_widget() {
		$widgets = apply_filters( 'raw_addons_elemetor_widgets', [
			'SectionTitle',
			'Button',
			'Slider',
			'Shape',
			'Counter',
			'Marquee',
			'Rating',
			'InfoBox',
			'PricingTable',
			'PricingTab',
			'Testimonial',
			'PostGrid',
			'PostFlex',
			'PostSlider',
			'CategoryBlock',
			'VideoIcon',
			'SocialIcon',
			'ContactInfo',
			'SiteLogo',
			'SiteMenu',
			'MenuIcons',
			'AjaxSearch',
			'Download',
			'ListsItem',
			'NewsTicker',
			'Team',
			'Particals',
//			'Test',
		] );

		ElementorFactory::register_widget( $widgets );
	}

	/**
	 * Elementor Editor Style
	 * @return void
	 */
	public function editor_style() {
		wp_enqueue_style( 'rawadd-el-editor', Fns::get_assets_url( 'css/admin/el-editor.css' ), null, $this->version );
	}

	/**
	 * Editor JS.
	 *
	 * @return void
	 */
	public function editor_scripts() {

		wp_enqueue_script(
			'rawadd-editor-script',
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
	 * Register Controls
	 *
	 * @param $controls_manager
	 *
	 * @return void
	 */
	public function register_new_control( $controls_manager ) {
		ElementorFactory::register_new_control( $controls_manager );
	}


	/**
	 * Register Elementor category
	 *
	 * @param $elements_manager
	 *
	 * @return void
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
	 * Adding custom icon to icon control in Elementor
	 */
	public function fontello_support( $tabs = [] ) {
		// Append new icons
		$tabs['rawadd-icons'] = [
			'name'          => 'raw-icons',
			'label'         => esc_html__( 'Raw Icons', 'raw-addons' ),
			'labelIcon'     => 'fab fa-elementor',
			'prefix'        => '',
			'displayPrefix' => '',
			'url'           => RAW_ADDONS_BASE_URL . '/assets/css/raw-icons.css',
			'icons'         => array_keys( IconList::raw_icons() ),
			'ver'           => '1.0',
		];

		return $tabs;
	}

}
