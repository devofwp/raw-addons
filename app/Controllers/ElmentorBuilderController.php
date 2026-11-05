<?php
/**
 * Elementor Header & Footer Builder.
 *
 * Templates are an Elementor-edited post type. Each one has a type (header or footer)
 * and display rules. On the front end the most specific matching template replaces
 * the theme's header or footer:
 *  - themes that declare `add_theme_support( 'raw-addons-header-footer' )` call
 *    Builder::render() inside their own header.php / footer.php and keep the rest;
 *  - other themes get their header.php / footer.php swapped for the plugin's.
 *
 * @package raw-addons
 */

namespace RawAddons\Controllers;

defined( 'ABSPATH' ) || exit;

use RawAddons\Builder\Builder;
use RawAddons\Helper\FnsBuilder;
use RawAddons\Traits\SingletonTraits;

class ElmentorBuilderController {
	use SingletonTraits;

	const NONCE_ACTION = 'raw_addons_builder_settings';
	const NONCE_FIELD  = 'raw_addons_builder_nonce';
	const THEME_SUPPORT = 'raw-addons-header-footer';

	/**
	 * Kept for code that reads the post type from here.
	 *
	 * @var string
	 */
	public static $post_type = FnsBuilder::POST_TYPE;

	public function __construct() {
		add_action( 'init', [ $this, 'header_footer_posttype' ] );
		add_filter( 'single_template', [ $this, 'load_canvas_template' ] );
		add_action( 'template_redirect', [ $this, 'restrict_template_view' ] );
		add_filter( 'wp_sitemaps_post_types', [ $this, 'exclude_from_sitemap' ] );

		add_action( 'wp', [ $this, 'header_footer_builder_init' ] );
		add_action( 'wp_enqueue_scripts', [ Builder::class, 'enqueue_styles' ], 20 );

		// Settings box and list columns.
		add_action( 'add_meta_boxes_' . FnsBuilder::POST_TYPE, [ $this, 'add_settings_box' ] );
		add_action( 'save_post_' . FnsBuilder::POST_TYPE, [ $this, 'save_settings' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'admin_assets' ] );
		add_filter( 'manage_' . FnsBuilder::POST_TYPE . '_posts_columns', [ $this, 'admin_columns' ] );
		add_action( 'manage_' . FnsBuilder::POST_TYPE . '_posts_custom_column', [ $this, 'admin_column_content' ], 10, 2 );
	}

	/**
	 * Register the template post type, listed under the Raw Addons menu.
	 *
	 * @return void
	 */
	public function header_footer_posttype() {
		$labels = [
			'name'               => __( 'Header & Footer', 'raw-addons' ),
			'singular_name'      => __( 'Header & Footer Template', 'raw-addons' ),
			'menu_name'          => __( 'Header & Footer', 'raw-addons' ),
			'name_admin_bar'     => __( 'Header & Footer Template', 'raw-addons' ),
			'add_new'            => __( 'Add New', 'raw-addons' ),
			'add_new_item'       => __( 'Add New Header or Footer', 'raw-addons' ),
			'new_item'           => __( 'New Template', 'raw-addons' ),
			'edit_item'          => __( 'Edit Template', 'raw-addons' ),
			'view_item'          => __( 'View Template', 'raw-addons' ),
			'all_items'          => __( 'Header & Footer', 'raw-addons' ),
			'search_items'       => __( 'Search Templates', 'raw-addons' ),
			'not_found'          => __( 'No templates found.', 'raw-addons' ),
			'not_found_in_trash' => __( 'No templates found in Trash.', 'raw-addons' ),
		];

		register_post_type(
			FnsBuilder::POST_TYPE,
			[
				'labels'              => $labels,
				// Not public: templates are never pages of their own. Still queryable so
				// Elementor can open the editor preview.
				'public'              => false,
				'publicly_queryable'  => true,
				'show_ui'             => true,
				'show_in_menu'        => current_user_can( 'manage_options' ) ? 'raw-addons' : true,
				'show_in_nav_menus'   => false,
				'show_in_admin_bar'   => true,
				'exclude_from_search' => true,
				'has_archive'         => false,
				'rewrite'             => false,
				'capability_type'     => 'post',
				'hierarchical'        => false,
				'menu_icon'           => 'dashicons-editor-kitchensink',
				'supports'            => [ 'title', 'elementor' ],
			]
		);
	}

	/**
	 * Only editors may open a template on the front end (the Elementor preview).
	 *
	 * @return void
	 */
	public function restrict_template_view() {
		if ( is_singular( FnsBuilder::POST_TYPE ) && ! current_user_can( 'edit_post', get_queried_object_id() ) ) {
			wp_safe_redirect( home_url( '/' ) );
			exit;
		}
	}

	/**
	 * @param array $post_types
	 *
	 * @return array
	 */
	public function exclude_from_sitemap( $post_types ) {
		unset( $post_types[ FnsBuilder::POST_TYPE ] );

		return $post_types;
	}

	/**
	 * Templates open on Elementor's blank canvas.
	 *
	 * @param string $single_template
	 *
	 * @return string
	 */
	public function load_canvas_template( $single_template ) {
		$post = get_post();
		if ( ! $post || FnsBuilder::POST_TYPE !== $post->post_type || ! defined( 'ELEMENTOR_PATH' ) ) {
			return $single_template;
		}

		$canvas = ELEMENTOR_PATH . '/modules/page-templates/templates/canvas.php';

		return file_exists( $canvas ) ? $canvas : $single_template;
	}

	/**
	 * Decide on the front end whether a template replaces the theme's header / footer.
	 *
	 * @return void
	 */
	public function header_footer_builder_init() {
		if ( is_admin() || is_singular( FnsBuilder::POST_TYPE ) ) {
			return;
		}
		// Themes with support render Builder::render() themselves and keep their own wrappers.
		if ( current_theme_supports( self::THEME_SUPPORT ) ) {
			return;
		}

		if ( Builder::check_builder_visibility( 'header' ) ) {
			add_action( 'get_header', [ $this, 'override_header' ] );
			add_action( 'raw_addons_hf_header_markup', [ $this, 'render_header' ] );
		}
		if ( Builder::check_builder_visibility( 'footer' ) ) {
			add_action( 'get_footer', [ $this, 'override_footer' ] );
			add_action( 'raw_addons_hf_footer_markup', [ $this, 'render_footer' ] );
		}
	}

	/**
	 * Print the plugin's header, then load the theme's header.php into a discarded buffer
	 * so WordPress does not print it again.
	 *
	 * @return void
	 */
	public function override_header() {
		require RAW_ADDONS_BASE_DIR . 'templates/builder/header.php';
		remove_all_actions( 'wp_head' ); // Already printed.
		ob_start();
		locate_template( [ 'header.php' ], true );
		ob_end_clean();
	}

	/**
	 * @return void
	 */
	public function override_footer() {
		require RAW_ADDONS_BASE_DIR . 'templates/builder/footer.php';
		remove_all_actions( 'wp_footer' ); // Already printed.
		ob_start();
		locate_template( [ 'footer.php' ], true );
		ob_end_clean();
	}

	public function render_header() {
		Builder::render( 'header' );
	}

	public function render_footer() {
		Builder::render( 'footer' );
	}

	// -------------------------------------------------------------------------
	// Template settings box
	// -------------------------------------------------------------------------

	/**
	 * @return void
	 */
	public function add_settings_box() {
		add_meta_box(
			'raw_addons_builder_settings',
			__( 'Template Settings', 'raw-addons' ),
			[ $this, 'render_settings_box' ],
			FnsBuilder::POST_TYPE,
			'normal',
			'high'
		);
	}

	/**
	 * @param \WP_Post $post
	 *
	 * @return void
	 */
	public function render_settings_box( $post ) {
		$type        = get_post_meta( $post->ID, 'template_type', true );
		$show_on     = (array) get_post_meta( $post->ID, 'show_on', true );
		$choose_post = array_filter( array_map( 'absint', (array) get_post_meta( $post->ID, 'choose_post', true ) ) );

		// 'single|page' is the key older versions saved for "All Pages".
		if ( in_array( 'single|page', $show_on, true ) ) {
			$show_on[] = 'single-page';
		}

		wp_nonce_field( self::NONCE_ACTION, self::NONCE_FIELD );
		?>
		<div class="raw-hf-settings">
			<p class="raw-hf-row">
				<label for="raw-hf-type"><strong><?php esc_html_e( 'Template type', 'raw-addons' ); ?></strong></label>
				<select name="raw_addons_hf[template_type]" id="raw-hf-type">
					<option value=""><?php esc_html_e( '— Not used —', 'raw-addons' ); ?></option>
					<option value="header" <?php selected( $type, 'header' ); ?>><?php esc_html_e( 'Header', 'raw-addons' ); ?></option>
					<option value="footer" <?php selected( $type, 'footer' ); ?>><?php esc_html_e( 'Footer', 'raw-addons' ); ?></option>
				</select>
			</p>

			<div class="raw-hf-row">
				<strong><?php esc_html_e( 'Display on', 'raw-addons' ); ?></strong>
				<p class="description"><?php esc_html_e( 'When several templates match a page, the most specific one is used: chosen pages first, then page types, then "All Singulars / All Archives", then "Entire Website".', 'raw-addons' ); ?></p>
				<div class="raw-hf-rules">
					<?php foreach ( FnsBuilder::get_builder_type() as $group ) : ?>
						<fieldset class="raw-hf-group">
							<legend><?php echo esc_html( $group['label'] ); ?></legend>
							<?php foreach ( $group['value'] as $rule => $label ) : ?>
								<label>
									<input type="checkbox" name="raw_addons_hf[show_on][]" value="<?php echo esc_attr( $rule ); ?>" <?php checked( in_array( $rule, $show_on, true ) ); ?> />
									<?php echo esc_html( $label ); ?>
								</label>
							<?php endforeach; ?>
						</fieldset>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="raw-hf-row">
				<label for="raw-hf-search"><strong><?php esc_html_e( 'Also on these pages / posts', 'raw-addons' ); ?></strong></label>
				<div class="raw-hf-posts">
					<ul class="raw-hf-chosen" data-empty="<?php esc_attr_e( 'No pages chosen.', 'raw-addons' ); ?>"><?php
						foreach ( $choose_post as $post_id ) :
							?><li><input type="hidden" name="raw_addons_hf[choose_post][]" value="<?php echo esc_attr( $post_id ); ?>" /><span><?php echo esc_html( get_the_title( $post_id ) . ' [#' . $post_id . ']' ); ?></span><button type="button" class="button-link raw-hf-remove" aria-label="<?php esc_attr_e( 'Remove', 'raw-addons' ); ?>">&times;</button></li><?php
						endforeach;
					?></ul>
					<input type="search" id="raw-hf-search" class="regular-text" autocomplete="off" placeholder="<?php esc_attr_e( 'Search pages and posts…', 'raw-addons' ); ?>" />
					<ul class="raw-hf-results" hidden></ul>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Save the settings box: type, rules (only known keys) and chosen published posts.
	 *
	 * @param int $post_id
	 *
	 * @return void
	 */
	public function save_settings( $post_id ) {
		if ( ! isset( $_POST[ self::NONCE_FIELD ] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST[ self::NONCE_FIELD ] ) ), self::NONCE_ACTION ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$data = isset( $_POST['raw_addons_hf'] ) && is_array( $_POST['raw_addons_hf'] ) ? wp_unslash( $_POST['raw_addons_hf'] ) : []; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- each value is validated below.

		$type = isset( $data['template_type'] ) ? sanitize_key( $data['template_type'] ) : '';
		update_post_meta( $post_id, 'template_type', in_array( $type, [ 'header', 'footer' ], true ) ? $type : '' );

		$show_on = array_map( 'sanitize_text_field', (array) ( $data['show_on'] ?? [] ) );
		update_post_meta( $post_id, 'show_on', array_values( array_intersect( $show_on, FnsBuilder::get_rule_keys() ) ) );

		$choose_post = array_values(
			array_filter(
				array_unique( array_map( 'absint', (array) ( $data['choose_post'] ?? [] ) ) ),
				function ( $id ) {
					return $id && get_post( $id ) && FnsBuilder::POST_TYPE !== get_post_type( $id );
				}
			)
		);
		update_post_meta( $post_id, 'choose_post', $choose_post );
	}

	/**
	 * @param string $hook
	 *
	 * @return void
	 */
	public function admin_assets( $hook ) {
		$screen = get_current_screen();
		if ( ! $screen || FnsBuilder::POST_TYPE !== $screen->post_type || ! in_array( $hook, [ 'post.php', 'post-new.php' ], true ) ) {
			return;
		}

		$asset = file_exists( RAW_ADDONS_BASE_DIR . 'assets/js/builder-settings.asset.php' )
			? include RAW_ADDONS_BASE_DIR . 'assets/js/builder-settings.asset.php'
			: [ 'dependencies' => [], 'version' => RAW_ADDONS_VERSION ];

		wp_enqueue_script( 'raw-addons-builder-settings', RAW_ADDONS_BASE_URL . 'assets/js/builder-settings.js', array_merge( $asset['dependencies'], [ 'jquery' ] ), $asset['version'], true );
		wp_localize_script(
			'raw-addons-builder-settings',
			'rawAddonsBuilder',
			[
				'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'raw_addons_select2' ),
				'noResult' => __( 'Nothing found.', 'raw-addons' ),
				'remove'   => __( 'Remove', 'raw-addons' ),
			]
		);

		wp_register_style( 'raw-addons-builder-settings', false, [], RAW_ADDONS_VERSION );
		wp_enqueue_style( 'raw-addons-builder-settings' );
		wp_add_inline_style(
			'raw-addons-builder-settings',
			'.raw-hf-row{margin:0 0 18px}.raw-hf-row>label,.raw-hf-row>strong{display:block;margin-bottom:6px}'
			. '.raw-hf-rules{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:12px}'
			. '.raw-hf-group{border:1px solid #dcdcde;border-radius:4px;padding:8px 12px}.raw-hf-group legend{font-weight:600;padding:0 4px}'
			. '.raw-hf-group label{display:block;margin:4px 0}'
			. '.raw-hf-chosen{display:flex;flex-wrap:wrap;gap:6px;margin:0 0 8px}.raw-hf-chosen li{display:inline-flex;align-items:center;gap:6px;margin:0;padding:3px 6px 3px 10px;background:#f0f0f1;border-radius:3px}'
			. '.raw-hf-chosen:empty::before{content:attr(data-empty);color:#646970}'
			. '.raw-hf-results{max-width:400px;max-height:220px;overflow:auto;margin:4px 0 0;border:1px solid #dcdcde;border-radius:4px;background:#fff}'
			. '.raw-hf-results li{margin:0;padding:6px 10px;cursor:pointer}.raw-hf-results li:hover,.raw-hf-results li:focus{background:#f0f6fc;outline:none}'
		);
	}

	/**
	 * @param array $columns
	 *
	 * @return array
	 */
	public function admin_columns( $columns ) {
		$date = $columns['date'] ?? null;
		unset( $columns['date'] );
		$columns['raw_hf_type']    = __( 'Type', 'raw-addons' );
		$columns['raw_hf_display'] = __( 'Display on', 'raw-addons' );
		if ( $date ) {
			$columns['date'] = $date;
		}

		return $columns;
	}

	/**
	 * @param string $column
	 * @param int    $post_id
	 *
	 * @return void
	 */
	public function admin_column_content( $column, $post_id ) {
		if ( 'raw_hf_type' === $column ) {
			$type = get_post_meta( $post_id, 'template_type', true );
			echo esc_html( 'header' === $type ? __( 'Header', 'raw-addons' ) : ( 'footer' === $type ? __( 'Footer', 'raw-addons' ) : '—' ) );
		}

		if ( 'raw_hf_display' === $column ) {
			$labels = [];
			foreach ( FnsBuilder::get_builder_type() as $group ) {
				$labels += $group['value'];
			}
			$labels['single|page'] = __( 'All Pages', 'raw-addons' );

			$parts = [];
			foreach ( (array) get_post_meta( $post_id, 'show_on', true ) as $rule ) {
				if ( isset( $labels[ $rule ] ) ) {
					$parts[] = $labels[ $rule ];
				}
			}
			$chosen = count( array_filter( (array) get_post_meta( $post_id, 'choose_post', true ) ) );
			if ( $chosen ) {
				/* translators: %d: number of chosen pages. */
				$parts[] = sprintf( _n( '%d chosen page', '%d chosen pages', $chosen, 'raw-addons' ), $chosen );
			}
			echo esc_html( $parts ? implode( ', ', $parts ) : '—' );
		}
	}
}
