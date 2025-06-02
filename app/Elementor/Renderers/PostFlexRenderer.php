<?php

namespace RawAddons\Elementor\Renderers;

use WP_Query;
use RawAddons\Helper\Fns;
use RawAddons\Modules\AjaxFilter;

/**
 * Class PostFlexRenderer
 *
 * Handles rendering of flex-based post layouts with support for AJAX filtering,
 * layout customization, and dynamic class generation.
 */
class PostFlexRenderer {

	/**
	 * Settings for rendering the flex layout.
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
	 * AjaxFilter instance for handling filtering and pagination.
	 *
	 * @var AjaxFilter
	 */
	protected $ajax_filter;

	/**
	 * Whether the layout is a Pro version layout.
	 *
	 * @var bool
	 */
	protected $is_pro_layout;

	/**
	 * Constructor for the PostFlexRenderer class.
	 *
	 * @param array $settings Settings for the flex layout.
	 */
	public function __construct( $settings ) {
		$this->settings        = $settings;
		$this->query           = new WP_Query( Fns::query_args( $this->settings ) );
		$this->ajax_filter     = AjaxFilter::instance( $this->settings );
		$this->post_classes    = $this->build_post_classes();
		$this->layout_settings = $this->build_layout_settings();
		$this->is_pro_layout   = ! in_array( $this->settings['layout'], [ 'flex-1', 'flex-2', 'flex-3' ], true );
	}

	/**
	 * Build and return the list of CSS classes for each post.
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
				"blog-post-card animate-up {$different_cat}",
				$common_classes,
				'blog-' . $layout,
			]
		);
	}

	/**
	 * Build layout settings array used by the template.
	 *
	 * @return array
	 */
	protected function build_layout_settings() {
		$settings             = Fns::post_layout_settings( $this->settings, $this->post_classes );
		$settings['template'] = 'post-flex';

		return $settings;
	}

	/**
	 * Render the loop of posts for the flex layout.
	 *
	 * @return void
	 */
	protected function render_posts() {
		$count  = 1;
		$layout = $this->settings['layout'] ?? '';

		while ( $this->query->have_posts() ) {
			$this->query->the_post();

			$this->layout_settings['post_type']            = get_post_type( get_the_ID() );
			$this->layout_settings['count']                = $count;
			$this->layout_settings['thumbnail_visibility'] = Fns::thumbnail_visibility( $this->settings, $count );
			$dynamic_classes                               = Fns::dynamic_classes( $layout, $count );

			echo '<article data-post-id="' . esc_attr( get_the_ID() ) . '" class="' . esc_attr( implode( ' ', get_post_class( "{$this->post_classes} {$dynamic_classes}" ) ) ) . '">';
			Fns::get_template( "elementor/post-flex/{$this->layout_settings['layout']}", $this->layout_settings, $this->is_pro_layout );
			echo '</article>';

			$count++;
		}
	}

	/**
	 * Render the complete post flex layout including filters and loader.
	 *
	 * @return void
	 */
	public function render() {
		do_action( 'raw_addon_before_post_grid', $this->layout_settings );

		echo '<div class="rawadd-el-post-wrapper rawadd-flex-wrapper-main rawadd-post-ajax-filter blog-grid"';
		echo ' data-query=\'' . esc_attr( wp_json_encode( Fns::query_args( $this->settings ) ) ) . '\'';
		echo ' data-settings=\'' . esc_attr( wp_json_encode( $this->layout_settings ) ) . '\'>';

		$this->ajax_filter->ajax_filter();

		if ( ! $this->query->have_posts() ) {
			echo '<p>' . esc_html__( 'No posts found', 'raw_addons' ) . '</p>';
		}

		echo '<div class="rawadd-article-main has-rawadd-loader">';
		Fns::loader_spin();

		echo '<div class="row-grid rawadd-article-wrap clearfix">';
		$this->render_posts();
		echo '</div></div>';

		wp_reset_postdata();
		$this->ajax_filter->load_more_group();

		echo '</div>';

		do_action( 'raw_addon_after_post_grid', $this->layout_settings );
	}
}
