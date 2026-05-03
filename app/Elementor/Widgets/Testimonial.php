<?php
/**
 * @author  radiustheme
 * @since   1.0
 * @version 1.0
 */

namespace TLPFoodMenu\Elementor\Widgets;

use Elementor\Control_Box_Shadow;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Css_Filter;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Utils;
use TLPFoodMenu\Abstracts\ElementorBase;
use TLPFoodMenu\Helper\Fns;
use TLPFoodMenu\Traits\SliderTraits;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Testimonial extends ElementorBase {
	use SliderTraits;

	/**
	 * Class constructor
	 *
	 * @param $data
	 * @param $args
	 *
	 * @throws \Exception
	 */
	public function __construct( $data = [], $args = null ) {
		$this->foodmenu_name = esc_html__( 'Testimonial Slider', 'tlp-food-menu' );
		$this->foodmenu_base = 'foodmenu-testimonial-slider';
		parent::__construct( $data, $args );
	}

	/**
	 * Register Controls
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->general_settings();
		$this->card_settings();
		$this->image_settings();
		$this->content_settings();
		$this->slider_settings( $this );
	}

	/**
	 * General Settings
	 *
	 * @return void
	 */
	protected function general_settings() {
		$this->start_controls_section(
			'sec_general',
			[
				'label' => esc_html__( 'General', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'type'        => 'tlp-food-menu-image-select',
				'label'       => esc_html__( 'Choose Layout', 'tlp-food-menu' ),
				'description' => esc_html__( 'Choose layout', 'tlp-food-menu' ),
				'options'     => [
					'style-1' => [
						'title' => esc_html__( 'Layout 1', 'tlp-food-menu' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/testimonial-1.svg' ) ),
					],
					'style-2' => [
						'title' => esc_html__( 'Layout 2', 'tlp-food-menu' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/testimonial-2.svg' ) ),
					],
					'style-3' => [
						'title' => esc_html__( 'Layout 3', 'tlp-food-menu' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/testimonial-1.svg' ) ),
					],
				],
				'default'     => 'style-1',
				'render_type' => 'template',
			]
		);

		$this->add_control(
			'presets',
			[
				'label'   => __( 'Preset', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'preset-1',
				'options' => [
					'preset-1' => __( 'Preset # 01', 'tlp-food-menu' ),
					'preset-2' => __( 'Preset # 02', 'tlp-food-menu' ),
					'preset-3' => __( 'Preset # 03', 'tlp-food-menu' ),
					'preset-4' => __( 'Preset # 04', 'tlp-food-menu' ),
				],
			]
		);

		$this->add_responsive_control(
			'slider_column',
			[
				'label'          => esc_html__( 'Slider Column', 'tlp-food-menu' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '',
				'tablet_default' => '',
				'mobile_default' => '',
				'options'        => Fns::slider_list(),
				'condition'      => [
					'layout!' => [ 'style-2', 'style-3' ],
				],
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'image',
			[
				'label'   => __( 'Choose Image', 'tlp-food-menu' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [
					'url' => Utils::get_placeholder_image_src(),
				],
			]
		);

		$repeater->add_control(
			'name',
			[
				'label'       => __( 'Name', 'tlp-food-menu' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Enter Name', 'tlp-food-menu' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'designation',
			[
				'label'       => __( 'Designation', 'tlp-food-menu' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Enter Designation', 'tlp-food-menu' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'content',
			[
				'label'   => __( 'Content', 'tlp-food-menu' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => __( 'Enter Designation', 'tlp-food-menu' ),
			]
		);

		$this->add_control(
			'items',
			[
				'label'       => __( 'Testimonial List', 'tlp-food-menu' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[
						'name'        => __( 'Maria Zokatti', 'tlp-food-menu' ),
						'designation' => __( 'CEO, PSDBOSS', 'tlp-food-menu' ),
						'content'     => __(
							'Engage with our professional real estate agents sell Following buy or rent your home.Get emails directly to your area reach inbox and manage the lead with.',
							'tlp-food-menu'
						),
					],
					[
						'name'        => __( 'John Doe', 'tlp-food-menu' ),
						'designation' => __( 'WordPress Developer', 'tlp-food-menu' ),
						'content'     => __(
							'Lorem, ipsum dolor sit amet consectetur adipisicing elit. Aliquid expedita recusandae ipsam quas fugit aperiam nihil nemo delectus laudantium? Enim est quibusdam dicta a',
							'tlp-food-menu'
						),
					],
					[
						'name'        => __( 'Kent Odeldan', 'tlp-food-menu' ),
						'designation' => __( 'Web Designer', 'tlp-food-menu' ),
						'content'     => __( 'Aliquid expedita recusandae ipsam quas fugit aperiam nihil nemo delectus laudantium? Enim est quibusdam dicta a', 'tlp-food-menu' ),
					],

				],
				'title_field' => '{{{ name }}}',
			]
		);

		$this->add_responsive_control(
			'alignment',
			[
				'label'     => __( 'Alignment', 'tlp-food-menu' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [
						'title' => __( 'Left', 'tlp-food-menu' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => __( 'Center', 'tlp-food-menu' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'  => [
						'title' => __( 'Right', 'tlp-food-menu' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .foodmenu-testimonial' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'field_visibility',
			[
				'label'     => esc_html__( 'Fields Visibility', 'elementor' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'thumbnail_visibility',
			[
				'label'        => __( 'Thumbnail Visibility', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'tlp-food-menu' ),
				'label_off'    => __( 'Hide', 'tlp-food-menu' ),
				'return_value' => 'on',
				'default'      => 'on',
			]
		);

		$this->add_control(
			'rating',
			[
				'label'        => __( 'Rating', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'tlp-food-menu' ),
				'label_off'    => __( 'Hide', 'tlp-food-menu' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->end_controls_section();
	}

	protected function image_settings() {
		$this->start_controls_section(
			'image_style',
			[
				'label' => esc_html__( 'Image Style', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'thumbnail_size',
			[
				'label'   => esc_html__( 'Image Size', 'tlp-food-menu' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '',
				'options' => Fns::image_size_lists(),
			]
		);

		$this->add_control(
			'image_width',
			[
				'label'      => __( 'Custom Width', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 50,
						'max'  => 500,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-testimonial .testimonial-img img' => 'width: {{SIZE}}{{UNIT}};height:auto;',
				],
			]
		);

		$this->add_control(
			'image_height',
			[
				'label'      => __( 'Custom Height', 'tlp-food-menu' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 50,
						'max'  => 500,
						'step' => 1,
					],
				],
				'selectors'  => [
					'body {{WRAPPER}} .foodmenu-testimonial .testimonial-img img' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'img_radius',
			[
				'label'      => __( 'Border Radius', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-testimonial .testimonial-img img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'image_box_shadow',
				'selector' => '{{WRAPPER}} .foodmenu-testimonial .testimonial-img img',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'image_border',
				'label'    => __( 'Icon Border', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-testimonial .testimonial-img img',
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Content Settings
	 *
	 * @return void
	 */
	protected function content_settings() {
		$this->start_controls_section(
			'content_style',
			[
				'label' => esc_html__( 'Content Style', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'name_style_heading',
			[
				'label'     => __( 'Name Style', 'tlp-food-menu' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typo',
				'label'    => esc_html__( 'Name Typography', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-testimonial .testimonial-content .item-title',
			]
		);

		$this->add_control(
			'title_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Name Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-testimonial .testimonial-content .item-title' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'designation_style_heading',
			[
				'label'     => __( 'Designation Style', 'tlp-food-menu' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'designation_typo',
				'label'    => esc_html__( 'Designation Typo', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-testimonial .testimonial-content .designation',
			]
		);

		$this->add_control(
			'des_dots',
			[
				'label'        => __( 'Enable Dots?', 'tlp-food-menu' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'tlp-food-menu' ),
				'label_off'    => __( 'Hide', 'tlp-food-menu' ),
				'return_value' => 'yes',
				'default'      => false,
				'prefix_class' => 'is-dots-',
			]
		);

		$this->add_control(
			'designation_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Designation Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-testimonial .testimonial-content .designation' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'des_dots_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Dots Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-testimonial .testimonial-content .designation span::before' => 'background-color: {{VALUE}}',
				],
				'condition' => [
					'des_dots' => 'yes',
				],
			]
		);

		$this->add_control(
			'desc_style_heading',
			[
				'label'     => __( 'Description Style', 'tlp-food-menu' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'content_typo',
				'label'    => esc_html__( 'Description Typography', 'tlp-food-menu' ),
				'selector' => '{{WRAPPER}} .foodmenu-testimonial .testimonial-content .description',
			]
		);

		$this->add_control(
			'content_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Description Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-testimonial .testimonial-content .description' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'rating_style_heading',
			[
				'label'     => __( 'Rating Style', 'tlp-food-menu' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [
					'rating' => 'yes',
				],
			]
		);

		$this->add_control(
			'rating_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Rating Color', 'tlp-food-menu' ),
				'selectors' => [
					'{{WRAPPER}} .foodmenu-testimonial .testimonial-content .star-rating' => 'color: {{VALUE}}',
				],
				'condition' => [
					'rating' => 'yes',
				],
			]
		);

		$this->add_control(
			'rating_size',
			[
				'label'     => __( 'Rating Size', 'tlp-food-menu' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 10,
				'max'       => 50,
				'step'      => 1,
				'default'   => 20,
				'selectors' => [
					'{{WRAPPER}} .foodmenu-testimonial .testimonial-content .star-rating' => 'font-size: {{VALUE}}px',
				],
				'condition' => [
					'rating' => 'yes',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Box Settings
	 *
	 * @return void
	 */
	protected function card_settings() {
		$this->start_controls_section(
			'common_style',
			[
				'label' => __( 'Common', 'tlp-food-menu' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'card_style',
			[
				'label'     => esc_html__( 'Card Style', 'tlp-food-menu' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'card_radius',
			[
				'label'      => __( 'Item Radius', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-testimonial .testimonial-inner-wrap' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'card_padding',
			[
				'label'      => __( 'Card Padding', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-testimonial .testimonial-inner-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		// Start Icon Style Tab.
		$this->start_controls_tabs(
			'load_post_style_tabs'
		);

		// Normal Style.
		$this->start_controls_tab(
			'load_post_style_normal_tab',
			[
				'label' => __( 'Normal', 'foodmenu-core' ),
			]
		);
		$this->box_tab_style();

		$this->end_controls_tab();

		// Hover Style
		$this->start_controls_tab(
			'load_post_style_hover_tab',
			[
				'label' => __( 'Hover', 'foodmenu-core' ),
			]
		);
		$this->box_tab_style( 'hover' );

		$this->end_controls_tab();

		$this->end_controls_tabs();
		// End Icon Style Tab.

		$this->add_control(
			'main_wrap_style',
			[
				'label'     => esc_html__( 'Card Style', 'tlp-food-menu' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'           => 'main_wrap_bg',
				'label'          => __( 'Background', 'tlp-food-menu' ),
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Main Wrapper Background', 'tlp-food-menu' ),
					],
				],
				'exclude'        => [ 'image' ],
				'selector'       => '{{WRAPPER}} .foodmenu-testimonial',
			]
		);

		$this->add_responsive_control(
			'wrapper_padding',
			[
				'label'      => __( 'Main Wrapper Padding', 'tlp-food-menu' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .foodmenu-testimonial' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function box_tab_style( $context = '' ) {
		$label = ( $context === 'hover' ) ? __( ':hover', 'tlp-food-menu' ) : '';

		$this->add_control(
			"item_color$context",
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => __( "Text Color$label", 'tlp-food-menu' ),
				'separator' => '',
				'selectors' => [
					"{{WRAPPER}} .testimonial-inner-wrap$label .testimonial-content > *" => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			"item_bg_color$context",
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => __( "Background Color$label", 'tlp-food-menu' ),
				'separator' => '',
				'selectors' => [
					"{{WRAPPER}} .foodmenu-testimonial .testimonial-inner-wrap$label" => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name'     => "item_shadow$context",
				'selector' => "{{WRAPPER}} .foodmenu-testimonial .testimonial-inner-wrap$label",
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => "item_border$context",
				'label'    => __( 'Item Border', 'tlp-food-menu' ),
				'selector' => "{{WRAPPER}} .foodmenu-testimonial .testimonial-inner-wrap$label",
			]
		);
	}

	/**
	 * Render Content
	 *
	 * @return void
	 */
	protected function render() {
		$data      = $this->get_settings();
		$send_data = [
			'thumbnail_visibility' => $data['thumbnail_visibility'],
			'rating'               => $data['rating'],
			'thumbnail_size'       => $data['thumbnail_size'],
		];

		$layout  = $data['layout'];
		$presets = $data['presets'];
		if ( 'preset-4' == $presets ) {
			$presets .= ' preset-2 preset-3';
		}
		$wrapper_class = Fns::class_list( [ $layout, $presets ] );

		if ( in_array( $layout, [ 'style-2', 'style-3' ] ) ) {
			$data['slider_column'] = $data['slider_column_tablet'] = $data['slider_column_mobile'] = 1;
		}
		?>
		<div class="foodmenu-testimonial-slider <?php echo esc_attr( $wrapper_class ); ?>">
			<div class="slider-wrap">
				<div class="testimonial-carousel">
					<div class="raw-slick"
						 data-slick="<?php echo esc_attr( htmlspecialchars( wp_json_encode( Fns::slick_args( $data ) ) ) ); ?>">
						<?php
						foreach ( $data['items'] as $item ) :
							$item = array_merge( $item, $send_data );
							Fns::get_template( "elementor/testimonial/{$layout}", [ 'args' => $item ] );
						endforeach;
						?>
					</div>

					<?php
					if ( 'yes' === $data['arrows'] ) {
						Fns::slick_nav_html();
					}
					?>
				</div>

			</div>
		</div>
		<?php
	}
}

