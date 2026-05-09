<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Text_Stroke;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Icons_Manager;
use Elementor\Plugin;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Title Class
 */
class SectionTitle extends ElementorBase
{

    /**
     * Class Constructor
     *
     * @param $data
     * @param $args
     *
     * @throws \Exception
     */
    public function __construct($data = [], $args = null)
    {
        $this->raw_addons_name = esc_html__('Section Title', 'raw-addons');
        $this->raw_addons_base = 'raw-addons-title';
        parent::__construct($data, $args);
    }

    /**
     * Register Controls
     *
     * @return void
     */
    protected function register_controls()
    {
        $this->general_settings();
        $this->common_settings();
        $this->subtitle_settings();
        $this->main_title_settings();
        $this->description_settings();
        $this->background_title_settings();
    }

    /**
     * General Settings
     * @return void
     */
    public function general_settings()
    {
        $this->start_controls_section(
            'sec_general',
            [
                        'label' => esc_html__('General', 'raw-addons-core'),
                        'tab'   => Controls_Manager::TAB_CONTENT,
                ]
        );

        $this->add_control(
            'layout',
            [
                        'label'        => esc_html__('Style', 'raw-addons'),
                        'type'         => Controls_Manager::SELECT,
                        'default'      => '1',
                        'options'      => [
                                '1' => __('Style 1', 'raw-addons'),
                                '2' => __('Style 2', 'raw-addons'),
                                '3' => __('Style 3', 'raw-addons'),
                                '4' => __('Style 4', 'raw-addons'),
                                '5' => __('Style 5', 'raw-addons'),
                        ],
                        'prefix_class' => 'layout-',
                        'render_type'  => 'template',
                ]
        );

        $this->add_control(
            'sub_title',
            [
                        'label'       => esc_html__('Top Sub Title', 'raw-addons-core'),
                        'type'        => Controls_Manager::TEXT,
                        'label_block' => true,
                        'default'     => 'Welcome to Listpress',
                ]
        );

        $this->add_control(
            'title',
            [
                        'label'       => esc_html__('Main Title', 'raw-addons-core'),
                        'type'        => Controls_Manager::TEXTAREA,
                        'rows'        => 3,
                        'default'     => "We're going to became <br><span>partners for the long run</span>",
                        'description' => esc_html__("If you would like to use different color then separate word by <span>.", 'raw-addons-core'),
                ]
        );

        $this->add_control(
            'description',
            [
                        'label'   => esc_html__('Description', 'raw-addons-core'),
                        'type'    => Controls_Manager::WYSIWYG,
                        'default' => 'Lorem Ipsum has been standard daand scrambled. Rimply dummy text of the printing and typesetting industry',
                ]
        );

        $this->add_control(
            'bg_title',
            [
                        'label' => esc_html__('Background Title', 'raw-addons-core'),
                        'type'  => Controls_Manager::TEXT,
                ]
        );

        $this->end_controls_section();
    }

    /**
     * Common Settings
     * @return void
     */
    public function common_settings()
    {
        $this->start_controls_section(
            'Common Settings',
            [
                        'label' => esc_html__('Common Settings', 'raw-addons-core'),
                        'tab'   => Controls_Manager::TAB_STYLE,
                ]
        );

        $this->add_responsive_control(
            'alignment',
            [
                        'label'     => __('Alignment', 'raw-addons-core'),
                        'type'      => Controls_Manager::CHOOSE,
                        'options'   => [
                                'left'   => [
                                        'title' => __('Left', 'raw-addons-core'),
                                        'icon'  => 'eicon-text-align-left',
                                ],
                                'center' => [
                                        'title' => __('Center', 'raw-addons-core'),
                                        'icon'  => 'eicon-text-align-center',
                                ],
                                'right'  => [
                                        'title' => __('Right', 'raw-addons-core'),
                                        'icon'  => 'eicon-text-align-right',
                                ],
                        ],
                        'selectors' => [
                                '{{WRAPPER}} .section-title-wrapper' => 'text-align: {{VALUE}};',
                        ],
                        'separator' => 'before',
                ]
        );

        $this->add_control(
            'section_title_color',
            [
                        'type'        => Controls_Manager::COLOR,
                        'label'       => esc_html__('All colors together', 'raw-addons-core'),
                        'description' => esc_html__('You can overwrite all color from their own settings.', 'raw-addons-core'),
                        'selectors'   => [
                                '{{WRAPPER}} .section-title-wrapper :is(.top-sub-title, .top-sub-title i, .main-title, .main-title span, .description, .background-title)' => 'color: {{VALUE}}',
                                '{{WRAPPER}} .section-title-wrapper .top-sub-title svg path'                                                                               => 'fill: {{VALUE}}',
                        ],
                ]
        );

        $this->add_responsive_control(
            'section_title_wrap_margin',
            [
                        'label'              => __('Wrapper Margin', 'raw-addons-core'),
                        'type'               => Controls_Manager::DIMENSIONS,
                        'size_units'         => [ 'px' ],
                        'allowed_dimensions' => 'vertical',
                        'default'            => [
                                'top'      => '',
                                'right'    => '',
                                'bottom'   => '30',
                                'left'     => '',
                                'isLinked' => false,
                        ],
                        'selectors'          => [
                                '{{WRAPPER}} .section-title-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
                        ],
                ]
        );

        $this->end_controls_section();
    }

    /**
     * Main Title Settings
     * @return void
     */
    public function main_title_settings()
    {
        $this->start_controls_section(
            'title_settings',
            [
                        'label' => esc_html__('Main Title Settings', 'raw-addons-core'),
                        'tab'   => Controls_Manager::TAB_STYLE,
                ]
        );

        $this->add_control(
            'main_title_tag',
            [
                        'label'   => esc_html__('Title Tag', 'rawaddons'),
                        'type'    => Controls_Manager::SELECT,
                        'default' => 'h2',
                        'options' => [
                                'h1' => esc_html__('H1', 'rawaddons'),
                                'h2' => esc_html__('H2', 'rawaddons'),
                                'h3' => esc_html__('H3', 'rawaddons'),
                                'h4' => esc_html__('H4', 'rawaddons'),
                                'h5' => esc_html__('H5', 'rawaddons'),
                                'h6' => esc_html__('H6', 'rawaddons'),
                        ],
                ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                        'name'     => 'title_typo',
                        'label'    => esc_html__('Typography', 'raw-addons-core'),
                        'selector' => '{{WRAPPER}} .section-title-wrapper .main-title',
                ]
        );

        $this->add_responsive_control(
            'heading_margin',
            [
                        'label'              => __('Margin', 'raw-addons-core'),
                        'type'               => Controls_Manager::DIMENSIONS,
                        'size_units'         => [ 'px' ],
                        'allowed_dimensions' => 'vertical',
                        'default'            => [
                                'top'      => '',
                                'right'    => '',
                                'bottom'   => '',
                                'left'     => '',
                                'isLinked' => false,
                        ],
                        'selectors'          => [
                                '{{WRAPPER}} .main-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
                        ],
                ]
        );

        $this->add_control(
            'title_color',
            [
                        'type'      => Controls_Manager::COLOR,
                        'label'     => esc_html__('Color', 'raw-addons-core'),
                        'selectors' => [
                                'body {{WRAPPER}} .section-title-wrapper .main-title' => 'color: {{VALUE}}',
                        ],
                ]
        );

        $this->add_control(
            'title_color_two',
            [
                        'type'        => Controls_Manager::COLOR,
                        'label'       => esc_html__('Color 2', 'raw-addons-core'),
                        'description' => esc_html__("If you would like to use different color then separate word by <span> from main title.", 'raw-addons-core'),
                        'selectors'   => [
                                'body {{WRAPPER}} .section-title-wrapper .main-title span' => 'color: {{VALUE}}',
                        ],
                ]
        );

        $this->animation_settings('main_title', '.main-title', '500');

        $this->end_controls_section();
    }

    /**
     * Sub Title Settings
     * @return void
     */
    public function subtitle_settings()
    {
        $this->start_controls_section(
            'subtitle_settings',
            [
                        'label' => esc_html__('Sub Title Settings', 'raw-addons-core'),
                        'tab'   => Controls_Manager::TAB_STYLE,
                ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                        'name'     => 'subtitle_typo',
                        'label'    => esc_html__('Typography', 'raw-addons-core'),
                        'selector' => '{{WRAPPER}} .section-title-wrapper .top-sub-title',
                ]
        );

        $this->add_responsive_control(
            'subtitle_margin',
            [
                        'label'              => __('Margin', 'raw-addons-core'),
                        'type'               => Controls_Manager::DIMENSIONS,
                        'size_units'         => [ 'px' ],
                        'allowed_dimensions' => 'vertical',
                        'default'            => [
                                'top'      => '',
                                'right'    => '',
                                'bottom'   => '',
                                'left'     => '',
                                'isLinked' => false,
                        ],
                        'selectors'          => [
                                '{{WRAPPER}} .top-sub-title-wrap' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
                        ],
                ]
        );

        $this->add_control(
            'subtitle_color',
            [
                        'type'      => Controls_Manager::COLOR,
                        'label'     => esc_html__('Color', 'raw-addons-core'),
                        'selectors' => [
                                'body {{WRAPPER}} .section-title-wrapper .top-sub-title' => 'color: {{VALUE}}',
                        ],
                ]
        );

        $this->add_control(
            'subtitle_icon_heading',
            [
                        'label'     => __('Icon Setting', 'raw-addons'),
                        'type'      => Controls_Manager::HEADING,
                        'separator' => 'before',
                ]
        );


        $this->add_control(
            'subtitle_icon_position',
            [
                        'label'   => __('Icon Visibility', 'raw-addons-core'),
                        'type'    => \Elementor\Controls_Manager::SELECT,
                        'default' => 'none',
                        'options' => [
                                'left'  => __('Left', 'raw-addons-core'),
                                'right' => __('Right', 'raw-addons-core'),
                                'both'  => __('Both', 'raw-addons-core'),
                                'none'  => __('None', 'raw-addons-core'),
                        ],
                ]
        );

        $this->add_control(
            'subtitle_icon',
            [
                        'label'       => esc_html__('Choose Icon', 'textdomain'),
                        'type'        => \Elementor\Controls_Manager::ICONS,
                        'default'     => [
                                'value'   => 'fas fa-circle',
                                'library' => 'fa-solid',
                        ],
                        'recommended' => [
                                'fa-solid'   => [
                                        'circle',
                                        'dot-circle',
                                        'square-full',
                                ],
                                'fa-regular' => [
                                        'circle',
                                        'dot-circle',
                                        'square-full',
                                ],
                        ],
                        'condition'   => [
                                'subtitle_icon_position!' => 'none',
                        ],
                ]
        );

        $this->add_control(
            'subtitle_icon_size',
            [
                        'label'     => __('Icon Size (px)', 'raw-addons'),
                        'type'      => \Elementor\Controls_Manager::NUMBER,
                        'min'       => 0,
                        'max'       => 50,
                        'step'      => 1,
                        'default'   => 7,
                        'selectors' => [
                                '{{WRAPPER}} .section-title-wrapper .top-sub-title i'   => 'font-size: {{SIZE}}px;',
                                '{{WRAPPER}} .section-title-wrapper .top-sub-title svg' => 'width: {{SIZE}}px; height: {{SIZE}}px;',
                        ],
                        'condition' => [
                                'subtitle_icon_position!' => 'none',
                        ],
                ]
        );

        $this->add_control(
            'subtitle_icon_gap',
            [
                        'label'     => __('Icon Gap (px)', 'raw-addons'),
                        'type'      => \Elementor\Controls_Manager::NUMBER,
                        'min'       => 0,
                        'max'       => 50,
                        'step'      => 1,
                        'default'   => '',
                        'selectors' => [
                                '{{WRAPPER}} .section-title-wrapper .top-sub-title' => 'gap: {{VALUE}}px',
                        ],
                        'condition' => [
                                'subtitle_icon_position!' => 'none',
                        ],
                ]
        );
        $this->add_control(
            'subtitle_icon_color',
            [
                        'type'      => Controls_Manager::COLOR,
                        'label'     => esc_html__('Icon Color', 'raw-addons-core'),
                        'selectors' => [
                                'body {{WRAPPER}} .section-title-wrapper .top-sub-title i'        => 'color: {{VALUE}}',
                                'body {{WRAPPER}} .section-title-wrapper .top-sub-title svg path' => 'fill: {{VALUE}}',
                        ],
                        'condition' => [
                                'subtitle_icon_position!' => 'none',
                        ],
                ]
        );

        $this->animation_settings('subtitle', '.top-sub-title-wrap', '300');

        $this->end_controls_section();
    }

    /**
     * Description Settings
     * @return void
     */
    public function description_settings()
    {
        $this->start_controls_section(
            'description_settings',
            [
                        'label' => esc_html__('Description Settings', 'raw-addons-core'),
                        'tab'   => Controls_Manager::TAB_STYLE,
                ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                        'name'     => 'description_typo',
                        'label'    => esc_html__('Typography', 'raw-addons-core'),
                        'selector' => '{{WRAPPER}} .section-title-wrapper .description',
                ]
        );

        $this->add_responsive_control(
            'description_margin',
            [
                        'label'              => __('Margin', 'raw-addons-core'),
                        'type'               => Controls_Manager::DIMENSIONS,
                        'size_units'         => [ 'px' ],
                        'allowed_dimensions' => 'vertical',
                        'default'            => [
                                'top'      => '',
                                'right'    => '',
                                'bottom'   => '',
                                'left'     => '',
                                'isLinked' => false,
                        ],
                        'selectors'          => [
                                '{{WRAPPER}} .section-title-wrapper .description' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
                        ],
                ]
        );

        $this->add_control(
            'description_color',
            [
                        'type'      => Controls_Manager::COLOR,
                        'label'     => esc_html__('Color', 'raw-addons-core'),
                        'selectors' => [
                                'body {{WRAPPER}} .section-title-wrapper .description' => 'color: {{VALUE}}',
                        ],
                ]
        );

        $this->animation_settings('description', '.description', '700');

        $this->end_controls_section();
    }

    /**
     * Backgrounded Settings
     * @return void
     */
    public function background_title_settings()
    {
        $this->start_controls_section(
            'background_title_settings',
            [
                        'label' => esc_html__('Background Title Settings', 'raw-addons-core'),
                        'tab'   => Controls_Manager::TAB_STYLE,
                ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                        'name'     => 'background_title_typo',
                        'label'    => esc_html__('Typography', 'raw-addons-core'),
                        'selector' => '{{WRAPPER}} .section-title-wrapper .background-title',
                ]
        );

        $this->add_control(
            'bg_title_style',
            [
                        'label'   => __('Title Style', 'raw-addons-core'),
                        'type'    => \Elementor\Controls_Manager::SELECT,
                        'default' => 'solid',
                        'options' => [
                                'solid'   => __('Solid', 'raw-addons-core'),
                                'outline' => __('Outline', 'raw-addons-core'),
                        ],
                ]
        );

        $this->add_control(
            'background_title_border_width',
            [
                        'label'      => __('Outline Width', 'raw-addons-core'),
                        'type'       => Controls_Manager::SLIDER,
                        'size_units' => [ 'px' ],
                        'range'      => [
                                'px' => [
                                        'min'  => 0.1,
                                        'max'  => 5,
                                        'step' => 1,
                                ],
                        ],
                        'selectors'  => [
                                '{{WRAPPER}} .section-title-wrapper .background-title' => ' -webkit-text-stroke-width:{{SIZE}}{{UNIT}};',
                        ],
                        'condition'  => [
                                'bg_title_style' => 'outline'
                        ]
                ]
        );

        $this->add_control(
            'background_title_opacity',
            [
                        'label'      => __('Opacity', 'raw-addons-core'),
                        'type'       => Controls_Manager::SLIDER,
                        'size_units' => [ 'px' ],
                        'range'      => [
                                'px' => [
                                        'min'  => 0,
                                        'max'  => 1,
                                        'step' => 0.1,
                                ],
                        ],
                        'selectors'  => [
                                '{{WRAPPER}} .section-title-wrapper .background-title' => 'opacity:{{SIZE}};',
                        ],
                ]
        );

        $this->add_responsive_control(
            'background_title_position',
            [
                        'label'              => __('Position', 'raw-addons-core'),
                        'type'               => Controls_Manager::DIMENSIONS,
                        'size_units'         => [ 'px' ],
                        'default'            => [
                                'top'      => '0',
                                'right'    => '',
                                'bottom'   => '',
                                'left'     => '0',
                                'isLinked' => false,
                        ],
                        'allowed_dimensions' => [ 'top', 'left' ],
                        'selectors'          => [
                                '{{WRAPPER}} .section-title-wrapper .background-title' => 'top: {{TOP}}{{UNIT}}; right: {{RIGHT}}{{UNIT}};',
                        ],
                ]
        );

        $this->add_control(
            'background_title_color',
            [
                        'type'      => Controls_Manager::COLOR,
                        'label'     => esc_html__('Color', 'raw-addons-core'),
                        'selectors' => [
                                'body {{WRAPPER}} .section-title-wrapper .background-title' => 'color: {{VALUE}}; -webkit-text-stroke-color:{{VALUE}};',
                        ],
                ]
        );

        $this->animation_settings('bg_title', '.background-title', '100');
        $this->end_controls_section();
    }

    protected function animation_settings($id, $class, $delay = '0')
    {

        $this->add_control(
            $id . '_heading',
            [
                        'label'     => esc_html__('Animation Settings', 'raw-addons'),
                        'type'      => Controls_Manager::HEADING,
                        'separator' => 'before',
                ]
        );

        $this->add_control(
            $id . '_enable_animation',
            [
                        'label'        => esc_html__('Enable Animation', 'raw-addons'),
                        'type'         => \Elementor\Controls_Manager::SWITCHER,
                        'label_on'     => __('Yes', 'raw-addons'),
                        'label_off'    => __('No', 'raw-addons'),
                        'default'      => false,
                        'return_value' => 'yes',
                ]
        );


        $this->add_control(
            $id . '_split',
            [
                        'label'        => esc_html__('Split words', 'raw-addons'),
                        'type'         => \Elementor\Controls_Manager::SWITCHER,
                        'label_on'     => __('On', 'raw-addons'),
                        'label_off'    => __('Off', 'raw-addons'),
                        'default'      => false,
                        'return_value' => 'yes',
                        'condition'    => [
                                $id . '_enable_animation' => 'yes',
                        ],
                        'description'  => esc_html__('Animation apply for each character. Any HTML markup wont work if you enable this feature.', 'raw-addons'),
                ]
        );


        $this->add_control(
            $id . '_animation',
            [
                        'label'              => esc_html__('Animation', 'raw-addons'),
                        'type'               => Controls_Manager::ANIMATION,
                        'frontend_available' => true,
                        'render_type'        => 'template',
                        'default'            => 'fadeInUp',
                        'label_block'        => false,
                        'condition'          => [
                                $id . '_enable_animation' => 'yes',
                        ]
                ]
        );

        $this->add_control(
            $id . '_duration',
            [
                        'label'       => esc_html__('Speed', 'raw-addons'),
                        'type'        => Controls_Manager::SELECT,
                        'options'     => [
                                '1250' => esc_html__('Default (1250ms)', 'raw-addons'),
                                '500'  => esc_html__('Faster (500ms)', 'raw-addons'),
                                '750'  => esc_html__('Fast (750ms)', 'raw-addons'),
                                '1500' => esc_html__('Slow (1500ms)', 'raw-addons'),
                                '2000' => esc_html__('Slower (2000ms)', 'raw-addons'),
                                '3000' => esc_html__('Very Slow (3000ms)', 'raw-addons'),
                                '4000' => esc_html__('3000ms', 'raw-addons'),
                                '5000' => esc_html__('5000ms', 'raw-addons'),
                        ],
                        'render_type' => 'template',
                        'default'     => '500',
                        'selectors'   => [
                                "{{WRAPPER}} $class" => 'animation-duration: {{VALUE}}ms',
                        ],
                        'condition'   => [
                                $id . '_enable_animation' => 'yes',
                        ]
                ]
        );

        $this->add_control(
            $id . '_delay',
            [
                        'label'       => esc_html__('Delay', 'raw-addons') . ' (ms)',
                        'type'        => Controls_Manager::NUMBER,
                        'default'     => $delay,
                        'min'         => 0,
                        'step'        => 100,
                        'render_type' => 'template',
                        'selectors'   => [
                                "{{WRAPPER}} $class" => 'animation-delay: {{VALUE}}ms',
                        ],
                        'condition'   => [
                                $id . '_enable_animation' => 'yes',
                        ]
                ]
        );
    }

    protected function main_title_render($data)
    {
        $animation_settings = wp_json_encode([ '_animation' => $data['main_title_animation'] ]);
        $allowed_tags       = apply_filters('raw_addons_allowed_html_headings_tag', [ 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'div' ]);
        $title_tag          = in_array(strtolower($data['main_title_tag']), $allowed_tags, true) ? $data['main_title_tag'] : 'div';

        $enable_animation = $data['main_title_enable_animation'] === 'yes';
        $split_title      = $data['main_title_split'] === 'yes';
        $tag              = esc_attr($title_tag);
        $el_invisible     = esc_attr($data['el_invisible']);
        $settings         = esc_attr($animation_settings);
        $title_plain      = wp_strip_all_tags($data['title']);
        ?>

        <<?php echo esc_attr($tag); ?>
        class="main-title<?php echo $enable_animation && ! $split_title ? ' elementor-element ' . $el_invisible : ''; ?>"
        <?php if ($enable_animation && ! $split_title) : ?>
            data-settings="<?php echo $settings; ?>" data-element_type="widget"
        <?php endif; ?>
        >
        <?php if ($enable_animation && $split_title) :
            $duration       = (int) $data['main_title_duration'];
            $split_chars    = $this->custom_split_with_space_after($title_plain);
            $total_chars    = max(count($split_chars), 1);
            $delay_per_char = $duration / $total_chars;

            foreach ($split_chars as $i => $char) {
                printf(
                    '<div class="elementor-element %s" data-element_type="widget" data-settings="%s" style="display:inline-block; animation-delay:%dms;">%s</div>',
                    $el_invisible,
                    $settings,
                    ( $i + 1 ) * $delay_per_char,
                    str_replace(' ', '&nbsp;', esc_html($char))
                );
            }
        else :
            Fns::html($data['title'], 'plain');
        endif; ?>
        </<?php echo esc_attr($tag); ?>>
        <?php
    }

    protected function sub_title_render($data)
    {
        if (! $data['sub_title']) {
            return;
        }
        $enable_animation = $data['subtitle_enable_animation'] === 'yes';
        $split_title      = $data['subtitle_split'] === 'yes';
        $invisible        = $data['el_invisible'];
        $attribute        = $splitAttribute = $classes = '';
        if ('yes' === $data['subtitle_enable_animation']) {
            $classes         = Fns::class_list([ $invisible ]);
            $_animation_json = wp_json_encode([ '_animation' => $data['subtitle_animation'] ]);
            $attribute       .= " data-settings={$_animation_json}";
            $attribute       .= " data-element_type=widget";
        }

        if ($data['subtitle_split'] === 'yes') {
            $splitAttribute = $attribute;
            $attribute      = $classes = '';
        }
        ?>
        <div class="top-sub-title-wrap elementor-element <?php echo esc_attr($classes) ?>" <?php echo esc_attr($attribute) ?>>
                <span class="top-sub-title">
                    <?php
                    if ($enable_animation && $split_title) {
                        $description       = wp_strip_all_tags($data['sub_title']);
                        $animi_duration    = $data['subtitle_duration'];
                        $split_description = $this->custom_split_with_space_after($description);
                        $total_split       = $animi_duration / count($split_description);

                        if (in_array($data['subtitle_icon_position'], [ 'both', 'left' ])) {
                            Icons_Manager::render_icon(
                                $data['subtitle_icon'],
                                [
                                            'class'             => "elementor-element $invisible",
                                            'data-settings'     => $_animation_json,
                                            'aria-hidden'       => 'true',
                                            'data-element_type' => 'widget'
                                    ]
                            );
                        }

                        foreach ($split_description as $i => $char) {
                            printf(
                                "<div class='elementor-element %s' %s style='display:inline-block; %s'>%s</div>",
                                esc_attr($invisible),
                                esc_attr($splitAttribute),
                                esc_attr('animation-delay:' . ( $i + 1 ) * $total_split . 'ms'),
                                str_replace(' ', '&nbsp;', esc_html($char))
                            );
                        }

                        if (in_array($data['subtitle_icon_position'], [ 'both', 'right' ])) {
                            Icons_Manager::render_icon(
                                $data['subtitle_icon'],
                                [
                                            'class'             => "elementor-element $invisible",
                                            'data-settings'     => $_animation_json,
                                            'aria-hidden'       => 'true',
                                            'data-element_type' => 'widget',
                                            'style'             => 'animation-delay:' . ( $i + 1 ) * $total_split . 'ms'
                                    ]
                            );
                        }
                    } else {
                        if (in_array($data['subtitle_icon_position'], [ 'both', 'left' ])) {
                            Icons_Manager::render_icon($data['subtitle_icon'], [ 'aria-hidden' => 'true' ]);
                        }
                        echo esc_html($data['sub_title']);
                        if (in_array($data['subtitle_icon_position'], [ 'both', 'right' ])) {
                            Icons_Manager::render_icon($data['subtitle_icon'], [ 'aria-hidden' => 'true' ]);
                        }
                    }


                    ?>
                </span>
        </div>
        <?php
    }

    protected function description_render($data)
    {
        if (! $data['description']) {
            return;
        }
        $enable_animation = $data['description_enable_animation'] === 'yes';
        $split_title      = $data['description_split'] === 'yes';

        $invisible = $data['el_invisible'];
        $attribute = $splitAttribute = $classes = '';
        if ('yes' === $data['description_enable_animation']) {
            $classes         = Fns::class_list([ $invisible ]);
            $_animation_json = wp_json_encode([ '_animation' => $data['description_animation'] ]);
            $attribute       .= " data-settings={$_animation_json}";
            $attribute       .= " data-element_type=widget";
        }

        if ($data['description_split'] === 'yes') {
            $splitAttribute = $attribute;
            $attribute      = $classes = '';
        }
        ?>
        <div class="description elementor-element <?php echo esc_attr($classes) ?>" <?php echo esc_attr($attribute) ?>>
            <?php
            if ($enable_animation && $split_title) {
                $description       = wp_strip_all_tags($data['description']);
                $animi_duration    = $data['description_duration'];
                $split_description = $this->custom_split_with_space_after($description);
                $total_split       = $animi_duration / count($split_description);
                foreach ($split_description as $i => $char) {
                    printf(
                        "<div class='elementor-element %s' %s style='display:inline-block; %s'>%s</div>",
                        esc_attr($invisible),
                        esc_attr($splitAttribute),
                        esc_attr('animation-delay:' . ( $i + 1 ) * $total_split . 'ms'),
                        str_replace(' ', '&nbsp;', esc_html($char))
                    );
                }
            } else {
                echo wp_kses_post($data['description']);
            }
            ?>
        </div>
        <?php
    }

    protected function bg_title_render($data)
    {
        if (! $data['bg_title']) {
            return;
        }
        $enable_animation = $data['bg_title_enable_animation'] === 'yes';
        $split_title      = $data['bg_title_split'] === 'yes';
        $attribute        = $splitAttribute = $classes = '';
        if ('yes' === $data['bg_title_enable_animation']) {
            $classes         = Fns::class_list([ $data['el_invisible'] ]);
            $_animation_json = wp_json_encode([ '_animation' => $data['bg_title_animation'] ]);
            $attribute       .= " data-settings={$_animation_json}";
            $attribute       .= " data-element_type=widget";
        }

        if ($data['bg_title_split'] === 'yes') {
            $splitAttribute = $attribute;
            $attribute      = $classes = '';
        }
        ?>

        <div class="background-title elementor-element <?php echo esc_attr($classes) ?>" <?php echo esc_attr($attribute) ?>>
            <?php
            if ($enable_animation && $split_title) {
                $description       = wp_strip_all_tags($data['bg_title']);
                $animi_duration    = $data['bg_title_duration'];
                $split_description = $this->custom_split_with_space_after($description);
                $total_split       = $animi_duration / count($split_description);

                foreach ($split_description as $i => $char) {
                    printf(
                        "<div class='elementor-element %s' %s style='display:inline-block; %s'>%s</div>",
                        esc_attr($data['el_invisible']),
                        esc_attr($splitAttribute),
                        esc_attr('animation-delay:' . ( $i + 1 ) * $total_split . 'ms'),
                        str_replace(' ', '&nbsp;', esc_html($char))
                    );
                }
            } else {
                echo esc_html($data['bg_title']);
            }
            ?>
        </div>
        <?php
    }

    /**
     * Content Render
     *
     * @return void
     */
    protected function render()
    {
        $data = $this->get_settings();
//      Fns::get_template( "elementor/section-title/style-1", $data );
        $data['el_invisible'] = ! Plugin::$instance->editor->is_edit_mode() ? 'elementor-invisible' : '';
        ?>
        <div class="section-title-wrapper">
            <!--Background Title-->

            <?php $this->bg_title_render($data); ?>

            <div class="title-inner-wrapper">

                <!--Top Sub Title-->
                <?php $this->sub_title_render($data) ?>

                <!--Main Title-->
                <?php $this->main_title_render($data); ?>

                <!--Description-->
                <?php $this->description_render($data); ?>
            </div>
        </div>
        <?php
    }
}