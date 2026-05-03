<?php
/**
 * @author  radiustheme
 * @since   1.0
 * @version 1.0
 */

namespace TLPFoodMenu\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Embed;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Css_Filter;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use TLPFoodMenu\Helper\Fns;
use TLPFoodMenu\Abstracts\ElementorBase;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Test Class
 */
class Test extends ElementorBase {

	/**
	 * Class constructor
	 *
	 * @param $data
	 * @param $args
	 *
	 * @throws \Exception
	 */
	public function __construct( $data = [], $args = null ) {
		$this->foodmenu_name = esc_html__( 'Test Box', 'tlp-food-menu' );
		$this->foodmenu_base = 'foodmenu-test-box';
		parent::__construct( $data, $args );
	}


	protected function register_controls() {
		$this->start_controls_section(
			'foodmenu_test_box',
			[
				'label' => esc_html__( 'Test Box', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

//		$this->add_group_control(
//			Group_Control_Background::get_type(),
//			[
//				'name'           => 'background',
//				'label'          => esc_html__( 'Overlay Background', 'tlp-food-menu' ),
//				'types'          => [ 'classic', 'gradient', 'video' ],
//				'selector'       => '{{WRAPPER}} .dowp-test-widge',
//			]
//		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'background',
				'types'          => [ 'classic', 'gradient', 'video', 'slideshow' ],
				'fields_options' => [
					'background' => [
						'frontend_available' => true,
					],
				],
			]
		);

		$this->end_controls_section();

	}

	protected function render_video_background() {
		$settings = $this->get_settings_for_display();

		if ( 'video' !== $settings['background_background'] ) {
			return;
		}

		if ( ! $settings['background_video_link'] ) {
			return;
		}

		$video_url = $settings['background_video_link'];

		$video_properties = Embed::get_video_properties( $settings['background_video_link'] );
		?>
		<?php if ( $video_properties['provider'] === 'youtube' ) : ?>
            <!--            <iframe class="foodmenu-bg-video" src="https://www.youtube.com/embed/--><?php //echo esc_attr($video_properties['video_id'])?><!--?controls=0&showinfo=0&rel=0&autoplay=1&loop=1&mute=1" frameborder="0" allowfullscreen></iframe>-->
		<?php endif; ?>

        <div class="video-container">
            <iframe
                    class="foodmenu-bg-video"
                    src="https://www.youtube.com/embed/<?php echo esc_attr( $video_properties['video_id'] ) ?>?controls=0&showinfo=0&rel=0&autoplay=1&loop=1&mute=1"
                    frameborder="0"
                    allow="autoplay; fullscreen"
                    allowfullscreen>
            </iframe>


        </div>

        <style>

            .foodmenu-bg-video {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                pointer-events: none; /* Disable interaction */
                object-fit: cover;
            }

            .video-container {
                position: relative;
                width: 100%;
                height: 100vh; /* or any height you want */
                overflow: hidden;
            }
        </style>

		<?php
	}

	protected function render() {
		$data = $this->get_settings();

		?>
        <div class="dowp-test-widget" data-element_type="container">
			<?php $this->render_video_background(); ?>
            <h2> Lorem ipsum dolor sit amet, consectetur adipisicing elit. </h2>
            <h4> Lorem ipsum dolor sit amet, consectetur adipisicing elit. Accusamus assumenda beatae blanditiis consequun</h4>
            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Accusamus assumenda beatae blanditiis consequuntur cum dolor doloremque eaque eius eligendi id labore libero, nam necessitatibus perspiciatis quia rem sapiente unde voluptas.
            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Accusamus assumenda beatae blanditiis consequuntur cum dolor doloremque eaque eius eligendi id labore libero, nam necessitatibus perspiciatis quia rem sapiente unde voluptas.
            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Accusamus assumenda beatae blanditiis consequuntur cum dolor doloremque eaque eius eligendi id labore libero, nam necessitatibus perspiciatis quia rem sapiente unde voluptas.
        </div>
		<?php

	}
}