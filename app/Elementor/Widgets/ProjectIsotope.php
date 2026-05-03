<?php
/**
 * @author  radiustheme
 * @since   1.0
 * @version 1.0
 */

namespace TLPFoodMenu\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use TLPFoodMenu\Abstracts\ElementorBase;
use TLPFoodMenu\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ProjectIsotope Class
 */
class ProjectIsotope extends ElementorBase {

	/**
	 * Class Constructor
	 *
	 * @param $data
	 * @param $args
	 *
	 * @throws \Exception
	 */
	public function __construct( $data = [], $args = null ) {
		$this->foodmenu_name      = esc_html__( 'Project Isotope', 'tlp-food-menu' );
		$this->foodmenu_base      = 'foodmenu-project-isotope';
		$this->foodmenu_translate = array(
			'cols' => array(
				'12' => esc_html__( '1 Col', 'tlp-food-menu' ),
				'6'  => esc_html__( '2 Col', 'tlp-food-menu' ),
				'4'  => esc_html__( '3 Col', 'tlp-food-menu' ),
				'3'  => esc_html__( '4 Col', 'tlp-food-menu' ),
				'2'  => esc_html__( '6 Col', 'tlp-food-menu' ),
			),
		);
		parent::__construct( $data, $args );
	}

	/**
	 * Register Controls
	 *
	 * @return void
	 */
	protected function register_controls() {

		$this->start_controls_section(
			'sec_general',
			[
				'label' => esc_html__( 'General', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Project Layout', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'style-1' => esc_html__( 'Project Grid 01', 'tlp-food-menu' ),
					'style-2' => esc_html__( 'Project Grid 02', 'tlp-food-menu' ),
					'style-3' => esc_html__( 'Project Grid 03', 'tlp-food-menu' ),
					'style-4' => esc_html__( 'Project Grid 04', 'tlp-food-menu' ),
					'style-5' => esc_html__( 'Project Grid 05', 'tlp-food-menu' ),
					'style-6' => esc_html__( 'Project Grid 06', 'tlp-food-menu' ),
					'style-7' => esc_html__( 'Project Grid 07', 'tlp-food-menu' ),
				],
				'default' => 'style-1',
			]
		);

		$this->add_responsive_control(
			'alignment',
			[
				'label'     => esc_html__( 'Alignment', 'tlp-food-menu' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [
						'title' => esc_html__( 'Left', 'tlp-food-menu' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'tlp-food-menu' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'  => [
						'title' => esc_html__( 'Right', 'tlp-food-menu' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'selectors' => [
					'{{WRAPPER}} .foodmenu-project-default .project-item' => 'text-align: {{VALUE}};',
				],
				'separator' => 'before',
			]
		);

		$this->add_control(
			'post_limit',
			[
				'label'       => esc_html__( 'Project Limit', 'tlp-food-menu' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'placeholder' => esc_html__( 'Enter Project Limit', 'tlp-food-menu' ),
				'description' => esc_html__( 'Enter number of project to show.', 'tlp-food-menu' ),
				'default'     => '6',
			]
		);

		$this->add_control(
			'item_space',
			[
				'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__( 'Item Gutter', 'tlp-food-menu' ),
				'options' => [
					'g-0' => __( 'Gutters 0', 'tlp-food-menu' ),
					'g-1' => __( 'Gutters 1', 'tlp-food-menu' ),
					'g-2' => __( 'Gutters 2', 'tlp-food-menu' ),
					'g-3' => __( 'Gutters 3', 'tlp-food-menu' ),
					'g-4' => __( 'Gutters 4', 'tlp-food-menu' ),
					'g-5' => __( 'Gutters 5', 'tlp-food-menu' ),
				],
				'default' => 'g-4',
			]
		);

		$this->add_control(
			'query_type',
			[
				'label'   => esc_html__( 'Query type', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'category',
				'options' => array(
					'category' => esc_html__( 'Category', 'tlp-food-menu' ),
					'posts'    => esc_html__( 'Posts', 'tlp-food-menu' ),
				),
			]
		);

		$this->add_control(
			'post_id',
			[
				'label'       => esc_html__( 'Selects posts', 'tlp-food-menu' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => Fns::posts_list( 'foodmenu-project' ),
				'label_block' => true,
				'multiple'    => true,
				'condition'   => [
					'query_type' => 'posts',
				],
			]
		);

		$this->add_control(
			'cat_id',
			[
				'label'       => esc_html__( 'Selects Category', 'tlp-food-menu' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => Fns::taxonomies_list( 'foodmenu-project-category' ),
				'label_block' => true,
				'multiple'    => true,
				'condition'   => [
					'query_type' => 'category',
				],
			]
		);

		$this->add_control(
			'all_button',
			[
				'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__( 'Show All Button', 'tlp-food-menu' ),
				'options' => [
					'show' => esc_html__( 'Show', 'tlp-food-menu' ),
					'hide' => esc_html__( 'Hide', 'tlp-food-menu' ),
				],
				'default' => 'show',
			]
		);

		$this->add_control(
			'post_ordering',
			[
				'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__( 'Post Ordering', 'tlp-food-menu' ),
				'options' => [
					'DESC' => esc_html__( 'Desecending', 'tlp-food-menu' ),
					'ASC'  => esc_html__( 'Ascending', 'tlp-food-menu' ),
				],
				'default' => 'DESC',
			]
		);

		$this->add_control(
			'post_orderby',
			[
				'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__( 'Post Sorting', 'tlp-food-menu' ),
				'options' => [
					'recent' => esc_html__( 'Recent Post', 'tlp-food-menu' ),
					'rand'   => esc_html__( 'Random Post', 'tlp-food-menu' ),
					'title'  => esc_html__( 'By Name', 'tlp-food-menu' ),
				],
				'default' => 'recent',
			]
		);

		$this->end_controls_section();

		// Option Settings
		$this->start_controls_section(
			'sec_option',
			[
				'label' => esc_html__( 'Option', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'category_display',
			[
				'type'        => \Elementor\Controls_Manager::SWITCHER,
				'label'       => esc_html__( 'Category Display', 'tlp-food-menu' ),
				'label_on'    => esc_html__( 'On', 'tlp-food-menu' ),
				'label_off'   => esc_html__( 'Off', 'tlp-food-menu' ),
				'default'     => 'yes',
				'description' => esc_html__( 'Show or Hide Category. Default: On', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'content_display',
			[
				'type'        => \Elementor\Controls_Manager::SWITCHER,
				'label'       => esc_html__( 'Content Display', 'tlp-food-menu' ),
				'label_on'    => esc_html__( 'On', 'tlp-food-menu' ),
				'label_off'   => esc_html__( 'Off', 'tlp-food-menu' ),
				'default'     => 'no',
				'description' => esc_html__( 'Show or Hide Content. Default: off', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'content_type',
			[
				'type'        => Controls_Manager::SELECT,
				'label'       => esc_html__( 'Content Type', 'tlp-food-menu' ),
				'options'     => array(
					'content' => esc_html__( 'Conents', 'tlp-food-menu' ),
					'excerpt' => esc_html__( 'Excerpts', 'tlp-food-menu' ),
				),
				'default'     => 'content',
				'description' => esc_html__( 'Display contents from Editor or Excerpt field', 'tlp-food-menu' ),
				'condition'   => [
					'content_display' => [ 'yes' ],
				],
			]
		);

		$this->add_control(
			'content_count',
			[
				'type'        => Controls_Manager::NUMBER,
				'label'       => esc_html__( 'Word count', 'tlp-food-menu' ),
				'description' => esc_html__( 'Maximum number of words', 'tlp-food-menu' ),
				'default'     => 17,
				'condition'   => [
					'content_display' => [ 'yes' ],
				],
			]
		);

		$this->add_control(
			'button_display',
			[
				'type'        => \Elementor\Controls_Manager::SWITCHER,
				'label'       => esc_html__( 'Button Display', 'tlp-food-menu' ),
				'label_on'    => esc_html__( 'On', 'tlp-food-menu' ),
				'label_off'   => esc_html__( 'Off', 'tlp-food-menu' ),
				'default'     => 'yes',
				'description' => esc_html__( 'Show or Hide Button. Default: On', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'item_heading',
			[
				'label'     => __( 'Box Item Style', 'tlp-food-menu' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'box_item_radius',
			[
				'label'      => __( 'Box Radius', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-project-default .project-item .project-thumbs' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
				'separator'  => 'before',
			]
		);

		$this->add_control(
			'project_thumbnail_size',
			[
				'label'   => esc_html__( 'Image Size', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'options' => Fns::image_size_lists(),
			]
		);

		$this->add_control(
			'grayscale_display',
			[
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label'        => esc_html__( 'Grayscale Display', 'tlp-food-menu' ),
				'label_on'     => esc_html__( 'On', 'tlp-food-menu' ),
				'label_off'    => esc_html__( 'Off', 'tlp-food-menu' ),
				'return_value' => 'is-blend',
				'description'  => esc_html__( 'Show or Hide Image Grayscale. Default: Off', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'link_popup',
			[
				'type'        => Controls_Manager::SELECT,
				'label'       => esc_html__( 'Link Button Option', 'tlp-food-menu' ),
				'description' => esc_html__( 'Display contents details and image popup', 'tlp-food-menu' ),
				'options'     => array(
					'default' => esc_html__( 'Default', 'tlp-food-menu' ),
					'popup'   => esc_html__( 'Image Popup', 'tlp-food-menu' ),
				),
				'default'     => 'default',
			]
		);

		$this->end_controls_section();

		// Tab Settings
		$this->start_controls_section(
			'sec_tab_style',
			[
				'label' => esc_html__( 'Tab Style', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'flex_alignment',
			[
				'label'     => esc_html__( 'Alignment', 'tlp-food-menu' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [
						'title' => esc_html__( 'Left', 'tlp-food-menu' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'tlp-food-menu' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'  => [
						'title' => esc_html__( 'Right', 'tlp-food-menu' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'selectors' => [
					'{{WRAPPER}} .foodmenu-project-default .foodmenu-project-tab .case-cat-tab' => 'justify-content: {{VALUE}};',
				],
				'default'   => 'center',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'tab_typo',
				'label'    => esc_html__( 'Typo', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-project-default .foodmenu-project-tab .case-cat-tab a',
			]
		);

		$this->add_responsive_control(
			'tab_padding',
			[
				'label'      => __( 'Padding', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-project-default .foodmenu-project-tab .case-cat-tab a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'tab_radius',
			[
				'label'      => __( 'Radius', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-project-default .foodmenu-project-tab .case-cat-tab a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		// isotope tab
		$this->start_controls_tabs(
			'isotope_style_tabs', [
			]
		);

		$this->start_controls_tab(
			'isotope_style_normal_tab',
			[
				'label' => __( 'Normal', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'tab_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-project-default .foodmenu-project-tab .case-cat-tab a' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'           => 'tab_bg_color',
				'label'          => __( 'Background', 'tlp-food-menu' ),
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'tlp-food-menu' ),
					],
				],
				'selector'       => '{{WRAPPER}} .foodmenu-project-default .foodmenu-project-tab .case-cat-tab a',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'tab_border',
				'selector' => '{{WRAPPER}} .foodmenu-project-default .foodmenu-project-tab .case-cat-tab a',
			]
		);


		$this->end_controls_tab();

		$this->start_controls_tab(
			'isotope_style_hover_tab',
			[
				'label' => __( 'Hover', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'tab_hover_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-project-default .foodmenu-project-tab .case-cat-tab a:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'           => 'tab_bg_hover_color',
				'label'          => __( 'Background', 'tlp-food-menu' ),
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'tlp-food-menu' ),
					],
				],
				'selector'       => '{{WRAPPER}} .foodmenu-project-default .foodmenu-project-tab .case-cat-tab a:hover',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'tab_hover_border',
				'selector' => '{{WRAPPER}} .foodmenu-project-default .foodmenu-project-tab .case-cat-tab a:hover',
			]
		);


		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'tab_item_space',
			[
				'label'      => __( 'Tab Item Space', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 200,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-project-default .foodmenu-project-tab .case-cat-tab' => 'column-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'tab_space',
			[
				'label'      => __( 'Tab Bottom Space', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 200,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-project-default .foodmenu-project-tab' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'tab_separator_display',
			[
				'type'        => \Elementor\Controls_Manager::SWITCHER,
				'label'       => esc_html__( 'Tab Separator Display', 'tlp-food-menu' ),
				'label_on'    => esc_html__( 'On', 'tlp-food-menu' ),
				'label_off'   => esc_html__( 'Off', 'tlp-food-menu' ),
				'default'     => 'yes',
				'description' => esc_html__( 'Show or Hide Separator. Default: On', 'tlp-food-menu' ),
			]
		);

		$this->end_controls_section();

		// Title Settings
		$this->start_controls_section(
			'sec_title_style',
			[
				'label' => esc_html__( 'Title Style', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typo',
				'label'    => esc_html__( 'Title Typo', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-project-default .project-item .project-title',
			]
		);

		$this->add_control(
			'title_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Title Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-project-default .project-item .project-title a' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'title_hover_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Title Hover Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-project-default .project-item .project-title a:hover' => 'color: {{VALUE}} !important',
				],
			]
		);

		$this->add_control(
			'title_space',
			[
				'label'      => __( 'Title Space', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-project-default .project-item .project-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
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

		$this->end_controls_section();

		// Category Settings
		$this->start_controls_section(
			'sec_category_style',
			[
				'label' => esc_html__( 'Category Style', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'cat_typo',
				'label'    => esc_html__( 'Typo', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-project-default .project-cat',
			]
		);

		$this->add_control(
			'cat_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-project-default .project-cat a' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'cat_hover_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Hover Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-project-default .project-cat a:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_section();

		// Content Settings
		$this->start_controls_section(
			'sec_content_style',
			[
				'label' => esc_html__( 'Content Style', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'content_typo',
				'label'    => esc_html__( 'Content Typo', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-project-default .project-item .project-excerpt',
			]
		);

		$this->add_control(
			'content_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Content Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-project-default .project-item .project-excerpt' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'content_space',
			[
				'label'      => __( 'Content Space', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-project-default .project-item .project-excerpt' => 'margin-top: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		// Button More Settings
		//==============================================================
		$this->start_controls_section(
			'button_settings',
			[
				'label'     => esc_html__( 'Button Settings', 'tlp-food-menu' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'button_display' => 'yes',
				],
			]
		);

		$this->add_control(
			'button_icon',
			[
				'label'            => __( 'Choose Icon', 'tlp-food-menu' ),
				'type'             => \Elementor\Controls_Manager::ICONS,
				'fa4compatibility' => 'icon',
				'default'          => [
					'value'   => 'fas fa-angle-right',
					'library' => 'fa-solid',
				],
			]
		);

		$this->add_control(
			'button_border_radius',
			[
				'type'       => Controls_Manager::SLIDER,
				'label'      => esc_html__( 'Radius', 'tlp-food-menu' ),
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					],
				],
				'default'    => [
					'unit' => 'px',
					'size' => '',
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-project-default .food_menu-button .btn' => 'border-radius: {{SIZE}}{{UNIT}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'button_typography',
				'label'    => esc_html__( 'Typography', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-project-default .food_menu-button .btn',
			]
		);

		$this->add_responsive_control(
			'button_padding',
			[
				'label'      => __( 'Padding', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-project-default .food_menu-button .btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		//Start button Style Tab
		$this->start_controls_tabs(
			'button_style_tabs'
		);

		//Normal Style
		$this->start_controls_tab(
			'button_style_normal_tab',
			[
				'label' => __( 'Normal', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'button_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-project-default .food_menu-button .btn'      => 'color: {{VALUE}}',
					'{{WRAPPER}} .foodmenu-project-default .food_menu-button .btn-text' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'           => 'button_bg',
				'label'          => __( 'Background', 'tlp-food-menu' ),
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'tlp-food-menu' ),
					],
				],
				'selector'       => '{{WRAPPER}} .foodmenu-project-default .food_menu-button .btn',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'button_box_shadow',
				'label'    => __( 'Box Shadow', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-project-default .food_menu-button .btn',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'button_border',
				'label'    => __( 'Border', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-project-default .food_menu-button .btn',
			]
		);

		$this->end_controls_tab();

		//Hover Style
		$this->start_controls_tab(
			'button_style_hover_tab',
			[
				'label' => __( 'Hover', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'button_hover_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color Hover', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-project-default .food_menu-button .btn:hover'           => 'color: {{VALUE}}',
					'{{WRAPPER}} .foodmenu-project-default .food_menu-button .btn:hover .btn-text' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'           => 'button_bg_hover',
				'label'          => __( 'Background', 'tlp-food-menu' ),
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'tlp-food-menu' ),
					],
				],
				'selector'       => '{{WRAPPER}} .foodmenu-project-default .food_menu-button .btn:hover',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'button_box_shadow_hover',
				'label'    => __( 'Box Shadow Hover', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-project-default .food_menu-button .btn:hover',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'button_border_hover',
				'label'    => __( 'Border', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-project-default .food_menu-button .btn:hover',
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();

		// Responsive Settings
		$this->start_controls_section(
			'sec_grid_responsive',
			[
				'label' => esc_html__( 'Number of Responsive Columns', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'col_xl',
			[
				'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__( 'Desktops: > 1199px', 'tlp-food-menu' ),
				'options' => $this->foodmenu_translate['cols'],
				'default' => '4',
			]
		);
		$this->add_control(
			'col_lg',
			[
				'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__( 'Desktops: > 991px', 'tlp-food-menu' ),
				'options' => $this->foodmenu_translate['cols'],
				'default' => '4',
			]
		);
		$this->add_control(
			'col_md',
			[
				'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__( 'Tablets: > 767px', 'tlp-food-menu' ),
				'options' => $this->foodmenu_translate['cols'],
				'default' => '6',
			]
		);
		$this->add_control(
			'col_sm',
			[
				'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__( 'Phones: < 768px', 'tlp-food-menu' ),
				'options' => $this->foodmenu_translate['cols'],
				'default' => '6',
			]
		);
		$this->add_control(
			'col_xs',
			[
				'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__( 'Small Phones: < 480px', 'tlp-food-menu' ),
				'options' => $this->foodmenu_translate['cols'],
				'default' => '12',
			]
		);

		$this->end_controls_section();

	}

	/**
	 * Content Render
	 *
	 * @return void
	 */
	protected function render() {
		$data = $this->get_settings();
		Fns::get_template( "elementor/project-isotope/{$data['layout']}", $data );
	}

}