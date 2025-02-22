<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Addons;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Button Class
 */
class Button extends ElementorBase {

	protected $dual_layout = [ 'slide' ];

	/**
	 * Class Constructor
	 *
	 * @param $data
	 * @param $args
	 *
	 * @throws \Exception
	 */
	public function __construct( $data = [], $args = null ) {
		$this->rawadd_name = esc_html__( 'Button', 'raw-addons' );
		$this->rawadd_base = 'rawadd-button';
		parent::__construct( $data, $args );
	}

	/**
	 * Register Controls
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->general_settings();
		$this->button_settings();
		$this->icon_settings();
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
				'type'         => 'raw-addons-image-select',
				'label'        => esc_html__( 'Choose Layout', 'raw-addons' ),
				'description'  => esc_html__( 'Choose layout', 'raw-addons' ),
				'options'      => [
					'default'      => [
						'title' => esc_html__( 'Default Button', 'raw-addons' ),
						'url'   => esc_url( Fns::get_assets_url( 'images/layout/button/button.svg' ) ),
					],
					'ripple'       => [
						'title'  => esc_html__( 'Ripple Button', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/ripple.svg' ) ),
						'is_pro' => ! rawAddons()->has_pro()
					],
					'gradient'     => [
						'title'  => esc_html__( 'Gradient Button', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/gradient.svg' ) ),
						'is_pro' => ! rawAddons()->has_pro()
					],
					'liquid'       => [
						'title'  => esc_html__( 'Liquid Button', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/liquid.svg' ) ),
						'is_pro' => ! rawAddons()->has_pro()
					],
					'snake-border' => [
						'title'  => esc_html__( 'Snake Border Button', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/border.svg' ) ),
						'is_pro' => ! rawAddons()->has_pro()
					],
					'open-close' => [
						'title'  => esc_html__( 'Open Close Button', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/open-close.svg' ) ),
						'is_pro' => ! rawAddons()->has_pro()
					],

					'outline' => [
						'title'  => esc_html__( 'Outline Button', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/outline.svg' ) ),
						'is_pro' => ! rawAddons()->has_pro()
					],

                    'slide-border' => [
						'title'  => esc_html__( 'Slide Border', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/slide-border.svg' ) ),
						'is_pro' => ! rawAddons()->has_pro()
					],

                    'fill-border' => [
						'title'  => esc_html__( 'Fill Border', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/fill-border.svg' ) ),
						'is_pro' => ! rawAddons()->has_pro()
					],

                    'slide-bg' => [
						'title'  => esc_html__( 'Slide Background', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/slide-bg.svg' ) ),
						'is_pro' => ! rawAddons()->has_pro()
					],

                    'slide-cricle' => [
						'title'  => esc_html__( 'Slide Circle', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/slide-cricle.svg' ) ),
						'is_pro' => ! rawAddons()->has_pro()
					],

					'slide' => [
						'title'  => esc_html__( 'Slide Text Button', 'raw-addons' ),
						'url'    => esc_url( Fns::get_assets_url( 'images/layout/button/slide.svg' ) ),
						'is_pro' => ! rawAddons()->has_pro()
					],

				],
				'classes'      => 'raw-addons-col-3',
				'default'      => 'default',
				'prefix_class' => 'rawadd-btn-',
				'render_type'  => 'template',
			]
		);

		$this->add_control(
			'slide_direction',
			[
				'label'        => esc_html__( 'Slide Direction', 'neeon-core' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'to-top'    => esc_html__( 'To top', 'neeon-core' ),
					'to-bottom' => esc_html__( 'To bottom', 'neeon-core' ),
					'to-right' => esc_html__( 'To right', 'neeon-core' ),
					'to-left' => esc_html__( 'To left', 'neeon-core' ),
				],
				'default'      => 'to-top',
				'prefix_class' => 'slide-',
				'render_type'  => 'template',
				'condition'    => [
					'layout' => ['slide', 'slide-bg'],
				]
			]
		);
		$this->add_control(
			'animi_direction',
			[
				'label'        => esc_html__( 'Direction', 'neeon-core' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'horizontal' => esc_html__( 'Horizontal', 'neeon-core' ),
					'vertical'   => esc_html__( 'Vertical', 'neeon-core' ),
				],
				'default'      => 'horizontal',
				'prefix_class' => 'animi-dir-',
				'render_type'  => 'template',
				'condition'    => [
					'layout' => ['open-close', 'slide-border' ],
				]
			]
		);

		$this->add_control(
			'button_text',
			[
				'label'       => esc_html__( 'Button Text', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => false,
				'default'     => esc_html__( 'Read More', 'raw-addons' ),
				'dynamic'     => [
					'active' => true,
				],
			]
		);

		$this->add_control(
			'button_text2',
			[
				'label'       => esc_html__( 'Button Text 2', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => false,
				'default'     => esc_html__( 'Click!', 'raw-addons' ),
				'condition'   => [
					'layout' => $this->dual_layout,
				],
				'dynamic'     => [
					'active' => true,
				],
			]
		);

		$this->add_control(
			'link',
			[
				'label'         => __( 'Button Link', 'raw-addons' ),
				'type'          => Controls_Manager::URL,
				'label_block'   => false,
				'placeholder'   => __( 'https://your-link.com', 'raw-addons' ),
				'show_external' => true,
				'dynamic'       => [
					'active' => true,
				],
				'default'       => [
					'url' => '#',
				],
			]
		);

		$this->add_control(
			'btn_size',
			[
				'label'   => esc_html__( 'Size', 'neeon-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'md',
				'options' => [
					'xs' => esc_html__( 'Extra Small', 'elementor' ),
					'sm' => esc_html__( 'Small', 'elementor' ),
					'md' => esc_html__( 'Medium', 'elementor' ),
					'lg' => esc_html__( 'Large', 'elementor' ),
					'xl' => esc_html__( 'Extra Large', 'elementor' ),
				],
			]
		);

		$this->add_control(
			'btn_icon',
			[
				'label'            => esc_html__( 'Icon', 'elementor' ),
				'type'             => Controls_Manager::ICONS,
				'fa4compatibility' => 'icon',
				'skin'             => 'inline',
				'label_block'      => false,
			]
		);

		$this->add_control(
			'icon_position',
			[
				'label'     => __( 'Icon Position', 'raw-addons' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'right',
				'options'   => [
					'left'  => esc_html__( 'Left', 'raw-addons' ),
					'right' => esc_html__( 'Right', 'raw-addons' ),
					'both'  => esc_html__( 'Both', 'raw-addons' ),
				],
				'condition' => [
					'btn_icon[value]!' => '',
				]
			]
		);


		$this->add_responsive_control(
			'align',
			[
				'label'        => esc_html__( 'Position', 'elementor' ),
				'type'         => Controls_Manager::CHOOSE,
				'options'      => [
					'left'    => [
						'title' => esc_html__( 'Left', 'elementor' ),
						'icon'  => 'eicon-h-align-left',
					],
					'center'  => [
						'title' => esc_html__( 'Center', 'elementor' ),
						'icon'  => 'eicon-h-align-center',
					],
					'right'   => [
						'title' => esc_html__( 'Right', 'elementor' ),
						'icon'  => 'eicon-h-align-right',
					],
					'justify' => [
						'title' => esc_html__( 'Stretch', 'elementor' ),
						'icon'  => 'eicon-h-align-stretch',
					],
				],
				'prefix_class' => 'elementor%s-align-',
			]
		);

		$start = is_rtl() ? 'right' : 'left';
		$end   = is_rtl() ? 'left' : 'right';

		$this->add_responsive_control(
			'content_align',
			[
				'label'     => esc_html__( 'Alignment', 'elementor' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'start'         => [
						'title' => esc_html__( 'Start', 'elementor' ),
						'icon'  => "eicon-text-align-{$start}",
					],
					'center'        => [
						'title' => esc_html__( 'Center', 'elementor' ),
						'icon'  => 'eicon-text-align-center',
					],
					'end'           => [
						'title' => esc_html__( 'End', 'elementor' ),
						'icon'  => "eicon-text-align-{$end}",
					],
					'space-between' => [
						'title' => esc_html__( 'Space between', 'elementor' ),
						'icon'  => 'eicon-text-align-justify',
					],
				],
				'selectors' => [
					'{{WRAPPER}} .rawadd-btn-wrapper .raw-btn' => 'justify-content: {{VALUE}};',
				],
				'condition' => [ 'align' => 'justify' ],
			]
		);

		$this->add_control(
			'button_primary_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Primary Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} ' => '--button-primary-color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'button_secondary_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Secondary Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} ' => '--button-secondary-color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Button Settings
	 *
	 * @return void
	 */
	protected function button_settings() {
		$this->start_controls_section(
			'button_settings',
			[
				'label' => esc_html__( 'Button Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'button_typo',
				'label'    => esc_html__( 'Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .rawadd-btn',
			]
		);

		$this->add_responsive_control(
			'button_padding',
			[
				'label'      => __( 'Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'button_radius',
			[
				'label'      => __( 'Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-btn' => '--btnBorderRadius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'wave_pos',
			[
				'label'      => __( 'Wave Position', 'neuzin-core' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => - 300,
						'max'  => 1,
						'step' => 1,
					],
				],
				'condition'  => [
					'layout' => 'liquid',
				],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-btn' => '--wavePos:{{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'snake_width',
			[
				'label'      => __( 'Snake Border Width', 'neuzin-core' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 1,
						'max'  => 10,
						'step' => 0.5,
					],
				],
				'condition'  => [
					'layout' => 'snake-border',
				],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-btn' => '--snakeBorderWidth:{{SIZE}}{{UNIT}};',
				],
			]
		);

		//Button style Tabs
		$this->start_controls_tabs(
			'button_style_tabs', [
			]
		);

		$this->start_controls_tab(
			'button_style_normal_tab',
			[
				'label' => __( 'Normal', 'raw-addons' ),
			]
		);
		$this->add_control(
			'button_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-btn' => 'color: {{VALUE}}',
				],
			]
		);

        $this->add_control(
			'button_color2',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Text 2 Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-btn' => '--btnText2Color: {{VALUE}}',
				],
                'condition' => [
                    'layout' => 'slide',
                ]
			]
		);

		$condition = [ 'ripple', 'gradient' ];

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'button_bg_color',
				'label'          => __( 'Background', 'raw-addons' ),
				'types'          => [ 'classic', 'gradient' ],
				'exclude'        => [ 'image' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'raw-addons' ),
					],
				],
				'condition'      => [
					'layout!' => $condition,
				],
				'selector'       => '{{WRAPPER}} .rawadd-btn',
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'button_bg_color_alt',
				'label'          => __( 'Background', 'raw-addons' ),
				'types'          => [ 'gradient' ],
				'exclude'        => [ 'image' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'raw-addons' ),
					],
				],
				'condition'      => [
					'layout' => $condition,
				],
				'selector'       => '{{WRAPPER}} .rawadd-btn',
			]
		);

		$this->add_control(
			'wave_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Wave Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-btn' => '--rawaddWaveColor: {{VALUE}}',
				],
				'condition' => [
					'layout' => 'liquid',
				]
			]
		);

		$this->add_control(
			'snake_border1',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Snake Border 1', 'neuzin-core' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-btn' => '--snakeBorder1: {{VALUE}};',
				],
				'condition' => [
					'layout' => 'snake-border',
				],
			]
		);

		$this->add_control(
			'snake_border2',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Snake Border 2', 'neuzin-core' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-btn' => '--snakeBorder2: {{VALUE}};',
				],
				'condition' => [
					'layout' => 'snake-border',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'button_border',
				'selector' => '{{WRAPPER}} .rawadd-btn',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'button_box_shadow',
				'label'    => __( 'Box Shadow', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .rawadd-btn',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'button_style_hover_tab',
			[
				'label' => __( 'Hover', 'raw-addons' ),
			]
		);

		$this->add_control(
			'button_hover_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-btn:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'button_bg_hover_color',
				'label'          => __( 'Background', 'raw-addons' ),
				'types'          => [ 'classic', 'gradient' ],
				'exclude'        => [ 'image' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'raw-addons' ),
					],
				],
				'condition'      => [
					'layout!' => $condition,
				],
				'selector'       => '{{WRAPPER}} .rawadd-btn:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'button_bg_hover_color2',
				'label'          => __( 'Background', 'raw-addons' ),
				'types'          => [ 'classic', 'gradient' ],
				'exclude'        => [ 'image' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Background', 'raw-addons' ),
					],
				],
				'condition'      => [
					'layout' => $condition,
				],
				'selector'       => '{{WRAPPER}} .rawadd-btn:hover',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'button_hover_border',
				'selector' => '{{WRAPPER}} .rawadd-btn:hover',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'button_hover_box_shadow',
				'label'    => __( 'Box Shadow', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .rawadd-btn:hover',
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Icon Settings
	 *
	 * @return void
	 */
	protected function icon_settings() {
		$this->start_controls_section(
			'icon_settings',
			[
				'label'     => esc_html__( 'Icon Settings', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'btn_icon[value]!' => '',
				]
			]
		);


		$this->add_control(
			'icon_size',
			[
				'label'      => __( 'Icon Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .rawadd-btn :is(i, svg)' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'icon_gap',
			[
				'label'              => __( 'Icon Gap', 'neuzin-core' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'selectors'          => [
					'{{WRAPPER}} .rawadd-btn :is(i, svg)' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'allowed_dimensions' => 'horizontal',
				'default'            => [
					'top'      => '',
					'right'    => '',
					'bottom'   => '',
					'left'     => '',
					'isLinked' => false,
				],
			]
		);
		$this->add_control(
			'icon_translate_hover',
			[
				'label'        => esc_html__( 'Move Icon Hover', 'neuzin-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'no',
				'return_value' => 'yes',
				'prefix_class' => 'icon-move-x-',
			]
		);

		$this->add_control(
			'btn_icon_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Icon Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .rawadd-btn :is(i, svg)' => 'color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Content Render
	 *
	 * @return void
	 */
	protected function render() {
		$data         = $this->get_settings();
		$layout       = $data['layout'];
		$button_text  = $data['button_text'];
		$button_text2 = $data['button_text2'] ?? null;
		$btn_class    = "rawadd-btn";

		if ( ! empty( $data['btn_size'] ) ) {
			$btn_class .= " btn-size-" . $data['btn_size'];
		}
		if ( empty( $button_text ) ) {
			return;
		}

		?>
        <div class="rawadd-button-wrapper">
            <a class="rawadd-btn-link" <?php Fns::link_attr( $data['link'] ); ?>>
                <div class="<?php echo esc_attr( $btn_class ) ?>">
					<?php
					//Print span layout specific
					$this->print_span( $layout );

					if ( in_array( $data['icon_position'], [ 'both', 'left' ] ) ) {
						Icons_Manager::render_icon( $data['btn_icon'], [ 'aria-hidden' => 'true' ] );
					} ?>
                    <span class="btn-label"><?php echo esc_html( $button_text ); ?></span>

					<?php if ( $button_text2 && in_array( $layout, $this->dual_layout ) ) : ?>
                        <span class="dual-label"><?php echo esc_html( $button_text2 ); ?></span>
					<?php endif; ?>

					<?php
					if ( in_array( $data['icon_position'], [ 'both', 'right' ] ) ) {
						Icons_Manager::render_icon( $data['btn_icon'], [ 'aria-hidden' => 'true' ] );
					}
					?>
                </div>
            </a>
        </div>
		<?php
	}

	protected function print_span( $layout ) {
		$count = null;
		if ( 'snake-border' == $layout ) {
			$count = 4;
		} elseif ( 'liquid' == $layout ) {
			$count = 1;
		}
		if ( ! $count ) {
			return;
		}
		for ( $i = 0; $i < $count; $i ++ ) {
			echo '<span class="span"></span>';
		}
	}

}