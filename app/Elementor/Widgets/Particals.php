<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use RawAddons\Abstracts\ElementorBase;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Particals widget class for Elementor.
 *
 * Extends the ElementorBase to provide custom particle effects via frontend configuration.
 */
class Particals extends ElementorBase {

	/**
	 * Constructor for the Particals widget.
	 *
	 * Sets the widget name and base ID, and calls the parent constructor.
	 *
	 * @param array $data Optional. Widget data.
	 * @param mixed $args Optional. Additional widget arguments.
	 */
	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Partical', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-partical';
		$this->raw_addons_icon = 'icon-sparkles';
		parent::__construct( $data, $args );
	}

	/**
	 * Enqueue required JavaScript files for the widget.
	 *
	 * Registers the 'particles' script on the frontend.
	 */
	public function get_script_depends() {
		return [ 'particles' ];
	}

	/**
	 * Register particle widget controls in Elementor editor.
	 *
	 * Adds UI fields to configure particle styles, shapes, sizes, colors,
	 * linking lines, motion speed, and hover interactions.
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'section_particles_settings',
			[
				'label' => __( 'Particles Settings', 'plugin-name' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'style',
			[
				'label'   => esc_html__( 'Style', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'style-1',
				'options' => [
					'style-1' => __( 'Default Particals', 'raw-addons' ),
					'style-2' => __( 'Random Dots', 'raw-addons' ),
				],
			]
		);

		// 1. Number of particles
		$this->add_control(
			'particles_number',
			[
				'label'   => __( 'Number of Particles', 'plugin-name' ),
				'type'    => \Elementor\Controls_Manager::SLIDER,
				'default' => [
					'size' => 80,
				],
				'range'   => [
					'px' => [
						'min' => 10,
						'max' => 200,
					],
				],
			]
		);

		// 2. Particle color

		// 3. Particle shape
		$this->add_control(
			'particles_shape_type',
			[
				'label'   => __( 'Particle Shape', 'plugin-name' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'circle',
				'options' => [
					'circle'   => 'Circle',
					'triangle' => 'Triangle',
					'polygon'  => 'Polygon',
					'star'     => 'Star',
				],
			]
		);

		// 4. Particle size
		$this->add_control(
			'particles_size',
			[
				'label'   => __( 'Particle Size', 'plugin-name' ),
				'type'    => \Elementor\Controls_Manager::SLIDER,
				'default' => [
					'size' => 5,
				],
				'range'   => [
					'px' => [
						'min' => 1,
						'max' => 20,
					],
				],
			]
		);

		// 5. Link lines between particles
		$this->add_control(
			'line_linked_enable',
			[
				'label'     => __( 'Link Lines Between Particles', 'plugin-name' ),
				'type'      => \Elementor\Controls_Manager::SWITCHER,
				'default'   => 'yes',
				'condition' => [
					'style' => 'style-1',
				],
			]
		);

		// 6. Particle movement speed
		$this->add_control(
			'particles_speed',
			[
				'label'   => __( 'Movement Speed', 'plugin-name' ),
				'type'    => \Elementor\Controls_Manager::SLIDER,
				'default' => [
					'size' => 6,
				],
				'range'   => [
					'px' => [
						'min' => 1,
						'max' => 20,
					],
				],
			]
		);

		// 7. Interactivity on hover
		$this->add_control(
			'hover_interaction',
			[
				'label'     => __( 'Hover Interaction', 'plugin-name' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'repulse',
				'condition' => [
					'style' => 'style-1',
				],
				'options'   => [
					'none'    => 'None',
					'grab'    => 'Grab',
					'bubble'  => 'Bubble',
					'repulse' => 'Repulse',
				],
			]
		);

		$this->add_control(
			'line_color',
			[
				'label'     => __( 'Line Color', 'plugin-name' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'alpha'     => false,
				'condition' => [
					'style' => 'style-1',
				],
			]
		);

		$this->add_control(
			'particles_color',
			[
				'label'       => esc_html__( 'Particle Colors', 'textdomain' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => [
					[
						'name'    => 'list_title',
						'label'   => esc_html__( 'Title', 'textdomain' ),
						'type'    => \Elementor\Controls_Manager::TEXT,
						'default' => esc_html__( 'List Title', 'textdomain' ),
						'alpha'   => false,
					],
					[
						'name'  => 'list_color',
						'label' => esc_html__( 'Color', 'textdomain' ),
						'type'  => \Elementor\Controls_Manager::COLOR,
					],
				],
				'default'     => [
					[
						'list_title' => 'Green',
						'list_color' => '#48bb0f',
					],
					[
						'list_title' => 'Red',
						'list_color' => '#fd5c4c',
					],
					[
						'list_title' => 'Teal',
						'list_color' => '#0fbbb4',
					],
					[
						'list_title' => 'Blue',
						'list_color' => '#4c7cfd',
					],
					[
						'list_title' => 'Pink',
						'list_color' => '#ff3f80',
					],
				],
				'title_field' => '{{{ list_title }}}',
			]
		);
		$this->end_controls_section();
	}

	/**
	 * Get formatted particle.js settings array based on user-selected options.
	 *
	 * Dynamically builds the settings array for particle.js initialization based on the
	 * selected style and associated controls.
	 *
	 * @param array $settings Elementor widget settings.
	 *
	 * @return array Particle configuration array compatible with particles.js.
	 */
	public function get_particals_settings( $settings ) {
		if ( 'style-1' == $settings['style'] ) {
			$particles_settings = [
				'particles'     => [
					'number'      => [
						'value'   => 80,
						'density' => [
							'enable'     => true,
							'value_area' => 800,
						],
					],
					'color'       => [
						'value' => '#ffffff',
					],
					'shape'       => [
						'type'    => 'circle',
						'stroke'  => [
							'width' => 0,
							'color' => '#000000',
						],
						'polygon' => [
							'nb_sides' => 5,
						],
						'image'   => [
							'src'    => 'img/github.svg',
							'width'  => 100,
							'height' => 100,
						],
					],
					'opacity'     => [
						'value'  => 0.5,
						'random' => false,
						'anim'   => [
							'enable'      => false,
							'speed'       => 1,
							'opacity_min' => 0.1,
							'sync'        => false,
						],
					],
					'size'        => [
						'value'  => 5,
						'random' => true,
						'anim'   => [
							'enable'   => false,
							'speed'    => 40,
							'size_min' => 0.1,
							'sync'     => false,
						],
					],
					'line_linked' => [
						'enable'   => true,
						'distance' => 150,
						'color'    => '#f00',
						'opacity'  => 0.4,
						'width'    => 1,
					],
					'move'        => [
						'enable'    => true,
						'speed'     => 6,
						'direction' => 'none',
						'random'    => false,
						'straight'  => false,
						'out_mode'  => 'out',
						'attract'   => [
							'enable'  => false,
							'rotateX' => 600,
							'rotateY' => 1200,
						],
					],
				],
				'interactivity' => [
					'detect_on' => 'canvas',
					'events'    => [
						'onhover' => [
							'enable' => true,
							'mode'   => 'repulse',
						],
						'onclick' => [
							'enable' => true,
							'mode'   => 'push',
						],
						'resize'  => true,
					],
					'modes'     => [
						'grab'    => [
							'distance'    => 400,
							'line_linked' => [
								'opacity' => 1,
							],
						],
						'bubble'  => [
							'distance' => 400,
							'size'     => 40,
							'duration' => 2,
							'opacity'  => 8,
							'speed'    => 3,
						],
						'repulse' => [
							'distance' => 200,
						],
						'push'    => [
							'particles_nb' => 4,
						],
						'remove'  => [
							'particles_nb' => 2,
						],
					],
				],
				'retina_detect' => true,
				'config_demo'   => [
					'hide_card'           => false,
					'background_color'    => '#b61924',
					'background_image'    => '',
					'background_position' => '50% 50%',
					'background_repeat'   => 'no-repeat',
					'background_size'     => 'cover',
				],
			];

			// 5. Link lines toggle
			$particles_settings['particles']['line_linked']['enable'] = $settings['line_linked_enable'] === 'yes' ? true : false;

			// Line color.
			if ( ! empty( $settings['line_color'] ) ) {
				$particles_settings['particles']['line_linked']['color'] = $settings['line_color'];
			}

			// 7. Hover interaction
			if ( ! empty( $settings['hover_interaction'] ) && $settings['hover_interaction'] !== 'none' ) {
				$particles_settings['interactivity']['events']['onhover'] = [
					'enable' => true,
					'mode'   => $settings['hover_interaction'],
				];
			} else {
				$particles_settings['interactivity']['events']['onhover']['enable'] = false;
			}
		} else {
			$particles_settings = [
				'particles'     => [
					'number'      => [
						'value'   => 20,
						'density' => [
							'enable'     => true,
							'value_area' => 800,
						],
					],
					'color'       => [
						'value' => [ '#48bb0f', '#fd5c4c', '#0fbbb4', '#4c7cfd', '#ff3f80' ],
					],
					'shape'       => [
						'type' => 'circle',
					],
					'size'        => [
						'value'  => 5,
						'random' => true,
						'anim'   => [
							'enable' => true,
							'speed'  => 1,
						],
					],
					'opacity'     => [
						'value'  => 1,
						'random' => false,
					],
					'line_linked' => [
						'enable' => false,
					],
					'move'        => [
						'direction' => 'none',
						'attract'   => [
							'enable' => true,
						],
					],
				],
				'interactivity' => [
					'detect_on' => 'canvas',
					'events'    => [
						'onhover' => [
							'enable' => false,
						],
						'onclick' => [
							'enable' => false,
						],
					],
				],
				'retina_detect' => true,
			];
		}

		// 1. Particle count
		if ( isset( $settings['particles_number']['size'] ) ) {
			$particles_settings['particles']['number']['value'] = (int) $settings['particles_number']['size'];
		}

		// 2. Particle color
		if ( ! empty( $settings['particles_color'] ) ) {
			$colorList = wp_list_pluck( $settings['particles_color'], 'list_color' );
			$particles_settings['particles']['color']['value'] = $colorList;
		}

		// 3. Particle shape
		if ( ! empty( $settings['particles_shape_type'] ) ) {
			$particles_settings['particles']['shape']['type'] = $settings['particles_shape_type'];
		}

		// 4. Particle size
		if ( isset( $settings['particles_size']['size'] ) ) {
			$particles_settings['particles']['size']['value'] = (float) $settings['particles_size']['size'];
		}

		// 6. Particle movement speed
		if ( isset( $settings['particles_speed']['size'] ) ) {
			$particles_settings['particles']['move']['speed'] = (float) $settings['particles_speed']['size'];
		}

		return $particles_settings;
	}

	/**
	 *    Render the particle widget output on the frontend.
	 *
	 * @return void
	 */
	protected function render() {
		$setting           = $this->get_settings();
		$partical_settings = $this->get_particals_settings( $setting )
		?>
		<div class="raw-addons-particals-js" id="particles-js" data-particals-setting="<?php echo esc_js( wp_json_encode( $partical_settings ) ); ?>"></div>
		<?php
	}
}