<?php

namespace RawAddons\Modules;

defined( 'ABSPATH' ) || exit;

use RawAddons\Helper\Fns;

/**
 * Thumbnail Class
 */
class Thumbnail {

	private static $args = [];

	/**
	 * Get Thumbnail Markup
	 *
	 * @param $size
	 * @param $single
	 * @param $thumb_cat
	 *
	 * @return void
	 */
	public static function get_thumbnail( $thumbnail, $post_meta, $single = false ) {
		if ( 'on' !== $thumbnail['thumbnail_visibility'] ) {
			return;
		}
		$size                = $thumbnail['thumbnail_size'];
		$post_id             = get_the_ID();
		$post_format         = get_post_meta( $post_id, 'raw_addons_post_format', true );

		// Theme compatibility: a post with no Raw Addons format set uses the
		// core post format (video/audio/gallery) a classic theme assigns.
		if ( ! $post_format ) {
			$core_format = get_post_format( $post_id );
			$post_format = in_array( $core_format, [ 'video', 'audio', 'gallery' ], true ) ? $core_format : '';
		}
		$raw_addons_img_position = get_post_meta( $post_id, 'raw_addons_img_position', true );

		$classes = Fns::class_list(
			[
				'thumbnail-' . ( $post_format ?: 'standard' ),
				'post-' . ( $single ? 'single' : 'grid' ),
				$raw_addons_img_position,
			]
		);

		self::$args = [
			'size'        => $size,
			'single'      => $single,
			'post_format' => $post_format,
			'post_meta'   => $post_meta,
			'classes'     => $classes,
		];

		switch ( $post_format ) {
			case 'video':
			case 'audio':
				// Pro renders a playable card (popup / inline / hover). Without
				// Pro, or with nothing playable, keep the free behaviour.
				if ( class_exists( '\\RawAddonsPro\\Modules\\MediaThumbnail' ) && method_exists( '\\RawAddonsPro\\Modules\\MediaThumbnail', 'render' ) ) {
					if ( self::media_thumbnail( $thumbnail ) ) {
						break;
					}
					self::default_thumbnail();
					break;
				}
				self::video_audio_thumbnail();
				break;
			case 'gallery':
				self::gallery_thumbnail();
				break;
			default:
				self::default_thumbnail();
		}
	}


	/**
	 * Gallery Thumbnail
	 *
	 * @param $size
	 * @param $single
	 * @param $post_format
	 *
	 * @return void
	 */
	public static function gallery_thumbnail() {
		[
			'size'        => $size,
			'single'      => $single,
			'post_format' => $post_format,
			'post_meta'   => $post_meta,
			'classes'     => $classes,
		] = self::$args;
		$gallery_meta = get_post_meta( get_the_ID(), 'raw_addons_gallery', 'true' );
		$gallery_ids  = explode( ',', $gallery_meta );
		$thumb_id     = get_post_thumbnail_id( get_the_ID() );
		if ( $thumb_id ) {
			array_unshift( $gallery_ids, $thumb_id );
		}
		$gallery_ids = array_unique( $gallery_ids );
		if ( ! $gallery_ids ) {
			self::default_thumbnail();

			return;
		}

		$dataSlick = [
			'autoplay'       => true,
			'arrows'         => true,
			'dots'           => false,
			'adaptiveHeight' => (bool) $single,
			'infinite'       => false,
			'fade'           => false,
		];
		?>
		<div class="post-thumbnail-wrap <?php echo esc_attr( $classes ); ?>">
			<?php
			if ( ! $single && $post_meta ) {
				Fns::thumb_separate_meta( $post_meta );
			}
			?>

			<figure class="post-thumbnail image-wrapper">
				<?php
				if ( ! $single ) {
					the_post_thumbnail(
						$size,
						[
							'loading' => 'lazy',
							'class'   => 'rawadd-post-image',
						]
					);
				}
				?>
				<div class="raw-slick raw-addons-carousel" data-slick="<?php echo esc_attr( htmlspecialchars( wp_json_encode( $dataSlick ) ) ); ?>">
					<?php foreach ( $gallery_ids as $id ) : ?>
						<div class="item">
							<?php if ( ! $single ) : ?>
							<a class="post-thumb-link alignwide" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
								<?php endif; ?>
								<?php
								echo wp_get_attachment_image(
									$id,
									$size,
									[
										'loading' => 'lazy',
										'class'   => 'rawadd-post-image',
									]
								);
								?>
								<?php if ( ! $single ) : ?>
							</a>
						<?php endif; ?>
							<?php
							if ( $single ) {
								self::thumb_description( $id );
							}
							?>
						</div>
					<?php endforeach; ?>
				</div>
				<?php self::edit_post_link(); ?>
			</figure><!-- .post-thumbnail -->
		</div>
		<?php
	}

	/**
	 * Video Thumbnail
	 *
	 * @param $size
	 * @param $single
	 * @param $post_format
	 *
	 * @return void
	 */
	public static function video_audio_thumbnail() {

		[
			'size'        => $size,
			'single'      => $single,
			'post_format' => $post_format,
			'post_meta'   => $post_meta,
			'classes'     => $classes,
		] = self::$args;

		if ( 'video' === $post_format ) {
			$media_url  = get_post_meta( get_the_ID(), 'raw_addons_video_url', 'true' );
			$media_icon = 'play';
		} else {
			$media_url  = get_post_meta( get_the_ID(), 'raw_addons_audio_url', 'true' );
			$media_icon = 'audio';
		}

		?>
		<div class="post-thumbnail-wrap <?php echo esc_attr( $classes ); ?> ">

			<?php
			if ( ! $single && $post_meta ) {
				Fns::thumb_separate_meta( $post_meta );
			}
			?>

			<figure class="post-thumbnail image-wrapper">

				<?php
				if ( has_post_thumbnail() && 'audio' !== $post_format ) {
					the_post_thumbnail(
						$size,
						[
							'loading' => 'lazy',
							'class'   => 'blog-post-image',
						]
					);
					?>
					<a class="raw-addons-popup-video" href="<?php echo esc_url( $media_url ); ?>">
						<i class="icon-video-camera-alt"></i>
					</a>
					<?php
				} else {
					echo "<div class='video-wrapper'>";
					if ( strpos( $media_url, '.mp4' ) ) {
						?>
						<video controls>
							<source src="<?php echo esc_url( $media_url ); ?>" type="video/mp4">
						</video>
						<?php
					} elseif ( strpos( $media_url, '.mp3' ) ) {
						?>
						<audio controls>
							<source src="<?php echo esc_url( $media_url ); ?>" type="audio/mpeg">
						</audio>
						<?php
					} else {
						Fns::html_all( wp_oembed_get( $media_url ) );
					}
					echo '</div>';
				}
				?>
				<?php if ( ! $single && ! $media_url ) : ?>
					<a class="post-thumb-link alignwide" href="<?php echo esc_url( $media_url ); ?>" aria-hidden="true" tabindex="-1"></a>
				<?php endif; ?>
				<?php self::edit_post_link(); ?>
			</figure><!-- .post-thumbnail -->

			<?php
			if ( $single ) {
				self::thumb_description();
			}
			?>
		</div>
		<?php
	}

	/**
	 * Playable video / audio card from Raw Addons Pro.
	 *
	 * @param array $thumbnail Thumbnail settings from the widget.
	 *
	 * @return bool False when the post has nothing playable.
	 */
	public static function media_thumbnail( $thumbnail ) {
		[
			'size'      => $size,
			'single'    => $single,
			'post_meta' => $post_meta,
			'classes'   => $classes,
		] = self::$args;

		$html = \RawAddonsPro\Modules\MediaThumbnail::render(
			get_the_ID(),
			[
				'size'       => $size,
				'single'     => $single,
				'play_mode'  => $thumbnail['video_play_mode'] ?? 'popup',
				'hover'      => 'yes' === ( $thumbnail['video_hover_play'] ?? '' ),
				'controls'   => 'yes' === ( $thumbnail['video_controls'] ?? 'yes' ),
				'show_thumb' => 'yes' === ( $thumbnail['video_show_thumb'] ?? 'yes' ),
				'poster'     => $thumbnail['video_hover_poster']['url'] ?? '',
				'link'       => $single ? '' : get_permalink(),
			]
		);

		if ( ! $html ) {
			return false;
		}
		?>
		<div class="post-thumbnail-wrap <?php echo esc_attr( $classes ); ?> ">
			<?php
			if ( ! $single && $post_meta ) {
				Fns::thumb_separate_meta( $post_meta );
			}
			?>
			<figure class="post-thumbnail image-wrapper">
				<?php echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped where it is built; wp_kses_post would strip the SVG icon and the player's hidden attribute. ?>
				<?php self::edit_post_link(); ?>
			</figure><!-- .post-thumbnail -->
			<?php
			if ( $single ) {
				self::thumb_description();
			}
			?>
		</div>
		<?php

		return true;
	}

	/**
	 * Default thumbnail
	 *
	 * @param $size
	 * @param $single
	 * @param $post_format
	 *
	 * @return void
	 */
	public static function default_thumbnail() {
		if ( ! self::can_show_post_thumbnail() ) {
			return;
		}
		[
			'size'        => $size,
			'single'      => $single,
			'post_format' => $post_format,
			'post_meta'   => $post_meta,
			'classes'     => $classes,
		] = self::$args;
		?>
		<div class="post-thumbnail-wrap <?php echo esc_attr( $classes ); ?> ">
			<?php
			if ( ! $single && $post_meta ) {
				Fns::thumb_separate_meta( $post_meta );
			}
			?>
			<figure class="post-thumbnail image-wrapper">
				<?php if ( ! $single ) : ?>
				<a class="post-thumb-link alignwide" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
					<?php endif; ?>
					<?php
					the_post_thumbnail(
						$size,
						[
							'loading' => 'lazy',
							'class'   => 'blog-post-image',
						]
					);
					?>
					<?php if ( ! $single ) : ?>
				</a>
			<?php endif; ?>
				<?php self::edit_post_link(); ?>
			</figure><!-- .post-thumbnail -->
			<?php
			if ( $single ) {
				self::thumb_description();
			}
			?>
		</div>
		<?php
	}


	/**
	 * Thumbnail Descriptions
	 *
	 * @return void
	 */
	public static function thumb_description( $thumb_id = null ) {
		$image_id = $thumb_id ?: get_post_thumbnail_id();
		if ( wp_get_attachment_caption( $image_id ) ) :
			?>
			<figcaption class="wp-caption-text">
				<i class="icon-camera"></i>
				<span><?php Fns::html_all( wp_get_attachment_caption( $image_id ) ); ?></span>
			</figcaption>
			<?php
		endif;
	}


	/**
	 * Filters whether post thumbnail can be displayed.
	 *
	 * @param bool $show_post_thumbnail Whether to show post thumbnail.
	 */
	public static function can_show_post_thumbnail() {
		return apply_filters(
			'raw_addons_can_show_post_thumbnail', // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Prefixed with raw_addons.
			! post_password_required() && ! is_attachment() && has_post_thumbnail()
		);
	}

	/**
	 * Edit post link
	 *
	 * @return void
	 */
	public static function edit_post_link() {
		edit_post_link( esc_html__( 'Edit', 'raw-addons' ) );
	}
}
