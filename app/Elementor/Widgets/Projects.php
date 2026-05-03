<?php
/**
 * @author  radiustheme
 * @since   1.0
 * @version 1.2
 */

namespace TLPFoodMenu\Elementor\Widgets;

use Elementor\Controls_Manager;
use TLPFoodMenu\Helper\Fns;
use TLPFoodMenu\Abstracts\ElementorBase;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Post Class
 */
class Projects extends ElementorBase {

	/**
	 * Class Constructor
	 *
	 * @param $data
	 * @param $args
	 *
	 * @throws \Exception
	 */
	public function __construct( $data = [], $args = null ) {
		$this->foodmenu_name = esc_html__( 'Project Grid', 'tlp-food-menu' );
		$this->foodmenu_base = 'foodmenu-projects-grid';
		parent::__construct( $data, $args );
	}

	/**
	 * Register Controls
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->content( $this );
		$this->thumbnail_settings( $this );
		$this->title_settings( $this );
		$this->excerpt_settings( $this );
		$this->meta_settings( $this );
		$this->readmore_settings( $this );
		$this->post_card_settings( $this );
	}

	/**
	 * Content Tab
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function content( $object ) {
		// widget title
		$object->start_controls_section(
			'foodmenu_post_grid',
			[
				'label' => esc_html__( 'Project Grid', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$object->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Style', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'default',
				'options' => [
					'default' => __( 'Grid 1', 'food_menu' ),
					'grid-2'  => __( 'Grid 2', 'food_menu' ),
					'grid-3'  => __( 'Grid 3', 'food_menu' ),
					'grid-4'  => __( 'Grid 4', 'food_menu' ),
					'list'    => __( 'List 1', 'food_menu' ),
					'list-2'  => __( 'List 2', 'food_menu' ),
				],

			]
		);
		$object->add_responsive_control(
			'grid_column',
			[
				'label'          => esc_html__( 'Grid Column', 'tlp-food-menu' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '4',
				'tablet_default' => '6',
				'mobile_default' => '12',
				'options'        => Fns::column_list(),

			]
		);

		$object->add_control(
			'title_tag',
			[
				'label'   => esc_html__( 'Title Tag', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => [
					'h1' => esc_html__( 'H1', 'tlp-food-menu' ),
					'h2' => esc_html__( 'H2', 'tlp-food-menu' ),
					'h3' => esc_html__( 'H3', 'tlp-food-menu' ),
					'h4' => esc_html__( 'H4', 'tlp-food-menu' ),
					'h5' => esc_html__( 'H5', 'tlp-food-menu' ),
					'h6' => esc_html__( 'H6', 'tlp-food-menu' ),
				],
			]
		);

		$object->add_responsive_control(
			'alignment',
			[
				'label'     => __( 'Alignment', 'tlp-food-menu' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [
						'title' => __( 'Left', 'tlp-food-menu' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => __( 'Center', 'tlp-food-menu' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'  => [
						'title' => __( 'Right', 'tlp-food-menu' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .article-inner-wrapper' => 'text-align: {{VALUE}};',
				],
			]
		);

		$object->add_control(
			'field_visibility',
			[
				'label'     => __( 'Field Visibility', 'tlp-food-menu' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);


		$object->add_control(
			'thumbnail_visibility',
			[
				'label'        => esc_html__( 'Thumbnail Visibility', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'on',
				'return_value' => 'on',
			]
		);

		$object->add_control(
			'excerpt_visibility',
			[
				'label'   => esc_html__( 'Excerpt Visibility', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SWITCHER,
				'default'      => 'on',
				'return_value' => 'on',
			]
		);

		$object->add_control(
			'meta_visibility',
			[
				'label'   => esc_html__( 'Meta Visibility', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SWITCHER,
				'default'      => 'on',
				'return_value' => 'on',
			]
		);

		$object->add_control(
			'readmore_visibility',
			[
				'label'   => esc_html__( 'Read More Visibility', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SWITCHER,
				'default'      => 'on',
				'return_value' => 'on',
			]
		);


		$object->add_control(
			'query_visibility',
			[
				'label'     => __( 'Query Settings', 'tlp-food-menu' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);


		$object->add_control(
			'post_limit',
			[
				'label'       => __( 'Post Per Page', 'tlp-food-menu' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter Post Limit', 'tlp-food-menu' ),
				'description' => __( 'Enter number of post to show.', 'tlp-food-menu' ),
				'default'     => '6',
			]
		);

		$object->add_control(
			'post_source',
			[
				'label'       => __( 'Post Source', 'tlp-food-menu' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => [
					'most_recent' => __( 'From all recent post', 'tlp-food-menu' ),
					'by_category' => __( 'By Category', 'tlp-food-menu' ),
					'by_id'       => __( 'By Post ID', 'tlp-food-menu' ),
				],
				'default'     => [ 'most_recent' ],
				'description' => __( 'Select posts source that you like to show.', 'tlp-food-menu' ),
			]
		);

		$object->add_control(
			'categories',
			[
				'type'                 => 'raw-select2',
				'label'                => esc_html__( 'Choose Categories', 'tlp-food-menu' ),
				'source_name'          => 'taxonomy',
				'source_type'          => 'foodmenu-project-category',
				'multiple'             => true,
				'label_block'          => true,
				'minimum_input_length' => 1,
				'condition'            => [
					'post_source' => 'by_category',
				],
			]
		);

		$object->add_control(
			'post_id',
			[
				'type'                 => 'raw-select2',
				'label'                => __( 'Enter post IDs', 'tlp-food-menu' ),
				'description'          => __( 'Enter the post IDs separated by comma', 'tlp-food-menu' ),
				'source_name'          => 'post',
				'source_type'          => 'foodmenu-project',
				'multiple'             => true,
				'label_block'          => true,
				'minimum_input_length' => 3,
				'condition'            => [
					'post_source' => 'by_id',
				],
			]
		);

		$object->add_control(
			'offset',
			[
				'label'       => __( 'Post offset', 'tlp-food-menu' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter Post offset', 'tlp-food-menu' ),
				'description' => __( 'Number of post to displace or pass over. The offset parameter is ignored when post limit => -1 (show all posts) is used.', 'tlp-food-menu' ),
			]
		);

		$object->add_control(
			'exclude',
			[
				'type'                 => 'raw-select2',
				'label'                => __( 'Exclude posts', 'tlp-food-menu' ),
				'description'          => __( 'Choose posts for exclude', 'tlp-food-menu' ),
				'source_name'          => 'post',
				'source_type'          => 'foodmenu-project',
				'multiple'             => true,
				'label_block'          => true,
				'minimum_input_length' => 3,
			]
		);

		$object->add_control(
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

		$object->add_control(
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


		$object->end_controls_section();
	}

	/**
	 * Thumbnail Settings
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function thumbnail_settings( $object ) {
		// Thumbnail style
		//========================================================
		$object->start_controls_section(
			'thumbnail_style',
			[
				'label'     => __( 'Thumbnail Style', 'tlp-food-menu' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'thumbnail_visibility' => 'on'
				]
			]
		);

		$object->add_control(
			'thumbnail_size',
			[
				'label'   => esc_html__( 'Image Size', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'large',
				'options' => Fns::image_size_lists(),
			]
		);

		$object->add_responsive_control(
			'image_height',
			[
				'label'      => __( 'Image Aspect (Out of 10)', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 1,
						'max'  => 20,
						'step' => .5,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .post-thumbnail-wrap.post-grid .post-thumbnail' => 'aspect-ratio: 10 / {{SIZE}};',
				],
			]
		);

		$object->add_control(
			'thumb_box_radius',
			[
				'label'      => __( 'Thumbnail Radius', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .post-thumbnail-wrap .post-thumbnail' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);


		// Start Icon Style Tab.
		$object->start_controls_tabs(
			'icon_style_tabs'
		);

		// Normal Style.
		$object->start_controls_tab(
			'icon_style_normal_tab',
			[
				'label' => __( 'Normal', 'foodmenu-core' ),
			]
		);

		$object->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'overlay_bg',
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Overlay Background', 'tlp-food-menu' ),
					],
				],
				'types'          => [ 'classic', 'gradient' ],
				'selector'       => '{{WRAPPER}}.is-overlay-yes .post-thumbnail-wrap .post-thumbnail::before',
			]
		);

		$object->end_controls_tab();

		// Hover Style
		$object->start_controls_tab(
			'icon_style_hover_tab',
			[
				'label' => __( 'Hover', 'foodmenu-core' ),
			]
		);

		$object->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'overlay_bg_hover',
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Overlay Background:hover', 'tlp-food-menu' ),
					],
				],
				'types'          => [ 'classic', 'gradient' ],
				'selector'       => '{{WRAPPER}}.is-overlay-yes .post-thumbnail-wrap .post-thumbnail::after',
			]
		);
		$object->end_controls_tab();

		$object->end_controls_tabs();
		// End Icon Style Tab.


		$object->end_controls_section();
	}

	/**
	 * Title Settings
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function title_settings( $object ) {

		// Title Settings
		//=====================================================================
		$object->start_controls_section(
			'title_style',
			[
				'label' => __( 'Title Style', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);


		$object->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .tlp-food-menu-post-card .entry-title',
			]
		);

		$object->add_control(
			'title_spacing',
			[
				'label'              => __( 'Title Spacing', 'tlp-food-menu' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'selectors'          => [
					'{{WRAPPER}} .tlp-food-menu-post-card .entry-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'allowed_dimensions' => 'vertical',
				'default'            => [
					'top'      => '',
					'right'    => '',
					'bottom'   => '14',
					'left'     => '',
					'isLinked' => false,
				],
			]
		);

		$object->start_controls_tabs(
			'title_style_tabs'
		);

		$object->start_controls_tab(
			'title_normal_tab',
			[
				'label' => __( 'Normal', 'tlp-food-menu' ),
			]
		);

		$object->add_control(
			'title_color',
			[
				'label'     => __( 'Title Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tlp-food-menu-post-card .entry-title a' => 'color: {{VALUE}}',
				],
			]
		);

		$object->end_controls_tab();

		$object->start_controls_tab(
			'title_hover_tab',
			[
				'label' => __( 'Hover', 'tlp-food-menu' ),
			]
		);

		$object->add_control(
			'title_hover_color',
			[
				'label'     => __( 'Title Hover Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tlp-food-menu-post-card .entry-title a:hover' => 'color: {{VALUE}} !important',
				],
			]
		);

		$object->end_controls_tab();

		$object->end_controls_tabs();

		$object->end_controls_section();
	}

	/**
	 * Excerpt Settings
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function excerpt_settings( $object ) {
		// Content Settings
		//=====================================================================

		$object->start_controls_section(
			'content_style',
			[
				'label'     => __( 'Excerpt Style', 'tlp-food-menu' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'excerpt_visibility' => 'yes'
				]
			]
		);

		$object->add_control(
			'content_limit',
			[
				'label'   => __( 'Excerpt Limit', 'tlp-food-menu' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '15',
			]
		);

		$object->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'content_typography',
				'selector' => '{{WRAPPER}} .article-inner-wrapper .entry-content',
			]
		);

		$object->add_control(
			'content_spacing',
			[
				'label'              => __( 'Excerpt Spacing', 'tlp-food-menu' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'selectors'          => [
					'{{WRAPPER}} .article-inner-wrapper .entry-content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'allowed_dimensions' => 'vertical',
				'default'            => [
					'top'      => '',
					'right'    => '',
					'bottom'   => '',
					'left'     => '',
					'isLinked' => false,
				],
			]
		);

		$object->add_control(
			'content_color',
			[
				'label'     => __( 'Content Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .article-inner-wrapper .entry-content' => 'color: {{VALUE}}',
				],
			]
		);

		$object->end_controls_section();
	}

	/**
	 * Meta Settings
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function meta_settings( $object ) {


		$object->start_controls_section(
			'meta_info_style',
			[
				'label'     => __( 'Meta Settings', 'tlp-food-menu' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'meta_visibility' => 'yes'
				]
			]
		);

		$this->add_control(
			'meta_list',
			[
				'label'       => __( 'Choose Meta', 'tlp-food-menu' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => Fns::post_general_meta(),
				'label_block' => true,
				'description' => __( 'Select post meta.', 'tlp-food-menu' ),
			]
		);


		$object->add_control(
			'meta_author',
			[
				'label'   => esc_html__( 'Author Avatar', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => false,
			]
		);

		$object->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'post_meta_typography',
				'selector' => '{{WRAPPER}} .blog-box .post-content .post-meta a',
			]
		);

		$object->add_control(
			'above_cat_radius',
			[
				'label'      => __( 'Above Category Radius', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .tlp-food-menu-post-card .separate-meta a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$object->start_controls_tabs(
			'post_meta_style_tabs'
		);

		$object->start_controls_tab(
			'post_meta_normal_tab',
			[
				'label' => __( 'Normal', 'tlp-food-menu' ),
			]
		);


		$object->add_control(
			'meta_color',
			[
				'label'     => __( 'Meta Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .food_menu-post-meta' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'author_color',
			[
				'label'     => __( 'Author Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .food_menu-post-meta .author a' => 'color: {{VALUE}}',
				],
			]
		);

		$object->end_controls_tab();

		$object->start_controls_tab(
			'post_meta_hover_tab',
			[
				'label' => __( 'Hover', 'tlp-food-menu' ),
			]
		);

		$object->add_control(
			'link_hover_color',
			[
				'label'     => __( 'Meta Color:hover', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .food_menu-post-meta a:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$object->end_controls_tab();

		$object->end_controls_tabs();

		$object->end_controls_section();
	}

	/**
	 * Read More Settings
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function readmore_settings( $object ) {

		//Read More Style
		//====================

		$object->start_controls_section(
			'readmore_style',
			[
				'label'     => __( 'Read More Style', 'tlp-food-menu' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'readmore_visibility' => 'yes'
				]
			]
		);


		$object->add_control(
			'readmore_text',
			[
				'label'       => __( 'Button Text', 'tlp-food-menu' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Read More', 'tlp-food-menu' ),
				'placeholder' => __( 'Type your title here', 'tlp-food-menu' ),
			]
		);

		$object->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'readmore_typography',
				'selector' => '{{WRAPPER}} .tlp-food-menu-post-card .entry-footer .btn',
			]
		);

		$object->add_control(
			'readmore_spacing',
			[
				'label'              => __( 'Button Spacing', 'tlp-food-menu' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'allowed_dimensions' => 'vertical',
				'default'            => [
					'top'      => '',
					'right'    => '',
					'bottom'   => '',
					'left'     => '',
					'isLinked' => false,
				],
				'selectors'          => [
					'{{WRAPPER}} .tlp-food-menu-post-card .entry-footer' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$object->add_control(
			'readmore_padding',
			[
				'label'      => __( 'Button Padding', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .tlp-food-menu-post-card .entry-footer .btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);


		$object->add_control(
			'btn_border_radius',
			[
				'label'      => __( 'Border Radius', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .tlp-food-menu-post-card .entry-footer .btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$object->add_control(
			'show_btn_icon',
			[
				'label'        => __( 'Show Button Icon', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'tlp-food-menu' ),
				'label_off'    => __( 'Hide', 'tlp-food-menu' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$object->add_control(
			'btn_icon',
			[
				'label'            => __( 'Choose Icon', 'tlp-food-menu' ),
				'type'             => Controls_Manager::ICONS,
				'fa4compatibility' => 'icon',
				'recommended'      => [
					'fa-solid'   => [
						'chevron-right',
						'angle-right',
						'angle-double-right',
						'caret-right',
						'arrow-right',
						'caret-square-right',
						'long-arrow-alt-right'
					],
					'fa-regular' => [
						'caret-square-right',
						'arrow-right',
					],
				],
				'skin'             => 'inline',
				'label_block'      => false,
				'condition'        => [
					'show_btn_icon' => 'yes',
				],
			]
		);


		//Button style Tabs
		$object->start_controls_tabs(
			'readmore_style_tabs'
		);

		$object->start_controls_tab(
			'readmore_style_normal_tab',
			[
				'label' => __( 'Normal', 'tlp-food-menu' ),
			]
		);

		$object->add_control(
			'readmore_color',
			[
				'label'     => __( 'Text Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tlp-food-menu-post-card .entry-footer .btn' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'icon_color',
			[
				'label'     => __( 'Icon Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tlp-food-menu-post-card .entry-footer .btn :is(i, svg)' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'readmore_bg',
			[
				'label'     => __( 'Background Color', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tlp-food-menu-post-card .entry-footer .btn' => 'background-color: {{VALUE}}',
				],
			]
		);

		$object->end_controls_tab();

		$object->start_controls_tab(
			'readmore_style_hover_tab',
			[
				'label' => __( 'Hover', 'tlp-food-menu' ),
			]
		);

		$object->add_control(
			'readmore_color_hover',
			[
				'label'     => __( 'Text Color:hover', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tlp-food-menu-post-card .entry-footer .btn:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'icon_color_hover',
			[
				'label'     => __( 'Icon Color:hover', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tlp-food-menu-post-card .entry-footer .btn:hover :is(i, svg)' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'readmore_bg_hover',
			[
				'label'     => __( 'Background Color:hover', 'tlp-food-menu' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tlp-food-menu-post-card .entry-footer .btn:hover' => 'background-color: {{VALUE}}',
				],
			]
		);

		$object->end_controls_tab();

		$object->end_controls_tabs();
		$object->end_controls_section();

	}

	/**
	 * Post Card Styles
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function post_card_settings( $object ) {
		$object->start_controls_section(
			'post_card_style',
			[
				'label' => __( 'Post Card Style', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'card_bg',
				'selector' => '{{WRAPPER}} .article-inner-wrapper',
				'types'    => [ 'classic', 'gradient' ],
			]
		);

		$this->add_responsive_control(
			'card_padding',
			[
				'label'      => __( 'Padding', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .article-inner-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$object->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'box_shadow',
				'label'    => __( 'Box Shadow', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .article-inner-wrapper',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'button_border',
				'label'    => __( 'Border', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .article-inner-wrapper',
			]
		);

		$object->add_control(
			'main_box_radius',
			[
				'label'      => __( 'Border Radius', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .article-inner-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$object->end_controls_section();
	}

	/**
	 * Content Render
	 *
	 * @return void
	 */
	protected function render() {
		$data = $this->get_settings();

		$args = [
			'post_type'           => 'foodmenu-project',
			'ignore_sticky_posts' => 1,
			'posts_per_page'      => $data['post_limit'],
			'post_status'         => 'publish',
		];

		if ( ! empty ( $data['orderby'] ) ) {
			$args['orderby'] = $data['orderby'];
		}

		if ( ! empty( $data['order'] ) ) {
			$args['order'] = $data['order'];
		}

		if ( $data['post_source'] == 'by_category' && ! empty( $data['categories'] ) ) {
			$args['tax_query'] = [
				[
					'taxonomy' => 'foodmenu-project-category',
					'field'    => 'term_id',
					'terms'    => $data['categories'],
				],
			];
		}

		if ( $data['post_source'] == 'by_id' && ! empty( $data['post_id'] ) ) {
			$args['post__in'] = $data['post_id'];
		}

		if ( ! empty( $data['exclude'] ) ) {
			$args['post__not_in'] = $data['exclude'];
		}

		if ( $data['offset'] ) {
			$args['offset'] = $data['offset'];
		}

		$query = new \WP_Query( $args );

		$common_class = 'tlp-food-menu-post-card food_menu-project-item';
		$blog_style   = 'blog-' . $data['layout'];
		$masonry      = false ? 'masonry-item' : '';
		$post_classes = Fns::class_list( [
			'blog-post-card',
			$common_class,
			$blog_style,
			$masonry,
			Fns::grid_column( $data )
		] );
		?>
        <div class="foodmenu-el-project-wrapper project-grid <?php echo esc_attr( $data['layout'] ) ?>">
			<?php if ( $query->have_posts() ) : ?>
                <div class="row">
					<?php while ( $query->have_posts() ) : $query->the_post(); ?>
                        <article data-post-id="<?php the_ID(); ?>" <?php post_class( $post_classes ); ?>>
							<?php Fns::get_template( "elementor/projects/project-{$data['layout']}", $data ); ?>
                        </article>
					<?php
					endwhile; ?>
                </div>
			<?php endif; ?>
			<?php wp_reset_postdata(); ?>
        </div>
		<?php
	}

}