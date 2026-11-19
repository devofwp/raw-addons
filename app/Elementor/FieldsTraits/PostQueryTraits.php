<?php
/**
 * QueryTraits
 */

namespace RawAddons\Elementor\FieldsTraits;

use Elementor\Controls_Manager;
use RawAddons\Helper\Fns;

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
				'label' => esc_html__( 'Query', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$post_type_options = [ 'current_query' => __( 'Current Query', 'raw-addons' ) ] + $post_types;

		$post_type_args = [
			'label'       => esc_html__( 'Post Type', 'raw-addons' ),
			'type'        => Controls_Manager::SELECT2,
			'multiple'    => true,
			'label_block' => true,
			'options'     => $post_type_options,
			'default'     => [ 'post' ],
			'description' => esc_html__( 'Select one or more post types to display together.', 'raw-addons' ),
		];

		if ( ! RawAddons()->has_pro() ) {
			$post_type_args['classes'] = 'raw-addons-pro-field';
		}

		$this->add_control( 'post_type', $post_type_args );

		$this->add_control(
			'post_limit',
			[
				'label'       => __( 'Post Per Page', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter Post Limit', 'raw-addons' ),
				'description' => __( 'How many posts to show. Use -1 to show all.', 'raw-addons' ),
				'default'     => '12',
			]
		);

		$this->add_control(
			'quick_query',
			[
				'label'       => esc_html__( 'Quick Query', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => [
					''                            => esc_html__( '--Quick Query--', 'raw-addons' ),
					'popular_post_1_day_view'     => esc_html__( 'Popular Post (1 Day View)', 'raw-addons' ),
					'popular_post_7_days_view'    => esc_html__( 'Popular Post (7 Days View)', 'raw-addons' ),
					'popular_post_30_days_view'   => esc_html__( 'Popular Post (30 Days View)', 'raw-addons' ),
					'popular_post_all_times_view' => esc_html__( 'Popular Post (All time View)', 'raw-addons' ),
					'most_comment_1_day'          => esc_html__( 'Most Comment (1 Day)', 'raw-addons' ),
					'most_comment_7_days'         => esc_html__( 'Most Comment (7 Days)', 'raw-addons' ),
					'most_comment_30_days'        => esc_html__( 'Most Comment (30 Days)', 'raw-addons' ),
					'random_post_7_days'          => esc_html__( 'Random Posts (7 Days)', 'raw-addons' ),
					'random_post_30_days'         => esc_html__( 'Random Post (30 Days)', 'raw-addons' ),
					'related_category'            => esc_html__( 'Related Posts (Category)', 'raw-addons' ),
					'related_tag'                 => esc_html__( 'Related Posts (Tag)', 'raw-addons' ),
					'related_cat_tag'             => esc_html__( 'Related Posts (Tag and Category)', 'raw-addons' ),
				],
				'default'     => '',
				'description' => esc_html__( 'Popular, most-commented and random choices replace the Order by setting.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'post_id',
			[
				'type'                 => 'raw-select2',
				'label'                => __( 'By Posts', 'raw-addons' ),
				'description'          => esc_html__( 'Shows only these posts. Leave empty to use the other filters.', 'raw-addons' ),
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
					'label'       => esc_html__( 'By ', 'raw-addons' ) . $tax_obj->label,
					'description' => esc_html__( 'Shows only posts in the selected terms. Leave empty for all.', 'raw-addons' ),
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
				'label'       => __( 'Taxonomy Relation', 'raw-addons' ),
				'description' => esc_html__( 'OR shows posts matching any taxonomy filter; AND requires all of them.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => [
					'OR'  => __( 'OR', 'raw-addons' ),
					'AND' => __( 'AND', 'raw-addons' ),
				],
				'default'     => 'OR',
			]
		);

		$this->add_control(
			'author',
			[
				'label'       => esc_html__( 'By Author', 'raw-addons' ),
				'description' => esc_html__( 'Shows only posts written by the selected authors.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'options'     => Fns::raw_addons_get_users(),
			]
		);

		$this->add_control(
			'offset',
			[
				'label'       => __( 'Post offset', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter Post offset', 'raw-addons' ),
				'description' => __( 'Number of posts to skip. Ignored when Post Per Page is -1.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'exclude',
			[
				'type'                 => 'raw-select2',
				'label'                => __( 'Exclude posts', 'raw-addons' ),
				'description'          => __( 'Posts to leave out of the results.', 'raw-addons' ),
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
				'label'          => esc_html__( 'Date Range (Start - End)', 'raw-addons' ),
				'type'           => Controls_Manager::DATE_TIME,
				'placeholder'    => 'Choose date range',
				'description'    => esc_html__( 'Note: Press the Delete (Del) key to clear the selected date range.', 'raw-addons' ),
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
					'meta_value'     => __( 'Meta value', 'raw-addons' ), //phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
					'meta_value_num' => __( 'Meta value number', 'raw-addons' ),
					'rand'           => __( 'Random order', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'orderby_meta_key',
			[
				'label'       => __( 'Meta key', 'raw-addons' ),
				'description' => __( 'Custom field name to sort by, e.g. _price. Posts without this field are left out.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'condition'   => [
					'orderby' => [ 'meta_value', 'meta_value_num' ],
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

		$this->add_control(
			'sticky_posts',
			[
				'label'       => __( 'Sticky posts', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => '',
				'options'     => [
					''        => __( 'Normal order', 'raw-addons' ),
					'first'   => __( 'Show first', 'raw-addons' ),
					'only'    => __( 'Only sticky posts', 'raw-addons' ),
					'exclude' => __( 'Leave out', 'raw-addons' ),
				],
				'description' => __( 'Sticky posts are the ones marked "Stick to the top". "Show first" keeps them in front of newer posts, e.g. for a homepage lead.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'avoid_duplicates',
			[
				'label'        => __( 'Avoid duplicates', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'on',
				'default'      => '',
				'description'  => __( 'Leave out posts already shown by post widgets placed earlier on this page.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'ignore_sticky_posts',
			[
				'label'        => __( 'Ignore sticky post', 'raw-addons' ),
				'description'  => esc_html__( 'Stops WordPress from pulling sticky posts to the top of the list.', 'raw-addons' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => __( 'On', 'raw-addons' ),
				'label_off'    => __( 'Off', 'raw-addons' ),
				'return_value' => 'on',
				'default'      => 'on',
			]
		);

		$this->end_controls_section();
	}
}
