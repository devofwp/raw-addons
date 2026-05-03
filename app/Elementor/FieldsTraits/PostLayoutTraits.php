<?php
/**
 * PostLayoutTraits
 */

namespace TLPFoodMenu\Elementor\FieldsTraits;

use Elementor\Controls_Manager;
use TLPFoodMenu\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

/**
 * PostLayoutTraits trait
 */
trait PostLayoutTraits {

	/**
	 * Content Tab
	 *
	 * @return void
	 */
	protected function layout() {
		$this->start_controls_section(
			'foodmenu_post_grid',
			[
				'label' => esc_html__( 'Layouts', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		if ( 'flex' == $this->prefix ) {
			$layouts         = $this->flex_layout();
			$layouts_default = 'flex-1';
		} else {
			$layouts         = $this->grid_layout();
			$layouts_default = 'grid-1';
		}

		$this->add_control(
			'layout',
			[
				'type'         => 'tlp-food-menu-image-select',
				'label'        => esc_html__( 'Choose Layout', 'tlp-food-menu' ),
				'description'  => esc_html__( 'Choose layout', 'tlp-food-menu' ),
				'options'      => $layouts,
				'default'      => $layouts_default,
				'prefix_class' => 'blog-',
				'render_type'  => 'template',
			]
		);

		if ( 'flex' == $this->prefix ) {
			$conditional_presets = [ 'flex-8', 'flex-9', 'flex-12' ];
			$this->add_control(
				'presets',
				[
					'label'        => __( 'Presets', 'tlp-food-menu' ),
					'type'         => Controls_Manager::SELECT,
					'options'      => [
						'preset-1'                 => __( 'Preset 1', 'tlp-food-menu' ),
						'preset-2'                 => __( 'Preset 2', 'tlp-food-menu' ),
						'preset-2 foodmenu-preset-3' => __( 'Preset 3', 'tlp-food-menu' ),
						'preset-4'                 => __( 'Preset 4', 'tlp-food-menu' ),
					],
					'default'      => 'preset-1',
					'prefix_class' => 'foodmenu-',
					'render_type'  => 'template',
					'condition'    => [
						'layout!' => $conditional_presets,
					],
				]
			);

			$this->add_control(
				'presets2',
				[
					'label'        => __( 'Presets', 'tlp-food-menu' ),
					'type'         => Controls_Manager::SELECT,
					'options'      => [
						'preset-1' => __( 'Preset 1', 'tlp-food-menu' ),
						'preset-2' => __( 'Preset 2', 'tlp-food-menu' ),
					],
					'prefix_class' => 'foodmenu-',
					'default'      => 'preset-1',
					'render_type'  => 'template',
					'condition'    => [
						'layout' => $conditional_presets,
					],
				]
			);

			$this->add_control(
				'flex_border',
				[
					'label'        => __( 'Flex Border', 'tlp-food-menu' ),
					'type'         => Controls_Manager::SELECT,
					'options'      => [
						'no-border'     => __( '--Select--', 'tlp-food-menu' ),
						'border-solid'  => __( 'Solid Border', 'tlp-food-menu' ),
						'border-dashed' => __( 'Solid dashed', 'tlp-food-menu' ),
					],
					'default'      => 'no-border',
					'prefix_class' => 'flex-',
					'render_type'  => 'template',
					'condition'    => [
						'layout!' => [ 'flex-11' ],
					],
				]
			);

			$this->add_control(
				'grid_gap',
				[
					'label'     => __( 'Grid Gap', 'tlp-food-menu' ),
					'type'      => Controls_Manager::NUMBER,
					'selectors' => [
						'{{WRAPPER}} .row-grid' => 'gap: {{VALUE}}px;--flex-gap: {{VALUE}}px;',
					],
				]
			);
		}

		if ( 'grid' == $this->prefix ) {
			$this->add_responsive_control(
				'grid_column',
				[
					'label'          => esc_html__( 'Grid Column', 'tlp-food-menu' ),
					'type'           => Controls_Manager::SELECT,
					'default'        => '',
					'tablet_default' => '',
					'mobile_default' => '',
					'options'        => Fns::column_list(),
				]
			);
		}
		if ( 'slider' == $this->prefix ) {
			$this->add_responsive_control(
				'slider_column',
				[
					'label'          => esc_html__( 'Slider Column', 'tlp-food-menu' ),
					'type'           => Controls_Manager::SELECT,
					'default'        => '',
					'tablet_default' => '',
					'mobile_default' => '',
					'options'        => Fns::slider_list(),
				]
			);
		}
		$this->add_responsive_control(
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

		$this->add_responsive_control(
			'list_v_alignment',
			[
				'label'     => esc_html__( 'Vertical Align', 'elementor' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [
						'title' => esc_html__( 'Start', 'elementor' ),
						'icon'  => 'eicon-v-align-top',
					],
					'center'     => [
						'title' => esc_html__( 'Center', 'elementor' ),
						'icon'  => 'eicon-v-align-middle',
					],
					'flex-end'   => [
						'title' => esc_html__( 'End', 'elementor' ),
						'icon'  => 'eicon-v-align-bottom',
					],
				],
				'condition' => [
					'layout' => [ 'list-1', 'list-2', 'list-3' ],
				],
				'selectors' => [
					'{{WRAPPER}} .blog-post-card .article-inner-wrapper' => 'align-items: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'field_visibility',
			[
				'label'     => __( 'Visibility', 'tlp-food-menu' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'thumbnail_visibility',
			[
				'label'        => esc_html__( 'Thumbnail Visibility', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'on',
				'default'      => 'on',
			]
		);

		$this->add_control(
			'excerpt_visibility',
			[
				'label'        => esc_html__( 'Excerpt Visibility', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'on',
				'default'      => 'on',
			]
		);

		$this->add_control(
			'meta_visibility',
			[
				'label'        => esc_html__( 'Meta Visibility', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'on',
				'default'      => 'on',
			]
		);

		$this->add_control(
			'separate_meta_visibility',
			[
				'label'        => esc_html__( 'Separate Meta Visibility', 'tlp-food-menu' ),
				'description'  => esc_html__( 'Displays the metadata separately above the title and within the thumbnail area', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'on',
				'default'      => 'on',
				'render_type'  => 'template',
				'prefix_class' => 'separate-cat-',
			]
		);

		$this->add_control(
			'readmore_visibility',
			[
				'label'        => esc_html__( 'Read More Visibility', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'on',
				'default'      => false,
			]
		);

		$this->add_control(
			'features_heading',
			[
				'label'     => __( 'Features', 'tlp-food-menu' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'ajax_filter',
			[
				'label'        => esc_html__( 'Ajax Filter', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => false,
			]
		);

		$this->add_control(
			'section_title_visibility',
			[
				'label'        => esc_html__( 'Section Title Visibility', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => false,
				'condition'    => [
					'ajax_filter' => 'yes',
				],
			]
		);

		$this->add_control(
			'load_more',
			[
				'label'        => esc_html__( 'Load More', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => false,
			]
		);

		$this->add_control(
			'masonry_layout',
			[
				'label'        => esc_html__( 'Masonry Layout', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => false,
				'description'  => esc_html__( 'Masonry works only for front-end', 'tlp-food-menu' ),
				'condition'    => [
					'layout' => [ 'grid-1', 'grid-2', 'grid-3' ],
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Make Layouts
	 *
	 * @param $num string Layout number.
	 * @param $svg_name string | null SVG name if different.
	 * @param $is_pro boolean Check is por or not.
	 *
	 * @return array
	 */
	public static function make_layout( $num, $svg_name = null, $is_pro = false ) {
		return [
			'title'  => esc_html__( "Layout {$num}", 'tlp-food-menu' ), // phpcs:ignore WordPress.WP.I18n.InterpolatedVariableText
			'url'    => esc_url( Fns::get_assets_url( 'images/layout/' . ( $svg_name ?: "flex-{$num}.svg" ) ) ),
			'is_pro' => $is_pro && ! TLPFoodMenu()->has_pro(),
		];
	}

	/**
	 * Flex layouts
	 *
	 * @return array[]
	 */
	protected function flex_layout() {
		return [
			'flex-1'  => self::make_layout( 1 ),
			'flex-2'  => self::make_layout( 2 ),
			'flex-3'  => self::make_layout( 3 ),
			'flex-4'  => self::make_layout( 4, null, true ),
			'flex-5'  => self::make_layout( 5, null, true ),
			'flex-6'  => self::make_layout( 6, null, true ),
			'flex-7'  => self::make_layout( 7, null, true ),
			'flex-8'  => self::make_layout( 8, null, true ),
			'flex-9'  => self::make_layout( 9, null, true ),
			'flex-10' => self::make_layout( 10, null, true ),
			'flex-11' => self::make_layout( 11, null, true ),
			'flex-12' => self::make_layout( 12, null, true ),
			'flex-13' => self::make_layout( 13, 'flex-7.svg', true ),
			'flex-14' => self::make_layout( 14, 'flex-7.svg', true ),
		];
	}


	/**
	 * Grid Layout
	 *
	 * @return array[]
	 */
	protected function grid_layout() {
		return [
			'grid-1'  => self::make_layout( 1, 'grid-1.svg' ),
			'grid-2'  => self::make_layout( 2, 'grid-2.svg', true ),
			'grid-3'  => self::make_layout( 3, 'grid-3.svg', true ),
			'hover-1' => self::make_layout( 4, 'hover-1.svg' ),
			'hover-2' => self::make_layout( 5, 'hover-2.svg', true ),
			'hover-3' => self::make_layout( 6, 'hover-3.svg', true ),
			'list-1'  => self::make_layout( 3, 'list-1.svg' ),
			'list-2'  => self::make_layout( 3, 'list-2.svg', true ),
			'list-3'  => self::make_layout( 3, 'list-3.svg', true ),
		];
	}
}
