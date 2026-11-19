<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Embed;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Css_Filter;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use RawAddons\Helper\Fns;
use RawAddons\Abstracts\ElementorBase;
use Elementor\Utils;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * InfoBox Class
 */
class InfoBox extends ElementorBase {

	/**
	 * Class constructor
	 *
	 * @param $data
	 * @param $args
	 *
	 * @throws \Exception
	 */
	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Info Box', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-info-box';
		$this->raw_addons_icon = 'lucide-info';
		parent::__construct( $data, $args );
	}

	/**
	 * Register Controls
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->info_box();
		$this->box_settings();
		$this->icon_settings();
		$this->image_settings();
		$this->title_settings();
		$this->subtitle_settings();
		$this->content_settings();
		$this->button_settings();
	}

	/**
	 * Info Box Content
	 *
	 * @return void
	 */
	protected function info_box() {
		$this->start_controls_section(
			'raw_addons_info_box',
			[
				'label' => esc_html__( 'Info Box', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Layout', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'style-1',
				'options' => [
					'style-1'  => __( 'Style 1', 'raw-addons' ),
					'style-2'  => __( 'Style 2', 'raw-addons' ),
					'style-3'  => __( 'Style 3', 'raw-addons' ),
					'style-4'  => __( 'Style 4', 'raw-addons' ),
					'style-5'  => __( 'Style 5', 'raw-addons' ),
					'style-6'  => __( 'Style 6', 'raw-addons' ),
					'style-7'  => __( 'Style 7', 'raw-addons' ),
					'style-8'  => __( 'Style 8', 'raw-addons' ),
					'style-9'  => __( 'Style 9', 'raw-addons' ),
					'style-10' => __( 'Style 10', 'raw-addons' ),
					'style-11' => __( 'Style 11', 'raw-addons' ),
					'style-12' => __( 'Style 12', 'raw-addons' ),
				],

			]
		);

		$this->add_control(
			'icon_type',
			[
				'label'       => __( 'Icon Type', 'raw-addons' ),
				'description' => esc_html__( 'Show a font icon or an uploaded image with the text.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'icon',
				'options'     => [
					'icon'  => __( 'Icon', 'raw-addons' ),
					'image' => __( 'Image', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'icon_shape',
			[
				'label'        => __( 'Icon Shape', 'raw-addons' ),
				'description'  => esc_html__( 'Default uses the layout’s own icon look; Circle and Square add a shaped background.', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'default',
				'options'      => [
					'default' => __( 'Default', 'raw-addons' ),
					'circle'  => __( 'Circle', 'raw-addons' ),
					'square'  => __( 'Square', 'raw-addons' ),
				],
				'prefix_class' => 'icon-shape-'
			]
		);

		$this->add_control(
			'image',
			[
				'label'       => __( 'Choose Image', 'raw-addons' ),
				'description' => esc_html__( 'Only an image picked from the Media Library is shown; the placeholder is not.', 'raw-addons' ),
				'type'        => Controls_Manager::MEDIA,
				'default'     => [
					'url' => Utils::get_placeholder_image_src(),
				],
				'condition'   => [
					'icon_type' => [ 'image' ],
				],
			]
		);

		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			[
				'name'      => 'thumbnail',
				'exclude'   => [ 'custom' ],
				'include'   => [],
				'default'   => 'full',
				'condition' => [
					'icon_type' => [ 'image' ],
				],
			]
		);

		$this->add_control(
			'info_icon',
			[
				'label'            => __( 'Choose Icon', 'raw-addons' ),
				'type'             => Controls_Manager::ICONS,
				'fa4compatibility' => 'icon',
				'default'          => [
					'value'   => 'far fa-star',
					'library' => 'fa-solid',
				],
				'condition'        => [
					'icon_type' => [ 'icon' ],
				],
			]
		);

		$this->add_control(
			'title',
			[
				'label'       => esc_html__( 'Title', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Enhance Customer Experience',
				'label_block' => true,
			]
		);

		$this->add_control(
			'subtitle',
			[
				'label'       => esc_html__( 'Subtitle', 'raw-addons' ),
				'description' => esc_html__( 'Text shown below the title. Leave empty to hide it.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'default'     => 'Delivering Excellence, Every Step of the Way',
				'label_block' => true,
			]
		);

		$this->add_control(
			'content',
			[
				'label'       => esc_html__( 'Content', 'raw-addons' ),
				'description' => esc_html__( 'Main text below the subtitle. Leave empty to hide it.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => 'Delight your customers with personalized experiences tailored to their unique needs. Build trust, loyalty, and long-lasting relationships through innovative engagement',
				'label_block' => true,
			]
		);

		$this->add_control(
			'link',
			[
				'label'         => __( 'Link', 'raw-addons' ),
				'description'   => esc_html__( 'Links the title and shows the button. Leave empty for no link or button.', 'raw-addons' ),
				'type'          => Controls_Manager::URL,
				'placeholder'   => __( 'https://your-link.com', 'raw-addons' ),
				'show_external' => true,
				'dynamic'       => [
					'active' => true,
				],
				'default'       => [
					'url'         => '',
					'is_external' => true,
					'nofollow'    => true,
				],
			]
		);

		$this->add_control(
			'btn_visibility',
			[
				'label'        => __( 'Button Visibility', 'raw-addons' ),
				'description'  => esc_html__( 'Show on Hover reveals the button only while the box is hovered.', 'raw-addons' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'always-show',
				'render_type'  => 'template',
				'options'      => [
					'hide'        => __( 'Hide', 'raw-addons' ),
					'always-show' => __( 'Always Show', 'raw-addons' ),
					'show-hover'  => __( 'Show on Hover', 'raw-addons' ),
				],
				'condition'    => [
					'link[url]!' => '',
				],
				'prefix_class' => 'button-',
			]
		);

		$this->add_control(
			'read_more_btn',
			[
				'label'       => esc_html__( 'Button Text', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Read More',
				'label_block' => true,
				'condition'   => [
					'btn_visibility!' => 'hide',
					'link[url]!'      => '',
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
	protected function box_settings() {

		$this->start_controls_section(
			'box_settings',
			[
				'label' => esc_html__( 'Box Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'icon_position',
			[
				'label'        => __( 'Icon Position', 'raw-addons' ),
				'description'  => esc_html__( 'Where the icon or image sits relative to the text.', 'raw-addons' ),
				'type'         => Controls_Manager::CHOOSE,
				'default'      => 'center',
				'options'      => [
					'left'   => [
						'title' => __( 'Left', 'raw-addons' ),
						'icon'  => 'eicon-h-align-left',
					],
					'center' => [
						'title' => __( 'Top', 'raw-addons' ),
						'icon'  => 'eicon-v-align-top',
					],
					'right'  => [
						'title' => __( 'Right', 'raw-addons' ),
						'icon'  => 'eicon-h-align-right',
					],
					'bottom' => [
						'title' => __( 'Bottom', 'raw-addons' ),
						'icon'  => 'eicon-v-align-bottom',
					],
				],
				'prefix_class' => 'icon-position-',
				'toggle'       => false,
			]
		);

		$this->add_responsive_control(
			'icon_h_align',
			[
				'label'        => __( 'Horizontal Align', 'raw-addons' ),
				'description'  => esc_html__( 'Lines up the icon and text vertically when the icon is beside the text.', 'raw-addons' ),
				'type'         => Controls_Manager::CHOOSE,
				'options'      => [
					'flex-start' => [
						'title' => esc_html__( 'Start', 'raw-addons' ),
						'icon'  => 'eicon-align-start-v',
					],
					'center'     => [
						'title' => esc_html__( 'Center', 'raw-addons' ),
						'icon'  => 'eicon-align-center-v',
					],
					'flex-end'   => [
						'title' => esc_html__( 'End', 'raw-addons' ),
						'icon'  => 'eicon-align-end-v',
					],
				],
				'prefix_class' => 'icon-h-align-',
				'toggle'       => true,
				'condition'    => [
					'icon_position' => [ 'left', 'right' ],
				],
				'selectors'    => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .service-box' => 'align-items: {{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'text_align',
			[
				'label'        => __( 'Alignment', 'raw-addons' ),
				'type'         => Controls_Manager::CHOOSE,
				'options'      => [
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
				'prefix_class' => 'text-align-',
				'toggle'       => true,
			]
		);

		$this->add_control(
			'social_icon_gap',
			[
				'label'       => __( 'Gap', 'raw-addons' ),
				'description' => esc_html__( 'Space between the icon area and the text.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px' ],
				'range'       => [
					'px' => [
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					],
				],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .service-box' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'content_border_top_color',
			[
				'type'        => Controls_Manager::COLOR,
				'label'       => esc_html__( 'Middle Border Color', 'raw-addons' ),
				'description' => esc_html__( 'Color of the box’s bottom border line in Style 2.', 'raw-addons' ),
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper.style-2 .service-box' => 'border-bottom-color: {{VALUE}}',
				],
				'condition'   => [
					'layout' => 'style-2'
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Title Settings
	 *
	 * @return void
	 */
	protected function title_settings() {
		$this->start_controls_section(
			'title_settings',
			[
				'label' => esc_html__( 'Title Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'label'    => esc_html__( 'Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-info-box-wrapper .info-title',
			]
		);

		$this->add_responsive_control(
			'title_spacing',
			[
				'label'              => __( 'Title Spacing', 'raw-addons' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'allowed_dimensions' => 'vertical',
				'selectors'          => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .info-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_control(
			'title_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .info-title'   => 'color: {{VALUE}}',
					'{{WRAPPER}} .raw-addons-info-box-wrapper .info-title a' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'title_hover_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Hover Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper:hover .info-title'   => 'color: {{VALUE}} !important',
					'{{WRAPPER}} .raw-addons-info-box-wrapper:hover .info-title a' => 'color: {{VALUE}} !important',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * SubTitle Settings
	 *
	 * @return void
	 */
	protected function subtitle_settings() {
		$this->start_controls_section(
			'subtitle_settings',
			[
				'label' => esc_html__( 'Sub Title Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'subtitle_typography',
				'label'    => esc_html__( 'Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-info-box-wrapper .subtitle',
			]
		);

		$this->add_responsive_control(
			'subtitle_spacing',
			[
				'label'              => __( 'Spacing', 'raw-addons' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'allowed_dimensions' => 'vertical',
				'selectors'          => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .subtitle' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_control(
			'subtitle_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .subtitle' => 'color: {{VALUE}}',
				],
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
		// Text Title.
		$this->start_controls_section(
			'text_settings',
			[
				'label' => esc_html__( 'Text Settings', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'content_typography',
				'label'    => esc_html__( 'Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-info-box-wrapper .text',
			]
		);

		$this->add_responsive_control(
			'content_spacing',
			[
				'label'              => __( 'Text Spacing', 'raw-addons' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'allowed_dimensions' => 'vertical',
				'selectors'          => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_control(
			'content_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .text' => 'color: {{VALUE}} !important',
				],
			]
		);

		$this->add_control(
			'content_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Text Background', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .text' => 'background-color: {{VALUE}} !important',
				],
			]
		);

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
					'icon_type' => [ 'icon' ],
				],
			]
		);

		$this->add_responsive_control(
			'icon_size',
			[
				'type'       => Controls_Manager::SLIDER,
				'label'      => esc_html__( 'Icon font size', 'raw-addons' ),
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 20,
						'max'  => 150,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .icon-holder .elementor-icon' => 'font-size: {{SIZE}}{{UNIT}};',
				],

			]
		);

		$this->add_responsive_control(
			'icon_holder_width',
			[
				'type'        => Controls_Manager::SLIDER,
				'label'       => esc_html__( 'Icon holder width', 'raw-addons' ),
				'description' => esc_html__( 'Width of the icon area when the icon is beside the text.', 'raw-addons' ),
				'size_units'  => [ 'px' ],
				'range'       => [
					'px' => [
						'min'  => 20,
						'max'  => 500,
						'step' => 1,
					],
				],
				'condition'   => [
					'icon_position' => [ 'left', 'right' ]
				],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .icon-holder .elementor-icon' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'icon_spacing',
			[
				'label'      => __( 'Icon Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .elementor-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_control(
			'icon_radius',
			[
				'type'        => Controls_Manager::SLIDER,
				'label'       => esc_html__( 'Border Radius (If needed)', 'raw-addons' ),
				'description' => esc_html__( 'Rounds the icon’s background corners; 50% makes a circle.', 'raw-addons' ),
				'size_units'  => [ '%' ],
				'range'       => [
					'%' => [
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					],
				],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .elementor-icon' => 'border-radius: {{SIZE}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'icon_margin',
			[
				'label'       => __( 'Icon Spacing', 'raw-addons' ),
				'description' => esc_html__( 'Margin around the icon area, separating it from the text.', 'raw-addons' ),
				'type'        => Controls_Manager::DIMENSIONS,
				'size_units'  => [ 'px' ],
				'default'     => [
					'top'      => '',
					'right'    => '',
					'bottom'   => '',
					'left'     => '',
					'isLinked' => false,
				],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .icon-holder' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		// Start Icon Style Tab.
		$this->start_controls_tabs(
			'icon_style_tabs'
		);

		// Normal Style.
		$this->start_controls_tab(
			'icon_style_normal_tab',
			[
				'label' => __( 'Normal', 'raw-addons' ),
			]
		);
		$this->add_control(
			'icon_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .elementor-icon' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'     => 'icon_bg',
				'label'    => __( 'Background', 'raw-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-info-box-wrapper .elementor-icon',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'icon-border',
				'label'    => __( 'Icon Border', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-info-box-wrapper .elementor-icon',
			]
		);


		$this->end_controls_tab();

		// Hover Style
		$this->start_controls_tab(
			'icon_style_hover_tab',
			[
				'label' => __( 'Hover', 'raw-addons' ),
			]
		);

		$this->add_control(
			'icon_hover_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color:hover', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper:hover .elementor-icon' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'     => 'icon_bg_hover',
				'label'    => __( 'Background:hover', 'raw-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-info-box-wrapper:hover .elementor-icon',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'           => 'icon-border-hover',
				'label'          => __( 'Icon Border:hover', 'raw-addons' ),
				'fields_options' => [
					'color' => [
						'dynamic' => [],
					],
				],
				'selector'       => '{{WRAPPER}} .raw-addons-info-box-wrapper:hover .elementor-icon',
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();
		// End Icon Style Tab.

		$this->end_controls_section();
	}

	/**
	 * Image Settings
	 *
	 * @return void
	 */
	protected function image_settings() {
		$this->start_controls_section(
			'image_settings',
			[
				'label'     => esc_html__( 'Image Settings', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'icon_type' => [ 'image' ],
				],
			]
		);

		$this->add_responsive_control(
			'image_space',
			[
				'label'       => esc_html__( 'Spacing', 'raw-addons' ),
				'description' => esc_html__( 'Space between the image and the text.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px', 'custom' ],
				'range'       => [
					'px' => [
						'max' => 100,
					],
				],
				'selectors'   => [
					'{{WRAPPER}}.icon-position-right .icon-holder'              => 'margin-left: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}}.icon-position-left .icon-holder'               => 'margin-right: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}}.icon-position-center .icon-holder'             => 'margin-bottom: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}}.icon-position-bottom .icon-holder'             => 'margin-top: {{SIZE}}{{UNIT}};',
					'(mobile){{WRAPPER}} .raw-addons-info-box-wrapper .icon-holder' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'image_size',
			[
				'label'       => esc_html__( 'Width', 'raw-addons' ),
				'description' => esc_html__( 'Width of the image area; the image scales to fit it.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px', '%', 'custom' ],
				'range'       => [
					'%' => [
						'min' => 5,
						'max' => 100,
					],
				],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .icon-holder'               => 'width: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .raw-addons-info-box-wrapper .icon-holder .img-wrap img' => 'width: 100%;height:auto;',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'image_border',
				'selector'  => '{{WRAPPER}} .raw-addons-info-box-wrapper .icon-holder img',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'image_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'separator'  => 'after',
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .icon-holder img' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'hover_animation',
			[
				'label'       => esc_html__( 'Hover Animation', 'raw-addons' ),
				'description' => esc_html__( 'Animates the image when the mouse moves over it.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'options'     => Fns::el_animation(),
				'render_type' => 'template',
			]
		);

		$this->start_controls_tabs( 'image_effects' );

		$this->start_controls_tab( 'normal',
			[
				'label' => esc_html__( 'Normal', 'raw-addons' ),
			]
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			[
				'name'     => 'css_filters',
				'selector' => '{{WRAPPER}} .raw-addons-info-box-wrapper .icon-holder img',
			]
		);

		$this->add_control(
			'image_opacity',
			[
				'label'     => esc_html__( 'Opacity', 'raw-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'max'  => 1,
						'min'  => 0.10,
						'step' => 0.01,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .icon-holder img' => 'opacity: {{SIZE}};',
				],
			]
		);

		$this->add_control(
			'background_hover_transition',
			[
				'label'       => esc_html__( 'Transition Duration', 'raw-addons' ) . ' (s)',
				'description' => esc_html__( 'How long the image takes to change on hover, in seconds.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'default'     => [
					'size' => 0.3,
				],
				'range'       => [
					'px' => [
						'min'  => 0,
						'max'  => 3,
						'step' => 0.1,
					],
				],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .icon-holder img' => 'transition-duration: {{SIZE}}s',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'hover',
			[
				'label' => esc_html__( 'Hover', 'raw-addons' ),
			]
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			[
				'name'     => 'css_filters_hover',
				'selector' => '{{WRAPPER}}:hover .raw-addons-info-box-wrapper .icon-holder img',
			]
		);

		$this->add_control(
			'image_opacity_hover',
			[
				'label'     => esc_html__( 'Opacity', 'raw-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'max'  => 1,
						'min'  => 0.10,
						'step' => 0.01,
					],
				],
				'selectors' => [
					'{{WRAPPER}}:hover .raw-addons-info-box-wrapper .icon-holder img' => 'opacity: {{SIZE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}


	/**
	 * Read More Button
	 *
	 * @return void
	 */
	protected function button_settings() {
		$this->start_controls_section(
			'button_settings',
			[
				'label'     => esc_html__( 'Button Settings', 'raw-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'btn_visibility!' => 'hide',
					'link[url]!'      => '',
				],
			]
		);

		$this->add_control(
			'button_style',
			[
				'label'       => esc_html__( 'Button Style', 'raw-addons' ),
				'description' => esc_html__( 'Button Style gives the link a button look; Link Style keeps it as text.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'btn',
				'options'     => [
					'link' => esc_html__( 'Link Style', 'raw-addons' ),
					'btn'  => esc_html__( 'Button Style', 'raw-addons' ),
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'readmore_btn_typography',
				'label'    => esc_html__( 'Typography', 'raw-addons' ),
				'selector' => '{{WRAPPER}} .raw-addons-info-box-wrapper .readmore',
			]
		);

		$this->add_responsive_control(
			'readmore_border_radius',
			[
				'label'       => __( 'Read More Padding', 'raw-addons' ),
				'description' => esc_html__( 'Rounds the button’s corners.', 'raw-addons' ),
				'type'        => Controls_Manager::DIMENSIONS,
				'size_units'  => [ 'px' ],
				'condition'   => [
					'button_style' => 'btn',
				],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .readmore' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'readmore_padding',
			[
				'label'      => __( 'Read More Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'condition'  => [
					'button_style' => 'btn',
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .readmore' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		// Button Icon Settings.
		$this->add_control(
			'button_icon_heading',
			[
				'label'     => __( 'Button Icon Settings', 'raw-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'show_btn_icon',
			[
				'label'        => __( 'Show Button Icon', 'raw-addons' ),
				'description'  => esc_html__( 'Adds an icon next to the button text.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'raw-addons' ),
				'label_off'    => __( 'Hide', 'raw-addons' ),
				'return_value' => 'yes',
				'default'      => false,
			]
		);

		$this->add_control(
			'button_icon',
			[
				'label'            => esc_html__( 'Icon', 'raw-addons' ),
				'type'             => Controls_Manager::ICONS,
				'fa4compatibility' => 'icon',
				'default'          => [
					'value'   => 'fas fa-angle-right',
					'library' => 'fa-solid',
				],
				'condition'        => [
					'show_btn_icon' => 'yes',
				],
			]
		);

		$this->add_control(
			'btn_icon_position',
			[
				'label'       => __( 'Icon Positioin', 'raw-addons' ),
				'description' => esc_html__( 'Which side of the button text the icon sits on.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'row',
				'options'     => [
					'row-reverse' => Fns::label_rtl( 'Right', 'Left' ),
					'row'         => Fns::label_rtl( 'Left', 'Right' ),
				],
				'condition'   => [
					'show_btn_icon' => 'yes',
				],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .readmore' => 'flex-direction: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'btn_icon_gap',
			[
				'label'       => __( 'Icon Gap', 'raw-addons' ),
				'description' => esc_html__( 'Space between the button text and its icon.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px' ],
				'range'       => [
					'px' => [
						'min'  => 0,
						'max'  => 50,
						'step' => 0,
					],
				],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .readmore' => 'gap: {{SIZE}}{{UNIT}};',
				],
				'condition'   => [
					'show_btn_icon' => 'yes',
				],
			]
		);

		$this->add_control(
			'btn_icon_font_size',
			[
				'label'      => __( 'Icon Size', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 10,
						'max'  => 200,
						'step' => 1,
					],
				],
				'default'    => [
					'unit' => 'px',
					'size' => 16,
				],
				'selectors'  => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .readmore .elementor-icon' => 'font-size:{{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'show_btn_icon' => 'yes',
				],
			]
		);

		$this->add_control(
			'btn_icon_y_postion',
			[
				'label'       => __( 'Icon Y Position', 'raw-addons' ),
				'description' => esc_html__( 'Nudges the icon up or down to line it up with the text.', 'raw-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px' ],
				'range'       => [
					'px' => [
						'min'  => - 20,
						'max'  => 20,
						'step' => 0.1,
					],
				],
				'default'     => [
					'unit' => 'px',
					'size' => 0,
				],
				'selectors'   => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .readmore :is(i, svg)' => 'transform: translateY( {{SIZE}}{{UNIT}} );',
				],
				'condition'   => [
					'show_btn_icon' => 'yes',
				],
			]
		);

		// Start read_more Style Tab.
		$this->start_controls_tabs(
			'read_more_style_tabs'
		);

		// Normal Style.
		$this->start_controls_tab(
			'btn_style_normal_tab',
			[
				'label' => __( 'Normal', 'raw-addons' ),
			]
		);

		$this->add_control(
			'btn_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .readmore' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'btn_icon_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Icon Color', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .readmore :is(i, svg)' => 'color: {{VALUE}}; fill: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'btn_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .readmore' => 'background-color: {{VALUE}}',
				],
				'condition' => [
					'button_style' => 'btn',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'      => 'btn_shadow',
				'label'     => __( 'Box Shadow', 'raw-addons' ),
				'selector'  => '{{WRAPPER}} .raw-addons-info-box-wrapper .readmore',
				'condition' => [
					'button_style' => 'btn',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'btn_border',
				'label'     => __( 'Border', 'raw-addons' ),
				'selector'  => '{{WRAPPER}} .raw-addons-info-box-wrapper .readmore',
				'condition' => [
					'button_style' => 'btn',
				],
			]
		);

		$this->end_controls_tab();

		// Hover Style
		$this->start_controls_tab(
			'btn_style_h_tab',
			[
				'label' => __( 'Hover', 'raw-addons' ),
			]
		);

		$this->add_control(
			'btn_color_h',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Color Hover', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .readmore:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'btn_icon_color_h',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Icon Color Hover', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .readmore:hover :is(i, svg)' => 'color: {{VALUE}}; fill: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'btn_bg_h',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background:hover', 'raw-addons' ),
				'selectors' => [
					'{{WRAPPER}} .raw-addons-info-box-wrapper .readmore:hover' => 'background-color: {{VALUE}}',
				],
				'condition' => [
					'button_style' => 'btn',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'      => 'btn_shadow_h',
				'label'     => __( 'Box Shadow:hover', 'raw-addons' ),
				'selector'  => '{{WRAPPER}} .raw-addons-info-box-wrapper .readmore:hover',
				'condition' => [
					'button_style' => 'btn',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'btn_border_h',
				'label'     => __( 'Border:hover', 'raw-addons' ),
				'selector'  => '{{WRAPPER}} .raw-addons-info-box-wrapper .readmore:hover',
				'condition' => [
					'button_style' => 'btn',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}


	/**
	 * Content Render
	 *
	 * @return void
	 */
	protected function render() {
		$data = $this->get_settings();

		// Hover Animation: Elementor's own hover classes (and their stylesheet), or this plugin's slide effects.
		$data['image_hover_class'] = '';
		$animation                 = ! empty( $data['hover_animation'] ) ? sanitize_key( $data['hover_animation'] ) : '';
		if ( $animation ) {
			if ( in_array( $animation, [ 'toptobottom', 'bottomtotop', 'lefttoright', 'righttoleft' ], true ) ) {
				$data['image_hover_class'] = 'raw-addons-hover-' . $animation;
			} else {
				$data['image_hover_class'] = 'elementor-animation-' . $animation;
				if ( isset( \Elementor\Plugin::$instance->assets_loader ) && method_exists( \Elementor\Plugin::$instance->assets_loader, 'enable_assets' ) ) {
					\Elementor\Plugin::$instance->assets_loader->enable_assets( [ 'styles' => [ 'e-animation-' . $animation ] ] );
				}
			}
		}

		Fns::get_template( "elementor/info-box/{$data['layout']}", $data );
	}
}