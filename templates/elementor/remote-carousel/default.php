<?php
if ( ! defined( 'ABSPATH' ) ) exit;

$layout      = ! empty( $layout ) ? $layout : 'layout-1';
$slides      = ! empty( $slides ) ? $slides : [];
$do_loop     = ! empty( $loop ) && 'yes' === $loop;
$do_autoplay = ! empty( $autoplay ) && 'yes' === $autoplay;
$delay       = ! empty( $autoplay_speed ) ? (int) $autoplay_speed : 4000;
$do_arrows   = ! empty( $main_arrows ) && 'yes' === $main_arrows;
$widget_id   = ! empty( $_widget_id ) ? $_widget_id : uniqid( 'rc-' );

$count = count( $slides );

// Layouts with sidebar thumbs need horizontal flex layout
$is_sidebar = in_array( $layout, [ 'layout-2', 'layout-3' ], true );
// Layouts with no Swiper thumbs (custom JS navigation)
$no_swiper_thumbs = in_array( $layout, [ 'layout-4', 'layout-5', 'layout-6', 'layout-8', 'layout-10' ], true );

$main_opts = [
	'slidesPerView'  => 1,
	'loop'           => $do_loop,
	'speed'          => 600,
	'observer'       => true,
	'observeParents' => true,
];
if ( $do_autoplay ) {
	$main_opts['autoplay'] = [ 'delay' => $delay, 'disableOnInteraction' => false ];
}
if ( $do_arrows ) {
	$main_opts['__navigation'] = true;
}

$thumb_opts = [
	'slidesPerView'  => 'auto',
	'spaceBetween'   => 8,
	'watchSlidesProgress' => true,
	'observer'       => true,
	'observeParents' => true,
	'freeMode'       => true,
];

$cfg = wp_json_encode( [
	'widgetId'       => $widget_id,
	'layout'         => $layout,
	'loop'           => $do_loop,
	'mainOpts'       => $main_opts,
	'thumbOpts'      => $no_swiper_thumbs ? null : $thumb_opts,
] );
?>
<div class="rc-wrap rc-<?php echo esc_attr( $layout ); ?><?php echo $is_sidebar ? ' rc-sidebar' : ''; ?>"
	data-rc="<?php echo esc_attr( $cfg ); ?>"
	id="rc-<?php echo esc_attr( $widget_id ); ?>">

	<!-- Main Swiper -->
	<div class="rc-main">
		<div class="swiper rc-main-swiper">
			<div class="swiper-wrapper">
				<?php foreach ( $slides as $idx => $slide ) :
					$img_id  = $slide['image']['id'] ?? 0;
					$img_url = $slide['image']['url'] ?? '';
					$title   = $slide['title'] ?? '';
					$caption = $slide['caption'] ?? '';
					$lnk_url = $slide['link']['url'] ?? '';
					$lnk_ext = ! empty( $slide['link']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
				?>
					<div class="swiper-slide rc-main-slide">
						<?php if ( $lnk_url ) : ?><a href="<?php echo esc_url( $lnk_url ); ?>"<?php echo $lnk_ext; ?>><?php endif; ?>

						<?php if ( $img_id ) : ?>
							<?php echo wp_get_attachment_image( $img_id, 'large', false, [ 'loading' => 'lazy' ] ); ?>
						<?php elseif ( $img_url ) : ?>
							<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy">
						<?php endif; ?>

						<?php if ( $lnk_url ) : ?></a><?php endif; ?>

						<?php if ( ( $title || $caption ) && in_array( $layout, [ 'layout-5', 'layout-6', 'layout-10' ], true ) ) : ?>
							<div class="rc-slide-caption">
								<?php if ( $title ) echo '<h4 class="rc-title">' . esc_html( $title ) . '</h4>'; ?>
								<?php if ( $caption ) echo '<p class="rc-caption">' . esc_html( $caption ) . '</p>'; ?>
							</div>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>

			<?php if ( $do_arrows ) : ?>
				<div class="swiper-button-prev"></div>
				<div class="swiper-button-next"></div>
			<?php endif; ?>

			<?php if ( $layout === 'layout-6' ) : /* Progress + Counter */ ?>
				<div class="rc-progress-wrap">
					<div class="rc-progress-bar"></div>
				</div>
				<div class="rc-counter">
					<span class="rc-current">1</span>
					<span>/</span>
					<span class="rc-total"><?php echo esc_html( $count ); ?></span>
				</div>
			<?php endif; ?>
		</div>
	</div><!-- .rc-main -->

	<!-- Thumb / Nav area -->
	<?php if ( $layout === 'layout-4' ) : /* Dot + Number Nav */ ?>
		<nav class="rc-nav rc-nav-dots" role="tablist">
			<?php foreach ( $slides as $idx => $slide ) : ?>
				<button class="rc-dot-btn<?php echo 0 === $idx ? ' is-active' : ''; ?>"
					data-rc-idx="<?php echo esc_attr( $idx ); ?>"
					aria-label="<?php echo esc_attr( sprintf( 'Slide %d', $idx + 1 ) ); ?>">
					<span class="rc-dot-num"><?php echo esc_html( str_pad( $idx + 1, 2, '0', STR_PAD_LEFT ) ); ?></span>
				</button>
			<?php endforeach; ?>
		</nav>

	<?php elseif ( $layout === 'layout-5' ) : /* Text Nav List */ ?>
		<nav class="rc-nav rc-nav-list" role="tablist">
			<?php foreach ( $slides as $idx => $slide ) : ?>
				<button class="rc-list-item<?php echo 0 === $idx ? ' is-active' : ''; ?>"
					data-rc-idx="<?php echo esc_attr( $idx ); ?>">
					<span class="rc-list-num"><?php echo esc_html( str_pad( $idx + 1, 2, '0', STR_PAD_LEFT ) ); ?></span>
					<span class="rc-list-title"><?php echo esc_html( $slide['title'] ?? '' ); ?></span>
					<span class="rc-list-caption"><?php echo esc_html( $slide['caption'] ?? '' ); ?></span>
				</button>
			<?php endforeach; ?>
		</nav>

	<?php elseif ( $layout === 'layout-8' ) : /* Accordion Titles */ ?>
		<nav class="rc-nav rc-nav-accordion" role="tablist">
			<?php foreach ( $slides as $idx => $slide ) : ?>
				<button class="rc-accordion-item<?php echo 0 === $idx ? ' is-active' : ''; ?>"
					data-rc-idx="<?php echo esc_attr( $idx ); ?>">
					<span class="rc-accordion-num"><?php echo esc_html( $idx + 1 ); ?></span>
					<span class="rc-accordion-title"><?php echo esc_html( $slide['title'] ?? '' ); ?></span>
					<div class="rc-accordion-body">
						<p><?php echo esc_html( $slide['caption'] ?? '' ); ?></p>
					</div>
				</button>
			<?php endforeach; ?>
		</nav>

	<?php elseif ( $layout === 'layout-10' ) : /* Dot + Caption Map */ ?>
		<nav class="rc-nav rc-nav-caption-map" role="tablist">
			<?php foreach ( $slides as $idx => $slide ) : ?>
				<button class="rc-map-item<?php echo 0 === $idx ? ' is-active' : ''; ?>"
					data-rc-idx="<?php echo esc_attr( $idx ); ?>">
					<span class="rc-map-dot"></span>
					<span class="rc-map-title"><?php echo esc_html( $slide['title'] ?? '' ); ?></span>
				</button>
			<?php endforeach; ?>
		</nav>

	<?php elseif ( 'layout-6' !== $layout ) : /* Thumb Swiper: layouts 1,2,3,7,9 (L6 navigates by its progress bar + counter; the strip it used to get here was never wired up) */ ?>
		<div class="rc-thumbs">
			<div class="swiper rc-thumb-swiper">
				<div class="swiper-wrapper">
					<?php foreach ( $slides as $idx => $slide ) :
						$img_id  = $slide['image']['id'] ?? 0;
						$img_url = $slide['image']['url'] ?? '';
						$title   = $slide['title'] ?? '';
					?>
						<div class="swiper-slide rc-thumb-slide">
							<?php if ( $img_id ) : ?>
								<?php echo wp_get_attachment_image( $img_id, 'thumbnail', false, [ 'loading' => 'lazy', 'alt' => esc_attr( $title ) ] ); ?>
							<?php elseif ( $img_url ) : ?>
								<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy">
							<?php endif; ?>

							<?php if ( $layout === 'layout-9' ) : /* Film strip — caption below */ ?>
								<span class="rc-film-num"><?php echo esc_html( str_pad( $idx + 1, 2, '0', STR_PAD_LEFT ) ); ?></span>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	<?php endif; ?>

</div><!-- .rc-wrap -->
