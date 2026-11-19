<?php
/**
 * WooCommerce Product Carousel widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Elementor\FieldsTraits\ProductCardTrait;
use RawAddons\Elementor\FieldsTraits\ProductQueryTrait;
use RawAddons\Helper\Fns;
use RawAddons\Helper\WooFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class ProductCarousel
 *
 * The Product Grid's card in a Swiper track. Query and card controls come from
 * the shared product traits, so the two widgets never drift apart.
 */
class ProductCarousel extends ElementorBase {

	use ProductQueryTrait;
	use ProductCardTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Product Carousel', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-product-carousel';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-gallery-horizontal';
	}

	public function get_keywords() {
		return [ 'woocommerce', 'woo', 'product', 'shop', 'carousel', 'slider', 'ecommerce' ];
	}

	/**
	 * Swiper comes from Elementor, the ajax cart handler from WooCommerce.
	 * The `.rawadd-swiper` initialiser lives in the plugin's frontend bundle.
	 */
	public function get_script_depends() {
		$deps = [ 'swiper' ];

		if ( WooFns::is_active() ) {
			$deps[] = 'wc-add-to-cart';
		}

		return $deps;
	}

	/**
	 * The card leans on WooCommerce's own stylesheet for the star rating font,
	 * so ask for it rather than assuming the theme left it enqueued.
	 */
	public function get_style_depends() {
		$deps = [ 'e-swiper' ];

		if ( WooFns::is_active() ) {
			$deps[] = 'woocommerce-general';
		}

		return $deps;
	}

	protected function register_controls() {
		$this->layout_section();
		$this->slider_section();
		$this->product_query_section( false );
		$this->product_elements_section();

		$this->product_card_style_sections();
		$this->style_arrows_section();
		$this->style_dots_section();
	}

	// -------------------------------------------------------------------------
	// Content controls
	// -------------------------------------------------------------------------

	protected function layout_section() {
		$this->start_controls_section(
			'sec_layout',
			[
				'label' => esc_html__( 'Layout', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Card Style', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'layout-1',
				'options' => [
					'layout-1' => esc_html__( 'Style 1 — Classic Card', 'raw-addons' ),
					'layout-2' => esc_html__( 'Style 2 — Hover Actions', 'raw-addons' ),
					'layout-3' => esc_html__( 'Style 3 — Minimal Centered', 'raw-addons' ),
					'layout-4' => esc_html__( 'Style 4 — Horizontal Card', 'raw-addons' ),
				],
			]
		);

		$this->add_responsive_control(
			'slides_per_view',
			[
				'label'          => esc_html__( 'Slides Per View', 'raw-addons' ),
				'description'    => esc_html__( 'Number of products visible at once.', 'raw-addons' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '4',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'options'        => [
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
					'5' => '5',
					'6' => '6',
				],
			]
		);

		$this->add_control(
			'gap',
			[
				'label'   => esc_html__( 'Space Between Slides', 'raw-addons' ),
				'type'    => Controls_Manager::SLIDER,
				'range'   => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
				'default' => [ 'unit' => 'px', 'size' => 24 ],
			]
		);

		$this->add_control(
			'equal_height',
			[
				'label'        => esc_html__( 'Equal Card Height', 'raw-addons' ),
				'description'  => esc_html__( 'Makes every card as tall as the tallest one in the slider.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->end_controls_section();
	}

	protected function slider_section() {
		$this->start_controls_section(
			'sec_slider',
			[
				'label' => esc_html__( 'Slider', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'loop',
			[
				'label'        => esc_html__( 'Infinite Loop', 'raw-addons' ),
				'description'  => esc_html__( 'After the last product the slider starts again from the first.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'autoplay',
			[
				'label'        => esc_html__( 'Autoplay', 'raw-addons' ),
				'description'  => esc_html__( 'Moves to the next slide on its own.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'autoplay_speed',
			[
				'label'       => esc_html__( 'Autoplay Delay (ms)', 'raw-addons' ),
				'description' => esc_html__( 'Milliseconds between slides. Applies only when Autoplay is on.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 500,
				'max'         => 20000,
				'step'        => 100,
				'default'     => 3500,
				'condition'   => [ 'autoplay' => 'yes' ],
			]
		);

		$this->add_control(
			'pause_on_hover',
			[
				'label'        => esc_html__( 'Pause on Hover', 'raw-addons' ),
				'description'  => esc_html__( 'Stops autoplay while the pointer is over the slider.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'condition'    => [ 'autoplay' => 'yes' ],
			]
		);

		$this->add_control(
			'speed',
			[
				'label'       => esc_html__( 'Transition Speed (ms)', 'raw-addons' ),
				'description' => esc_html__( 'How long one slide change takes, in milliseconds.', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 100,
				'max'         => 5000,
				'step'        => 50,
				'default'     => 600,
			]
		);

		$this->add_control(
			'arrows',
			[
				'label'        => esc_html__( 'Arrows', 'raw-addons' ),
				'description'  => esc_html__( 'Shows previous and next buttons beside the slides.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'pagination',
			[
				'label'        => esc_html__( 'Dots', 'raw-addons' ),
				'description'  => esc_html__( 'Shows a row of dots below the slides for jumping between them.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls
	// -------------------------------------------------------------------------

	protected function style_arrows_section() {
		$this->start_controls_section(
			'sec_style_arrows',
			[
				'label'     => esc_html__( 'Arrows', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'arrows' => 'yes' ],
			]
		);

		$this->add_responsive_control(
			'arrow_size',
			[
				'label'      => esc_html__( 'Icon Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 8, 'max' => 40 ] ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-carousel' => '--rpc-arrow-icon: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'arrow_box',
			[
				'label'      => esc_html__( 'Button Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 24, 'max' => 90 ] ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-carousel' => '--rpc-arrow-box: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'arrow_tabs' );

		$this->start_controls_tab( 'arrow_tab_normal', [ 'label' => esc_html__( 'Normal', 'raw-addons' ) ] );

		$this->add_control(
			'arrow_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .swiper-button-prev, {{WRAPPER}} .swiper-button-next' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'arrow_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .swiper-button-prev, {{WRAPPER}} .swiper-button-next' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'arrow_border_color',
			[
				'label'     => esc_html__( 'Border Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .swiper-button-prev, {{WRAPPER}} .swiper-button-next' => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'arrow_tab_hover', [ 'label' => esc_html__( 'Hover', 'raw-addons' ) ] );

		$this->add_control(
			'arrow_color_hover',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .swiper-button-prev:hover, {{WRAPPER}} .swiper-button-next:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'arrow_bg_hover',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .swiper-button-prev:hover, {{WRAPPER}} .swiper-button-next:hover' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'arrow_border_color_hover',
			[
				'label'     => esc_html__( 'Border Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .swiper-button-prev:hover, {{WRAPPER}} .swiper-button-next:hover' => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_control(
			'arrow_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .swiper-button-prev, {{WRAPPER}} .swiper-button-next' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'separator'  => 'before',
			]
		);

		$this->add_responsive_control(
			'arrow_offset',
			[
				'label'       => esc_html__( 'Horizontal Offset', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px' ],
				'range'       => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-product-carousel' => '--rpc-arrow-offset: {{SIZE}}{{UNIT}};',
				],
				'description' => esc_html__( 'Gap between the arrows and the slides (tablet and up, where the arrows sit beside the track); distance from the slider edge on phones.', 'raw-addons' ),
			]
		);

		$this->end_controls_section();
	}

	protected function style_dots_section() {
		$this->start_controls_section(
			'sec_style_dots',
			[
				'label'     => esc_html__( 'Dots', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'pagination' => 'yes' ],
			]
		);

		$this->add_control(
			'dot_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .swiper-pagination-bullet' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'dot_active_color',
			[
				'label'     => esc_html__( 'Active Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .swiper-pagination-bullet-active' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'dot_size',
			[
				'label'      => esc_html__( 'Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 4, 'max' => 24 ] ],
				'selectors'  => [
					'{{WRAPPER}} .swiper-pagination-bullet' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'dot_spacing',
			[
				'label'       => esc_html__( 'Spacing Above', 'raw-addons' ),
				'description' => esc_html__( 'Space between the slides and the dots.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px' ],
				'range'       => [ 'px' => [ 'min' => 0, 'max' => 80 ] ],
				'default'     => [ 'unit' => 'px', 'size' => 24 ],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-product-carousel' => '--rpc-dots-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Render
	// -------------------------------------------------------------------------

	protected function render() {
		if ( ! WooFns::is_active() ) {
			WooFns::inactive_notice();
			return;
		}

		$settings = $this->get_settings_for_display();

		// Snapshot the control values before the query object joins the array,
		// so the card template gets settings only.
		$settings['_settings'] = $settings;
		$settings['_query']    = WooFns::product_query( $settings );

		Fns::get_template( 'elementor/product-carousel/default', $settings );
	}
}
