<?php
/**
 * Button Group: one or more buttons in a row (accent, dark, white, outline,
 * ghost or text link), using the same buttons as the other UI kit widgets.
 *
 * @package RawAddons
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Elementor\FieldsTraits\UiKitTrait;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ButtonGroup extends ElementorBase {

	use UiKitTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Button Group', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-button-group';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-rectangle-ellipsis';
	}

	public function get_keywords() {
		return [ 'buttons', 'button group', 'cta', 'links', 'actions' ];
	}

	protected function register_controls() {
		$this->start_controls_section( 'sec_content', [ 'label' => esc_html__( 'Buttons', 'raw-addons' ) ] );
		$this->rui_buttons_control(
			'buttons',
			[
				[ 'text' => esc_html__( 'Get started', 'raw-addons' ), 'style' => 'accent', 'link' => [ 'url' => '#' ] ],
				[ 'text' => esc_html__( 'Learn more', 'raw-addons' ), 'style' => 'line', 'link' => [ 'url' => '#' ] ],
			]
		);
		$this->add_responsive_control(
			'align',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [ 'title' => esc_html__( 'Left', 'raw-addons' ), 'icon' => 'eicon-text-align-left' ],
					'center'     => [ 'title' => esc_html__( 'Center', 'raw-addons' ), 'icon' => 'eicon-text-align-center' ],
					'flex-end'   => [ 'title' => esc_html__( 'Right', 'raw-addons' ), 'icon' => 'eicon-text-align-right' ],
					'space-between' => [ 'title' => esc_html__( 'Spread', 'raw-addons' ), 'icon' => 'eicon-text-align-justify' ],
				],
				'selectors' => [ '{{WRAPPER}} .rui-btns' => 'justify-content: {{VALUE}};' ],
			]
		);
		$this->add_control(
			'hide_on_tablet',
			[
				'label'       => esc_html__( 'Hide Outline And Link Buttons On Tablet And Phone', 'raw-addons' ),
				'description' => esc_html__( 'Keeps a header tidy on small screens: only the solid buttons stay.', 'raw-addons' ),
				'type'        => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			]
		);
		$this->rui_scheme_control();
		$this->end_controls_section();

		$this->rui_colors_section( [ 'accent' ] );
		$this->rui_buttons_style_section();
	}

	protected function render() {
		Fns::get_template( 'elementor/button-group/default', $this->get_settings_for_display() );
	}
}
