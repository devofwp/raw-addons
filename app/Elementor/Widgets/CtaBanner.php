<?php
/**
 * CTA Banner: a rounded call-to-action card with a title, text and buttons.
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

class CtaBanner extends ElementorBase {

	use UiKitTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'CTA Banner', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-cta-banner';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-megaphone';
	}

	public function get_keywords() {
		return [ 'cta', 'call to action', 'banner', 'band', 'signup', 'buttons' ];
	}

	protected function register_controls() {
		$this->start_controls_section( 'sec_content', [ 'label' => esc_html__( 'Content', 'raw-addons' ) ] );
		$this->add_control( 'title', [ 'label' => esc_html__( 'Title', 'raw-addons' ), 'type' => Controls_Manager::TEXTAREA, 'rows' => 2, 'default' => esc_html__( 'Ready when you are.', 'raw-addons' ), 'dynamic' => [ 'active' => true ] ] );
		$this->add_control(
			'title_tag',
			[
				'label'   => esc_html__( 'Title Tag', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => [ 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'div' => 'div' ],
			]
		);
		$this->add_control( 'description', [ 'label' => esc_html__( 'Text', 'raw-addons' ), 'type' => Controls_Manager::TEXTAREA, 'default' => esc_html__( 'Start free today and upgrade when a page needs more.', 'raw-addons' ), 'dynamic' => [ 'active' => true ] ] );
		$this->rui_buttons_control(
			'buttons',
			[
				[ 'text' => esc_html__( 'Compare plans', 'raw-addons' ), 'style' => 'light', 'link' => [ 'url' => '#' ] ],
				[ 'text' => esc_html__( 'Get started', 'raw-addons' ), 'style' => 'accent', 'link' => [ 'url' => '#' ] ],
			],
			[ 'separator' => 'before' ]
		);
		$this->end_controls_section();

		$this->start_controls_section( 'sec_box', [ 'label' => esc_html__( 'Box', 'raw-addons' ) ] );
		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Layout', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'row',
				'options' => [
					'row'    => esc_html__( 'Text left, buttons right', 'raw-addons' ),
					'center' => esc_html__( 'Centred', 'raw-addons' ),
				],
			]
		);
		$this->add_control(
			'glow',
			[
				'label'        => esc_html__( 'Colour Glow', 'raw-addons' ),
				'description'  => esc_html__( 'Two soft accent glows in opposite corners.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);
		$this->rui_scheme_control( 'dark' );
		$this->end_controls_section();

		$this->start_controls_section( 'sec_style_box', [ 'label' => esc_html__( 'Box', 'raw-addons' ), 'tab' => Controls_Manager::TAB_STYLE ] );
		$this->add_control( 'box_bg', [ 'label' => esc_html__( 'Background', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rcb' => 'background-color: {{VALUE}};' ] ] );
		$this->add_control( 'glow_1', [ 'label' => esc_html__( 'Glow 1', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rcb' => '--rcb-glow-1: {{VALUE}};' ], 'condition' => [ 'glow' => 'yes' ] ] );
		$this->add_control( 'glow_2', [ 'label' => esc_html__( 'Glow 2', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rcb' => '--rcb-glow-2: {{VALUE}};' ], 'condition' => [ 'glow' => 'yes' ] ] );
		$this->add_responsive_control(
			'box_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .rcb' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);
		$this->add_control(
			'box_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
				'selectors'  => [ '{{WRAPPER}} .rcb' => 'border-radius: {{SIZE}}{{UNIT}};' ],
			]
		);
		$this->end_controls_section();

		$this->rui_colors_section( [ 'accent', 'title', 'text' ] );
		$this->rui_text_style_section( 'title', esc_html__( 'Title', 'raw-addons' ), '.rcb-title' );
		$this->rui_text_style_section( 'desc', esc_html__( 'Text', 'raw-addons' ), '.rcb-desc' );
		$this->rui_buttons_style_section();
	}

	protected function render() {
		Fns::get_template( 'elementor/cta-banner/default', $this->get_settings_for_display() );
	}
}
