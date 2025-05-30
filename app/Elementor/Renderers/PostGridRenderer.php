<?php

namespace RawAddons\Elementor\Renderers;

use RawAddons\Helper\Fns;

class PostGridRenderer {

	protected $data;
	protected $query;
	protected $post_classes;
	protected $send_data;
	protected $main_wrapper_class;
	protected $ajax_filter;
	protected $is_pro_layout;

	public function __construct( $data, $query, $ajax_filter ) {
		$this->data               = $data;
		$this->query              = $query;
		$this->ajax_filter        = $ajax_filter;
		$this->main_wrapper_class = $this->determine_main_wrapper_class();
		$this->post_classes       = $this->build_post_classes();
		$this->send_data          = Fns::post_layout_data( $data, $this->post_classes );
		$this->is_pro_layout      = ! in_array( $data['layout'], [ 'grid-1', 'hover-1', 'list-1' ] );
	}

	protected function determine_main_wrapper_class() {
		return ( ! \Elementor\Plugin::$instance->editor->is_edit_mode() && $this->data['masonry_layout'] )
			? 'rawadd-masonry-grid'
			: '';
	}

	protected function build_post_classes() {
		$common_class = 'raw-addons-post-card blog-post-card';
		$common_class .= $this->data['separate_meta_visibility'] ? ' is-above-meta' : ' no-above-meta';
		$common_class .= ( ! \Elementor\Plugin::$instance->editor->is_edit_mode() && $this->data['masonry_layout'] ) ? 'blog-post-card' : '';

		$cat_class = $this->data['different_cat_color'] ? 'cat-different-color' : '';

		return Fns::class_list( [
			"blog-post-card animate-up $cat_class",
			$common_class,
			Fns::layout_prefix( $this->data['layout'] ),
			Fns::grid_column( $this->data ),
		] );
	}

	public function render() {
		do_action( 'raw_addon_before_post_grid', $this->send_data );

		echo '<div class="rawadd-el-post-wrapper rawadd-post-ajax-filter blog-grid"';
		echo ' data-query=\'' . esc_attr( wp_json_encode( Fns::query_args( $this->data ) ) ) . '\'';
		echo ' data-settings=\'' . esc_attr( wp_json_encode( $this->send_data ) ) . '\'>';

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

		do_action( 'raw_addon_after_post_grid', $this->send_data );
	}

	protected function render_posts() {
		$count = 1;
		while ( $this->query->have_posts() ) {
			$this->query->the_post();
			$this->send_data['post_type']            = get_post_type( get_the_ID() );
			$this->send_data['count']                = $count;
			$this->send_data['thumbnail_visibility'] = Fns::thumbnail_visibility( $this->data, $count );
			echo '<article data-post-id="' . get_the_ID() . '" ' . get_post_class( $this->post_classes, '', false ) . '>';
			Fns::get_template( "elementor/post-grid/{$this->send_data['layout']}", $this->send_data, $this->is_pro_layout );
			echo '</article>';
			$count++;
		}
	}
}