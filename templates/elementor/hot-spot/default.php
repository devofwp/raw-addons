<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Template: Hot Spot Widget
 *
 * @var array  $image
 * @var string $thumbnail_size
 * @var array  $thumbnail_custom_dimension
 * @var array  $spots
 * @var string $pulse_animation
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Group_Control_Image_Size;
use Elementor\Icons_Manager;
?>
<div class="raw-addons-hot-spot">
	<div class="hotspot-image-wrap">
		<?php
		// Honour the Image Size control; the placeholder (no attachment id) keeps its own URL.
		$hotspot_img_id  = ! empty( $image['id'] ) ? absint( $image['id'] ) : 0;
		$hotspot_img_src = ! empty( $image['url'] ) ? $image['url'] : '';
		if ( $hotspot_img_id ) {
			$hotspot_sized = Group_Control_Image_Size::get_attachment_image_src(
				$hotspot_img_id,
				'thumbnail',
				[
					'thumbnail_size'             => ! empty( $thumbnail_size ) ? $thumbnail_size : 'full',
					'thumbnail_custom_dimension' => isset( $thumbnail_custom_dimension ) ? $thumbnail_custom_dimension : [],
				]
			);
			if ( $hotspot_sized ) {
				$hotspot_img_src = $hotspot_sized;
			}
		}
		?>
		<?php if ( $hotspot_img_src ) : ?>
			<img src="<?php echo esc_url( $hotspot_img_src ); ?>"
				alt="<?php echo esc_attr( $hotspot_img_id ? get_post_meta( $hotspot_img_id, '_wp_attachment_image_alt', true ) : '' ); ?>"
				class="hotspot-bg-image">
		<?php endif; ?>

		<?php if ( ! empty( $spots ) ) : ?>
			<?php foreach ( $spots as $index => $spot ) : ?>
				<?php
				$x      = isset( $spot['spot_x']['size'] ) ? floatval( $spot['spot_x']['size'] ) : 50;
				$y      = isset( $spot['spot_y']['size'] ) ? floatval( $spot['spot_y']['size'] ) : 50;
				$dir    = ! empty( $spot['tooltip_position'] ) ? $spot['tooltip_position'] : 'top';
				$pulse  = 'yes' === $pulse_animation ? ' has-pulse' : '';
				?>
				<div class="hotspot-marker tooltip-<?php echo esc_attr( $dir ); ?><?php echo esc_attr( $pulse ); ?>"
					style="left:<?php echo esc_attr( $x ); ?>%;top:<?php echo esc_attr( $y ); ?>%;">

					<button class="hotspot-dot"<?php echo ! empty( $spot['marker_color'] ) ? ' style="background-color:' . esc_attr( $spot['marker_color'] ) . ';"' : ''; ?> aria-label="<?php echo esc_attr( $spot['spot_title'] ); ?>">
						<?php if ( ! empty( $spot['spot_icon']['value'] ) ) : ?>
							<?php Icons_Manager::render_icon( $spot['spot_icon'], [ 'aria-hidden' => 'true' ] ); ?>
						<?php endif; ?>
					</button>

					<div class="hotspot-tooltip" role="tooltip">
						<?php if ( ! empty( $spot['spot_title'] ) ) : ?>
							<div class="tooltip-title"><?php echo esc_html( $spot['spot_title'] ); ?></div>
						<?php endif; ?>
						<?php if ( ! empty( $spot['spot_content'] ) ) : ?>
							<div class="tooltip-text"><?php echo wp_kses_post( $spot['spot_content'] ); ?></div>
						<?php endif; ?>
					</div>

				</div>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>
</div>
