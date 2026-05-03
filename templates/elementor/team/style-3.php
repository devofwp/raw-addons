<?php
/**
 * @author  radiustheme
 * @since   1.0
 * @version 1.0
 */

use Elementor\Group_Control_Image_Size;
use TLPFoodMenu\Helper\Fns;

?>

<div class="foodmenu-team-wrapper">

    <div class="team-block">
        <div class="team-img">
			<?php echo Group_Control_Image_Size::get_attachment_image_html( $data, 'thumbnail', 'image' ); ?>
        </div>

        <div class="team-content">

            <div class="team-title-section">
            <h3 class="team-name"><?php echo esc_html( $data['team_name'] ) ?></h3>

			<?php if ( $data['designation'] ) : ?>
                <div class="team-desig">
					<?php echo esc_html( $data['designation'] ); ?>
                </div>
			<?php endif; ?>
            </div>

			<?php if ( $data['team_phone'] ) : ?>
                <div class="team-contact">
                    <i class="raw-icon-phone-flip"></i>

                    <a href="tel:<?php echo esc_html( $data['team_phone'] ) ?>">
						<?php echo esc_html( $data['team_phone'] )?>
                    </a>

                </div>
			<?php endif; ?>

			<?php
			if ( ! empty( $data['social_icon_list'] ) ) {
				Fns::get_user_social_info( $data['social_icon_list'] );
			}
			?>

        </div>
    </div>

</div>
