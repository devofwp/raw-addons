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

class Calendly extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Calendly', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-calendly';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-calendar';
	}

	public function get_keywords() {
		return [ 'calendly', 'booking', 'schedule', 'appointment', 'calendar', 'meeting' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->style_section();
	}

	protected function content_section() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Calendly', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Style', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'layout-1',
				'options' => [
					'layout-1'  => esc_html__( 'Style 1 — Clean Embed', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Bordered Frame', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Shadow Card', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Rounded Soft', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — With Header', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Dark Wrapper', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Floating Panel', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Minimal Inline', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Glassmorphism', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Full Width', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'calendly_url',
			[
				'label'       => esc_html__( 'Calendly URL', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'https://calendly.com/your-username',
				'label_block' => true,
				'description' => esc_html__( 'e.g. https://calendly.com/your-name/30min', 'raw-addons' ),
			]
		);

		$this->add_control(
			'header_title',
			[
				'label'     => esc_html__( 'Header Title', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Book a Meeting', 'raw-addons' ),
				'condition' => [ 'layout' => 'layout-5' ],
			]
		);

		$this->add_control(
			'header_subtitle',
			[
				'label'     => esc_html__( 'Header Subtitle', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Choose a time that works for you.', 'raw-addons' ),
				'condition' => [ 'layout' => 'layout-5' ],
			]
		);

		$this->add_responsive_control(
			'height',
			[
				'label'      => esc_html__( 'Height (px)', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'default'    => [ 'size' => 630 ],
				'range'      => [ 'px' => [ 'min' => 300, 'max' => 1200 ] ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-calendly .cly-frame' => 'height: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'hide_event_type',
			[
				'label'        => esc_html__( 'Hide Event Type Details', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => '1',
				'default'      => '',
			]
		);

		$this->add_control(
			'hide_gdpr_banner',
			[
				'label'        => esc_html__( 'Hide GDPR Banner', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => '1',
				'default'      => '',
			]
		);

		$this->add_control(
			'primary_color',
			[
				'label'       => esc_html__( 'Primary Color (hex without #)', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => '3b82f6',
			]
		);

		$this->end_controls_section();
	}

	protected function style_section() {
		$this->start_controls_section(
			'sec_style',
			[
				'label' => esc_html__( 'Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'wrap_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-calendly' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;' ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'wrap_border', 'selector' => '{{WRAPPER}} .raw-addons-calendly' ]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'wrap_shadow', 'selector' => '{{WRAPPER}} .raw-addons-calendly' ]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'header_typo', 'selector' => '{{WRAPPER}} .raw-addons-calendly .cly-header-title' ]
		);

		$this->add_control(
			'header_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Header Title Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-calendly .cly-header-title' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$data = $this->get_settings();
		Fns::get_template( 'elementor/calendly/default', $data );
	}
}
