<?php

namespace RawAddons\Elementor\Renderers;

use WP_Query;
use RawAddons\Helper\Fns;

/**
 * Class PostSliderRenderer
 *
 * Responsible for rendering a post slider layout with Slick slider integration.
 * Handles layout settings, query processing, and HTML output for each post slide.
 */
class PostSliderRenderer {

	/**
	 * Settings for rendering the slider layout.
	 *
	 * @var array
	 */
	protected $settings;

	/**
	 * WP_Query instance for fetching posts.
	 *
	 * @var \WP_Query
	 */
	protected $query;

	/**
	 * CSS classes for post items.
	 *
	 * @var array|string
	 */
	protected $post_classes;

	/**
	 * Layout-specific configuration data.
	 *
	 * @var array
	 */
	protected $layout_settings;

	/**
	 * Whether the layout is a Pro version layout.
	 *
	 * @var bool
	 */
	protected $is_pro_layout;

	/**
	 * Configuration array for the Slick slider.
	 *
	 * @var array
	 */
	protected $slider_data;

	/**
	 * Constructor for the PostSliderRenderer class.
	 *
	 * @param array $settings Settings for the slider layout.
	 */
	public function __construct( $settings ) {
		$this->settings        = $settings;
		$this->query           = new WP_Query( Fns::query_args( $this->settings ) );
		$this->post_classes    = $this->build_post_classes();
		$this->layout_settings = $this->build_layout_settings();
		$this->is_pro_layout   = ! in_array( $this->settings['layout'], [ 'slider-1', 'slider-2' ], true );
		$this->slider_data     = Fns::slick_args( $this->settings );
	}


	/**
	 * Build and return the list of CSS classes for each post in the slider.
	 *
	 * @return string
	 */
	protected function build_post_classes() {
		$layout         = $this->settings['layout'] ?? '';
		$different_cat  = ! empty( $this->settings['different_cat_color'] ) ? 'cat-different-color' : '';
		$meta_class     = ! empty( $this->settings['separate_meta_visibility'] ) ? ' is-above-meta' : ' no-above-meta';
		$common_classes = "raw-addons-post-card blog-post-card{$meta_class}";

		return Fns::class_list(
			[
				"blog-post-card {$different_cat}",
				$common_classes,
				Fns::layout_prefix( $layout ),
			]
		);
	}

	/**
	 * Build layout settings array used by the slider templates.
	 *
	 * @return array
	 */
	protected function build_layout_settings() {
		$settings             = Fns::post_layout_settings( $this->settings );
		$settings['template'] = 'post-slider';
		return $settings;
	}

	/**
	 * Render each individual post as a slider item.
	 *
	 * @return void
	 */
	protected function render_posts() {
		$count = 1;

		while ( $this->query->have_posts() ) {
			$this->query->the_post();

			$this->layout_settings['post_type']            = get_post_type( get_the_ID() );
			$this->layout_settings['count']                = $count;
			$this->layout_settings['thumbnail_visibility'] = Fns::thumbnail_visibility( $this->settings, $count );

			echo '<div class="item">';
			echo '<article data-post-id="' . esc_attr( get_the_ID() ) . '" class="' . esc_attr( implode( ' ', get_post_class( $this->post_classes ) ) ) . '">';
			Fns::get_template( "elementor/post-slider/{$this->layout_settings['layout']}", $this->layout_settings, $this->is_pro_layout );
			echo '</article>';
			echo '</div>';

			$count++;
		}
	}

	/**
	 * Render the entire slider component with navigation controls.
	 *
	 * @return void
	 */
	public function render() {
		do_action( 'raw_addon_before_post_grid', $this->layout_settings );

		echo '<div class="rawadd-el-post-wrapper raw-swiper-slider blog-grid">';

		if ( $this->query->have_posts() ) {
			echo '<div class="raw-slick" data-slick=\'' . esc_attr( wp_json_encode( $this->slider_data ) ) . '\'>';
			$this->render_posts();
			echo '</div>';

			if ( ! empty( $this->settings['arrows'] ) ) {
				echo '<div class="navigation">';
				echo '<button class="slick-prev slick-arrow" aria-label="Previous" type="button">' . esc_html__( 'Previous', 'raw_addons' ) . '</button>';
				echo '<button class="slick-next slick-arrow" aria-label="Next" type="button">' . esc_html__( 'Next', 'raw_addons' ) . '</button>';
				echo '</div>';
			}
		}

		wp_reset_postdata();

		echo '</div>';

		do_action( 'raw_addon_after_post_grid', $this->layout_settings );
	}
}
