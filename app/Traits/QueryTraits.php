<?php
/**
 * PostTraits
 */

namespace RawAddons\Traits;

// Do not allow directly accessing this file.
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

trait QueryTraits {
	protected function query( $object ) {

		$object->start_controls_section(
			'query_section',
			[
				'label' => esc_html__( 'Query', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$object->add_control(
			'post_limit',
			[
				'label'       => __( 'Post Per Page', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter Post Limit', 'raw-addons' ),
				'description' => __( 'Enter number of post to show.', 'raw-addons' ),
				'default'     => '12',
			]
		);

		$object->add_control(
			'post_id',
			[
				'type'                 => 'raw-select2',
				'label'                => __( 'By Posts', 'raw-addons' ),
				'source_name'          => 'post',
				'source_type'          => 'post',
				'multiple'             => true,
				'label_block'          => true,
				'minimum_input_length' => 3,
			]
		);

		$object->add_control(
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

		$object->add_control(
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
		);

		$object->add_control(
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

		$object->add_control(
			'offset',
			[
				'label'       => __( 'Post offset', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter Post offset', 'raw-addons' ),
				'description' => __( 'Number of post to displace or pass over. The offset parameter is ignored when post limit => -1 (show all posts) is used.', 'raw-addons' ),
			]
		);

		$object->add_control(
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

		$object->add_control(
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

		$object->add_control(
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

		$object->end_controls_section();
	}
}