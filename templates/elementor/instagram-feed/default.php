<?php
/**
 * Instagram Feed template.
 *
 * @var array $settings
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$layout       = $settings['layout'] ?? 'layout-1';
$token        = trim( $settings['access_token'] ?? '' );
$count        = max( 1, (int) ( $settings['media_count'] ?? 9 ) );
$cache_time   = (int) ( $settings['cache_time'] ?? 1800 );
$show_caption = ( $settings['show_caption'] ?? '' ) === 'yes';
$open_in      = $settings['open_in'] ?? 'instagram';

// ---- Fetch posts ----
$posts = [];
if ( $token ) {
	$cache_key = 'raw_igf_' . substr( md5( $token ), 0, 12 ) . '_' . $count;
	$posts     = get_transient( $cache_key );

	if ( false === $posts ) {
		$api_url  = add_query_arg( [
			'fields'       => 'id,caption,media_type,media_url,thumbnail_url,permalink,timestamp',
			'limit'        => $count,
			'access_token' => $token,
		], 'https://graph.instagram.com/me/media' );

		$response = wp_remote_get( $api_url, [ 'timeout' => 15 ] );

		if ( ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response ) ) {
			$body  = json_decode( wp_remote_retrieve_body( $response ), true );
			$posts = $body['data'] ?? [];
		}

		// Cache even empty results to avoid repeated failed requests.
		set_transient( $cache_key, $posts ?: [], $cache_time );
	}
}

// ---- Placeholder (no token or API error) ----
if ( empty( $posts ) ) {
	$is_editor = \Elementor\Plugin::$instance->editor->is_edit_mode();
	?>
	<div class="igf-wrap igf-placeholder">
		<div class="igf-ph-icon"><?php \Elementor\Icons_Manager::render_icon( [ 'value' => 'fab fa-instagram', 'library' => 'fa-brands' ], [ 'aria-hidden' => 'true' ] ); ?></div>
		<p class="igf-ph-text">
			<?php if ( $token ) : ?>
				<?php esc_html_e( 'Could not load Instagram posts. Check your Access Token or try refreshing.', 'raw-addons' ); ?>
			<?php else : ?>
				<?php esc_html_e( 'Add your Instagram Access Token in the widget settings to display your feed.', 'raw-addons' ); ?>
			<?php endif; ?>
		</p>
		<div class="igf-ph-grid">
			<?php for ( $i = 0; $i < min( $count, 9 ); $i++ ) : ?>
			<div class="igf-ph-item"></div>
			<?php endfor; ?>
		</div>
	</div>
	<?php
	return;
}

// ---- Render ----
$target = $open_in === 'instagram' ? ' target="_blank" rel="noopener noreferrer"' : ( $open_in === 'new_tab' ? ' target="_blank" rel="noopener noreferrer"' : '' );

?>
<div class="igf-wrap <?php echo esc_attr( $layout ); ?>">
	<div class="igf-grid">
		<?php foreach ( $posts as $idx => $post ) :
			$media_type = $post['media_type'] ?? 'IMAGE';
			$img_url    = ( $media_type === 'VIDEO' ) ? ( $post['thumbnail_url'] ?? '' ) : ( $post['media_url'] ?? '' );
			$permalink  = $post['permalink'] ?? '#';
			$caption    = $post['caption'] ?? '';
			$timestamp  = $post['timestamp'] ?? '';
			$date       = $timestamp ? wp_date( get_option( 'date_format' ), strtotime( $timestamp ) ) : '';

			$link_url   = ( $open_in === 'instagram' || $open_in === 'new_tab' ) ? $permalink : '';

			if ( ! $img_url ) {
				continue;
			}

			$item_class = 'igf-item';
			if ( $layout === 'layout-10' && $idx === 0 ) { $item_class .= ' igf-featured'; }
		?>
		<div class="<?php echo esc_attr( $item_class ); ?>">
			<?php if ( $link_url ) : ?>
			<a href="<?php echo esc_url( $link_url ); ?>"<?php echo $target; // phpcs:ignore ?> class="igf-link" aria-label="<?php echo esc_attr( wp_trim_words( $caption, 5, '...' ) ?: esc_html__( 'View on Instagram', 'raw-addons' ) ); ?>">
			<?php endif; ?>
				<img src="<?php echo esc_url( $img_url ); ?>"
					alt="<?php echo esc_attr( wp_trim_words( $caption, 8, '...' ) ); ?>"
					loading="lazy"
					class="igf-img">
				<?php if ( $media_type === 'VIDEO' ) : ?>
				<span class="igf-video-badge" aria-hidden="true"><?php \Elementor\Icons_Manager::render_icon( [ 'value' => 'fas fa-play', 'library' => 'fa-solid' ], [ 'aria-hidden' => 'true' ] ); ?></span>
				<?php endif; ?>
				<div class="igf-overlay">
					<?php if ( $show_caption && $caption ) : ?>
					<p class="igf-caption"><?php echo esc_html( wp_trim_words( $caption, 12, '...' ) ); ?></p>
					<?php endif; ?>
					<?php if ( $date ) : ?>
					<span class="igf-date"><?php echo esc_html( $date ); ?></span>
					<?php endif; ?>
				</div>
			<?php if ( $link_url ) : ?>
			</a>
			<?php endif; ?>
			<?php if ( $show_caption && $layout === 'layout-6' && $caption ) : ?>
			<p class="igf-card-caption"><?php echo esc_html( wp_trim_words( $caption, 15, '...' ) ); ?></p>
			<?php endif; ?>
		</div>
		<?php endforeach; ?>
	</div>
</div>
