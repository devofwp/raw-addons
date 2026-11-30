<?php
/**
 * Section Heading.
 *
 * Variables come from SectionHeading::render(): layout, marker, line and accent are
 * allowlisted there; $tag is allowlisted; $title_attr / $more_attr are Elementor
 * render-attribute strings (already escaped); $arrow is built from fixed markup.
 *
 * @package RawAddons
 */

defined( 'ABSPATH' ) || exit;

$rsh_classes = [
	'rsh',
	'rsh--' . $layout,
	'rsh--line-' . $line,
	'rsh--acc-' . $accent,
];
if ( 'none' !== $marker ) {
	$rsh_classes[] = 'rsh--mk-' . $marker;
}

$rsh_marker = 'none' !== $marker ? '<span class="rsh-mk" aria-hidden="true"></span>' : '';
$rsh_title  = (string) ( $title ?? '' );
$rsh_kicker = (string) ( $kicker ?? '' );
$rsh_number = (string) ( $number ?? '' );
$rsh_more   = (string) ( $more_text ?? '' );
?>
<div class="<?php echo esc_attr( implode( ' ', $rsh_classes ) ); ?>">
	<div class="rsh-main">
		<?php if ( '' !== $rsh_kicker ) : ?>
			<div class="rsh-kicker"><?php echo esc_html( $rsh_kicker ); ?></div>
		<?php endif; ?>
		<<?php echo tag_escape( $tag ); ?> class="rsh-title">
			<?php
			if ( 'before' === $marker_position ) {
				echo $rsh_marker; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup.
			}
			if ( '' !== $rsh_number ) {
				echo '<span class="rsh-num">' . esc_html( $rsh_number ) . '</span>';
			}
			if ( $title_attr ) {
				echo '<a class="rsh-title-text" ' . $title_attr . '>' . esc_html( $rsh_title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor attribute string.
				if ( 'yes' === ( $title_arrow ?? '' ) ) {
					echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup / Icons_Manager output.
				}
				echo '</a>';
			} else {
				echo '<span class="rsh-title-text">' . esc_html( $rsh_title ) . '</span>';
			}
			if ( 'after' === $marker_position ) {
				echo $rsh_marker; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup.
			}
			?>
		</<?php echo tag_escape( $tag ); ?>>
		<?php if ( 'title' === $accent ) : ?>
			<span class="rsh-acc" aria-hidden="true"></span>
		<?php endif; ?>
	</div>
	<?php if ( 'between' === $line ) : ?>
		<span class="rsh-fill" aria-hidden="true"></span>
	<?php endif; ?>
	<?php if ( $more_attr ) : ?>
		<a <?php echo $more_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor attribute string. ?>><span class="rsh-more-text"><?php echo esc_html( $rsh_more ); ?></span><?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup / Icons_Manager output. ?></a>
	<?php endif; ?>
</div>
