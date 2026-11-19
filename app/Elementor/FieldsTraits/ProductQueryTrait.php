<?php
/**
 * Query controls shared by every WooCommerce product widget.
 *
 * The matching query builder lives in RawAddons\Helper\WooFns::product_query(),
 * so a widget only has to call product_query_section() here and hand its
 * settings to that method at render time.
 */

namespace RawAddons\Elementor\FieldsTraits;

use Elementor\Controls_Manager;
use RawAddons\Helper\Fns;
use RawAddons\Helper\WooFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

trait ProductQueryTrait {

	/**
	 * Registers the Query section.
	 *
	 * @param bool $with_pagination Whether the widget supports paged output.
	 *                              Carousels do not, so they hide the control
	 *                              that switches offset off.
	 */
	protected function product_query_section( bool $with_pagination = true ) {
		$this->start_controls_section(
			'sec_query',
			[
				'label' => esc_html__( 'Query', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'source',
			[
				'label'       => esc_html__( 'Source', 'raw-addons' ),
				'description' => esc_html__( 'Which products to list. Manual Selection shows only the products you pick.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'latest',
				'options'     => [
					'latest'       => esc_html__( 'Latest Products', 'raw-addons' ),
					'featured'     => esc_html__( 'Featured Products', 'raw-addons' ),
					'on_sale'      => esc_html__( 'On Sale', 'raw-addons' ),
					'best_selling' => esc_html__( 'Best Selling', 'raw-addons' ),
					'top_rated'    => esc_html__( 'Top Rated', 'raw-addons' ),
					'manual'       => esc_html__( 'Manual Selection', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'product_ids',
			[
				'type'                 => 'raw-select2',
				'label'                => esc_html__( 'Products', 'raw-addons' ),
				'description'          => esc_html__( 'Shown in the order picked. Shows nothing while empty.', 'raw-addons' ),
				'source_name'          => 'post',
				'source_type'          => 'product',
				'multiple'             => true,
				'label_block'          => true,
				'minimum_input_length' => 2,
				'condition'            => [ 'source' => 'manual' ],
			]
		);

		$this->add_control(
			'category_ids',
			[
				'label'       => esc_html__( 'Categories', 'raw-addons' ),
				'description' => esc_html__( 'Shows only products in these categories. Leave empty for all.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'options'     => WooFns::is_active() ? Fns::tpg_get_categories_by_id( 'product_cat' ) : [],
				'condition'   => [ 'source!' => 'manual' ],
			]
		);

		$this->add_control(
			'tag_ids',
			[
				'label'       => esc_html__( 'Tags', 'raw-addons' ),
				'description' => esc_html__( 'Shows only products with these tags. Leave empty for all.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'options'     => WooFns::is_active() ? Fns::tpg_get_categories_by_id( 'product_tag' ) : [],
				'condition'   => [ 'source!' => 'manual' ],
			]
		);

		$this->add_control(
			'limit',
			[
				'label'   => $with_pagination
					? esc_html__( 'Products Per Page', 'raw-addons' )
					: esc_html__( 'Number of Products', 'raw-addons' ),
				'type'    => Controls_Manager::NUMBER,
				'min'     => 1,
				'max'     => 100,
				'default' => 8,
			]
		);

		$this->add_control(
			'offset',
			[
				'label'       => esc_html__( 'Offset', 'raw-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0,
				'default'     => 0,
				'description' => $with_pagination
					? esc_html__( 'Number of products to skip. Ignored while pagination is on.', 'raw-addons' )
					: esc_html__( 'Number of products to skip.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'orderby',
			[
				'label'     => esc_html__( 'Order By', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'date',
				'options'   => [
					'date'       => esc_html__( 'Date', 'raw-addons' ),
					'title'      => esc_html__( 'Title', 'raw-addons' ),
					'price'      => esc_html__( 'Price', 'raw-addons' ),
					'popularity' => esc_html__( 'Popularity', 'raw-addons' ),
					'rating'     => esc_html__( 'Rating', 'raw-addons' ),
					'menu_order' => esc_html__( 'Menu Order', 'raw-addons' ),
					'rand'       => esc_html__( 'Random', 'raw-addons' ),
				],
				'condition' => [ 'source!' => [ 'best_selling', 'top_rated', 'manual' ] ],
			]
		);

		$this->add_control(
			'order',
			[
				'label'     => esc_html__( 'Order', 'raw-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'DESC',
				'options'   => [
					'DESC' => esc_html__( 'Descending', 'raw-addons' ),
					'ASC'  => esc_html__( 'Ascending', 'raw-addons' ),
				],
				'condition' => [ 'source!' => [ 'best_selling', 'top_rated', 'manual' ] ],
			]
		);

		$this->add_control(
			'hide_out_of_stock',
			[
				'label'        => esc_html__( 'Hide Out of Stock', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'exclude_ids',
			[
				'type'                 => 'raw-select2',
				'label'                => esc_html__( 'Exclude Products', 'raw-addons' ),
				'description'          => esc_html__( 'Products to leave out of the results.', 'raw-addons' ),
				'source_name'          => 'post',
				'source_type'          => 'product',
				'multiple'             => true,
				'label_block'          => true,
				'minimum_input_length' => 2,
				'condition'            => [ 'source!' => 'manual' ],
			]
		);

		$this->add_control(
			'not_found_text',
			[
				'label'     => esc_html__( 'Nothing Found Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'No products found.', 'raw-addons' ),
				'separator' => 'before',
			]
		);

		$this->end_controls_section();
	}
}
