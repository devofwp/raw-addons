<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * @var string $layout
 * @var array  $logos
 */

defined( 'ABSPATH' ) || exit;

$layout = $layout ?? 'layout-1';
$logos  = $logos ?? [];
$ticker = 'layout-9' === $layout;
?>
<div class="raw-addons-logo-grid <?php echo esc_attr( $layout ); ?>">
	<?php if ( $ticker ) : ?>
	<div class="lg-ticker-track">
		<?php
		// Duplicate for seamless scroll
		$logo_markup = '';
		foreach ( $logos as $item ) {
			$url  = $item['logo']['url'] ?? '';
			$alt  = $item['alt'] ?? '';
			$link = $item['link']['url'] ?? '';
			$logo_markup .= '<div class="lg-item">';
			if ( $link ) {
				$target = ! empty( $item['link']['is_external'] ) ? ' target="_blank"' : '';
				$norel  = ! empty( $item['link']['nofollow'] ) ? ' rel="nofollow"' : '';
				$logo_markup .= '<a href="' . esc_url( $link ) . '"' . $target . $norel . '>';
			}
			if ( $url ) {
				$logo_markup .= '<img src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy">';
			} else {
				$logo_markup .= '<span class="lg-placeholder">' . esc_html( $alt ) . '</span>';
			}
			if ( $link ) {
				$logo_markup .= '</a>';
			}
			$logo_markup .= '</div>';
		}
		// Each half must be wider than the container or the loop shows an empty
		// band, so short lists are repeated to at least 12 logos per half.
		$repeat = $logos ? (int) ceil( 12 / count( $logos ) ) : 1;
		$half   = str_repeat( $logo_markup, $repeat );
		// Output twice for seamless infinite ticker
		echo $half; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo $half; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		?>
	</div>
	<?php else : ?>
	<div class="lg-grid">
		<?php foreach ( $logos as $item ) :
			$url  = $item['logo']['url'] ?? '';
			$alt  = $item['alt'] ?? '';
			$link = $item['link']['url'] ?? '';
		?>
		<div class="lg-item">
			<?php if ( $link ) : ?>
			<a href="<?php echo esc_url( $link ); ?>"
				<?php if ( ! empty( $item['link']['is_external'] ) ) echo 'target="_blank"'; ?>
				<?php if ( ! empty( $item['link']['nofollow'] ) ) echo 'rel="nofollow"'; ?>>
			<?php endif; ?>

			<?php if ( $url ) : ?>
				<img src="<?php echo esc_url( $url ); ?>" alt="<?php echo esc_attr( $alt ); ?>" loading="lazy">
			<?php else : ?>
				<span class="lg-placeholder"><?php echo esc_html( $alt ); ?></span>
			<?php endif; ?>

			<?php if ( $link ) : ?>
			</a>
			<?php endif; ?>
		</div>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
</div>
