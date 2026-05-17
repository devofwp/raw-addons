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
	 *
	 * Supports multiple taxonomies (Categories + Tags + custom) and two
	 * UI styles: classic tabs and a native dropdown (<select>).
	 *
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

			$tax_sources = $this->normalize_filter_sources( $data['filter_source'] ?? [] );
			$filter_ui   = in_array( $data['filter_ui'] ?? 'tabs', [ 'tabs', 'dropdown', 'multi-dropdown' ], true )
				? $data['filter_ui']
				: 'tabs';
			$show_label  = ( $data['filter_show_taxonomy_label'] ?? '' ) === 'yes' && count( $tax_sources ) > 1;
			$placeholder = $data['filter_dropdown_placeholder'] ?? esc_html__( 'Filter by taxonomy', 'raw-addons' );
			$all_label   = $data['filter_all_option_label'] ?? esc_html__( 'All', 'raw-addons' );
			$relation    = ( $data['filter_relation'] ?? 'AND' ) === 'OR' ? 'OR' : 'AND';

			$grouped = $this->fetch_terms_grouped( $tax_sources, $data );
			$total   = $this->sum_total( $grouped );

			if ( 'multi-dropdown' === $filter_ui ) {
				$this->render_multi_dropdowns( $grouped, $total, $all_label, $relation, $data );
			} elseif ( 'dropdown' === $filter_ui ) {
				$this->render_dropdown( $grouped, $total, $placeholder, $show_label, $data, $all_label );
			} else {
				$this->render_tabs( $grouped, $total, $show_label, $data );
			}
			?>

        </div>
		<?php
	}

	/**
	 * Normalize the saved value of `filter_source`. Old widgets stored
	 * a string (`"category"`); new widgets store an array. Always
	 * return an array of valid taxonomy slugs.
	 *
	 * @param mixed $value Saved filter_source value.
	 *
	 * @return string[]
	 */
	protected function normalize_filter_sources( $value ): array {
		$value = (array) $value;
		$value = array_values( array_filter( array_map( 'sanitize_key', $value ) ) );
		$value = array_unique( $value );

		// Only keep taxonomies that actually exist.
		$value = array_values( array_filter( $value, 'taxonomy_exists' ) );

		if ( empty( $value ) ) {
			$value = [ 'category' ];
		}

		return $value;
	}

	/**
	 * Fetch terms for every selected taxonomy, keyed by taxonomy slug.
	 *
	 * @param string[] $tax_sources List of taxonomy slugs.
	 * @param array    $data        Widget settings (for include/limit).
	 *
	 * @return array<string, array<int, array>>
	 */
	protected function fetch_terms_grouped( array $tax_sources, array $data ): array {
		$grouped = [];

		foreach ( $tax_sources as $taxonomy ) {
			$args = [
				'taxonomy' => $taxonomy,
				'fields'   => 'ids',
				'orderby'  => 'count',
				'order'    => 'DESC',
			];
			if ( ! empty( $data['total_item'] ) ) {
				$args['number'] = $data['total_item'];
			}

			$include_key = $taxonomy . '_ids';
			if ( ! empty( $data[ $include_key ] ) ) {
				$args['include'] = $data[ $include_key ];
				$args['orderby'] = 'include';
				unset( $args['order'] );
			} elseif ( ! empty( $data[ $taxonomy ] ) ) {
				// Legacy single-select location.
				$args['include'] = $data[ $taxonomy ];
				$args['orderby'] = 'include';
				unset( $args['order'] );
			}

			$term_ids = get_terms( $args );
			if ( is_wp_error( $term_ids ) || empty( $term_ids ) ) {
				continue;
			}

			$terms = [];
			foreach ( $term_ids as $term_id ) {
				$term = get_term( $term_id, $taxonomy, ARRAY_A );
				if ( ! isset( $term['term_id'] ) ) {
					continue;
				}
				$terms[] = [
					'id'    => (int) $term['term_id'],
					'name'  => $term['name'],
					'count' => (int) $term['count'],
					'link'  => get_term_link( (int) $term['term_id'], $taxonomy ),
				];
			}

			if ( $terms ) {
				$grouped[ $taxonomy ] = $terms;
			}
		}

		return $grouped;
	}

	/**
	 * Sum the post counts across every term in every taxonomy.
	 *
	 * @param array $grouped Output of fetch_terms_grouped().
	 *
	 * @return int
	 */
	protected function sum_total( array $grouped ): int {
		$sum = 0;
		foreach ( $grouped as $terms ) {
			foreach ( $terms as $term ) {
				$sum += $term['count'];
			}
		}

		return $sum;
	}

	/**
	 * Tabs UI (default).
	 *
	 * @return void
	 */
	protected function render_tabs( array $grouped, int $total, bool $show_label, array $data ): void {
		?>
        <nav class='raw-addons-ajax-filter-tab'>
            <div class="filter-items-wrap">
                <a data-term="all"
                   data-taxonomy="all"
                   data-total="<?php echo esc_attr( $total ); ?>"
                   class="filter-item active"
                   href="#">
					<?php echo esc_html__( 'All', 'raw-addons' ); ?>
					<?php if ( ! empty( $data['show_post_count'] ) ) : ?>
                        <span class='count'>(<?php echo esc_html( $total ); ?>)</span>
					<?php endif; ?>
                </a>
				<?php foreach ( $grouped as $taxonomy => $terms ) : ?>
					<?php foreach ( $terms as $term ) : ?>
                        <a data-term="<?php echo esc_attr( $term['id'] ); ?>"
                           data-taxonomy="<?php echo esc_attr( $taxonomy ); ?>"
                           data-total="<?php echo esc_attr( $term['count'] ); ?>"
                           href="<?php echo esc_url( $term['link'] ); ?>">
							<?php echo esc_html( $term['name'] ); ?>
							<?php if ( $show_label ) : ?>
                                <small class="filter-tax-label"><?php echo esc_html( $this->get_tax_label( $taxonomy ) ); ?></small>
							<?php endif; ?>
							<?php if ( ! empty( $data['show_post_count'] ) ) : ?>
                                <span class='count'>(<?php echo esc_html( $term['count'] ); ?>)</span>
							<?php endif; ?>
                        </a>
					<?php endforeach; ?>
				<?php endforeach; ?>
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
		<?php
	}

	/**
	 * Dropdown UI (native <select>).
	 *
	 * @return void
	 */
	protected function render_dropdown( array $grouped, int $total, string $placeholder, bool $show_label, array $data, string $all_label = '' ): void {
		$all_label = $all_label ?: esc_html__( 'All', 'raw-addons' );
		?>
        <div class="raw-addons-ajax-filter-tab raw-addons-ajax-filter-dropdown-wrap">
            <label class="raw-addons-ajax-filter-dropdown-label" for="raw-addons-ajax-filter-dropdown-<?php echo esc_attr( spl_object_hash( $this ) ); ?>">
				<?php echo esc_html( $placeholder ); ?>
            </label>
            <select class="raw-addons-ajax-filter-dropdown"
                    id="raw-addons-ajax-filter-dropdown-<?php echo esc_attr( spl_object_hash( $this ) ); ?>">
                <option value="all" data-taxonomy="all" data-total="<?php echo esc_attr( $total ); ?>" selected>
					<?php echo esc_html( $all_label ); ?>
					<?php if ( ! empty( $data['show_post_count'] ) ) : ?>
                        (<?php echo esc_html( $total ); ?>)
					<?php endif; ?>
                </option>
				<?php foreach ( $grouped as $taxonomy => $terms ) : ?>
                    <optgroup label="<?php echo esc_attr( $this->get_tax_label( $taxonomy ) ); ?>">
						<?php foreach ( $terms as $term ) : ?>
                            <option value="<?php echo esc_attr( $term['id'] ); ?>"
                                    data-taxonomy="<?php echo esc_attr( $taxonomy ); ?>"
                                    data-total="<?php echo esc_attr( $term['count'] ); ?>">
								<?php echo esc_html( $term['name'] ); ?>
								<?php if ( ! empty( $data['show_post_count'] ) ) : ?>
                                    (<?php echo esc_html( $term['count'] ); ?>)
								<?php endif; ?>
                            </option>
						<?php endforeach; ?>
                    </optgroup>
				<?php endforeach; ?>
            </select>
            <div class="filter-control-wrap">
				<?php $this->previous(); ?>
				<?php $this->next(); ?>
            </div>
        </div>
		<?php
	}

	/**
	 * Multi-dropdown UI — one native <select> per taxonomy.
	 *
	 * Each dropdown filters its own taxonomy independently; the user can
	 * pick a term in some / all of them at the same time, and the
	 * `$relation` (AND / OR) decides how the tax_query clauses combine
	 * server-side.
	 *
	 * Emits a hidden `<input data-filter-relation>` so the JS layer can
	 * forward the relation along with the payload.
	 *
	 * @return void
	 */
	protected function render_multi_dropdowns( array $grouped, int $total, string $all_label, string $relation, array $data ): void {
		$all_label = $all_label ?: esc_html__( 'All', 'raw-addons' );
		$uid       = spl_object_hash( $this );
		?>
        <div class="raw-addons-ajax-filter-tab raw-addons-ajax-filter-multi-wrap"
             data-filter-relation="<?php echo esc_attr( $relation ); ?>"
             data-filter-total="<?php echo esc_attr( $total ); ?>">
			<?php foreach ( $grouped as $taxonomy => $terms ) :
				$tax_total = 0;
				foreach ( $terms as $t ) {
					$tax_total += $t['count'];
				}
				?>
                <div class="raw-addons-ajax-filter-multi-item">
                    <label class="raw-addons-ajax-filter-dropdown-label"
                           for="raw-addons-ajax-filter-multi-<?php echo esc_attr( $uid . '-' . $taxonomy ); ?>">
						<?php echo esc_html( $this->get_tax_label( $taxonomy ) ); ?>
                    </label>
                    <select class="raw-addons-ajax-filter-dropdown raw-addons-ajax-filter-multi-select"
                            data-taxonomy="<?php echo esc_attr( $taxonomy ); ?>"
                            id="raw-addons-ajax-filter-multi-<?php echo esc_attr( $uid . '-' . $taxonomy ); ?>">
                        <option value="" data-total="<?php echo esc_attr( $tax_total ); ?>" selected>
							<?php echo esc_html( $all_label ); ?>
							<?php if ( ! empty( $data['show_post_count'] ) ) : ?>
                                (<?php echo esc_html( $tax_total ); ?>)
							<?php endif; ?>
                        </option>
						<?php foreach ( $terms as $term ) : ?>
                            <option value="<?php echo esc_attr( $term['id'] ); ?>"
                                    data-total="<?php echo esc_attr( $term['count'] ); ?>">
								<?php echo esc_html( $term['name'] ); ?>
								<?php if ( ! empty( $data['show_post_count'] ) ) : ?>
                                    (<?php echo esc_html( $term['count'] ); ?>)
								<?php endif; ?>
                            </option>
						<?php endforeach; ?>
                    </select>
                </div>
			<?php endforeach; ?>

            <button type="button" class="raw-addons-ajax-filter-multi-reset" data-filter-reset>
				<?php echo esc_html__( 'Reset', 'raw-addons' ); ?>
            </button>

            <div class="filter-control-wrap">
				<?php $this->previous(); ?>
				<?php $this->next(); ?>
            </div>
        </div>
		<?php
	}

	/**
	 * Human-readable taxonomy label, falling back to the slug if it
	 * has somehow been unregistered after the page was rendered.
	 *
	 * @param string $taxonomy Slug.
	 *
	 * @return string
	 */
	protected function get_tax_label( string $taxonomy ): string {
		$obj = get_taxonomy( $taxonomy );

		return $obj && ! empty( $obj->labels->singular_name ) ? $obj->labels->singular_name : $taxonomy;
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
