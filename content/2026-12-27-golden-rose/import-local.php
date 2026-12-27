<?php
/** Local test only: creates the products of products.json with WooCommerce's own API. php wp-cli.phar eval-file import-local.php --path=<wp> */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once ABSPATH . 'wp-admin/includes/file.php'; require_once ABSPATH . 'wp-admin/includes/media.php'; require_once ABSPATH . 'wp-admin/includes/image.php';
$aid = wc_attribute_taxonomy_id_by_name( 'shade' );
if ( ! $aid ) { $aid = wc_create_attribute( array( 'name' => 'شماره رنگ', 'slug' => 'shade' ) ); register_taxonomy( 'pa_shade', array( 'product' ), array() ); }
$term = function ( $tax, $name, $slug = '' ) {
	$t = $slug ? get_term_by( 'slug', $slug, $tax ) : get_term_by( 'name', $name, $tax );
	if ( $t ) { return $t->term_id; }
	$r = wp_insert_term( $name, $tax, $slug ? array( 'slug' => $slug ) : array() ); return $r['term_id'];
};
foreach ( json_decode( file_get_contents( __DIR__ . '/products.json' ), true ) as $p ) {
	$post = get_page_by_path( $p['slug'], OBJECT, 'product' ); $cls = $p['shades'] ? 'WC_Product_Variable' : 'WC_Product_Simple';
	$o = $post ? new $cls( $post->ID ) : new $cls();
	$cat = get_term_by( 'slug', $p['cat'], 'product_cat' ); if ( ! $cat ) { echo "NO CATEGORY {$p['cat']}\n"; continue; }
	$o->set_name( $p['name'] ); $o->set_slug( $p['slug'] ); $o->set_status( 'publish' ); $o->set_short_description( $p['short'] ); $o->set_description( $p['description'] );
	$o->set_category_ids( array( $cat->term_id ) ); $o->set_tag_ids( array_map( function ( $t ) use ( $term ) { return $term( 'product_tag', $t ); }, $p['tags'] ) );
	if ( $p['shades'] ) {
		$a = new WC_Product_Attribute(); $a->set_id( $aid ); $a->set_name( 'pa_shade' ); $a->set_visible( true ); $a->set_variation( true );
		$a->set_options( array_map( function ( $s ) use ( $term ) { return $term( 'pa_shade', $s['slug'], $s['slug'] ); }, $p['shades'] ) ); $o->set_attributes( array( $a ) );
	} else { $o->set_regular_price( $p['price'] ); $o->set_stock_status( 'instock' ); }
	$id = $o->save(); $ids = array();
	foreach ( $p['images'] as $im ) {
		$f = get_posts( array( 'post_type' => 'attachment', 'meta_key' => '_gg_import_file', 'meta_value' => $im['file'], 'numberposts' => 1, 'fields' => 'ids' ) );
		if ( ! $f ) { $tmp = wp_tempnam( $im['file'] ); copy( __DIR__ . '/images/' . $im['file'], $tmp ); $f = array( media_handle_sideload( array( 'name' => $im['file'], 'tmp_name' => $tmp ), $id ) ); update_post_meta( $f[0], '_wp_attachment_image_alt', $im['alt'] ); update_post_meta( $f[0], '_gg_import_file', $im['file'] ); }
		$ids[] = $f[0];
	}
	$o = wc_get_product( $id ); $o->set_image_id( $ids[0] ); $o->set_gallery_image_ids( array_slice( $ids, 1 ) ); $o->save();
	if ( $p['shades'] ) {
		$have = array(); foreach ( $o->get_children() as $v ) { $have[ get_post_meta( $v, 'attribute_pa_shade', true ) ] = $v; }
		foreach ( $p['shades'] as $k => $s ) { $v = new WC_Product_Variation( $have[ $s['slug'] ] ?? 0 ); $v->set_parent_id( $id ); $v->set_attributes( array( 'pa_shade' => $s['slug'] ) ); $v->set_regular_price( $p['price'] ); $v->set_status( 'publish' ); $v->set_stock_status( 'instock' ); $v->set_menu_order( $k ); $v->save(); }
		WC_Product_Variable::sync( $id );
	}
	if ( $p['brand'] ) { wp_set_object_terms( $id, array( (int) $term( 'product_brand', $p['brand'] ) ), 'product_brand' ); }
	foreach ( array( '_gg_size' => 'size', '_gg_shades' => 'shades', '_gg_shade_tip' => 'shade_tip', '_gg_specs' => 'specs', '_gg_faq' => 'faq', '_gg_seo_title' => 'seo_title', '_gg_seo_desc' => 'seo_desc' ) as $m => $f ) { update_post_meta( $id, $m, $p[ $f ] ); }
	update_post_meta( $id, '_gg_badge', 'new' ); echo "{$p['slug']} #{$id}\n";
}
