<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: Feature List Widget
 *
 * @var string $layout
 * @var array  $items
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Icons_Manager;
?>
<div class="raw-addons-feature-list <?php echo esc_attr( $layout ); ?>">
	<?php foreach ( ( $items ?? [] ) as $idx => $item ) :
		$highlight = 'yes' === ( $item['highlighted'] ?? '' );
	?>
		<div class="fl-item elementor-repeater-item-<?php echo esc_attr( $item['_id'] ?? '' ); ?><?php echo $highlight ? ' is-highlighted' : ''; ?>">

			<?php if ( ! empty( $item['icon']['value'] ) ) : ?>
				<div class="fl-icon-wrap">
					<span class="fl-icon">
						<?php Icons_Manager::render_icon( $item['icon'], [ 'aria-hidden' => 'true' ] ); ?>
					</span>
				</div>
			<?php endif; ?>

			<div class="fl-text">
				<?php if ( ! empty( $item['title'] ) ) : ?>
					<p class="fl-title"><?php echo esc_html( $item['title'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $item['description'] ) ) : ?>
					<p class="fl-desc"><?php echo esc_html( $item['description'] ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	<?php endforeach; ?>
</div>
