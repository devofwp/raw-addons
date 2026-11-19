<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SourceCode extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Source Code', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-source-code';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-code-2';
	}

	public function get_keywords() {
		return [ 'code', 'source', 'syntax', 'highlight', 'snippet', 'programming', 'pre' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->style_wrapper();
		$this->style_code();
	}

	protected function content_section() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Source Code', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Theme', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'layout-1',
				'options' => [
					'layout-1'  => esc_html__( 'Style 1 — Dark Classic', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Light', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Terminal', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — GitHub', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — VS Code Dark', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Ocean', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Monokai', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Dracula', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Solarized', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Minimal', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'language',
			[
				'label'       => esc_html__( 'Language', 'raw-addons' ),
				'description' => esc_html__( 'Shown as the header bar label unless Header Label is set.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'javascript',
				'options'     => [
					'javascript' => 'JavaScript',
					'php'        => 'PHP',
					'html'       => 'HTML',
					'css'        => 'CSS',
					'python'     => 'Python',
					'bash'       => 'Bash',
					'typescript' => 'TypeScript',
					'json'       => 'JSON',
					'sql'        => 'SQL',
					'none'       => 'Plain Text',
				],
			]
		);

		$this->add_control(
			'code',
			[
				'label'       => esc_html__( 'Code', 'raw-addons' ),
				'description' => esc_html__( 'Shown exactly as typed; HTML is displayed as text, not run.', 'raw-addons' ),
				'type'        => Controls_Manager::CODE,
				'language'    => 'javascript',
				'rows'        => 12,
				'default'     => "// Example JavaScript\nfunction greet(name) {\n  return `Hello, \${name}!`;\n}\n\nconsole.log( greet('World') );",
			]
		);

		$this->add_control(
			'show_header',
			[
				'label'        => esc_html__( 'Show Header Bar', 'raw-addons' ),
				'description'  => esc_html__( 'Bar above the code with window dots, a label and the copy button.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'header_label',
			[
				'label'       => esc_html__( 'Header Label', 'raw-addons' ),
				'description' => esc_html__( 'Leave empty to show the language name.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'condition'   => [ 'show_header' => 'yes' ],
			]
		);

		$this->add_control(
			'show_line_numbers',
			[
				'label'        => esc_html__( 'Line Numbers', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'show_copy_button',
			[
				'label'        => esc_html__( 'Copy Button', 'raw-addons' ),
				'description'  => esc_html__( 'Adds a button that copies the code to the visitor’s clipboard.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'copy_text',
			[
				'label'     => esc_html__( 'Copy Label', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Copy', 'raw-addons' ),
				'condition' => [ 'show_copy_button' => 'yes' ],
			]
		);

		$this->add_control(
			'copied_text',
			[
				'label'       => esc_html__( 'Copied Label', 'raw-addons' ),
				'description' => esc_html__( 'Shown on the button for two seconds after the code is copied.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Copied!', 'raw-addons' ),
				'condition'   => [ 'show_copy_button' => 'yes' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_wrapper() {
		$this->start_controls_section(
			'sec_style_wrap',
			[
				'label' => esc_html__( 'Wrapper', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'wrap_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-source-code' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;' ],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'wrap_shadow', 'selector' => '{{WRAPPER}} .raw-addons-source-code' ]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'wrap_border', 'selector' => '{{WRAPPER}} .raw-addons-source-code' ]
		);

		$this->end_controls_section();
	}

	protected function style_code() {
		$this->start_controls_section(
			'sec_style_code',
			[
				'label' => esc_html__( 'Code', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'code_typo', 'selector' => '{{WRAPPER}} .raw-addons-source-code .sc-pre code' ]
		);

		$this->add_control(
			'code_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Text Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-source-code .sc-pre code' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'code_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Background', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-source-code .sc-body' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$data = $this->get_settings();
		Fns::get_template( 'elementor/source-code/default', $data );
	}
}
