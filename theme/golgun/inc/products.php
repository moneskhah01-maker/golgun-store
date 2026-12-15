<?php
/**
 * Ingredient data for each product, and the avoid-list matching the design relies on.
 *
 * Each WooCommerce product stores:
 *  _gg_ingredients  : array of [ 'name' (Persian), 'inci' (Latin), 'role' (Persian), 'pct' (float) ]
 *  _gg_contains     : array of flagged compounds (e.g. 'lavender', 'linalool', 'essential oils')
 *  _gg_concerns     : array of concern keys (dryness, redness, sensitivity, barrier)
 *  _gg_badge        : '' | 'bestseller' | 'new' | 'start'
 * The avoid list is per visitor and matched server-side for first paint.
 */
defined( 'ABSPATH' ) || exit;

if ( ! is_admin() && isset( $_COOKIE['golgun_avoid'] ) && ! defined( 'DONOTCACHEPAGE' ) ) {
	define( 'DONOTCACHEPAGE', true );
}

// Page caches that answer before WordPress loads must also pass visitors with an avoid list to WordPress,
// or their sensitivity warnings would be missing (WP Rocket, LiteSpeed Cache, WP Super Cache).
add_filter( 'rocket_cache_reject_cookies', function ( $cookies ) {
	$cookies[] = 'golgun_avoid';
	return $cookies;
} );
add_filter( 'litespeed_vary_cookies', function ( $cookies ) {
	$cookies[] = 'golgun_avoid';
	return $cookies;
} );
add_action( 'init', function () {
	if ( function_exists( 'wpsc_add_cookie' ) ) {
		wpsc_add_cookie( 'golgun_avoid' );
	}
} );

add_filter( 'wp_headers', function ( $headers ) {
	$vary = $headers['Vary'] ?? '';
	if ( ! preg_match( '/(?:^|,)\s*(Cookie|\*)\s*(?:,|$)/i', $vary ) ) {
		$headers['Vary'] = '' === $vary ? 'Cookie' : $vary . ', Cookie';
	}
	if ( isset( $_COOKIE['golgun_avoid'] ) ) {
		$headers = array_merge( $headers, wp_get_nocache_headers() );
	}
	return $headers;
} );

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
	static $normalized;
	if ( isset( $normalized ) ) {
		return $normalized;
	}
	$normalized = array();
	$cookie = $_COOKIE['golgun_avoid'] ?? null;
	if ( ! is_string( $cookie ) || strlen( $cookie ) > 3072 ) {
		return $normalized;
	}
	$list = json_decode( wp_unslash( $cookie ), true, 2 );
	if ( ! is_array( $list ) || ! array_is_list( $list ) ) {
		return $normalized;
	}
	foreach ( array_slice( $list, 0, 12 ) as $entry ) {
		if ( ! is_string( $entry ) ) {
			continue;
		}
		$term = mb_strtolower( trim( $entry ) );
		if ( '' !== $term && strlen( $term ) <= 64 && ! in_array( $term, $normalized, true ) ) {
			$normalized[] = $term;
		}
	}
	return $normalized;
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
