<?php

namespace RawAddons\Controllers;

defined( 'ABSPATH' ) || exit;

use RawAddons\Helper\MetaBoxUi;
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
		MetaBoxUi::styles();
		?>
		<div class="rawmb raw-addons-meta">
			<div class="rawmb-f">
				<label class="rawmb-l" for="<?php echo esc_attr( self::META_FORMAT ); ?>"><?php esc_html_e( 'Post Format', 'raw-addons' ); ?></label>
				<select name="<?php echo esc_attr( self::META_FORMAT ); ?>" id="<?php echo esc_attr( self::META_FORMAT ); ?>" class="raw-addons-format-select">
					<?php foreach ( $formats as $value => $label ) : ?>
						<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $format, $value ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="rawmb-sub raw-addons-conditional" data-show-when="video" hidden>
				<div class="rawmb-f">
					<label class="rawmb-l" for="<?php echo esc_attr( self::META_VIDEO ); ?>"><?php esc_html_e( 'Video URL', 'raw-addons' ); ?></label>
					<input type="url" name="<?php echo esc_attr( self::META_VIDEO ); ?>" id="<?php echo esc_attr( self::META_VIDEO ); ?>" value="<?php echo esc_attr( $video_url ); ?>" placeholder="https://">
					<p class="rawmb-help"><?php esc_html_e( 'A YouTube or Vimeo link, or any .mp4 file.', 'raw-addons' ); ?></p>
				</div>
			</div>

			<div class="rawmb-sub raw-addons-conditional" data-show-when="audio" hidden>
				<div class="rawmb-f">
					<label class="rawmb-l" for="<?php echo esc_attr( self::META_AUDIO ); ?>"><?php esc_html_e( 'Audio URL', 'raw-addons' ); ?></label>
					<input type="url" name="<?php echo esc_attr( self::META_AUDIO ); ?>" id="<?php echo esc_attr( self::META_AUDIO ); ?>" value="<?php echo esc_attr( $audio_url ); ?>" placeholder="https://">
					<p class="rawmb-help"><?php esc_html_e( 'A SoundCloud or Spotify link, or any .mp3 file.', 'raw-addons' ); ?></p>
				</div>
			</div>

			<div class="rawmb-sub raw-addons-conditional" data-show-when="gallery" hidden>
				<div class="rawmb-f">
					<span class="rawmb-l"><?php esc_html_e( 'Gallery', 'raw-addons' ); ?></span>
					<input type="hidden" name="<?php echo esc_attr( self::META_GALLERY ); ?>" id="raw_addons_gallery_input" value="<?php echo esc_attr( implode( ',', $gallery_ids ) ); ?>">
					<ul id="raw_addons_gallery_preview" class="raw-addons-gallery-preview">
						<?php
						foreach ( $gallery_ids as $id ) :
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
					<div class="rawmb-actions">
						<button type="button" class="button raw-addons-gallery-select"><?php esc_html_e( 'Add / Edit Images', 'raw-addons' ); ?></button>
					</div>
				</div>
			</div>

			<div class="rawmb-f">
				<label class="rawmb-l" for="<?php echo esc_attr( self::META_IMG_POSITION ); ?>"><?php esc_html_e( 'Image Position', 'raw-addons' ); ?></label>
				<select name="<?php echo esc_attr( self::META_IMG_POSITION ); ?>" id="<?php echo esc_attr( self::META_IMG_POSITION ); ?>">
					<?php foreach ( $positions as $value => $label ) : ?>
						<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $img_position, $value ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
				<p class="rawmb-help"><?php esc_html_e( 'Which part of the featured image stays in view when it is cropped. Applies everywhere this post is shown.', 'raw-addons' ); ?></p>
			</div>
		</div>

		<style>
			.raw-addons-gallery-preview { display: flex; flex-wrap: wrap; gap: 8px; margin: 0; padding: 0; list-style: none; }
			.raw-addons-gallery-preview:empty { display: none; }
			.raw-addons-gallery-preview li { position: relative; width: 56px; height: 56px; margin: 0; }
			.raw-addons-gallery-preview img { display: block; width: 100%; height: 100%; object-fit: cover; border-radius: 6px; }
			.raw-addons-gallery-remove { position: absolute; top: -6px; right: -6px; width: 18px; height: 18px; padding: 0; border: 0; border-radius: 50%; background: #d63638; color: #fff; font-size: 14px; line-height: 1; cursor: pointer; }
		</style>

		<script>
			(function ($) {
				$(function () {
					var $wrap = $('.raw-addons-meta');
					if (!$wrap.length) return;

					function toggleConditionals() {
						var format = $wrap.find('.raw-addons-format-select').val();
						$wrap.find('.raw-addons-conditional').each(function () {
							this.hidden = $(this).attr('data-show-when') !== format;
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
								// Build nodes, not an HTML string: the URL comes from attachment data.
								$('<li>').attr('data-id', parseInt(a.id, 10))
									.append($('<img alt="">').attr('src', thumb))
									.append($('<button type="button" class="raw-addons-gallery-remove">&times;</button>').attr('aria-label', '<?php echo esc_js( __( 'Remove', 'raw-addons' ) ); ?>'))
									.appendTo($preview);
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
