<?php
/**
 * Site header — the design's .hdr, with bag count and avoid-list counter.
 */
defined( 'ABSPATH' ) || exit;
$cur   = gg_current_key();
$count = function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
$nav   = array(
	'shop'       => array( 'فروشگاه', gg_url( 'shop' ) ),
	'categories' => array( 'دسته‌ها', gg_url( 'categories' ) ),
	'journal'    => array( 'مجله', gg_url( 'journal' ) ),
	'about'      => array( 'رویکرد ما', gg_url( 'about' ) ),
	'faq'        => array( 'پرسش‌ها', gg_url( 'faq' ) ),
);
?><!doctype html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="hdr" id="site-header">
	<div class="wrap">
		<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="گلگون — صفحه‌ی اصلی">گلگون</a>
		<nav class="nav" aria-label="منوی اصلی">
			<?php foreach ( $nav as $key => $item ) : ?>
				<a href="<?php echo esc_url( $item[1] ); ?>"<?php echo $cur === $key ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $item[0] ); ?></a>
			<?php endforeach; ?>
		</nav>
		<div class="util">
			<a class="avoid" href="<?php echo esc_url( gg_url( 'shop' ) . '#filters' ); ?>"><span>فهرست پرهیز</span><b data-avoid-count><?php echo esc_html( gg_fa_digits( count( gg_avoid_list() ) ) ); ?></b></a>
			<a class="icon-btn" href="<?php echo esc_url( gg_url( 'account' ) ); ?>" aria-label="حساب کاربری"><?php echo gg_icon( 'user' ); ?></a>
			<a class="bag" href="<?php echo esc_url( gg_url( 'cart' ) ); ?>" data-bag>سبد · <span data-bag-count><?php echo esc_html( gg_fa_digits( $count ) ); ?></span></a>
			<button class="icon-btn menu-btn" type="button" aria-label="منو" aria-expanded="false"><?php echo gg_icon( 'menu' ); ?></button>
		</div>
	</div>
</header>
<main id="main">
