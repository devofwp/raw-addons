<?php
/**
 * Meta Controller Class.
 *
 * @package RT_rawadd_PRO
 */

namespace RawAddons\Hooks;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use RawAddons\Traits\SingletonTraits;

class TaxonomyHooks {
	use SingletonTraits;

	private $color_meta_key = 'rawadd_tax_color';
	private $image_meta_key = 'rawadd_tax_image';

	public function __construct() {
		add_action( 'current_screen', [ $this, 'register_hooks_for_current_taxonomy' ] );
		add_action( 'admin_footer', [ $this, 'add_script' ] );
	}


	public function register_hooks_for_current_taxonomy( $screen ) {
		// Make sure it's a taxonomy screen
		if ( isset( $screen->taxonomy ) ) {
			$taxonomy = $screen->taxonomy;

			add_action( "{$taxonomy}_add_form_fields", [ $this, 'add_term_meta_fields' ] );
			add_action( "{$taxonomy}_edit_form_fields", [ $this, 'edit_term_meta_fields' ] );
			add_action( "created_{$taxonomy}", [ $this, 'save_termmeta' ] );
			add_action( "edited_{$taxonomy}", [ $this, 'save_termmeta' ], 10, 2 );

			add_filter( "manage_edit-{$taxonomy}_columns", [ $this, 'edit_term_columns' ] );
			add_filter( "manage_{$taxonomy}_custom_column", [ $this, 'manage_term_custom_column' ], 10, 3 );
		}
	}


	public function add_term_meta_fields( $taxonomy ) {
		?>
        <div class="form-field term-colorpicker-wrap">
            <label><?php esc_html_e( 'Term Color', 'raw-addons' ); ?></label>
            <input name="<?php echo esc_attr( $this->color_meta_key ); ?>" class="rawadd-color" />
            <p><?php esc_html_e( 'Choose a color for this term.', 'raw-addons' ); ?></p>
        </div>
        <div class="form-field term-image-wrap">
            <label><?php esc_html_e( 'Term Image', 'raw-addons' ); ?></label>
            <div class="term-image"></div>
            <input type="button" class="button upload_image_btn" value="<?php esc_attr_e( 'Upload Image', 'raw-addons' ); ?>"/>
        </div>
		<?php
	}

	public function edit_term_meta_fields( $term ) {
		$color = get_term_meta( $term->term_id, $this->color_meta_key, true );
		$image = get_term_meta( $term->term_id, $this->image_meta_key, true );
		?>
        <tr class="form-field term-colorpicker-wrap">
            <th scope="row"><label><?php esc_html_e( 'Term Color', 'raw-addons' ); ?></label></th>
            <td>
                <input name="<?php echo esc_attr( $this->color_meta_key ); ?>" class="rawadd-color" value="<?php echo esc_attr( $color ? "#{$color}" : '' ); ?>" />
                <p class="description"><?php esc_html_e( 'Choose a color for this term.', 'raw-addons' ); ?></p>
            </td>
        </tr>
        <tr class="form-field term-image-wrap">
            <th scope="row"><label><?php esc_html_e( 'Term Image', 'raw-addons' ); ?></label></th>
            <td>
                <div class="term-image">
					<?php if ( $image ) : ?>
                        <div class="term-image-wrap">
                            <img src="<?php echo esc_url( wp_get_attachment_url( $image ) ); ?>" width="100" />
                            <input type="hidden" name="<?php echo esc_attr( $this->image_meta_key ); ?>" value="<?php echo esc_attr( $image ); ?>" class="term-image-id"/>
                            <button type="button" class="remove-image"><i class="dashicons dashicons-no-alt"></i></button>
                        </div>
					<?php endif; ?>
                </div>
                <input type="button" class="button upload_image_btn" value="<?php esc_attr_e( 'Upload Image', 'raw-addons' ); ?>"/>
            </td>
        </tr>
		<?php
	}

	public function save_termmeta( $term_id ) {
		if ( isset( $_POST[ $this->color_meta_key ] ) ) {
			update_term_meta( $term_id, $this->color_meta_key, sanitize_hex_color_no_hash( wp_unslash( $_POST[ $this->color_meta_key ] ) ) );
		}

		if ( isset( $_POST[ $this->image_meta_key ] ) ) {
			update_term_meta( $term_id, $this->image_meta_key, absint( $_POST[ $this->image_meta_key ] ) );
		}
	}

	public function edit_term_columns( $columns ) {
		$columns[ $this->color_meta_key ] = __( 'Color', 'raw-addons' );
		$columns[ $this->image_meta_key ] = __( 'Image', 'raw-addons' );
		return $columns;
	}

	public function manage_term_custom_column( $out, $column, $term_id ) {
		if ( $column === $this->color_meta_key ) {
			$color = get_term_meta( $term_id, $this->color_meta_key, true );
			$out   = $color ? '<span style="display:inline-block;width:20px;height:20px;background:#' . esc_attr( $color ) . ';border-radius:50%;"></span>' : '';
		}
		if ( $column === $this->image_meta_key ) {
			$image = get_term_meta( $term_id, $this->image_meta_key, true );
			if ( $image ) {
				$out = '<img src="' . esc_url( wp_get_attachment_url( $image ) ) . '" style="width:30px;height:30px;" />';
			}
		}
		return $out;
	}

	public function add_script() {
		global $pagenow;
		if ( ! in_array( $pagenow, [ 'edit-tags.php', 'term.php' ], true ) ) {
			return;
		}
		?>
        <script>
            jQuery(document).ready(function($) {
                $('.rawadd-color').wpColorPicker();

                $(document).on('click', '.upload_image_btn', function(e) {
                    e.preventDefault();
                    let button = $(this);
                    let custom_uploader = wp.media({
                        title: 'Select Image',
                        button: { text: 'Use this image' },
                        multiple: false
                    }).on('select', function() {
                        let attachment = custom_uploader.state().get('selection').first().toJSON();
                        let html = `<div class="term-image-wrap">
									<img src="${attachment.url}" width="100" />
									<input type="hidden" name="<?php echo esc_attr( $this->image_meta_key ); ?>" value="${attachment.id}" class="term-image-id"/>
									<button type="button" class="remove-image"><i class="dashicons dashicons-no-alt"></i></button>
								</div>`;
                        button.prev('.term-image').html(html);
                    }).open();
                });

                $(document).on('click', '.term-image-wrap .remove-image', function() {
                    $(this).closest('.term-image-wrap').remove();
                });
            });
        </script>
		<?php
	}
}
