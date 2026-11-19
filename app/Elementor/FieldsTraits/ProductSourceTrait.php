<?php
/**
 * "Which product?" controls, shared by every single-product widget.
 *
 * The product widgets built so far query *many* products (grid, carousel); this
 * is the other half of the family — widgets that render one product, either the
 * one currently being displayed or one the user picked. The matching resolver
 * is RawAddons\Helper\WooFns::resolve_product(), so a widget only has to call
 * product_source_section() here and hand its settings to that method.
 *
 * resolved_product() below wraps that up with the two editor notices, because
 * every widget in this half opens its render() the same way and the failure
 * mode of getting it wrong — a widget that silently outputs nothing, in the
 * editor as well as on the front end — looks exactly like a broken widget.
 */

namespace RawAddons\Elementor\FieldsTraits;

use Elementor\Controls_Manager;
use RawAddons\Helper\WooFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

trait ProductSourceTrait {

	/**
	 * Registers the Product section.
	 *
	 * @param string $section_id Control section id. Widgets that already own a
	 *                           `sec_product` can pass their own.
	 */
	protected function product_source_section( string $section_id = 'sec_product' ) {
		$this->start_controls_section(
			$section_id,
			[
				'label' => esc_html__( 'Product', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->product_source_controls();

		$this->end_controls_section();
	}

	/**
	 * The product this widget should render, or null with a notice already printed.
	 *
	 * Every single-product widget starts its render() with the same two guards:
	 * WooCommerce missing, and nothing resolved. Both are editor-only notices —
	 * the front end stays silent — and both are easy to leave out, which is why
	 * they live here rather than being retyped per widget.
	 *
	 *     $product = $this->resolved_product( $settings );
	 *     if ( ! $product ) {
	 *         return;
	 *     }
	 *
	 * @param array $settings Widget settings.
	 *
	 * @return \WC_Product|null
	 */
	protected function resolved_product( array $settings ) {
		if ( ! WooFns::is_active() ) {
			WooFns::inactive_notice();
			return null;
		}

		$product = WooFns::resolve_product( $settings );

		if ( ! $product ) {
			WooFns::no_product_notice();
			return null;
		}

		return $product;
	}

	/**
	 * The controls themselves, so a widget can fold them into a section it is
	 * already building rather than getting a section of its own.
	 */
	protected function product_source_controls() {
		$this->add_control(
			'product_source',
			[
				'label'   => esc_html__( 'Product', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'manual',
				'options' => [
					'manual'  => esc_html__( 'Choose a Product', 'raw-addons' ),
					'current' => esc_html__( 'Current Product', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'product_id',
			[
				'type'                 => 'raw-select2',
				'label'                => esc_html__( 'Select Product', 'raw-addons' ),
				'description'          => esc_html__( 'Search by name; type at least two characters to see matches.', 'raw-addons' ),
				'source_name'          => 'post',
				'source_type'          => 'product',
				'multiple'             => false,
				'label_block'          => true,
				'minimum_input_length' => 2,
				'condition'            => [ 'product_source' => 'manual' ],
			]
		);

		$this->add_control(
			'product_source_note',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Uses the product being displayed — a single product page, or a loop template. Shows nothing on a page with no product.', 'raw-addons' ),
				'content_classes' => 'elementor-descriptor',
				'condition'       => [ 'product_source' => 'current' ],
			]
		);
	}
}
