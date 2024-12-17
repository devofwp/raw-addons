<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 * @var $label                      array
 * @var $title_tag                  array
 * @var $description                array
 * @var $social_icon                array
 */

use RawAddons\Helper\Fns;
?>
<div class="rawadd-social-icon">
	<?php if ( $label ): ?>
		<label><?php Fns::raw_kses( $label, 'allow_title' ); ?></label>
	<?php endif; ?>
	<div class="rawadd-social-item">
		<?php foreach ( $social_icon as $social_icons ):
			$attr = '';
			if ( ! empty( $social_icons['link']['url'] ) ) {
				$attr = 'href="' . $social_icons['link']['url'] . '"';
				$attr .= ! empty( $social_icons['link']['is_external'] ) ? ' target="_blank"' : '';
				$attr .= ! empty( $social_icons['link']['nofollow'] ) ? ' rel="nofollow"' : '';
			}


			$style = '';
			if ( ! empty( $social_icons['icon_color'] ) ) {
				$style .= 'color:' . esc_attr( $social_icons['icon_color'] ) . '; ';
			}
			if ( ! empty( $social_icons['icon_bg_color'] ) ) {
				$style .= 'background-color:' . esc_attr( $social_icons['icon_bg_color'] ) . ';';
			}

			?>
			<a class="" <?php echo $attr; ?> aria-label="Social Icon" style="<?php echo $style; ?>">
				<?php \Elementor\Icons_Manager::render_icon( $social_icons['social_icon'] ); ?>
			</a>
		<?php endforeach; ?>
	</div>
</div>