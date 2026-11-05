<?php
/**
 * Custom CSS extension — adds a per-element CSS textarea on the Advanced tab
 * and injects the rules into Elementor's generated stylesheet so they appear
 * live in the editor preview as well as on the frontend.
 *
 * The `selector` placeholder is replaced with the element's unique wrapper
 * selector — the same convention used by Elementor Pro and Happy Elementor.
 *
 * @package RawAddons
 */

namespace RawAddons\Elementor\Extensions;

use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CustomCss extends BaseExtension {

	const CONTROL = 'rawadd_custom_css';

	public function get_setting_key(): string {
		return 'rawadd_feature_custom_css';
	}

	public function get_name(): string {
		return 'rawadd-custom-css';
	}

	public function __construct() {
		parent::__construct();
		add_action( 'elementor/element/parse_css', [ $this, 'add_custom_css' ], 10, 2 );
	}

	public function register_controls( $element, $args ) {
		$element->start_controls_section(
			'rawadd_section_custom_css',
			[
				'label' => esc_html__( 'Custom CSS — Raw Addons', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			]
		);

		$element->add_control(
			self::CONTROL,
			[
				'label'       => esc_html__( 'Custom CSS', 'raw-addons' ),
				'type'        => Controls_Manager::CODE,
				'language'    => 'css',
				'render_type' => 'ui',
				'description' => sprintf(
					/* translators: %s: literal selector keyword */
					esc_html__( 'Use %s to target this element. Example: selector { color: red; }', 'raw-addons' ),
					'<code>selector</code>'
				),
			]
		);

		$element->end_controls_section();
	}

	/**
	 * Inject the custom CSS into Elementor's per-element stylesheet so it
	 * is rendered everywhere Elementor's own CSS is — including the editor.
	 *
	 * @param \Elementor\Core\Files\CSS\Post $post_css
	 * @param \Elementor\Element_Base        $element
	 */
	public function add_custom_css( $post_css, $element ) {
		$settings = $element->get_settings_for_display();
		$css      = isset( $settings[ self::CONTROL ] ) ? trim( $settings[ self::CONTROL ] ) : '';
		if ( '' === $css ) {
			return;
		}

		$wrapper = ( 'common' === $element->get_name() || 'widget' === $element->get_type() )
			? '.elementor-element.elementor-element-' . $element->get_id()
			: '.elementor-element.elementor-element-' . $element->get_id();

		// CSS never needs markup; dropping tags and "<" stops a </style> break-out
		// when Elementor prints the stylesheet inline.
		$css = str_replace( '<', '', wp_strip_all_tags( $css ) );
		$css = str_replace( 'selector', $wrapper, $css );

		$post_css->get_stylesheet()->add_raw_css( $css );
	}
}
