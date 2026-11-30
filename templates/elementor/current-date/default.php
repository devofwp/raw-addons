<?php
/**
 * Current Date.
 *
 * Variables from CurrentDate::render(): $format (allowlisted), $date_text, $ymd,
 * $text_after, $separator, $stacked.
 *
 * @package RawAddons
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="rcd<?php echo $stacked ? ' rcd--stacked' : ''; ?>">
	<time class="rcd-date" datetime="<?php echo esc_attr( $ymd ); ?>" data-rcd="<?php echo esc_attr( $format ); ?>"><?php echo esc_html( $date_text ); ?></time>
	<?php if ( '' !== trim( $text_after ) ) : ?>
		<?php if ( ! $stacked && '' !== trim( $separator ) ) : ?>
			<span class="rcd-sep" aria-hidden="true"><?php echo esc_html( $separator ); ?></span>
		<?php endif; ?>
		<span class="rcd-after"><?php echo esc_html( $text_after ); ?></span>
	<?php endif; ?>
</div>
