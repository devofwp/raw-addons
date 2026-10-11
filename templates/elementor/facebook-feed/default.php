<?php
/**
 * Facebook Feed template.
 *
 * @var array $settings
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$layout        = $settings['layout'] ?? 'layout-1';
$token         = trim( $settings['page_access_token'] ?? '' );
$page_id       = trim( $settings['page_id'] ?? '' );
$post_count    = max( 1, min( 20, (int) ( $settings['post_count'] ?? 6 ) ) );
$cache_time    = (int) ( $settings['cache_time'] ?? 1800 );
$show_media    = ( $settings['show_media'] ?? 'yes' ) === 'yes';
$show_date     = ( $settings['show_date'] ?? 'yes' ) === 'yes';
$excerpt_len   = max( 20, (int) ( $settings['excerpt_length'] ?? 120 ) );

// ---- Fetch posts ----
$posts = [];
if ( $token && $page_id ) {
	$cache_key = 'raw_fbf_' . substr( md5( $token . $page_id ), 0, 12 ) . '_' . $post_count;
	$posts     = get_transient( $cache_key );

	if ( false === $posts ) {
		$api_url  = add_query_arg( [
			'fields'       => 'message,story,full_picture,permalink_url,created_time',
			'limit'        => $post_count,
			'access_token' => $token,
		], 'https://graph.facebook.com/v19.0/' . rawurlencode( $page_id ) . '/posts' );

		$response = wp_remote_get( $api_url, [ 'timeout' => 15 ] );

		if ( ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response ) ) {
			$body  = json_decode( wp_remote_retrieve_body( $response ), true );
			$posts = $body['data'] ?? [];
		}

		set_transient( $cache_key, $posts ?: [], $cache_time );
	}
}

// ---- Placeholder ----
if ( empty( $posts ) ) : ?>
<div class="fbf-wrap fbf-placeholder">
	<div class="fbf-ph-icon"><?php \Elementor\Icons_Manager::render_icon( [ 'value' => 'fab fa-facebook-f', 'library' => 'fa-brands' ], [ 'aria-hidden' => 'true' ] ); ?></div>
	<p class="fbf-ph-text">
		<?php
		if ( ! $token || ! $page_id ) {
			esc_html_e( 'Enter your Facebook Page Access Token and Page ID to display posts.', 'raw-addons' );
		} else {
			esc_html_e( 'Could not load Facebook posts. Check your credentials and permissions.', 'raw-addons' );
		}
		?>
	</p>
</div>
<?php return; endif; ?>

<div class="fbf-wrap <?php echo esc_attr( $layout ); ?>">
	<div class="fbf-grid">
		<?php foreach ( $posts as $idx => $post ) :
			$message   = $post['message'] ?? ( $post['story'] ?? '' );
			$image     = $post['full_picture'] ?? '';
			$permalink = $post['permalink_url'] ?? '#';
			$created   = $post['created_time'] ?? '';
			$date      = $created ? wp_date( get_option( 'date_format' ), strtotime( $created ) ) : '';
			$excerpt   = $message ? ( mb_strlen( $message ) > $excerpt_len ? mb_substr( $message, 0, $excerpt_len ) . '…' : $message ) : '';

			$card_class = 'fbf-card';
			if ( $layout === 'layout-8' && $idx === 0 ) { $card_class .= ' fbf-featured'; }
		?>
		<div class="<?php echo esc_attr( $card_class ); ?>">
			<?php if ( $show_media && $image ) : ?>
			<a href="<?php echo esc_url( $permalink ); ?>" target="_blank" rel="noopener noreferrer" class="fbf-image-link" tabindex="-1">
				<img src="<?php echo esc_url( $image ); ?>" alt="" loading="lazy" class="fbf-image">
			</a>
			<?php endif; ?>
			<div class="fbf-body">
				<div class="fbf-meta">
					<span class="fbf-fb-icon"><?php \Elementor\Icons_Manager::render_icon( [ 'value' => 'fab fa-facebook-f', 'library' => 'fa-brands' ], [ 'aria-hidden' => 'true' ] ); ?></span>
					<?php if ( $show_date && $date ) : ?>
					<time class="fbf-date" datetime="<?php echo esc_attr( $created ); ?>"><?php echo esc_html( $date ); ?></time>
					<?php endif; ?>
				</div>
				<?php if ( $excerpt ) : ?>
				<p class="fbf-message"><?php echo wp_kses_post( make_clickable( esc_html( $excerpt ) ) ); ?></p>
				<?php endif; ?>
				<a href="<?php echo esc_url( $permalink ); ?>" target="_blank" rel="noopener noreferrer" class="fbf-read-more">
					<?php esc_html_e( 'View on Facebook', 'raw-addons' ); ?> &rarr;
				</a>
			</div>
		</div>
		<?php endforeach; ?>
	</div>
</div>
