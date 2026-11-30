<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: Site Logo.
 *
 * The logo markup comes from `SiteLogoFns` — core's own `get_custom_logo()` in
 * the default case. This file owns the wrapper, and the site title and tagline
 * beside the logo.
 *
 * @var string $logo_source
 * @var array  $custom_logo_image
 * @var string $custom_logo_size
 * @var string $alt_text
 * @var string $link_to
 * @var array  $link_url
 * @var string $fallback
 * @var string $show_title
 * @var string $show_tagline
 * @var string $title_tag
 * @var string $text_position
 * @var string $wm_text
 * @var string $wm_accent
 * @var string $wm_accent_position
 * @var string $wm_marker
 */

use RawAddons\Helper\LinkFns;
use RawAddons\Helper\SiteLogoFns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rsl_source = 'custom' === ( $logo_source ?? 'site' ) ? 'custom' : 'site';
$rsl_alt    = trim( (string) ( $alt_text ?? '' ) );
$rsl_link   = SiteLogoFns::link(
	(string) ( $link_to ?? 'home' ),
	is_array( $link_url ?? null ) ? $link_url : []
);

// Text wordmark: "Neuzin" plus an optional accent part ("." / "Sport" / a tagline below).
if ( 'text' === ( $logo_source ?? 'site' ) ) {
	$rsl_wm     = trim( (string) ( $wm_text ?? '' ) );
	$rsl_wm     = '' !== $rsl_wm ? $rsl_wm : (string) get_bloginfo( 'name', 'display' );
	$rsl_accent = trim( (string) ( $wm_accent ?? '' ) );
	$rsl_below  = 'below' === ( $wm_accent_position ?? 'inline' );
	$rsl_tags   = [ 'p', 'div', 'span', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ];
	$rsl_tag    = strtolower( (string) ( $title_tag ?? 'p' ) );
	$rsl_tag    = in_array( $rsl_tag, $rsl_tags, true ) ? $rsl_tag : 'p';
	$rsl_marks  = [ 'square', 'dot', 'bar' ];
	$rsl_mark   = in_array( $wm_marker ?? 'none', $rsl_marks, true ) ? $wm_marker : '';
	$rsl_inner  = ( $rsl_mark ? '<span class="rsl-wm-mk is-' . esc_attr( $rsl_mark ) . '" aria-hidden="true"></span>' : '' )
		. '<span class="rsl-wm-text">' . esc_html( $rsl_wm ) . '</span>'
		. ( '' !== $rsl_accent ? '<span class="rsl-wm-accent">' . esc_html( $rsl_accent ) . '</span>' : '' );
	?>
	<div class="raw-addons-site-logo is-wordmark">
		<<?php echo $rsl_tag; // phpcs:ignore WordPress.Security.EscapeOutput -- whitelisted above. ?> class="rsl-wm<?php echo $rsl_below ? ' is-below' : ''; ?>">
			<?php if ( '' !== $rsl_link['href'] ) : ?>
				<a class="rsl-wm-link"<?php echo LinkFns::attributes( $rsl_link ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the helper. ?>><?php echo $rsl_inner; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?></a>
			<?php else : ?>
				<span class="rsl-wm-link"><?php echo $rsl_inner; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?></span>
			<?php endif; ?>
		</<?php echo $rsl_tag; // phpcs:ignore WordPress.Security.EscapeOutput -- whitelisted above. ?>>
	</div>
	<?php
	return;
}

$rsl_logo = 'custom' === $rsl_source
	? SiteLogoFns::custom_image_html(
		is_array( $custom_logo_image ?? null ) ? $custom_logo_image : [],
		(string) ( $custom_logo_size ?? 'full' ),
		$rsl_alt,
		$rsl_link
	)
	: SiteLogoFns::site_logo_html( $rsl_link, $rsl_alt );

$rsl_show_title = 'yes' === ( $show_title ?? '' );

// No logo: the site title stands in, unless told not to. A header that simply
// goes blank on a site without a logo is the worse default.
if ( '' === $rsl_logo && 'none' !== ( $fallback ?? 'title' ) ) {
	$rsl_show_title = true;
}

// `display` runs the `bloginfo` filters (texturize, esc_html). Escaped again
// below regardless, since a plugin may have unhooked them — esc_html() does not
// double-encode, so this costs nothing when they are present.
$rsl_name    = $rsl_show_title ? (string) get_bloginfo( 'name', 'display' ) : '';
$rsl_tagline = 'yes' === ( $show_tagline ?? '' ) ? (string) get_bloginfo( 'description', 'display' ) : '';

if ( '' === $rsl_logo && '' === $rsl_name && '' === $rsl_tagline ) {
	SiteLogoFns::no_logo_notice( $rsl_source );

	return;
}

// Whitelisted against the `title_tag` control's own options — a tag name from
// a stored setting goes straight into markup.
$rsl_tags = [ 'p', 'div', 'span', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ];
$rsl_tag  = strtolower( (string) ( $title_tag ?? 'p' ) );
$rsl_tag  = in_array( $rsl_tag, $rsl_tags, true ) ? $rsl_tag : 'p';

// The title repeats the logo's link: see LinkFns::attributes().
$rsl_duplicate = '' !== $rsl_logo && '' !== $rsl_link['href'];

$wrapper_classes = [
	'raw-addons-site-logo',
	'text-' . ( 'below' === ( $text_position ?? 'beside' ) ? 'below' : 'beside' ),
	// A theme can style the title-instead-of-a-logo state on its own.
	'' === $rsl_logo ? 'has-no-logo' : 'has-logo',
];
?>
<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">
	<?php if ( '' !== $rsl_logo ) : ?>
		<div class="rsl-logo">
			<?php
			// Built by core's get_custom_logo() or by SiteLogoFns out of
			// wp_get_attachment_image(); every attribute in it is escaped where
			// it was built.
			echo $rsl_logo; // phpcs:ignore WordPress.Security.EscapeOutput
			?>
		</div>
	<?php endif; ?>

	<?php if ( '' !== $rsl_name || '' !== $rsl_tagline ) : ?>
		<div class="rsl-text">
			<?php if ( '' !== $rsl_name ) : ?>
				<<?php echo $rsl_tag; // phpcs:ignore WordPress.Security.EscapeOutput -- whitelisted above. ?> class="rsl-title">
					<?php if ( '' !== $rsl_link['href'] ) : ?>
						<a class="rsl-title-link"<?php echo LinkFns::attributes( $rsl_link, $rsl_duplicate ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the helper. ?>><?php echo esc_html( $rsl_name ); ?></a>
					<?php else : ?>
						<span class="rsl-title-link"><?php echo esc_html( $rsl_name ); ?></span>
					<?php endif; ?>
				</<?php echo $rsl_tag; // phpcs:ignore WordPress.Security.EscapeOutput -- whitelisted above. ?>>
			<?php endif; ?>

			<?php if ( '' !== $rsl_tagline ) : ?>
				<p class="rsl-tagline"><?php echo esc_html( $rsl_tagline ); ?></p>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>
