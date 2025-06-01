<?php

namespace RawAddons\Elementor\Renderers;

use Elementor\Plugin;
use RawAddons\Helper\Fns;
use RawAddons\Modules\AjaxFilter;

class PostGridRenderer {

	protected $settings;
	protected $query;
	protected $post_classes;
	protected $layout_settings;
	protected $main_wrapper_class;
	protected $ajax_filter;
	protected $is_pro_layout;

	public function __construct( $settings ) {
		$this->settings           = $settings;
		$this->query              = new \WP_Query( Fns::query_args( $this->settings ) );
		$this->ajax_filter        = AjaxFilter::instance( $settings );
		$this->main_wrapper_class = $this->main_wrapper_class();
		$this->post_classes       = $this->build_post_classes();
		$this->layout_settings    = Fns::post_layout_settings( $this->settings, $this->post_classes );
		$this->is_pro_layout      = ! in_array( $this->settings['layout'], [ 'grid-1', 'hover-1', 'list-1' ] );
	}

	protected function main_wrapper_class() {
		return ( ! Plugin::$instance->editor->is_edit_mode() && $this->settings['masonry_layout'] ) ? 'rawadd-masonry-grid' : '';
	}

	protected function build_post_classes() {
		$cat_class    = $this->settings['different_cat_color'] ? 'cat-different-color' : '';
		$common_class = 'raw-addons-post-card blog-post-card';
		$common_class .= $this->settings['separate_meta_visibility'] ? ' is-above-meta' : ' no-above-meta';
		$common_class .= ( ! Plugin::$instance->editor->is_edit_mode() && $this->settings['masonry_layout'] ) ? ' masonry-item' : " animate-up $cat_class";

		return Fns::class_list( [
			$common_class,
			Fns::layout_prefix( $this->settings['layout'] ),
			Fns::grid_column( $this->settings ),
		] );
	}

	protected function render_posts() {
		$count = 1;
		while ( $this->query->have_posts() ) {
			$this->query->the_post();
			$this->layout_settings['post_type']            = get_post_type( get_the_ID() );
			$this->layout_settings['count']                = $count;
			$this->layout_settings['thumbnail_visibility'] = Fns::thumbnail_visibility( $this->settings, $count );

			echo '<article data-post-id="' . get_the_ID() . '" class="' . esc_attr( implode( ' ', get_post_class( $this->post_classes ) ) ) . '">';
			Fns::get_template( "elementor/post-grid/{$this->layout_settings['layout']}", $this->layout_settings, $this->is_pro_layout );
			echo '</article>';
			$count ++;
		}
	}

	public function render() {
		do_action( 'raw_addon_before_post_grid', $this->layout_settings );

		echo '<div class="rawadd-el-post-wrapper rawadd-post-ajax-filter blog-grid"';
		echo ' data-query=\'' . esc_attr( wp_json_encode( Fns::query_args( $this->settings ) ) ) . '\'';
		echo ' data-settings=\'' . esc_attr( wp_json_encode( $this->layout_settings ) ) . '\'>';

		$this->ajax_filter->ajax_filter();

		if ( $this->query->have_posts() ) {
			echo '<div class="rawadd-article-main has-rawadd-loader">';
			Fns::loader_spin();

			echo '<div class="row rawadd-article-wrap ' . esc_attr( $this->main_wrapper_class ) . '">';
			$this->render_posts();
			echo '</div></div>';
		} else {
			echo '<p>' . esc_html__( "No posts found", "raw_addons" ) . '</p>';
		}

		wp_reset_postdata();
		$this->ajax_filter->load_more_group();
		echo '</div>';

		do_action( 'raw_addon_after_post_grid', $this->layout_settings );
	}
}