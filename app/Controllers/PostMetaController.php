<?php

namespace RawAddons\Controllers;

defined( 'ABSPATH' ) || exit;

use RawAddons\Traits\SingletonTraits;

class PostMetaController {
	use SingletonTraits;

	const META_FORMAT       = 'raw_addons_post_format';
	const META_VIDEO        = 'raw_addons_video_url';
	const META_AUDIO        = 'raw_addons_audio_url';
	const META_GALLERY      = 'raw_addons_gallery';
	const META_IMG_POSITION = 'raw_addons_img_position';
	const NONCE_ACTION      = 'raw_addons_post_format_meta_action';
	const NONCE_NAME        = 'raw_addons_post_format_nonce';
	const POST_TYPES        = [ 'post' ];

	public function __construct() {
		add_action( 'add_meta_boxes', [ $this, 'register_meta_box' ] );
		add_action( 'save_post', [ $this, 'save_meta' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_assets' ] );
	}

	public function register_meta_box() {
		foreach ( self::POST_TYPES as $post_type ) {
			add_meta_box(
				'raw_addons_post_format',
				__( 'Post Format Settings', 'raw-addons' ),
				[ $this, 'render_meta_box' ],
				$post_type,
				'side',
				'high'
			);
		}
	}

	public function enqueue_assets( $hook ) {
		if ( ! in_array( $hook, [ 'post.php', 'post-new.php' ], true ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( ! $screen || ! in_array( $screen->post_type, self::POST_TYPES, true ) ) {
			return;
		}
		wp_enqueue_media();
	}

	public function render_meta_box( $post ) {
		wp_nonce_field( self::NONCE_ACTION, self::NONCE_NAME );

		$format       = get_post_meta( $post->ID, self::META_FORMAT, true ) ?: 'standard';
		$video_url    = get_post_meta( $post->ID, self::META_VIDEO, true );
		$audio_url    = get_post_meta( $post->ID, self::META_AUDIO, true );
		$gallery      = get_post_meta( $post->ID, self::META_GALLERY, true );
		$img_position = get_post_meta( $post->ID, self::META_IMG_POSITION, true )
			?: apply_filters( 'rawadd_default_thumb_position', 'center-center' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Plugin prefix rawadd; name kept for existing integrations.

		$gallery_ids = is_array( $gallery )
			? array_map( 'absint', $gallery )
			: array_filter( array_map( 'absint', explode( ',', (string) $gallery ) ) );

		$formats = [
			'standard' => __( 'Standard', 'raw-addons' ),
			'video'    => __( 'Video', 'raw-addons' ),
			'audio'    => __( 'Audio', 'raw-addons' ),
			'gallery'  => __( 'Gallery', 'raw-addons' ),
		];

		$positions = apply_filters( 'rawadd_single_image_position', [ // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Plugin prefix rawadd; name kept for existing integrations.
			'center-center' => __( 'Center Center', 'raw-addons' ),
			'center-top'    => __( 'From Top', 'raw-addons' ),
			'center-bottom' => __( 'From Bottom', 'raw-addons' ),
			'center-15'     => __( 'From Top 15%', 'raw-addons' ),
			'center-25'     => __( 'From Top 25%', 'raw-addons' ),
			'center-35'     => __( 'From Top 35%', 'raw-addons' ),
		] );
		?>
		<div class="raw-addons-meta">
			<p>
				<label for="<?php echo esc_attr( self::META_FORMAT ); ?>">
					<strong><?php esc_html_e( 'Post Format', 'raw-addons' ); ?></strong>
				</label>
				<select name="<?php echo esc_attr( self::META_FORMAT ); ?>"
				        id="<?php echo esc_attr( self::META_FORMAT ); ?>"
				        class="widefat raw-addons-format-select">
					<?php foreach ( $formats as $value => $label ) : ?>
						<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $format, $value ); ?>>
							<?php echo esc_html( $label ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</p>

			<p class="raw-addons-conditional" data-show-when="video">
				<label for="<?php echo esc_attr( self::META_VIDEO ); ?>">
					<strong><?php esc_html_e( 'Video URL', 'raw-addons' ); ?></strong>
				</label>
				<input type="url"
				       name="<?php echo esc_attr( self::META_VIDEO ); ?>"
				       id="<?php echo esc_attr( self::META_VIDEO ); ?>"
				       class="widefat"
				       value="<?php echo esc_attr( $video_url ); ?>"
				       placeholder="<?php esc_attr_e( 'Enter Video URL', 'raw-addons' ); ?>">
				<span class="description">
					<?php esc_html_e( 'Enter video link from youtube, vimeo or any .mp4 link.', 'raw-addons' ); ?>
				</span>
			</p>

			<p class="raw-addons-conditional" data-show-when="audio">
				<label for="<?php echo esc_attr( self::META_AUDIO ); ?>">
					<strong><?php esc_html_e( 'Audio URL', 'raw-addons' ); ?></strong>
				</label>
				<input type="url"
				       name="<?php echo esc_attr( self::META_AUDIO ); ?>"
				       id="<?php echo esc_attr( self::META_AUDIO ); ?>"
				       class="widefat"
				       value="<?php echo esc_attr( $audio_url ); ?>"
				       placeholder="<?php esc_attr_e( 'Enter Audio URL', 'raw-addons' ); ?>">
				<span class="description">
					<?php esc_html_e( 'Enter audio link from soundcloud, spotify or any .mp3 link.', 'raw-addons' ); ?>
				</span>
			</p>

			<div class="raw-addons-conditional" data-show-when="gallery">
				<label><strong><?php esc_html_e( 'Choose Gallery', 'raw-addons' ); ?></strong></label>
				<input type="hidden"
				       name="<?php echo esc_attr( self::META_GALLERY ); ?>"
				       id="raw_addons_gallery_input"
				       value="<?php echo esc_attr( implode( ',', $gallery_ids ) ); ?>">
				<ul id="raw_addons_gallery_preview" class="raw-addons-gallery-preview">
					<?php foreach ( $gallery_ids as $id ) :
						$thumb = wp_get_attachment_image( $id, 'thumbnail' );
						if ( ! $thumb ) {
							continue;
						}
						?>
						<li data-id="<?php echo esc_attr( $id ); ?>">
							<?php echo $thumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core wp_get_attachment_image() returns escaped markup; wp_kses_post() would strip srcset/sizes/decoding. ?>
							<button type="button" class="raw-addons-gallery-remove" aria-label="<?php esc_attr_e( 'Remove', 'raw-addons' ); ?>">&times;</button>
						</li>
					<?php endforeach; ?>
				</ul>
				<button type="button" class="button raw-addons-gallery-select">
					<?php esc_html_e( 'Add / Edit Images', 'raw-addons' ); ?>
				</button>
				<span class="description"><?php esc_html_e( 'Choose gallery images', 'raw-addons' ); ?></span>
			</div>

			<p>
				<label for="<?php echo esc_attr( self::META_IMG_POSITION ); ?>">
					<strong><?php esc_html_e( 'Image Position', 'raw-addons' ); ?></strong>
				</label>
				<select name="<?php echo esc_attr( self::META_IMG_POSITION ); ?>"
				        id="<?php echo esc_attr( self::META_IMG_POSITION ); ?>"
				        class="widefat">
					<?php foreach ( $positions as $value => $label ) : ?>
						<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $img_position, $value ); ?>>
							<?php echo esc_html( $label ); ?>
						</option>
					<?php endforeach; ?>
				</select>
				<span class="description">
					<?php esc_html_e( 'Change image y-position. Applies everywhere this post is shown.', 'raw-addons' ); ?>
				</span>
			</p>
		</div>

		<style>
			.raw-addons-meta .raw-addons-conditional { display: none; margin-top: 10px; }
			/* Fit the editor sidebar: selects there are content-box, so width:100% plus padding overflowed. */
			.raw-addons-meta select, .raw-addons-meta input[type="url"], .raw-addons-meta input[type="text"] { box-sizing: border-box; max-width: 100%; }
			.raw-addons-gallery-preview { display: flex; flex-wrap: wrap; gap: 6px; margin: 10px 0; padding: 0; list-style: none; }
			.raw-addons-gallery-preview li { position: relative; width: 60px; height: 60px; }
			.raw-addons-gallery-preview img { width: 100%; height: 100%; object-fit: cover; display: block; border-radius: 3px; }
			.raw-addons-gallery-remove { position: absolute; top: -6px; right: -6px; width: 18px; height: 18px; border: 0; border-radius: 50%; background: #d63638; color: #fff; cursor: pointer; line-height: 1; padding: 0; font-size: 14px; }
		</style>

		<script>
			(function ($) {
				$(function () {
					var $wrap = $('.raw-addons-meta');
					if (!$wrap.length) return;

					function toggleConditionals() {
						var format = $wrap.find('.raw-addons-format-select').val();
						$wrap.find('.raw-addons-conditional').each(function () {
							$(this).toggle($(this).attr('data-show-when') === format);
						});
					}

					$wrap.on('change', '.raw-addons-format-select', toggleConditionals);
					toggleConditionals();

					var frame;
					$wrap.on('click', '.raw-addons-gallery-select', function (e) {
						e.preventDefault();

						frame = wp.media({
							title: '<?php echo esc_js( __( 'Select Gallery Images', 'raw-addons' ) ); ?>',
							button: { text: '<?php echo esc_js( __( 'Use these images', 'raw-addons' ) ); ?>' },
							multiple: true,
							library: { type: 'image' }
						});

						frame.on('open', function () {
							var selection = frame.state().get('selection');
							var existing = ($('#raw_addons_gallery_input').val() || '').split(',').filter(Boolean);
							existing.forEach(function (id) {
								var attachment = wp.media.attachment(id);
								attachment.fetch();
								selection.add(attachment);
							});
						});

						frame.on('select', function () {
							var ids = [];
							var $preview = $('#raw_addons_gallery_preview').empty();
							frame.state().get('selection').each(function (att) {
								var a = att.toJSON();
								ids.push(a.id);
								var thumb = (a.sizes && a.sizes.thumbnail) ? a.sizes.thumbnail.url : a.url;
								$preview.append(
									'<li data-id="' + a.id + '">' +
									'<img src="' + thumb + '" alt="">' +
									'<button type="button" class="raw-addons-gallery-remove">&times;</button>' +
									'</li>'
								);
							});
							$('#raw_addons_gallery_input').val(ids.join(','));
						});

						frame.open();
					});

					$wrap.on('click', '.raw-addons-gallery-remove', function () {
						$(this).closest('li').remove();
						var ids = $('#raw_addons_gallery_preview li').map(function () {
							return $(this).data('id');
						}).get();
						$('#raw_addons_gallery_input').val(ids.join(','));
					});
				});
			})(jQuery);
		</script>
		<?php
	}

	public function save_meta( $post_id ) {
		if ( ! isset( $_POST[ self::NONCE_NAME ] )
		     || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ self::NONCE_NAME ] ) ), self::NONCE_ACTION ) ) {
			return;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( wp_is_post_revision( $post_id ) ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$format = isset( $_POST[ self::META_FORMAT ] )
			? sanitize_key( wp_unslash( $_POST[ self::META_FORMAT ] ) )
			: 'standard';
		if ( ! array_key_exists( $format, get_post_format_strings() ) ) {
			$format = 'standard';
		}
		update_post_meta( $post_id, self::META_FORMAT, $format );

		$video = isset( $_POST[ self::META_VIDEO ] )
			? esc_url_raw( wp_unslash( $_POST[ self::META_VIDEO ] ) )
			: '';
		update_post_meta( $post_id, self::META_VIDEO, $video );

		$audio = isset( $_POST[ self::META_AUDIO ] )
			? esc_url_raw( wp_unslash( $_POST[ self::META_AUDIO ] ) )
			: '';
		update_post_meta( $post_id, self::META_AUDIO, $audio );

		$gallery_raw = isset( $_POST[ self::META_GALLERY ] ) ? sanitize_text_field( wp_unslash( $_POST[ self::META_GALLERY ] ) ) : '';
		$gallery_ids = array_values( array_filter( array_map( 'absint', explode( ',', (string) $gallery_raw ) ) ) );
		update_post_meta( $post_id, self::META_GALLERY, $gallery_ids );

		$position = isset( $_POST[ self::META_IMG_POSITION ] )
			? sanitize_text_field( wp_unslash( $_POST[ self::META_IMG_POSITION ] ) )
			: '';
		update_post_meta( $post_id, self::META_IMG_POSITION, $position );
	}
}
