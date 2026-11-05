<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Ajax;

use RawAddons\Traits\SingletonTraits;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ElementorController Class
 */
class ElementorAjax {
	use SingletonTraits;
	public function __construct() {
		// Editor-only controls: no nopriv hooks, so visitors cannot list users, coupons or private taxonomies.
		add_action( 'wp_ajax_raw_addons_select2_object_search', [ $this, 'select2_ajax_posts_filter_autocomplete' ] );
		add_action( 'wp_ajax_raw_addons_select2_get_title', [ $this, 'select2_ajax_get_posts_value_titles' ] );
	}

	/**
	 * Only logged-in content editors coming from the Elementor editor may use these lookups.
	 *
	 * @return void
	 */
	private function authorize() {
		check_ajax_referer( 'raw_addons_select2', 'nonce' );

		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_send_json_error( [], 403 );
		}
	}

	/**
	 * Ajax callback for raw-select2
	 *
	 * @return void
	 */
	public function select2_ajax_posts_filter_autocomplete() {
		$this->authorize();
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- verified in authorize().

		$query_per_page = 15;
		$post_type      = 'post';
		$source_name    = 'post_type';
		$paged          = isset( $_POST['page'] ) ? max( 1, absint( $_POST['page'] ) ) : 1;

		if ( ! empty( $_POST['post_type'] ) ) {
			$post_type = sanitize_text_field( wp_unslash( $_POST['post_type'] ) );
		}

		if ( ! empty( $_POST['source_name'] ) ) {
			$source_name = sanitize_text_field( wp_unslash( $_POST['source_name'] ) );
		}

		$search  = ! empty( $_POST['search'] ) ? sanitize_text_field( wp_unslash( $_POST['search'] ) ) : '';
		$results = $post_list = [];
		switch ( $source_name ) {
			case 'taxonomy':
				$args = [
					'hide_empty' => false,
					'orderby'    => 'name',
					'order'      => 'ASC',
					'search'     => $search,
					'number'     => '5',
				];

				if ( $post_type !== 'all' ) {
					$args['taxonomy'] = $post_type;
				}

				$post_list = wp_list_pluck( get_terms( $args ), 'name', 'term_id' );
				break;
			case 'user':
				$users = [];

				foreach ( get_users( [ 'search' => "*{$search}*" ] ) as $user ) {
					$user_id           = $user->ID;
					$user_name         = $user->display_name;
					$users[ $user_id ] = $user_name;
				}

				$post_list = $users;
				break;
			default:
				$post_list = $this->get_query_data( $post_type, $query_per_page, $search, $paged );
		}

		$pagination = true;
		if ( count( $post_list ) < $query_per_page ) {
			$pagination = false;
		}
		if ( ! empty( $post_list ) ) {
			foreach ( $post_list as $key => $item ) {
				$results[] = [
					'text' => $item,
					'id'   => $key,
				];
			}
		}
		wp_send_json(
			[
				'results'    => $results,
				'pagination' => [ 'more' => $pagination ],
			]
		);
	}


	/**
	 * Ajax callback for raw-select2
	 *
	 * @return void
	 */
	public function select2_ajax_get_posts_value_titles() {
		$this->authorize();
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- verified in authorize().

		$ids = isset( $_POST['id'] ) ? array_filter( array_map( 'absint', (array) wp_unslash( $_POST['id'] ) ) ) : [];
		if ( empty( $ids ) ) {
			wp_send_json_error( [] );
		}
		$source_name = ! empty( $_POST['source_name'] ) ? sanitize_text_field( wp_unslash( $_POST['source_name'] ) ) : '';

		switch ( $source_name ) {
			case 'taxonomy':
				$args = [
					'hide_empty' => false,
					'orderby'    => 'name',
					'order'      => 'ASC',
					'include'    => implode( ',', $ids ),
				];

				if ( isset( $_POST['post_type'] ) && 'all' !== $_POST['post_type'] ) {
					$args['taxonomy'] = sanitize_text_field( wp_unslash( $_POST['post_type'] ) );
				}

				$response = wp_list_pluck( get_terms( $args ), 'name', 'term_id' );
				break;
			case 'user':
				$users = [];

				foreach ( get_users( [ 'include' => $ids ] ) as $user ) {
					$user_id           = $user->ID;
					$user_name         = $user->display_name . '-' . $user->ID;
					$users[ $user_id ] = $user_name;
				}

				$response = $users;
				break;
			default:
				$post_info = get_posts(
					[
						'post_type' => sanitize_text_field( wp_unslash( $_POST['post_type'] ?? 'post' ) ),
						'include'   => implode( ',', $ids ),
					]
				);
				$response  = wp_list_pluck( $post_info, 'post_title', 'ID' );
		}

		if ( ! empty( $response ) ) {
			wp_send_json_success( [ 'results' => $response ] );
		} else {
			wp_send_json_error( [] );
		}
	}

	// phpcs:enable WordPress.Security.NonceVerification.Missing

	/**
	 * Ajax callback for raw-select2
	 *
	 * @param $post_type
	 * @param $limit
	 * @param $search
	 * @param $paged
	 *
	 * @return array
	 */
	public function get_query_data( $post_type = 'any', $limit = 10, $search = '', $paged = 1 ) {
		$data = [];

		if ( 'any' === $post_type ) {
			$post_type = array_values( array_diff( get_post_types( [ 'exclude_from_search' => false ] ), [ 'attachment' ] ) );
			if ( empty( $post_type ) ) {
				return $data;
			}
		}

		// WP_Query instead of hand-built SQL; search_columns keeps the old title-only match.
		$query = new \WP_Query(
			[
				'post_type'           => $post_type,
				'post_status'         => 'publish',
				'posts_per_page'      => - 1 === (int) $limit ? - 1 : max( 1, (int) $limit ),
				'paged'               => max( 1, (int) $paged ),
				's'                   => (string) $search,
				'search_columns'      => [ 'post_title' ],
				'orderby'             => 'title',
				'order'               => 'ASC',
				'no_found_rows'       => true,
				'ignore_sticky_posts' => true,
				'fields'              => 'ids',
			]
		);

		foreach ( $query->posts as $id ) {
			$data[ $id ] = get_the_title( $id ) . ' [#' . $id . ']';
		}

		return $data;
	}
}