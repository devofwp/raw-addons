<?php
/**
 * REST API integration for RawAdd blocks.
 *
 * @package RawAddCore\Api
 * @author  RadiusTheme
 * @since   1.0
 * @version 1.0
 */

namespace TLPFoodMenu\Api;

use TLPFoodMenu\Blocks\Renderer\PostRenderer;
use TLPFoodMenu\Traits\SingletonTraits;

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
		register_rest_route( 'foodmenu/v2', '/posts', [
			'methods'             => 'POST',
			'callback'            => [ $this, 'foodmenu_get_posts' ],
			'permission_callback' => '__return_true',
		] );
	}

	/**
	 * Handles the `/foodmenu/v2/posts` REST request.
	 *
	 * @param \WP_REST_Request $request Incoming REST request.
	 *
	 * @return \WP_REST_Response
	 */
	public function foodmenu_get_posts( $request ) {
		$attributes        = $request->get_params();
		$postRender        = new PostRenderer( $attributes );
		$send_data['html'] = $postRender->render();

		return rest_ensure_response( $send_data );
	}
}