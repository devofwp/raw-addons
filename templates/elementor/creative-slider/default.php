<?php
if ( ! defined( 'ABSPATH' ) ) exit;

$layout      = ! empty( $layout ) ? $layout : 'layout-1';
$slides      = ! empty( $slides ) ? $slides : [];
$do_loop     = ! empty( $loop ) && 'yes' === $loop;
$do_autoplay = ! empty( $autoplay ) && 'yes' === $autoplay;
$delay       = ! empty( $autoplay_speed ) ? (int) $autoplay_speed : 3500;
$do_arrows   = ! empty( $arrows ) && 'yes' === $arrows;
$do_dots     = ! empty( $pagination ) && 'yes' === $pagination;

// Map layout → Swiper effect options
$effect_map = [
	'layout-1' => [
		'effect'      => 'cube',
		'grabCursor'  => true,
		'cubeEffect'  => [ 'shadow' => true, 'slideShadows' => true, 'shadowOffset' => 20, 'shadowScale' => .94 ],
	],
	'layout-2' => [
		'effect'     => 'flip',
		'grabCursor' => true,
		'flipEffect' => [ 'slideShadows' => true, 'limitRotation' => true ],
	],
	'layout-3' => [
		'effect'           => 'coverflow',
		'grabCursor'       => true,
		'centeredSlides'   => true,
		'slidesPerView'    => 'auto',
		'coverflowEffect'  => [ 'rotate' => 50, 'stretch' => 0, 'depth' => 100, 'modifier' => 1, 'slideShadows' => true ],
	],
	'layout-4' => [
		'effect'      => 'cards',
		'grabCursor'  => true,
		'cardsEffect' => [ 'slideShadows' => true ],
	],
	'layout-5' => [
		'effect' => 'fade',
		'fadeEffect' => [ 'crossFade' => true ],
	],
	'layout-6' => [
		'effect'         => 'creative',
		'creativeEffect' => [
			'prev' => [ 'shadow' => true, 'translate' => [ '-120%', 0, -500 ], 'rotate' => [ 0, 0, -45 ] ],
			'next' => [ 'translate' => [ '120%', 0, -500 ], 'rotate' => [ 0, 0, 45 ] ],
		],
	],
	'layout-7' => [
		'effect'         => 'creative',
		'creativeEffect' => [
			'prev' => [ 'shadow' => true, 'translate' => [ 0, 0, -400 ] ],
			'next' => [ 'translate' => [ '100%', 0, 0 ] ],
		],
	],
	'layout-8' => [
		'effect'         => 'creative',
		'creativeEffect' => [
			'prev' => [ 'shadow' => true, 'translate' => [ '-100%', 0, 0 ] ],
			'next' => [ 'translate' => [ '100%', 0, 0 ] ],
		],
	],
	'layout-9' => [
		'effect'         => 'creative',
		'creativeEffect' => [
			'prev' => [ 'shadow' => true, 'translate' => [ 0, '-100%', 0 ] ],
			'next' => [ 'translate' => [ 0, '100%', 0 ] ],
		],
	],
	'layout-10' => [
		'effect'         => 'creative',
		'creativeEffect' => [
			'prev' => [ 'shadow' => true, 'translate' => [ '-20%', 0, -1 ], 'opacity' => 0 ],
			'next' => [ 'translate' => [ '100%', 0, 0 ] ],
		],
	],
];

$effect_opts = $effect_map[ $layout ] ?? $effect_map['layout-1'];

$opts = array_merge( [
	'slidesPerView'  => 1,
	'loop'           => $do_loop,
	'speed'          => 700,
	'observer'       => true,
	'observeParents' => true,
], $effect_opts );

if ( $do_autoplay ) {
	$opts['autoplay'] = [ 'delay' => $delay, 'disableOnInteraction' => false ];
}
if ( $do_dots )   $opts['__pagination'] = true;
if ( $do_arrows ) $opts['__navigation'] = true;

$opts_json = wp_json_encode( $opts );
?>
<div class="cs-wrap cs-<?php echo esc_attr( $layout ); ?>">
	<div class="swiper rawadd-swiper" data-rawadd-swiper="<?php echo esc_attr( $opts_json ); ?>">
		<div class="swiper-wrapper">
			<?php foreach ( $slides as $slide ) :
				$img_id  = $slide['image']['id'] ?? 0;
				$img_url = $slide['image']['url'] ?? '';
				$title   = $slide['title'] ?? '';
				$caption = $slide['caption'] ?? '';
				$lnk_url = $slide['link']['url'] ?? '';
				$lnk_ext = ! empty( $slide['link']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
			?>
				<div class="swiper-slide cs-slide">
					<?php if ( $lnk_url ) : ?>
						<a class="cs-link" href="<?php echo esc_url( $lnk_url ); ?>"<?php echo $lnk_ext; ?>>
					<?php endif; ?>

						<?php if ( $img_id ) : ?>
							<?php echo wp_get_attachment_image( $img_id, 'large', false, [ 'loading' => 'lazy' ] ); ?>
						<?php elseif ( $img_url ) : ?>
							<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy">
						<?php endif; ?>

						<?php if ( $title || $caption ) : ?>
							<div class="cs-overlay">
								<?php if ( $title ) echo '<h4 class="cs-title">' . esc_html( $title ) . '</h4>'; ?>
								<?php if ( $caption ) echo '<p class="cs-caption">' . esc_html( $caption ) . '</p>'; ?>
							</div>
						<?php endif; ?>

					<?php if ( $lnk_url ) : ?>
						</a>
					<?php endif; ?>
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
