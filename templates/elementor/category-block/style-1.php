<?php
/**
 * Grid Layout Template - 1
 *
 * @author  devofWP
 * @since   1.0
 * @version 1.0
 */


if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

?>

<div class="cat-item-col <?php echo esc_attr( $grid_column ) ?>" style="--cat-bg:<?php echo esc_attr( $cat_background ) ?>">
    <div class="card-inner-wrapper">
        <div class="cat-thumb">
			<?php if ( $img_visibility === 'yes' ) {
				echo wp_get_attachment_image( $cat_image, $image_size, null, [ 'class' => 'category-image' ] );
			} ?>
            <span class="overlay"></span>
        </div>

		<?php printf( "<%s class='category-name'>", esc_attr( $cat_tag ) ) ?>
        <a href="<?php echo esc_url( get_term_link( $term ) ) ?>" class="rawadd-hover left-to-right">
			<?php echo esc_html( $term->name ) ?>

			<?php if ( $count_visibility === 'yes' ) : ?>
				<?php
				$open_bracket  = $show_bracket === 'yes' ? '(' : '';
				$close_bracket = $show_bracket === 'yes' ? ')' : '';
				?>
                <span class="count count-title">
                    <?php echo esc_html( $open_bracket . $term->count . $close_bracket ); ?>
                </span>
			<?php endif; ?>
        </a>
		<?php printf( "</%s>", esc_attr( $cat_tag ) ) ?>
    </div>
</div>

