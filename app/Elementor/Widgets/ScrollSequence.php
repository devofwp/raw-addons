<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ScrollSequence extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Scroll Sequence', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-scroll-sequence';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-arrow-up-down';
	}

	public function get_keywords() {
		return [ 'scroll', 'sequence', 'animation', 'frame', 'cinema', 'raw' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Scroll Sequence', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Transition Style', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'layout-1',
				'options' => [
					'layout-1'  => esc_html__( 'Style 1 — Direct Swap', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Crossfade', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Slide Up', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Scale', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Blur Transition', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Clip Reveal', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Rotate In', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Split H/V', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Frame + Text', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Progress + Frames', 'raw-addons' ),
				],
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'image',
			[
				'label'   => esc_html__( 'Frame Image', 'raw-addons' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
			]
		);

		$repeater->add_control(
			'caption',
			[
				'label' => esc_html__( 'Caption / Text', 'raw-addons' ),
				'type'  => Controls_Manager::TEXT,
			]
		);

		$this->add_control(
			'frames',
			[
				'label'       => esc_html__( 'Frames', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array_fill( 0, 6, [ 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ] ),
				'title_field' => esc_html__( 'Frame', 'raw-addons' ),
			]
		);

		$this->add_control(
			'scroll_height',
			[
				'label'      => esc_html__( 'Scroll Distance (vh)', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => [ 'px' => [ 'min' => 100, 'max' => 800 ] ],
				'default'    => [ 'size' => 300 ],
				'description' => esc_html__( 'Total scroll distance for one full sequence cycle.', 'raw-addons' ),
			]
		);

		$this->add_responsive_control(
			'sticky_height',
			[
				'label'      => esc_html__( 'Sticky Viewport Height (vh)', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => [ 'px' => [ 'min' => 30, 'max' => 100 ] ],
				'default'    => [ 'size' => 80 ],
				'selectors'  => [ '{{WRAPPER}} .ssq-sticky' => 'height: {{SIZE}}vh;' ],
			]
		);

		$this->add_control(
			'show_progress',
			[
				'label'        => esc_html__( 'Show Progress Bar', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'raw-addons' ),
				'label_off'    => esc_html__( 'No', 'raw-addons' ),
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => [ 'layout' => 'layout-10' ],
			]
		);

		$this->add_control(
			'show_counter',
			[
				'label'        => esc_html__( 'Show Frame Counter', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => [ 'layout' => [ 'layout-9', 'layout-10' ] ],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'sec_style',
			[
				'label' => esc_html__( 'Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .ssq-frame img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'bg_color',
			[
				'label'     => esc_html__( 'Stage Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#0f172a',
				'selectors' => [ '{{WRAPPER}} .ssq-sticky' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'caption_typo',
				'selector' => '{{WRAPPER}} .ssq-caption',
			]
		);

		$this->add_control(
			'caption_color',
			[
				'label'     => esc_html__( 'Caption Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => [ '{{WRAPPER}} .ssq-caption' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings               = $this->get_settings_for_display();
		$settings['_widget_id'] = $this->get_id();
		Fns::get_template( 'elementor/scroll-sequence/default', $settings );
	}
}
