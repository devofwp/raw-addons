<?php

namespace RawAddons\Modules;

defined( 'ABSPATH' ) || exit;

/**
 * Pagination Class
 */
class Pagination {
	public static function pagination( $wp_query = null ) {
		if ( ! $wp_query ) {
			global $wp_query;
		}
		/** Stop execution if there's only 1 page */
		if ( $wp_query->max_num_pages <= 1 ) {
			return;
		}

		$paged = get_query_var( 'paged' ) ? absint( get_query_var( 'paged' ) ) : 1;
		$max   = intval( $wp_query->max_num_pages );

		/**    Add current page to the array */
		if ( $paged >= 1 ) {
			$links[] = $paged;
		}

		/**    Add the pages around the current page to the array */
		if ( $paged >= 3 ) {
			$links[] = $paged - 1;
			$links[] = $paged - 2;
		}

		if ( ( $paged + 2 ) <= $max ) {
			$links[] = $paged + 2;
			$links[] = $paged + 1;
		}
		echo '<div class="' . esc_attr( rawadd_option( 'raw_addons_blog_pagination_style' ) ) . '"><ul class="pagination-list d-flex flex-wrap align-items-center justify-content-center column-gap-8">' . "\n";

		$previous_text = "<i class='icon-arrow-left'></i>";
		$next_text     = "<i class='icon-arrow-right'></i>";
		/**    Previous Post Link */
		if ( get_previous_posts_link() ) {
			printf( '<li>%s</li>' . "\n", get_previous_posts_link( $previous_text ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core get_previous_posts_link() escapes the URL; label is static icon markup.
		}

		/**    Link to first page, plus ellipses if necessary */
		if ( ! in_array( 1, $links ) ) {
			printf( '<li%s><a href="%s">%s</a></li>' . "\n", 1 == $paged ? ' class="active"' : '', esc_url( get_pagenum_link( 1 ) ), '1' );

			if ( ! in_array( 2, $links ) ) {
				echo '<li>...</li>';
			}
		}

		/**    Link to current page, plus 2 pages in either direction if necessary */
		sort( $links );
		foreach ( (array) $links as $link ) {
			printf( '<li%s><a href="%s">%s</a></li>' . "\n", $paged == $link ? ' class="active"' : '', esc_url( get_pagenum_link( $link ) ), absint( $link ) );
		}

		/**    Link to last page, plus ellipses if necessary */
		if ( ! in_array( $max, $links ) ) {
			if ( ! in_array( $max - 1, $links ) ) {
				echo '<li>...</li>' . "\n";
			}

			printf( '<li%s><a href="%s">%s</a></li>' . "\n", $paged == $max ? ' class="active"' : '', esc_url( get_pagenum_link( $max ) ), absint( $max ) );
		}

		/**    Next Post Link */
		if ( get_next_posts_link() ) {
			printf( '<li>%s</li>' . "\n", get_next_posts_link( $next_text ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core get_next_posts_link() escapes the URL; label is static icon markup.
		}

		echo '</ul></div>' . "\n";
	}

}

