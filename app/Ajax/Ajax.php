<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 * Ajax Search
 */

namespace RawAddons\Ajax;

defined( 'ABSPATH' ) || exit;

use RawAddons\Helper\Fns;
use RawAddons\Traits\SingletonTraits;

/**
 * AjaxSearch Class
 */
class Ajax {

	use SingletonTraits;

	/**
	 * Class Construct
	 */
	function __construct() {
		add_action( 'wp_ajax_raw_addons_data_fetch', [ $this, 'data_fetch' ] );
		add_action( 'wp_ajax_nopriv_raw_addons_data_fetch', [ $this, 'data_fetch' ] );

		add_action( 'wp_ajax_raw_addons_ajax_filter', [ $this, 'ajax_filter' ] );
		add_action( 'wp_ajax_nopriv_raw_addons_ajax_filter', [ $this, 'ajax_filter' ] );
	}

	/**
	 * Ajax Callback for data fetch
	 *
	 * @return void
	 */
	public function ajax_filter() {
		// Checking nonce — must match the action used by
		// `wp_create_nonce( RawAddons()->nonceText )` in ScriptController.
		check_ajax_referer( RawAddons()->nonceText, 'nonce' );

		// Query and settings are the exact JSON the widget printed, signed on render.
		// Anything edited or unsigned is refused, so a visitor cannot pick templates,
		// post statuses, post types or meta queries.
		$query_json    = isset( $_REQUEST['queryRaw'] ) && is_string( $_REQUEST['queryRaw'] ) ? wp_unslash( $_REQUEST['queryRaw'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- exact signed JSON, verified below.
		$settings_json = isset( $_REQUEST['settingsRaw'] ) && is_string( $_REQUEST['settingsRaw'] ) ? wp_unslash( $_REQUEST['settingsRaw'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- exact signed JSON, verified below.
		$signature     = isset( $_REQUEST['signature'] ) && is_string( $_REQUEST['signature'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['signature'] ) ) : '';

		if ( ! Fns::verify_signature( $query_json . '|' . $settings_json, $signature ) ) {
			wp_send_json_error( [ 'message' => __( 'Invalid request.', 'raw-addons' ) ], 400 );
		}

		$args     = (array) json_decode( $query_json, true );
		$settings = (array) json_decode( $settings_json, true );

		// The only query values a visitor may change: the page number and the term filters below.
		$args['paged'] = isset( $_REQUEST['paged'] ) ? max( 1, absint( $_REQUEST['paged'] ) ) : 1;
		$catId        = isset( $_REQUEST['catId'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['catId'] ) ) : '';
		$catTax       = isset( $_REQUEST['catTax'] ) ? sanitize_key( $_REQUEST['catTax'] ) : '';
		$tax_filters  = isset( $_REQUEST['taxFilters'] ) ? map_deep( (array) wp_unslash( $_REQUEST['taxFilters'] ), 'sanitize_text_field' ) : [];
		$relation     = isset( $_REQUEST['relation'] ) && 'OR' === strtoupper( sanitize_text_field( wp_unslash( $_REQUEST['relation'] ) ) ) ? 'OR' : 'AND';
		$post_classes = $settings['post_class'] ?? '';

		// Multi-dropdown payload: array of { taxonomy, term } pairs.
		// Each non-empty pair becomes one tax_query clause; clauses are
		// combined with the requested AND / OR relation.
		$tax_query = [];
		foreach ( $tax_filters as $pair ) {
			$pair_tax  = sanitize_key( $pair['taxonomy'] ?? '' );
			$pair_term = sanitize_text_field( $pair['term'] ?? '' );
			if ( $pair_tax === '' || $pair_term === '' || ! taxonomy_exists( $pair_tax ) ) {
				continue;
			}
			$tax_query[] = [
				'taxonomy' => $pair_tax,
				'field'    => 'id',
				'terms'    => $pair_term,
			];
		}

		if ( $tax_query ) {
			unset( $args['tax_query'] );
			$args['tax_query'] = count( $tax_query ) > 1
				? array_merge( [ 'relation' => $relation ], $tax_query )
				: $tax_query;
		} else {
			// Tabs / single-dropdown payload: scalar catTax + catId.
			if ( '' === $catTax || 'all' === $catTax ) {
				$filter_source = $settings['filter_source'] ?? 'category';
				if ( is_array( $filter_source ) ) {
					$catTax = sanitize_key( reset( $filter_source ) ?: 'category' );
				} else {
					$catTax = sanitize_key( $filter_source );
				}
			}

			if ( 'all' !== $catId && $catId !== '' && taxonomy_exists( $catTax ) ) {
				unset( $args['tax_query'] );
				$args['tax_query'][] = [
					'taxonomy' => $catTax,
					'field'    => 'id',
					'terms'    => $catId,
				];
			}
		}

		// Post Flex templates, and Modern Post Grid layouts 4–12, ship with Raw Addons Pro.
		$template = $settings['template'] ?? '';
		if ( 'modern-post-grid' === $template ) {
			$settings = \RawAddons\Elementor\Renderers\ModernPostGridRenderer::fallback_layout( $settings );
		}
		$pro_template = defined( 'RAW_ADDONS_PRO_BASE_DIR' ) && (
			'post-flex' === $template
			|| ( 'modern-post-grid' === $template && \RawAddons\Elementor\Renderers\ModernPostGridRenderer::is_pro_layout( $settings['layout'] ?? '' ) )
		);

		$query = new \WP_Query( $args );
		do_action( 'raw_addons_before_post_grid', $settings ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Prefixed with raw_addons.
		if ( $query->have_posts() ) :
			$count = 1;
			while ( $query->have_posts() ) : $query->the_post();
				$dynamic_classes = '';
				if ( 'post-flex' === $settings['template'] ) {
					$dynamic_classes = Fns::dynamic_classes( $settings['layout'], $count );
				}
				$settings['count'] = $count;
				?>
				<article style="animation-delay: <?php echo esc_attr( $count * 0.1 . 's' ); ?>;opacity:0" data-post-id="<?php the_ID(); ?>" <?php post_class( $post_classes . ' ' . $dynamic_classes . ' animation' ); ?>>
					<?php Fns::get_template( "elementor/{$settings['template']}/{$settings['layout']}", $settings, $pro_template ); ?>
				</article>
				<?php
				$count ++;
			endwhile;
		else: ?>
			<p><?php echo esc_html__( 'No posts found', 'raw-addons' ); ?></p>
		<?php endif; ?>
		<?php wp_reset_postdata();
		do_action( 'raw_addons_after_post_grid', $settings ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Prefixed with raw_addons.

		die();
	}

	/**
	 * Ajax Callback for data fetch
	 *
	 * @return void
	 */
	public function data_fetch() {
		// Checking nonce — must match the action used by
		// `wp_create_nonce( RawAddons()->nonceText )` in ScriptController.
		check_ajax_referer( RawAddons()->nonceText, 'security' );
		$args = [
			'post_type'      => 'post',
			'posts_per_page' => 8,
			's'              => sanitize_text_field( wp_unslash( $_POST['keyword'] ?? '' ) ),
			'searchkey'      => sanitize_text_field( wp_unslash( $_POST['searchkey'] ?? '' ) ),
		];

		$the_query = new \WP_Query( $args );
		if ( $the_query->have_posts() ) :
			while ( $the_query->have_posts() ):
				$the_query->the_post(); ?>
				<div class="raw-addons-search-result-list">
					<a class="raw-addons-top-title" href="<?php echo esc_url( get_permalink() ); ?>"><i class="icon-raw-addons-arrow-right-1"></i><?php the_title(); ?></a>
					<ul class="raw-addons-search-breadcrumb">
						<?php
						$term_lists = get_the_terms( get_the_ID(), 'category' );
						if ( $term_lists ) {
							foreach ( $term_lists as $term_list ) {
								$link = get_term_link( $term_list->term_id, 'category' ); ?>
								<li><a href="<?php echo esc_url( $link ); ?>">
									<?php echo esc_html( $term_list->name ); ?></a></li><?php
							}
						}
						$terms             = get_terms( [ 'taxonomy' => 'category' ] );
						$category_dropdown = [ 0 => __( 'All Category', 'raw-addons' ) ];
						foreach ( $terms as $category ) {
							$category_dropdown[ $category->slug ] = $category->name;
						}
						?>
						<li><i class="icon-raw-addons-chevron-right"></i> <a href="<?php echo esc_url( get_permalink() ); ?>"><?php the_title(); ?></a></li>
					</ul>
				</div>
			<?php endwhile;
			wp_reset_postdata();
		else: ?>
			<h3 class="raw-addons-no-found"><?php esc_html_e( 'No Results Found', 'raw-addons' ); ?></h3>
		<?php endif;
		die();
	}

}
