<?php
/**
 * Template: One Page Nav Widget
 *
 * @var array  $nav_items
 * @var string $nav_position
 * @var string $show_labels
 * @var int    $scroll_offset
 * @var int    $scroll_duration
 */

use Elementor\Icons_Manager;

$has_labels = 'yes' === $show_labels;
$offset     = isset( $scroll_offset ) ? intval( $scroll_offset ) : 0;
$duration   = isset( $scroll_duration ) ? intval( $scroll_duration ) : 600;
?>
<?php // prefix_class puts opn-position-* on the Elementor wrapper; the SCSS reads it from this root ?>
<nav class="raw-addons-one-page-nav opn-position-<?php echo esc_attr( $nav_position ?? 'right' ); ?>"
	data-offset="<?php echo esc_attr( $offset ); ?>"
	data-duration="<?php echo esc_attr( $duration ); ?>"
	aria-label="<?php esc_attr_e( 'Page navigation', 'raw-addons' ); ?>">

	<ul>
		<?php if ( ! empty( $nav_items ) ) : ?>
			<?php foreach ( $nav_items as $index => $item ) : ?>
				<?php $section_id = ! empty( $item['nav_section_id'] ) ? ltrim( $item['nav_section_id'], '#' ) : ''; ?>
				<li data-section="<?php echo esc_attr( $section_id ); ?>" class="opn-item<?php echo 0 === $index ? ' is-active' : ''; ?>">
					<a href="#<?php echo esc_attr( $section_id ); ?>" class="opn-link">
						<span class="opn-dot">
							<?php if ( ! empty( $item['nav_icon']['value'] ) ) : ?>
								<?php Icons_Manager::render_icon( $item['nav_icon'], [ 'aria-hidden' => 'true' ] ); ?>
							<?php endif; ?>
						</span>
						<?php if ( $has_labels && ! empty( $item['nav_label'] ) ) : ?>
							<span class="opn-label"><?php echo esc_html( $item['nav_label'] ); ?></span>
						<?php endif; ?>
					</a>
				</li>
			<?php endforeach; ?>
		<?php endif; ?>
	</ul>

</nav>
