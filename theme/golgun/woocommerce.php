<?php
/**
 * Shop archive and single product, in the design's layouts.
 */
defined( 'ABSPATH' ) || exit;
get_header();
if ( is_product() ) {
	get_template_part( 'parts/product-single' );
} else {
	get_template_part( 'parts/shop-archive' );
}
get_footer();
