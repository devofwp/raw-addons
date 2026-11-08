<?php

namespace RawAddons\Modules;

defined( 'ABSPATH' ) || exit;

use RawAddons\Helper\Fns;

/**
 * PostMeta Class
 */
class PostMeta {

	/**
	 * Get Post Meta
	 *
	 * @param $args
	 *
	 * @return void
	 */
	public static function get_meta( $post_tyle = 'post', $args = [] ) {

		$default_args = [
			'general_meta'  => [], //Author, Date, View, Comment etc
			'taxonomy_meta' => [], //Category, tag and others taxonomy
			'meta_ordering' => [ 'author', 'date', 'taxonomy', 'comment', 'view', 'reading' ],
			'with_list'     => true,
			'with_icon'     => true,
			'class'         => '',
			'author_prefix' => '',
			'author_avatar' => true,
			'avatar_size'   => 30,
		];

		$args = wp_parse_args( $args, $default_args );

		$meta_ordering = ! empty( $args['meta_ordering'] ) ? $args['meta_ordering'] : $default_args['meta_ordering'];
		$taxonomy_meta = $args['taxonomy_meta'];
		$general_meta  = array_merge( $args['general_meta'], [ 'taxonomy' ] ); // Append 'taxonomy' to the general meta array to ensure it's included and positioned correctly during iteration.

//		$taxonomy_source = '';
//		foreach ( $taxonomy_meta as $tax ) {
//			$taxonomy_source .= self::posted_in( $tax );
//		}


		$comments_number = get_comments_number();
		/* translators: used comment as singular and plular */
		$comments_text = sprintf( _n( '%s Comment', '%s Comments', $comments_number, 'raw-addons' ), number_format_i18n( $comments_number ) );

		$_meta_data = [];
		$output     = '';

		$_meta_data['author'] = self::posted_by( $args['author_prefix'] );
		$_meta_data['date']   = self::posted_on();

//		if ( ! empty( $taxonomy_source ) ) {
//			$_meta_data['taxonomy'] = $taxonomy_source;
//		}

		$_meta_data['taxonomy'] = [];
		foreach ( $taxonomy_meta as $tax ) {
			$_meta_data['taxonomy'][ $tax ] = self::posted_in( $tax );
		}


//		if ( ! empty( $tag_source ) ) {
//			$_meta_data['tag'] = $tag_source;
//		}


		$_meta_data['comment'] = $comments_text;
		$_meta_data['view']    = Fns::post_views_count(); //Fns::post_view();
		$_meta_data['reading'] = Fns::reading_time_count( get_the_content(), true );


		$meta_list = array_keys( $_meta_data );

		if ( $args['with_list'] ) {
			$output .= '<div class="blog-post-meta ' . $args['class'] . '"><ul class="post-meta">';
		}

		foreach ( $meta_ordering as $key ) {
			if ( empty( $_meta_data[ $key ] ) ) {
				continue;
			}
			if ( ! in_array( $key, $general_meta ) ) {
				continue;
			}
			$meta  = $_meta_data[ $key ];
			$icons = self::get_icon( $key );
			if ( $args['author_avatar'] && 'author' === $key ) {
				$icons = get_avatar( get_the_author_meta( 'ID' ), $args['avatar_size'], '', esc_html__( 'Avatar Image', 'raw-addons' ) );
			}

			$output .= ( $args['with_list'] ) ? '<li class="' . $key . '">' : '';
			$output .= '<span class="meta-inner ' . $key . '">';
			if ( 'taxonomy' === $key ) {
				foreach ( $_meta_data['taxonomy'] as $taxKey => $taxHtml ) {
					$output .= $args['with_icon'] ? self::get_icon( $taxKey ) : null;
					$output .= $taxHtml;
				}
			} else {
				$output .= $args['with_icon'] ? $icons : null;
				$output .= $meta;
			}

			$output .= '</span>';
			$output .= ( $args['with_list'] ) ? '</li>' : '';
		}

		if ( $args['with_list'] ) {
			$output .= '</ul></div>';
		}

		Fns::html_all( $output );
	}

	/**
	 * Get Post Author
	 *
	 * @param $prefix
	 *
	 * @return string
	 */
	public static function posted_by( $prefix = '' ) {

		return sprintf(
		// Translators: %1$s is the prefix, %2$s is the author's byline.
			esc_html__( '%1$s %2$s', 'raw-addons' ),
			$prefix ? '<span class="prefix">' . $prefix . '</span>' : '',
			'<span class="byline"><a href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '" rel="author">' . esc_html( get_the_author() ) . '</a></span>'
		);
	}

	/**
	 * Prints HTML with meta information for the current post-date/time.
	 *
	 * @return string
	 */
	public static function posted_on() {
		$time_string = sprintf(
			'<time class="entry-date published updated" datetime="%1$s">%2$s</time>',
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() )
		);

		return sprintf( '<span class="posted-on">%s</span>', $time_string );
	}


	/*	public static function posted_in_old( $tax_id = 'category' ) {
			$tax = get_the_term_list( 0, $tax_id, '', self::list_item_separator(), '' );

			$meta_color = get_term_meta( $term->term_id, 'raw_addons_tax_color', true );

			if ( $tax && ! is_wp_error( $tax ) ) {
				return sprintf(
					'<span class="%s-links">%s</span>',
					$tax_id,
					$tax
				);
			}

			return '';
		}*/


	public static function posted_in( $taxonomy = 'category' ) {
		$post_id = get_the_ID();
		$terms   = get_the_terms( $post_id, $taxonomy );

		if ( is_wp_error( $terms ) ) {
			return $terms;
		}

		if ( empty( $terms ) ) {
			return false;
		}

		$links = [];

		foreach ( $terms as $term ) {
			// The pro plugin's term fields save under `rawadd_tax_color`; `raw_addons_tax_color` is the older key.
			$meta_color      = get_term_meta( $term->term_id, 'rawadd_tax_color', true ) ?: get_term_meta( $term->term_id, 'raw_addons_tax_color', true );
			$color_pref      = Fns::isColorDark( $meta_color ) ? 'dark-bg' : 'bright-bg';
			$meta_color_code = $meta_color ? '--raw-addons-cat-color:#' . ltrim( $meta_color, '#' ) : '';
			$has_bg          = $meta_color ? "has-bg $color_pref" : '';
			$link            = get_term_link( $term, $taxonomy );
			if ( is_wp_error( $link ) ) {
				return $link;
			}

			$links[] = '<a class="' . esc_attr( $term->slug . ' ' . $has_bg ) . '" style="' . esc_attr( $meta_color_code ) . '" href="' . esc_url( $link ) . '" rel="tag">' . $term->name . '</a>';

		}

		$before = "<span class='taxonomy-links {$taxonomy}'>";
		$after  = "</span>";
		$sep    = self::list_item_separator();

		return $before . implode( $sep, $links ) . $after;
	}

	/**
	 * List Itesm Separator
	 *
	 * @return string
	 */
	public static function list_item_separator() {
		/* translators: Used between list items, there is a space after the comma. */
		return sprintf(
			"<span class='%s'>%s</span>",
			'sp',
			__( ', ', 'raw-addons' )
		);
	}

	public static function get_icon( $icon ) {
		switch ( $icon ) {
			case 'author':
				return "<i class='icon-user'></i>";
			case 'date' :
				return "<i class='icon-calendar'></i>";
			case 'category' :
				return "<i class='icon-folder'></i>";
			case 'post_tag' :
				return "<i class='icon-tags'></i>";
			case 'view' :
				return "<i class='icon-eye'></i>";
			case 'reading' :
				return "<i class='icon-signal-alt'></i>";
			default:
				return "<i class='icon-folder-open'></i>";
		}

	}
}
