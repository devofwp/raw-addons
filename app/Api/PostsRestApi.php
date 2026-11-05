<?php
/**
 * REST API integration for RawAdd blocks.
 *
 * @package RawAddCore\Api
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Api;

defined( 'ABSPATH' ) || exit;

use RawAddons\Blocks\Renderer\PostRenderer;
use RawAddons\Traits\SingletonTraits;

/**
 * Class RestApi
 *
 * Handles custom REST API routes for RawAdd.
 */
class PostsRestApi {
	use SingletonTraits;

	/**
	 * Class constructor.
	 *
	 * Hooks the REST API route registration into WordPress.
	 */
	public function __construct() {
		add_action( 'rest_api_init', [ $this, 'init_rest_routes' ], 99 );
	}

	/**
	 * Registers custom REST API routes.
	 *
	 * @return void
	 */
	public function init_rest_routes() {
		register_rest_route( 'rawaddons/v2', '/posts', [
			'methods'             => 'POST',
			'callback'            => [ $this, 'raw_addons_get_posts' ],
			// Used by the block editor preview only.
			'permission_callback' => function () {
				return current_user_can( 'edit_posts' );
			},
		] );
	}

	/**
	 * Handles the `/rawaddons/v2/posts` REST request.
	 *
	 * @param \WP_REST_Request $request Incoming REST request.
	 *
	 * @return \WP_REST_Response
	 */
	public function raw_addons_get_posts( $request ) {
		$attributes        = $request->get_params();
		$postRender        = new PostRenderer( $attributes );
		$send_data['html'] = $postRender->render();

		return rest_ensure_response( $send_data );
	}
}