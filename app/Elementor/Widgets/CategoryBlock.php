<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;
use RawAddons\Traits\ButtonTraits;
use RawAddons\Elementor\LayoutChoice;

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
		$this->raw_addons_name = esc_html__( 'Category Block', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-category-block';
		$this->raw_addons_icon = 'lucide-folder-open';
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
			'raw_addons_category_section',
			[
				'label' => esc_html__( 'Category Block', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			LayoutChoice::args(
				[
				'label'        => esc_html__( 'Choose Layout', 'raw-addons' ),
				'description'  => esc_html__( 'Choose layout', 'raw-addons' ),
				'options'      => [
					'style-1' => [
						'title' => esc_html__( 'Layout 1', 'raw-addons' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/category-1.svg' ) ),
					],
					'style-2' => [
						'title' => esc_html__( 'Layout 2', 'raw-addons' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/category-2.svg' ) ),
					],
					'style-3' => [
						'title' => esc_html__( 'Layout 3', 'raw-addons' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/category-3.svg' ) ),
					],
					'style-4' => [
						'title' => esc_html__( 'Layout 4', 'raw-addons' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/category-4.svg' ) ),
					],
					'style-5' => [
						'title' => esc_html__( 'Layout 5', 'raw-addons' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/category-5.svg' ) ),
					],
					'style-6' => [
						'title' => esc_html__( 'Layout 6', 'raw-addons' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/category-6.svg' ) ),
					],
				],
				'default'      => 'style-1',
				'prefix_class' => 'blog-',
				'render_type'  => 'template',
			]
			)
		);

		$this->add_control(
			'presets',
			[
				'label'       => esc_html__( 'Presets', 'raw-addons' ),
				'description' => esc_html__( 'You can add multiple presets; however, some presets may not be compatible with certain layouts.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'options'     => [
					'presets-title-bg'         => esc_html__( 'Add cat background', 'raw-addons' ),
					'presets-count-bg'         => esc_html__( 'Add count background', 'raw-addons' ),
					'presets-title-img-bottom' => esc_html__( 'Cat bottom of image', 'raw-addons' ),
					'presets-title-img-center' => esc_html__( 'Cat center of image ', 'raw-addons' ),
					'presets-overlay-flat'     => esc_html__( 'Add flat overlay', 'raw-addons' ),
					'presets-overlay-gradient' => esc_html__( 'Add gradient overlay', 'raw-addons' ),
				],
			]
		);

        $this->add_responsive_control(
            'cat_custom_bottom',
            [
                'label'      => __( 'Title Bottom', 'raw-addons' ),
                'description' => esc_html__( 'Distance between the category name and the image’s bottom edge.', 'raw-addons' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 300,
                        'step' => .5,
                    ],
                ],
                'condition' => [
                    'presets' => 'presets-title-img-bottom',
                ],
                'selectors'  => [
                    '{{WRAPPER}} .card-inner-wrapper .category-name' => 'bottom:{{SIZE}}{{UNIT}};',
                ],
            ]
        );

		$this->add_control(
			'layout_divider',
			[
				'type' => \Elementor\Controls_Manager::DIVIDER,
			]
		);
		//presets-title-bottom

		$this->add_responsive_control(
			'grid_column',
			[
				'label'          => esc_html__( 'Column', 'raw-addons' ),
				'type'           => Controls_Manager::SELECT,
				'options'        => [
					'0'  => esc_html__( 'Default from layout', 'raw-addons' ),
					'12' => esc_html__( '1 Columns', 'raw-addons' ),
					'6'  => esc_html__( '2 Columns', 'raw-addons' ),
					'4'  => esc_html__( '3 Columns', 'raw-addons' ),
					'3'  => esc_html__( '4 Columns', 'raw-addons' ),
					'24' => esc_html__( '5 Columns', 'raw-addons' ),
					'2'  => esc_html__( '6 Columns', 'raw-addons' ),
				],
				'default'        => '0',
				'tablet_default' => '0',
				'mobile_default' => '0',
				'description'    => esc_html__( 'Choose Column for layout.', 'raw-addons' ),
				// 'render_type'    => 'template'
			]
		);

		$this->add_control(
			'category',
			[
				'label'       => esc_html__( 'Choose Category', 'raw-addons' ),
				'description' => esc_html__( 'Leave empty to show the categories with the most posts.', 'raw-addons' ),
				'type'        => \Elementor\Controls_Manager::SELECT2,
				'label_block' => true,
				'multiple'    => true,
				'options'     => Fns::get_categories_by_id(),
			]
		);

		$this->add_control(
			'category_number',
			[
				'label'       => esc_html__( 'Category Number', 'raw-addons' ),
				'description' => esc_html__( 'Maximum categories shown; defaults to 5 when no category is chosen.', 'raw-addons' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 50,
				'step'        => 1,
			]
		);

		$this->add_responsive_control(
			'cat_gap',
			[
				'label'      => esc_html__( 'Grid Gap', 'raw-addons' ),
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
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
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
				'label'        => esc_html__( 'Image Visibility', 'raw-addons' ),
				'description'  => esc_html__( 'Shows each category’s image, set on the category edit screen.', 'raw-addons' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'raw-addons' ),
				'label_off'    => esc_html__( 'Hide', 'raw-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'count_visibility',
			[
				'label'        => esc_html__( 'Count Label Visibility', 'raw-addons' ),
				'description'  => esc_html__( 'Shows how many posts each category has.', 'raw-addons' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'raw-addons' ),
				'label_off'    => esc_html__( 'Hide', 'raw-addons' ),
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
				'label' => esc_html__( 'Category', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'cat_tag',
			[
				'label'       => esc_html__( 'Choose Category Tag', 'raw-addons' ),
				'description' => esc_html__( 'HTML tag used for each category name.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'h3',
				'options'     => [
					'h1' => esc_html__( 'H1', 'raw-addons' ),
					'h2' => esc_html__( 'H2', 'raw-addons' ),
					'h3' => esc_html__( 'H3', 'raw-addons' ),
					'h4' => esc_html__( 'H4', 'raw-addons' ),
					'h5' => esc_html__( 'H5', 'raw-addons' ),
					'h6' => esc_html__( 'H6', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'cat_hover_style',
			[
				'label'       => esc_html__( 'Hover Style', 'raw-addons' ),
				'description' => esc_html__( 'This is particularly useful when applying a background to the category name.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => '',
				'options'     => [
					''              => esc_html__( '-Select-', 'raw-addons' ),
					'left-to-right' => esc_html__( 'left-to-right', 'raw-addons' ),
					'right-to-left' => esc_html__( 'right-to-left', 'raw-addons' ),
					'top-to-bottom' => esc_html__( 'top-to-bottom', 'raw-addons' ),
					'bottom-to-top' => esc_html__( 'bottom-to-top', 'raw-addons' ),
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name'     => 'category_typography',
				'label'    => esc_html__( 'Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .category-name a',
			]
		);

		$this->add_control(
			'cat_spacing',
			[
				'label'      => esc_html__( 'Category Margin', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [ '{{WRAPPER}} .category-name' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'cat_padding',
			[
				'label'      => esc_html__( 'Category Padding', 'raw-addons' ),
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
				'label' => esc_html__( 'Normal', 'raw-addons' ),
			]
		);

		$this->add_control(
			'category_color',
			[
				'label'     => esc_html__( 'Category Color', 'raw-addons' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .tpg-category-block-wrapper .category-name a' => 'color: {{VALUE}}' ],
			]
		);

		$this->add_control(
			'category_bg',
			[
				'label'     => esc_html__( 'Category Color', 'raw-addons' ),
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
				'label' => esc_html__( 'Hover', 'raw-addons' ),
			]
		);

		$this->add_control(
			'category_color_hover',
			[
				'label'     => esc_html__( 'Category Color:hover', 'raw-addons' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .tpg-category-block-wrapper .category-name a:hover' => 'color: {{VALUE}}' ],
			]
		);

		$this->add_control(
			'category_bg_hover',
			[
				'label'     => esc_html__( 'Category Background:hove', 'raw-addons' ),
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
				'label'     => esc_html__( 'Image', 'raw-addons' ),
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
				'label'   => esc_html__( 'Image Size', 'raw-addons' ),
			]
		);

		$this->add_responsive_control(
			'image_width',
			[
				'label' => esc_html__( 'Image Width', 'raw-addons' ),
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
				'label' => esc_html__( 'Image Height', 'raw-addons' ),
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
				'label'              => esc_html__( 'Border Radius', 'raw-addons' ),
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
				'label' => esc_html__( 'Normal', 'raw-addons' ),
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'img_border',
				'label'    => esc_html__( 'Image Border', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .cat-thumb',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'           => 'cat_thumb_bg',
				'label'          => esc_html__( 'Overlay', 'raw-addons' ),
				'types'          => [ 'classic', 'gradient' ],
				'selector'       => '{{WRAPPER}} .cat-thumb .overlay',
				'exclude'        => [ 'image' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Image Overlay', 'raw-addons' ),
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
				'label' => esc_html__( 'Hover', 'raw-addons' ),
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'img_border_hover',
				'label'    => esc_html__( 'Image Border:hover', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .card-inner-wrapper:hover .cat-thumb',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'           => 'cat_thumb_bg_hover',
				'label'          => esc_html__( 'Image Overlay - Hover', 'raw-addons' ),
				'types'          => [ 'classic', 'gradient' ],
				'selector'       => '{{WRAPPER}} .card-inner-wrapper:hover .cat-thumb .overlay',
				'exclude'        => [ 'image' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Image Overlay:hover', 'raw-addons' ),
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
				'label'     => esc_html__( 'Count Label', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'count_visibility' => 'yes',
				]
			]
		);

		$this->add_control(
			'show_bracket',
			[
				'label'        => esc_html__( 'Show Bracket', 'raw-addons' ),
				'description'  => esc_html__( 'Wraps the post count in brackets, like (5).', 'raw-addons' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'raw-addons' ),
				'label_off'    => esc_html__( 'Hide', 'raw-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);

		$this->add_control(
			'count_prefix',
			[
				'label'       => esc_html__( 'Show Prefix', 'raw-addons' ),
				'description' => esc_html__( 'Text shown after each count, e.g. Posts shows 5 Posts.', 'raw-addons' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
			]
		);

		$this->add_responsive_control(
			'count_position',
			[
				'label'       => esc_html__( 'Label Position', 'raw-addons' ),
				'description' => esc_html__( 'Enter custom position. Eg. 23px 4px auto auto.', 'raw-addons' ),
				'type'        => Controls_Manager::DIMENSIONS,
				'size_units'  => [ 'custom', 'px' ],
				'condition'   => [
					'layout' => 'style-5',
				],
				'default'     => [
					'top'      => '23px',
					'right'    => '3px',
					'bottom'   => 'auto',
					'left'     => 'auto',
					'unit'     => 'custom',
					'isLinked' => false,
				],
				'selectors'   => [
					'{{WRAPPER}} .count' => 'top:{{TOP}}{{UNIT}};right:{{RIGHT}}{{UNIT}};bottom:{{BOTTOM}}{{UNIT}};left:{{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name'     => 'count_typography',
				'label'    => esc_html__( 'Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .count',
			]
		);


		$this->add_responsive_control(
			'count_padding',
			[
				'label'      => esc_html__( 'Padding', 'raw-addons' ),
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
				'label'     => esc_html__( 'Count Color', 'raw-addons' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .count' => 'color: {{VALUE}}' ],
				'separator' => 'before',
			]
		);

		$this->add_control(
			'count_bg',
			[
				'label'     => esc_html__( 'Count Background', 'raw-addons' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .count' => 'background-color: {{VALUE}}' ],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'count_border',
				'label'    => esc_html__( 'Count Border', 'raw-addons' ),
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
				'label' => esc_html__( 'Card', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'card_padding',
			[
				'label'      => esc_html__( 'Card Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [ '{{WRAPPER}} .card-inner-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'card_radius',
			[
				'label'              => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ '%', 'px' ],
				'selectors'          => [ '{{WRAPPER}} .card-inner-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};overflow: hidden;' ],
				'allowed_dimensions' => 'all',
			]
		);

		$this->start_controls_tabs(
			'card_style_tabs'
		);

		$this->start_controls_tab(
			'card_style_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'raw-addons' ),
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'card_border',
				'label'    => esc_html__( 'Border', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .card-inner-wrapper',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'           => 'card_background',
				'label'          => esc_html__( 'Background', 'raw-addons' ),
				'types'          => [ 'classic', 'gradient' ],
				'selector'       => '{{WRAPPER}} .card-inner-wrapper',
				'exclude'        => [ 'image' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'raw-addons' ),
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

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'category_wrap_box_shadow',
				'selector' => '{{WRAPPER}} .card-inner-wrapper',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'card_style_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'raw-addons' ),
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'card_border_hover',
				'label'    => esc_html__( 'Border - Hover', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .card-inner-wrapper:hover',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'           => 'card_background_hover',
				'label'          => esc_html__( 'Background Hover', 'raw-addons' ),
				'types'          => [ 'classic', 'gradient' ],
				'selector'       => '{{WRAPPER}} .card-inner-wrapper:hover',
				'exclude'        => [ 'image' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background Hover', 'raw-addons' ),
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

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'category_wrap_box_shadow:hover',
				'selector' => '{{WRAPPER}} .card-inner-wrapper:hover',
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

		$dynamic_classes = '';
//		$dynamic_classes = 'style-2' == $data['layout'] ? ' style-1' : '';
		$dynamic_classes .= ' ' . Fns::class_list( (array) $data['presets'] )
		?>

    <div class="tpg-category-block-wrapper clearfix raw-addons-cat-<?php echo esc_attr( $data['layout'] . ' ' . $dynamic_classes ); ?>">
		<?php if ( is_array( $categories ) ) { ?>
            <div class="row">
				<?php
				$sendData                     = [];
				$sendData['layout']           = $data['layout'];
				$sendData['image_size']       = $data['image_size'] ?? 'thumbnail';
				$sendData['img_visibility']   = $data['img_visibility'];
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
					// The pro plugin's term fields save under `rawadd_tax_*`; `raw_addons_tax_*` is the older key.
					$cat_bg    = get_term_meta( $cat, 'rawadd_tax_color', true ) ?: get_term_meta( $cat, 'raw_addons_tax_color', true );
					$cat_thumb = get_term_meta( $cat, 'rawadd_tax_image', true ) ?: get_term_meta( $cat, 'raw_addons_tax_image', true );
					$term      = get_term( $cat );

					// No image set on the category (the term image field comes with Pro):
					// use the newest featured image from a post in it.
					if ( ! $cat_thumb && 'yes' === $data['img_visibility'] ) {
						$cat_thumb = $this->latest_post_thumbnail( $term );
					}

					$sendData['cat']            = $cat;
					$sendData['cat_background'] = $cat_bg ? '--cat-bg:#' . $cat_bg : '';
					$sendData['cat_image']      = $cat_thumb;
					$sendData['term']           = $term;

					Fns::get_template( "elementor/category-block/{$sendData['layout']}", $sendData );
					$count ++;
				}
				?>
            </div>
            </div>
			<?php
		} else {
			?>
            <p style="padding: 30px;background: #d1ecf1;"><?php echo esc_html__( 'Please choose few categories from the category lists.', 'raw-addons' ); ?></p>
			<?php
		}
		?>

		<?php
	}

	/**
	 * Featured image ID of the newest published post in a term, or 0.
	 *
	 * @param \WP_Term|mixed $term Term.
	 *
	 * @return int
	 */
	protected function latest_post_thumbnail( $term ) {
		if ( ! $term instanceof \WP_Term ) {
			return 0;
		}

		$posts = get_posts(
			[
				'post_type'           => 'any',
				'post_status'         => 'publish',
				'has_password'        => false,
				'posts_per_page'      => 1,
				'fields'              => 'ids',
				'no_found_rows'       => true,
				'ignore_sticky_posts' => true,
				'meta_key'            => '_thumbnail_id', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'tax_query'           => [ // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
					[
						'taxonomy' => $term->taxonomy,
						'field'    => 'term_id',
						'terms'    => $term->term_id,
					],
				],
			]
		);

		return $posts ? (int) get_post_thumbnail_id( $posts[0] ) : 0;
	}

}