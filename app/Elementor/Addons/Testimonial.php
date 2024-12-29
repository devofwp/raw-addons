<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Addons;

use Elementor\Control_Box_Shadow;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Css_Filter;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Utils;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;
use RawAddons\Traits\SliderTraits;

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
		$this->rawadd_name = esc_html__( 'Testimonial', 'raw-addons' );
		$this->rawadd_base = 'rawadd-testimonial';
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
				'label' => esc_html__( 'General', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'type'        => 'raw-addons-image-select',
				'label'       => esc_html__( 'Choose Layout', 'raw-addons' ),
				'description' => esc_html__( 'Choose layout', 'raw-addons' ),
				'options'     => [
					'style-1' => [
						'title' => esc_html__( 'Layout 1', 'raw-addons' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/testimonial-1.svg' ) ),
					],
					'style-2' => [
						'title' => esc_html__( 'Layout 2', 'raw-addons' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/testimonial-2.svg' ) ),
					],
					'style-3' => [
						'title' => esc_html__( 'Layout 3', 'raw-addons' ),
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
				'label'   => __( 'Preset', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'preset-1',
				'options' => [
					'preset-1' => __( 'Preset # 01', 'raw-addons' ),
					'preset-2' => __( 'Preset # 02', 'raw-addons' ),
					'preset-3' => __( 'Preset # 03', 'raw-addons' ),
					'preset-4' => __( 'Preset # 04', 'raw-addons' ),
				],
			]
		);

		$this->add_responsive_control(
			'slider_column',
			[
				'label'          => esc_html__( 'Slider Column', 'raw-addons' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '',
				'tablet_default' => '',
				'mobile_default' => '',
				'options'        => Fns::slider_list(),
				'condition'      => [
					'layout!' => [ 'style-2', 'style-3' ]
				]
			]
		);

		$repeater = new Repeater();


		$repeater->add_control(
			'image',
			[
				'label'   => __( 'Choose Image', 'raw-addons' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [
					'url' => Utils::get_placeholder_image_src(),
				],
			]
		);

		$repeater->add_control(
			'name',
			[
				'label'       => __( 'Name', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Enter Name', 'raw-addons' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'designation',
			[
				'label'       => __( 'Designation', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Enter Designation', 'raw-addons' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'content',
			[
				'label'   => __( 'Content', 'raw-addons' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => __( 'Enter Designation', 'raw-addons' ),
			]
		);

		$this->add_control(
			'items',
			[
				'label'       => __( 'Testimonial List', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[
						'name'        => __( 'Maria Zokatti', 'raw-addons' ),
						'designation' => __( 'CEO, PSDBOSS', 'raw-addons' ),
						'content'     => __( 'Engage with our professional real estate agents sell Following buy or rent your home.Get emails directly to your area reach inbox and manage the lead with.',
							'raw-addons' ),
					],
					[
						'name'        => __( 'John Doe', 'raw-addons' ),
						'designation' => __( 'WordPress Developer', 'raw-addons' ),
						'content'     => __( 'Lorem, ipsum dolor sit amet consectetur adipisicing elit. Aliquid expedita recusandae ipsam quas fugit aperiam nihil nemo delectus laudantium? Enim est quibusdam dicta a',
							'raw-addons' ),
					],
					[
						'name'        => __( 'Kent Odeldan', 'raw-addons' ),
						'designation' => __( 'Web Designer', 'raw-addons' ),
						'content'     => __( 'Aliquid expedita recusandae ipsam quas fugit aperiam nihil nemo delectus laudantium? Enim est quibusdam dicta a', 'raw-addons' ),
					],

				],
				'title_field' => '{{{ name }}}',
			]
		);

		$this->add_responsive_control(
			'alignment',
			[
				'label'     => __( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [
						'title' => __( 'Left', 'raw-addons' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => __( 'Center', 'raw-addons' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'  => [
						'title' => __( 'Right', 'raw-addons' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rawadd-testimonial' => 'text-align: {{VALUE}};',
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
				'label'        => __( 'Thumbnail Visibility', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'raw-addons' ),
				'label_off'    => __( 'Hide', 'raw-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'rating',
			[
				'label'        => __( 'Rating', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'raw-addons' ),
				'label_off'    => __( 'Hide', 'raw-addons' ),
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
				'label' => esc_html__( 'Image Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'thumbnail_size',
			[
				'label'   => esc_html__( 'Image Size', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '',
				'options' => Fns::image_size_lists(),
			]
		);

		$this->add_control(
			'image_width',
			[
				'label'      => __( 'Custom Width', 'raw-addons' ),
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
					'{{WRAPPER}} .rawadd-testimonial .testimonial-img img' => 'width: {{SIZE}}{{UNIT}};height:auto;',
				],
			]
		);

		$this->add_control(
			'image_height',
			[
				'label'      => __( 'Custom Height', 'raw-addons' ),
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
					'body {{WRAPPER}} .rawadd-testimonial .testimonial-img img' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'img_radius',
			[
				'label'      => __( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-testimonial .testimonial-img img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'image_box_shadow',
				'selector' => '{{WRAPPER}} .rawadd-testimonial .testimonial-img img',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'image_border',
				'label'    => __( 'Icon Border', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .rawadd-testimonial .testimonial-img img',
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
				'label' => esc_html__( 'Content Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);


		$this->add_control(
			'name_style_heading',
			[
				'label'     => __( 'Name Style', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typo',
				'label'    => esc_html__( 'Name Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .rawadd-testimonial .testimonial-content .item-title',
			]
		);

		$this->add_control(
			'title_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Name Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-testimonial .testimonial-content .item-title' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'designation_style_heading',
			[
				'label'     => __( 'Designation Style', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'designation_typo',
				'label'    => esc_html__( 'Designation Typo', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .rawadd-testimonial .testimonial-content .designation',
			]
		);

		$this->add_control(
			'des_dots',
			[
				'label'        => __( 'Enable Dots?', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'raw-addons' ),
				'label_off'    => __( 'Hide', 'raw-addons' ),
				'return_value' => 'yes',
				'default'      => false,
				'prefix_class' => 'is-dots-',
			]
		);

		$this->add_control(
			'designation_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Designation Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-testimonial .testimonial-content .designation' => 'color: {{VALUE}}',
				],
			]
		);


		$this->add_control(
			'des_dots_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Dots Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-testimonial .testimonial-content .designation span::before' => 'background-color: {{VALUE}}',
				],
				'condition' => [
					'des_dots' => 'yes',
				],
			]
		);

		$this->add_control(
			'desc_style_heading',
			[
				'label'     => __( 'Description Style', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'content_typo',
				'label'    => esc_html__( 'Description Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .rawadd-testimonial .testimonial-content .description',
			]
		);

		$this->add_control(
			'content_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Description Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-testimonial .testimonial-content .description' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'rating_style_heading',
			[
				'label'     => __( 'Rating Style', 'raw-addons' ),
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
				'label'     => esc_html__( 'Rating Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-testimonial .testimonial-content .star-rating' => 'color: {{VALUE}}',
				],
				'condition' => [
					'rating' => 'yes',
				],
			]
		);

		$this->add_control(
			'rating_size',
			[
				'label'     => __( 'Rating Size', 'raw-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 10,
				'max'       => 50,
				'step'      => 1,
				'default'   => 20,
				'selectors' => [
					'{{WRAPPER}} .rawadd-testimonial .testimonial-content .star-rating' => 'font-size: {{VALUE}}px',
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
				'label' => __( 'Common', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

        $this->add_control(
            'card_style',
            [
                'label' => esc_html__( 'Card Style', 'raw-addons' ),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

		$this->add_responsive_control(
			"card_radius",
			[
				'label'      => __( "Item Radius", 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					"{{WRAPPER}} .rawadd-testimonial .testimonial-inner-wrap" => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			"card_padding",
			[
				'label'      => __( "Card Padding", 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					"{{WRAPPER}} .rawadd-testimonial .testimonial-inner-wrap" => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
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
				'label' => __( 'Normal', 'rawadd-core' ),
			]
		);
		$this->box_tab_style();

		$this->end_controls_tab();

		// Hover Style
		$this->start_controls_tab(
			'load_post_style_hover_tab',
			[
				'label' => __( 'Hover', 'rawadd-core' ),
			]
		);
		$this->box_tab_style( 'hover' );

		$this->end_controls_tab();

		$this->end_controls_tabs();
		// End Icon Style Tab.

		$this->add_control(
			'main_wrap_style',
			[
				'label' => esc_html__( 'Card Style', 'raw-addons' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);


        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'main_wrap_bg',
                'label' => __('Background', 'raw-addons'),
                'types' => ['classic', 'gradient'],
                'fields_options'  => [
                    'background' => [
                        'label' => esc_html__( 'Main Wrapper Background', 'raw-addons' ),
                    ],
                ],
                'exclude' => [ 'image' ],
                'selector' => '{{WRAPPER}} .rawadd-testimonial',
            ]
        );

		$this->add_responsive_control(
			"wrapper_padding",
			[
				'label'      => __( "Main Wrapper Padding", 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					"{{WRAPPER}} .rawadd-testimonial" => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function box_tab_style( $context = '' ) {
		$label = ( $context === 'hover' ) ? __( ":hover", "raw-addons" ) : '';

		$this->add_control(
			"item_color$context",
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => __( "Text Color$label", 'raw-addons' ),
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
				'label'     => __( "Background Color$label", 'raw-addons' ),
				'separator' => '',
				'selectors' => [
					"{{WRAPPER}} .rawadd-testimonial .testimonial-inner-wrap$label" => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name'     => "item_shadow$context",
				'selector' => "{{WRAPPER}} .rawadd-testimonial .testimonial-inner-wrap$label",
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => "item_border$context",
				'label'    => __( 'Item Border', 'raw-addons' ),
				'selector' => "{{WRAPPER}} .rawadd-testimonial .testimonial-inner-wrap$label",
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
		$default_cols  = [ '4', '2', '1' ];

		if ( in_array( $layout, [ 'style-2', 'style-3' ] ) ) {
			$data['slider_column'] = $data['slider_column_tablet'] = $data['slider_column_mobile'] = 1;
		}
		?>
        <div class="rawadd-testimonial <?php echo esc_attr( $wrapper_class ) ?>">
            <div class="slider-wrap">
                <div class="testimonial-carousel">
                    <div class="raw-slick"
                         data-slick="<?php echo esc_attr( htmlspecialchars( wp_json_encode( Fns::slick_args( $data ) ) ) ); ?>">
						<?php
						foreach ( $data['items'] as $item ):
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

