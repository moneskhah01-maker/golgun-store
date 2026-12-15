<?php
/**
 * Small helpers shared by every template (see theme/CONVENTIONS.md).
 */
defined( 'ABSPATH' ) || exit;

/** Page slugs created by the setup script. */
function gg_page_slugs() {
	return array(
		'categories' => 'categories',
		'journal'    => 'journal',
		'about'      => 'about',
		'contact'    => 'contact',
		'faq'        => 'faq',
	);
}

/** URL of a named place in the store, optionally with query args. */
function gg_url( $key = 'home', $args = array() ) {
	$wc = function_exists( 'wc_get_page_permalink' );
	switch ( $key ) {
		case 'home':
			$url = home_url( '/' );
			break;
		case 'shop':
			$url = $wc ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
			break;
		case 'cart':
			$url = $wc ? wc_get_page_permalink( 'cart' ) : home_url( '/cart/' );
			break;
		case 'checkout':
			$url = $wc ? wc_get_page_permalink( 'checkout' ) : home_url( '/checkout/' );
			break;
		case 'account':
			$url = $wc ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' );
			break;
		case 'journal':
			$pid = (int) get_option( 'page_for_posts' );
			$url = $pid ? get_permalink( $pid ) : home_url( '/journal/' );
			break;
		default:
			$slugs = gg_page_slugs();
			if ( isset( $slugs[ $key ] ) ) {
				$page = get_page_by_path( $slugs[ $key ] );
				$url  = $page ? get_permalink( $page ) : home_url( '/' . $slugs[ $key ] . '/' );
			} else {
				$url = home_url( '/' );
			}
	}
	return $args ? add_query_arg( $args, $url ) : $url;
}

/** Whether a product belongs in the publicly promoted catalogue. */
function gg_product_is_public( $product ) {
	return $product instanceof WC_Product
		&& 'publish' === $product->get_status()
		&& '' === get_post_field( 'post_password', $product->get_id(), 'raw' )
		&& in_array( $product->get_catalog_visibility(), array( 'visible', 'catalog' ), true )
		&& $product->is_visible();
}

/** Look up a product for use outside its own page. */
function gg_public_product( $slug ) {
	$post = get_page_by_path( $slug, OBJECT, 'product' );
	$product = $post && function_exists( 'wc_get_product' ) ? wc_get_product( $post->ID ) : null;
	return gg_product_is_public( $product ) ? $product : null;
}

/** Product permalink by its slug (falls back to the shop). */
function gg_product_url( $slug ) {
	static $cache = array();
	if ( ! isset( $cache[ $slug ] ) ) {
		$product        = gg_public_product( $slug );
		$cache[ $slug ] = $product ? $product->get_permalink() : gg_url( 'shop' );
	}
	return $cache[ $slug ];
}

/** Render the standard WordPress form before accessing a protected page's details. */
function gg_password_form() {
	?>
	<section class="sec-tight"><div class="wrap prose">
		<?php echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress generates the form markup. ?>
	</div></section>
	<?php
}

/** URL of a bundled design image. */
function gg_img( $file ) {
	return get_theme_file_uri( 'assets/img/' . ltrim( $file, '/' ) );
}

/** Inline SVG icons from the design. */
function gg_icon( $name ) {
	$icons = array(
		'arrow'  => '<svg class="a" viewBox="0 0 16 16" aria-hidden="true"><path d="M4 12 12 4M6 4h6v6"/></svg>',
		'plus'   => '<svg class="a" viewBox="0 0 16 16" aria-hidden="true"><path d="M8 3v10M3 8h10"/></svg>',
		'check'  => '<svg class="a" viewBox="0 0 16 16" aria-hidden="true"><path d="m3 8.5 3.2 3L13 4.5"/></svg>',
		'user'   => '<svg class="a" viewBox="0 0 16 16" aria-hidden="true"><circle cx="8" cy="5.5" r="2.8"/><path d="M2.5 14c.8-2.8 3-4 5.5-4s4.7 1.2 5.5 4"/></svg>',
		'menu'   => '<svg class="a" viewBox="0 0 16 16" aria-hidden="true"><path d="M2 5h12M2 11h12"/></svg>',
		'swap'   => '<svg class="a" viewBox="0 0 16 16" aria-hidden="true"><path d="M12 8H4M7 5 4 8l3 3"/></svg>',
		'search' => '<svg class="a" viewBox="0 0 16 16" aria-hidden="true"><circle cx="7" cy="7" r="4.5"/><path d="m10.5 10.5 3 3"/></svg>',
		'chev'   => '<svg class="a chev" viewBox="0 0 16 16" aria-hidden="true"><path d="M10 3.5 5.5 8l4.5 4.5"/></svg>',
		'down'   => '<svg class="a down" viewBox="0 0 16 16" aria-hidden="true"><path d="M4 6.2 8 10l4-3.8"/></svg>',
		'truck'  => '<svg class="a" viewBox="0 0 16 16" aria-hidden="true"><path d="M1.5 4h8v7h-8zM9.5 6.5h2.8l2.2 2.3V11h-5"/><circle cx="4.5" cy="12" r="1.3"/><circle cx="11.7" cy="12" r="1.3"/></svg>',
		'back'   => '<svg class="a" viewBox="0 0 16 16" aria-hidden="true"><path d="M3 6.5h7a3.5 3.5 0 0 1 0 7H6M5.5 4 3 6.5 5.5 9"/></svg>',
		'drop'   => '<svg class="a" viewBox="0 0 16 16" aria-hidden="true"><path d="M8 2c2.4 3 4 5 4 7.2a4 4 0 0 1-8 0C4 7 5.6 5 8 2z"/></svg>',
		'card'   => '<svg class="a" viewBox="0 0 16 16" aria-hidden="true"><rect x="1.8" y="3.5" width="12.4" height="9" rx="1.8"/><path d="M1.8 6.6h12.4M4.2 9.9h2.6"/></svg>',
		'info'   => '<svg class="a" viewBox="0 0 16 16" aria-hidden="true"><circle cx="8" cy="8" r="6"/><path d="M8 5v3.5M8 11v.01"/></svg>',
	);
	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/** A price in the store's currency, Persian digits: ۱۲٬۱۶۰٬۰۰۰ تومان (or €۳۸ while the store is still in euro). */
function gg_money( $n ) {
	if ( gg_is_toman() ) {
		return gg_fa_digits( number_format( (float) $n, 0, '', '٬' ) ) . ' تومان';
	}
	$n = round( (float) $n, 2 );
	$s = ( floor( $n ) == $n ) ? (string) (int) $n : number_format( $n, 2, '.', '' );
	return '€' . gg_fa_digits( str_replace( '.', '٫', $s ) );
}

function gg_is_toman() {
	return function_exists( 'get_woocommerce_currency' ) && 'IRT' === get_woocommerce_currency();
}

/**
 * Shipping amounts written in the texts, read from WooCommerce → Settings → Shipping (the Iran zone),
 * so the product page, home page and FAQ always say what checkout charges.
 * $kind: 'free' (free-shipping minimum), 'standard' (the regular flat rate), 'express' (the flat rate titled «سریع»).
 * Falls back to the design's euro amount only when the store has no such method.
 */
function gg_shipping_amount( $kind, $eur_fallback ) {
	static $rates = null;
	if ( null === $rates ) {
		$rates = array();
		if ( class_exists( 'WC_Shipping_Zones' ) ) {
			foreach ( WC_Shipping_Zones::get_zones() as $zone ) {
				foreach ( $zone['shipping_methods'] as $m ) {
					if ( 'yes' !== $m->enabled ) {
						continue;
					}
					if ( 'free_shipping' === $m->id && is_numeric( $m->get_option( 'min_amount' ) ) && ! isset( $rates['free'] ) ) {
						$rates['free'] = (float) $m->get_option( 'min_amount' );
					} elseif ( 'flat_rate' === $m->id && is_numeric( $m->get_option( 'cost' ) ) ) {
						$k = false !== mb_strpos( (string) $m->get_title(), 'سریع' ) ? 'express' : 'standard';
						if ( ! isset( $rates[ $k ] ) ) {
							$rates[ $k ] = (float) $m->get_option( 'cost' );
						}
					}
				}
			}
		}
	}
	return isset( $rates[ $kind ] ) ? '<bdi>' . esc_html( gg_money( $rates[ $kind ] ) ) . '</bdi>' : gg_amount( $eur_fallback );
}

/** An amount written in the texts, kept in euro and shown in the store's currency. */
function gg_amount( $eur ) {
	$rate = (float) get_option( 'gg_eur_rate', 320000 );
	return '<bdi>' . esc_html( gg_money( gg_is_toman() ? round( $eur * $rate, -3 ) : $eur ) ) . '</bdi>';
}

/**
 * The one-time catalogue, text and price migrations written for golgun.com change categories, posts and prices.
 * They run only on golgun.com, so the theme can be installed on another shop without touching its data.
 * Another site can opt in on purpose with define( 'GG_STORE_SETUP', true ) in wp-config.php.
 */
function gg_owner_setup() {
	if ( defined( 'GG_STORE_SETUP' ) ) {
		return (bool) GG_STORE_SETUP;
	}
	$host = strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	return 'golgun.com' === preg_replace( '/^www\./', '', $host );
}

/** The shop's name as set in Settings → General (golgun.com: «گلگون»), used wherever the templates name the shop. */
function gg_brand() {
	$name = trim( wp_strip_all_tags( (string) get_bloginfo( 'name' ) ) );
	return '' !== $name ? $name : 'گلگون';
}

/** The support address shown on the contact page: info@ the site's own domain. */
function gg_support_email() {
	$host = preg_replace( '/^www\./', '', strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) ) );
	return apply_filters( 'gg_support_email', 'info@' . $host );
}

/** Persian digits for numbers printed in plain text. */
function gg_fa_digits( $s ) {
	return strtr( (string) $s, array( '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹' ) );
}

/** Persian digits in the visible text of an HTML snippet (tags and URLs untouched). */
function gg_fa_digits_text( $html ) {
	return preg_replace_callback( '/>[^<]+</', function ( $m ) { return gg_fa_digits( $m[0] ); }, $html );
}

/** Which nav item is current: shop|categories|journal|about|faq|'' */
function gg_current_key() {
	if ( function_exists( 'is_woocommerce' ) && ( is_shop() || is_product_taxonomy() || is_product() ) ) {
		return 'shop';
	}
	if ( is_home() || is_singular( 'post' ) || is_category() ) {
		return 'journal';
	}
	foreach ( array( 'categories', 'about', 'faq' ) as $k ) {
		if ( is_page( gg_page_slugs()[ $k ] ) ) {
			return $k;
		}
	}
	return '';
}

/** Breadcrumb line in the design's mono style. $trail = [ [label, url|null], ... ] */
function gg_crumbs( $trail ) {
	$out = array();
	foreach ( $trail as $c ) {
		$out[] = empty( $c[1] ) ? '<span>' . esc_html( $c[0] ) . '</span>' : '<a href="' . esc_url( $c[1] ) . '">' . esc_html( $c[0] ) . '</a>';
	}
	echo '<p class="crumbs mono">' . implode( ' / ', $out ) . '</p>';
}

/** The uploaded original behind a resized picture (…-600x800.jpg → ….jpg), when it still exists. */
function gg_full_image( $url ) {
	$full = preg_replace( '/-\d+x\d+(?=\.(?:jpe?g|png|webp|avif)$)/i', '', (string) $url );
	if ( $full === $url ) {
		return $url;
	}
	$up = wp_get_upload_dir();
	return 0 === strpos( $full, $up['baseurl'] ) && is_readable( $up['basedir'] . substr( $full, strlen( $up['baseurl'] ) ) ) ? $full : $url;
}

add_action( 'wp_enqueue_scripts', function () {
	if ( function_exists( 'is_product' ) && is_product() ) {
		wp_enqueue_script( 'golgun-zoom', get_theme_file_uri( 'assets/js/zoom.js' ), array(), GG_VER, true );
	}
}, 30 );

// phone and tablet layout: after every other stylesheet
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'golgun-responsive', get_theme_file_uri( 'assets/css/responsive.css' ), array(), GG_VER );
}, 99 );
