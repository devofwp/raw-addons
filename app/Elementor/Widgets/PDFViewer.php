<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PDFViewer extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'PDF Viewer', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-pdf-viewer';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-file-text';
	}

	public function get_keywords() {
		return [ 'pdf', 'viewer', 'document', 'embed', 'file', 'reader' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->style_section();
	}

	protected function content_section() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'PDF Viewer', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'       => esc_html__( 'Style', 'raw-addons' ),
				'description' => esc_html__( 'Changes the frame around the viewer; Style 5 adds a title bar.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'layout-1',
				'options'     => [
					'layout-1'  => esc_html__( 'Style 1 — Clean Embed', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Bordered Frame', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Shadow Card', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Rounded', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — With Title Bar', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Dark Frame', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Floating Card', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Minimal Inline', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Glassmorphism', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Full Bleed', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'pdf_url',
			[
				'label'       => esc_html__( 'PDF URL', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'input_type'  => 'url',
				'default'     => '',
				'label_block' => true,
				'description' => esc_html__( 'Enter the URL of the PDF file.', 'raw-addons' ),
			]
		);

		$this->add_control(
			'viewer_engine',
			[
				'label'       => esc_html__( 'Viewer Engine', 'raw-addons' ),
				'description' => esc_html__( 'Google and Microsoft viewers need a PDF address they can reach publicly.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'browser',
				'options'     => [
					'browser' => esc_html__( 'Browser Built-in', 'raw-addons' ),
					'google'  => esc_html__( 'Google Docs Viewer', 'raw-addons' ),
					'office'  => esc_html__( 'Microsoft Office Online', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'title',
			[
				'label'       => esc_html__( 'Title', 'raw-addons' ),
				'description' => esc_html__( 'Text shown in the title bar above the document.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Document Preview', 'raw-addons' ),
				'condition'   => [ 'layout' => 'layout-5' ],
			]
		);

		$this->add_responsive_control(
			'height',
			[
				'label'      => esc_html__( 'Height (px)', 'raw-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vh' ],
				'range'      => [ 'px' => [ 'min' => 200, 'max' => 1600 ] ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-pdf-viewer .pv-frame' => 'height: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'show_download',
			[
				'label'        => esc_html__( 'Show Download Button', 'raw-addons' ),
				'description'  => esc_html__( 'Adds a button below the viewer that downloads the PDF.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'download_text',
			[
				'label'     => esc_html__( 'Download Label', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Download PDF', 'raw-addons' ),
				'condition' => [ 'show_download' => 'yes' ],
			]
		);

		$this->end_controls_section();
	}

	protected function style_section() {
		$this->start_controls_section(
			'sec_style',
			[
				'label' => esc_html__( 'Style', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'wrap_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-pdf-viewer' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;' ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'wrap_border', 'selector' => '{{WRAPPER}} .raw-addons-pdf-viewer' ]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[ 'name' => 'wrap_shadow', 'selector' => '{{WRAPPER}} .raw-addons-pdf-viewer' ]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$data = $this->get_settings();
		Fns::get_template( 'elementor/pdf-viewer/default', $data );
	}
}
