<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Addons;

use Elementor\Utils;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use RawAddons\Helper\Fns;
use RawAddons\Abstracts\ElementorBase;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Marquee Class
 */
class Marquee extends ElementorBase {

	/**
	 * Class Constructor
	 *
	 * @param $data
	 * @param $args
	 *
	 * @throws \Exception
	 */
	public function __construct( $data = [], $args = null ) {
		$this->rawadd_name = esc_html__( 'Marquee', 'raw-addons' );
		$this->rawadd_base = 'rawadd-marquee';
		parent::__construct( $data, $args );
	}

	/**
	 * Register Controls
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->general();
		$this->common_styles();
		$this->title_style();
		$this->icon_style();
	}

	protected function general() {
		$this->start_controls_section(
			'sec_general',
			[
				'label' => esc_html__( 'Settings ', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'source',
			[
				'label'        => __( 'Source', 'raw-addons' ),
				'type'         => \Elementor\Controls_Manager::SELECT,
				'default'      => 'text',
				'options'      => [
					'text'  => __( 'Text Marquee', 'raw-addons' ),
					'image' => __( 'Image Marquee', 'raw-addons' ),
				],
				'render_type'  => 'template',
				'prefix_class' => 'marquee-source-',
			]
		);

		$this->add_control(
			'enable_dark_bg',
			[
				'label'        => __( 'Dark ?', 'raw-addons' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'raw-addons' ),
				'label_off'    => __( 'No', 'raw-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'prefix_class' => 'marque-dark-',
			]
		);

		$this->add_control(
			'items',
			[
				'label'       => __( 'Marquee List', 'raw-addons' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => [
					[
						'name'        => 'title',
						'label'       => __( 'Title', 'raw-addons' ),
						'type'        => \Elementor\Controls_Manager::TEXT,
						'default'     => __( 'Enter Name', 'raw-addons' ),
						'label_block' => true,
					],
					[
						'name'        => 'link',
						'label'       => __( 'Title Link', 'raw-addons' ),
						'type'        => Controls_Manager::URL,
						'placeholder' => __( 'https://your-link.com', 'raw-addons' ),
						'show_label'  => false,
					],
				],
				'default'     => [
					[ 'title' => 'Breaking News' ],
					[ 'title' => 'World Politics' ],
					[ 'title' => 'Tech Updates' ],
					[ 'title' => 'Health & Wellness' ],
					[ 'title' => 'Sports Highlights' ],
				],
				'title_field' => '{{{ title }}}',
				'condition'   => [
					'source' => 'text',
				],
			]
		);

		$this->add_control(
			'items2',
			[
				'label'       => __( 'Marquee List', 'raw-addons' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => [
					[
						'name'        => 'title',
						'label'       => __( 'Title', 'raw-addons' ),
						'type'        => \Elementor\Controls_Manager::TEXT,
						'default'     => __( 'Enter Name', 'raw-addons' ),
						'label_block' => true,
					],
					[
						'name'    => 'image',
						'label'   => __( 'Choose Image', 'raw-addons' ),
						'type'    => Controls_Manager::MEDIA,
						'default' => [
							'url' => Utils::get_placeholder_image_src(),
						],
					],
					[
						'name'        => 'link',
						'label'       => __( 'Title Link', 'raw-addons' ),
						'type'        => Controls_Manager::URL,
						'placeholder' => __( 'https://your-link.com', 'raw-addons' ),
						'show_label'  => false,
					],
				],
				'default'     => [
					[ 'title' => 'Breaking News' ],
					[ 'title' => 'World Politics' ],
					[ 'title' => 'Tech Updates' ],
					[ 'title' => 'Health & Wellness' ],
					[ 'title' => 'Sports Highlights' ],
				],
				'title_field' => '{{{ title }}}',
				'condition'   => [
					'source' => 'image',
				],
			]
		);

		$this->add_responsive_control(
			'item_gap',
			[
				'type'       => Controls_Manager::SLIDER,
				'label'      => esc_html__( 'Item Gap', 'raw-addons' ),
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 20,
						'max'  => 500,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-marquee-inner' => '--itemGap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'marquee_direction',
			[
				'label'   => __( 'Marquee', 'raw-addons' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'marquee-left',
				'options' => [
					'marquee-left'  => __( 'Left Direction', 'raw-addons' ),
					'marquee-right' => __( 'Right Direction', 'raw-addons' ),
				],
			]
		);

		$this->add_responsive_control(
			'animation_speed',
			[
				'type'      => Controls_Manager::NUMBER,
				'label'     => esc_html__( 'Animation Speed (s)', 'raw-addons' ),
				'default'   => 40,
				'selectors' => [
					'{{WRAPPER}} .rawadd-marquee-inner' => '--animationSpeed: {{VALUE}}s',
				],
			]
		);

		$this->add_control(
			'heading_tag',
			[
				'label'   => esc_html__( 'Title Tag', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => [
					'h1' => esc_html__( 'H1', 'raw-addons' ),
					'h2' => esc_html__( 'H2', 'raw-addons' ),
					'h3' => esc_html__( 'H3', 'raw-addons' ),
					'h4' => esc_html__( 'H4', 'raw-addons' ),
					'h5' => esc_html__( 'H5', 'raw-addons' ),
					'h6' => esc_html__( 'H6', 'raw-addons' ),
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Common Styles
	 *
	 * @return void
	 */
	protected function common_styles() {
		$this->start_controls_section(
			'common_style',
			[
				'label' => esc_html__( 'Common Styles', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'box_bg_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-marquee-slider .rawadd-marquee-inner' => '--marqueBg: {{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'box_radius',
			[
				'label'      => __( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-marquee-slider .rawadd-marquee-inner' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'box_rotation',
			[
				'type'      => Controls_Manager::NUMBER,
				'label'     => esc_html__( 'Rotation', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-marquee-slider' => 'transform: rotate({{VALUE}}deg)',
				],
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'box_padding',
			[
				'label'      => __( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-marquee-slider .rawadd-marquee-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
				'separator'  => 'before',
			]
		);

		$this->add_responsive_control(
			'box_margin',
			[
				'label'      => __( 'Margin', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-marquee-slider' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function title_style() {
		// Title setting
		$this->start_controls_section(
			'title_style',
			[
				'label' => esc_html__( 'Title Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typo',
				'label'    => esc_html__( 'Title Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .rawadd-marquee-item .entry-title',
			]
		);

		$this->add_control(
			'title_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Title Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-marquee-item ' => '--titleColor: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'title_hover_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Title Color:hover', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-marquee-item' => '--titleHover: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'gradient_display',
			[
				'label'        => __( 'Gradient Display', 'raw-addons' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'raw-addons' ),
				'label_off'    => __( 'Hide', 'raw-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'      => 'title_gradient',
				'types'     => [ 'gradient' ],
				'selector'  => '{{WRAPPER}} .rawadd-marquee-item .title-gradient',
				'condition' => [
					'gradient_display' => 'yes',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function icon_style() {
		// Icon setting
		$this->start_controls_section(
			'icon_style',
			[
				'label'     => esc_html__( 'Icon Style', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'style' => 'text',
				],
			]
		);

		$this->add_control(
			'marquee_icon',
			[
				'label'            => __( 'Choose Icon', 'raw-addons' ),
				'type'             => Controls_Manager::ICONS,
				'fa4compatibility' => 'icon',
				'default'          => [
					'value'   => 'fas fa-angle-right',
					'library' => 'fa-solid',
				],
			]
		);

		$this->add_responsive_control(
			'icon_size',
			[
				'type'       => Controls_Manager::SLIDER,
				'label'      => esc_html__( 'Icon Size', 'raw-addons' ),
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 500,
						'step' => 0.1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-marquee-item' => '--iconSize: {{SIZE}}{{UNIT}};',
				],

			]
		);

		$this->add_control(
			'icon_fill_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Icon Fill Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-marquee-item .icon-holder'      => 'color: {{VALUE}}',
					'{{WRAPPER}} .rawadd-marquee-item .icon-holder path' => 'fill: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'icon_stroke_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Icon Stroke Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-marquee-item .icon-holder'      => 'color: {{VALUE}}',
					'{{WRAPPER}} .rawadd-marquee-item .icon-holder path' => 'stroke: {{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'icon_gap',
			[
				'type'       => Controls_Manager::SLIDER,
				'mode'       => 'responsive',
				'label'      => esc_html__( 'Icon Width', 'raw-addons' ),
				'size_units' => [ '%', 'px' ],
				'range'      => [
					'%'  => [
						'min' => 1,
						'max' => 100,
					],
					'px' => [
						'min' => 1,
						'max' => 500,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-marquee-item .icon-holder' => 'width: {{SIZE}}{{UNIT}};',
				],

			]
		);

		$this->end_controls_section();
	}

	protected function image_style() {
		// Icon setting
		$this->start_controls_section(
			'image_style',
			[
				'label'     => esc_html__( 'Image Style', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'style' => 'image',
				],
			]
		);

		$this->add_responsive_control(
			'image_max_height',
			[
				'type'       => Controls_Manager::SLIDER,
				'label'      => esc_html__( 'Image max height', 'raw-addons' ),
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 30,
						'max'  => 500,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-marquee-item .marquee-logo img' => 'max-height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'image_height',
			[
				'type'       => Controls_Manager::SLIDER,
				'label'      => esc_html__( 'Image Height (optional)', 'raw-addons' ),
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 20,
						'max'  => 500,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-marquee-item .marquee-logo img' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Content Render
	 *
	 * @return void
	 */
	protected function render() {
		$data   = $this->get_settings();
		$source = $data['source'];
		Fns::get_template( "elementor/marquee/$source", $data );
	}

}