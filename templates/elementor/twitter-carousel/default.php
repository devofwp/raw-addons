<?php
/**
 * Twitter Carousel template.
 *
 * @var array $settings
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$layout      = $settings['layout'] ?? 'layout-1';
$token       = trim( $settings['bearer_token'] ?? '' );
$username    = trim( $settings['username'] ?? '' );
$count       = max( 1, min( 15, (int) ( $settings['tweet_count'] ?? 6 ) ) );
$cache_time  = (int) ( $settings['cache_time'] ?? 1800 );
$show_avatar = ( $settings['show_avatar'] ?? 'yes' ) === 'yes';
$spv         = max( 1, (int) ( $settings['slides_per_view'] ?? 1 ) );
$do_loop     = ( $settings['loop'] ?? 'yes' ) === 'yes';
$do_autoplay = ( $settings['autoplay'] ?? '' ) === 'yes';
$do_arrows   = ( $settings['arrows'] ?? 'yes' ) === 'yes';
$do_dots     = ( $settings['pagination'] ?? 'yes' ) === 'yes';
$widget_id   = $settings['_widget_id'] ?? uniqid( 'twc' );

// Font Awesome may not be enqueued (inline-SVG icons experiment), so render through Elementor.
$twc_icon = static function ( $value ) {
	$library = 0 === strpos( $value, 'fab ' ) ? 'fa-brands' : ( 0 === strpos( $value, 'far ' ) ? 'fa-regular' : 'fa-solid' );
	\Elementor\Icons_Manager::render_icon( [ 'value' => $value, 'library' => $library ], [ 'aria-hidden' => 'true' ] );
};

// ---- Fetch tweets ----
$tweets = [];
$author = [];

if ( $token && $username ) {
	$cache_key = 'raw_twc_' . substr( md5( $token . $username ), 0, 12 ) . '_' . $count;
	$cached    = get_transient( $cache_key );

	if ( false !== $cached ) {
		$tweets = $cached['tweets'] ?? [];
		$author = $cached['author'] ?? [];
	} else {
		$uid_key = 'raw_twx_uid_' . substr( md5( $token . $username ), 0, 12 );
		$user    = get_transient( $uid_key );

		if ( false === $user ) {
			$user_resp = wp_remote_get(
				'https://api.twitter.com/2/users/by/username/' . rawurlencode( $username ) . '?user.fields=name,username,profile_image_url',
				[ 'headers' => [ 'Authorization' => 'Bearer ' . $token ], 'timeout' => 15 ]
			);
			if ( ! is_wp_error( $user_resp ) && 200 === wp_remote_retrieve_response_code( $user_resp ) ) {
				$user_body = json_decode( wp_remote_retrieve_body( $user_resp ), true );
				$user      = $user_body['data'] ?? [];
			}
			set_transient( $uid_key, $user ?: [], DAY_IN_SECONDS );
		}

		if ( ! empty( $user['id'] ) ) {
			$tweets_resp = wp_remote_get(
				add_query_arg( [
					'max_results'  => $count,
					'tweet.fields' => 'created_at,public_metrics',
					'exclude'      => 'retweets,replies',
				], 'https://api.twitter.com/2/users/' . $user['id'] . '/tweets' ),
				[ 'headers' => [ 'Authorization' => 'Bearer ' . $token ], 'timeout' => 15 ]
			);
			if ( ! is_wp_error( $tweets_resp ) && 200 === wp_remote_retrieve_response_code( $tweets_resp ) ) {
				$tweets_body = json_decode( wp_remote_retrieve_body( $tweets_resp ), true );
				$tweets      = $tweets_body['data'] ?? [];
			}
			$author = $user;
		}

		set_transient( $cache_key, compact( 'tweets', 'author' ), $cache_time );
	}
}

// ---- Placeholder ----
if ( empty( $tweets ) ) : ?>
<div class="twc-placeholder">
	<div class="twc-ph-icon"><?php $twc_icon( 'fab fa-x-twitter' ); ?></div>
	<p class="twc-ph-text">
		<?php ( ! $token || ! $username )
			? esc_html_e( 'Add your Twitter API Bearer Token and username to display the tweet carousel.', 'raw-addons' )
			: esc_html_e( 'Could not load tweets. Check your Bearer Token and username.', 'raw-addons' );
		?>
	</p>
</div>
<?php return; endif;

$profile_img  = $author['profile_image_url'] ?? '';
$author_name  = $author['name'] ?? $username;
$author_login = '@' . ( $author['username'] ?? $username );

// Slides per view is a responsive control: hand Swiper all three values (mobile-first
// breakpoints) instead of the desktop one alone. Mini Cards default to 3 on desktop
// and Stacked Peek shows a sliver of the next tweet.
$spv_tablet = empty( $settings['slides_per_view_tablet'] ) ? min( $spv, 2 ) : max( 1, (int) $settings['slides_per_view_tablet'] );
$spv_mobile = max( 1, (int) ( $settings['slides_per_view_mobile'] ?? 1 ) );
if ( 'layout-5' === $layout && 1 === $spv ) {
	$spv        = 3;
	$spv_tablet = empty( $settings['slides_per_view_tablet'] ) ? 2 : $spv_tablet;
}
$peek = 'layout-7' === $layout ? 0.15 : 0;

$opts = [
	'slidesPerView'  => $spv_mobile + $peek,
	'breakpoints'    => [
		768  => [ 'slidesPerView' => $spv_tablet + $peek ],
		1025 => [ 'slidesPerView' => $spv + $peek ],
	],
	'spaceBetween'   => 24,
	'loop'           => $do_loop,
	'speed'          => 600,
	'grabCursor'     => true,
	'observer'       => true,
	'observeParents' => true,
];
if ( $do_autoplay ) { $opts['autoplay'] = [ 'delay' => 4000, 'disableOnInteraction' => false ]; }
if ( $do_dots )     { $opts['__pagination'] = true; }
if ( $do_arrows )   { $opts['__navigation'] = true; }

?>
<div class="twc-wrap <?php echo esc_attr( $layout ); ?>">
	<div class="swiper rawadd-swiper" data-rawadd-swiper="<?php echo esc_attr( wp_json_encode( $opts ) ); ?>">
		<div class="swiper-wrapper">
			<?php foreach ( $tweets as $tweet ) :
				$tw_text = $tweet['text'] ?? '';
				$tw_id   = $tweet['id'] ?? '';
				$tw_date = ! empty( $tweet['created_at'] ) ? wp_date( get_option( 'date_format' ), strtotime( $tweet['created_at'] ) ) : '';
				$tw_link = 'https://twitter.com/' . rawurlencode( $username ) . '/status/' . $tw_id;
				$metrics = $tweet['public_metrics'] ?? [];
			?>
			<div class="swiper-slide">
				<div class="twc-slide">
					<div class="twc-slide-header">
						<?php if ( $show_avatar && $profile_img ) : ?>
						<img src="<?php echo esc_url( $profile_img ); ?>" alt="<?php echo esc_attr( $author_name ); ?>" class="twc-avatar" loading="lazy">
						<?php endif; ?>
						<div class="twc-author-info">
							<span class="twc-author-name"><?php echo esc_html( $author_name ); ?></span>
							<span class="twc-author-handle"><?php echo esc_html( $author_login ); ?></span>
						</div>
						<span class="twc-x-icon"><?php $twc_icon( 'fab fa-x-twitter' ); ?></span>
					</div>
					<p class="twc-text"><?php echo wp_kses_post( make_clickable( esc_html( $tw_text ) ) ); ?></p>
					<?php if ( $tw_date ) : ?>
					<div class="twc-footer">
						<a href="<?php echo esc_url( $tw_link ); ?>" target="_blank" rel="noopener noreferrer" class="twc-date"><?php echo esc_html( $tw_date ); ?></a>
						<?php if ( ! empty( $metrics['like_count'] ) ) : ?>
						<span class="twc-likes"><?php $twc_icon( 'far fa-heart' ); ?> <?php echo esc_html( number_format_i18n( $metrics['like_count'] ) ); ?></span>
						<?php endif; ?>
					</div>
					<?php endif; ?>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
		<?php if ( $do_dots ) : ?>
		<div class="swiper-pagination"></div>
		<?php endif; ?>
		<?php if ( $do_arrows ) : ?>
		<div class="swiper-button-prev"></div>
		<div class="swiper-button-next"></div>
		<?php endif; ?>
	</div>
</div>
