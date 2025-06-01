<?php

namespace RawAddons\Elementor\Renderers;

use WP_Query;
use RawAddons\Helper\Fns;
use RawAddons\Modules\AjaxFilter;

class PostFlexRenderer {

	protected $settings;
	protected $query;
	protected $post_classes;
	protected $layout_settings;
	protected $ajax_filter;
	protected $is_pro_layout;

	public function __construct( $settings ) {
		$this->settings        = $settings;
		$this->query           = new WP_Query( Fns::query_args( $this->settings ) );
		$this->ajax_filter     = AjaxFilter::instance( $this->settings );
		$this->post_classes    = $this->build_post_classes();
		$this->layout_settings = $this->build_layout_settings();
		$this->is_pro_layout   = ! in_array( $this->settings['layout'], [ 'flex-1', 'flex-2', 'flex-3' ], true );
	}

	protected function build_post_classes() {
		$layout         = $this->settings['layout'] ?? '';
		$different_cat  = ! empty( $this->settings['different_cat_color'] ) ? 'cat-different-color' : '';
		$meta_class     = ! empty( $this->settings['separate_meta_visibility'] ) ? ' is-above-meta' : ' no-above-meta';
		$common_classes = "raw-addons-post-card blog-post-card{$meta_class}";

		return Fns::class_list( [
			"blog-post-card animate-up {$different_cat}",
			$common_classes,
			'blog-' . $layout,
		] );
	}

	protected function build_layout_settings() {
		$settings             = Fns::post_layout_settings( $this->settings, $this->post_classes );
		$settings['template'] = 'post-flex';

		return $settings;
	}

	protected function render_posts() {
		$count  = 1;
		$layout = $this->settings['layout'] ?? '';

		while ( $this->query->have_posts() ) {
			$this->query->the_post();

			$this->layout_settings['post_type']            = get_post_type( get_the_ID() );
			$this->layout_settings['count']                = $count;
			$this->layout_settings['thumbnail_visibility'] = Fns::thumbnail_visibility( $this->settings, $count );
			$dynamic_classes                               = Fns::dynamic_classes( $layout, $count );

			echo '<article data-post-id="' . get_the_ID() . '" class="' . esc_attr( implode( ' ', get_post_class( "{$this->post_classes} {$dynamic_classes}" ) ) ) . '">';
			Fns::get_template( "elementor/post-flex/{$this->layout_settings['layout']}", $this->layout_settings, $this->is_pro_layout );
			echo '</article>';

			$count ++;
		}
	}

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
