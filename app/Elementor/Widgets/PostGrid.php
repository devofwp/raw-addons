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

class PostGrid extends ElementorBase {

	use PostTraits;

	public function __construct( $data = [], $args = null ) {
		$this->rawadd_name = esc_html__( 'Post Grid', 'raw-addons' );
		$this->prefix      = 'grid';
		$this->rawadd_base = 'rawadd-post-' . $this->prefix;
		parent::__construct( $data, $args );
	}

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

	protected function render() {
		$data        = $this->get_settings();
		$query_args  = Fns::query_args( $data );
		$query       = new \WP_Query( $query_args );
		$ajax_filter = AjaxFilter::instance( $data );

		if ( $data['masonry_layout'] ) {
			wp_enqueue_script( 'jquery-masonry' );
		}

		$renderer = new PostGridRenderer( $data, $query, $ajax_filter );
		$renderer->render();
	}
}