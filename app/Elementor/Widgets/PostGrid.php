<?php

namespace TLPFoodMenu\Elementor\Widgets;

use Elementor\Plugin;
use TLPFoodMenu\Abstracts\ElementorBase;
use TLPFoodMenu\Helper\Fns;
use TLPFoodMenu\Modules\AjaxFilter;
use TLPFoodMenu\Traits\PostTraits;
use TLPFoodMenu\Elementor\Renderers\PostGridRenderer;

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
		$this->foodmenu_name = esc_html__( 'Post Grid', 'tlp-food-menu' );
		$this->prefix      = 'grid';
		$this->foodmenu_base = 'foodmenu-post-' . $this->prefix;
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