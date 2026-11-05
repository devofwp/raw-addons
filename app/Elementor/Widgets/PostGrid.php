<?php

namespace RawAddons\Elementor\Widgets;

use Elementor\Plugin;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;
use RawAddons\Modules\AjaxFilter;
use RawAddons\Traits\PostTraits;
use RawAddons\Elementor\Renderers\PostGridRenderer;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * PostGrid Class
 */
class PostGrid extends ElementorBase {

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
		$this->raw_addons_name = esc_html__( 'Post Grid', 'raw-addons' );
		$this->prefix      = 'grid';
		$this->raw_addons_base = 'raw-addons-post-' . $this->prefix;
		$this->raw_addons_icon = 'lucide-grid-3x3';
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
		if ( $settings['masonry_layout'] ) {
			wp_enqueue_script( 'jquery-masonry' );
		}
		$renderer = new PostGridRenderer( $settings );
		$renderer->render();
	}
}