<?php
if ( ! defined( 'ABSPATH' ) ) exit;

$layout       = ! empty( $layout ) ? $layout : 'layout-1';
$slides       = ! empty( $slides ) ? $slides : [];
$effect       = ! empty( $effect ) ? $effect : 'fade';
$speed        = ! empty( $speed ) ? (int) $speed : 800;
$do_loop      = ! empty( $loop ) && 'yes' === $loop;
$do_autoplay  = ! empty( $autoplay ) && 'yes' === $autoplay;
$delay        = ! empty( $autoplay_speed ) ? (int) $autoplay_speed : 5000;
$do_arrows    = ! empty( $arrows ) && 'yes' === $arrows;
$do_dots      = ! empty( $pagination ) && 'yes' === $pagination;
$dot_type     = ! empty( $pagination_type ) ? $pagination_type : 'bullets';
$overlay_hex  = ! empty( $overlay_color ) ? $overlay_color : '#000000';

$opts = [
	'slidesPerView'  => 1,
	'effect'         => $effect,
	'speed'          => $speed,
	'loop'           => $do_loop,
	'grabCursor'     => false,
	'observer'       => true,
	'observeParents' => true,
];

if ( $do_autoplay ) {
	$opts['autoplay'] = [ 'delay' => $delay, 'disableOnInteraction' => false ];
}
if ( $do_dots ) {
	$opts['__pagination'] = true;
	$opts['__paginationType'] = $dot_type;
}
if ( $do_arrows ) {
	$opts['__navigation'] = true;
}

$opts_json = wp_json_encode( $opts );
?>
<div class="ads-wrap ads-<?php echo esc_attr( $layout ); ?>">
	<div class="swiper rawadd-swiper" data-rawadd-swiper="<?php echo esc_attr( $opts_json ); ?>">
		<div class="swiper-wrapper">
			<?php foreach ( $slides as $slide ) :
				$bg_id    = $slide['bg_image']['id'] ?? 0;
				$bg_url   = $slide['bg_image']['url'] ?? '';
				$bg_color = $slide['bg_color'] ?? '#0f172a';
				$opacity  = isset( $slide['overlay_opacity']['size'] ) ? ( (int) $slide['overlay_opacity']['size'] / 100 ) : 0.5;
				$kicker   = $slide['kicker'] ?? '';
				$title    = $slide['title'] ?? '';
				$subtitle = $slide['subtitle'] ?? '';
				$desc     = $slide['description'] ?? '';
				$btn1_t   = $slide['btn1_text'] ?? '';
				$btn1_url = $slide['btn1_url']['url'] ?? '';
				$btn1_ext = ! empty( $slide['btn1_url']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
				$btn2_t   = $slide['btn2_text'] ?? '';
				$btn2_url = $slide['btn2_url']['url'] ?? '';
				$btn2_ext = ! empty( $slide['btn2_url']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
				$align    = $slide['content_align'] ?? 'left';

				// Build bg style
				$bg_style = "background-color:{$bg_color};";
				if ( $bg_id ) {
					$img_src = wp_get_attachment_image_url( $bg_id, 'full' );
					if ( $img_src ) $bg_style .= "background-image:url(" . esc_url( $img_src ) . ");background-size:cover;background-position:center;";
				} elseif ( $bg_url ) {
					$bg_style .= "background-image:url(" . esc_url( $bg_url ) . ");background-size:cover;background-position:center;";
				}
			?>
				<div class="swiper-slide ads-slide" style="<?php echo esc_attr( $bg_style ); ?>">

					<!-- Overlay -->
					<div class="ads-overlay" style="background:<?php echo esc_attr( $overlay_hex ); ?>;opacity:<?php echo esc_attr( $opacity ); ?>;"></div>

					<?php if ( $layout === 'layout-2' ) : /* Split 50/50 */ ?>

						<div class="ads-split">
							<div class="ads-split-img">
								<?php if ( $bg_id ) : ?>
									<?php echo wp_get_attachment_image( $bg_id, 'large', false, [ 'class' => 'ads-split-photo', 'loading' => 'lazy' ] ); ?>
								<?php elseif ( $bg_url ) : ?>
									<img class="ads-split-photo" src="<?php echo esc_url( $bg_url ); ?>" alt="" loading="lazy">
								<?php endif; ?>
							</div>
							<div class="ads-split-content ads-content" style="text-align:<?php echo esc_attr( $align ); ?>">
								<?php if ( $kicker ) echo '<span class="ads-kicker">' . esc_html( $kicker ) . '</span>'; ?>
								<?php if ( $title ) echo '<h2 class="ads-title">' . wp_kses_post( $title ) . '</h2>'; ?>
								<?php if ( $subtitle ) echo '<p class="ads-subtitle">' . esc_html( $subtitle ) . '</p>'; ?>
								<?php if ( $desc ) echo '<p class="ads-desc">' . esc_html( $desc ) . '</p>'; ?>
								<?php if ( $btn1_t || $btn2_t ) : ?>
									<div class="ads-btns">
										<?php
										// A button without a link still shows (it rendered nothing).
										if ( $btn1_t ) {
											echo $btn1_url
												? '<a class="ads-btn ads-btn-primary" href="' . esc_url( $btn1_url ) . '"' . $btn1_ext . '>' . esc_html( $btn1_t ) . '</a>'
												: '<span class="ads-btn ads-btn-primary">' . esc_html( $btn1_t ) . '</span>';
										}
										?>
										<?php
										// A button without a link still shows (it rendered nothing).
										if ( $btn2_t ) {
											echo $btn2_url
												? '<a class="ads-btn ads-btn-outline" href="' . esc_url( $btn2_url ) . '"' . $btn2_ext . '>' . esc_html( $btn2_t ) . '</a>'
												: '<span class="ads-btn ads-btn-outline">' . esc_html( $btn2_t ) . '</span>';
										}
										?>
									</div>
								<?php endif; ?>
							</div>
						</div>

					<?php else : /* Default content overlay layouts */ ?>

						<div class="ads-content ads-align-<?php echo esc_attr( $align ); ?>">
							<?php if ( $kicker ) echo '<span class="ads-kicker">' . esc_html( $kicker ) . '</span>'; ?>
							<?php if ( $title ) echo '<h2 class="ads-title">' . wp_kses_post( $title ) . '</h2>'; ?>
							<?php if ( $subtitle ) echo '<p class="ads-subtitle">' . esc_html( $subtitle ) . '</p>'; ?>
							<?php if ( $desc ) echo '<p class="ads-desc">' . esc_html( $desc ) . '</p>'; ?>
							<?php if ( $btn1_t || $btn2_t ) : ?>
								<div class="ads-btns">
									<?php
										// A button without a link still shows (it rendered nothing).
										if ( $btn1_t ) {
											echo $btn1_url
												? '<a class="ads-btn ads-btn-primary" href="' . esc_url( $btn1_url ) . '"' . $btn1_ext . '>' . esc_html( $btn1_t ) . '</a>'
												: '<span class="ads-btn ads-btn-primary">' . esc_html( $btn1_t ) . '</span>';
										}
										?>
									<?php
										// A button without a link still shows (it rendered nothing).
										if ( $btn2_t ) {
											echo $btn2_url
												? '<a class="ads-btn ads-btn-outline" href="' . esc_url( $btn2_url ) . '"' . $btn2_ext . '>' . esc_html( $btn2_t ) . '</a>'
												: '<span class="ads-btn ads-btn-outline">' . esc_html( $btn2_t ) . '</span>';
										}
										?>
								</div>
							<?php endif; ?>
						</div>

					<?php endif; ?>

				</div><!-- .ads-slide -->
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
