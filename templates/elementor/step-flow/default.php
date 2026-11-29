<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * @var string $layout
 * @var array  $steps
 */

defined( 'ABSPATH' ) || exit;

$layout = $layout ?? 'layout-1';
$steps  = $steps ?? [];

// Determine orientation class
$orientation = in_array( $layout, [ 'layout-2', 'layout-5', 'layout-6' ], true ) ? 'vertical' : 'horizontal';
$count       = count( $steps );
?>
<div class="raw-addons-step-flow <?php echo esc_attr( $layout ); ?> <?php echo esc_attr( $orientation ); ?>">
	<?php foreach ( $steps as $idx => $step ) :
		$title = $step['title'] ?? '';
		$desc  = $step['description'] ?? '';
		$icon  = $step['icon'] ?? [];
		$num   = $idx + 1;
		$is_last = ( $idx === $count - 1 );
	?>
	<div class="sf-item elementor-repeater-item-<?php echo esc_attr( $step['_id'] ?? '' ); ?>">
		<div class="sf-indicator">
			<div class="sf-step-num" aria-hidden="true">
				<?php if ( ! empty( $icon['value'] ) ) : ?>
					<?php \Elementor\Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true' ] ); ?>
				<?php else : ?>
					<span><?php echo esc_html( $num ); ?></span>
				<?php endif; ?>
			</div>
			<?php if ( ! $is_last ) : ?>
			<div class="sf-connector" aria-hidden="true"></div>
			<?php endif; ?>
		</div>
		<div class="sf-content">
			<?php if ( $title ) : ?>
			<h4 class="sf-title"><?php echo esc_html( $title ); ?></h4>
			<?php endif; ?>
			<?php if ( $desc ) : ?>
			<p class="sf-desc"><?php echo esc_html( $desc ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<?php endforeach; ?>
</div>
