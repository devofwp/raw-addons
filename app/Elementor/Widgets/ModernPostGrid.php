<?php

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Elementor\Renderers\ModernPostGridRenderer;
use RawAddons\Helper\Fns;
use RawAddons\Traits\PostTraits;
use RawAddons\Elementor\LayoutChoice;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ModernPostGrid Class
 *
 * Twelve modern, awesome and clean layouts for the post-grid widget.
 * Shares every option with the original PostGrid widget (query,
 * thumbnail, title, excerpt, meta, separate-meta, read-more, global
 * settings) but ships its own layouts, CSS and JS so it never collides
 * with the legacy widget.
 */
class ModernPostGrid extends ElementorBase {

	use PostTraits;

	/**
	 * Class Constructor
	 *
	 * @param array $data Data to initialize the module.
	 * @param mixed $args Optional additional arguments.
	 */
	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Modern Post Grid', 'raw-addons' );
		$this->prefix          = 'modern';
		$this->raw_addons_base = 'raw-addons-post-' . $this->prefix;
		$this->raw_addons_icon = 'lucide-layout-dashboard';
		parent::__construct( $data, $args );
	}

	/**
	 * Register Controls
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->layout();
		$this->query();
		$this->thumbnail_settings();
		$this->title_settings();
		$this->excerpt_settings();
		$this->meta_settings();
		$this->separate_meta_settings();
		$this->readmore_settings();
		$this->global_settings();
	}

	/**
	 * Override PostLayoutTraits::layout() so we can ship our own twelve
	 * "modern-*" layouts without touching the legacy widget.
	 *
	 * The trait method only knows about flex / grid / slider prefixes;
	 * we substitute a self-contained version here.
	 *
	 * @return void
	 */
	protected function layout() {
		$this->start_controls_section(
			'raw_addons_modern_post_grid',
			[
				'label' => esc_html__( 'Layouts', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			LayoutChoice::args(
				[
				'label'        => esc_html__( 'Choose Layout', 'raw-addons' ),
				'description'  => esc_html__( 'Pick a modern card style.', 'raw-addons' ),
				'options'      => self::modern_layouts(),
				'default'      => 'modern-1',
				'prefix_class' => 'blog-',
				'render_type'  => 'template',
			]
			)
		);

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

		$this->add_responsive_control(
			'card_gap',
			[
				'label'      => esc_html__( 'Card Gap', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'default'    => [
					'unit' => 'px',
					'size' => 28,
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-modern-grid' => '--rawmod-gap: {{SIZE}}{{UNIT}};',
				],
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
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .raw-addons-modern-card .article-inner-wrapper' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'card_radius',
			[
				'label'      => esc_html__( 'Card Radius', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 60,
					],
				],
				'default'    => [
					'unit' => 'px',
					'size' => 18,
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-modern-card' => '--rawmod-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'accent_color',
			[
				'label'       => esc_html__( 'Accent Color', 'raw-addons' ),
				'description' => esc_html__( 'Highlight color used across the cards. Leave empty for the default blue.', 'raw-addons' ),
				'type'        => Controls_Manager::COLOR,
				'default'     => '',
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-modern-grid' => '--rawmod-accent: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'field_visibility',
			[
				'label'     => esc_html__( 'Visibility', 'raw-addons' ),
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
				'description'  => esc_html__( 'Displays the metadata (e.g. category badge) separately above the title or inside the thumbnail area.', 'raw-addons' ),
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
				'default'      => 'on',
			]
		);

		$this->add_control(
			'features_heading',
			[
				'label'     => esc_html__( 'Features', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'ajax_filter',
			[
				'label'        => esc_html__( 'Ajax Filter', 'raw-addons' ),
				'description'  => esc_html__( 'Adds a taxonomy filter above the grid that swaps posts without reloading.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'section_title_visibility',
			[
				'label'        => esc_html__( 'Section Title Visibility', 'raw-addons' ),
				'description'  => esc_html__( 'Shows the section title inside the filter bar.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => [
					'ajax_filter' => 'yes',
				],
			]
		);

		$this->add_control(
			'load_more',
			[
				'label'        => esc_html__( 'Load More', 'raw-addons' ),
				'description'  => esc_html__( 'Adds a load more, next/previous or link button below the grid.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'masonry_layout',
			[
				'label'        => esc_html__( 'Masonry Layout', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'description'  => esc_html__( 'Masonry works only on the front-end and is recommended for "modern-1, 3, 5, 7, 10".', 'raw-addons' ),
				'condition'    => [
					'layout' => [ 'modern-1', 'modern-3', 'modern-5', 'modern-7', 'modern-10' ],
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Twelve curated modern layouts: 1–3 here, 4–12 ship with Raw Addons Pro.
	 * `is_pro` is only set while Pro is inactive (see LayoutChoice).
	 *
	 * @return array
	 */
	public static function modern_layouts() {
		$out = [];
		for ( $i = 1; $i <= 12; $i++ ) {
			$out[ "modern-{$i}" ] = [
				/* translators: %d: layout number. */
				'title'  => sprintf( esc_html__( 'Modern %d', 'raw-addons' ), $i ),
				'url'    => esc_url( Fns::get_assets_url( "images/layout/modern-{$i}.svg" ) ),
				'is_pro' => ! in_array( "modern-{$i}", ModernPostGridRenderer::FREE_LAYOUTS, true ) && ! RawAddons()->has_pro(),
			];
		}

		return $out;
	}

	/**
	 * Render
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings();
		if ( ! empty( $settings['masonry_layout'] ) ) {
			wp_enqueue_script( 'jquery-masonry' );
		}
		( new ModernPostGridRenderer( $settings ) )->render();
	}
}
