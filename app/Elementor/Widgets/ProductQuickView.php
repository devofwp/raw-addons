<?php
/**
 * WooCommerce Product Quick View widget.
 *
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
use RawAddons\Elementor\FieldsTraits\ProductSourceTrait;
use RawAddons\Helper\Fns;
use RawAddons\Helper\WooFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class ProductQuickView
 *
 * A trigger that opens one product's preview in a modal, without leaving the
 * page.
 *
 * This widget is only the *trigger*. The modal itself is created once per page
 * by the shared quick-view module and filled by QuickViewAjax, so the same
 * modal also serves the optional quick-view button on the product card — which
 * is how a Product Grid, Carousel or Filters widget gets the feature without
 * this widget being on the page at all. @see ProductCardTrait
 */
class ProductQuickView extends ElementorBase {

	use ProductSourceTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Product Quick View', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-product-quick-view';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-eye';
	}

	public function get_keywords() {
		return [ 'woocommerce', 'woo', 'product', 'quick view', 'preview', 'modal', 'popup', 'lightbox', 'shop' ];
	}

	/**
	 * The modal renders WooCommerce's real add-to-cart form, so a variable
	 * product needs the variation script — and unlike the Add to Cart widget,
	 * Woo cannot enqueue it itself here: the form is built during an ajax
	 * request, long after the page decided which scripts to load.
	 */
	public function get_script_depends() {
		return WooFns::is_active()
			? [ 'wc-add-to-cart', 'wc-add-to-cart-variation' ]
			: [];
	}

	public function get_style_depends() {
		return WooFns::is_active() ? [ 'woocommerce-general' ] : [];
	}

	protected function register_controls() {
		$this->product_source_section();
		$this->trigger_section();

		$this->style_trigger_section();
	}

	// -------------------------------------------------------------------------
	// Content controls
	// -------------------------------------------------------------------------

	protected function trigger_section() {
		$this->start_controls_section(
			'sec_trigger',
			[
				'label' => esc_html__( 'Trigger', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'trigger_type',
			[
				'label'   => esc_html__( 'Style', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'button',
				'options' => [
					'button' => esc_html__( 'Button', 'raw-addons' ),
					'link'   => esc_html__( 'Text Link', 'raw-addons' ),
					'icon'   => esc_html__( 'Icon Only', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'trigger_text',
			[
				'label'     => esc_html__( 'Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Quick View', 'raw-addons' ),
				'condition' => [ 'trigger_type!' => 'icon' ],
			]
		);

		$this->add_control(
			'trigger_icon',
			[
				'label'   => esc_html__( 'Icon', 'raw-addons' ),
				'type'    => Controls_Manager::ICONS,
				'default' => [ 'value' => 'fas fa-eye', 'library' => 'fa-solid' ],
			]
		);

		$this->add_control(
			'icon_position',
			[
				'label'     => esc_html__( 'Icon Position', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'before',
				'options'   => [
					'before' => esc_html__( 'Before Text', 'raw-addons' ),
					'after'  => esc_html__( 'After Text', 'raw-addons' ),
				],
				'condition' => [ 'trigger_type!' => 'icon', 'trigger_icon[value]!' => '' ],
			]
		);

		$this->add_responsive_control(
			'align',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [
						'title' => esc_html__( 'Left', 'raw-addons' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center'     => [
						'title' => esc_html__( 'Center', 'raw-addons' ),
						'icon'  => 'eicon-text-align-center',
					],
					'flex-end'   => [
						'title' => esc_html__( 'Right', 'raw-addons' ),
						'icon'  => 'eicon-text-align-right',
					],
					'stretch'    => [
						'title' => esc_html__( 'Full Width', 'raw-addons' ),
						'icon'  => 'eicon-text-align-justify',
					],
				],
				'default'   => 'flex-start',
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .raw-addons-product-quick-view' => 'justify-content: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'modal_note',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'The modal itself is shared by every quick-view trigger on the page, so its appearance is fixed rather than set per widget. Only this trigger is styled below.', 'raw-addons' ),
				'content_classes' => 'elementor-descriptor',
				'separator'       => 'before',
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls
	// -------------------------------------------------------------------------

	protected function style_trigger_section() {
		$this->start_controls_section(
			'sec_style_trigger',
			[
				'label' => esc_html__( 'Trigger', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$selector = '{{WRAPPER}} .raw-addons-product-quick-view .rqv-trigger';

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'trigger_typo', 'selector' => $selector ]
		);

		$this->add_responsive_control(
			'trigger_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					$selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'trigger_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					$selector => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'trigger_icon_size',
			[
				'label'      => esc_html__( 'Icon Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 8, 'max' => 60 ] ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-quick-view' => '--rqv-icon-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'trigger_icon_gap',
			[
				'label'      => esc_html__( 'Icon Spacing', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 8 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-quick-view' => '--rqv-icon-gap: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [ 'trigger_type!' => 'icon' ],
			]
		);

		$this->start_controls_tabs( 'tabs_trigger' );

		$this->start_controls_tab( 'tab_trigger_normal', [ 'label' => esc_html__( 'Normal', 'raw-addons' ) ] );

		$this->add_control(
			'trigger_color',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$selector           => 'color: {{VALUE}};',
					$selector . ' svg'  => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'trigger_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $selector => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'trigger_border', 'selector' => $selector ]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'trigger_shadow', 'selector' => $selector ]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'tab_trigger_hover', [ 'label' => esc_html__( 'Hover', 'raw-addons' ) ] );

		$this->add_control(
			'trigger_color_hover',
			[
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$selector . ':hover'      => 'color: {{VALUE}};',
					$selector . ':hover svg'  => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'trigger_bg_hover',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $selector . ':hover' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'trigger_border_hover',
			[
				'label'     => esc_html__( 'Border Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ $selector . ':hover' => 'border-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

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
		$product  = WooFns::resolve_product( $settings );

		if ( ! $product ) {
			WooFns::no_product_notice();
			return;
		}

		$settings['_settings'] = $settings;
		$settings['_product']  = $product;

		Fns::get_template( 'elementor/product-quick-view/default', $settings );
	}
}
