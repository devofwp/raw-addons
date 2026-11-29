<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: WooCommerce Product Carousel
 *
 * Follows the shared `.rawadd-swiper` pattern — the swiper options ride along in
 * data-rawadd-swiper and the plugin's frontend bundle boots every instance,
 * including after an Elementor editor re-render.
 *
 * @var string    $layout
 * @var \WP_Query $_query
 * @var array     $_settings
 */

use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wrapper_classes = [
	'raw-addons-product-carousel',
	'raw-addons-product-scope',
	// WooCommerce scopes its own card CSS — star ratings above all — under
	// `.woocommerce`, a class only its own pages get. Without it the rating
	// renders as the plain screen-reader text instead of stars.
	'woocommerce',
	$layout ?? 'layout-1',
	'cart-' . ( $cart_position ?? 'content' ),
];

if ( ! empty( $image_hover ) ) {
	$wrapper_classes[] = 'img-hover-' . $image_hover;
}

if ( 'yes' === ( $equal_height ?? '' ) ) {
	$wrapper_classes[] = 'is-equal-height';
}

$spv        = ! empty( $slides_per_view ) ? (int) $slides_per_view : 4;
$spv_tablet = ! empty( $slides_per_view_tablet ) ? (int) $slides_per_view_tablet : 2;
$spv_mobile = ! empty( $slides_per_view_mobile ) ? (int) $slides_per_view_mobile : 1;
$space      = isset( $gap['size'] ) && '' !== $gap['size'] ? (int) $gap['size'] : 24;

$do_arrows = 'yes' === ( $arrows ?? '' );
$do_dots   = 'yes' === ( $pagination ?? '' );

$opts = [
	'slidesPerView'  => $spv,
	'spaceBetween'   => $space,
	'loop'           => 'yes' === ( $loop ?? '' ),
	'speed'          => ! empty( $speed ) ? (int) $speed : 600,
	'grabCursor'     => true,
	'observer'       => true,
	'observeParents' => true,
	'watchOverflow'  => true,
	'breakpoints'    => [
		0    => [ 'slidesPerView' => $spv_mobile ],
		768  => [ 'slidesPerView' => $spv_tablet ],
		1024 => [ 'slidesPerView' => $spv ],
	],
];

if ( 'yes' === ( $autoplay ?? '' ) ) {
	$opts['autoplay'] = [
		'delay'                => ! empty( $autoplay_speed ) ? (int) $autoplay_speed : 3500,
		'disableOnInteraction' => false,
		'pauseOnMouseEnter'    => 'yes' === ( $pause_on_hover ?? '' ),
	];
}

if ( $do_dots ) {
	$opts['__pagination'] = true;
}
if ( $do_arrows ) {
	$opts['__navigation'] = true;
}

$opts_json = wp_json_encode( $opts );
$opts_json = false === $opts_json ? '{}' : $opts_json;
?>
<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">
	<?php if ( $_query->have_posts() ) : ?>
		<div class="rpc-slider">
			<div class="swiper rawadd-swiper" data-rawadd-swiper="<?php echo esc_attr( $opts_json ); ?>">
				<div class="swiper-wrapper">
					<?php
					while ( $_query->have_posts() ) :
						$_query->the_post();

						$product = wc_get_product( get_the_ID() );

						if ( ! $product ) {
							continue;
						}
						?>
						<div class="swiper-slide">
							<?php
							Fns::get_template(
								'elementor/product-parts/card',
								array_merge( $_settings, [ '_product' => $product, '_settings' => $_settings ] )
							);
							?>
						</div>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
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
	<?php else : ?>
		<p class="rpg-empty"><?php echo esc_html( $not_found_text ?? __( 'No products found.', 'raw-addons' ) ); ?></p>
	<?php endif; ?>
</div>
