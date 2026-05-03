<?php
/**
 * QueryTraits
 */

namespace TLPFoodMenu\Elementor\FieldsTraits;

use Elementor\Controls_Manager;
use TLPFoodMenu\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

/**
 * PostQueryTraits trait
 */
trait PostQueryTraits {

	/**
	 * Get Query controls
	 *
	 * @return void
	 */
	protected function query() {
		$post_types = Fns::get_post_types();

		$this->start_controls_section(
			'query_section',
			[
				'label' => esc_html__( 'Query', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$post_type_options = [ 'current_query' => __( 'Current Query', 'tlp-food-menu' ) ] + $post_types;

		$this->add_control(
			'post_type',
			[
				'label'       => esc_html__( 'Post Type', 'tlp-food-menu' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'options'     => $post_type_options,
				'default'     => [ 'post' ],
				'description' => esc_html__( 'Select one or more post types to display together.', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'post_limit',
			[
				'label'       => __( 'Post Per Page', 'tlp-food-menu' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter Post Limit', 'tlp-food-menu' ),
				'description' => __( 'Enter number of post to show.', 'tlp-food-menu' ),
				'default'     => '12',
			]
		);

		$this->add_control(
			'quick_query',
			[
				'label'       => esc_html__( 'Quick Query', 'tlp-food-menu' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => [
					''                            => esc_html__( '--Quick Query--', 'tlp-food-menu' ),
					'popular_post_1_day_view'     => esc_html__( 'Popular Post (1 Day View)', 'tlp-food-menu' ),
					'popular_post_7_days_view'    => esc_html__( 'Popular Post (7 Days View)', 'tlp-food-menu' ),
					'popular_post_30_days_view'   => esc_html__( 'Popular Post (30 Days View)', 'tlp-food-menu' ),
					'popular_post_all_times_view' => esc_html__( 'Popular Post (All time View)', 'tlp-food-menu' ),
					'most_comment_1_day'          => esc_html__( 'Most Comment (1 Day)', 'tlp-food-menu' ),
					'most_comment_7_days'         => esc_html__( 'Most Comment (7 Days)', 'tlp-food-menu' ),
					'most_comment_30_days'        => esc_html__( 'Most Comment (30 Days)', 'tlp-food-menu' ),
					'random_post_7_days'          => esc_html__( 'Random Posts (7 Days)', 'tlp-food-menu' ),
					'random_post_30_days'         => esc_html__( 'Random Post (30 Days)', 'tlp-food-menu' ),
					'related_category'            => esc_html__( 'Related Posts (Category)', 'tlp-food-menu' ),
					'related_tag'                 => esc_html__( 'Related Posts (Tag)', 'tlp-food-menu' ),
					'related_cat_tag'             => esc_html__( 'Related Posts (Tag and Category)', 'tlp-food-menu' ),
				],
				'default'     => '',
				'description' => esc_html__( 'If you choose any value from here the orderby worn\'t work.', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'post_id',
			[
				'type'                 => 'raw-select2',
				'label'                => __( 'By Posts', 'tlp-food-menu' ),
				'source_name'          => 'post',
				'source_type'          => 'post',
				'multiple'             => true,
				'label_block'          => true,
				'minimum_input_length' => 3,
			]
		);

		$taxonomies = get_taxonomies( [], 'objects' );
		foreach ( $taxonomies as $taxonomy => $tax_obj ) {
			if ( ! isset( $tax_obj->object_type[0] )
				 || ! in_array( $tax_obj->object_type[0], array_keys( $post_types ), true )
				 || in_array( $taxonomy, Fns::get_excluded_taxonomy(), true )
			) {
				continue;
			}

			$this->add_control(
				$taxonomy . '_ids',
				[
					'label'       => esc_html__( 'By ', 'tlp-food-menu' ) . $tax_obj->label,
					'type'        => Controls_Manager::SELECT2,
					'label_block' => true,
					'multiple'    => true,
					'options'     => Fns::tpg_get_categories_by_id( $taxonomy ),
					'condition'   => [
						'post_type' => $tax_obj->object_type,
					],
				]
			);
		}

		$this->add_control(
			'tax_relation',
			[
				'label'   => __( 'Taxonomy Relation', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'OR'  => __( 'OR', 'tlp-food-menu' ),
					'AND' => __( 'AND', 'tlp-food-menu' ),
				],
				'default' => 'OR',
			]
		);

		$this->add_control(
			'author',
			[
				'label'       => esc_html__( 'By Author', 'tlp-food-menu' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'options'     => Fns::foodmenu_get_users(),
			]
		);

		$this->add_control(
			'offset',
			[
				'label'       => __( 'Post offset', 'tlp-food-menu' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter Post offset', 'tlp-food-menu' ),
				'description' => __( 'Number of post to displace or pass over. The offset parameter is ignored when post limit => -1 (show all posts) is used.', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'exclude',
			[
				'type'                 => 'raw-select2',
				'label'                => __( 'Exclude posts', 'tlp-food-menu' ),
				'description'          => __( 'Choose posts for exclude', 'tlp-food-menu' ),
				'source_name'          => 'post',
				'source_type'          => 'post',
				'multiple'             => true,
				'label_block'          => true,
				'minimum_input_length' => 3,
			]
		);

		$this->add_control(
			'date_range',
			[
				'label'          => esc_html__( 'Date Range (Start - End)', 'tlp-food-menu' ),
				'type'           => Controls_Manager::DATE_TIME,
				'placeholder'    => 'Choose date range',
				'description'    => esc_html__( 'Note: Press the Delete (Del) key to clear the selected date range.', 'tlp-food-menu' ),
				'picker_options' => [
					'enableTime' => false,
					'mode'       => 'range',
					'dateFormat' => 'M j, Y',
				],
			]
		);

		$this->add_control(
			'orderby',
			[
				'label'   => __( 'Order by', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'date',
				'options' => [
					'date'           => __( 'Date', 'tlp-food-menu' ),
					'ID'             => __( 'Order by post ID', 'tlp-food-menu' ),
					'author'         => __( 'Author', 'tlp-food-menu' ),
					'title'          => __( 'Title', 'tlp-food-menu' ),
					'modified'       => __( 'Last modified date', 'tlp-food-menu' ),
					'parent'         => __( 'Post parent ID', 'tlp-food-menu' ),
					'comment_count'  => __( 'Number of comments', 'tlp-food-menu' ),
					'menu_order'     => __( 'Menu order', 'tlp-food-menu' ),
					'meta_value'     => __( 'Meta value', 'tlp-food-menu' ), //phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
					'meta_value_num' => __( 'Meta value number', 'tlp-food-menu' ),
					'rand'           => __( 'Random order', 'tlp-food-menu' ),
				],
			]
		);

		$this->add_control(
			'order',
			[
				'label'   => __( 'Sort order', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'DESC',
				'options' => [
					'ASC'  => __( 'ASC', 'tlp-food-menu' ),
					'DESC' => __( 'DESC', 'tlp-food-menu' ),
				],
			]
		);

		$this->add_control(
			'ignore_sticky_posts',
			[
				'label'        => __( 'Ignore sticky post', 'tlp-food-menu' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => __( 'On', 'tlp-food-menu' ),
				'label_off'    => __( 'Off', 'tlp-food-menu' ),
				'return_value' => 'on',
				'default'      => 'on',
			]
		);

		$this->end_controls_section();
	}
}
