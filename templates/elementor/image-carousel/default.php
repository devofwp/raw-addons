<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
if ( ! defined( 'ABSPATH' ) ) exit;

$layout      = ! empty( $layout ) ? $layout : 'layout-1';
$slides      = ! empty( $slides ) ? $slides : [];
$spv         = ! empty( $slides_per_view ) ? (int) $slides_per_view : 3;
$spv_tablet  = ! empty( $slides_per_view_tablet ) ? (int) $slides_per_view_tablet : 2;
$spv_mobile  = ! empty( $slides_per_view_mobile ) ? (int) $slides_per_view_mobile : 1;
$gap         = isset( $gap ) ? (int) $gap : 24;
$do_loop     = ! empty( $loop ) && 'yes' === $loop;
$do_autoplay = ! empty( $autoplay ) && 'yes' === $autoplay;
$delay       = ! empty( $autoplay_speed ) ? (int) $autoplay_speed : 3500;
$do_arrows   = ! empty( $arrows ) && 'yes' === $arrows;
$do_dots     = ! empty( $pagination ) && 'yes' === $pagination;

$opts = [
	'slidesPerView' => $spv,
	'spaceBetween'  => $gap,
	'loop'          => $do_loop,
	'speed'         => 600,
	'grabCursor'    => true,
	'observer'      => true,
	'observeParents' => true,
	'breakpoints'   => [
		0    => [ 'slidesPerView' => $spv_mobile ],
		768  => [ 'slidesPerView' => $spv_tablet ],
		1024 => [ 'slidesPerView' => $spv ],
	],
];

if ( $do_autoplay ) {
	$opts['autoplay'] = [ 'delay' => $delay, 'disableOnInteraction' => false ];
}
if ( $do_dots ) {
	$opts['__pagination'] = true;
}
if ( $do_arrows ) {
	$opts['__navigation'] = true;
}

$opts_json = wp_json_encode( $opts );
?>
<div class="ic-wrap ic-<?php echo esc_attr( $layout ); ?>">
	<div class="swiper rawadd-swiper" data-rawadd-swiper="<?php echo esc_attr( $opts_json ); ?>">
		<div class="swiper-wrapper">
			<?php foreach ( $slides as $slide ) :
				$img_url   = $slide['image']['url'] ?? '';
				$img_id    = $slide['image']['id'] ?? 0;
				$title     = $slide['title'] ?? '';
				$caption   = $slide['caption'] ?? '';
				$link_url  = $slide['link']['url'] ?? '';
				$link_ext  = ! empty( $slide['link']['is_external'] );
				if ( ! $img_url ) continue;
			?>
				<div class="swiper-slide">
					<div class="ic-card">

						<?php if ( $link_url ) : ?>
							<a class="ic-link" href="<?php echo esc_url( $link_url ); ?>"<?php echo $link_ext ? ' target="_blank" rel="noopener noreferrer"' : ''; ?> aria-label="<?php echo esc_attr( $title ); ?>">
						<?php else : ?>
							<div class="ic-link">
						<?php endif; ?>

							<div class="ic-figure">
								<?php if ( $img_id ) : ?>
									<?php echo wp_get_attachment_image( $img_id, 'large', false, [ 'class' => 'ic-img', 'loading' => 'lazy' ] ); ?>
								<?php else : ?>
									<img class="ic-img" src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy">
								<?php endif; ?>

								<?php if ( in_array( $layout, [ 'layout-2', 'layout-6', 'layout-7', 'layout-9' ], true ) ) : ?>
									<div class="ic-overlay">
										<?php if ( $title ) : ?>
											<h4 class="ic-title"><?php echo esc_html( $title ); ?></h4>
										<?php endif; ?>
										<?php if ( $caption && in_array( $layout, [ 'layout-2', 'layout-7', 'layout-9' ], true ) ) : ?>
											<p class="ic-caption"><?php echo esc_html( $caption ); ?></p>
										<?php endif; ?>
									</div>
								<?php endif; ?>
							</div>

							<?php if ( in_array( $layout, [ 'layout-3', 'layout-5', 'layout-8', 'layout-10' ], true ) ) : ?>
								<div class="ic-body">
									<?php if ( $title ) : ?>
										<h4 class="ic-title"><?php echo esc_html( $title ); ?></h4>
									<?php endif; ?>
									<?php if ( $caption ) : ?>
										<p class="ic-caption"><?php echo esc_html( $caption ); ?></p>
									<?php endif; ?>
								</div>
							<?php endif; ?>

						<?php if ( $link_url ) : ?>
							</a>
						<?php else : ?>
							</div>
						<?php endif; ?>

					</div><!-- .ic-card -->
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
