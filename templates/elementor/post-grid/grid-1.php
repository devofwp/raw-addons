<?php
/**
 * Grid Layout 1
 * @author  devofwp
 * @since   1.0
 * @version 1.0
 *
 * @var  $thumbnail
 * @var  $post_meta
 * @var  $post_meta
 * @var  $title_tag
 * @var  $post_meta
 * @var  $post_type
 * @var  $entry_content
 * @var  $entry_footer
 */

defined( 'ABSPATH' ) || exit;

use RawAddons\Modules\Thumbnail;
use RawAddons\Helper\Fns;

?>

<div class="article-inner-wrapper">
    <!-- Post Thumbnail -->
	<?php Thumbnail::get_thumbnail( $thumbnail, $post_meta ); ?>

    <div class="content-wrapper">

        <!-- Entry Header -->
        <header class="content-header">
            <!-- Separate Meta -->
			<?php Fns::separate_meta( $post_meta );?>

            <!-- Post Title -->
			<?php Fns::print_title_with_tag( $title_tag ); ?>
        </header>

        <!-- Post Meta -->
		<?php Fns::post_meta( $post_meta, $post_type ); ?>

        <!-- Entry Content -->
		<?php Fns::entry_content( $entry_content ); ?>

        <!-- Entry Footer -->
		<?php Fns::entry_footer( $entry_footer ); ?>
    </div>
</div>