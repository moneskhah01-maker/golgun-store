<?php
/**
 * Plugin Name: Golgun Shipping Rules
 * Description: Applies the Golgun FAQ delivery rules to its WooCommerce shipping rates.
 * Version: 1.0.0
 */
defined( 'ABSPATH' ) || exit;

function golgun_shipping_before_cutoff() {
	$tehran = new DateTimeImmutable( 'now', new DateTimeZone( 'Asia/Tehran' ) );
	return (int) $tehran->format( 'G' ) < 14;
}

// WooCommerce caches a package's rates. Crossing 14:00 must invalidate that cache.
add_filter( 'woocommerce_cart_shipping_packages', function ( $packages ) {
	foreach ( $packages as &$package ) {
		$package['golgun_express_before_cutoff'] = golgun_shipping_before_cutoff();
	}
	unset( $package );
	return $packages;
} );

add_filter( 'woocommerce_shipping_free_shipping_is_available', function ( $available, $package, $method ) {
	if ( $available || 1 !== (int) $method->get_instance_id() || empty( $package['contents'] ) ) {
		return $available;
	}
	foreach ( $package['contents'] as $item ) {
		$product = $item['data'] ?? null;
		if ( ! $product instanceof WC_Product || 'discovery-set' !== $product->get_slug() ) {
			return false;
		}
	}
	return true;
}, 10, 3 );

add_filter( 'woocommerce_package_rates', function ( $rates ) {
	if ( isset( $rates['free_shipping:1'] ) ) {
		unset( $rates['flat_rate:2'] );
	}
	if ( ! golgun_shipping_before_cutoff() ) {
		unset( $rates['flat_rate:3'] );
	}
	return $rates;
} );
