<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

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
		$this->raw_addons_name      = esc_html__( 'Project Isotope', 'raw-addons' );
		$this->raw_addons_icon = 'lucide-layout-grid';
		$this->raw_addons_base      = 'raw-addons-project-isotope';
		$this->raw_addons_translate = array(
			'cols' => array(
				'12' => esc_html__( '1 Col', 'raw-addons' ),
				'6'  => esc_html__( '2 Col', 'raw-addons' ),
				'4'  => esc_html__( '3 Col', 'raw-addons' ),
				'3'  => esc_html__( '4 Col', 'raw-addons' ),
				'2'  => esc_html__( '6 Col', 'raw-addons' ),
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
				'label' => esc_html__( 'General', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Project Layout', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'style-1' => esc_html__( 'Project Grid 01', 'raw-addons' ),
					'style-2' => esc_html__( 'Project Grid 02', 'raw-addons' ),
					'style-3' => esc_html__( 'Project Grid 03', 'raw-addons' ),
					'style-4' => esc_html__( 'Project Grid 04', 'raw-addons' ),
					'style-5' => esc_html__( 'Project Grid 05', 'raw-addons' ),
					'style-6' => esc_html__( 'Project Grid 06', 'raw-addons' ),
					'style-7' => esc_html__( 'Project Grid 07', 'raw-addons' ),
				],
				'default' => 'style-1',
			]
		);

		$this->add_responsive_control(
			'alignment',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [
						'title' => esc_html__( 'Left', 'raw-addons' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'raw-addons' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'  => [
						'title' => esc_html__( 'Right', 'raw-addons' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'selectors' => [
					'{{WRAPPER}} .raw-addons-project-default .project-item' => 'text-align: {{VALUE}};',
				],
				'separator' => 'before',
			]
		);

		$this->add_control(
			'post_limit',
			[
				'label'       => esc_html__( 'Project Limit', 'raw-addons' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'placeholder' => esc_html__( 'Enter Project Limit', 'raw-addons' ),
				'description' => esc_html__( 'Enter the number of projects to show.', 'raw-addons' ),
				'default'     => '6',
			]
		);

		$this->add_control(
			'item_space',
			[
				'type'        => Controls_Manager::SELECT,
				'label'       => esc_html__( 'Item Gutter', 'raw-addons' ),
				'description' => esc_html__( 'Space between project items, from 0 for none to 5 for the widest.', 'raw-addons' ),
				'options'     => [
					'g-0' => __( 'Gutters 0', 'raw-addons' ),
					'g-1' => __( 'Gutters 1', 'raw-addons' ),
					'g-2' => __( 'Gutters 2', 'raw-addons' ),
					'g-3' => __( 'Gutters 3', 'raw-addons' ),
					'g-4' => __( 'Gutters 4', 'raw-addons' ),
					'g-5' => __( 'Gutters 5', 'raw-addons' ),
				],
				'default'     => 'g-4',
			]
		);

		$this->add_control(
			'query_type',
			[
				'label'       => esc_html__( 'Query type', 'raw-addons' ),
				'description' => esc_html__( 'Show projects from chosen categories or pick individual projects.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'category',
				'options'     => array(
					'category' => esc_html__( 'Category', 'raw-addons' ),
					'posts'    => esc_html__( 'Posts', 'raw-addons' ),
				),
			]
		);

		$this->add_control(
			'post_id',
			[
				'label'       => esc_html__( 'Selects posts', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => Fns::posts_list( 'raw-addons-project' ),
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
				'label'       => esc_html__( 'Selects Category', 'raw-addons' ),
				'description' => esc_html__( 'Leave empty for all categories. The filter tabs follow this choice.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => Fns::taxonomies_list( 'raw-addons-project-category' ),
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
				'type'        => Controls_Manager::SELECT,
				'label'       => esc_html__( 'Show All Button', 'raw-addons' ),
				'description' => esc_html__( 'Adds a See All tab that shows every project.', 'raw-addons' ),
				'options'     => [
					'show' => esc_html__( 'Show', 'raw-addons' ),
					'hide' => esc_html__( 'Hide', 'raw-addons' ),
				],
				'default'     => 'show',
			]
		);

		$this->add_control(
			'post_ordering',
			[
				'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__( 'Post Ordering', 'raw-addons' ),
				'options' => [
					'DESC' => esc_html__( 'Desecending', 'raw-addons' ),
					'ASC'  => esc_html__( 'Ascending', 'raw-addons' ),
				],
				'default' => 'DESC',
			]
		);

		$this->add_control(
			'post_orderby',
			[
				'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__( 'Post Sorting', 'raw-addons' ),
				'options' => [
					'recent' => esc_html__( 'Recent Post', 'raw-addons' ),
					'rand'   => esc_html__( 'Random Post', 'raw-addons' ),
					'title'  => esc_html__( 'By Name', 'raw-addons' ),
				],
				'default' => 'recent',
			]
		);

		$this->end_controls_section();

		// Option Settings
		$this->start_controls_section(
			'sec_option',
			[
				'label' => esc_html__( 'Option', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'category_display',
			[
				'type'        => \Elementor\Controls_Manager::SWITCHER,
				'label'       => esc_html__( 'Category Display', 'raw-addons' ),
				'label_on'    => esc_html__( 'On', 'raw-addons' ),
				'label_off'   => esc_html__( 'Off', 'raw-addons' ),
				'default'     => 'yes',
				'description' => esc_html__( 'Show or Hide Category. Default: On', 'raw-addons' ),
			]
		);

		$this->add_control(
			'content_display',
			[
				'type'        => \Elementor\Controls_Manager::SWITCHER,
				'label'       => esc_html__( 'Content Display', 'raw-addons' ),
				'label_on'    => esc_html__( 'On', 'raw-addons' ),
				'label_off'   => esc_html__( 'Off', 'raw-addons' ),
				'default'     => 'no',
				'description' => esc_html__( 'Show or Hide Content. Default: off', 'raw-addons' ),
			]
		);

		$this->add_control(
			'content_type',
			[
				'type'        => Controls_Manager::SELECT,
				'label'       => esc_html__( 'Content Type', 'raw-addons' ),
				'options'     => array(
					'content' => esc_html__( 'Conents', 'raw-addons' ),
					'excerpt' => esc_html__( 'Excerpts', 'raw-addons' ),
				),
				'default'     => 'content',
				'description' => esc_html__( 'Display text from the post editor or the Excerpt field.', 'raw-addons' ),
				'condition'   => [
					'content_display' => [ 'yes' ],
				],
			]
		);

		$this->add_control(
			'content_count',
			[
				'type'        => Controls_Manager::NUMBER,
				'label'       => esc_html__( 'Word count', 'raw-addons' ),
				'description' => esc_html__( 'Maximum number of words.', 'raw-addons' ),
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
				'label'       => esc_html__( 'Button Display', 'raw-addons' ),
				'label_on'    => esc_html__( 'On', 'raw-addons' ),
				'label_off'   => esc_html__( 'Off', 'raw-addons' ),
				'default'     => 'yes',
				'description' => esc_html__( 'Show or Hide Button. Default: On', 'raw-addons' ),
			]
		);

		$this->add_control(
			'item_heading',
			[
				'label'     => __( 'Box Item Style', 'raw-addons' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'box_item_radius',
			[
				'label'      => __( 'Box Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-project-default .project-item .project-thumbs' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
				'separator'  => 'before',
			]
		);

		$this->add_control(
			'project_thumbnail_size',
			[
				'label'       => esc_html__( 'Image Size', 'raw-addons' ),
				'description' => esc_html__( 'Leave unset to use the plugin’s default project image size.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => Fns::image_size_lists(),
			]
		);

		$this->add_control(
			'grayscale_display',
			[
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label'        => esc_html__( 'Grayscale Display', 'raw-addons' ),
				'label_on'     => esc_html__( 'On', 'raw-addons' ),
				'label_off'    => esc_html__( 'Off', 'raw-addons' ),
				'return_value' => 'is-blend',
				'description'  => esc_html__( 'Show or Hide Image Grayscale. Default: Off', 'raw-addons' ),
			]
		);

		$this->add_control(
			'link_popup',
			[
				'type'        => Controls_Manager::SELECT,
				'label'       => esc_html__( 'Link Button Option', 'raw-addons' ),
				'description' => esc_html__( 'Default opens the project page; Image Popup opens the image in a lightbox.', 'raw-addons' ),
				'options'     => array(
					'default' => esc_html__( 'Default', 'raw-addons' ),
					'popup'   => esc_html__( 'Image Popup', 'raw-addons' ),
				),
				'default'     => 'default',
			]
		);

		$this->end_controls_section();

		// Tab Settings
		$this->start_controls_section(
			'sec_tab_style',
			[
				'label' => esc_html__( 'Tab Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'flex_alignment',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [
						'title' => esc_html__( 'Left', 'raw-addons' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'raw-addons' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'  => [
						'title' => esc_html__( 'Right', 'raw-addons' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'selectors' => [
					'{{WRAPPER}} .raw-addons-project-default .raw-addons-project-tab .case-cat-tab' => 'justify-content: {{VALUE}};',
				],
				'default'   => 'center',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'tab_typo',
				'label'    => esc_html__( 'Typo', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-project-default .raw-addons-project-tab .case-cat-tab a',
			]
		);

		$this->add_responsive_control(
			'tab_padding',
			[
				'label'      => __( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-project-default .raw-addons-project-tab .case-cat-tab a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'tab_radius',
			[
				'label'      => __( 'Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-project-default .raw-addons-project-tab .case-cat-tab a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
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
				'label' => __( 'Normal', 'raw-addons' ),
			]
		);

		$this->add_control(
			'tab_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-project-default .raw-addons-project-tab .case-cat-tab a' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'           => 'tab_bg_color',
				'label'          => __( 'Background', 'raw-addons' ),
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'raw-addons' ),
					],
				],
				'selector'       => '{{WRAPPER}} .raw-addons-project-default .raw-addons-project-tab .case-cat-tab a',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'tab_border',
				'selector' => '{{WRAPPER}} .raw-addons-project-default .raw-addons-project-tab .case-cat-tab a',
			]
		);


		$this->end_controls_tab();

		$this->start_controls_tab(
			'isotope_style_hover_tab',
			[
				'label' => __( 'Hover', 'raw-addons' ),
			]
		);

		$this->add_control(
			'tab_hover_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-project-default .raw-addons-project-tab .case-cat-tab a:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'           => 'tab_bg_hover_color',
				'label'          => __( 'Background', 'raw-addons' ),
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'raw-addons' ),
					],
				],
				'selector'       => '{{WRAPPER}} .raw-addons-project-default .raw-addons-project-tab .case-cat-tab a:hover',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'tab_hover_border',
				'selector' => '{{WRAPPER}} .raw-addons-project-default .raw-addons-project-tab .case-cat-tab a:hover',
			]
		);


		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'tab_item_space',
			[
				'label'      => __( 'Tab Item Space', 'raw-addons' ),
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
					'{{WRAPPER}} .raw-addons-project-default .raw-addons-project-tab .case-cat-tab' => 'column-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'tab_space',
			[
				'label'      => __( 'Tab Bottom Space', 'raw-addons' ),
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
					'{{WRAPPER}} .raw-addons-project-default .raw-addons-project-tab' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'tab_separator_display',
			[
				'type'        => \Elementor\Controls_Manager::SWITCHER,
				'label'       => esc_html__( 'Tab Separator Display', 'raw-addons' ),
				'label_on'    => esc_html__( 'On', 'raw-addons' ),
				'label_off'   => esc_html__( 'Off', 'raw-addons' ),
				'default'     => 'yes',
				'description' => esc_html__( 'Show or Hide Separator. Default: On', 'raw-addons' ),
			]
		);

		$this->end_controls_section();

		// Title Settings
		$this->start_controls_section(
			'sec_title_style',
			[
				'label' => esc_html__( 'Title Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typo',
				'label'    => esc_html__( 'Title Typo', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-project-default .project-item .project-title',
			]
		);

		$this->add_control(
			'title_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Title Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-project-default .project-item .project-title a' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'title_hover_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Title Hover Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-project-default .project-item .project-title a:hover' => 'color: {{VALUE}} !important',
				],
			]
		);

		$this->add_control(
			'title_space',
			[
				'label'      => __( 'Title Space', 'raw-addons' ),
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
					'{{WRAPPER}} .raw-addons-project-default .project-item .project-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label'   => esc_html__( 'Title Tag', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => [
					'h1' => esc_html__( 'H1', 'raw-addons' ),
					'h2' => esc_html__( 'H2', 'raw-addons' ),
					'h3' => esc_html__( 'H3', 'raw-addons' ),
					'h4' => esc_html__( 'H4', 'raw-addons' ),
					'h5' => esc_html__( 'H5', 'raw-addons' ),
					'h6' => esc_html__( 'H6', 'raw-addons' ),
				],
			]
		);

		$this->end_controls_section();

		// Category Settings
		$this->start_controls_section(
			'sec_category_style',
			[
				'label' => esc_html__( 'Category Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'cat_typo',
				'label'    => esc_html__( 'Typo', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-project-default .project-cat',
			]
		);

		$this->add_control(
			'cat_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-project-default .project-cat a' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'cat_hover_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Hover Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-project-default .project-cat a:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_section();

		// Content Settings
		$this->start_controls_section(
			'sec_content_style',
			[
				'label' => esc_html__( 'Content Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'content_typo',
				'label'    => esc_html__( 'Content Typo', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-project-default .project-item .project-excerpt',
			]
		);

		$this->add_control(
			'content_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Content Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-project-default .project-item .project-excerpt' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'content_space',
			[
				'label'      => __( 'Content Space', 'raw-addons' ),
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
					'{{WRAPPER}} .raw-addons-project-default .project-item .project-excerpt' => 'margin-top: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		// Button More Settings
		//==============================================================
		$this->start_controls_section(
			'button_settings',
			[
				'label'     => esc_html__( 'Button Settings', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'button_display' => 'yes',
				],
			]
		);

		$this->add_control(
			'button_icon',
			[
				'label'            => __( 'Choose Icon', 'raw-addons' ),
				'description'      => esc_html__( 'Icon shown on the link button over the project image.', 'raw-addons' ),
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
				'label'      => esc_html__( 'Radius', 'raw-addons' ),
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
					'{{WRAPPER}} .raw-addons-project-default .raw_addons-button .btn' => 'border-radius: {{SIZE}}{{UNIT}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'button_typography',
				'label'    => esc_html__( 'Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-project-default .raw_addons-button .btn',
			]
		);

		$this->add_responsive_control(
			'button_padding',
			[
				'label'      => __( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-project-default .raw_addons-button .btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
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
				'label' => __( 'Normal', 'raw-addons' ),
			]
		);

		$this->add_control(
			'button_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-project-default .raw_addons-button .btn'      => 'color: {{VALUE}}',
					'{{WRAPPER}} .raw-addons-project-default .raw_addons-button .btn-text' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'           => 'button_bg',
				'label'          => __( 'Background', 'raw-addons' ),
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'raw-addons' ),
					],
				],
				'selector'       => '{{WRAPPER}} .raw-addons-project-default .raw_addons-button .btn',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'button_box_shadow',
				'label'    => __( 'Box Shadow', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-project-default .raw_addons-button .btn',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'button_border',
				'label'    => __( 'Border', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-project-default .raw_addons-button .btn',
			]
		);

		$this->end_controls_tab();

		//Hover Style
		$this->start_controls_tab(
			'button_style_hover_tab',
			[
				'label' => __( 'Hover', 'raw-addons' ),
			]
		);

		$this->add_control(
			'button_hover_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color Hover', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-project-default .raw_addons-button .btn:hover'           => 'color: {{VALUE}}',
					'{{WRAPPER}} .raw-addons-project-default .raw_addons-button .btn:hover .btn-text' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'           => 'button_bg_hover',
				'label'          => __( 'Background', 'raw-addons' ),
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'raw-addons' ),
					],
				],
				'selector'       => '{{WRAPPER}} .raw-addons-project-default .raw_addons-button .btn:hover',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'button_box_shadow_hover',
				'label'    => __( 'Box Shadow Hover', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-project-default .raw_addons-button .btn:hover',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'button_border_hover',
				'label'    => __( 'Border', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-project-default .raw_addons-button .btn:hover',
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();

		// Responsive Settings
		$this->start_controls_section(
			'sec_grid_responsive',
			[
				'label' => esc_html__( 'Number of Responsive Columns', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'col_xl',
			[
				'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__( 'Desktops: > 1199px', 'raw-addons' ),
				'options' => $this->raw_addons_translate['cols'],
				'default' => '4',
			]
		);
		$this->add_control(
			'col_lg',
			[
				'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__( 'Desktops: > 991px', 'raw-addons' ),
				'options' => $this->raw_addons_translate['cols'],
				'default' => '4',
			]
		);
		$this->add_control(
			'col_md',
			[
				'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__( 'Tablets: > 767px', 'raw-addons' ),
				'options' => $this->raw_addons_translate['cols'],
				'default' => '6',
			]
		);
		$this->add_control(
			'col_sm',
			[
				'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__( 'Phones: < 768px', 'raw-addons' ),
				'options' => $this->raw_addons_translate['cols'],
				'default' => '6',
			]
		);
		$this->add_control(
			'col_xs',
			[
				'type'    => Controls_Manager::SELECT,
				'label'   => esc_html__( 'Small Phones: < 480px', 'raw-addons' ),
				'options' => $this->raw_addons_translate['cols'],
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