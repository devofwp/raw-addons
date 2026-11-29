<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: single product card.
 *
 * Shared by every product widget that renders cards (Product Grid, Product
 * Carousel, …). Receives the full widget settings plus the product object, so
 * every control id is available here as a local variable.
 *
 * @var \WC_Product $_product
 * @var array       $_settings Full widget settings, for helpers that take the
 *                             whole array rather than individual variables.
 */

use Elementor\Icons_Manager;
use RawAddons\Helper\ProductListFns;
use RawAddons\Helper\WooFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( empty( $_product ) ) {
	return;
}

$gallery  = $_product->get_gallery_image_ids();
$has_swap = 'swap' === ( $image_hover ?? '' ) && ! empty( $gallery[0] );
$img_size = ! empty( $image_size ) ? $image_size : 'woocommerce_thumbnail';
$permalink = get_permalink( $_product->get_id() );

$item_classes = [ 'rpg-item', 'product-type-' . $_product->get_type() ];

if ( $_product->is_on_sale() ) {
	$item_classes[] = 'is-on-sale';
}
if ( ! $_product->is_in_stock() ) {
	$item_classes[] = 'is-out-of-stock';
}
if ( $has_swap ) {
	$item_classes[] = 'has-swap';
}

$badges = WooFns::badges( (array) ( $_settings ?? [] ), $_product );

// With the image hidden there is nothing to hover over, so the button falls
// back into the content regardless of the position setting.
$cart_in_content = 'content' === ( $cart_position ?? 'content' ) || 'yes' !== ( $show_image ?? 'yes' );

/**
 * The quick-view button, built once here and printed in whichever slot the
 * position control asked for.
 *
 * WooFns::quick_view_attrs() owns the data attributes, because the standalone
 * Quick View widget emits the same ones and the JS finds triggers by them.
 */
$quick_view_html = '';

if ( 'yes' === ( $show_quick_view ?? '' ) ) {
	/**
	 * The modal renders WooCommerce's real add-to-cart form, so previewing a
	 * variable product needs the variation script. It cannot be declared in
	 * this widget's get_script_depends() — that is per widget *type*, and the
	 * button is a per-instance option — so it is enqueued here instead.
	 * Widgets render during the_content, which is early enough for the handle
	 * to print in the footer and for WC_Frontend_Scripts to localise it.
	 * @see RawAddons\Elementor\Widgets\ProductAddToCart for the same trick.
	 */
	wp_enqueue_script( 'wc-add-to-cart-variation' );

	$qv_label = trim( (string) ( $quick_view_text ?? '' ) );

	$qv_icon = '';
	if ( ! empty( $quick_view_icon['value'] ) ) {
		ob_start();
		Icons_Manager::render_icon( $quick_view_icon, [ 'aria-hidden' => 'true' ] );
		$qv_icon = ob_get_clean();
	}

	// An icon-only button has no text to name it for a screen reader.
	$qv_aria = $qv_label
		? $qv_label
		: sprintf(
			/* translators: %s: product name. */
			__( 'Quick view: %s', 'raw-addons' ),
			$_product->get_name()
		);

	$quick_view_html = sprintf(
		'<button type="button" class="rpg-quick-view" aria-label="%s" %s>%s%s</button>',
		esc_attr( $qv_aria ),
		WooFns::quick_view_attrs( (int) $_product->get_id() ),
		$qv_icon ? '<span class="rpg-qv-icon">' . $qv_icon . '</span>' : '',
		$qv_label ? '<span class="rpg-qv-text">' . esc_html( $qv_label ) . '</span>' : ''
	);
}

// Same fallback as the cart button: no image means nothing to hover over.
$qv_in_content = 'content' === ( $quick_view_position ?? 'hover' ) || 'yes' !== ( $show_image ?? 'yes' );

/**
 * The saved-list toggles — wishlist and compare.
 *
 * Structurally the same button twice, so they are built by one loop rather than
 * two near-identical blocks: a pair of icons swapped in CSS on `.is-active` (so
 * a click can flip the state without waiting for markup from the server), an
 * optional text label, and the attributes ProductListFns owns.
 *
 * Each ends up in one of two slots — over the image, or in the content — and
 * `$list_buttons` collects them by slot so several can share a container.
 */
$list_buttons = [ 'image' => '', 'content' => '' ];

$list_configs = [
	ProductListFns::WISHLIST => [
		'show'        => $show_wishlist ?? '',
		'icon'        => $wishlist_icon ?? [],
		'icon_active' => $wishlist_icon_active ?? [],
		'text'        => $wishlist_text ?? '',
		'position'    => $wishlist_position ?? 'image',
		'class'       => 'rpg-wishlist',
	],
	ProductListFns::COMPARE  => [
		'show'        => $show_compare ?? '',
		'icon'        => $compare_icon ?? [],
		'icon_active' => $compare_icon_active ?? [],
		'text'        => $compare_text ?? '',
		'position'    => $compare_position ?? 'content',
		'class'       => 'rpg-compare',
	],
];

foreach ( $list_configs as $rpl_list => $rpl_cfg ) {
	if ( 'yes' !== $rpl_cfg['show'] ) {
		continue;
	}

	$rpl_saved = ProductListFns::has( $rpl_list, (int) $_product->get_id() );
	$rpl_text  = trim( (string) $rpl_cfg['text'] );

	$rpl_icons = '';
	foreach ( [ 'rpg-list-off' => $rpl_cfg['icon'], 'rpg-list-on' => $rpl_cfg['icon_active'] ] as $rpl_class => $rpl_icon ) {
		if ( empty( $rpl_icon['value'] ) ) {
			continue;
		}

		ob_start();
		Icons_Manager::render_icon( $rpl_icon, [ 'aria-hidden' => 'true' ] );
		$rpl_icons .= '<span class="rpg-list-icon ' . $rpl_class . '">' . ob_get_clean() . '</span>';
	}

	// An icon-only button has no text to name it for a screen reader, and the
	// label has to describe the *action*, which depends on the current state.
	// The wording comes from ProductListFns so PHP's initial label and the ones
	// the JS swaps in are the same strings.
	$rpl_labels = ProductListFns::button_labels( $rpl_list, $_product->get_name() );
	$rpl_aria   = $rpl_text ? $rpl_text : ( $rpl_saved ? $rpl_labels['remove'] : $rpl_labels['add'] );

	// With no image there is nothing for an image-slot button to sit on.
	$rpl_slot = ( 'image' === $rpl_cfg['position'] && 'yes' === ( $show_image ?? 'yes' ) ) ? 'image' : 'content';

	$list_buttons[ $rpl_slot ] .= sprintf(
		'<button type="button" class="rpg-list-toggle %s%s" aria-pressed="%s" aria-label="%s" %s>%s%s</button>',
		esc_attr( $rpl_cfg['class'] ),
		$rpl_saved ? ' is-active' : '',
		$rpl_saved ? 'true' : 'false',
		esc_attr( $rpl_aria ),
		ProductListFns::button_attrs( $rpl_list, (int) $_product->get_id(), $_product->get_name() ),
		$rpl_icons,
		$rpl_text ? '<span class="rpg-list-text">' . esc_html( $rpl_text ) . '</span>' : ''
	);
}
?>
<div
	class="<?php echo esc_attr( implode( ' ', $item_classes ) ); ?>"
	<?php
	// Lets a saved-list widget drop this card when the product is removed
	// from elsewhere on the page, without knowing anything about the card.
	?>
	data-rpl-entry="<?php echo esc_attr( $_product->get_id() ); ?>"
>

	<?php if ( 'yes' === ( $show_image ?? 'yes' ) ) : ?>
		<div class="rpg-thumb">
			<a href="<?php echo esc_url( $permalink ); ?>" class="rpg-thumb-link">
				<?php
				echo wp_kses_post( $_product->get_image( $img_size, [ 'class' => 'rpg-thumb-main' ] ) );

				if ( $has_swap ) {
					echo wp_kses_post(
						wp_get_attachment_image( $gallery[0], $img_size, false, [ 'class' => 'rpg-thumb-swap' ] )
					);
				}
				?>
			</a>

			<?php if ( $badges ) : ?>
				<div class="rpg-badges">
					<?php foreach ( $badges as $badge ) : ?>
						<span class="rpg-badge <?php echo esc_attr( $badge['class'] ); ?>">
							<?php echo esc_html( $badge['label'] ); ?>
						</span>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php if ( $list_buttons['image'] ) : ?>
				<div class="rpg-list-actions">
					<?php echo $list_buttons['image']; // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</div>
			<?php endif; ?>

			<?php if ( 'yes' === ( $show_cart ?? 'yes' ) && ! $cart_in_content ) : ?>
				<div class="rpg-cart rpg-cart-hover">
					<?php echo WooFns::add_to_cart_link( $_product, $cart_text ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</div>
			<?php endif; ?>

			<?php if ( $quick_view_html && ! $qv_in_content ) : ?>
				<div class="rpg-actions rpg-actions-hover">
					<?php echo $quick_view_html; // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</div>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<div class="rpg-content">
		<?php if ( 'yes' === ( $show_category ?? '' ) ) : ?>
			<?php $cat_list = wc_get_product_category_list( $_product->get_id(), ', ' ); ?>
			<?php if ( $cat_list ) : ?>
				<div class="rpg-cat"><?php echo wp_kses_post( $cat_list ); ?></div>
			<?php endif; ?>
		<?php endif; ?>

		<?php if ( 'yes' === ( $show_title ?? 'yes' ) ) : ?>
			<?php $tag = ! empty( $title_tag ) ? $title_tag : 'h3'; ?>
			<<?php echo esc_attr( \Elementor\Utils::validate_html_tag( $tag ) ); ?> class="rpg-title">
				<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $_product->get_name() ); ?></a>
			</<?php echo esc_attr( \Elementor\Utils::validate_html_tag( $tag ) ); ?>>
		<?php endif; ?>

		<?php if ( 'yes' === ( $show_rating ?? 'yes' ) ) : ?>
			<?php $rating_html = wc_get_rating_html( $_product->get_average_rating(), $_product->get_rating_count() ); ?>
			<?php if ( $rating_html ) : ?>
				<div class="rpg-rating"><?php echo wp_kses_post( $rating_html ); ?></div>
			<?php endif; ?>
		<?php endif; ?>

		<?php if ( 'yes' === ( $show_price ?? 'yes' ) ) : ?>
			<?php $price_html = $_product->get_price_html(); ?>
			<?php if ( $price_html ) : ?>
				<div class="rpg-price"><?php echo wp_kses_post( $price_html ); ?></div>
			<?php endif; ?>
		<?php endif; ?>

		<?php if ( 'yes' === ( $show_excerpt ?? '' ) ) : ?>
			<?php
			$short = $_product->get_short_description();
			$words = ! empty( $excerpt_length ) ? absint( $excerpt_length ) : 12;
			?>
			<?php if ( $short ) : ?>
				<div class="rpg-excerpt"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( $short ), $words ) ); ?></div>
			<?php endif; ?>
		<?php endif; ?>

		<?php if ( 'yes' === ( $show_cart ?? 'yes' ) && $cart_in_content ) : ?>
			<div class="rpg-cart">
				<?php echo WooFns::add_to_cart_link( $_product, $cart_text ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
		<?php endif; ?>

		<?php if ( ( $quick_view_html && $qv_in_content ) || $list_buttons['content'] ) : ?>
			<div class="rpg-actions">
				<?php
				if ( $quick_view_html && $qv_in_content ) {
					echo $quick_view_html; // phpcs:ignore WordPress.Security.EscapeOutput
				}

				echo $list_buttons['content']; // phpcs:ignore WordPress.Security.EscapeOutput
				?>
			</div>
		<?php endif; ?>
	</div>
</div>
