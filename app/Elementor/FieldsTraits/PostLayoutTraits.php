<?php
/**
 * PostLayoutTraits
 */

namespace RawAddons\Elementor\FieldsTraits;

// Do not allow directly accessing this file.
use Elementor\Controls_Manager;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

trait PostLayoutTraits {

	/**
	 * Content Tab
	 *
	 * @param $this
	 *
	 * @return void
	 */
	protected function layout() {

		$this->start_controls_section(
			'rawadd_post_grid',
			[
				'label' => esc_html__( 'Layouts', 'raw-addons' ),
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
				'type'         => 'raw-addons-image-select',
				'label'        => esc_html__( 'Choose Layout', 'raw-addons' ),
				'description'  => esc_html__( 'Choose layout', 'raw-addons' ),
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
					'label'        => __( 'Presets', 'raw-addons' ),
					'type'         => Controls_Manager::SELECT,
					'options'      => [
						'preset-1'                 => __( 'Preset 1', 'raw-addons' ),
						'preset-2'                 => __( 'Preset 2', 'raw-addons' ),
						'preset-2 rawadd-preset-3' => __( 'Preset 3', 'raw-addons' ),
						'preset-4'                 => __( 'Preset 4', 'raw-addons' ),
					],
					'default'      => 'preset-1',
					'prefix_class' => 'rawadd-',
					'render_type'  => 'template',
					'condition'    => [
						'layout!' => $conditional_presets,
					],
				]
			);

			$this->add_control(
				'presets2',
				[
					'label'        => __( 'Presets', 'raw-addons' ),
					'type'         => Controls_Manager::SELECT,
					'options'      => [
						'preset-1' => __( 'Preset 1', 'raw-addons' ),
						'preset-2' => __( 'Preset 2', 'raw-addons' ),
					],
					'prefix_class' => 'rawadd-',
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
					'label'        => __( 'Flex Border', 'raw-addons' ),
					'type'         => Controls_Manager::SELECT,
					'options'      => [
						'no-border'     => __( '--Select--', 'raw-addons' ),
						'border-solid'  => __( 'Solid Border', 'raw-addons' ),
						'border-dashed' => __( 'Solid dashed', 'raw-addons' ),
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
					'label'     => __( 'Grid Gap', 'raw-addons' ),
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
					'label'          => esc_html__( 'Grid Column', 'raw-addons' ),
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
					'label'          => esc_html__( 'Slider Column', 'raw-addons' ),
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
				'label'     => __( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [
						'title' => __( 'Left', 'raw-addons' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => __( 'Center', 'raw-addons' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'  => [
						'title' => __( 'Right', 'raw-addons' ),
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
				'label'     => __( 'Visibility', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'thumbnail_visibility',
			[
				'label'        => esc_html__( 'Thumbnail Visibility', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'on',
				'default'      => 'on',
			]
		);

		$this->add_control(
			'excerpt_visibility',
			[
				'label'        => esc_html__( 'Excerpt Visibility', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'on',
				'default'      => 'on',
			]
		);

		$this->add_control(
			'meta_visibility',
			[
				'label'        => esc_html__( 'Meta Visibility', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'on',
				'default'      => 'on',
			]
		);

		$this->add_control(
			'separate_meta_visibility',
			[
				'label'        => esc_html__( 'Separate Meta Visibility', 'raw-addons' ),
				'description'  => esc_html__( 'Displays the metadata separately above the title and within the thumbnail area', 'raw-addons' ),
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
				'label'        => esc_html__( 'Read More Visibility', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'on',
				'default'      => false,
			]
		);

		$this->add_control(
			'features_heading',
			[
				'label'     => __( 'Features', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'ajax_filter',
			[
				'label'        => esc_html__( 'Ajax Filter', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => false,
			]
		);

		$this->add_control(
			'section_title_visibility',
			[
				'label'        => esc_html__( 'Section Title Visibility', 'raw-addons' ),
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
				'label'        => esc_html__( 'Load More', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => false,
			]
		);

		$this->add_control(
			'masonry_layout',
			[
				'label'        => esc_html__( 'Masonry Layout', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => false,
				'description'  => esc_html__( 'Masonry works only for front-end', 'raw-addons' ),
				'condition'    => [
					'layout' => [ 'grid-1', 'grid-2', 'grid-3' ],
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Flex layouts
	 *
	 * @return array[]
	 */
	protected function flex_layout() {
		return [
			'flex-1'  => [
				'title' => esc_html__( 'Layout 1', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-1.svg' ) ),
			],
			'flex-2'  => [
				'title' => esc_html__( 'Layout 2', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-2.svg' ) ),
			],
			'flex-3'  => [
				'title' => esc_html__( 'Layout 3', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-3.svg' ) ),
			],
			'flex-4'  => [
				'title'  => esc_html__( 'Layout 4', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/flex-4.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro(),
			],
			'flex-5'  => [
				'title'  => esc_html__( 'Layout 5', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/flex-5.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro(),
			],
			'flex-6'  => [
				'title'  => esc_html__( 'Layout 6', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/flex-6.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro(),
			],
			'flex-7'  => [
				'title'  => esc_html__( 'Layout 7', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/flex-7.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro(),
			],
			'flex-8'  => [
				'title'  => esc_html__( 'Layout 8', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/flex-8.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro(),
			],
			'flex-9'  => [
				'title'  => esc_html__( 'Layout 9', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/flex-9.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro(),
			],
			'flex-10' => [
				'title'  => esc_html__( 'Layout 10', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/flex-10.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro(),
			],
			'flex-11' => [
				'title'  => esc_html__( 'Layout 11', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/flex-11.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro(),
			],
			'flex-12' => [
				'title'  => esc_html__( 'Layout 12', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/flex-12.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro(),
			],
			'flex-13' => [
				'title'  => esc_html__( 'Layout 13', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/flex-7.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro(),
			],
			'flex-14' => [
				'title'  => esc_html__( 'Layout 14', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/flex-7.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro(),
			],
		];
	}

	/**
	 * Grid Layout
	 *
	 * @return array[]
	 */
	protected function grid_layout() {
		return [
			'grid-1'  => [
				'title' => esc_html__( 'Layout 1', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/grid-1.svg' ) ),
			],
			'grid-2'  => [
				'title'  => esc_html__( 'Layout 2', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/grid-2.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro(),
			],
			'grid-3'  => [
				'title'  => esc_html__( 'Layout 3', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/grid-3.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro(),
			],
			'hover-1' => [
				'title' => esc_html__( 'Layout 4', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/hover-1.svg' ) ),
			],
			'hover-2' => [
				'title'  => esc_html__( 'Layout 5', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/hover-2.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro(),
			],
			'hover-3' => [
				'title'  => esc_html__( 'Layout 6', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/hover-3.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro(),
			],
			'list-1'  => [
				'title' => esc_html__( 'Layout 3', 'raw-addons' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/list-1.svg' ) ),
			],
			'list-2'  => [
				'title'  => esc_html__( 'Layout 3', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/list-2.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro(),
			],
			'list-3'  => [
				'title'  => esc_html__( 'Layout 3', 'raw-addons' ),
				'url'    => esc_url( Fns::get_assets_url( 'images/layout/list-3.svg' ) ),
				'is_pro' => ! rawAddons()->has_pro(),
			],
		];
	}

}