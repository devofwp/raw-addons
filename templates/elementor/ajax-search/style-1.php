<?php
/**
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 * @var $placeholder                      string
 * @var $category_display                 string
 * @var $btn_display                         string
 * @var $button_text                         string
 * @var $popular_text                     string
 * @var $word_repeat                      string
 */

defined( 'ABSPATH' ) || exit;

use RawAddons\Helper\Fns;
use RawAddons\Modules\Svg;
$terms             = get_terms( array( 'taxonomy' => 'category' ) );
$category_dropdown = array( 0 => __( 'All Category', 'raw-addons' ) );
foreach ( $terms as $category ) {
	$category_dropdown[ $category->term_id ] = $category->name;
}

?>

<div class="raw-addons-hero-section-search">
	<div class="raw-addons-search-box-container">
		<form class="raw-addons-search-box-form d-flex justify-content-between align-items-center" role="search" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>">
			<div class="search-box-text-field">
				<div class="input-area d-flex align-items-center">
					<div class="input-group-addon raw-addons-input-wrap flex-grow-1">
						<input type="text" class="search-box-input" name="s" id="searchInput" placeholder="<?php Fns::html( $placeholder, 'title' ); ?>" autocomplete="off">
						<span id="cleanText">x</span>
					</div>
				</div>
			</div>
			<?php if ( $category_display == 'yes' ) { ?>
				<div class="category-selector">
					<select name="categories" id="categories">
						<?php foreach ( $category_dropdown as $key => $value ): ?>
							<option value="<?php echo esc_attr( get_category_link( $key ) ); ?>"><?php echo esc_html( $value ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			<?php } ?>
			<div class="search-box-submit">
				<?php if ( $btn_display == 'yes' ) { ?>
					<button class="search-btn coolBeans btn-dark raw-addons-search-box-btn" type="submit">
						<?php echo esc_html( $button_text ); ?>
					</button>
				<?php } else { ?>
					<button class="search-btn raw-addons-search-hide-text coolBeans btn-dark raw-addons-search-box-btn" type="submit" aria-label="<?php esc_attr_e( 'Search', 'raw-addons' ); ?>"><?php Svg::get_svg( 'search' ); // the `icon-*` font is not shipped ?></button>
				<?php } ?>
			</div>
			<div id="raw_addons_datafetch" class="raw-addons-data-fetch"></div>
		</form>
	</div>
	<div class="raw-addons-search-text d-md-flex">
		<span class="popular-label"><?php echo wp_kses_post( $popular_text ); ?></span>
		<ul class="raw-addons-search-key raw-addons-addon-search">
			<?php foreach ( $word_repeat as $raw_addons_word ) { ?>
				<li class="keyword"><a href="#"><?php echo wp_kses_post( $raw_addons_word['searches_word'] ); ?></a></li>
			<?php } ?>
		</ul>
	</div>
</div>


