<?php
/**
 * @author  DevofWP
 * @since   1.0
 * @version 1.0
 * @var $placeholder                      string
 * @var $category_display                 string
 * @var $btn_display                         string
 * @var $button_text                         string
 * @var $popular_text                     string
 * @var $word_repeat                      string
 */
use RawAddons\Helper\Fns;
$terms             = get_terms( array( 'taxonomy' => 'category' ) );
$category_dropdown = array( 0 => __( 'All Category', 'raw-addons' ) );
foreach ( $terms as $category ) {
	$category_dropdown[ $category->term_id ] = $category->name;
}

?>

<div class="rawadd-hero-section-search">
	<div class="rawadd-search-box-container">
		<form class="rawadd-search-box-form d-flex justify-content-between align-items-center" role="search" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>">
			<div class="search-box-text-field">
				<div class="input-area d-flex align-items-center">
					<div class="input-group-addon rawadd-input-wrap flex-grow-1">
						<input type="text" class="search-box-input" name="s" id="searchInput" placeholder="<?php Fns::raw_kses( $placeholder, 'allow_title' ); ?>" autocomplete="off">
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
					<button class="search-btn coolBeans btn-dark rawadd-search-box-btn" type="submit">
						<?php echo esc_html( $button_text ); ?>
					</button>
				<?php } else { ?>
					<button class="search-btn rawadd-search-hide-text coolBeans btn-dark rawadd-search-box-btn" type="submit"><i class="icon-rawadd-filter-2"></i></button>
				<?php } ?>
			</div>
			<div id="rawadd_datafetch" class="rawadd-data-fetch"></div>
		</form>
	</div>
	<div class="rawadd-search-text d-md-flex">
		<span class="popular-label"><?php echo wp_kses_post( $popular_text ); ?></span>
		<ul class="rawadd-search-key rawadd-addon-search">
			<?php foreach ( $word_repeat as $rawadd_word ) { ?>
				<li class="keyword"><a href="#"><?php echo wp_kses_post( $rawadd_word['searches_word'] ); ?></a></li>
			<?php } ?>
		</ul>
	</div>
</div>


