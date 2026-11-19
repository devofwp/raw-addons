<?php
/**
 * "Which post?" controls, shared by every theme-builder post widget.
 *
 * The resolver is RawAddons\Helper\PostFns::resolve_post(), which each widget's
 * template calls with these settings. The control ids — `post_source`,
 * `post_id` — are that method's contract; do not rename one without the other.
 */

namespace RawAddons\Elementor\FieldsTraits;

use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

trait PostSourceTrait {

	/**
	 * The controls, to fold into a section the widget is already building.
	 *
	 * @param string $note Extra sentence for the "current" description, for
	 *                     whatever this widget does differently there.
	 */
	protected function post_source_controls( string $note = '' ) {
		$this->add_control(
			'post_source',
			[
				'label'   => esc_html__( 'Source', 'raw-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'current',
				'options' => [
					'current' => esc_html__( 'Current Post', 'raw-addons' ),
					'manual'  => esc_html__( 'Choose a Post', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'post_source_note',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html( trim( __( 'The post, page or loop item being displayed. Shows nothing where there is none, such as an archive header.', 'raw-addons' ) . ' ' . $note ) ),
				'content_classes' => 'elementor-descriptor',
				'condition'       => [ 'post_source' => 'current' ],
			]
		);

		$this->add_control(
			'post_id',
			[
				'type'                 => 'raw-select2',
				'label'                => esc_html__( 'Select Post', 'raw-addons' ),
				'description'          => esc_html__( 'Search by title; type at least two characters to see matches.', 'raw-addons' ),
				'source_name'          => 'post',
				'source_type'          => 'any',
				'multiple'             => false,
				'label_block'          => true,
				'minimum_input_length' => 2,
				'condition'            => [ 'post_source' => 'manual' ],
			]
		);
	}
}
