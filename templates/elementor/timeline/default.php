<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: Timeline Widget
 *
 * @var string $layout
 * @var array  $items
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Icons_Manager;
?>
<div class="raw-addons-timeline <?php echo esc_attr( $layout ); ?>">
	<?php foreach ( ( $items ?? [] ) as $idx => $item ) :
		$has_icon = ! empty( $item['icon']['value'] );
		$has_img  = ! empty( $item['image']['url'] );
		$side     = ( 'layout-3' === $layout ) ? ( 0 === $idx % 2 ? 'left' : 'right' ) : '';
	?>
		<div class="tl-item elementor-repeater-item-<?php echo esc_attr( $item['_id'] ?? '' ); ?><?php echo $side ? ' tl-' . esc_attr( $side ) : ''; ?>">

			<div class="tl-dot-wrap">
				<span class="tl-dot">
					<?php if ( $has_icon ) : ?>
						<?php Icons_Manager::render_icon( $item['icon'], [ 'aria-hidden' => 'true' ] ); ?>
					<?php endif; ?>
				</span>
			</div>

			<div class="tl-content">
				<?php if ( ! empty( $item['date'] ) ) : ?>
					<span class="tl-date"><?php echo esc_html( $item['date'] ); ?></span>
				<?php endif; ?>

				<?php if ( ! empty( $item['title'] ) ) : ?>
					<h4 class="tl-title"><?php echo esc_html( $item['title'] ); ?></h4>
				<?php endif; ?>

				<?php if ( $has_img ) : ?>
					<div class="tl-image">
						<img src="<?php echo esc_url( $item['image']['url'] ); ?>" alt="<?php echo esc_attr( $item['title'] ?? '' ); ?>" loading="lazy">
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $item['content'] ) ) : ?>
					<div class="tl-body"><?php echo wp_kses_post( $item['content'] ); ?></div>
				<?php endif; ?>
			</div>
		</div>
	<?php endforeach; ?>
</div>
