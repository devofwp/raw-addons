<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: Breadcrumbs Widget
 *
 * @var string $layout
 * @var array  $_crumbs
 * @var string $separator
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Icons_Manager;

$sep = ! empty( $separator ) ? $separator : '/';
// Layouts named for their separator only get it while the control is left at the default '/'.
$layout_seps = [ 'layout-2' => '→', 'layout-3' => '›', 'layout-6' => '»' ];
if ( '/' === $sep && isset( $layout_seps[ $layout ?? '' ] ) ) {
	$sep = $layout_seps[ $layout ];
}
?>
<div class="raw-addons-breadcrumbs <?php echo esc_attr( $layout ); ?>">
	<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'raw-addons' ); ?>">
		<?php foreach ( ( $_crumbs ?? [] ) as $i => $crumb ) :
			$is_last    = $i === count( $_crumbs ) - 1;
			$is_current = ! empty( $crumb['current'] ) || $is_last;
		?>
			<span class="bc-item<?php echo $is_current ? ' is-current' : ''; ?>">
				<?php if ( $is_current ) : ?>
					<span aria-current="page"><?php echo esc_html( $crumb['label'] ?? '' ); ?></span>
				<?php else : ?>
					<a href="<?php echo esc_url( $crumb['url'] ?? '#' ); ?>">
						<?php if ( ! empty( $crumb['icon']['value'] ) ) : ?>
							<span class="bc-icon"><?php Icons_Manager::render_icon( $crumb['icon'], [ 'aria-hidden' => 'true' ] ); ?></span>
						<?php endif; ?>
						<?php echo esc_html( $crumb['label'] ?? '' ); ?>
					</a>
				<?php endif; ?>
			</span>

			<?php if ( ! $is_current ) : ?>
				<span class="bc-sep" aria-hidden="true"><?php echo esc_html( $sep ); ?></span>
			<?php endif; ?>
		<?php endforeach; ?>
	</nav>
</div>
