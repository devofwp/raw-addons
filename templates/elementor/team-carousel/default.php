<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
if ( ! defined( 'ABSPATH' ) ) exit;

$layout      = ! empty( $layout ) ? $layout : 'layout-1';
$members     = ! empty( $members ) ? $members : [];
$spv         = ! empty( $slides_per_view ) ? (int) $slides_per_view : 3;
$spv_tablet  = ! empty( $slides_per_view_tablet ) ? (int) $slides_per_view_tablet : 2;
$spv_mobile  = ! empty( $slides_per_view_mobile ) ? (int) $slides_per_view_mobile : 1;
// The full-width banner (photo beside a 40px-padded body) only works one per view.
if ( 'layout-9' === $layout ) {
	$spv = $spv_tablet = $spv_mobile = 1;
}
$gap         = isset( $gap ) ? (int) $gap : 24;
$do_loop     = ! empty( $loop ) && 'yes' === $loop;
$do_autoplay = ! empty( $autoplay ) && 'yes' === $autoplay;
$delay       = ! empty( $autoplay_speed ) ? (int) $autoplay_speed : 4000;
$do_arrows   = ! empty( $arrows ) && 'yes' === $arrows;
$do_dots     = ! empty( $pagination ) && 'yes' === $pagination;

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

$socials = [
	'facebook'  => [ 'icon' => 'fab fa-facebook-f',  'label' => 'Facebook' ],
	'twitter'   => [ 'icon' => 'fab fa-x-twitter',    'label' => 'Twitter' ],
	'linkedin'  => [ 'icon' => 'fab fa-linkedin-in',  'label' => 'LinkedIn' ],
	'instagram' => [ 'icon' => 'fab fa-instagram',    'label' => 'Instagram' ],
];

$is_horizontal = $layout === 'layout-3';
?>
<div class="tc-wrap tc-<?php echo esc_attr( $layout ); ?>">
	<div class="swiper rawadd-swiper" data-rawadd-swiper="<?php echo esc_attr( $opts_json ); ?>">
		<div class="swiper-wrapper">
			<?php foreach ( $members as $m ) :
				$photo_url = $m['photo']['url'] ?? '';
				$photo_id  = $m['photo']['id'] ?? 0;
				$name      = $m['name'] ?? '';
				$position  = $m['position'] ?? '';
				$bio       = $m['bio'] ?? '';
				$link_url  = $m['link']['url'] ?? '';
				$link_ext  = ! empty( $m['link']['is_external'] );
			?>
				<div class="swiper-slide">
					<div class="tc-card">

						<?php if ( $is_horizontal ) : ?>
							<!-- Horizontal card: photo left, text right -->
							<div class="tc-horizontal">
								<div class="tc-photo-wrap">
									<?php if ( $photo_id ) : ?>
										<?php echo wp_get_attachment_image( $photo_id, 'medium', false, [ 'class' => 'tc-photo', 'loading' => 'lazy' ] ); ?>
									<?php elseif ( $photo_url ) : ?>
										<img class="tc-photo" src="<?php echo esc_url( $photo_url ); ?>" alt="<?php echo esc_attr( $name ); ?>" loading="lazy">
									<?php endif; ?>
								</div>
								<div class="tc-body">
									<?php if ( $name ) : ?>
										<h4 class="tc-name"><?php echo esc_html( $name ); ?></h4>
									<?php endif; ?>
									<?php if ( $position ) : ?>
										<p class="tc-position"><?php echo esc_html( $position ); ?></p>
									<?php endif; ?>
									<?php if ( $bio ) : ?>
										<p class="tc-bio"><?php echo esc_html( $bio ); ?></p>
									<?php endif; ?>
								</div>
							</div>

						<?php else : ?>
							<!-- Vertical card: standard layout -->
							<div class="tc-photo-wrap">
								<?php if ( $photo_id ) : ?>
									<?php echo wp_get_attachment_image( $photo_id, 'medium', false, [ 'class' => 'tc-photo', 'loading' => 'lazy' ] ); ?>
								<?php elseif ( $photo_url ) : ?>
									<img class="tc-photo" src="<?php echo esc_url( $photo_url ); ?>" alt="<?php echo esc_attr( $name ); ?>" loading="lazy">
								<?php endif; ?>

								<?php if ( $layout === 'layout-4' ) : ?>
									<div class="tc-overlay">
										<?php if ( $bio ) : ?>
											<p class="tc-bio"><?php echo esc_html( $bio ); ?></p>
										<?php endif; ?>
									</div>
								<?php endif; ?>
							</div>

							<div class="tc-body">
								<?php if ( $name ) : ?>
									<?php if ( $link_url ) : ?>
										<a href="<?php echo esc_url( $link_url ); ?>"<?php echo $link_ext ? ' target="_blank" rel="noopener noreferrer"' : ''; ?> class="tc-name-link">
											<h4 class="tc-name"><?php echo esc_html( $name ); ?></h4>
										</a>
									<?php else : ?>
										<h4 class="tc-name"><?php echo esc_html( $name ); ?></h4>
									<?php endif; ?>
								<?php endif; ?>
								<?php if ( $position ) : ?>
									<p class="tc-position"><?php echo esc_html( $position ); ?></p>
								<?php endif; ?>
								<?php if ( $bio && ! in_array( $layout, [ 'layout-1', 'layout-2', 'layout-4', 'layout-6', 'layout-9', 'layout-10' ], true ) ) : ?>
									<p class="tc-bio"><?php echo esc_html( $bio ); ?></p>
								<?php endif; ?>
							</div>
						<?php endif; ?>

						<!-- Social links -->
						<?php
						$has_social = false;
						foreach ( $socials as $key => $s ) {
							if ( ! empty( $m[ $key ]['url'] ) ) { $has_social = true; break; }
						}
						?>
						<?php if ( $has_social ) : ?>
							<div class="tc-social">
								<?php foreach ( $socials as $key => $s ) :
									if ( empty( $m[ $key ]['url'] ) ) continue;
									$s_ext = ! empty( $m[ $key ]['is_external'] );
								?>
									<a href="<?php echo esc_url( $m[ $key ]['url'] ); ?>"<?php echo $s_ext ? ' target="_blank" rel="noopener noreferrer"' : ''; ?> aria-label="<?php echo esc_attr( $s['label'] ); ?>">
										<?php
										// Through Elementor's icon manager: inline SVG when that
										// experiment is on, and it loads the brands font when not
										// (a bare <i class="fab …"> rendered as an empty circle).
										\Elementor\Icons_Manager::render_icon( [ 'value' => $s['icon'], 'library' => 'fa-brands' ], [ 'aria-hidden' => 'true' ] );
										?>
									</a>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>

					</div><!-- .tc-card -->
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
