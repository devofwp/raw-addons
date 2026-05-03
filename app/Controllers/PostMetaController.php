<?php

namespace TLPFoodMenu\Controllers;
use TLPFoodMenu\Framework\Postmeta\PostMeta;
use TLPFoodMenu\Traits\SingletonTraits;

class PostMetaController {
	use SingletonTraits;

	public function __construct() {
		add_action( 'init', [ $this, 'add_meta_box' ] );
	}

	/**
	 * Add all metabox
	 * @return void
	 */
	function add_meta_box() {

		// Post Format Settings.
		PostMeta::add_meta_box(
			'foodmenu_post_format',
			__( 'Post Format Settings', 'tlp-food-menu' ),
			[ 'post' ],
			'',
			'side',
			'high',
			[
				'fields' => $this->get_post_format_meta(),
			]
		);
	}
	/**
	 * Get Post format meta box
	 *
	 * @return array
	 */
	public function get_post_format_meta() {
		return apply_filters(
			'foodmenu_post_format_meta',
			[
				'foodmenu_post_format' => [
					'label'   => __( 'Post Format', 'tlp-food-menu' ),
					'type'    => 'select',
					'options' => [
						'standard' => __( 'Standard', 'tlp-food-menu' ),
						'video'    => __( 'Video', 'tlp-food-menu' ),
						'audio'    => __( 'Audio', 'tlp-food-menu' ),
						'gallery'  => __( 'Gallery', 'tlp-food-menu' ),
					],
				],

				'foodmenu_video_url' => [
					'label'       => __( 'Video URL', 'tlp-food-menu' ),
					'placeholder' => __( 'Enter Video URL', 'tlp-food-menu' ),
					'desc'        => __( 'Enter video link from youtube, vimeo or any .mp4 link. Ex: https://www.youtube.com/watch?v=u31qwQUeGuM', 'tlp-food-menu' ),
					'type'        => 'text',
					'required'    => [ 'foodmenu_post_format', 'video' ],
				],

				'foodmenu_audio_url' => [
					'label'       => __( 'Audio URL', 'tlp-food-menu' ),
					'placeholder' => __( 'Enter Audio URL', 'tlp-food-menu' ),
					'desc'        => __( 'Enter audio link from soundcloud, spotify or any .mp3 link. Ex: https://on.soundcloud.com/KdHHh', 'tlp-food-menu' ),
					'type'        => 'text',
					'required'    => [ 'foodmenu_post_format', 'audio' ],
				],

				'foodmenu_gallery' => [
					'label'    => __( 'Choose Gallery', 'tlp-food-menu' ),
					'desc'     => __( 'Choose gallery images', 'tlp-food-menu' ),
					'type'     => 'gallery',
					'required' => [ 'foodmenu_post_format', 'gallery' ],
				],

				'foodmenu_img_position' => [
					'label'   => __( 'Image Position', 'tlp-food-menu' ),
					'type'    => 'select',
					'desc'    => __( 'You can change image y-position. This options will work for everywhere for this post', 'tlp-food-menu' ),
					'default' => apply_filters( 'listpress_default_thumb_position', 'center-center' ),
					'options' => apply_filters( 'listpress_single_image_position', [
						'center-center' => __( 'Center Center', 'tlp-food-menu' ),
						'center-top'    => __( 'From Top', 'tlp-food-menu' ),
						'center-bottom' => __( 'From Bottom', 'tlp-food-menu' ),
						'center-15'     => __( 'From Top 15%', 'tlp-food-menu' ),
						'center-25'     => __( 'From Top 25%', 'tlp-food-menu' ),
						'center-35'     => __( 'From Top 35%', 'tlp-food-menu' ),
					] ),
				],
			]
		);
	}


}

