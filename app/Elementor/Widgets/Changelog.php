<?php
/**
 * Changelog: a release-notes panel. A file-style bar (name and version), one
 * line per change with a coloured type tag (New, Fix, Tweak, Security…), and
 * an optional footer line.
 *
 * @package RawAddons
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Elementor\FieldsTraits\UiKitTrait;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Changelog extends ElementorBase {

	use UiKitTrait;

	/** Change types and their default labels. */
	const TYPES = [ 'new', 'fix', 'tweak', 'security', 'improved', 'removed', 'custom' ];

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Changelog', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-changelog';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-file-clock';
	}

	public function get_keywords() {
		return [ 'changelog', 'release', 'notes', 'version', 'updates', 'history', 'log' ];
	}

	protected function register_controls() {
		$this->start_controls_section( 'sec_bar', [ 'label' => esc_html__( 'Bar', 'raw-addons' ) ] );
		$this->add_control( 'title', [ 'label' => esc_html__( 'File Name', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => 'my-plugin / changelog', 'dynamic' => [ 'active' => true ] ] );
		$this->add_control( 'meta', [ 'label' => esc_html__( 'Version / Note', 'raw-addons' ), 'description' => esc_html__( 'Shown on the right of the bar, e.g. 2.4.0 or next release.', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => '2.4.0', 'dynamic' => [ 'active' => true ] ] );
		$this->end_controls_section();

		$this->start_controls_section( 'sec_lines', [ 'label' => esc_html__( 'Changes', 'raw-addons' ) ] );
		$r = new Repeater();
		$r->add_control(
			'type',
			[
				'label'   => esc_html__( 'Type', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'new',
				'options' => [
					'new'      => esc_html__( 'New', 'raw-addons' ),
					'fix'      => esc_html__( 'Fix', 'raw-addons' ),
					'tweak'    => esc_html__( 'Tweak', 'raw-addons' ),
					'security' => esc_html__( 'Security', 'raw-addons' ),
					'improved' => esc_html__( 'Improved', 'raw-addons' ),
					'removed'  => esc_html__( 'Removed', 'raw-addons' ),
					'custom'   => esc_html__( 'Custom label', 'raw-addons' ),
				],
			]
		);
		$r->add_control( 'label', [ 'label' => esc_html__( 'Label', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'Note', 'raw-addons' ), 'condition' => [ 'type' => 'custom' ] ] );
		$r->add_control( 'text', [ 'label' => esc_html__( 'Change', 'raw-addons' ), 'description' => esc_html__( 'Bold, italic, code and links allowed.', 'raw-addons' ), 'type' => Controls_Manager::TEXTAREA, 'rows' => 2, 'default' => esc_html__( 'Describe the change in one line.', 'raw-addons' ) ] );
		$this->add_control(
			'lines',
			[
				'label'       => esc_html__( 'Changes', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $r->get_controls(),
				'title_field' => '{{{ "custom" === type ? label : type }}}: {{{ text }}}',
				'default'     => [
					[ 'type' => 'new', 'text' => esc_html__( 'Export settings to a file and import them on another site.', 'raw-addons' ) ],
					[ 'type' => 'fix', 'text' => esc_html__( 'The search box kept its old value after a reset.', 'raw-addons' ) ],
					[ 'type' => 'tweak', 'text' => esc_html__( 'Colours follow the theme, so it works in dark mode.', 'raw-addons' ) ],
					[ 'type' => 'security', 'text' => esc_html__( 'Forms no longer reveal which accounts exist.', 'raw-addons' ) ],
				],
			]
		);
		$this->add_control( 'footer', [ 'label' => esc_html__( 'Footer Line', 'raw-addons' ), 'description' => esc_html__( 'Optional line under the list. Links allowed.', 'raw-addons' ), 'type' => Controls_Manager::TEXTAREA, 'rows' => 2, 'default' => '', 'separator' => 'before' ] );
		$this->rui_scheme_control( 'dark' );
		$this->end_controls_section();

		$this->start_controls_section( 'sec_style_panel', [ 'label' => esc_html__( 'Panel', 'raw-addons' ), 'tab' => Controls_Manager::TAB_STYLE ] );
		$this->add_control( 'panel_bg', [ 'label' => esc_html__( 'Background', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rcl' => '--rcl-bg: {{VALUE}};' ] ] );
		$this->add_control( 'panel_text', [ 'label' => esc_html__( 'Text', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rcl' => '--rcl-text: {{VALUE}};' ] ] );
		$this->add_control( 'panel_muted', [ 'label' => esc_html__( 'Muted Text', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rcl' => '--rcl-muted: {{VALUE}};' ] ] );
		$this->add_control( 'panel_line', [ 'label' => esc_html__( 'Lines', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rcl' => '--rcl-line: {{VALUE}};' ] ] );
		$this->add_group_control( Group_Control_Typography::get_type(), [ 'name' => 'panel_typo', 'selector' => '{{WRAPPER}} .rcl' ] );
		$this->add_responsive_control(
			'panel_radius',
			[
				'label'      => esc_html__( 'Corner Radius', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 32 ] ],
				'selectors'  => [ '{{WRAPPER}} .rcl' => 'border-radius: {{SIZE}}{{UNIT}};' ],
			]
		);
		$this->end_controls_section();

		$this->start_controls_section( 'sec_style_tags', [ 'label' => esc_html__( 'Type Colours', 'raw-addons' ), 'tab' => Controls_Manager::TAB_STYLE ] );
		foreach ( [ 'new' => __( 'New', 'raw-addons' ), 'fix' => __( 'Fix', 'raw-addons' ), 'tweak' => __( 'Tweak', 'raw-addons' ), 'security' => __( 'Security', 'raw-addons' ), 'improved' => __( 'Improved', 'raw-addons' ), 'removed' => __( 'Removed', 'raw-addons' ), 'custom' => __( 'Custom', 'raw-addons' ) ] as $t => $l ) {
			$this->add_control( 'tag_' . $t, [ 'label' => esc_html( $l ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rcl' => '--rcl-' . $t . ': {{VALUE}};' ] ] );
		}
		$this->end_controls_section();
	}

	protected function render() {
		Fns::get_template( 'elementor/changelog/default', $this->get_settings_for_display() );
	}
}
