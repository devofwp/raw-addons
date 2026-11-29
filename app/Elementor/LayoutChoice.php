<?php
/**
 * Layout picker built on Elementor's own Visual Choice control.
 *
 * @author  devofwp
 * @since   1.0.0
 * @package RawAddons
 */

namespace RawAddons\Elementor;

use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Turns a layout list into the arguments of Elementor's Visual Choice control
 * (Elementor 3.28+), so widgets need no custom control of their own.
 *
 * Each option is `[ 'title' => ..., 'url' => ..., 'is_pro' => bool ]`. A Pro
 * option keeps its picture but gets a `#raw-addons-pro` marker on the image
 * URL; el-editor.scss draws the PRO badge from that marker, because Visual
 * Choice prints no per-option class. Saved values are the option keys, which
 * do not change, so existing pages keep their layout.
 */
class LayoutChoice {

	/**
	 * Image URL marker that flags a Pro option for the editor CSS.
	 */
	const PRO_MARKER = '#raw-addons-pro';

	/**
	 * Build the control arguments.
	 *
	 * @param array $args Control arguments; `options` holds the layouts.
	 *
	 * @return array
	 */
	public static function args( array $args ) {
		$options = isset( $args['options'] ) && is_array( $args['options'] ) ? $args['options'] : [];

		// `is_pro` is only set while Pro is inactive (PostLayoutTraits::make_layout()).
		// With Pro teasers off, those layouts are not offered at all.
		if ( ! RAW_ADDONS_PRO_TEASERS ) {
			$options = array_filter(
				$options,
				static function ( $option ) {
					return ! ( is_array( $option ) && ! empty( $option['is_pro'] ) );
				}
			);
		}

		// Elementor older than 3.28 has no Visual Choice: fall back to a plain select.
		if ( ! defined( Controls_Manager::class . '::VISUAL_CHOICE' ) ) {
			$args['type']    = Controls_Manager::SELECT;
			$args['options'] = array_map(
				static function ( $option ) {
					return is_array( $option ) ? ( $option['title'] ?? '' ) : (string) $option;
				},
				$options
			);
			unset( $args['columns'] );

			return $args;
		}

		$choices = [];

		foreach ( $options as $key => $option ) {
			if ( ! is_array( $option ) ) {
				$option = [ 'title' => (string) $option ];
			}

			$is_pro = ! empty( $option['is_pro'] );
			$title  = $option['title'] ?? (string) $key;
			$image  = $option['image'] ?? ( $option['url'] ?? '' );

			$choices[ $key ] = [
				/* translators: %s: layout name. */
				'title' => $is_pro ? sprintf( esc_html__( '%s (Pro)', 'raw-addons' ), $title ) : $title,
				'image' => $is_pro && $image ? $image . self::PRO_MARKER : $image,
			];
		}

		$classes = trim( ( $args['classes'] ?? '' ) . ' raw-addons-layout-choice' );

		return array_merge(
			[
				'columns'     => 3,
				'label_block' => true,
			],
			$args,
			[
				'type'    => Controls_Manager::VISUAL_CHOICE,
				'options' => $choices,
				'toggle'  => false,
				'classes' => $classes,
			]
		);
	}
}
