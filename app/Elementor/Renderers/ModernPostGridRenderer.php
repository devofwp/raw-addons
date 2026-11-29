<?php

namespace RawAddons\Elementor\Renderers;

defined( 'ABSPATH' ) || exit;

use Elementor\Plugin;
use RawAddons\Helper\Fns;
use RawAddons\Modules\AjaxFilter;
use RawAddons\Modules\PostQuery;

/**
 * ModernPostGridRenderer
 *
 * Renders the modern post-grid layouts (4–12 come from Raw Addons Pro). Mirrors PostGridRenderer
 * but uses its own template path, wrapper classes and post-class set
 * so the CSS in `_modern-post-grid.scss` never conflicts with the
 * legacy grid styles.
 */
class ModernPostGridRenderer {

	/**
	 * Layouts whose templates ship with this plugin. The rest live in Raw Addons Pro.
	 */
	const FREE_LAYOUTS = [ 'modern-1', 'modern-2', 'modern-3' ];

	/** @var array */
	protected $settings;

	/** @var \WP_Query */
	protected $query;

	/** @var string */
	protected $post_classes;

	/** @var array */
	protected $layout_settings;

	/** @var string */
	protected $main_wrapper_class;

	/** @var AjaxFilter */
	protected $ajax_filter;

	public function __construct( $settings ) {
		$this->settings           = self::fallback_layout( $settings );
		$this->query              = PostQuery::query( $this->settings );
		// One per widget, not the singleton: instance() kept the *first* post
		// widget's settings, so a second grid on the page lost its filter and
		// load-more settings.
		$this->ajax_filter        = new AjaxFilter( $settings );
		$this->main_wrapper_class = $this->main_wrapper_class();
		$this->post_classes       = $this->build_post_classes();
		$this->layout_settings    = Fns::post_layout_settings( $this->settings, $this->post_classes );
		// Override the template subfolder so this renderer pulls from
		// templates/elementor/modern-post-grid/{layout}.php
		$this->layout_settings['template'] = 'modern-post-grid';
	}

	/**
	 * A Pro layout saved on a page keeps rendering, as Modern 1, when Raw Addons Pro
	 * is inactive or too old to have the template.
	 *
	 * @param array $settings Widget settings.
	 *
	 * @return array
	 */
	public static function fallback_layout( array $settings ) {
		$layout = isset( $settings['layout'] ) ? (string) $settings['layout'] : 'modern-1';

		if ( ! self::is_pro_layout( $layout ) ) {
			return $settings;
		}

		$valid = (bool) preg_match( '/^modern-\d{1,2}$/', $layout );

		if ( ! $valid || ! file_exists( Fns::locate_template( 'elementor/modern-post-grid/' . $layout, '', '', true ) ) ) {
			$settings['layout'] = 'modern-1';
		}

		return $settings;
	}

	/**
	 * True for a layout whose template comes from Raw Addons Pro.
	 *
	 * @param string $layout Layout key.
	 *
	 * @return bool
	 */
	public static function is_pro_layout( $layout ) {
		return ! in_array( (string) $layout, self::FREE_LAYOUTS, true );
	}

	protected function main_wrapper_class() {
		$is_masonry = ! Plugin::$instance->editor->is_edit_mode() && ! empty( $this->settings['masonry_layout'] );

		return 'raw-addons-modern-grid' . ( $is_masonry ? ' raw-addons-masonry-grid' : '' );
	}

	protected function build_post_classes() {
		$is_masonry   = ! Plugin::$instance->editor->is_edit_mode() && ! empty( $this->settings['masonry_layout'] );
		$common_class = 'raw-addons-modern-card raw-addons-post-card blog-post-card';
		$common_class .= ! empty( $this->settings['separate_meta_visibility'] ) ? ' is-above-meta' : ' no-above-meta';
		$common_class .= $is_masonry ? ' masonry-item' : ' animate-up';

		return Fns::class_list(
			[
				$common_class,
				'blog-modern',
				$this->settings['layout'],
				Fns::grid_column( $this->settings ),
			]
		);
	}

	protected function render_posts() {
		$count = 1;
		while ( $this->query->have_posts() ) {
			$this->query->the_post();
			$this->layout_settings['post_type']            = get_post_type( get_the_ID() );
			$this->layout_settings['count']                = $count;
			$this->layout_settings['thumbnail_visibility'] = Fns::thumbnail_visibility( $this->settings, $count );

			echo '<article data-post-id="' . esc_attr( get_the_ID() ) . '" class="' . esc_attr( implode( ' ', get_post_class( $this->post_classes ) ) ) . '">';
			Fns::get_template(
				"elementor/modern-post-grid/{$this->layout_settings['layout']}",
				$this->layout_settings,
				self::is_pro_layout( $this->layout_settings['layout'] )
			);
			echo '</article>';
			$count++;
		}
	}

	public function render() {
		do_action( 'raw_addons_before_modern_post_grid', $this->layout_settings ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Prefixed with raw_addons.

		$query_json    = wp_json_encode( (array) Fns::query_args( $this->settings ) );
		$settings_json = wp_json_encode( (array) $this->layout_settings );

		if ( false === $query_json ) {
			$query_json = '{}';
		}
		if ( false === $settings_json ) {
			$settings_json = '{}';
		}

		echo '<div class="rawadd-el-modern-post-wrapper rawadd-el-post-wrapper rawadd-post-ajax-filter raw-addons-post-ajax-filter blog-grid"';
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

		do_action( 'raw_addons_after_modern_post_grid', $this->layout_settings ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Prefixed with raw_addons.
	}
}
