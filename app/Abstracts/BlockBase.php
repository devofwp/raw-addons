<?php
/**
 * Abstract base class for all RawAdd Gutenberg blocks.
 *
 * @package RawAddCore\Abstracts
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Abstracts;

defined( 'ABSPATH' ) || exit;

/**
 * Class BlockBase
 *
 * Defines the required structure for any Gutenberg block implementation.
 */
abstract class BlockBase {

	/**
	 * Returns the block's attribute definitions.
	 *
	 * @return array<string, array{type: string, default: mixed}>
	 */
	abstract public function get_attributes();

	/**
	 * Registers the block type with WordPress.
	 *
	 * @return void
	 */
	abstract public function register_blocks();

	/**
	 * Renders the block output on the front-end.
	 *
	 * @param array $data Block attributes passed from the frontend/editor.
	 *
	 * @return string Rendered HTML.
	 */
	abstract public function render_block( $data );
}