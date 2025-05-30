<?php
/**
 * QueryTraits
 */

namespace RawAddons\Elementor\FieldsTraits;

// Do not allow directly accessing this file.
use Elementor\Controls_Manager;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

trait PostQueryTraits {

	protected function query() {
		$post_types = Fns::get_post_types();

		$this->start_controls_section(
			'query_section',
			[
				'label' => esc_html__( 'Query', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$singlePostType = $post_types + [ 'current_query' => __( 'Current Query', 'the-post-grid' ) ];

		$this->add_control(
			'multi_post_type',
			[
				'label'        => esc_html__( 'Enable Multiple Post Type?', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'on',
				'return_value' => 'on',
			]
		);

		$this->add_control(
			'post_type',
			[
				'label'     => esc_html__( 'Post Type', 'the-post-grid' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => $singlePostType,
				'default'   => 'post',
				'condition' => [
					'multi_post_type!' => 'on',
				],
			]
		);
		$this->add_control(
			'post_types',
			[
				'label'     => esc_html__( 'Post Types', 'the-post-grid' ),
				'type'      => Controls_Manager::SELECT2,
				'multiple'  => true,
				'options'   => $post_types,
				'default'   => [ 'post' ],
				'condition' => [
					'multi_post_type' => 'on',
				],
			]
		);

		$this->add_control(
			'post_limit',
			[
				'label'       => __( 'Post Per Page', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter Post Limit', 'raw-addons' ),
				'description' => __( 'Enter number of post to show.', 'raw-addons' ),
				'default'     => '12',
			]
		);

		$this->add_control(
			'quick_query',
			[
				'label'       => esc_html__( 'Quick Query', 'the-post-grid' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => [
					'default'                     => esc_html__( '--Quick Query--', 'the-post-grid' ),
					'popular_post_1_day_view'     => esc_html__( 'Popular Post (1 Day View)', 'the-post-grid' ),
					'popular_post_7_days_view'    => esc_html__( 'Popular Post (7 Days View)', 'the-post-grid' ),
					'popular_post_30_days_view'   => esc_html__( 'Popular Post (30 Days View)', 'the-post-grid' ),
					'popular_post_all_times_view' => esc_html__( 'Popular Post (All time View)', 'the-post-grid' ),
					'most_comment_1_day'          => esc_html__( 'Most Comment (1 Day)', 'the-post-grid' ),
					'most_comment_7_days'         => esc_html__( 'Most Comment (7 Days)', 'the-post-grid' ),
					'most_comment_30_days'        => esc_html__( 'Most Comment (30 Days)', 'the-post-grid' ),
					'random_post_7_days'          => esc_html__( 'Random Posts (7 Days)', 'the-post-grid' ),
					'random_post_30_days'         => esc_html__( 'Random Post (30 Days)', 'the-post-grid' ),
					'related_category'            => esc_html__( 'Related Posts (Category)', 'the-post-grid' ),
					'related_tag'                 => esc_html__( 'Related Posts (Tag)', 'the-post-grid' ),
					'related_cat_tag'             => esc_html__( 'Related Posts (Tag and Category)', 'the-post-grid' ),
				],
				'classes'     => rtTPG()->hasPro() ? '' : 'tpg-pro-field-select',
				'default'     => 'default',
				'description' => esc_html__( 'If you choose any value from here the orderby worn\'t work.', 'the-post-grid' ),
			]
		);

		$this->add_control(
			'post_id',
			[
				'type'                 => 'raw-select2',
				'label'                => __( 'By Posts', 'raw-addons' ),
				'source_name'          => 'post',
				'source_type'          => 'post',
				'multiple'             => true,
				'label_block'          => true,
				'minimum_input_length' => 3,
				'condition'            => [
					'multi_post_type!' => 'on',
				],
			]
		);

		/*$this->add_control(
			'category',
			[
				'type'                 => 'raw-select2',
				'label'                => esc_html__( 'By Categories', 'raw-addons' ),
				'source_name'          => 'taxonomy',
				'source_type'          => 'category',
				'multiple'             => true,
				'label_block'          => true,
				'minimum_input_length' => 1,
			]
		);

		$this->add_control(
			'post_tag',
			[
				'type'                 => 'raw-select2',
				'label'                => esc_html__( 'By Tags', 'raw-addons' ),
				'source_name'          => 'taxonomy',
				'source_type'          => 'post_tag',
				'multiple'             => true,
				'label_block'          => true,
				'minimum_input_length' => 1,
			]
		);*/

		$taxonomies = get_taxonomies( [], 'objects' );
		foreach ( $taxonomies as $taxonomy => $tax_obj ) {
			if ( ! isset( $tax_obj->object_type[0] )
			     || ! in_array( $tax_obj->object_type[0], array_keys( $post_types ) )
			     || in_array( $taxonomy, Fns::get_excluded_taxonomy() )
			) {
				continue;
			}

			$this->add_control(
				$taxonomy . '_ids',
				[
					'label'       => esc_html__( 'By ', 'the-post-grid' ) . $tax_obj->label,
					'type'        => Controls_Manager::SELECT2,
					'label_block' => true,
					'multiple'    => true,
					'options'     => Fns::tpg_get_categories_by_id( $taxonomy ),
					'condition'   => [
						'post_type'        => $tax_obj->object_type,
						'multi_post_type!' => 'on',
					],
				]
			);

			$this->add_control(
				$taxonomy . '_ids2',
				[
					'label'       => esc_html__( 'By ', 'the-post-grid' ) . $tax_obj->label,
					'type'        => Controls_Manager::SELECT2,
					'label_block' => true,
					'multiple'    => true,
					'options'     => Fns::tpg_get_categories_by_id( $taxonomy ),
					'condition'   => [
						'multi_post_type' => 'on',
					],
				]
			);
		}

		$this->add_control(
			'tax_relation',
			[
				'label'   => __( 'Taxonomy Relation', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'OR'  => __( 'OR', 'raw-addons' ),
					'AND' => __( 'AND', 'raw-addons' ),
				],
				'default' => 'OR',
			]
		);

		$this->add_control(
			'author',
			[
				'label'       => esc_html__( 'By Author', 'the-post-grid' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'options'     => Fns::rawadd_get_users(),
			]
		);

		$this->add_control(
			'offset',
			[
				'label'       => __( 'Post offset', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter Post offset', 'raw-addons' ),
				'description' => __( 'Number of post to displace or pass over. The offset parameter is ignored when post limit => -1 (show all posts) is used.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'exclude',
			[
				'type'                 => 'raw-select2',
				'label'                => __( 'Exclude posts', 'raw-addons' ),
				'description'          => __( 'Choose posts for exclude', 'raw-addons' ),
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
				'label'          => esc_html__( 'Date Range (Start - End)', 'the-post-grid' ),
				'type'           => Controls_Manager::DATE_TIME,
				'placeholder'    => 'Choose date range',
				'description'    => esc_html__( 'Note: Press the Delete (Del) key to clear the selected date range.', 'the-post-grid' ),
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
				'label'   => __( 'Order by', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'date',
				'options' => [
					'date'           => __( 'Date', 'raw-addons' ),
					'ID'             => __( 'Order by post ID', 'raw-addons' ),
					'author'         => __( 'Author', 'raw-addons' ),
					'title'          => __( 'Title', 'raw-addons' ),
					'modified'       => __( 'Last modified date', 'raw-addons' ),
					'parent'         => __( 'Post parent ID', 'raw-addons' ),
					'comment_count'  => __( 'Number of comments', 'raw-addons' ),
					'menu_order'     => __( 'Menu order', 'raw-addons' ),
					'meta_value'     => __( 'Meta value', 'raw-addons' ),
					'meta_value_num' => __( 'Meta value number', 'raw-addons' ),
					'rand'           => __( 'Random order', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'order',
			[
				'label'   => __( 'Sort order', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'DESC',
				'options' => [
					'ASC'  => __( 'ASC', 'raw-addons' ),
					'DESC' => __( 'DESC', 'raw-addons' ),
				],
			]
		);

		$this->end_controls_section();
	}

}