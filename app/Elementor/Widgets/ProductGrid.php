<?php
/**
 * WooCommerce Product Grid widget.
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Elementor\FieldsTraits\ProductCardTrait;
use RawAddons\Elementor\FieldsTraits\ProductQueryTrait;
use RawAddons\Helper\Fns;
use RawAddons\Helper\WooFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class ProductGrid
 *
 * Renders WooCommerce products in a responsive grid. Degrades to an editor-only
 * notice when WooCommerce is not active so a saved layout never fatals on a site
 * where the shop has been switched off.
 */
class ProductGrid extends ElementorBase {

	use ProductQueryTrait;
	use ProductCardTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Product Grid', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-product-grid';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-shopping-bag';
	}

	public function get_keywords() {
		return [ 'woocommerce', 'woo', 'product', 'shop', 'store', 'grid', 'ecommerce' ];
	}

	/**
	 * WooCommerce ships its own add-to-cart script; the grid reuses it so the
	 * ajax button behaves exactly like the one on the shop archive.
	 */
	public function get_script_depends() {
		return WooFns::is_active() ? [ 'wc-add-to-cart' ] : [];
	}

	/**
	 * The card leans on WooCommerce's own stylesheet for the star rating font,
	 * so ask for it rather than assuming the theme left it enqueued.
	 */
	public function get_style_depends() {
		return WooFns::is_active() ? [ 'woocommerce-general' ] : [];
	}

	protected function register_controls() {
		$this->layout_section();
		$this->product_query_section();
		$this->product_elements_section();
		$this->pagination_section();

		$this->product_card_style_sections();
		$this->style_pagination_section();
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
				'label'       => esc_html__( 'Card Style', 'raw-addons' ),
				'description' => esc_html__( 'Switches between four preset product card designs.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'layout-1',
				'options'     => [
					'layout-1' => esc_html__( 'Style 1 — Classic Card', 'raw-addons' ),
					'layout-2' => esc_html__( 'Style 2 — Hover Actions', 'raw-addons' ),
					'layout-3' => esc_html__( 'Style 3 — Minimal Centered', 'raw-addons' ),
					'layout-4' => esc_html__( 'Style 4 — Horizontal List', 'raw-addons' ),
				],
			]
		);

		$this->add_responsive_control(
			'columns',
			[
				'label'          => esc_html__( 'Columns', 'raw-addons' ),
				'description'    => esc_html__( 'Products per row on this screen size.', 'raw-addons' ),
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
				'selectors'      => [
					'{{WRAPPER}} .raw-addons-product-grid' => '--rpg-columns: {{VALUE}};',
				],
				'condition'      => [ 'layout!' => 'layout-4' ],
			]
		);

		$this->add_responsive_control(
			'column_gap',
			[
				'label'      => esc_html__( 'Column Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 24 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-grid' => '--rpg-col-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'row_gap',
			[
				'label'      => esc_html__( 'Row Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 24 ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-product-grid' => '--rpg-row-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'equal_height',
			[
				'label'        => esc_html__( 'Equal Card Height', 'raw-addons' ),
				'description'  => esc_html__( 'Stretches cards in a row to the same height, aligning the cart buttons.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'condition'    => [ 'layout!' => 'layout-4' ],
			]
		);

		$this->end_controls_section();
	}

	protected function pagination_section() {
		$this->start_controls_section(
			'sec_pagination',
			[
				'label' => esc_html__( 'Pagination', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'show_pagination',
			[
				'label'        => esc_html__( 'Show Pagination', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'description'  => esc_html__( 'Numbered pagination. Use one paginated grid per page.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'prev_text',
			[
				'label'       => esc_html__( 'Previous Text', 'raw-addons' ),
				'description' => esc_html__( 'Label of the link to the previous page of products.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Prev', 'raw-addons' ),
				'condition'   => [ 'show_pagination' => 'yes' ],
			]
		);

		$this->add_control(
			'next_text',
			[
				'label'       => esc_html__( 'Next Text', 'raw-addons' ),
				'description' => esc_html__( 'Label of the link to the next page of products.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Next', 'raw-addons' ),
				'condition'   => [ 'show_pagination' => 'yes' ],
			]
		);

		$this->end_controls_section();
	}

	// -------------------------------------------------------------------------
	// Style controls
	// -------------------------------------------------------------------------

	protected function style_pagination_section() {
		$this->start_controls_section(
			'sec_style_pagination',
			[
				'label'     => esc_html__( 'Pagination', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_pagination' => 'yes' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'pagi_typo', 'selector' => '{{WRAPPER}} .rpg-pagination .page-numbers' ]
		);

		$this->add_control(
			'pagi_color',
			[
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rpg-pagination .page-numbers' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'pagi_bg',
			[
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .rpg-pagination .page-numbers' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'pagi_active_color',
			[
				'label'     => esc_html__( 'Active Color', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rpg-pagination .page-numbers.current, {{WRAPPER}} .rpg-pagination .page-numbers:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'pagi_active_bg',
			[
				'label'     => esc_html__( 'Active Background', 'raw-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rpg-pagination .page-numbers.current, {{WRAPPER}} .rpg-pagination .page-numbers:hover' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'pagi_gap',
			[
				'label'      => esc_html__( 'Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
				'selectors'  => [ '{{WRAPPER}} .rpg-pagination' => 'gap: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'pagi_spacing',
			[
				'label'      => esc_html__( 'Spacing Above', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 32 ],
				'selectors'  => [ '{{WRAPPER}} .rpg-pagination' => 'margin-top: {{SIZE}}{{UNIT}};' ],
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

		Fns::get_template( 'elementor/product-grid/default', $settings );
	}
}
