<?php
/**
 * Events are normal posts with an event date. This class owns the event meta keys,
 * reading them back, and the query the Event List widget runs.
 *
 * @package RawAddons
 */

namespace RawAddons\Helper;

defined( 'ABSPATH' ) || exit;

use DateTimeImmutable;
use WP_Query;

/**
 * Event helpers.
 */
class EventFns {

	const META_DATE  = 'raw_addons_event_date';  // Y-m-d.
	const META_START = 'raw_addons_event_start'; // H:i, optional.
	const META_END   = 'raw_addons_event_end';   // H:i, optional.
	const META_VENUE = 'raw_addons_event_venue';
	const META_SORT  = 'raw_addons_event_sort';  // "Y-m-d H:i", derived on save; used to order and compare.

	const MAX_LIMIT = 20;

	/**
	 * Post types that can carry event details.
	 *
	 * @return string[]
	 */
	public static function post_types(): array {
		$types = (array) apply_filters( 'raw_addons_event_post_types', [ 'post' ] );

		return array_values( array_filter( array_map( 'sanitize_key', $types ) ) );
	}

	/**
	 * Valid Y-m-d date or ''.
	 *
	 * @param mixed $value Raw value.
	 *
	 * @return string
	 */
	public static function clean_date( $value ): string {
		$value = trim( (string) $value );
		$date  = DateTimeImmutable::createFromFormat( '!Y-m-d', $value );

		return ( $date && $date->format( 'Y-m-d' ) === $value ) ? $value : '';
	}

	/**
	 * Valid H:i time or ''.
	 *
	 * @param mixed $value Raw value.
	 *
	 * @return string
	 */
	public static function clean_time( $value ): string {
		$value = substr( trim( (string) $value ), 0, 5 );

		return preg_match( '/^([01]\d|2[0-3]):[0-5]\d$/', $value ) ? $value : '';
	}

	/**
	 * Sort key stored next to the event, so events order by date and start time.
	 *
	 * @param string $date  Y-m-d.
	 * @param string $start H:i or ''.
	 *
	 * @return string
	 */
	public static function sort_key( string $date, string $start ): string {
		return $date . ' ' . ( $start ?: '00:00' );
	}

	/**
	 * Save (or clear) a post's event details. Values are validated here.
	 *
	 * @param int   $post_id Post ID.
	 * @param array $data    date, start, end, venue.
	 *
	 * @return void
	 */
	public static function save( int $post_id, array $data ): void {
		$date = self::clean_date( $data['date'] ?? '' );
		if ( '' === $date ) {
			foreach ( [ self::META_DATE, self::META_START, self::META_END, self::META_VENUE, self::META_SORT ] as $key ) {
				delete_post_meta( $post_id, $key );
			}

			return;
		}

		$start = self::clean_time( $data['start'] ?? '' );
		$end   = $start ? self::clean_time( $data['end'] ?? '' ) : '';
		$venue = mb_substr( sanitize_text_field( (string) ( $data['venue'] ?? '' ) ), 0, 200 );

		update_post_meta( $post_id, self::META_DATE, $date );
		update_post_meta( $post_id, self::META_START, $start );
		update_post_meta( $post_id, self::META_END, $end );
		update_post_meta( $post_id, self::META_VENUE, $venue );
		update_post_meta( $post_id, self::META_SORT, self::sort_key( $date, $start ) );
	}

	/**
	 * Run the Event List query.
	 *
	 * @param array $s Widget settings.
	 *
	 * @return \WP_Post[]
	 */
	public static function posts( array $s ): array {
		$limit = max( 1, min( self::MAX_LIMIT, (int) ( $s['limit'] ?? 4 ) ) );
		$today = wp_date( 'Y-m-d' ) . ' 00:00';
		$args  = [
			'post_type'           => self::post_types() ?: [ 'post' ],
			'post_status'         => 'publish',
			'posts_per_page'      => $limit,
			'no_found_rows'       => true,
			'ignore_sticky_posts' => true,
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- The list is ordered by event date.
			'meta_key'            => self::META_SORT,
			'orderby'             => 'meta_value',
			'order'               => 'ASC',
		];

		$cats = array_values( array_filter( array_map( 'absint', (array) ( $s['category_ids'] ?? [] ) ) ) );
		if ( $cats ) {
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			$args['tax_query'] = [
				[
					'taxonomy' => 'category',
					'field'    => 'term_id',
					'terms'    => $cats,
				],
			];
		}

		if ( 'all' === ( $s['show'] ?? 'upcoming' ) ) {
			return ( new WP_Query( $args ) )->posts;
		}

		$range = [
			[
				'key'     => self::META_SORT,
				'value'   => $today,
				'compare' => '>=',
			],
		];
		$days  = max( 0, min( 366, (int) ( $s['days_ahead'] ?? 0 ) ) );
		if ( $days ) {
			$range[] = [
				'key'     => self::META_SORT,
				'value'   => wp_date( 'Y-m-d', time() + $days * DAY_IN_SECONDS ) . ' 23:59',
				'compare' => '<=',
			];
		}

		// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
		$posts = ( new WP_Query( $args + [ 'meta_query' => $range ] ) )->posts;

		if ( ! $posts && 'yes' === ( $s['fallback'] ?? '' ) ) {
			// Nothing ahead (e.g. right after a demo import): show the most recent events, oldest first.
			$past  = $args;
			$past['order'] = 'DESC';
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			$past['meta_query'] = [
				[
					'key'     => self::META_SORT,
					'value'   => $today,
					'compare' => '<',
				],
			];
			$posts = array_reverse( ( new WP_Query( $past ) )->posts );
		}

		return $posts;
	}

	/**
	 * Format a time; with $short, on-the-hour times drop ":00" (8am instead of 8:00am).
	 *
	 * @param string        $hm     H:i.
	 * @param string        $format PHP date format.
	 * @param bool          $short  Drop ":00".
	 * @param int           $ts     Timestamp.
	 * @param \DateTimeZone $tz     Site timezone.
	 *
	 * @return string
	 */
	private static function format_time( string $hm, string $format, bool $short, int $ts, $tz ): string {
		if ( $short && str_ends_with( $hm, ':00' ) ) {
			$format = str_replace( [ ':i', '.i' ], '', $format );
		}

		return wp_date( $format, $ts, $tz );
	}

	/**
	 * Display-ready rows for the template. Every value is plain text or a URL; the template escapes.
	 *
	 * @param array $s Widget settings.
	 *
	 * @return array[]
	 */
	public static function items( array $s ): array {
		$time_format = trim( (string) ( $s['time_format'] ?? '' ) ) ?: (string) get_option( 'time_format', 'g:i a' );
		$sep         = (string) ( $s['separator'] ?? ' · ' );
		$short       = 'yes' === ( $s['short_time'] ?? 'yes' );
		$tz          = wp_timezone();
		$items       = [];

		foreach ( self::posts( $s ) as $post ) {
			$date  = self::clean_date( get_post_meta( $post->ID, self::META_DATE, true ) );
			if ( '' === $date ) {
				continue;
			}
			$start = self::clean_time( get_post_meta( $post->ID, self::META_START, true ) );
			$end   = self::clean_time( get_post_meta( $post->ID, self::META_END, true ) );
			$venue = (string) get_post_meta( $post->ID, self::META_VENUE, true );
			$when  = DateTimeImmutable::createFromFormat( '!Y-m-d H:i', self::sort_key( $date, $start ), $tz );
			if ( ! $when ) {
				continue;
			}
			$ts = $when->getTimestamp();

			$details = [];
			if ( 'yes' === ( $s['show_weekday'] ?? 'yes' ) ) {
				$details[] = wp_date( 'l', $ts, $tz );
			}
			if ( $start && 'yes' === ( $s['show_time'] ?? 'yes' ) ) {
				$time = self::format_time( $start, $time_format, $short, $ts, $tz );
				if ( $end ) {
					$end_dt = DateTimeImmutable::createFromFormat( '!Y-m-d H:i', $date . ' ' . $end, $tz );
					$time  .= $end_dt ? '–' . self::format_time( $end, $time_format, $short, $end_dt->getTimestamp(), $tz ) : '';
				}
				$details[] = $time;
			}
			if ( '' !== $venue && 'yes' === ( $s['show_venue'] ?? 'yes' ) ) {
				$details[] = $venue;
			}

			$items[] = [
				'title'    => get_the_title( $post ),
				'url'      => get_permalink( $post ),
				'datetime' => $start ? $when->format( 'c' ) : $date,
				'day'      => wp_date( 'j', $ts, $tz ),
				'month'    => wp_date( 'M', $ts, $tz ),
				'details'  => implode( $sep, $details ),
			];
		}

		return $items;
	}
}
