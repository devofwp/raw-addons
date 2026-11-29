<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: single product category card.
 *
 * Kept next to the product card so a future category carousel can render the
 * same markup. Receives the full widget settings plus the term, so every
 * control id is available here as a local variable.
 *
 * @var \WP_Term $_term
 * @var array    $_settings Full widget settings, for helpers that take the
 *                          whole array rather than individual variables.
 */

use RawAddons\Helper\WooFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( empty( $_term ) || ! ( $_term instanceof WP_Term ) ) {
	return;
}

$link     = get_term_link( $_term );
$link     = is_wp_error( $link ) ? '' : $link;
$img_size = ! empty( $image_size ) ? $image_size : 'woocommerce_thumbnail';
$count    = (int) $_term->count;

$item_classes = [ 'rcg-item', 'rcg-term-' . $_term->term_id ];

if ( ! $count ) {
	$item_classes[] = 'is-empty';
}

$image = 'yes' === ( $show_image ?? 'yes' )
	? WooFns::category_image(
		$_term,
		$img_size,
		'yes' === ( $show_placeholder ?? 'yes' ),
		[ 'class' => 'rcg-thumb-main' ]
	)
	: '';

// The overlay style positions the content on top of the image, which only
// works if there is an image — the class lets the CSS opt out otherwise.
if ( $image ) {
	$item_classes[] = 'has-image';
}
?>
<div class="<?php echo esc_attr( implode( ' ', $item_classes ) ); ?>">

	<?php if ( $image ) : ?>
		<div class="rcg-thumb">
			<?php if ( $link ) : ?>
				<a href="<?php echo esc_url( $link ); ?>" class="rcg-thumb-link" tabindex="-1" aria-hidden="true">
					<?php echo wp_kses_post( $image ); ?>
				</a>
			<?php else : ?>
				<?php echo wp_kses_post( $image ); ?>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<div class="rcg-content">
		<?php if ( 'yes' === ( $show_title ?? 'yes' ) ) : ?>
			<?php $tag = ! empty( $title_tag ) ? $title_tag : 'h3'; ?>
			<<?php echo esc_attr( \Elementor\Utils::validate_html_tag( $tag ) ); ?> class="rcg-title">
				<?php if ( $link ) : ?>
					<a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $_term->name ); ?></a>
				<?php else : ?>
					<?php echo esc_html( $_term->name ); ?>
				<?php endif; ?>
			</<?php echo esc_attr( \Elementor\Utils::validate_html_tag( $tag ) ); ?>>
		<?php endif; ?>

		<?php if ( 'yes' === ( $show_count ?? 'yes' ) ) : ?>
			<?php
			$label = 1 === $count ? ( $count_single ?? '' ) : ( $count_plural ?? '' );
			$text  = trim( number_format_i18n( $count ) . ' ' . $label );
			?>
			<div class="rcg-count"><?php echo esc_html( $text ); ?></div>
		<?php endif; ?>

		<?php if ( 'yes' === ( $show_description ?? '' ) && $_term->description ) : ?>
			<?php $words = ! empty( $description_length ) ? absint( $description_length ) : 12; ?>
			<div class="rcg-desc">
				<?php echo esc_html( wp_trim_words( wp_strip_all_tags( $_term->description ), $words ) ); ?>
			</div>
		<?php endif; ?>

		<?php if ( 'yes' === ( $show_button ?? '' ) && $link ) : ?>
			<a href="<?php echo esc_url( $link ); ?>" class="rcg-btn">
				<?php echo esc_html( ! empty( $button_text ) ? $button_text : __( 'Shop Now', 'raw-addons' ) ); ?>
			</a>
		<?php endif; ?>
	</div>
</div>
