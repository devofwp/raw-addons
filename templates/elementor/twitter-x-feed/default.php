<?php
/**
 * Twitter/X Feed template.
 *
 * @var array $settings
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$layout       = $settings['layout'] ?? 'layout-1';
$token        = trim( $settings['bearer_token'] ?? '' );
$username     = trim( $settings['username'] ?? '' );
$count        = max( 1, min( 20, (int) ( $settings['tweet_count'] ?? 5 ) ) );
$cache_time   = (int) ( $settings['cache_time'] ?? 1800 );
$show_avatar  = ( $settings['show_avatar'] ?? 'yes' ) === 'yes';
$show_date    = ( $settings['show_date'] ?? 'yes' ) === 'yes';
$show_actions = ( $settings['show_actions'] ?? '' ) === 'yes';

// ---- Fetch tweets ----
$tweets = [];
$author = [];

if ( $token && $username ) {
	$tweet_key = 'raw_twx_' . substr( md5( $token . $username ), 0, 12 ) . '_' . $count;
	$cached    = get_transient( $tweet_key );

	if ( false !== $cached ) {
		$tweets = $cached['tweets'] ?? [];
		$author = $cached['author'] ?? [];
	} else {
		// Step 1: Resolve username → user ID (cached separately for 24hr).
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

		// Step 2: Fetch tweets.
		if ( ! empty( $user['id'] ) ) {
			$tweets_resp = wp_remote_get(
				add_query_arg( [
					'max_results'  => $count,
					'tweet.fields' => 'created_at,public_metrics,entities',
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

		set_transient( $tweet_key, compact( 'tweets', 'author' ), $cache_time );
	}
}

// ---- Placeholder ----
if ( empty( $tweets ) ) : ?>
<div class="twf-placeholder">
	<div class="twf-ph-icon"><i class="fab fa-x-twitter" aria-hidden="true"></i></div>
	<p class="twf-ph-text">
		<?php
		if ( ! $token || ! $username ) {
			esc_html_e( 'Enter your Twitter API Bearer Token and username to display tweets.', 'raw-addons' );
		} else {
			esc_html_e( 'Could not load tweets. Verify your Bearer Token and username, then try again.', 'raw-addons' );
		}
		?>
	</p>
</div>
<?php return; endif;

$profile_img  = $author['profile_image_url'] ?? '';
$author_name  = $author['name'] ?? $username;
$author_login = '@' . ( $author['username'] ?? $username );

?>
<div class="twf-wrap <?php echo esc_attr( $layout ); ?>">
	<?php if ( $layout === 'layout-7' && ! empty( $tweets[0] ) ) :
		$t = $tweets[0];
		$tw_text = $t['text'] ?? '';
		$tw_date = ! empty( $t['created_at'] ) ? wp_date( get_option( 'date_format' ), strtotime( $t['created_at'] ) ) : '';
		$tw_link = 'https://twitter.com/' . rawurlencode( $username ) . '/status/' . $t['id'];
	?>
	<div class="twf-featured-card twf-card">
		<div class="twf-card-header">
			<?php if ( $show_avatar && $profile_img ) : ?>
			<img src="<?php echo esc_url( $profile_img ); ?>" alt="<?php echo esc_attr( $author_name ); ?>" class="twf-avatar" loading="lazy">
			<?php endif; ?>
			<div class="twf-author-info">
				<span class="twf-author-name"><?php echo esc_html( $author_name ); ?></span>
				<span class="twf-author-handle"><?php echo esc_html( $author_login ); ?></span>
			</div>
			<i class="fab fa-x-twitter twf-platform-icon" aria-hidden="true"></i>
		</div>
		<p class="twf-text"><?php echo wp_kses_post( make_clickable( esc_html( $tw_text ) ) ); ?></p>
		<?php if ( $show_date && $tw_date ) : ?>
		<a href="<?php echo esc_url( $tw_link ); ?>" target="_blank" rel="noopener noreferrer" class="twf-date"><?php echo esc_html( $tw_date ); ?></a>
		<?php endif; ?>
	</div>
	<?php else : ?>
	<div class="twf-list">
		<?php foreach ( $tweets as $tweet ) :
			$tw_text    = $tweet['text'] ?? '';
			$tw_id      = $tweet['id'] ?? '';
			$tw_date    = ! empty( $tweet['created_at'] ) ? wp_date( get_option( 'date_format' ), strtotime( $tweet['created_at'] ) ) : '';
			$tw_link    = 'https://twitter.com/' . rawurlencode( $username ) . '/status/' . $tw_id;
			$tw_metrics = $tweet['public_metrics'] ?? [];
		?>
		<div class="twf-card">
			<div class="twf-card-header">
				<?php if ( $show_avatar && $profile_img ) : ?>
				<img src="<?php echo esc_url( $profile_img ); ?>" alt="<?php echo esc_attr( $author_name ); ?>" class="twf-avatar" loading="lazy">
				<?php endif; ?>
				<div class="twf-author-info">
					<span class="twf-author-name"><?php echo esc_html( $author_name ); ?></span>
					<span class="twf-author-handle"><?php echo esc_html( $author_login ); ?></span>
				</div>
				<i class="fab fa-x-twitter twf-platform-icon" aria-hidden="true"></i>
			</div>
			<p class="twf-text"><?php echo wp_kses_post( make_clickable( esc_html( $tw_text ) ) ); ?></p>
			<div class="twf-footer">
				<?php if ( $show_date && $tw_date ) : ?>
				<a href="<?php echo esc_url( $tw_link ); ?>" target="_blank" rel="noopener noreferrer" class="twf-date"><?php echo esc_html( $tw_date ); ?></a>
				<?php endif; ?>
				<?php if ( $show_actions && $tw_id ) : ?>
				<div class="twf-actions">
					<a href="https://twitter.com/intent/like?tweet_id=<?php echo esc_attr( $tw_id ); ?>" target="_blank" rel="noopener noreferrer" class="twf-action">
						<i class="far fa-heart" aria-hidden="true"></i>
						<?php if ( ! empty( $tw_metrics['like_count'] ) ) echo esc_html( number_format_i18n( $tw_metrics['like_count'] ) ); ?>
					</a>
					<a href="https://twitter.com/intent/retweet?tweet_id=<?php echo esc_attr( $tw_id ); ?>" target="_blank" rel="noopener noreferrer" class="twf-action">
						<i class="fas fa-retweet" aria-hidden="true"></i>
						<?php if ( ! empty( $tw_metrics['retweet_count'] ) ) echo esc_html( number_format_i18n( $tw_metrics['retweet_count'] ) ); ?>
					</a>
				</div>
				<?php endif; ?>
			</div>
		</div>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
</div>
