<?php
/**
 * Spec Table: a reference table of settings, specs or parameters (name, options,
 * description) with sub-headings, conditional runs and notes, or the same rows
 * shown as cards of tags.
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

class SpecTable extends ElementorBase {

	use UiKitTrait;

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Spec Table', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-spec-table';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-table-properties';
	}

	public function get_keywords() {
		return [ 'spec', 'specification', 'table', 'reference', 'settings', 'parameters', 'docs', 'api' ];
	}

	protected function register_controls() {
		$this->start_controls_section( 'sec_head', [ 'label' => esc_html__( 'Heading', 'raw-addons' ) ] );
		$this->add_control( 'title', [ 'label' => esc_html__( 'Title', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => esc_html__( 'Settings', 'raw-addons' ), 'dynamic' => [ 'active' => true ] ] );
		$this->add_control(
			'title_tag',
			[
				'label'   => esc_html__( 'Title Tag', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => [ 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'div' => 'div' ],
			]
		);
		$this->add_control( 'note', [ 'label' => esc_html__( 'Note', 'raw-addons' ), 'description' => esc_html__( 'A line under the title, e.g. when this group applies. Bold, italic, code and links allowed.', 'raw-addons' ), 'type' => Controls_Manager::TEXTAREA, 'rows' => 2, 'default' => '' ] );
		$this->add_control( 'note_icon', [ 'label' => esc_html__( 'Note Icon', 'raw-addons' ), 'type' => Controls_Manager::ICONS, 'default' => [ 'value' => 'lucide lucide-eye', 'library' => 'lucide-icons' ], 'condition' => [ 'note!' => '' ] ] );
		$this->end_controls_section();

		$this->start_controls_section( 'sec_rows', [ 'label' => esc_html__( 'Rows', 'raw-addons' ) ] );
		$this->add_control(
			'look',
			[
				'label'       => esc_html__( 'Look', 'raw-addons' ),
				'description' => esc_html__( 'Cards: each Sub-heading row starts a card and the rows under it become tags.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'table',
				'options'     => [
					'table' => esc_html__( 'Table', 'raw-addons' ),
					'pairs' => esc_html__( 'Name and value (two columns)', 'raw-addons' ),
					'cards' => esc_html__( 'Cards of tags', 'raw-addons' ),
				],
			]
		);

		$r = new Repeater();
		$r->add_control(
			'type',
			[
				'label'   => esc_html__( 'Row Type', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'row',
				'options' => [
					'row'     => esc_html__( 'Item', 'raw-addons' ),
					'heading' => esc_html__( 'Sub-heading', 'raw-addons' ),
					'when'    => esc_html__( 'Condition line', 'raw-addons' ),
					'note'    => esc_html__( 'Note line', 'raw-addons' ),
				],
			]
		);
		$r->add_control( 'label', [ 'label' => esc_html__( 'Name / Text', 'raw-addons' ), 'type' => Controls_Manager::TEXTAREA, 'rows' => 2, 'default' => esc_html__( 'Setting', 'raw-addons' ) ] );
		$r->add_control( 'tags', [ 'label' => esc_html__( 'Tags', 'raw-addons' ), 'description' => esc_html__( 'Small labels after the name, separated by commas.', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => '', 'condition' => [ 'type' => 'row' ] ] );
		$r->add_control( 'responsive', [ 'label' => esc_html__( 'Per-Device Marker', 'raw-addons' ), 'description' => esc_html__( 'Shows a device icon: this value can differ on desktop, tablet and mobile.', 'raw-addons' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'condition' => [ 'type' => 'row' ] ] );
		$r->add_control( 'options', [ 'label' => esc_html__( 'Options / Value', 'raw-addons' ), 'type' => Controls_Manager::TEXTAREA, 'rows' => 2, 'default' => '', 'condition' => [ 'type' => 'row' ] ] );
		$r->add_control( 'default', [ 'label' => esc_html__( 'Default', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => '', 'condition' => [ 'type' => 'row' ] ] );
		$r->add_control( 'description', [ 'label' => esc_html__( 'Description', 'raw-addons' ), 'description' => esc_html__( 'Leave a blank line between paragraphs.', 'raw-addons' ), 'type' => Controls_Manager::TEXTAREA, 'default' => '', 'condition' => [ 'type' => [ 'row', 'heading' ] ] ] );
		$r->add_control( 'in_run', [ 'label' => esc_html__( 'Part Of The Condition Above', 'raw-addons' ), 'description' => esc_html__( 'Marks the row as belonging to the last condition line.', 'raw-addons' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'condition' => [ 'type' => 'row' ] ] );
		$this->add_control(
			'rows',
			[
				'label'       => esc_html__( 'Rows', 'raw-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $r->get_controls(),
				'title_field' => '{{{ "row" === type ? "" : "— " }}}{{{ label }}}',
				'default'     => [
					[ 'type' => 'row', 'label' => esc_html__( 'Layout', 'raw-addons' ), 'options' => esc_html__( 'Grid, List, Carousel', 'raw-addons' ), 'default' => esc_html__( 'Grid', 'raw-addons' ), 'description' => esc_html__( 'How the items are arranged.', 'raw-addons' ) ],
					[ 'type' => 'row', 'label' => esc_html__( 'Columns', 'raw-addons' ), 'responsive' => 'yes', 'options' => esc_html__( 'Number 1–6', 'raw-addons' ), 'default' => '3', 'description' => esc_html__( 'Items per row.', 'raw-addons' ) ],
					// __() not esc_html__(): the label is printed through wp_kses, which keeps the <b>.
					[ 'type' => 'when', 'label' => __( 'These appear when <b>Layout</b> is Carousel:', 'raw-addons' ) ],
					[ 'type' => 'row', 'label' => esc_html__( 'Autoplay', 'raw-addons' ), 'options' => esc_html__( 'On / Off', 'raw-addons' ), 'default' => esc_html__( 'Off', 'raw-addons' ), 'in_run' => 'yes' ],
				],
			]
		);
		$this->add_control( 'show_head', [ 'label' => esc_html__( 'Column Headings', 'raw-addons' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes', 'separator' => 'before', 'condition' => [ 'look!' => 'cards' ] ] );
		$this->add_control( 'col_1', [ 'label' => esc_html__( 'Column 1', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'Setting', 'raw-addons' ), 'condition' => [ 'look!' => 'cards', 'show_head' => 'yes' ] ] );
		$this->add_control( 'col_2', [ 'label' => esc_html__( 'Column 2', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'Options', 'raw-addons' ), 'condition' => [ 'look!' => 'cards', 'show_head' => 'yes' ] ] );
		$this->add_control( 'col_3', [ 'label' => esc_html__( 'Column 3', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'What it does', 'raw-addons' ), 'condition' => [ 'look' => 'table', 'show_head' => 'yes' ] ] );
		$this->add_control( 'default_label', [ 'label' => esc_html__( 'Default Prefix', 'raw-addons' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'Default:', 'raw-addons' ), 'condition' => [ 'look!' => 'cards' ] ] );
		$this->end_controls_section();

		$this->rui_colors_section( [ 'accent', 'title', 'text' ] );
		$this->rui_text_style_section( 'title', esc_html__( 'Title', 'raw-addons' ), '.rst-title' );

		$this->start_controls_section( 'sec_style_table', [ 'label' => esc_html__( 'Table & Cards', 'raw-addons' ), 'tab' => Controls_Manager::TAB_STYLE ] );
		$this->add_group_control( Group_Control_Typography::get_type(), [ 'name' => 'body_typo', 'selector' => '{{WRAPPER}} .rst-table, {{WRAPPER}} .rst-card' ] );
		$this->add_control( 'name_color', [ 'label' => esc_html__( 'Name Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rst' => '--rst-name: {{VALUE}};' ] ] );
		$this->add_control( 'head_bg', [ 'label' => esc_html__( 'Heading Row Background', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rst' => '--rst-head: {{VALUE}};' ] ] );
		$this->add_control( 'line_color', [ 'label' => esc_html__( 'Lines', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rst' => '--rui-line: {{VALUE}};' ] ] );
		$this->add_control( 'when_color', [ 'label' => esc_html__( 'Condition Colour', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rst' => '--rst-when: {{VALUE}};' ] ] );
		$this->add_control( 'note_color', [ 'label' => esc_html__( 'Note Background', 'raw-addons' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .rst' => '--rst-note: {{VALUE}};' ] ] );
		$this->add_responsive_control(
			'radius',
			[
				'label'      => esc_html__( 'Corner Radius', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 32 ] ],
				'selectors'  => [ '{{WRAPPER}} .rst' => '--rst-radius: {{SIZE}}{{UNIT}};' ],
			]
		);
		$this->end_controls_section();
	}

	protected function render() {
		Fns::get_template( 'elementor/spec-table/default', $this->get_settings_for_display() );
	}
}
