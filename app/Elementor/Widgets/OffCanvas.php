<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class OffCanvas extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Off Canvas', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-off-canvas';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-panel-left';
	}

	public function get_keywords() {
		return [ 'off canvas', 'offcanvas', 'sidebar', 'panel', 'drawer', 'overlay', 'modal' ];
	}

	protected function register_controls() {
		$this->trigger_section();
		$this->panel_section();
		$this->style_trigger();
		$this->style_panel();
		$this->style_overlay();
	}

	protected function trigger_section() {
		$this->start_controls_section(
			'sec_trigger',
			[
				'label' => esc_html__( 'Trigger Button', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'trigger_type',
			[
				'label'   => esc_html__( 'Trigger Type', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'button',
				'options' => [
					'button'    => esc_html__( 'Button', 'raw-addons' ),
					'icon-only' => esc_html__( 'Icon Only', 'raw-addons' ),
					'text-only' => esc_html__( 'Text Only', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'trigger_text',
			[
				'label'       => esc_html__( 'Button Text', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Open Menu', 'raw-addons' ),
				'label_block' => true,
				'condition'   => [ 'trigger_type' => [ 'button', 'text-only' ] ],
			]
		);

		$this->add_control(
			'trigger_icon',
			[
				'label'     => esc_html__( 'Icon', 'raw-addons' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [ 'value' => 'fas fa-bars', 'library' => 'fa-solid' ],
				'condition' => [ 'trigger_type' => [ 'button', 'icon-only' ] ],
			]
		);

		$this->add_control(
			'trigger_icon_position',
			[
				'label'     => esc_html__( 'Icon Position', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'before',
				'options'   => [
					'before' => esc_html__( 'Before Text', 'raw-addons' ),
					'after'  => esc_html__( 'After Text', 'raw-addons' ),
				],
				'condition' => [ 'trigger_type' => 'button' ],
			]
		);

		$this->add_responsive_control(
			'trigger_align',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [ 'title' => __( 'Left', 'raw-addons' ), 'icon' => 'eicon-h-align-left' ],
					'center' => [ 'title' => __( 'Center', 'raw-addons' ), 'icon' => 'eicon-h-align-center' ],
					'right'  => [ 'title' => __( 'Right', 'raw-addons' ), 'icon' => 'eicon-h-align-right' ],
				],
				'selectors' => [ '{{WRAPPER}} .raw-addons-off-canvas' => 'text-align: {{VALUE}};' ],
				'toggle'    => true,
			]
		);

		$this->end_controls_section();
	}

	protected function panel_section() {
		$this->start_controls_section(
			'sec_panel',
			[
				'label' => esc_html__( 'Panel', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'panel_position',
			[
				'label'   => esc_html__( 'Panel Position', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'right',
				'options' => [
					'left'   => esc_html__( 'Left', 'raw-addons' ),
					'right'  => esc_html__( 'Right', 'raw-addons' ),
					'top'    => esc_html__( 'Top', 'raw-addons' ),
					'bottom' => esc_html__( 'Bottom', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'panel_content',
			[
				'label'   => esc_html__( 'Panel Content', 'raw-addons' ),
				'type'    => Controls_Manager::WYSIWYG,
				'default' => '<h3>' . esc_html__( 'Off Canvas Panel', 'raw-addons' ) . '</h3><p>' . esc_html__( 'Add your content here. You can use any HTML or shortcodes.', 'raw-addons' ) . '</p>',
			]
		);

		$this->add_control(
			'close_on_overlay',
			[
				'label'        => esc_html__( 'Close on Overlay Click', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'raw-addons' ),
				'label_off'    => esc_html__( 'No', 'raw-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'close_icon',
			[
				'label'   => esc_html__( 'Close Icon', 'raw-addons' ),
				'type'    => Controls_Manager::ICONS,
				'default' => [ 'value' => 'fas fa-times', 'library' => 'fa-solid' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_trigger() {
		$this->start_controls_section(
			'sec_style_trigger',
			[
				'label' => esc_html__( 'Trigger Button', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'trigger_typo', 'selector' => '{{WRAPPER}} .raw-addons-off-canvas .oc-trigger' ]
		);

		$this->add_responsive_control(
			'trigger_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-off-canvas .oc-trigger' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'trigger_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-off-canvas .oc-trigger' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->start_controls_tabs( 'trigger_tabs' );

		$this->start_controls_tab( 'trigger_tab_normal', [ 'label' => __( 'Normal', 'raw-addons' ) ] );

		$this->add_control(
			'trigger_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-off-canvas .oc-trigger' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'trigger_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-off-canvas .oc-trigger' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'trigger_border', 'selector' => '{{WRAPPER}} .raw-addons-off-canvas .oc-trigger' ]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'trigger_tab_hover', [ 'label' => __( 'Hover', 'raw-addons' ) ] );

		$this->add_control(
			'trigger_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-off-canvas .oc-trigger:hover' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'trigger_bg_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-off-canvas .oc-trigger:hover' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function style_panel() {
		$this->start_controls_section(
			'sec_style_panel',
			[
				'label' => esc_html__( 'Panel', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'panel_width',
			[
				'label'      => esc_html__( 'Width', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'vw' ],
				'default'    => [ 'unit' => 'px', 'size' => 340 ],
				'range'      => [ 'px' => [ 'min' => 200, 'max' => 800 ] ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-off-canvas .oc-panel.pos-left'  => 'width: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .raw-addons-off-canvas .oc-panel.pos-right' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'panel_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-off-canvas .oc-panel' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'panel_bg',
				'label'    => esc_html__( 'Background', 'raw-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-off-canvas .oc-panel',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'panel_shadow', 'selector' => '{{WRAPPER}} .raw-addons-off-canvas .oc-panel' ]
		);

		$this->add_control(
			'close_btn_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Close Button Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-off-canvas .oc-close' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_overlay() {
		$this->start_controls_section(
			'sec_style_overlay',
			[
				'label' => esc_html__( 'Overlay', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'overlay_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Overlay Color', 'raw-addons' ),
				'default'   => 'rgba(0,0,0,0.5)',
				'selectors' => [ '{{WRAPPER}} .raw-addons-off-canvas .oc-overlay' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$data = $this->get_settings();
		Fns::get_template( 'elementor/off-canvas/default', $data );
	}
}
