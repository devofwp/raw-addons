<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.2
 */

namespace RawAddons\Elementor\Widgets;

use RawAddons\Helper\Fns;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Traits\PostTraits;
use RawAddons\Traits\SliderTraits;
use RawAddons\Elementor\Renderers\PostSliderRenderer;


if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * PostSlider Class
 */
class PostSlider extends ElementorBase {
	use PostTraits;
	use SliderTraits;

	/**
	 * Class Constructor
	 *
	 * Initializes the module with provided data and arguments.
	 *
	 * @param array $data Data to initialize the module.
	 * @param mixed $args Optional additional arguments.
	 *
	 * @throws \Exception If the parent constructor fails to initialize properly.
	 */
	public function __construct( $data = [], $args = null ) {
		$this->rawadd_name = esc_html__( 'Post Slider', 'raw-addons' );
		$this->prefix      = 'slider';
		$this->rawadd_base = 'rawadd-post-' . $this->prefix;
		parent::__construct( $data, $args );
	}

	public function get_keywords() {
		return [ 'post slider', 'slider' ];
	}

//	public function get_script_depends() {
//		return [ 'slick' ];
//	}

//	public function get_style_depends() {
//		return [ 'slick' ];
//	}

	/**
	 * Register Controls
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->layout();
		$this->query();
		$this->thumbnail_settings();
		$this->title_settings();
		$this->excerpt_settings();
		$this->meta_settings();
		$this->separate_meta_settings();
		$this->readmore_settings();
		$this->section_title();
		$this->slider_settings();
		$this->post_card_settings();
		$this->meta_ordering();
	}

	/**
	 * Content Render
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings();
		$renderer = new PostSliderRenderer( $settings );
		$renderer->render();
	}
}
