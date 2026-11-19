<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DualButton extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Dual Button', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-dual-button';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-columns-2';
	}

	public function get_keywords() {
		return [ 'button', 'dual', 'cta', 'link', 'pair', 'double' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->style_wrapper();
		$this->style_button( 'a', __( 'Button A', 'raw-addons' ) );
		$this->style_button( 'b', __( 'Button B', 'raw-addons' ) );
	}

	protected function content_section() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Buttons', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'       => esc_html__( 'Style', 'raw-addons' ),
				'description' => esc_html__( 'Switches between ten preset designs for the button pair.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'layout-1',
				'options'     => [
					'layout-1'  => esc_html__( 'Style 1 — Side by Side', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Outline + Solid', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Gradient + Ghost', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Icon Left Pair', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Stacked', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Pill Rounded', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Border Accent', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Dark + Light', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Arrow Pair', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Neon + Minimal', 'raw-addons' ),
				],
			]
		);

		$this->add_responsive_control(
			'align',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [ 'title' => __( 'Left', 'raw-addons' ), 'icon' => 'eicon-h-align-left' ],
					'center'     => [ 'title' => __( 'Center', 'raw-addons' ), 'icon' => 'eicon-h-align-center' ],
					'flex-end'   => [ 'title' => __( 'Right', 'raw-addons' ), 'icon' => 'eicon-h-align-right' ],
				],
				'selectors' => [ '{{WRAPPER}} .raw-addons-dual-button' => 'justify-content: {{VALUE}};' ],
				'toggle'    => true,
			]
		);

		foreach ( [ 'a', 'b' ] as $side ) {
			$upper = strtoupper( $side );

			$this->add_control(
				"btn_{$side}_heading",
				[
					/* translators: %s: button letter, A or B. */
					'label'     => sprintf( esc_html__( 'Button %s', 'raw-addons' ), $upper ),
					'type'      => Controls_Manager::HEADING,
					'separator' => 'before',
				]
			);

			$this->add_control(
				"btn_{$side}_text",
				[
					'label'   => esc_html__( 'Text', 'raw-addons' ),
					'type'    => Controls_Manager::TEXT,
					'default' => 'A' === $upper ? esc_html__( 'Get Started', 'raw-addons' ) : esc_html__( 'Learn More', 'raw-addons' ),
				]
			);

			$this->add_control(
				"btn_{$side}_link",
				[
					'label'       => esc_html__( 'Link', 'raw-addons' ),
					'description' => esc_html__( 'Leave empty to show the button without a link.', 'raw-addons' ),
					'type'        => Controls_Manager::URL,
					'placeholder' => 'https://example.com',
				]
			);

			$this->add_control(
				"btn_{$side}_icon",
				[
					'label'   => esc_html__( 'Icon', 'raw-addons' ),
					'type'    => Controls_Manager::ICONS,
					'default' => [ 'value' => '', 'library' => '' ],
				]
			);

			$this->add_control(
				"btn_{$side}_icon_pos",
				[
					'label'       => esc_html__( 'Icon Position', 'raw-addons' ),
					'description' => esc_html__( 'Applies only when an icon is chosen.', 'raw-addons' ),
					'type'        => Controls_Manager::SELECT,
					'default'     => 'before',
					'options'     => [
						'before' => esc_html__( 'Before Text', 'raw-addons' ),
						'after'  => esc_html__( 'After Text', 'raw-addons' ),
					],
				]
			);
		}

		$this->end_controls_section();
	}

	protected function style_wrapper() {
		$this->start_controls_section(
			'sec_style_wrap',
			[
				'label' => esc_html__( 'Wrapper', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'gap',
			[
				'label'      => esc_html__( 'Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'default'    => [ 'size' => 12 ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-dual-button' => 'gap: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_button( string $side, string $label ) {
		$this->start_controls_section(
			"sec_style_btn_{$side}",
			[
				'label' => $label,
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => "btn_{$side}_typo", 'selector' => "{{WRAPPER}} .raw-addons-dual-button .db-btn-{$side}" ]
		);

		$this->add_responsive_control(
			"btn_{$side}_padding",
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ "{{WRAPPER}} .raw-addons-dual-button .db-btn-{$side}" => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			"btn_{$side}_radius",
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ "{{WRAPPER}} .raw-addons-dual-button .db-btn-{$side}" => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->start_controls_tabs( "btn_{$side}_tabs" );

		$this->start_controls_tab( "btn_{$side}_normal", [ 'label' => __( 'Normal', 'raw-addons' ) ] );

		$this->add_control(
			"btn_{$side}_color",
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [ "{{WRAPPER}} .raw-addons-dual-button .db-btn-{$side}" => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			"btn_{$side}_bg",
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'selectors' => [ "{{WRAPPER}} .raw-addons-dual-button .db-btn-{$side}" => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => "btn_{$side}_border", 'selector' => "{{WRAPPER}} .raw-addons-dual-button .db-btn-{$side}" ]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( "btn_{$side}_hover", [ 'label' => __( 'Hover', 'raw-addons' ) ] );

		$this->add_control(
			"btn_{$side}_color_hover",
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [ "{{WRAPPER}} .raw-addons-dual-button .db-btn-{$side}:hover" => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			"btn_{$side}_bg_hover",
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'selectors' => [ "{{WRAPPER}} .raw-addons-dual-button .db-btn-{$side}:hover" => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => "btn_{$side}_shadow_hover", 'selector' => "{{WRAPPER}} .raw-addons-dual-button .db-btn-{$side}:hover" ]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function render() {
		$data = $this->get_settings();
		Fns::get_template( 'elementor/dual-button/default', $data );
	}
}
