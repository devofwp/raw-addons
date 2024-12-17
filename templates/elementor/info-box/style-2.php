<?php
/**
 * @author  DevOfWP
 * @since   1.0
 * @version 1.0
 *
 * @var $link
 * @var $bg_animation_2
 * @var $bg_animation
 * @var $icon_animation
 * @var $image_invert
 * @var $icon_type
 * @var $image_icon
 * @var $info_icon
 * @var $title
 * @var $sub_title
 * @var $show_readmore_btn
 * @var $btn_visibility
 * @var $btn_icon_position
 * @var $show_btn_icon
 * @var $button_icon
 * @var $read_more_btn_text
 */

use RawAddons\Helper\Fns;
use Elementor\Icons_Manager;

$target   = $link['is_external'] ? ' target="_blank"' : '';
$nofollow = $link['nofollow'] ? ' rel="nofollow"' : '';
?>
<div class="dwp-info-box-wrap-1 dwp-info-box icon-el-style-2">
	<div class="service-box">
		<div class="icon-holder <?php echo esc_attr( $bg_animation . ' ' . $icon_animation . ' ' . $image_invert ) ?>">
			<?php
			Fns::el_link( $link, 'start', '', true );
			if ( 'image' == $icon_type ) {
				echo "<div class='img-wrap'><div class='hover-bg'></div>";
				echo wp_get_attachment_image( $image_icon['id'], 'full' );
				echo "</div>";
			} else {
				echo "<span>";
				Icons_Manager::render_icon( $info_icon, [ 'aria-hidden' => 'true' ] );
				echo "</span>";
			}
			Fns::el_link( $link, 'end', '', true );
			?>
		</div>
		<div class="content-holder content-align">
			<?php if ( $title ) : ?>
				<h3 class="info-title">
					<?php
					echo $link['url'] ? '<a href="' . $link['url'] . '"' . $target . $nofollow . '>' : null;
					echo wp_kses_post( $title );
					echo $link['url'] ? '</a>' : null;
					?>
				</h3>
			<?php endif; ?>

			<p><?php echo wp_kses_post( $sub_title ); ?></p>

			<?php if ( $show_readmore_btn ) : ?>
				<div class="rawadd-read-more-btn <?php echo esc_attr( $btn_visibility ) ?>">
					<a class="button-el" href="<?php echo esc_url( $link['url'] ) ?>" <?php echo esc_attr( $target . ' ' . $nofollow ) ?>>
						<div class="button-text">
							<?php ( $btn_icon_position == 'left' ) ? Icons_Manager::render_icon( $button_icon, [ 'aria-hidden' => 'true' ] ) : null; ?>
							<span><?php echo esc_html( $read_more_btn_text ); ?></span>
							<?php ( $btn_icon_position == 'right' ) ? Icons_Manager::render_icon( $button_icon, [ 'aria-hidden' => 'true' ] ) : null; ?>
						</div>
					</a>
				</div>
			<?php endif; ?>
		</div>

	</div>
</div>