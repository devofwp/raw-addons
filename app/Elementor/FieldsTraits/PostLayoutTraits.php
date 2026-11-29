<?php
/**
 * PostLayoutTraits
 */

namespace RawAddons\Elementor\FieldsTraits;

use Elementor\Controls_Manager;
use RawAddons\Helper\Fns;
use RawAddons\Elementor\LayoutChoice;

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
			'raw_addons_post_grid',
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
			LayoutChoice::args(
				[
				'label'        => esc_html__( 'Choose Layout', 'raw-addons' ),
				'description'  => esc_html__( 'Choose layout', 'raw-addons' ),
				'options'      => $layouts,
				'default'      => $layouts_default,
				'prefix_class' => 'blog-',
				'render_type'  => 'template',
			]
			)
		);


		if ( 'flex' == $this->prefix ) {
			$conditional_presets = [ 'flex-8', 'flex-9', 'flex-12' ];
			$this->add_control(
				'presets',
				[
					'label'        => __( 'Presets', 'raw-addons' ),
					'type'         => Controls_Manager::SELECT,
					'options'      => [
						'preset-1'                     => __( 'Preset 1', 'raw-addons' ),
						'preset-2'                     => __( 'Preset 2', 'raw-addons' ),
						'preset-2 raw-addons-preset-3' => __( 'Preset 3', 'raw-addons' ),
						'preset-4'                     => __( 'Preset 4', 'raw-addons' ),
					],
					'default'      => 'preset-1',
					'prefix_class' => 'raw-addons-',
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
					'prefix_class' => 'raw-addons-',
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
					'label'       => __( 'Grid Gap', 'raw-addons' ),
					'description' => esc_html__( 'Space between posts, in pixels.', 'raw-addons' ),
					'type'        => Controls_Manager::NUMBER,
					'selectors'   => [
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
					'description'    => esc_html__( 'Posts per row. Unset uses 3 on desktop, 2 on tablet, 1 on mobile.', 'raw-addons' ),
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
				'label'     => esc_html__( 'Vertical Align', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [
						'title' => esc_html__( 'Start', 'raw-addons' ),
						'icon'  => 'eicon-v-align-top',
					],
					'center'     => [
						'title' => esc_html__( 'Center', 'raw-addons' ),
						'icon'  => 'eicon-v-align-middle',
					],
					'flex-end'   => [
						'title' => esc_html__( 'End', 'raw-addons' ),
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
				'description'  => esc_html__( 'Displays the metadata separately above the title and within the thumbnail area.', 'raw-addons' ),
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
				'description'  => esc_html__( 'Adds term filters above the posts that switch results without reloading the page.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => false,
			]
		);

		$this->add_control(
			'section_title_visibility',
			[
				'label'        => esc_html__( 'Section Title Visibility', 'raw-addons' ),
				'description'  => esc_html__( 'Shows a title beside the filter. Set its text in Style > Section Title.', 'raw-addons' ),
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
				'description'  => esc_html__( 'Adds a button below the posts. Set it up in Style > Load More.', 'raw-addons' ),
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
				'description'  => esc_html__( 'Masonry applies only on the live page, not in the editor.', 'raw-addons' ),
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
			/* translators: %d: layout number. */
			'title'  => sprintf( esc_html__( 'Layout %d', 'raw-addons' ), $num ),
			'url'  => esc_url( Fns::get_assets_url( 'images/layout/' . ( $svg_name ?: "flex-{$num}.svg" ) ) ),
			'is_pro' => $is_pro && ! RawAddons()->has_pro(),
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
			'list-1'  => self::make_layout( 7, 'list-1.svg' ),
			'list-2'  => self::make_layout( 8, 'list-2.svg', true ),
			'list-3'  => self::make_layout( 9, 'list-3.svg', true ),
		];
	}
}
