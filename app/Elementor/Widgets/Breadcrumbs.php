<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use RawAddons\Abstracts\ElementorBase;
use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Breadcrumbs extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->raw_addons_name = esc_html__( 'Breadcrumbs', 'raw-addons' );
		$this->raw_addons_base = 'raw-addons-breadcrumbs';
		parent::__construct( $data, $args );
	}

	public function get_icon() {
		return 'lucide-navigation-2';
	}

	public function get_keywords() {
		return [ 'breadcrumb', 'navigation', 'path', 'trail', 'hierarchy', 'seo' ];
	}

	protected function register_controls() {
		$this->content_section();
		$this->style_section();
	}

	protected function content_section() {
		$this->start_controls_section(
			'sec_content',
			[
				'label' => esc_html__( 'Breadcrumbs', 'raw-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'       => esc_html__( 'Style', 'raw-addons' ),
				'description' => esc_html__( 'Changes the trail’s look; some styles bring their own separator symbol.', 'raw-addons' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'layout-1',
				'options'     => [
					'layout-1'  => esc_html__( 'Style 1 — Classic Slash', 'raw-addons' ),
					'layout-2'  => esc_html__( 'Style 2 — Arrow Separated', 'raw-addons' ),
					'layout-3'  => esc_html__( 'Style 3 — Chevron Path', 'raw-addons' ),
					'layout-4'  => esc_html__( 'Style 4 — Pills', 'raw-addons' ),
					'layout-5'  => esc_html__( 'Style 5 — Minimal Dots', 'raw-addons' ),
					'layout-6'  => esc_html__( 'Style 6 — Icon Separator', 'raw-addons' ),
					'layout-7'  => esc_html__( 'Style 7 — Step Arrows', 'raw-addons' ),
					'layout-8'  => esc_html__( 'Style 8 — Bordered Box', 'raw-addons' ),
					'layout-9'  => esc_html__( 'Style 9 — Filled Background', 'raw-addons' ),
					'layout-10' => esc_html__( 'Style 10 — Underline Active', 'raw-addons' ),
				],
			]
		);

		$this->add_control(
			'show_home',
			[
				'label'        => esc_html__( 'Show Home', 'raw-addons' ),
				'description'  => esc_html__( 'Starts the trail with a link to the site’s home page.', 'raw-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'home_text',
			[
				'label'     => esc_html__( 'Home Text', 'raw-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Home', 'raw-addons' ),
				'condition' => [ 'show_home' => 'yes' ],
			]
		);

		$this->add_control(
			'home_icon',
			[
				'label'       => esc_html__( 'Home Icon', 'raw-addons' ),
				'description' => esc_html__( 'Icon shown before the home link text. Leave empty for text only.', 'raw-addons' ),
				'type'        => Controls_Manager::ICONS,
				'default'     => [ 'value' => 'fas fa-home', 'library' => 'fa-solid' ],
				'condition'   => [ 'show_home' => 'yes' ],
			]
		);

		$this->add_control(
			'separator',
			[
				'label'       => esc_html__( 'Separator', 'raw-addons' ),
				'description' => esc_html__( 'Character between items. Keep “/” to use the style’s own separator.', 'raw-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '/',
			]
		);

		$this->add_responsive_control(
			'align',
			[
				'label'     => esc_html__( 'Alignment', 'raw-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [ 'title' => __( 'Left', 'raw-addons' ), 'icon' => 'eicon-h-align-left' ],
					'center'     => [ 'title' => __( 'Center', 'raw-addons' ), 'icon' => 'eicon-h-align-center' ],
					'flex-end'   => [ 'title' => __( 'Right', 'raw-addons' ), 'icon' => 'eicon-h-align-right' ],
				],
				'selectors' => [ '{{WRAPPER}} .raw-addons-breadcrumbs nav' => 'justify-content: {{VALUE}};' ],
				'toggle'    => true,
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

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[ 'name' => 'bc_typo', 'selector' => '{{WRAPPER}} .raw-addons-breadcrumbs' ]
		);

		$this->add_control(
			'link_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Link Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-breadcrumbs .bc-item a' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'link_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Link Hover Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-breadcrumbs .bc-item a:hover' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'active_color',
			[
				'type'        => Controls_Manager::COLOR,
				'label'       => esc_html__( 'Active / Current Color', 'raw-addons' ),
				'description' => esc_html__( 'Colour of the last item, the page being viewed.', 'raw-addons' ),
				'selectors'   => [ '{{WRAPPER}} .raw-addons-breadcrumbs .bc-item.is-current span' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'sep_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Separator Color', 'raw-addons' ),
				'selectors' => [ '{{WRAPPER}} .raw-addons-breadcrumbs .bc-sep' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'item_padding',
			[
				'label'      => esc_html__( 'Item Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-breadcrumbs .bc-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'wrap_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .raw-addons-breadcrumbs',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[ 'name' => 'wrap_border', 'selector' => '{{WRAPPER}} .raw-addons-breadcrumbs' ]
		);

		$this->add_control(
			'wrap_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-breadcrumbs' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'wrap_padding',
			[
				'label'      => esc_html__( 'Wrapper Padding', 'raw-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .raw-addons-breadcrumbs' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$data = $this->get_settings();
		$data['_crumbs'] = $this->get_crumbs( $data );
		Fns::get_template( 'elementor/breadcrumbs/default', $data );
	}

	private function get_crumbs( array $data ): array {
		$crumbs = [];

		if ( 'yes' === ( $data['show_home'] ?? 'yes' ) ) {
			$crumbs[] = [
				'label' => $data['home_text'] ?? __( 'Home', 'raw-addons' ),
				'url'   => home_url( '/' ),
				'icon'  => $data['home_icon'] ?? [],
			];
		}

		if ( is_singular() ) {
			$post = get_queried_object();
			if ( is_a( $post, 'WP_Post' ) ) {
				$post_type = get_post_type_object( $post->post_type );
				if ( $post_type && ! empty( $post_type->has_archive ) ) {
					$crumbs[] = [
						'label' => $post_type->labels->name ?? $post_type->name,
						'url'   => get_post_type_archive_link( $post->post_type ),
					];
				}

				// Category for posts
				if ( 'post' === $post->post_type ) {
					$cats = get_the_category( $post->ID );
					if ( $cats ) {
						$crumbs[] = [
							'label' => $cats[0]->name,
							'url'   => get_category_link( $cats[0]->term_id ),
						];
					}
				}

				$crumbs[] = [ 'label' => get_the_title( $post ), 'url' => '', 'current' => true ];
			}
		} elseif ( is_category() || is_tag() || is_tax() ) {
			$term = get_queried_object();
			if ( $term && isset( $term->parent ) && $term->parent ) {
				$parent = get_term( $term->parent, $term->taxonomy );
				if ( $parent && ! is_wp_error( $parent ) ) {
					$crumbs[] = [ 'label' => $parent->name, 'url' => get_term_link( $parent ) ];
				}
			}
			$crumbs[] = [ 'label' => get_queried_object()->name ?? '', 'url' => '', 'current' => true ];
		} elseif ( is_archive() ) {
			$crumbs[] = [ 'label' => get_the_archive_title(), 'url' => '', 'current' => true ];
		} elseif ( is_search() ) {
			/* translators: %s: search query. */
			$crumbs[] = [ 'label' => sprintf( __( 'Search: %s', 'raw-addons' ), get_search_query() ), 'url' => '', 'current' => true ];
		} elseif ( is_404() ) {
			$crumbs[] = [ 'label' => __( '404 Not Found', 'raw-addons' ), 'url' => '', 'current' => true ];
		}

		// In editor preview always show sample crumbs
		if ( \Elementor\Plugin::$instance->editor->is_edit_mode() && count( $crumbs ) <= 1 ) {
			$crumbs = array_filter( $crumbs, fn( $c ) => ! empty( $c['icon'] ) || ( $c['label'] ?? '' ) === ( $data['home_text'] ?? 'Home' ) );
			$crumbs   = array_values( $crumbs );
			$crumbs[] = [ 'label' => __( 'Category', 'raw-addons' ), 'url' => '#' ];
			$crumbs[] = [ 'label' => __( 'Current Page', 'raw-addons' ), 'url' => '', 'current' => true ];
		}

		return $crumbs;
	}
}
