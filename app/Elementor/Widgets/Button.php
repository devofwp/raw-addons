<?php
/**
 * @author  radiustheme
 * @since   1.0
 * @version 1.0
 */

namespace TLPFoodMenu\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use TLPFoodMenu\Abstracts\ElementorBase;
use TLPFoodMenu\Helper\Fns;
use TLPFoodMenu\Traits\ButtonTraits;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Button Class
 */
class Button extends ElementorBase {

	use ButtonTraits;

	/**
	 * Class Constructor
	 *
	 * @param $data
	 * @param $args
	 *
	 * @throws \Exception
	 */
	public function __construct( $data = [], $args = null ) {
		$this->foodmenu_name = esc_html__( 'Button', 'tlp-food-menu' );
		$this->foodmenu_base = 'foodmenu-button';
		parent::__construct( $data, $args );
	}

	/**
	 * Register Controls
	 *
	 * @return void
	 */
	protected function register_controls() {
		/**
		 * General Settings
		 */
		$this->start_controls_section(
			'sec_general',
			[
				'label' => esc_html__( 'General', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->traits_btn_layout( $this );
		$this->end_controls_section();

		/**
		 * Button Settings
		 */
		$this->start_controls_section(
			'button_settings',
			[
				'label' => esc_html__( 'Button Settings', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->traits_btn_settings( $this );
		$this->end_controls_section();

		/**
		 * Button Icon Settings
		 */
		$this->start_controls_section(
			'icon_settings',
			[
				'label'     => esc_html__( 'Icon Settings', 'tlp-food-menu' ),
				'tab'       => Controls_Manager::TAB_STYLE,
			]
		);

		$this->traits_btn_icon_settings( $this );
		$this->end_controls_section();
	}


	/**
	 * Content Render
	 *
	 * @return void
	 */
	protected function render() {
		$data = $this->get_settings();
		$this->traits_btn_render( $data );
	}

}