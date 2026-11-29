<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template file: variables are local to Fns::get_template(), not globals.
/**
 * Grid Layout Template - 1
 *
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 */


use RawAddons\Helper\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

?>

<div class="cat-item-col <?php echo esc_attr( $grid_column ) ?>" style="<?php echo esc_attr( $cat_background ) ?>">
    <div class="card-inner-wrapper">
        <!-- Image -->
        <div class="cat-thumb">
			<?php if ( $img_visibility === 'yes' ) {
				echo wp_get_attachment_image( $cat_image, $image_size, null, [ 'class' => 'category-image' ] );
			} ?>
            <span class="overlay"></span>
        </div>

        <!-- Category Name -->
		<?php printf( "<%s class='category-name'>", esc_attr( $cat_tag ) ) ?>
        <a href="<?php echo esc_url( get_term_link( $term ) ) ?>"
           class="cat-link raw-addons-hover <?php echo esc_attr( $cat_hover_style ) ?>">

                <span class="category">
                    <?php echo esc_html( $term->name ) ?>
                </span>
        </a>

	    <?php if ( $count_visibility === 'yes' ) : ?>
		    <?php
		    $open_bracket  = $show_bracket === 'yes' ? "<span class='bracket'>(</span>" : "";
		    $close_bracket = $show_bracket === 'yes' ? "<span class='bracket'>)</span>" : '';
		    ?>
            <span class="count count-label">
                        <?php Fns::html( $open_bracket . $term->count . $close_bracket ); ?>

                        <?php
                        if ( $count_prefix ) {
	                        printf( "<span class='count-prefix'>%s</span>", esc_html( $count_prefix ) );
                        }
                        ?>
                    </span>
	    <?php endif; ?>
		<?php printf( "</%s>", esc_attr( $cat_tag ) ) ?>
    </div>
</div>

