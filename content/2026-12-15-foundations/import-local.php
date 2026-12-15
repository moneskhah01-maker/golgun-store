<?php
/**
 * Local test only: creates the two products from products.json on the local site.
 *   php wp-cli.phar eval-file import-local.php --path=<wp>
 * The live site gets the same data through the WooCommerce REST API (publish-live.js).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
$dir  = __DIR__;
$data = json_decode( file_get_contents( $dir . '/products.json' ), true );

function gg_imp_attr( $slug, $label ) {
	$id = wc_attribute_taxonomy_id_by_name( $slug );
	if ( ! $id ) {
		$id = wc_create_attribute( array( 'name' => $label, 'slug' => $slug, 'type' => 'select', 'order_by' => 'menu_order' ) );
		register_taxonomy( 'pa_' . $slug, array( 'product' ), array() );
	}
	return $id;
}
function gg_imp_term( $tax, $name, $slug = '' ) {
	$t = $slug ? get_term_by( 'slug', $slug, $tax ) : get_term_by( 'name', $name, $tax );
	if ( $t ) { return $t; }
	$r = wp_insert_term( $name, $tax, $slug ? array( 'slug' => $slug ) : array() );
	return get_term( $r['term_id'], $tax );
}
$brand_id = gg_imp_attr( 'brand', 'برند' );
$shade_id = gg_imp_attr( 'shade', 'شماره رنگ' );
$cat      = get_term_by( 'slug', 'foundation', 'product_cat' );

foreach ( $data as $p ) {
	$post = get_page_by_path( $p['slug'], OBJECT, 'product' );
	$prod = $post ? new WC_Product_Variable( $post->ID ) : new WC_Product_Variable();
	$prod->set_name( $p['name'] );
	$prod->set_slug( $p['slug'] );
	$prod->set_status( 'publish' );
	$prod->set_short_description( $p['short'] );
	$prod->set_description( $p['description'] );
	$prod->set_category_ids( $cat ? array( $cat->term_id ) : array() );
	$tags = array();
	foreach ( $p['tags'] as $t ) { $tags[] = gg_imp_term( 'product_tag', $t )->term_id; }
	$prod->set_tag_ids( $tags );

	$b = new WC_Product_Attribute();
	$b->set_id( $brand_id ); $b->set_name( 'pa_brand' );
	$b->set_options( array( gg_imp_term( 'pa_brand', $p['brand'] )->term_id ) );
	$b->set_visible( true ); $b->set_variation( false ); $b->set_position( 0 );
	$s = new WC_Product_Attribute();
	$s->set_id( $shade_id ); $s->set_name( 'pa_shade' );
	$s->set_options( array_map( function ( $x ) { return gg_imp_term( 'pa_shade', $x['slug'], $x['slug'] )->term_id; }, $p['shades'] ) );
	$s->set_visible( true ); $s->set_variation( true ); $s->set_position( 1 );
	$prod->set_attributes( array( $b, $s ) );
	$prod->set_default_attributes( array() );
	$id = $prod->save();

	// images (once)
	$ids = array();
	foreach ( $p['images'] as $im ) {
		$found = get_posts( array( 'post_type' => 'attachment', 'meta_key' => '_gg_import_file', 'meta_value' => $im['file'], 'numberposts' => 1, 'fields' => 'ids' ) );
		if ( $found ) { $ids[] = $found[0]; continue; }
		$tmp = wp_tempnam( $im['file'] ); copy( $dir . '/images/' . $im['file'], $tmp );
		$aid = media_handle_sideload( array( 'name' => $im['file'], 'tmp_name' => $tmp ), $id, $im['alt'] );
		update_post_meta( $aid, '_wp_attachment_image_alt', $im['alt'] );
		update_post_meta( $aid, '_gg_import_file', $im['file'] );
		$ids[] = $aid;
	}
	$prod = wc_get_product( $id );
	$prod->set_image_id( $ids[0] );
	$prod->set_gallery_image_ids( array_slice( $ids, 1 ) );
	$prod->save();

	// variations, one per shade, in the shade order
	$have = array();
	foreach ( $prod->get_children() as $vid ) { $v = wc_get_product( $vid ); $have[ $v->get_attribute( 'pa_shade' ) ] = $v; }
	foreach ( $p['shades'] as $k => $sh ) {
		$v = $have[ $sh['slug'] ] ?? new WC_Product_Variation();
		$v->set_parent_id( $id );
		$v->set_attributes( array( 'pa_shade' => $sh['slug'] ) );
		$v->set_regular_price( $p['price'] );
		$v->set_status( 'publish' );
		$v->set_stock_status( 'instock' );
		$v->set_menu_order( $k );
		if ( ! empty( $p['gtin'][ $sh['slug'] ] ) && method_exists( $v, 'set_global_unique_id' ) ) { $v->set_global_unique_id( $p['gtin'][ $sh['slug'] ] ); }
		$v->save();
	}
	WC_Product_Variable::sync( $id );

	update_post_meta( $id, '_gg_size', $p['size'] );
	update_post_meta( $id, '_gg_badge', 'new' );
	update_post_meta( $id, '_gg_shades', $p['shades'] );
	update_post_meta( $id, '_gg_shade_tip', $p['shade_tip'] );
	update_post_meta( $id, '_gg_specs', $p['specs'] );
	update_post_meta( $id, '_gg_faq', $p['faq'] );
	update_post_meta( $id, '_gg_seo_title', $p['seo_title'] );
	update_post_meta( $id, '_gg_seo_desc', $p['seo_desc'] );
	echo "{$p['slug']} #{$id}\n";
}
