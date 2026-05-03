<?php
/**
 * PostTraits
 */

namespace TLPFoodMenu\Traits;

// Do not allow directly accessing this file.
use Elementor\Controls_Manager;
use TLPFoodMenu\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

trait QueryTraits {

	protected function query() {
		$post_types = Fns::get_post_types();

		$this->start_controls_section(
			'query_section',
			[
				'label' => esc_html__( 'Query', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$singlePostType = $post_types + [ 'current_query' => __( 'Current Query', 'tlp-food-menu' ) ];

		$this->add_control(
			'multi_post_type',
			[
				'label'        => esc_html__( 'Enable Multiple Post Type?', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'on',
				'return_value' => 'on',
			]
		);

		$this->add_control(
			'post_type',
			[
				'label'     => esc_html__( 'Post Type', 'tlp-food-menu' ),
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
				'label'     => esc_html__( 'Post Types', 'tlp-food-menu' ),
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
				'label'       => __( 'Post Per Page', 'tlp-food-menu' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter Post Limit', 'tlp-food-menu' ),
				'description' => __( 'Enter number of post to show.', 'tlp-food-menu' ),
				'default'     => '12',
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
				'condition'            => [
					'multi_post_type!' => 'on',
				],
			]
		);

		/*$this->add_control(
			'category',
			[
				'type'                 => 'raw-select2',
				'label'                => esc_html__( 'By Categories', 'tlp-food-menu' ),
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
				'label'                => esc_html__( 'By Tags', 'tlp-food-menu' ),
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
					'label'       => esc_html__( 'By ', 'tlp-food-menu' ) . $tax_obj->label,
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
					'label'       => esc_html__( 'By ', 'tlp-food-menu' ) . $tax_obj->label,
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
					'meta_value'     => __( 'Meta value', 'tlp-food-menu' ),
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

		$this->end_controls_section();
	}

}