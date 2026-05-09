<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */

namespace RawAddons\Modules;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use RawAddons\Modules\Svg;
use RawAddons\Helper\Fns;
use Elementor\Icons_Manager;
use RawAddons\Traits\SingletonTraits;

class AjaxFilter {

	use SingletonTraits;

	private $data;

	/**
	 * register default hooks and actions for WordPress
	 *
	 * @return
	 */
	public function __construct( $data ) {
		$this->data = $data;
	}

	/**
	 * Get Ajax Filter Markup
	 * @return void
	 */
	public function ajax_filter() {
		$data = $this->data;

		if ( ! $data['ajax_filter'] ) {
			return;
		}
		$has_section_title = $data['section_title_visibility'] ? 'section-title-wrapper' : '';
		?>
        <div class="ajax-filter-wrapper <?php echo esc_attr( $has_section_title ); ?>">

			<?php
			if ( $has_section_title ) {
				Fns::allow_html_tag( $data['section_title'], $data['section_title_tag'], 'main-title', $data['section_title_link'] );
			}

			$taxFilter = $data['filter_source'] ?? 'category';
			$termArgs  = [
				'taxonomy' => $taxFilter,
				'fields'   => 'ids',
				'orderby'  => 'count',
				'order'    => 'DESC',
			];
			if ( ! empty( $data['total_item'] ) ) {
				$termArgs['number'] = $data['total_item'];
			}

			if ( ! empty( $data[ $taxFilter ] ) ) {
				$termArgs['include'] = $data[ $taxFilter ];
				$termArgs['orderby'] = 'include';
				unset( $termArgs['order'] );
			}

			$terms = get_terms( $termArgs );
			?>
            <nav class='raw-addons-ajax-filter-tab'>
				<?php
				if ( ! empty( $terms ) ) {
					$totalPostFount = 0;
					$filterMarkup   = '';
					foreach ( $terms as $term_id ) {
						$term = get_term( $term_id, $taxFilter, ARRAY_A );
						if ( ! isset( $term['term_id'] ) ) {
							continue;
						}
						$term_id        = $term['term_id'];
						$count          = $term['count'];
						$term_link      = get_term_link( $term_id );
						$totalPostFount += $count;
						ob_start();
						?>
                        <a data-term="<?php echo esc_attr( $term_id ); ?>"
                           data-total="<?php echo esc_attr( $count ); ?>"
                           href="<?php echo esc_url( $term_link ); ?>">
							<?php
							echo esc_html( $term['name'] );
							if ( $data['show_post_count'] ):
								echo " <span class='count'>(" . esc_html( $count ) . ")</span>";
							endif;
							?>
                        </a>
						<?php
						$filterMarkup .= ob_get_clean();
					}
				}
				?>
                <div class="filter-items-wrap">
                    <a data-term="all" data-total="<?php echo esc_attr( $totalPostFount ); ?>" class="filter-item active" href="#">
						<?php echo esc_html__( 'All', 'raw_addons' ); ?>
						<?php echo esc_html( $totalPostFount ) ?>
                    </a>
					<?php Fns::html_all( $filterMarkup ) ?>
                </div>
                <div class="filter-control-wrap">
					<?php $this->previous(); ?>
					<?php $this->next(); ?>
                    <div class="dropdown">
                        <ul>
                            <li>
                                <i class="icon-menu-dots-vertical"></i>
                                <div id="filter-drowdown"></div>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

        </div>
		<?php
	}

	public function load_more_group() {
		$data = $this->data;
		if ( ! $data['load_more'] ) {
			return;
		}
		?>
        <div class="load-post-button">
			<?php
			if ( 'load-more' === $data['load_btn_style'] ) {
				$this->load_more( $data['btn_loadmore_label'] );
			} elseif ( 'next-prev' === $data['load_btn_style'] ) {
				$this->previous( $data['btn_prev_label'] );
				$this->next( $data['btn_next_label'] );
			} elseif ( ! empty( $data['readmore_link']['url'] ) ) {
				$this->external_link( $data['readmore_link'], $data['btn_loadmore_label'] );
			}
			?>
        </div>
		<?php
	}

	/**
	 * Next Nav Markup
	 *
	 * @return void
	 */
	public function next( $label = '' ) {
		?>
        <button class="raw-addons-ajax-nav-icon next filter-next" data-mode="html">
			<?php
			if ( $label ) {
				echo esc_html( $label );
			} else {
				echo "<i class='icon-angle-right'></i>";
			}
			?>
        </button>
		<?php
	}


	/**
	 * Previous Nav markup
	 *
	 * @return void
	 */
	public function previous( $label = '' ) {
		?>
        <button class="raw-addons-ajax-nav-icon previous filter-previous finish" data-mode="html">
			<?php
			if ( $label ) {
				echo esc_html( $label );
			} else {
				echo "<i class='icon-angle-left'></i>";
			}
			?>
        </button>
		<?php
	}

	/**
	 * Loadmore button
	 *
	 * @return void
	 */

	public function load_more( $label = '' ) {
		$label = $label ?? __( 'Read More', 'raw-addons' );
		?>
        <button class="raw-addons-ajax-nav-icon next filter-next loadmore-btn" data-mode="append">
            <span><?php echo esc_html( $label ); ?></span>
            <i class='icon-refresh'></i>
        </button>
		<?php
	}

	/**
	 * Loadmore button
	 *
	 * @return void
	 */

	public function external_link( $link, $label = '' ) {
		$label = $label ?? __( 'Read More Posts', 'raw-addons' );
		?>
        <a class="raw-addons-ajax-nav-icon loadmore-btn" <?php Fns::link_attr( $link ); ?>>
            <span><?php echo esc_html( $label ); ?></span>
        </a>
		<?php
	}

}
