<?php
/**
 * Golgun theme bootstrap.
 */
defined( 'ABSPATH' ) || exit;

define( 'GG_VER', '1.8.6' );
define( 'GG_DIR', get_template_directory() );

require GG_DIR . '/inc/helpers.php';
require GG_DIR . '/inc/setup.php';
require GG_DIR . '/inc/products.php';
require GG_DIR . '/inc/catalog.php';
require GG_DIR . '/inc/catalog-seed.php';
require GG_DIR . '/inc/catalog-texts.php';
require GG_DIR . '/inc/journal.php';
require GG_DIR . '/inc/article.php';
require GG_DIR . '/inc/article-texts.php';
require GG_DIR . '/inc/admin-meta.php';
require GG_DIR . '/inc/forms.php';
if ( class_exists( 'WooCommerce' ) ) {
	require GG_DIR . '/inc/woo.php';
	require GG_DIR . '/inc/product-extra.php';
}
