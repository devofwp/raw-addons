<?php

namespace RawAddons\Elementor\Renderers;

defined( 'ABSPATH' ) || exit;

use Elementor\Plugin;
use RawAddons\Helper\Fns;
use RawAddons\Modules\AjaxFilter;
use RawAddons\Modules\PostQuery;

/**
 * Class PostGridRenderer
 *
 * Responsible for rendering the post grid layout, handling queries,
 * layout settings, AJAX filters, and markup.
 */
class PostGridRenderer {

	/**
	 * Settings for rendering the grid.
	 *
	 * @var array
	 */
	protected $settings;

	/**
	 * WP_Query instance used to retrieve posts.
	 *
	 * @var \WP_Query
	 */
	protected $query;

	/**
	 * CSS classes applied to each post item.
	 *
	 * @var array
	 */
	protected $post_classes;

	/**
	 * Layout-specific settings derived from the main settings.
	 *
	 * @var array
	 */
	protected $layout_settings;

	/**
	 * CSS class for the main grid wrapper.
	 *
	 * @var string
	 */
	protected $main_wrapper_class;

	/**
	 * AjaxFilter instance for handling filters and pagination.
	 *
	 * @var AjaxFilter
	 */
	protected $ajax_filter;

	/**
	 * Whether the layout is a Pro layout or not.
	 *
	 * @var bool
	 */
	protected $is_pro_layout;

	/**
	 * PostGridRenderer constructor.
	 *
	 * @param array $settings Settings for the grid rendering.
	 */
	public function __construct( $settings ) {
		$this->settings           = $this->fallback_layout( $settings );
		$this->query              = PostQuery::query( $this->settings );
		// One per widget, not the singleton: instance() kept the *first* post
		// widget's settings, so a second grid on the page lost its filter and
		// load-more settings.
		$this->ajax_filter        = new AjaxFilter( $settings );
		$this->main_wrapper_class = $this->main_wrapper_class();
		$this->post_classes       = $this->build_post_classes();
		$this->layout_settings    = Fns::post_layout_settings( $this->settings, $this->post_classes );
		$this->is_pro_layout      = ! in_array( $this->settings['layout'], [ 'grid-1', 'hover-1', 'list-1' ] );
	}

	/**
	 * Swap a Pro layout whose template is not available (Pro inactive or out of date)
	 * for the free layout of the same family, so the grid never renders empty cards.
	 *
	 * @param array $settings Widget settings.
	 *
	 * @return array
	 */
	private function fallback_layout( array $settings ) {
		$layout = isset( $settings['layout'] ) ? (string) $settings['layout'] : 'grid-1';
		$free   = [ 'grid-1', 'hover-1', 'list-1' ];

		if ( in_array( $layout, $free, true ) ) {
			return $settings;
		}

		if ( ! file_exists( Fns::locate_template( 'elementor/post-grid/' . $layout, '', '', true ) ) ) {
			$family             = strtok( $layout, '-' );
			$settings['layout'] = in_array( $family . '-1', $free, true ) ? $family . '-1' : 'grid-1';
		}

		return $settings;
	}


	/**
	 * Get the main wrapper class based on masonry layout and editor mode.
	 *
	 * @return string
	 */
	protected function main_wrapper_class() {
		return ( ! Plugin::$instance->editor->is_edit_mode() && $this->settings['masonry_layout'] ) ? 'raw-addons-masonry-grid' : '';
	}


	/**
	 * Build and return the list of CSS classes for each post.
	 *
	 * @return string
	 */
	protected function build_post_classes() {
		$cat_class     = $this->settings['different_cat_color'] ? 'cat-different-color' : '';
		$common_class  = 'raw-addons-post-card blog-post-card';
		$common_class .= $this->settings['separate_meta_visibility'] ? ' is-above-meta' : ' no-above-meta';
		$common_class .= ( ! Plugin::$instance->editor->is_edit_mode() && $this->settings['masonry_layout'] ) ? ' masonry-item' : " animate-up $cat_class";

		return Fns::class_list(
			[
				$common_class,
				Fns::layout_prefix( $this->settings['layout'] ),
				Fns::grid_column( $this->settings ),
			]
		);
	}


	/**
	 * Render the loop of post articles.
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

			echo '<article data-post-id="' . esc_attr( get_the_ID() ) . '" class="' . esc_attr( implode( ' ', get_post_class( $this->post_classes ) ) ) . '">';
			Fns::get_template( "elementor/post-grid/{$this->layout_settings['layout']}", $this->layout_settings, $this->is_pro_layout );
			echo '</article>';
			$count++;
		}
	}

	/**
	 * Render the full post grid including filters, posts, and loader.
	 *
	 * @return void
	 */
	public function render() {
		do_action( 'raw_addons_before_post_grid', $this->layout_settings ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Prefixed with raw_addons.

		$query_json    = wp_json_encode( (array) Fns::query_args( $this->settings ) );
		$settings_json = wp_json_encode( (array) $this->layout_settings );

		if ( false === $query_json ) {
			$query_json = '{}';
		}
		if ( false === $settings_json ) {
			$settings_json = '{}';
		}

		echo '<div class="rawadd-el-post-wrapper rawadd-post-ajax-filter raw-addons-post-ajax-filter blog-grid"';
		echo ' data-query="' . esc_attr( $query_json ) . '"';
		echo ' data-settings="' . esc_attr( $settings_json ) . '"';
		// The AJAX filter only accepts query/settings carrying this signature.
		echo ' data-signature="' . esc_attr( Fns::sign( $query_json . '|' . $settings_json ) ) . '">';
		$this->ajax_filter->ajax_filter();

		if ( $this->query->have_posts() ) {
			echo '<div class="raw-addons-article-main has-raw-addons-loader">';
			Fns::loader_spin();

			echo '<div class="row raw-addons-article-wrap ' . esc_attr( $this->main_wrapper_class ) . '">';
			$this->render_posts();
			echo '</div></div>';
		} else {
			echo '<p>' . esc_html__( 'No posts found', 'raw-addons' ) . '</p>';
		}

		wp_reset_postdata();
		$this->ajax_filter->load_more_group();
		echo '</div>';

		do_action( 'raw_addons_after_post_grid', $this->layout_settings ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Prefixed with raw_addons.
	}
}
