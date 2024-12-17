<?php

namespace RawAddons\Blocks;
abstract class BlockBase {

	abstract public function get_attributes();

	abstract public function render_block( $data );

	/**
	 * Script controller
	 *
	 * @param $data
	 *
	 * @return void
	 */

	public function get_script_depends( $data ) {

		wp_enqueue_script( 'rawadd-tpg' );
		wp_enqueue_script( 'rawadd-block-pro' );
	}

	/**
	 * Post Query for gutenberg
	 *
	 * @param $data
	 * @param $prefix
	 *
	 * @return array
	 */
	public function post_query_guten( $data, $prefix = '' ) {
		$post_type = isset( $data['post_type'] ) ? $data['post_type'] : 'post';
		$args      = [
			'post_type'   => [ $post_type ],
			'post_status' => isset( $data['post_status'] ) ? $data['post_status'] : 'publish',
		];

		if ( $data['post_id'] ) {
			$post_ids         = explode( ',', $data['post_id'] );
			$post_ids         = array_map( 'trim', $post_ids );
			$args['post__in'] = $post_ids;
		}

		if ( $prefix !== 'slider' && 'show' === $data['show_pagination'] ) {
			$_paged        = is_front_page() ? "page" : "paged";
			$args['paged'] = get_query_var( $_paged ) ? absint( get_query_var( $_paged ) ) : 1;
		}

		if (  $data['ignore_sticky_posts'] ) {
			$args['ignore_sticky_posts'] = 1;
		}

		if ( $orderby = $data['orderby'] ) {
			$args['orderby'] = $orderby;
		}

		if ( $data['order'] ) {
			$args['order'] = $data['order'];
		}

		if ( $data['author'] ) {
			$args['author__in'] = $data['author'];
		}

		if ( $data['start_date'] || $data['end_date'] ) {
			$args['date_query'] = [
				[
					'after'     => trim( $data['start_date'] ),
					'before'    => trim( $data['end_date'] ),
					'inclusive' => true,
				],
			];
		}


		if ( ! empty( $args['tax_query'] ) && $data['relation'] ) {
			$args['tax_query']['relation'] = $data['relation'];
		}

		if ( $data['post_keyword'] ) {
			$args['s'] = $data['post_keyword'];
		}

		$offset_posts = $excluded_ids = [];
		if ( $data['exclude'] || $data['offset'] ) {
			if ( $data['exclude'] ) {
				$excluded_ids = explode( ',', $data['exclude'] );
				$excluded_ids = array_map( 'trim', $excluded_ids );
			}

			if ( $data['offset'] ) {
				$_temp_args = $args;
				unset( $_temp_args['paged'] );
				$_temp_args['posts_per_page'] = $data['offset'];
				$_temp_args['fields']         = 'ids';

				$offset_posts = get_posts( $_temp_args );
			}

			$excluded_post_ids    = array_merge( $offset_posts, $excluded_ids );
			$args['post__not_in'] = array_unique( $excluded_post_ids );
		}


		return $args;
	}

}