<?php
/**
 * Theme support, assets, menus and Persian defaults.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'golgun', GG_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	register_nav_menus( array( 'primary' => 'منوی اصلی (بالای سایت)', 'footer' => 'منوی پاورقی' ) );
	add_image_size( 'gg-card', 720, 900, true );
	add_image_size( 'gg-wide', 1400, 1000, true );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'golgun', get_theme_file_uri( 'assets/css/golgun.css' ), array(), GG_VER );
	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_style( 'golgun-woo', get_theme_file_uri( 'assets/css/woo.css' ), array( 'golgun' ), GG_VER );
	}
	wp_enqueue_style( 'golgun-catalog', get_theme_file_uri( 'assets/css/catalog.css' ), class_exists( 'WooCommerce' ) ? array( 'golgun', 'golgun-woo' ) : array( 'golgun' ), GG_VER );
	wp_enqueue_script( 'golgun', get_theme_file_uri( 'assets/js/golgun.js' ), array(), GG_VER, true );
	wp_enqueue_script( 'golgun-catalog', get_theme_file_uri( 'assets/js/catalog.js' ), array(), GG_VER, true );
	wp_localize_script( 'golgun', 'GG', array(
		'avoidKey' => 'golgun_avoid',
		'defaults' => array( 'اسطوخودوس', 'الکل' ),
	) );
} );

// Persian admin notices never leak WordPress default English strings into the front end.
add_filter( 'locale', function ( $locale ) {
	return is_admin() ? $locale : 'fa_IR';
} );

// Turn off WooCommerce's own stylesheet; woo.css replaces it.
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

// Plain-text Persian number formatting for WooCommerce prices in the design's style.
add_filter( 'woocommerce_currency_symbol', function ( $symbol, $currency ) {
	return 'EUR' === $currency ? '€' : $symbol;
}, 10, 2 );
