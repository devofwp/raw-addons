<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.2
 */

namespace RawAddons\Elementor\Widgets;

use RawAddons\Elementor\Renderers\PostFlexRenderer;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Traits\PostTraits;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * PostFlex Class
 */
class PostFlex extends ElementorBase {

	use PostTraits;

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
		$this->rawadd_name = esc_html__( 'Post Flex', 'raw-addons' );
		$this->prefix      = 'flex';
		$this->rawadd_base = 'rawadd-post-' . $this->prefix;
		parent::__construct( $data, $args );
	}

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
		$this->global_settings();
	}

	/**
	 * Content Render
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings();
		$renderer = new PostFlexRenderer( $settings );
		$renderer->render();
	}

}