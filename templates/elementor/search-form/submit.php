<?php
/**
 * Template part: the search form's submit button.
 *
 * Rendered in one of two places — inside the field wrapper or beside it — and
 * `require`d rather than duplicated so the two cannot drift. It is a `require`
 * of a sibling file rather than a `Fns::get_template()` call on purpose: it
 * needs the *enclosing* template's local variables, which `get_template()`
 * would not pass (and forwarding `get_defined_vars()` into it is the recursion
 * trap RESUME.md documents).
 *
 * @var string $rsf_button      icon | text | both
 * @var string $rsf_submit_icon Rendered icon markup, possibly empty.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<button type="submit" class="rsf-submit">
	<?php if ( in_array( $rsf_button, [ 'icon', 'both' ], true ) && $rsf_submit_icon ) : ?>
		<span class="rsf-submit-icon"><?php echo $rsf_submit_icon; // phpcs:ignore WordPress.Security.EscapeOutput -- Icons_Manager output. ?></span>
	<?php endif; ?>

	<?php if ( in_array( $rsf_button, [ 'text', 'both' ], true ) ) : ?>
		<span class="rsf-submit-text"><?php echo esc_html( $button_text ?? __( 'Search', 'raw-addons' ) ); ?></span>
	<?php endif; ?>

	<?php if ( 'icon' === $rsf_button ) : ?>
		<?php // An icon-only button still needs an accessible name. ?>
		<span class="screen-reader-text rsf-label-hidden"><?php echo esc_html( $button_text ?? __( 'Search', 'raw-addons' ) ); ?></span>
	<?php endif; ?>
</button>
