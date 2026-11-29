<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: Advanced Accordion Widget
 *
 * @var string $layout
 * @var array  $items
 * @var string $collapse_others
 * @var array  $icon_open
 * @var array  $icon_close
 * @var string $title_tag
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Icons_Manager;

$collapse   = 'yes' === ( $collapse_others ?? 'yes' );
$allowed    = [ 'h2', 'h3', 'h4', 'h5', 'div', 'p' ];
$tag        = in_array( $title_tag ?? 'div', $allowed, true ) ? $title_tag : 'div';
?>
<div class="raw-addons-advanced-accordion <?php echo esc_attr( $layout ); ?>"
	data-collapse="<?php echo esc_attr( $collapse ? 'yes' : 'no' ); ?>">

	<?php foreach ( ( $items ?? [] ) as $item ) :
		$open = 'yes' === ( $item['default_open'] ?? '' );
	?>
		<div class="acc-item<?php echo $open ? ' is-open' : ''; ?>">

			<div class="acc-header" role="button" tabindex="0"
				aria-expanded="<?php echo $open ? 'true' : 'false'; ?>">

				<?php if ( ! empty( $item['icon']['value'] ) ) : ?>
					<span class="acc-item-icon">
						<?php Icons_Manager::render_icon( $item['icon'], [ 'aria-hidden' => 'true' ] ); ?>
					</span>
				<?php endif; ?>

				<<?php echo esc_attr( $tag ); ?> class="acc-title">
					<?php echo esc_html( $item['title'] ?? '' ); ?>
				</<?php echo esc_attr( $tag ); ?>>

				<span class="acc-toggle-icon" aria-hidden="true">
					<span class="icon-close">
						<?php Icons_Manager::render_icon( $icon_close, [ 'aria-hidden' => 'true' ] ); ?>
					</span>
					<span class="icon-open">
						<?php Icons_Manager::render_icon( $icon_open, [ 'aria-hidden' => 'true' ] ); ?>
					</span>
				</span>
			</div>

			<div class="acc-body" <?php echo $open ? '' : 'hidden'; ?> role="region">
				<div class="acc-body-inner">
					<?php echo wp_kses_post( $item['content'] ?? '' ); ?>
				</div>
			</div>
		</div>
	<?php endforeach; ?>
</div>
