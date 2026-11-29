<?php

namespace RawAddons\Helper;

defined( 'ABSPATH' ) || exit;

use Elementor\Icons_Manager;
use RawAddons\Modules\PostMeta;
use RawAddons\Modules\PostQuery;
use RawAddons\Modules\QuickQuery;
use RawAddons\Modules\Svg;

class Fns {

	public static function doing_it_wrong( $function, $message, $version ) {
		// @codingStandardsIgnoreStart
		$message .= ' Backtrace: ' . wp_debug_backtrace_summary();
		_doing_it_wrong( $function, $message, $version );
	}

	/**
	 * @param        $template_name
	 * @param string $template_path
	 * @param string $default_path
	 *
	 * @return mixed|void
	 */
	/**
	 * Sign data printed into the page so an AJAX request can prove it was not edited.
	 *
	 * @param string $data Exact string that was printed.
	 *
	 * @return string
	 */
	public static function sign( $data ) {
		return wp_hash( 'raw_addons_signed|' . $data );
	}

	/**
	 * Check a signature made by self::sign().
	 *
	 * @param string $data
	 * @param string $signature
	 *
	 * @return bool
	 */
	public static function verify_signature( $data, $signature ) {
		return is_string( $data ) && is_string( $signature ) && '' !== $signature && hash_equals( self::sign( $data ), $signature );
	}

	public static function locate_template( $template_name, $template_path = '', $default_path = '', $pro_check = false ) {
		$template_name = $template_name . ".php";

		if ( ! $template_path ) {
			$template_path = $pro_check ? 'raw-addons-pro' : 'raw-addons';
		}

		if ( ! $default_path ) {
			// Pro templates only when Raw Addons Pro is active; otherwise fall back to ours instead of a fatal error.
			$base         = $pro_check && defined( 'RAW_ADDONS_PRO_BASE_DIR' ) ? RAW_ADDONS_PRO_BASE_DIR : RAW_ADDONS_BASE_DIR;
			$default_path = untrailingslashit( $base ) . '/templates/';
		}

		$template_files = trailingslashit( $template_path ) . $template_name;

		$template = locate_template( apply_filters( 'raw_addons_locate_template_files', $template_files, $template_name, $template_path, $default_path ) );

		if ( ! $template ) {
			$template = trailingslashit( $default_path ) . $template_name;
		}

		return apply_filters( 'raw_addons_locate_template', $template, $template_name );
	}

	/**
	 * Template Content
	 *
	 * @param string $template_name Template name.
	 * @param array $args Arguments. (default: array).
	 * @param string $template_path Template path. (default: '').
	 * @param string $default_path Default path. (default: '').
	 */
	public static function get_template( $template_name, $args = null, $pro_check = false, $template_path = '', $default_path = '' ) {
		// A template name never needs to leave the templates folder.
		if ( ! is_string( $template_name ) || false !== strpos( $template_name, '..' ) ) {
			return;
		}

		if ( ! empty( $args ) && is_array( $args ) ) {
			// Many templates read `$settings['key'] ?? …` rather than the extracted
			// variables; without this they silently render every setting as its fallback.
			$settings = $args;
			// EXTR_SKIP: $args must never overwrite $template_name, $template_path, $default_path or $pro_check.
			extract( $args, EXTR_SKIP ); // @codingStandardsIgnoreLine
		}

		$located = self::locate_template( $template_name, $template_path, $default_path, $pro_check );

		if ( ! file_exists( $located ) ) {
			// translators: %s template
			self::doing_it_wrong( __FUNCTION__, sprintf( __( '%s does not exist.', 'raw-addons' ), '<code>' . $located . '</code>' ), '1.0' );

			return;
		}

		// Allow 3rd party plugin filter template file from their plugin.
		$located = apply_filters( 'raw_addons_get_template', $located, $template_name, $args );

		do_action( 'raw_addons_before_template_part', $template_name, $located, $args );

		include $located;

		do_action( 'raw_addons_after_template_part', $template_name, $located, $args );
	}

	/**
	 * Get Asset URL
	 *
	 * @return string
	 */
	public static function get_assets_url( $path = null ) {
		return RAW_ADDONS_BASE_URL . 'assets/' . $path;
	}

	/**
	 * Class list
	 *
	 * @param $clsses
	 *
	 * @return string
	 */
	public static function class_list( $clsses ) {
		return trim( implode( ' ', $clsses ) );
	}

	/**
	 * Get all Post Type
	 *
	 * @return array
	 */
	public static function get_post_types( $exc = '' ) {
		$post_types = get_post_types(
			[
				'public' => true,
			],
			'objects'
		);
		$post_types = wp_list_pluck( $post_types, 'label', 'name' );

		$exclude = [
			'attachment',
			'revision',
			'nav_menu_item',
			'elementor_library',
			'raw_addons_builder',
			'e-landing-page',
			'elementor-raw_addons',
		];
		if ( $exc ) {
			$exclude = array_merge( $exclude, $exc );
		}

		foreach ( $exclude as $ex ) {
			unset( $post_types[ $ex ] );
		}

		return $post_types;
	}

	/**
	 * @param $post_type
	 *
	 * @return mixed|string
	 */
	public static function post_type_permission( $post_type ) {
		$post_type_object = get_post_type_object( $post_type );

		if ( ! $post_type_object ) {
			return 'post';
		}

		if ( $post_type_object->public ) {
			return $post_type;
		}

		if ( is_user_logged_in() ) {
			$user          = wp_get_current_user();
			$roles         = (array) $user->roles;
			$allowed_roles = [ 'administrator', 'editor', 'author', 'contributor' ];

			if ( array_intersect( $roles, $allowed_roles ) ) {
				return $post_type;
			}
		}

		return 'post';
	}

	/**
	 * Check post type permission
	 *
	 * @param $post_types
	 * @param $is_guten
	 *
	 * @return array|string
	 */
	public static function post_types_permission( $post_types ) {
		$final_post_type = [];
		foreach ( $post_types as $post_type ) {
			$post_type_object = get_post_type_object( $post_type );

			if ( ! $post_type_object ) {
				return 'post';
			}

			if ( $post_type_object->public ) {
				$final_post_type[] = $post_type;
				continue;
			}

			if ( is_user_logged_in() ) {
				$user          = wp_get_current_user();
				$roles         = (array) $user->roles;
				$allowed_roles = [ 'administrator', 'editor', 'author', 'contributor' ];

				if ( array_intersect( $roles, $allowed_roles ) ) {
					$final_post_type[] = $post_type;
				}
			}
		}

		return $final_post_type;
	}

	/**
	 * Get Nav menu list
	 *
	 * @return array
	 */
	public static function nav_menu_list() {
		$nav_menus     = wp_get_nav_menus();
		$nav_list      = [];
		$nav_list['0'] = __( 'Select A Menu', 'raw-addons' );
		foreach ( (array) $nav_menus as $_nav_menu ) {
			$nav_list[ $_nav_menu->term_id ] = $_nav_menu->name;
		}

		return $nav_list;
	}

	/**
	 * Render Elementor Link
	 *
	 * @param $link
	 * @param $context
	 *
	 * @return void
	 */
	public static function el_link( $link, $context = 'start', $class = 'raw-addons-link', $empty_check = false ) {
		if ( $empty_check && empty( $link['url'] ) ) {
			return;
		}

		$target   = $link['is_external'] ? '_blank' : '_self';
		$nofollow = $link['nofollow'] ? "nofollow" : '';

		if ( 'start' === $context ) {
			printf(
				'<a href="%s" class="%s" target="%s" rel="%s">',
				! empty( $link['url'] ) ? esc_url( $link['url'] ) : '#',
				esc_attr( $class ),
				esc_attr( $target ),
				esc_attr( $nofollow )
			);
		}

		if ( 'end' === $context ) {
			echo '</a>';
		}
	}

	/**
	 * Link Attribute
	 *
	 * @param $link
	 *
	 * @return void
	 */
	public static function link_button( $link, $title, $class = '' ) {
		if ( ! empty( $link['url'] ) ) {
			$attr = "href={$link['url']}";
			$attr .= ! empty( $link['is_external'] ) ? " target=_blank" : '';
			$attr .= ! empty( $link['nofollow'] ) ? " rel=nofollow" : '';
			$attr .= $class ? " class={$class}" : '';

			printf( "<a %s>%s</a>", $attr, $title );
		} else {
			self::html( $title );
		}
	}

	/**
	 * Link Attribute
	 *
	 * @param $link
	 *
	 * @return string
	 */

	public static function link_attr( $link, $echo = true ) {
		if ( empty( $link['url'] ) ) {
			return '';
		}

		$attr = "href={$link['url']}";
		$attr .= ! empty( $link['is_external'] ) ? " target=_blank" : '';
		$attr .= ! empty( $link['nofollow'] ) ? " rel=nofollow" : '';
		if ( ! $echo ) {
			return esc_attr( $attr );
		}
		echo esc_attr( $attr );
	}

	/**
	 * Allow HTML Tag
	 *
	 * @param $content
	 * @param $tag
	 * @param $class
	 *
	 * @return void
	 */
	public static function allow_html_tag( $content, $tag = 'h2', $class = '', $link = null ) {
		if ( ! $content ) {
			return;
		}

		$allowed_tags = apply_filters( 'raw_addons_allowed_html_headings_tag', [
			'h1',
			'h2',
			'h3',
			'h4',
			'h5',
			'h6',
			'p',
			'div',
		] );

		$title_tag = in_array( strtolower( $tag ), $allowed_tags, true ) ? $tag : 'div';

		if ( null !== $link ) {
			printf(
				'<%1$s class="%2$s"><a %3$s>%4$s</a></%5$s>',
				esc_attr( $title_tag ),
				esc_attr( $class ),
				self::link_attr( $link, false ),
				self::html( $content, 'plain', false ),
				esc_attr( $title_tag )
			);
		} else {
			printf(
				'<%s class="%s">%s</%s>',
				esc_attr( $title_tag ),
				esc_attr( $class ),
				self::html( $content, 'plain', false ),
				esc_attr( $title_tag )
			);
		}
	}

	/**
	 * Post title with allowed tag
	 *
	 * @param $title_tag
	 * @param $class
	 *
	 * @return void
	 */
	public static function print_title_with_tag( $title_tag, $content = '', $class = 'post-title default-max-width' ) {
		$title = sprintf( "<a href='%s'>%s</a>", get_permalink(), get_the_title() );
		Fns::allow_html_tag( $title, $title_tag, 'post-title default-max-width' );
	}

	/**
	 * Label change with language dir
	 *
	 * @param $rtl_label
	 * @param $rtr_label
	 *
	 * @return mixed
	 */
	public static function label_rtl( $rtl_label, $rtr_label ) {
		return is_rtl() ? $rtl_label : $rtr_label;
	}

	/**
	 * Elementor Animation List
	 *
	 * @return array
	 */
	public static function el_animation() {
		return [
			""                       => __( "None", "raw-addons-core" ),
			'toptobottom'            => __( 'Top to Bottom', 'raw-addons' ),
			'bottomtotop'            => __( 'Bottom to Top', 'raw-addons' ),
			'lefttoright'            => __( 'Left to Right', 'raw-addons' ),
			'righttoleft'            => __( 'Right to Left', 'raw-addons' ),
			"grow"                   => __( "Grow", "raw-addons-core" ),
			"shrink"                 => __( "Shrink", "raw-addons-core" ),
			"pulse"                  => __( "Pulse", "raw-addons-core" ),
			"pulse-grow"             => __( "Pulse Grow", "raw-addons-core" ),
			"pulse-shrink"           => __( "Pulse Shrink", "raw-addons-core" ),
			"push"                   => __( "Push", "raw-addons-core" ),
			"pop"                    => __( "Pop", "raw-addons-core" ),
			"bounce-in"              => __( "Bounce In", "raw-addons-core" ),
			"bounce-out"             => __( "Bounce Out", "raw-addons-core" ),
			"rotate"                 => __( "Rotate", "raw-addons-core" ),
			"grow-rotate"            => __( "Grow Rotate", "raw-addons-core" ),
			"float"                  => __( "Float", "raw-addons-core" ),
			"sink"                   => __( "Sink", "raw-addons-core" ),
			"bob"                    => __( "Bob", "raw-addons-core" ),
			"hang"                   => __( "Hang", "raw-addons-core" ),
			"skew"                   => __( "Skew", "raw-addons-core" ),
			"skew-forward"           => __( "Skew Forward", "raw-addons-core" ),
			"skew-backward"          => __( "Skew Backward", "raw-addons-core" ),
			"wobble-vertical"        => __( "Wobble Vertical", "raw-addons-core" ),
			"wobble-horizontal"      => __( "Wobble Horizontal", "raw-addons-core" ),
			"wobble-to-bottom-right" => __( "Wobble To Bottom Right", "raw-addons-core" ),
			"wobble-to-top-right"    => __( "Wobble To Top Right", "raw-addons-core" ),
			"wobble-top"             => __( "Wobble Top", "raw-addons-core" ),
			"wobble-bottom"          => __( "Wobble Bottom", "raw-addons-core" ),
			"wobble-skew"            => __( "Wobble Skew", "raw-addons-core" ),
			"buzz"                   => __( "Buzz", "raw-addons-core" ),
			"buzz-out"               => __( "Buzz Out", "raw-addons-core" ),
		];
	}

	/**
	 * Grid Columns
	 *
	 * @return mixed|null
	 */
	public static function column_list() {
		$columns = [
			''   => __( '-Select-', 'raw-addons' ),
			'2'  => __( '6 Columns', 'raw-addons' ),
			'20' => __( '5 Columns', 'raw-addons' ),
			'3'  => __( '4 Columns', 'raw-addons' ),
			'4'  => __( '3 Columns', 'raw-addons' ),
			'6'  => __( '2 Columns', 'raw-addons' ),
			'12' => __( '1 Columns', 'raw-addons' ),
		];

		return apply_filters( 'raw_addons_gird_columns', $columns );
	}

	/**
	 * Grid Columns
	 *
	 * @return mixed|null
	 */
	public static function slider_list() {
		$columns = [
			''   => __( '--Select--', 'raw-addons' ),
			'1'  => __( '1 Columns', 'raw-addons' ),
			'2'  => __( '2 Columns', 'raw-addons' ),
			'3'  => __( '3 Columns', 'raw-addons' ),
			'4'  => __( '4 Columns', 'raw-addons' ),
			'5'  => __( '5 Columns', 'raw-addons' ),
			'6'  => __( '6 Columns', 'raw-addons' ),
			'7'  => __( '7 Columns', 'raw-addons' ),
			'8'  => __( '8 Columns', 'raw-addons' ),
			'9'  => __( '9 Columns', 'raw-addons' ),
			'10' => __( '10 Columns', 'raw-addons' ),
		];

		return apply_filters( 'raw_addons_slider_columns', $columns );
	}

	/**
	 * Grid Column
	 *
	 * @param $data
	 *
	 * @return string
	 */
	public static function grid_column( $data ) {
		$default = [ '4', '6', '12' ];

		// list-1/2/3: post grid layouts; list/list-2: Projects layouts.
		if ( in_array( $data['layout'] ?? '', [ 'list', 'list-1', 'list-2', 'list-3' ], true ) ) {
			$default = [ '12', '12', '12' ];
		}

		$grid_column_lg = ! empty( $data['grid_column'] ) ? $data['grid_column'] : $default[0];
		$grid_column_md = ! empty( $data['grid_column_tablet'] ) ? $data['grid_column_tablet'] : $default[1];
		$grid_column_sm = ! empty( $data['grid_column_mobile'] ) ? $data['grid_column_mobile'] : $default[2];

		return "col-lg-$grid_column_lg col-md-$grid_column_md col-sm-$grid_column_sm col-$grid_column_sm";
	}

	/**
	 * Make layout depended on class for css
	 *
	 * @param $layout
	 * @param $prefix
	 *
	 * @return string
	 */
	public static function layout_prefix( $layout, $prefix = 'blog' ) {
		$parts = explode( '-', $layout );

		return $prefix . '-' . $parts[0];
	}

	/**
	 * Get Slack Arguments
	 *
	 * @param $args
	 *
	 * @return array
	 */
	public static function swiper_args( $data, $uid ) {
		$default = [ '4', '2', '1' ];

		$slider_column_lg = absint( ! empty( $data['slider_column'] ) ? $data['slider_column'] : $default[0] );
		$slider_column_md = absint( ! empty( $data['slider_column_tablet'] ) ? $data['slider_column_tablet'] : $default[1] );
		$slider_column_sm = absint( ! empty( $data['slider_column_mobile'] ) ? $data['slider_column_mobile'] : $default[2] );

		if ( $data['v_direction'] === 'yes' ) {
			$slider_column_lg = $slider_column_md = $slider_column_sm = 1;
		}
		$swiper_options = [
			'slidesPerView'  => $slider_column_lg,
			'spaceBetween'   => $data['spaceBetween'] ?? 30,
			'speed'          => $data['speed'] ?? 300,
			'grabCursor'     => $data['grabCursor'] === 'yes',
			'loop'           => $data['loop'] === 'yes',
			'allowTouchMove' => $data['allowTouchMove'] === 'yes',
			'autoHeight'     => $data['autoHeight'] === 'yes',
			'lazy'           => $data['lazy'] === 'yes',
			'observer'       => true,
			'observeParents' => true,

			// Breakpoints
			'breakpoints'    => [
				0    => [
					'slidesPerView'  => $slider_column_sm,
					'slidesPerGroup' => $data['slidesPerGroup'] === 'yes' ? $slider_column_sm : 1,
				],
				768  => [
					'slidesPerView'  => $slider_column_md,
					'slidesPerGroup' => $data['slidesPerGroup'] === 'yes' ? $slider_column_md : 1,
				],
				1200 => [
					'slidesPerView'  => $slider_column_lg,
					'slidesPerGroup' => $data['slidesPerGroup'] === 'yes' ? $slider_column_lg : 1,
				],
			],
		];

		if ( 'yes' === $data['v_direction'] ) {
			$swiper_options['direction'] = 'vertical';
		}

		if ( 'yes' === $data['pagination'] ) {
			$swiper_options['pagination'] = [
				'el'             => '.swiper-pagination',
				'clickable'      => true,
				'dynamicBullets' => $data['dynamic_dots'] === 'yes',
			];
		}

		if ( 'yes' === $data['navigation'] ) {
			$swiper_options['navigation'] = [
				'nextEl' => '.swiper-button-next-' . $uid,
				'prevEl' => '.swiper-button-prev-' . $uid,
			];
		}
		if ( 'yes' === $data['scrollbar'] ) {
			$swiper_options['scrollbar'] = [
				'el'        => '.swiper-scrollbar',
				'draggable' => true,
			];
		}

		return apply_filters( 'raw_addons_swiper_args', $swiper_options );
	}

	/**
	 * Get Slick Arguments
	 *
	 * @param $args
	 *
	 * @return array
	 */
	public static function slick_args( $data ) {

		$default = [ '3', '2', '1' ];

		if ( in_array( $data['layout'], [ 'list-1', 'list-2', 'list-3' ] ) ) {
			$default = [ '2', '2', '1' ];
		}

		$slider_column_lg = absint( ! empty( $data['slider_column'] ) ? $data['slider_column'] : $default[0] );
		$slider_column_md = absint( ! empty( $data['slider_column_tablet'] ) ? $data['slider_column_tablet'] : $default[1] );
		$slider_column_sm = absint( ! empty( $data['slider_column_mobile'] ) ? $data['slider_column_mobile'] : $default[2] );

		$is_fade = (bool) $data['fade'];

		if ( $is_fade ) {
			$slider_column_lg = $slider_column_md = $slider_column_sm = 1;
		}

		return [
			'dots'           => (bool) $data['dots'],
			'arrows'         => false, //We have custom arrows
			'fade'           => $is_fade,
			'autoplay'       => (bool) $data['autoplay'],
			'adaptiveHeight' => (bool) $data['adaptiveHeight'],
			'infinite'       => (bool) $data['infinite'],
			'draggable'      => (bool) $data['draggable'],
			'rtl'            => is_rtl(),
			'speed'          => absint( $data['speed'] ),
			'autoplaySpeed'  => absint( $data['autoplaySpeed'] ),
			'slidesToShow'   => $slider_column_lg,
			'slidesToScroll' => $slider_column_lg,
			'cssEase'        => 'cubic-bezier(0.7, 0, 0.3, 1)',
			'touchThreshold' => 100,
			'responsive'     => [
				[
					'breakpoint' => 1240,
					'settings'   => [
						'slidesToShow'   => $slider_column_md,
						'slidesToScroll' => $slider_column_md,
						'infinite'       => true,
					],
				],
				[
					'breakpoint' => 768,
					'settings'   => [
						'slidesToShow'   => $slider_column_sm,
						'slidesToScroll' => $slider_column_sm,
					],
				],
				[
					'breakpoint' => 480,
					'settings'   => [
						'slidesToShow'   => $slider_column_sm,
						'slidesToScroll' => $slider_column_sm,
					],
				],
			],
		];
	}

	/**
	 * Post Query Arguments
	 *
	 * @param $data
	 * TODO: Should remove later......
	 *
	 * @return array
	 */
	public static function query_args( $data ) {
		if ( ! empty( $data['multi_post_type'] ) && 'on' === $data['multi_post_type'] ) {
			$_post_types = ! empty( $data['post_types'] ) ? Fns::array_sanitize( $data['post_types'] ) : [ 'post' ];
			$post_type   = self::post_types_permission( $_post_types );
		} else {
			$raw_post_type = $data['post_type'] ?? 'post';
			if ( is_array( $raw_post_type ) ) {
				$raw_post_type = reset( $raw_post_type ) ?: 'post';
			}
			$_post_type = ! empty( $raw_post_type ) ? esc_html( (string) $raw_post_type ) : 'post';
			$post_type  = Fns::post_type_permission( $_post_type );
		}

		$args = [
			'post_type'           => $post_type,
			'ignore_sticky_posts' => 1,
			'post_status'         => 'publish',
		];

		if ( $data['post_limit'] ) {
			$args['posts_per_page'] = $data['post_limit'];
		} else {
			if ( $data['layout'] === 'flex-1' ) {
				$args['posts_per_page'] = 5;
			}
		}

		$tax_clauses = PostQuery::tax_query_clauses( $data );
		if ( $tax_clauses ) {
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			$args['tax_query'] = array_merge( [ 'relation' => $data['tax_relation'] ?? 'OR' ], $tax_clauses );
		}

		if ( ! empty( $data['tags'] ) ) {
			$args['tag_slug__in'] = $data['tags'];
		}

		if ( ! empty ( $data['orderby'] ) ) {
			$args['orderby'] = $data['orderby'];
		}

		if ( ! empty( $data['order'] ) ) {
			$args['order'] = $data['order'];
		}

		$meta_key = self::orderby_meta_key( $data );
		if ( $meta_key ) {
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			$args['meta_key'] = $meta_key;
		}

		if ( ! empty( $data['post_id'] ) ) {
			$args['post__in'] = $data['post_id'];
		}

		if ( ! empty( $data['exclude'] ) ) {
			$args['post__not_in'] = $data['exclude'];
		}

		if ( ! empty( $data['offset'] ) ) {
			$args['offset'] = $data['offset'];
		}

		if ( ! empty( $data['date_range'] ) && is_string( $data['date_range'] ) ) {
			if ( strpos( $data['date_range'], 'to' ) ) {
				$date_range         = explode( 'to', esc_html( $data['date_range'] ) );
				$args['date_query'] = [
					[
						'after'     => trim( $date_range[0] ),
						'before'    => trim( $date_range[1] ),
						'inclusive' => true,
					],
				];
			}
		}

		// Not every caller registers these controls (News Ticker has neither) —
		// reading them unguarded printed two PHP warnings into the page.
		if ( ! empty( $data['quick_query'] ) ) {
			$args = QuickQuery::apply_quick_query( $data['quick_query'], $args );
		}

		if ( ! empty( $data['author'] ) ) {
			$args['author__in'] = array_map( 'intval', $data['author'] );
		}

		return $args;
	}

	/**
	 * Meta key for "Order by: Meta value / Meta value number".
	 *
	 * WP_Query needs a meta_key to sort by a meta value; without one it ignores the order.
	 *
	 * @param array $data Widget settings.
	 *
	 * @return string Sanitized meta key, or '' when the order does not use one.
	 */
	public static function orderby_meta_key( $data ) {
		if ( ! in_array( $data['orderby'] ?? '', [ 'meta_value', 'meta_value_num' ], true ) || empty( $data['orderby_meta_key'] ) || ! is_string( $data['orderby_meta_key'] ) ) {
			return '';
		}

		return sanitize_text_field( wp_unslash( $data['orderby_meta_key'] ) );
	}

	public static function raw_addons_get_users() {
		$users = [];
		$u     = get_users( apply_filters( 'raw_addons_author_query_args', [] ) );

		if ( ! empty( $u ) ) {
			foreach ( $u as $user ) {
				$users[ $user->ID ] = $user->display_name;
			}
		}

		return $users;
	}


	/**
	 * Get Excluded Taxonomy
	 *
	 * @return string[]
	 */
	public static function get_excluded_taxonomy() {
		return [
			'post_format',
			'nav_menu',
			'link_category',
			'wp_theme',
			'elementor_library_type',
			'elementor_library_type',
			'elementor_library_category',
			'product_visibility',
			'product_shipping_class',
		];
	}

	/**
	 * Get CPT category
	 *
	 * @param $cat
	 *
	 * @return array
	 */
	public static function tpg_get_categories_by_id( $cat = 'category' ) {
		$terms = get_terms(
			[
				'taxonomy'   => $cat,
				'hide_empty' => true,
			]
		);

		$options = [];
		if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				$options[ $term->term_id ] = $term->name;
			}
		}

		return $options;
	}

	/**
	 * Get posts list by post type
	 *
	 * @param $post_type
	 *
	 * @return array
	 */
	public static function posts_list( $post_type = 'post' ) {
		$posts = get_posts( [
			'numberposts' => - 1,
			'post_type'   => $post_type,
		] );

		$categories = [];
		foreach ( $posts as $pn_cat ) {
			$categories[ $pn_cat->ID ] = get_the_title( $pn_cat->ID );
		}

		return $categories;
	}

	/**
	 * Get Taxonomies Lists
	 *
	 * @param $taxonomy
	 *
	 * @return array
	 */
	public static function taxonomies_list( $taxonomy = 'category' ) {
		$categories = get_categories( [
			'taxonomy' => $taxonomy,
		] );

		$category_dropdown = [];
		if ( ! empty( $categories ) ) {
			foreach ( $categories as $category ) {
				$category_dropdown[ $category->term_id ] = $category->name;
			}
		}

		return $category_dropdown;
	}

	/**
	 * Get All Image Sizes
	 *
	 * @return array
	 */
	public static function image_size_lists() {
		global $_wp_additional_image_sizes;
		$image_sizes = [
			''          => __( '--Select--', 'raw-addons' ),
			'full'      => __( 'Full', 'raw-addons' ),
			'large'     => __( 'Large', 'raw-addons' ),
			'medium'    => __( 'Medium', 'raw-addons' ),
			'thumbnail' => __( 'Thumbnail', 'raw-addons' ),
		];
		if ( ! empty( $_wp_additional_image_sizes ) ) {
			foreach ( $_wp_additional_image_sizes as $index => $item ) {
				$image_sizes[ $index ] = __( ucwords( $index . ' - ' . $item['width'] . 'x' . $item['height'] ), 'raw-addons' );
			}
		}

		return $image_sizes;
	}

	/**
	 * Flex post dynamic classes
	 *
	 * @param $layout
	 * @param $count
	 *
	 * @return string
	 */
	public static function dynamic_classes( $layout, $count ) {
		switch ( $layout ) {
			case 'flex-1':
			case 'flex-12':
				$classes = $count === 1 ? 'has-big-image' : '';
				break;
			case 'flex-2':
				$classes = $count === 1 ? 'has-big-image is-overlay-layout' : '';
				$classes .= in_array( $count, [ 2, 3, 4 ] ) ? 'flex-list-layout' : '';
				break;
			case 'flex-3':
				$classes = $count === 1 ? 'has-big-image' : '';
				$classes .= in_array( $count, [ 2, 3, 4, 5, 6, 7 ] ) ? 'flex-list-layout' : '';
				break;
			case 'flex-4':
			case 'flex-5':
			case 'flex-6':
				$classes = $count === 1 ? 'has-big-image is-overlay-layout' : 'flex-list-layout';
				break;
			case 'flex-7':
				$classes = $count === 1 ? 'has-big-image' : '';
				$classes .= in_array( $count, [ 1, 2, 3, 4, 5 ] ) ? ' is-overlay-layout' : '';
				break;

			case 'flex-14':
				$classes = $count === 1 ? 'has-big-image' : '';
				$classes .= in_array( $count, [ 1, 2, 3, 4 ] ) ? ' is-overlay-layout' : '';
				break;
			case 'flex-8':
				$classes = $count === 1 ? 'has-big-image' : '';
				$classes .= in_array( $count, [ 1, 2, 3 ] ) ? ' is-overlay-layout' : '';
				break;
			case 'flex-9':
			case 'flex-10':
				$classes = $count === 1 ? 'has-big-image' : '';
				$classes .= in_array( $count, [ 1, 2, 3, 4 ] ) ? ' is-overlay-layout' : '';
				break;
			case 'flex-11':
				$classes = $count === 1 ? 'has-big-image' : '';
				$classes .= ' flex-list-layout';
				break;
			case 'flex-13':
				$classes = $count === 1 ? 'has-big-image' : '';
				$classes .= in_array( $count, [ 1, 2, 3, 4, 5, 6, 7 ] ) ? ' is-overlay-layout' : '';
				break;
			default:
				$classes = '';
				break;
		}

		return ' ' . $classes;
	}

	public static function loader_spin() {
		echo '<div class="raw-addons-loader"><div></div><div></div></div>';
	}

	public static function html_all( $html, $all_html = false, $echo = true ) {
		if ( ! $html ) {
			return;
		}

		$html   = stripslashes_deep( $html );
		$output = $all_html ? $html : wp_kses_post( $html );

		if ( $echo ) {
			echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		} else {
			return $output;
		}
	}

	public static function html_old( $html, $context = '', $echo = true ) {
		if ( 'plain' === $context ) {
			$tags = [
				'a'    => [ 'href' => [] ],
				'b'    => [],
				'span' => [ 'class' => [] ],
				'p'    => [ 'class' => [] ],
			];
		} elseif ( 'social' === $context ) {
			$tags = [
				'a' => [ 'href' => [] ],
				'b' => [],
			];
		} elseif ( 'allow_link' === $context ) {
			$tags = [
				'a'   => [
					'class'  => [],
					'href'   => [],
					'rel'    => [],
					'title'  => [],
					'target' => [],
				],
				'img' => [
					'alt'    => [],
					'class'  => [],
					'height' => [],
					'src'    => [],
					'srcset' => [],
					'width'  => [],
				],
				'b'   => [],
			];
		} elseif ( 'allow_title' === $context ) {
			$tags = [
				'a'      => [
					'class'  => [],
					'href'   => [],
					'rel'    => [],
					'title'  => [],
					'target' => [],
				],
				'br'     => [],
				'p'      => [],
				'span'   => [
					'class' => [],
					'style' => [],
				],
				'img'    => [
					'alt'    => [],
					'class'  => [],
					'height' => [],
					'src'    => [],
					'srcset' => [],
					'width'  => [],
				],
				'b'      => [],
				'strong' => [],
			];
		} else {
			$tags = [
				'a'          => [
					'class'  => [],
					'href'   => [],
					'rel'    => [],
					'title'  => [],
					'target' => [],
				],
				'abbr'       => [
					'title' => [],
				],
				'b'          => [],
				'br'         => [],
				'sub'        => [],
				'blockquote' => [
					'cite' => [],
				],
				'cite'       => [
					'title' => [],
				],
				'code'       => [],
				'del'        => [
					'datetime' => [],
					'title'    => [],
				],
				'dd'         => [],
				'div'        => [
					'class' => [],
					'title' => [],
					'style' => [],
					'id'    => [],
				],
				'dl'         => [],
				'dt'         => [],
				'em'         => [],
				'h1'         => [
					'class' => [],
					'title' => [],
					'style' => [],
					'id'    => [],
				],
				'h2'         => [
					'class' => [],
					'title' => [],
					'style' => [],
					'id'    => [],
				],
				'h3'         => [
					'class' => [],
					'title' => [],
					'style' => [],
					'id'    => [],
				],
				'h4'         => [
					'class' => [],
					'title' => [],
					'style' => [],
					'id'    => [],
				],
				'h5'         => [
					'class' => [],
					'title' => [],
					'style' => [],
					'id'    => [],
				],
				'h6'         => [
					'class' => [],
					'title' => [],
					'style' => [],
					'id'    => [],
				],
				'i'          => [
					'class' => [],
				],
				'img'        => [
					'alt'    => [],
					'class'  => [],
					'height' => [],
					'src'    => [],
					'srcset' => [],
					'width'  => [],
				],
				'li'         => [
					'class' => [],
				],
				'ol'         => [
					'class' => [],
				],
				'p'          => [
					'class' => [],
				],
				'q'          => [
					'cite'  => [],
					'title' => [],
				],
				'span'       => [
					'class' => [],
					'title' => [],
					'style' => [],
				],
				'strike'     => [],
				'strong'     => [],
				'ul'         => [
					'class' => [],
				],
				'iframe'     => [
					'class'                 => [],
					'id'                    => [],
					'name'                  => [],
					'src'                   => [],
					'title'                 => [],
					'frameBorder'           => [],
					'width'                 => [],
					'height'                => [],
					'scrolling'             => [],
					'allowvr'               => [],
					'allow'                 => [],
					'allowFullScreen'       => [],
					'webkitallowfullscreen' => [],
					'mozallowfullscreen'    => [],
					'loading'               => [],
				],
			];
		}
		if ( $echo ) {
			echo wp_kses( $html, $tags );
		} else {
			return wp_kses( $html, $tags );
		}
	}

	/**
	 * Print HTML with wp_kses
	 *
	 * @param $html
	 * @param $context
	 * @param $echo
	 *
	 * @return string|void
	 */
	public static function html( $html, $context = 'plain', $echo = true ) {
		// Define reusable tag configurations
		$base_tags = [
			'a'      => [ 'href' => [], 'class' => [], 'rel' => [], 'title' => [], 'target' => [] ],
			'b'      => [],
			'img'    => [ 'src' => [], 'alt' => [], 'class' => [], 'width' => [], 'height' => [], 'srcset' => [] ],
			'p'      => [ 'class' => [] ],
			'span'   => [ 'class' => [], 'style' => [], 'title' => [] ],
			'strong' => [],
			'br'     => [],
		];

		// Context-specific tag adjustments
		$tags_by_context = [
			'plain'   => $base_tags,
			'link'    => [ 'a' => $base_tags['a'] ],
			'image'   => [ 'img' => $base_tags['img'] ],
			'title'   => $base_tags,
			'default' => array_merge( $base_tags, [
				'abbr'       => [ 'title' => [] ],
				'blockquote' => [ 'cite' => [] ],
				'code'       => [],
				'del'        => [ 'datetime' => [], 'title' => [] ],
				'div'        => [ 'class' => [], 'style' => [], 'title' => [], 'id' => [] ],
				'h1'         => [ 'class' => [], 'style' => [], 'title' => [], 'id' => [] ],
				'h2'         => [ 'class' => [], 'style' => [], 'title' => [], 'id' => [] ],
				'h3'         => [ 'class' => [], 'style' => [], 'title' => [], 'id' => [] ],
				'h4'         => [ 'class' => [], 'style' => [], 'title' => [], 'id' => [] ],
				'h5'         => [ 'class' => [], 'style' => [], 'title' => [], 'id' => [] ],
				'h6'         => [ 'class' => [], 'style' => [], 'title' => [], 'id' => [] ],
				'i'          => [ 'class' => [] ],
				'li'         => [ 'class' => [] ],
				'ol'         => [ 'class' => [] ],
				'ul'         => [ 'class' => [] ],
				'iframe'     => [
					'class'                 => [],
					'id'                    => [],
					'name'                  => [],
					'src'                   => [],
					'title'                 => [],
					'frameBorder'           => [],
					'width'                 => [],
					'height'                => [],
					'scrolling'             => [],
					'allow'                 => [],
					'allowvr'               => [],
					'allowFullScreen'       => [],
					'webkitallowfullscreen' => [],
					'mozallowfullscreen'    => [],
					'loading'               => [],
				],
			] ),
		];

		// Determine tags for the given context
		$tags = $tags_by_context[ $context ] ?? $tags_by_context['default'];

		// If echo is false, return the sanitized HTML
		if ( ! $echo ) {
			return wp_kses( $html, $tags );
		}

		// Echo the sanitized HTML
		echo wp_kses( $html, $tags );
	}

	/**
	 * Blog Meta Style
	 *
	 * @return array
	 */
	public static function post_general_meta() {
		return [
			'author'  => __( 'Author', 'raw-addons' ),
			'date'    => __( 'Date', 'raw-addons' ),
			//			'category' => __( 'Category', 'raw-addons' ),
			//			'tag'      => __( 'Tag', 'raw-addons' ),
			'comment' => __( 'Comment', 'raw-addons' ),
			'reading' => __( 'Reading', 'raw-addons' ),
			'view'    => __( 'Views', 'raw-addons' ),
		];
	}

	public static function post_tax_meta() {
		$taxonomies = get_taxonomies( [], 'objects' );

		$tax_for_ptype = [];
		foreach ( $taxonomies as $taxonomy => $tax_obj ) {
			if ( ! isset( $tax_obj->object_type[0] ) || in_array( $taxonomy, Fns::get_excluded_taxonomy() ) ) {
				continue;
			}

			$supported_ptype                 = join( ', ', $tax_obj->object_type );
			$tax_for_ptype[ $tax_obj->name ] = $tax_obj->label . " — $supported_ptype";
		}

		return $tax_for_ptype;
	}

	public static function separate_meta( $post_meta ) {
		if ( ! ( 'on' === $post_meta['separate_meta_visibility'] && 'above-title' === $post_meta['separate_meta_position'] ) ) {
			return;
		}
		self::separate_meta_html( $post_meta );
	}

	public static function thumb_separate_meta( $post_meta ) {
		if ( ! ( 'on' === $post_meta['separate_meta_visibility'] && 'in-thumb' === $post_meta['separate_meta_position'] ) ) {
			return;
		}
		self::separate_meta_html( $post_meta );
	}

	/**
	 * @param $post_type
	 * @param $post_meta
	 *
	 * @return void
	 */
	public static function separate_meta_html( $post_meta, $post_type = 'post' ) {
		?>
        <div class="separate-meta">
			<?php
			$meta_order = ! empty( $post_meta['meta_ordering'] ) ? wp_list_pluck( $post_meta['meta_ordering'], 'meta_name' ) : [];
			PostMeta::get_meta( $post_type, [
				'with_list'     => false,
				'with_icon'     => false,
				'meta_ordering' => $meta_order,
				'general_meta'  => $post_meta['separate_general_meta'] ?? [],
				'taxonomy_meta' => $post_meta['separate_tax_meta'] ?? [],
			] );
			?>
        </div>
		<?php
	}

	public static function post_meta( $post_meta, $post_type = 'post' ) {
		if ( 'on' !== $post_meta['meta_visibility'] ) {
			return;
		}

		$meta_order = ! empty( $post_meta['meta_ordering'] ) ? wp_list_pluck( $post_meta['meta_ordering'], 'meta_name' ) : [];
		PostMeta::get_meta( $post_type, [
			// The switcher saves 'yes'; 'on' kept for settings saved by older versions.
			'author_avatar' => in_array( $post_meta['author_avatar'] ?? '', [ 'yes', 'on' ], true ),
			'meta_ordering' => $meta_order,
			'general_meta'  => $post_meta['general_meta'],
			'taxonomy_meta' => $post_meta['taxonomy_meta'],
		] );
	}

	public static function entry_content( $entry_content ) {
		if ( 'on' !== $entry_content['excerpt_visibility'] ) {
			return;
		}

		$limit        = isset( $entry_content['content_limit'] ) ? absint( $entry_content['content_limit'] ) : 55;
		$excerpt_more = $entry_content['excerpt_more'];
		$excerpt_type = $entry_content['excerpt_type'];
		$allowed_tags = ! empty( $entry_content['allow_excerpt_html'] ) ? $entry_content['allow_excerpt_html'] : [
			'a',
			'strong'
		];

		// Sanitize and trim
		if ( 'plain' == $excerpt_type ) {
			$content = $limit > 55 ? get_the_content() : get_the_excerpt();
			$content = strip_shortcodes( wp_strip_all_tags( $content ) );
			$trimmed = wp_trim_words( $content, $limit, $excerpt_more );
		} else {
			$content = get_the_content();
			$trimmed = self::trim_words_with_allowed_tags( $content, $limit, $excerpt_more, $allowed_tags );
		}

		// Output
		echo '<div class="post-content">';
		self::html( $trimmed );
		echo '</div>';
	}

	public static function trim_words_with_allowed_tags(
		$text, $num_words = 55, $more = '', $allowed_tags = [
		'a',
		'strong'
	]
	) {
		// Remove shortcodes
		$text = strip_shortcodes( $text );

		// Build tag string for strip_tags
		$allowed_tag_string = '';
		foreach ( $allowed_tags as $tag ) {
			$allowed_tag_string .= "<$tag>";
		}

		// Strip disallowed tags
		$text = strip_tags( $text, $allowed_tag_string );

		// Match and trim words manually to preserve tags
		$tokens = preg_split( '/(<[^>]+>|[^<>\s]+[\s]*)/', $text, - 1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY );

		$word_count = 0;
		$output     = '';
		$open_tags  = [];

		foreach ( $tokens as $token ) {
			if ( $word_count >= $num_words ) {
				break;
			}

			if ( preg_match( '/<([a-zA-Z0-9]+)(\s[^>]*)?>/', $token, $matches ) ) {
				// Opening tag
				$tag = strtolower( $matches[1] );
				if ( in_array( $tag, $allowed_tags, true ) ) {
					$open_tags[] = $tag;
				}
				$output .= $token;
			} elseif ( preg_match( '/<\/([a-zA-Z0-9]+)>/', $token, $matches ) ) {
				// Closing tag
				$tag = strtolower( $matches[1] );
				$key = array_search( $tag, array_reverse( $open_tags, true ), true );
				if ( $key !== false ) {
					unset( $open_tags[ $key ] );
					$open_tags = array_values( $open_tags );
				}
				$output .= $token;
			} else {
				$words     = preg_split( '/\s+/', $token, - 1, PREG_SPLIT_NO_EMPTY );
				$remaining = $num_words - $word_count;

				if ( count( $words ) > $remaining ) {
					$output     .= implode( ' ', array_slice( $words, 0, $remaining ) ) . ' ';
					$word_count += $remaining;
				} else {
					$output     .= $token;
					$word_count += count( $words );
				}
			}
		}

		// Close any unclosed tags
		foreach ( array_reverse( $open_tags ) as $tag ) {
			$output .= "</$tag>";
		}

		return trim( $output ) . ( $word_count >= $num_words ? $more : '' );
	}

	public static function entry_footer( $entry_footer ) {
		if ( 'on' !== $entry_footer['readmore_visibility'] ) {
			return;
		}
		$readmore_text = $entry_footer['readmore_text'];
		$show_btn_icon = $entry_footer['show_btn_icon'];
		$btn_icon      = $entry_footer['btn_icon'];
		?>
        <footer class="entry-footer">
            <a class="raw-btn post-read-more" href="<?php the_permalink(); ?>">
				<?php
				if ( $readmore_text ) {
					echo esc_html( $readmore_text );
				}
				if ( $show_btn_icon ) {
					if ( ! empty( $btn_icon['value'] ) ) {
						Icons_Manager::render_icon( $btn_icon );
					} else {
						echo "<i class='icon-arrow-right'></i>";
					}
				}
				?>
            </a>
        </footer>
		<?php
	}

	/**
	 * Post reading time calculate
	 *
	 * @param $content
	 * @param $is_zero
	 * @param $reading_suffix
	 *
	 * @return string
	 */
	public static function reading_time_count( $content = '', $is_zero = false, $reading_suffix = '' ) {
		global $post;
		$post_content = $content ?? $post->post_content;
		$word         = str_word_count( wp_strip_all_tags( strip_shortcodes( $post_content ) ) );
		$m            = floor( $word / 200 );
		$s            = floor( $word % 200 / ( 200 / 60 ) );
		if ( $is_zero && $m < 10 ) {
			$m = '0' . $m;
		}
		if ( $is_zero && $s < 10 ) {
			$s = '0' . $s;
		}
		$suffix = $reading_suffix ? ' ' . $reading_suffix : null;

		/* translators: used time as singular and plular */
		$text = sprintf( _n( '%s Min', '%s Mins', $m, 'raw-addons' ), $m );

		if ( $m < 1 ) {
			/* translators: used time as singular and plular */
			$text = sprintf( _n( '%s Second', '%s Seconds', $s, 'raw-addons' ), $s );
		}

		return $text . $suffix;
	}

	public static function post_views_count( $text = '', $post_id = 0 ) {
		if ( empty( $post_id ) ) {
			$post_id = get_the_ID();
		}
		$views_class = '';
		$count_key   = RawAddons()->postMetaCountKey;
		$view_count  = get_post_meta( $post_id, $count_key, true );

		if ( ! empty( $view_count ) ) {
			if ( $view_count > 1000 ) {
				$views_class = 'very-high';
			} elseif ( $view_count > 100 ) {
				$views_class = 'high';
			} elseif ( $view_count > 5 ) {
				$views_class = 'rising';
			}
		} elseif ( $view_count === '' ) {
			$view_count = 0;
		} else {
			$view_count = 0;
		}

		if ( $view_count == 1 ) {
			$rawadd_view_html = esc_html__( 'View', 'raw-addons' );
		} else {
			$rawadd_view_html = esc_html__( 'Views', 'raw-addons' );
		}
		$view_count           = number_format_i18n( (int) $view_count );
		$rawadd_views_html = '<span class="view-number" >' . $view_count . '</span> ' . $rawadd_view_html;

		return '<span class="meta-views meta-item ' . $views_class . '">' . $rawadd_views_html . '</span> ';
	}

	public static function isColorDark( $hex = '' ) {
		if ( '' == $hex ) {
			return;
		}
		// Remove the hash at the start if it's there
		$hex = str_replace( '#', '', $hex );

		// Convert hex to RGB
		$r = hexdec( substr( $hex, 0, 2 ) );
		$g = hexdec( substr( $hex, 2, 2 ) );
		$b = hexdec( substr( $hex, 4, 2 ) );

		// Calculate the brightness (luminance)
		// Using the formula for luminance: (0.299 * R + 0.587 * G + 0.114 * B)
		$luminance = ( 0.299 * $r + 0.587 * $g + 0.114 * $b ) / 255;

		// Return true if the color is dark, otherwise false
		return $luminance < 0.8;
	}

	/**
	 * Hex To RGBA
	 *
	 * @param $hex
	 * @param $alpha
	 *
	 * @return string
	 */
	public static function hex_to_rgba( $color, $alpha = 1 ) {
		// If the color is already rgba, return it directly
		if ( stripos( $color, 'rgba' ) === 0 ) {
			return $color;
		}

		// If the color is rgb, add the alpha value and return as rgba
		if ( stripos( $color, 'rgb' ) === 0 ) {
			return str_replace( 'rgb', 'rgba', $color ) . ", $alpha)";
		}

		// Handle hexadecimal colors
		$color = str_replace( '#', '', $color );

		// Handle shorthand hex
		if ( strlen( $color ) === 3 ) {
			$color = $color[0] . $color[0] . $color[1] . $color[1] . $color[2] . $color[2];
		}

		// Convert hex to RGB
		$r = hexdec( substr( $color, 0, 2 ) );
		$g = hexdec( substr( $color, 2, 2 ) );
		$b = hexdec( substr( $color, 4, 2 ) );

		// Handle alpha if present in hex
		if ( strlen( $color ) === 8 ) {
			$alpha = round( hexdec( substr( $color, 6, 2 ) ) / 255, 2 );
		}

		return "rgba($r, $g, $b, $alpha)";
	}

	/**
	 * Post Layout Data
	 *
	 * @param $data
	 * @param $post_classes
	 *
	 * @return array
	 */
	public static function post_layout_settings( $data, $post_classes = '' ) {
		return [
			'template'      => 'post-grid',
			'layout'        => $data['layout'],
			'title_tag'     => $data['title_tag'],
			'filter_source' => $data['filter_source'] ?? '',
			'post_limit'    => $data['post_limit'],
			'hide_images'   => $data['hide_images'] ?? '',
			'post_class'    => $post_classes,
			'entry_content' => [
				'excerpt_visibility' => $data['excerpt_visibility'],
				'content_limit'      => $data['content_limit'],
				'excerpt_more'       => $data['excerpt_more'],
				'excerpt_type'       => $data['excerpt_type'],
				'allow_excerpt_html' => $data['allow_excerpt_html'],
			],
			'entry_footer'  => [
				'readmore_visibility' => $data['readmore_visibility'],
				'readmore_text'       => $data['readmore_text'],
				'show_btn_icon'       => $data['show_btn_icon'],
				'btn_icon'            => $data['btn_icon'] ?? '',
			],
			'thumbnail'     => [
				'thumbnail_visibility' => $data['thumbnail_visibility'],
				'thumbnail_size'       => $data['thumbnail_size'] ?? 'large',
				// Video / audio posts (played by Raw Addons Pro).
				'video_show_thumb'     => $data['video_show_thumb'] ?? 'yes',
				'video_play_mode'      => $data['video_play_mode'] ?? 'popup',
				'video_hover_play'     => $data['video_hover_play'] ?? '',
				'video_hover_poster'   => $data['video_hover_poster'] ?? [],
				'video_controls'       => $data['video_controls'] ?? 'yes',
			],
			'post_meta'     => [
				'general_meta'             => $data['general_meta'],
				'taxonomy_meta'            => $data['taxonomy_meta'],
				'separate_general_meta'    => $data['separate_general_meta'],
				'separate_tax_meta'        => $data['separate_tax_meta'],
				'meta_ordering'            => $data['meta_ordering'] ?? [],
				'separate_meta_position'   => $data['separate_meta_position'],
				'separate_meta_visibility' => $data['separate_meta_visibility'],
				'meta_visibility'          => $data['meta_visibility'],
				'author_avatar'            => $data['author_avatar'],
				'author_prefix'            => $data['author_prefix'],
				//'thumbnail_meta'           => ( $data['separate_meta_visibility'] && 'in-thumb' === $data['separate_meta_position'] ) ? $data['separate_meta'] : '',
			],

		];
	}

	/**
	 * Thumbnail Visibility condition
	 *
	 * @param $data
	 * @param $count
	 *
	 * @return bool
	 */
	public static function thumbnail_visibility( $data, $count ) {
		if ( ! $data['thumbnail_visibility'] ) {
			return false;
		}

		if ( ! isset( $data['hide_images'] ) ) {
			return true;
		}

		return $data['hide_images'] == 0 || $data['hide_images'] >= $count;
	}

	/**
	 * Slick Navigation
	 *
	 * @return void
	 */
	public static function slick_nav_html() {
		?>
        <div class="navigation">
            <button class="slick-prev slick-arrow" aria-label="Previous" type="button">
				<?php echo esc_html( 'Previous' ) ?>
            </button>
            <button class="slick-next slick-arrow" aria-label="Next" type="button" tabindex="-1">
				<?php echo esc_html( 'Next' ) ?>
            </button>
        </div>
		<?php
	}

	/**
	 * Get user social information
	 *
	 * @param $social_links
	 *
	 * @return void
	 */
	public static function get_user_social_info( $social_links ) {
		if ( count( $social_links ) < 1 && ! is_array( $social_links ) ) {
			return;
		}
		?>
        <ul class="team-social">
            <li class="social-item-wrap">
                <a href="#" class="social-hover-icon social-link">
                    <i class="icon-share"></i>
                </a>
                <ul class="team-social-dropdown">
					<?php foreach ( $social_links as $icon ) : ?>

                        <li class="social-item">
                            <a href="<?php echo esc_url( $icon['social_link'] ) ?>"
                               class="social-link" target="_blank"
                               title="<?php echo esc_html( $icon['social_title'] ) ?>">

                                <span class="elementor-icon">
								    <?php Icons_Manager::render_icon( $icon['social_icon'], [ 'aria-hidden' => 'true' ] ); ?>
                                </span>
                            </a>
                        </li>

					<?php endforeach; ?>
                </ul>
            </li>
        </ul>
		<?php
	}

	/**
	 * Get Term By ID
	 *
	 * @param $cat
	 *
	 * @return array
	 */
	public static function get_categories_by_id( $cat = 'category' ) {
		$terms = get_terms(
			[
				'taxonomy'   => $cat,
				'hide_empty' => true,
			]
		);

		$options = [];
		if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				$options[ $term->term_id ] = $term->name;
			}
		}

		return $options;
	}

	/**
	 * Scaping array
	 *
	 * @param $arr
	 *
	 * @return array|mixed
	 */
	public static function array_sanitize( $arr ) {
		if ( ! is_array( $arr ) ) {
			return $arr;
		}
		$escaped_arr = [];
		foreach ( $arr as $key => $value ) {
			if ( is_array( $value ) ) {
				$escaped_arr[ esc_attr( $key ) ] = self::array_sanitize( $value );
			} else {
				$escaped_arr[ esc_attr( $key ) ] = $value;
			}
		}

		return $escaped_arr;
	}

}


