<?php
/**
 * Ingredient data for each product, and the avoid-list matching the design relies on.
 *
 * Each WooCommerce product stores:
 *  _gg_ingredients  : array of [ 'name' (Persian), 'inci' (Latin), 'role' (Persian), 'pct' (float) ]
 *  _gg_contains     : array of flagged compounds (e.g. 'lavender', 'linalool', 'essential oils')
 *  _gg_concerns     : array of concern keys (dryness, redness, sensitivity, barrier)
 *  _gg_badge        : '' | 'bestseller' | 'new' | 'start'
 * The avoid list is per visitor (cookie + localStorage in golgun.js) and matched here server-side for first paint.
 */
defined( 'ABSPATH' ) || exit;

function gg_ingredients( $product_id ) {
	$rows = get_post_meta( $product_id, '_gg_ingredients', true );
	return is_array( $rows ) ? $rows : array();
}

function gg_contains( $product_id ) {
	$c = get_post_meta( $product_id, '_gg_contains', true );
	return is_array( $c ) ? $c : array();
}

function gg_concerns( $product_id ) {
	$c = get_post_meta( $product_id, '_gg_concerns', true );
	return is_array( $c ) ? $c : array();
}

/** The visitor's avoid list, normalised to lower-case words. */
function gg_avoid_list() {
	$raw = isset( $_COOKIE['golgun_avoid'] ) ? wp_unslash( $_COOKIE['golgun_avoid'] ) : '';
	$list = $raw ? json_decode( $raw, true ) : null;
	if ( ! is_array( $list ) ) {
		$list = array( 'اسطوخودوس', 'الکل' );
	}
	return array_values( array_filter( array_map( function ( $w ) {
		return mb_strtolower( trim( (string) $w ) );
	}, $list ) ) );
}

/** Which avoid-list words this product clashes with. */
function gg_clashes( $product_id, $avoid = null ) {
	$avoid = null === $avoid ? gg_avoid_list() : $avoid;
	$hits  = array();
	$contains = gg_contains( $product_id );
	foreach ( gg_ingredients( $product_id ) as $ing ) {
		$hay = mb_strtolower( $ing['name'] . ' ' . $ing['inci'] );
		foreach ( $avoid as $a ) {
			if ( false !== mb_strpos( $hay, $a ) ) {
				$hits[] = $a;
			}
		}
	}
	foreach ( $contains as $c ) {
		foreach ( $avoid as $a ) {
			if ( false !== mb_strpos( mb_strtolower( $c ), $a ) || false !== mb_strpos( $a, mb_strtolower( $c ) ) ) {
				$hits[] = $a;
			}
		}
	}
	return array_values( array_unique( $hits ) );
}

function gg_fits( $product_id, $avoid = null ) {
	return empty( gg_clashes( $product_id, $avoid ) );
}

/** Concern ids that map to shop filters. */
function gg_concern_labels() {
	return array(
		'dryness'     => 'خشکی',
		'redness'     => 'قرمزی',
		'sensitivity' => 'حساسیت',
		'barrier'     => 'سد پوستی ضعیف',
	);
}
