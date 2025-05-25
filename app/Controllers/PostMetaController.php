<?php

namespace RawAddons\Controllers;
use RawAddons\Framework\Postmeta\PostMeta;
use RawAddons\Traits\SingletonTraits;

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
			'rawadd_post_format',
			__( 'Post Format Settings', 'neuzin-core' ),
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
			'rawadd_post_format_meta',
			[
				'rawadd_post_format' => [
					'label'   => __( 'Post Format', 'neuzin-core' ),
					'type'    => 'select',
					'options' => [
						'standard' => __( 'Standard', 'neuzin-core' ),
						'video'    => __( 'Video', 'neuzin-core' ),
						'audio'    => __( 'Audio', 'neuzin-core' ),
						'gallery'  => __( 'Gallery', 'neuzin-core' ),
					],
				],

				'rawadd_video_url' => [
					'label'       => __( 'Video URL', 'neuzin-core' ),
					'placeholder' => __( 'Enter Video URL', 'neuzin-core' ),
					'desc'        => __( 'Enter video link from youtube, vimeo or any .mp4 link. Ex: https://www.youtube.com/watch?v=u31qwQUeGuM', 'neuzin-core' ),
					'type'        => 'text',
					'required'    => [ 'rawadd_post_format', 'video' ],
				],

				'rawadd_audio_url' => [
					'label'       => __( 'Audio URL', 'neuzin-core' ),
					'placeholder' => __( 'Enter Audio URL', 'neuzin-core' ),
					'desc'        => __( 'Enter audio link from soundcloud, spotify or any .mp3 link. Ex: https://on.soundcloud.com/KdHHh', 'neuzin-core' ),
					'type'        => 'text',
					'required'    => [ 'rawadd_post_format', 'audio' ],
				],

				'rawadd_gallery' => [
					'label'    => __( 'Choose Gallery', 'neuzin-core' ),
					'desc'     => __( 'Choose gallery images', 'neuzin-core' ),
					'type'     => 'gallery',
					'required' => [ 'rawadd_post_format', 'gallery' ],
				],

				'rawadd_img_position' => [
					'label'   => __( 'Image Position', 'neuzin-core' ),
					'type'    => 'select',
					'desc'    => __( 'You can change image y-position. This options will work for everywhere for this post', 'neuzin-core' ),
					'default' => apply_filters( 'neuzin_default_thumb_position', 'center-center' ),
					'options' => apply_filters( 'neuzin_single_image_position', [
						'center-center' => __( 'Center Center', 'neuzin-core' ),
						'center-top'    => __( 'From Top', 'neuzin-core' ),
						'center-bottom' => __( 'From Bottom', 'neuzin-core' ),
						'center-15'     => __( 'From Top 15%', 'neuzin-core' ),
						'center-25'     => __( 'From Top 25%', 'neuzin-core' ),
						'center-35'     => __( 'From Top 35%', 'neuzin-core' ),
					] ),
				],
			]
		);
	}


}

