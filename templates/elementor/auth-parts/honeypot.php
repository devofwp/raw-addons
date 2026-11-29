<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template part: the honeypot field.
 *
 * Moved off screen rather than hidden with `display: none`, which some bots
 * skip, and taken out of the tab order and the accessibility tree so nobody can
 * reach it by accident. A non-empty value is a refusal — see `AuthFns`.
 *
 * Shared because a form that emails somebody (password reset) or writes to the
 * users table (registration) is worth the same trap, and because the field name
 * has to match `AuthFns::HONEYPOT` exactly.
 *
 * @var string $_uid Widget-unique id prefix.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$raf_hp_id = ( $_uid ?? 'raf' ) . '-hp';
?>
<div class="raf-hp-wrap" aria-hidden="true">
	<label for="<?php echo esc_attr( $raf_hp_id ); ?>"><?php esc_html_e( 'Leave this field empty', 'raw-addons' ); ?></label>
	<input
		type="text"
		name="<?php echo esc_attr( \RawAddons\Helper\AuthFns::HONEYPOT ); ?>"
		id="<?php echo esc_attr( $raf_hp_id ); ?>"
		value=""
		tabindex="-1"
		autocomplete="off"
	/>
</div>
