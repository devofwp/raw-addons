<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
if ( ! defined( 'ABSPATH' ) ) exit;

$layout       = ! empty( $layout ) ? $layout : 'layout-1';
$items        = ! empty( $items ) ? $items : [];
$spv          = ! empty( $slides_per_view ) ? (int) $slides_per_view : 2;
$spv_tablet   = ! empty( $slides_per_view_tablet ) ? (int) $slides_per_view_tablet : 1;
$spv_mobile   = ! empty( $slides_per_view_mobile ) ? (int) $slides_per_view_mobile : 1;
$gap          = isset( $gap ) ? (int) $gap : 24;
$do_loop      = ! empty( $loop ) && 'yes' === $loop;
$do_autoplay  = ! empty( $autoplay ) && 'yes' === $autoplay;
$delay        = ! empty( $autoplay_speed ) ? (int) $autoplay_speed : 4000;
$do_arrows    = ! empty( $arrows ) && 'yes' === $arrows;
$do_dots      = ! empty( $pagination ) && 'yes' === $pagination;
$show_rating  = ! empty( $show_rating ) && 'yes' === $show_rating;

$opts = [
	'slidesPerView'  => $spv,
	'spaceBetween'   => $gap,
	'loop'           => $do_loop,
	'speed'          => 600,
	'grabCursor'     => true,
	'observer'       => true,
	'observeParents' => true,
	'breakpoints'    => [
		0    => [ 'slidesPerView' => $spv_mobile ],
		768  => [ 'slidesPerView' => $spv_tablet ],
		1024 => [ 'slidesPerView' => $spv ],
	],
];

if ( $do_autoplay ) {
	$opts['autoplay'] = [ 'delay' => $delay, 'disableOnInteraction' => false ];
}
if ( $do_dots )   $opts['__pagination'] = true;
if ( $do_arrows ) $opts['__navigation'] = true;

$opts_json = wp_json_encode( $opts );

// Layouts where avatar is shown horizontally (left of text)
$avatar_left = in_array( $layout, [ 'layout-2', 'layout-5', 'layout-10' ], true );
// Layouts with large quote mark
$big_quote   = in_array( $layout, [ 'layout-3', 'layout-6', 'layout-7' ], true );
// Layouts showing company logo
$show_logo   = $layout === 'layout-10';
?>
<div class="tec-wrap tec-<?php echo esc_attr( $layout ); ?>">
	<div class="swiper rawadd-swiper" data-rawadd-swiper="<?php echo esc_attr( $opts_json ); ?>">
		<div class="swiper-wrapper">
			<?php foreach ( $items as $item ) :
				$avatar_id  = $item['avatar']['id'] ?? 0;
				$avatar_url = $item['avatar']['url'] ?? '';
				$name       = $item['name'] ?? '';
				$role       = $item['role'] ?? '';
				$company    = $item['company'] ?? '';
				$quote      = $item['quote'] ?? '';
				$rating     = (int) ( $item['rating'] ?? 5 );
				$logo_id    = $item['company_logo']['id'] ?? 0;
				$logo_url   = $item['company_logo']['url'] ?? '';
			?>
				<div class="swiper-slide">
					<div class="tec-card">

						<?php if ( $big_quote ) : ?>
							<span class="tec-quote-mark" aria-hidden="true">"</span>
						<?php endif; ?>

						<?php if ( $show_rating && $rating ) : ?>
							<div class="tec-stars" aria-label="<?php echo esc_attr( $rating ); ?> out of 5 stars">
								<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
									<span class="tec-star<?php echo $i <= $rating ? ' is-filled' : ''; ?>" aria-hidden="true">★</span>
								<?php endfor; ?>
							</div>
						<?php endif; ?>

						<?php if ( $quote ) : ?>
							<p class="tec-quote"><?php echo esc_html( $quote ); ?></p>
						<?php endif; ?>

						<!-- Author row -->
						<div class="tec-author<?php echo $avatar_left ? ' tec-author-inline' : ''; ?>">
							<?php if ( $avatar_id || $avatar_url ) : ?>
								<div class="tec-avatar-wrap">
									<?php if ( $avatar_id ) : ?>
										<?php echo wp_get_attachment_image( $avatar_id, 'thumbnail', false, [ 'class' => 'tec-avatar', 'loading' => 'lazy' ] ); ?>
									<?php else : ?>
										<img class="tec-avatar" src="<?php echo esc_url( $avatar_url ); ?>" alt="<?php echo esc_attr( $name ); ?>" loading="lazy">
									<?php endif; ?>
								</div>
							<?php endif; ?>

							<div class="tec-meta">
								<?php if ( $name ) : ?>
									<strong class="tec-name"><?php echo esc_html( $name ); ?></strong>
								<?php endif; ?>
								<?php if ( $role || $company ) : ?>
									<span class="tec-role"><?php echo esc_html( implode( ', ', array_filter( [ $role, $company ] ) ) ); ?></span>
								<?php endif; ?>
							</div>

							<?php if ( $show_logo && ( $logo_id || $logo_url ) ) : ?>
								<div class="tec-logo-wrap">
									<?php if ( $logo_id ) : ?>
										<?php echo wp_get_attachment_image( $logo_id, 'medium', false, [ 'class' => 'tec-logo', 'loading' => 'lazy' ] ); ?>
									<?php else : ?>
										<img class="tec-logo" src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $company ); ?>" loading="lazy">
									<?php endif; ?>
								</div>
							<?php endif; ?>
						</div>

					</div><!-- .tec-card -->
				</div><!-- .swiper-slide -->
			<?php endforeach; ?>
		</div><!-- .swiper-wrapper -->

		<?php if ( $do_dots ) : ?>
			<div class="swiper-pagination"></div>
		<?php endif; ?>

		<?php if ( $do_arrows ) : ?>
			<div class="swiper-button-prev"></div>
			<div class="swiper-button-next"></div>
		<?php endif; ?>
	</div>
</div>
