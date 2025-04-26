<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Addons;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;
use RawAddons\Traits\ButtonTraits;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Button Class
 */
class CategoryBlock extends ElementorBase {

	/**
	 * Class Constructor
	 *
	 * @param $data
	 * @param $args
	 *
	 * @throws \Exception
	 */
	public function __construct( $data = [], $args = null ) {
		$this->rawadd_name = esc_html__( 'Category Block', 'raw-addons' );
		$this->rawadd_base = 'rawadd-category-block';
		parent::__construct( $data, $args );
	}

	/**
	 * Register Controls
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->category_content();
		$this->category_style();
		$this->image_style();
		$this->count_style();
		$this->card_style();
	}

	/**
	 * Category Content
	 *
	 * @return void
	 */
	protected function category_content() {
		$this->start_controls_section(
			'rawadd_category_section',
			[
				'label' => esc_html__( 'Category Block', 'the-post-grid' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'type'         => 'raw-addons-image-select',
				'label'        => esc_html__( 'Choose Layout', 'raw-addons' ),
				'description'  => esc_html__( 'Choose layout', 'raw-addons' ),
				'options'      => [
					'style-1' => [
						'title' => esc_html__( 'Layout 1', 'raw-addons' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/category-block-2.png' ) ),
					],
					'style-2' => [
						'title' => esc_html__( 'Layout 2', 'raw-addons' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/category-block-3.png' ) ),
					],
					'style-3' => [
						'title' => esc_html__( 'Layout 3', 'raw-addons' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/category-block-1.png' ) ),
					],
					'style-4' => [
						'title' => esc_html__( 'Layout 4', 'raw-addons' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/category-block-2.png' ) ),
					],
					'style-5' => [
						'title' => esc_html__( 'Layout 5', 'raw-addons' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/category-block-3.png' ) ),
					],
					'style-6' => [
						'title' => esc_html__( 'Layout 6', 'raw-addons' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/category-block-1.png' ) ),
					],
				],
				'default'      => 'style-1',
				'prefix_class' => 'blog-',
				'render_type'  => 'template',
			]
		);

		$this->add_control(
			'attribute',
			[
				'label'       => esc_html__( 'Attribute', 'neeon-core' ),
				'description' => esc_html__( 'You can add multiple attributes.', 'neeon-core' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'options'     => [
					'attribute-title-bg' => esc_html__( 'Title Background', 'neeon-core' ),
					'attribute-count-bg' => esc_html__( 'Count Background', 'neeon-core' ),
				],
			]
		);


		//presets-title-bottom

		$this->add_responsive_control(
			'grid_column',
			[
				'label'          => esc_html__( 'Column', 'the-post-grid' ),
				'type'           => Controls_Manager::SELECT,
				'options'        => [
					'0'  => esc_html__( 'Default from layout', 'the-post-grid' ),
					'12' => esc_html__( '1 Columns', 'the-post-grid' ),
					'6'  => esc_html__( '2 Columns', 'the-post-grid' ),
					'4'  => esc_html__( '3 Columns', 'the-post-grid' ),
					'3'  => esc_html__( '4 Columns', 'the-post-grid' ),
					'24' => esc_html__( '5 Columns', 'the-post-grid' ),
					'2'  => esc_html__( '6 Columns', 'the-post-grid' ),
				],
				'default'        => '0',
				'tablet_default' => '0',
				'mobile_default' => '0',
				'description'    => esc_html__( 'Choose Column for layout.', 'the-post-grid' ),
				// 'render_type'    => 'template'
			]
		);

		$this->add_control(
			'category',
			[
				'label'       => esc_html__( 'Choose Category', 'the-post-grid' ),
				'type'        => \Elementor\Controls_Manager::SELECT2,
				'label_block' => true,
				'multiple'    => true,
				'options'     => Fns::get_categories_by_id(),
			]
		);

		$this->add_control(
			'category_number',
			[
				'label' => esc_html__( 'Category Number', 'the-post-grid' ),
				'type'  => \Elementor\Controls_Manager::NUMBER,
				'min'   => 0,
				'max'   => 50,
				'step'  => 1,
			]
		);

		$this->add_responsive_control(
			'cat_gap',
			[
				'label'      => esc_html__( 'Grid Gap', 'the-post-grid' ),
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
					'{{WRAPPER}} .row'                 => 'margin-left: -{{SIZE}}px;margin-right: -{{SIZE}}px',
					'{{WRAPPER}} .row > .cat-item-col' => 'padding-left: {{SIZE}}px;padding-right: {{SIZE}}px; padding-bottom: calc({{SIZE}}px * 2)',
				],
			]
		);

		$this->add_control(
			'category_alignment',
			[
				'label'     => esc_html__( 'Alignment', 'the-post-grid' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [
						'title' => esc_html__( 'Left', 'the-post-grid' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'the-post-grid' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'  => [
						'title' => esc_html__( 'Right', 'the-post-grid' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'selectors' => [ '{{WRAPPER}} .tpg-category-block-wrapper' => 'text-align: {{VALUE}};' ],
				'condition' => [
					'layout' => 'style-1',
				],
			]
		);

		$this->add_control(
			'field_visibility',
			[
				'label'     => __( 'Field Visibility', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before'
			]
		);

		$this->add_control(
			'img_visibility',
			[
				'label'        => esc_html__( 'Image Visibility', 'the-post-grid' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'the-post-grid' ),
				'label_off'    => esc_html__( 'Hide', 'the-post-grid' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'count_visibility',
			[
				'label'        => esc_html__( 'Count Label Visibility', 'the-post-grid' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'the-post-grid' ),
				'label_off'    => esc_html__( 'Hide', 'the-post-grid' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);
		$this->end_controls_section();
	}

	/**
	 * Category Style
	 * @return void
	 */
	protected function category_style() {
		$this->start_controls_section(
			'category_style',
			[
				'label' => esc_html__( 'Category', 'the-post-grid' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'cat_tag',
			[
				'label'   => esc_html__( 'Choose Category Tag', 'the-post-grid' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => [
					'h1' => esc_html__( 'H1', 'the-post-grid' ),
					'h2' => esc_html__( 'H2', 'the-post-grid' ),
					'h3' => esc_html__( 'H3', 'the-post-grid' ),
					'h4' => esc_html__( 'H4', 'the-post-grid' ),
					'h5' => esc_html__( 'H5', 'the-post-grid' ),
					'h6' => esc_html__( 'H6', 'the-post-grid' ),
				],
			]
		);

		$this->add_control(
			'cat_hover_style',
			[
				'label'       => esc_html__( 'Hover Style', 'the-post-grid' ),
				'description' => esc_html__( 'This is particularly useful when applying a background to the category name.', 'the-post-grid' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => '',
				'options'     => [
					''              => esc_html__( '-Select-', 'the-post-grid' ),
					'left-to-right' => esc_html__( 'left-to-right', 'the-post-grid' ),
					'right-to-left' => esc_html__( 'right-to-left', 'the-post-grid' ),
					'top-to-bottom' => esc_html__( 'top-to-bottom', 'the-post-grid' ),
					'bottom-to-top' => esc_html__( 'bottom-to-top', 'the-post-grid' ),
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name'     => 'category_typography',
				'label'    => esc_html__( 'Typography', 'the-post-grid' ),
				'selector' => '{{WRAPPER}} .category-name a',
			]
		);

		$this->add_control(
			'cat_spacing',
			[
				'label'              => esc_html__( 'Category Spacing', 'the-post-grid' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'selectors'          => [ '{{WRAPPER}} .category-name' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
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

		$this->add_control(
			'cat_padding',
			[
				'label'      => esc_html__( 'Category Padding', 'the-post-grid' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .category-name a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs(
			'category_style_tabs'
		);

		$this->start_controls_tab(
			'category_style_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'the-post-grid' ),
			]
		);

		$this->add_control(
			'category_color',
			[
				'label'     => esc_html__( 'Category Color', 'the-post-grid' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .tpg-category-block-wrapper .category-name a' => 'color: {{VALUE}}' ],
			]
		);

		$this->add_control(
			'category_bg',
			[
				'label'     => esc_html__( 'Category Color', 'the-post-grid' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .tpg-category-block-wrapper .category-name a' => 'background-color: {{VALUE}}' ],
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'cat_border',
				'label'    => __( 'Category Border', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .tpg-category-block-wrapper .category-name a',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'category_style_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'the-post-grid' ),
			]
		);

		$this->add_control(
			'category_color_hover',
			[
				'label'     => esc_html__( 'Category Color:hover', 'the-post-grid' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .tpg-category-block-wrapper .category-name a:hover' => 'color: {{VALUE}}' ],
			]
		);

		$this->add_control(
			'category_bg_hover',
			[
				'label'     => esc_html__( 'Category Background:hove', 'the-post-grid' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .tpg-category-block-wrapper .category-name a:hover' => 'background-color: {{VALUE}}' ],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'cat_border_hover',
				'label'    => __( 'Category Border:hover', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .tpg-category-block-wrapper .category-name a:hover',
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Category Image
	 *
	 * @return void
	 */
	protected function image_style() {

		$this->start_controls_section(
			'image_style',
			[
				'label'     => esc_html__( 'Image', 'the-post-grid' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'img_visibility' => 'yes',
				]
			]
		);

		// Default Image
		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			[
				'name'    => 'image',
				'exclude' => [ 'custom' ],
				'default' => 'medium_large',
				'label'   => esc_html__( 'Image Size', 'the-post-grid' ),
			]
		);

		$this->add_responsive_control(
			'image_width',
			[
				'label' => esc_html__( 'Image Width', 'the-post-grid' ),
				'type'  => Controls_Manager::SLIDER,

				'size_units' => [ '%', 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 1000,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .tpg-category-block-wrapper .cat-thumb' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'image_height',
			[
				'label' => esc_html__( 'Image Height', 'the-post-grid' ),
				'type'  => Controls_Manager::SLIDER,

				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 1000,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .tpg-category-block-wrapper .cat-thumb' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'image_border_radius',
			[
				'label'              => esc_html__( 'Border Radius', 'the-post-grid' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px', '%' ],
				'selectors'          => [ '{{WRAPPER}} .cat-thumb' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
				'allowed_dimensions' => 'all',
			]
		);

		$this->start_controls_tabs(
			'image_style_tabs'
		);

		$this->start_controls_tab(
			'image_style_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'the-post-grid' ),
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'img_border',
				'label'    => esc_html__( 'Image Border', 'the-post-grid' ),
				'selector' => '{{WRAPPER}} .cat-thumb',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'           => 'cat_thumb_bg',
				'label'          => esc_html__( 'Overlay', 'the-post-grid' ),
				'types'          => [ 'classic', 'gradient' ],
				'selector'       => '{{WRAPPER}} .cat-thumb .overlay',
				'exclude'        => [ 'image' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Image Overlay', 'the-post-grid' ),
					],
					'color'      => [
						'label' => 'Background Color',
					],
					'color_b'    => [
						'label' => 'Background Color 2',
					],
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'image_style_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'the-post-grid' ),
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'img_border_hover',
				'label'    => esc_html__( 'Image Border:hover', 'the-post-grid' ),
				'selector' => '{{WRAPPER}} .cat-thumb:hover',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'           => 'cat_thumb_bg_hover',
				'label'          => esc_html__( 'Image Overlay - Hover', 'the-post-grid' ),
				'types'          => [ 'classic', 'gradient' ],
				'selector'       => '{{WRAPPER}} .cat-thumb:hover .overlay',
				'exclude'        => [ 'image' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Image Overlay:hover', 'the-post-grid' ),
					],
					'color'      => [
						'label' => 'Background Color',
					],
					'color_b'    => [
						'label' => 'Background Color 2',
					],
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
	}

	/**
	 * Category Count Style
	 *
	 * @return void
	 */
	protected function count_style() {
		$this->start_controls_section(
			'count_style',
			[
				'label'     => esc_html__( 'Count Label', 'the-post-grid' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'count_visibility' => 'yes',
				]
			]
		);

		$this->add_control(
			'show_bracket',
			[
				'label'        => esc_html__( 'Show Bracket', 'the-post-grid' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'the-post-grid' ),
				'label_off'    => esc_html__( 'Hide', 'the-post-grid' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);

		$this->add_control(
			'count_prefix',
			[
				'label'       => esc_html__( 'Show Prefix', 'the-post-grid' ),
				'description' => esc_html__( 'Enter post-type name. ex. 5 Posts', 'the-post-grid' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name'     => 'count_typography',
				'label'    => esc_html__( 'Typography', 'the-post-grid' ),
				'selector' => '{{WRAPPER}} .count',
			]
		);

		$this->add_control(
			'count_position',
			[
				'label'   => esc_html__( 'Count Position', 'the-post-grid' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'thumb',
				'options' => [
					'thumb' => esc_html__( 'With Image', 'the-post-grid' ),
					'title' => esc_html__( 'With Title', 'the-post-grid' ),
				],
			]
		);

		$this->add_control(
			'count_absolute_position',
			[
				'label'        => esc_html__( 'Change Count Position', 'the-post-grid' ),
				'type'         => \Elementor\Controls_Manager::POPOVER_TOGGLE,
				'label_off'    => esc_html__( 'Default', 'the-post-grid' ),
				'label_on'     => esc_html__( 'Custom', 'the-post-grid' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [ 'count_position' => [ 'thumb' ] ],
			]
		);

		$this->start_popover();

		$this->add_responsive_control(
			'count_left_pos',
			[
				'label'      => esc_html__( 'Left Position', 'the-post-grid' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => - 300,
						'max'  => 300,
						'step' => 1,
					],
				],
				'selectors'  => [ '{{WRAPPER}} .tpg-category-block-wrapper .count-thumb' => 'left: {{SIZE}}px;right:auto;' ],

			]
		);
		$this->add_responsive_control(
			'count_top_pos',
			[
				'label'      => esc_html__( 'Top Position', 'the-post-grid' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => - 300,
						'max'  => 300,
						'step' => 1,
					],
				],
				'selectors'  => [ '{{WRAPPER}} .tpg-category-block-wrapper .count-thumb' => 'top: {{SIZE}}px;bottom:auto;' ],

			]
		);
		$this->add_responsive_control(
			'count_right_pos',
			[
				'label'      => esc_html__( 'Right Position', 'the-post-grid' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => - 300,
						'max'  => 300,
						'step' => 1,
					],
				],
				'selectors'  => [ '{{WRAPPER}} .tpg-category-block-wrapper .count-thumb' => 'right: {{SIZE}}px;left:auto;' ],

			]
		);
		$this->add_responsive_control(
			'count_bottom_pos',
			[
				'label'      => esc_html__( 'Bottom Position', 'the-post-grid' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => - 300,
						'max'  => 300,
						'step' => 1,
					],
				],
				'selectors'  => [ '{{WRAPPER}} .tpg-category-block-wrapper .count-thumb' => 'bottom: {{SIZE}}px;top:auto;' ],

			]
		);

		$this->end_popover();

		$this->add_responsive_control(
			'count_padding',
			[
				'label'      => esc_html__( 'Padding', 'the-post-grid' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .count' => 'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'count_color',
			[
				'label'     => esc_html__( 'Count Color', 'the-post-grid' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .count' => 'color: {{VALUE}}' ],
				'separator' => 'before',
			]
		);

		$this->add_control(
			'count_bg',
			[
				'label'     => esc_html__( 'Count Background', 'the-post-grid' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .count' => 'background-color: {{VALUE}}' ],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'count_border',
				'label'    => esc_html__( 'Count Border', 'the-post-grid' ),
				'selector' => '{{WRAPPER}} .count',
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Card Style
	 * @return void
	 */
	protected function card_style() {
		$this->start_controls_section(
			'card_style',
			[
				'label' => esc_html__( 'Card', 'the-post-grid' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'card_padding',
			[
				'label'      => esc_html__( 'Card Padding', 'the-post-grid' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [ '{{WRAPPER}} .tpg-category-block-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'card_radius',
			[
				'label'              => esc_html__( 'Border Radius', 'the-post-grid' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ '%', 'px' ],
				'selectors'          => [ '{{WRAPPER}} .tpg-category-block-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
				'allowed_dimensions' => 'all',
			]
		);

		$this->start_controls_tabs(
			'card_style_tabs'
		);

		$this->start_controls_tab(
			'card_style_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'the-post-grid' ),
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'card_border',
				'label'    => esc_html__( 'Border', 'the-post-grid' ),
				'selector' => '{{WRAPPER}} .tpg-category-block-wrapper',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'           => 'card_background',
				'label'          => esc_html__( 'Background', 'the-post-grid' ),
				'types'          => [ 'classic', 'gradient' ],
				'selector'       => '{{WRAPPER}} .tpg-category-block-wrapper',
				'exclude'        => [ 'image' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'the-post-grid' ),
					],
					'color'      => [
						'label' => 'Background Color',
					],
					'color_b'    => [
						'label' => 'Background Color 2',
					],
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'card_style_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'the-post-grid' ),
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'card_border_hover',
				'label'    => esc_html__( 'Border - Hover', 'the-post-grid' ),
				'selector' => '{{WRAPPER}} .tpg-category-block-wrapper:hover',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'           => 'card_background_hover',
				'label'          => esc_html__( 'Background Hover', 'the-post-grid' ),
				'types'          => [ 'classic', 'gradient' ],
				'selector'       => '{{WRAPPER}} .tpg-category-block-wrapper:hover',
				'exclude'        => [ 'image' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background Hover', 'the-post-grid' ),
					],
					'color'      => [
						'label' => 'Background Color',
					],
					'color_b'    => [
						'label' => 'Background Color 2',
					],
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function render() {
		$data = $this->get_settings();

		$categories = $data['category'];

		if ( empty( $categories ) ) {
			$categories = get_terms(
				[
					'taxonomy'   => 'category',
					'orderby'    => 'count',
					'order'      => 'DESC',
					'hide_empty' => 0,
					'fields'     => 'ids',
					'number'     => ! empty( $data['category_number'] ) ? $data['category_number'] : 5,
				]
			);
		}

		$grid_column_desktop = '0' !== $data['grid_column'] ? $data['grid_column'] : '24';
		$grid_column_tab     = ! empty( $data['grid_column_tablet'] ) ? $data['grid_column_tablet'] : '4';
		$grid_column_mobile  = ! empty( $data['grid_column_mobile'] ) ? $data['grid_column_mobile'] : '6';
		$col_class           = "col-md-{$grid_column_desktop} col-sm-{$grid_column_tab} col-xs-{$grid_column_mobile} clearfix";

		$dynamic_classes = 'style-2' == $data['layout'] ? ' style-1' : '';
		$dynamic_classes .= Fns::class_list( $data['attribute'] )
		?>

    <div class="tpg-category-block-wrapper clearfix rawadd-cat-<?php echo esc_attr( $data['layout'] . ' ' . $dynamic_classes ); ?>">
		<?php if ( is_array( $categories ) ) { ?>
            <div class="row">
				<?php
				$sendData                     = [];
				$sendData['layout']           = $data['layout'];
				$sendData['image_size']       = $data['image_size'] ?? 'thumbnail';
				$sendData['img_visibility']   = $data['img_visibility'];
				$sendData['count_position']   = $data['count_position'];
				$sendData['show_bracket']     = $data['show_bracket'];
				$sendData['cat_tag']          = $data['cat_tag'];
				$sendData['count_prefix']     = $data['count_prefix'];
				$sendData['count_visibility'] = $data['count_visibility'];
				$sendData['cat_hover_style']  = $data['cat_hover_style'];
				$sendData['grid_column']      = $col_class;

				$count = 1;

				foreach ( $categories as $cat ) {
					if ( ! empty( $data['category_number'] ) && $data['category_number'] < $count ) {
						break;
					}
					$cat_bg    = get_term_meta( $cat, 'rawadd_category_color', true );
					$cat_thumb = get_term_meta( $cat, 'rawadd_category_thumb', true );

					$sendData['cat']            = $cat;
					$sendData['cat_background'] = $cat_bg ? '--cat-bg:#' . $cat_bg : '';
					$sendData['cat_image']      = $cat_thumb;
					$sendData['term']           = get_term( $cat );


					//Fns::rawadd_template( $sendData );

					Fns::get_template( "elementor/category-block/{$sendData['layout']}", $sendData );
					$count ++;
				}
				?>
            </div>
            </div>
			<?php
		} else {
			?>
            <p style="padding: 30px;background: #d1ecf1;"><?php echo esc_html__( 'Please choose few categories from the category lists.', 'the-post-grid' ); ?></p>
			<?php
		}
		?>

		<?php
	}

}