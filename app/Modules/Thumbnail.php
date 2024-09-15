<?php

namespace RawAddons\Modules;

use RawAddons\Helper\Fns;

/**
 * Thumbnail Class
 */
class Thumbnail {

	private static $args = [];

	/**
	 * Get Thumbnail Markup
	 *
	 * @param string $size
	 * @param bool $single
	 *
	 * @return void
	 */
	public static function get_thumbnail( string $size = 'large', bool $single = false, bool $thumb_cat = false, bool $swiper = false ) {
		$post_id           = get_the_ID();
		$post_format       = get_post_meta( $post_id, 'dowp_post_format', true );
		$dowp_img_position = get_post_meta( $post_id, 'dowp_img_position', true );

		$classes = Fns::class_list(
			[
				'thumbnail-' . ( $post_format ?: 'standard' ),
				'post-' . ( $single ? 'single' : 'grid' ),
				$dowp_img_position
			]
		);

		self::$args = [
			'size'        => $size,
			'single'      => $single,
			'post_format' => $post_format,
			'thumb_cat'   => $thumb_cat,
			'classes'     => $classes,
			'swiper'      => $swiper
		];

		switch ( $post_format ) {
			case 'video':
			case 'audio':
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
		extract( self::$args );
		$gallery_meta = get_post_meta( get_the_ID(), 'dowp_gallery', 'true' );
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

		?>
		<div class="post-thumbnail-wrap <?php echo esc_attr( $classes ); ?> ">
			<figure class="post-thumbnail">
				<?php
				if ( $thumb_cat ) {
					neuzin_separate_meta( 'post', $thumb_cat );
				}
				if ( ! $single ) {
					the_post_thumbnail( $size, [ 'loading' => 'lazy', 'class' => 'blog-post-image' ] );
				}

				$dataSwiper = [
					'slidesPerView' => 1,
					'speed'         => 300,
					'loop'          => true,
					'autoHeight'    => false,
					'navigation'    => [
						'nextEl' => '.swiper-button-next',
						'prevEl' => '.swiper-button-prev',
					]
				];

				$dir = is_rtl() ? 'rtl' : 'ltr';
				?>
				<div class="raw-swiper-slider">
					<div class="swiper swiper-container" dir="<?php echo esc_attr( $dir ) ?>" data-swiper="<?php echo esc_attr( htmlspecialchars( wp_json_encode( $dataSwiper ) ) ); ?>">
						<div class="swiper-wrapper">
							<?php foreach ( $gallery_ids as $id ) : ?>
								<div class="swiper-slide">
									<?php if ( ! $single ) : ?>
									<a class="post-thumb-link alignwide" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
										<?php endif; ?>
										<?php echo wp_get_attachment_image( $id, $size, [ 'loading' => 'lazy', 'class' => 'blog-post-image' ] ); ?>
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
						<div class="swiper-button-prev"></div>
						<div class="swiper-button-next"></div>
					</div>
				</div>
				<?php edit_post_link( 'Edit' ); ?>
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

		extract(self::$args);

		if ( 'video' === $post_format ) {
			$media_url  = get_post_meta( get_the_ID(), 'dowp_video_url', 'true' );
			$media_icon = 'play';
		} else {
			$media_url  = get_post_meta( get_the_ID(), 'dowp_audio_url', 'true' );
			$media_icon = 'audio';
		}


		?>
		<div class="post-thumbnail-wrap <?php echo esc_attr( $classes ); ?> ">
			<figure class="post-thumbnail">

				<?php
				if ( $thumb_cat ) {
					neuzin_separate_meta( 'post', $thumb_cat );
				}

				if ( has_post_thumbnail() && 'audio' !== $post_format ) {
					the_post_thumbnail( $size, [ 'loading' => 'lazy', 'class' => 'blog-post-image' ] );
					?>
					<a class="dowp-popup-video" href="<?php echo esc_url( $media_url ); ?>">
						<?php Svg::get_svg( $media_icon ); ?>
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
						neuzin_html_all( wp_oembed_get( $media_url ) );
					}
					echo '</div>';
				}
				?>
				<?php if ( ! $single && ! $media_url ) : ?>
					<a class="post-thumb-link alignwide" href="<?php echo esc_url( $media_url ); ?>" aria-hidden="true" tabindex="-1"></a>
				<?php endif; ?>
				<?php edit_post_link( 'Edit' ); ?>
			</figure><!-- .post-thumbnail -->
		</div>
		<?php
		if ( $single ) {
			self::thumb_description();
		}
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
		extract(self::$args);
		?>
		<div class="post-thumbnail-wrap <?php echo esc_attr( $classes ); ?> ">
			<figure class="post-thumbnail">
				<?php
				if ( $thumb_cat ) {
					neuzin_separate_meta( 'post', $thumb_cat );
				}
				?>
				<?php if ( ! $single ) : ?>
				<a class="post-thumb-link alignwide" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
					<?php endif; ?>
					<?php self::thumb_image( $size ); ?>
					<?php the_post_thumbnail( $size, [ 'loading' => 'lazy', 'class' => 'blog-post-image swiper-lazy' ] ); ?>
					<div class="swiper-lazy-preloader swiper-lazy-preloader-white"></div>
					<?php if ( ! $single ) : ?>
				</a>
			<?php endif; ?>
				<?php edit_post_link( 'Edit' ); ?>
			</figure><!-- .post-thumbnail -->
		</div>
		<?php
		if ( $single ) {
			self::thumb_description();
		}
	}

	public static function thumb_image( $size = 'large' ) {
		$thumb_class = 'blog-post-image';
		$thumb_class .= ' swiper-lazy';
		the_post_thumbnail( $size, [ 'loading' => 'lazy', 'class' => $thumb_class ] ); ?>
		<div class="swiper-lazy-preloader swiper-lazy-preloader-white"></div>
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
				<?php Svg::get_svg( 'camera' ); ?>
				<span><?php neuzin_html( wp_get_attachment_caption( $image_id ) ); ?></span>
			</figcaption>
		<?php
		endif;
	}

	/**
	 * Filters whether post thumbnail can be displayed.
	 *
	 * @param bool $show_post_thumbnail Whether to show post thumbnail.
	 *
	 */
	public static function can_show_post_thumbnail() {
		return apply_filters(
			'neuzin_can_show_post_thumbnail',
			! post_password_required() && ! is_attachment() && has_post_thumbnail()
		);
	}
}
