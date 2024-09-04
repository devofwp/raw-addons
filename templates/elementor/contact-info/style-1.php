<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 * @var $title
 * @var $title_tag
 * @var $items
 * @var $show_readmore_btn
 * @var $read_more_btn_visibility
 * @var $btn_icon_position
 * @var $icon_position
 * @var $button_icon
 * @var $read_more_btn_text
 * @var $data
 * @var $items
 * @var $animation
 * @var $animation_effect
 * @var $delay
 * @var $duration
 */

use RawAddons\Helper\Fns;
use Elementor\Icons_Manager;

?>
<div class="dowp-contact-info">
	<div class="content-holder">
		<?php
		if ( $title ) :
			Fns::heading( $title_tag, 'start', 'info-title' );
			raw_addons_html( $title, 'allow_title' );
			Fns::heading( $title_tag, 'end' );
		endif;
		?>
		<ul class="contact-list">
			<?php foreach ( $items as $key => $item ):
				$data_type = $item['list_text'];
				if ( filter_var( $data_type, FILTER_VALIDATE_EMAIL ) ) {
					$href_value = 'mailto:' . sanitize_email( $data_type );
				} elseif ( preg_match( '/^[0-9\-\(\)\/\+\s]*$/', $data_type ) ) {
					$href_value = 'tel:' . esc_attr( $data_type );
				} elseif ( filter_var( $data_type, FILTER_VALIDATE_URL ) ) {
					$href_value = $data_type;
				} else {
					$href_value = '';
				}
				?>

				<li class="list <?php if ( preg_match( '/^[0-9\-\(\)\/\+\s]*$/', $data_type ) ) { ?>phone-no<?php } ?>">
					<?php if ( $item['list_type'] == 'icon_list' ) { ?>
						<?php if ( ! empty( $item['list_icon'] ) ) { ?>
							<?php Icons_Manager::render_icon( $item['list_icon'], [ 'aria-hidden' => 'true' ] ); ?>
						<?php } ?>
					<?php } else if ( $item['list_type'] == 'title_list' ) { ?>
						<span><?php echo $item['list_title']; ?>:</span>
					<?php }
					if ( ! empty( $href_value ) ) { ?>
						<a href="<?php echo $href_value ?>"><?php echo $item['list_text']; ?></a>
					<?php } else { ?>
						<?php echo $item['list_text']; ?>
					<?php } ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</div>