<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: List Group Widget
 *
 * @var string $layout
 * @var array  $items
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Icons_Manager;
use RawAddons\Helper\Fns;
?>
<div class="raw-addons-list-group <?php echo esc_attr( $layout ); ?>">
	<?php foreach ( ( $items ?? [] ) as $idx => $item ) :
		$active  = 'yes' === ( $item['active'] ?? '' );
		$has_link = ! empty( $item['link']['url'] );
		$tag      = $has_link ? 'a' : 'div';
		$attrs    = '';
		if ( $has_link ) { ob_start(); Fns::link_attr( $item['link'] ); $attrs = ob_get_clean(); }
	?>
		<<?php echo esc_attr( $tag ); ?> class="lg-item<?php echo $active ? ' is-active' : ''; ?>" <?php echo $attrs; // phpcs:ignore ?>>

			<?php if ( ! empty( $item['icon']['value'] ) ) : ?>
				<span class="lg-icon">
					<?php Icons_Manager::render_icon( $item['icon'], [ 'aria-hidden' => 'true' ] ); ?>
				</span>
			<?php endif; ?>

			<span class="lg-label"><?php echo esc_html( $item['label'] ?? '' ); ?></span>

			<?php if ( ! empty( $item['description'] ) ) : ?>
				<span class="lg-sub"><?php echo esc_html( $item['description'] ); ?></span>
			<?php endif; ?>

			<?php if ( ! empty( $item['badge'] ) ) : ?>
				<span class="lg-badge"><?php echo esc_html( $item['badge'] ); ?></span>
			<?php endif; ?>

		</<?php echo esc_attr( $tag ); ?>>
	<?php endforeach; ?>
</div>
