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
		'defaults' => array(),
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

add_filter( 'wp_headers', function ( $headers ) {
	$headers['X-Content-Type-Options'] = 'nosniff';
	$headers['Referrer-Policy'] = 'strict-origin-when-cross-origin';
	$headers['X-Frame-Options'] = 'SAMEORIGIN';
	if ( is_ssl() ) {
		$headers['Strict-Transport-Security'] = 'max-age=86400';
	}
	return $headers;
} );

add_action( 'template_redirect', function () {
	$post = is_singular() ? get_queried_object() : null;
	if ( $post instanceof WP_Post && '' !== $post->post_password ) {
		nocache_headers();
	}
}, 0 );

// Keep dashboard file editors disabled while Golgun is active; normal upgrades still work.
add_filter( 'file_mod_allowed', function ( $allowed, $context ) {
	return 'capability_edit_themes' === $context ? false : $allowed;
}, 10, 2 );

/**
 * On activation the theme's own pages are created when they are missing (never changed when they exist):
 * categories, journal, about, contact, FAQ. A site still showing its latest posts on the home page gets
 * a «خانه» front page and the journal as its posts page, which the theme's home and journal need.
 */
add_action( 'after_switch_theme', function () { // fires once, right after an administrator switched to this theme
	$titles = array( 'categories' => 'دسته‌ها', 'journal' => 'مجله', 'about' => 'درباره ما', 'contact' => 'تماس', 'faq' => 'پرسش‌ها' );
	$ids    = array();
	foreach ( gg_page_slugs() as $key => $slug ) {
		$page = get_page_by_path( $slug );
		$ids[ $key ] = $page ? (int) $page->ID : (int) wp_insert_post( array(
			'post_type'   => 'page',
			'post_status' => 'publish',
			'post_name'   => $slug,
			'post_title'  => $titles[ $key ] ?? $slug,
		) );
	}
	if ( 'posts' === get_option( 'show_on_front' ) && ! (int) get_option( 'page_on_front' ) && ! (int) get_option( 'page_for_posts' ) ) {
		$home = get_page_by_path( 'home' );
		$hid  = $home ? (int) $home->ID : (int) wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => 'home', 'post_title' => 'خانه' ) );
		if ( $hid && ! empty( $ids['journal'] ) ) {
			update_option( 'page_on_front', $hid );
			update_option( 'page_for_posts', $ids['journal'] );
			update_option( 'show_on_front', 'page' );
		}
	}
	// The theme's bag and checkout are the classic WooCommerce templates (woocommerce/cart, woocommerce/checkout):
	// WooCommerce's default block pages become the classic shortcodes; a page someone has edited is left alone.
	if ( function_exists( 'wc_get_page_id' ) ) {
		foreach ( array( 'cart' => '[woocommerce_cart]', 'checkout' => '[woocommerce_checkout]' ) as $key => $code ) {
			$pid  = (int) wc_get_page_id( $key );
			$body = $pid > 0 ? (string) get_post_field( 'post_content', $pid ) : '';
			if ( $pid > 0 && preg_match( '#^\s*<!-- wp:woocommerce/' . $key . '[\s{/-]#', $body ) ) {
				wp_update_post( array( 'ID' => $pid, 'post_content' => $code ) );
			}
		}
	}
	flush_rewrite_rules();
} );

/**
 * Every theme stylesheet and script carries a short tag that changes with each theme version, so browsers fetch
 * the new file after an update. Security plugins that remove "ver" (and long browser caching) would otherwise keep
 * visitors on the old files for days. The tag is a hash: it does not reveal the version number.
 */
function gg_asset_tag( $src, $handle ) {
	if ( is_string( $src ) && 0 === strpos( (string) $handle, 'golgun' ) ) {
		$src = remove_query_arg( 'ver', $src );
		$src = add_query_arg( 'gv', substr( md5( GG_VER . '|' . $handle ), 0, 10 ), $src );
	}
	return $src;
}
add_filter( 'style_loader_src', 'gg_asset_tag', PHP_INT_MAX, 2 );
add_filter( 'script_loader_src', 'gg_asset_tag', PHP_INT_MAX, 2 );
